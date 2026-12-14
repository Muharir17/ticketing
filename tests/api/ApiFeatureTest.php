<?php

namespace Tests\Api;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Feature test seluruh kontrak REST API SmartPass (section 6 PRD).
 * Setiap test dijalankan di atas database `smartpass_test` yang
 * di-migrate + seed ulang secara otomatis.
 */
class ApiFeatureTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait;

    protected $refresh   = true;
    protected $seed      = 'SmartpassSeeder';
    protected $namespace = 'App';
    protected $basePath  = APPPATH . 'Database';
    protected $DBGroup   = 'tests';

    // ─── Helpers ─────────────────────────────────────────────────────────

    private function loginToken(string $email, string $password = 'password123'): string
    {
        $result = $this->call('post', '/api/v1/login', [
            'email'    => $email,
            'password' => $password,
        ]);
        $body = json_decode($result->getJSON(), true);

        return $body['token'] ?? '';
    }

    private function customerHeaders(): array
    {
        return ['Authorization' => 'Bearer ' . $this->loginToken('customer@smartpass.id')];
    }

    private function officerHeaders(): array
    {
        return ['Authorization' => 'Bearer ' . $this->loginToken('officer@smartpass.id')];
    }

    /** Buat order langsung di DB + kembalikan id-nya */
    private function makeOrder(int $userId = 1, int $eventId = 1, int $qty = 1, string $status = 'pending'): int
    {
        $event = $this->db->table('events')->where('id', $eventId)->get()->getRowArray();
        $this->db->table('orders')->insert([
            'user_id'      => $userId,
            'event_id'     => $eventId,
            'quantity'     => $qty,
            'total_amount' => $event['price'] * $qty,
            'status'       => $status,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    private function makeTicket(int $orderId, string $code, string $status = 'paid'): void
    {
        $this->db->table('tickets')->insert([
            'order_id'    => $orderId,
            'ticket_code' => $code,
            'status'      => $status,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    // ─── Auth ────────────────────────────────────────────────────────────

    public function testLoginCustomerReturnsTokenAndRole(): void
    {
        $result = $this->call('post', '/api/v1/login', [
            'email'    => 'customer@smartpass.id',
            'password' => 'password123',
        ]);

        $result->assertOK();
        $body = json_decode($result->getJSON(), true);
        $this->assertNotEmpty($body['token']);
        $this->assertSame('customer', $body['user']['role']);
    }

    public function testLoginOfficerReturnsOfficerRole(): void
    {
        $result = $this->call('post', '/api/v1/login', [
            'email'    => 'officer@smartpass.id',
            'password' => 'password123',
        ]);

        $result->assertOK();
        $body = json_decode($result->getJSON(), true);
        $this->assertSame('officer', $body['user']['role']);
    }

    public function testLoginWrongPasswordRejected(): void
    {
        $result = $this->call('post', '/api/v1/login', [
            'email'    => 'customer@smartpass.id',
            'password' => 'salah',
        ]);

        $result->assertStatus(401);
    }

    // ─── Logout ──────────────────────────────────────────────────────────

    public function testLogoutRevokesCurrentToken(): void
    {
        $token = $this->loginToken('customer@smartpass.id');
        $headers = ['Authorization' => 'Bearer ' . $token];

        // Token masih hidup sebelum logout
        $this->withHeaders($headers)
            ->call('get', '/api/v1/events')
            ->assertStatus(200);

        $result = $this->withHeaders($headers)
            ->call('post', '/api/v1/logout');
        $result->assertStatus(200);
        $result->assertJSONFragment(['message' => 'Berhasil logout']);

        // Token yang sama sudah tidak berlaku
        $this->withHeaders($headers)
            ->call('get', '/api/v1/events')
            ->assertStatus(401);
    }

    public function testLogoutOnlyRevokesOwnToken(): void
    {
        $tokenA = $this->loginToken('customer@smartpass.id');
        $tokenB = $this->loginToken('customer@smartpass.id');

        // Logout pakai token A — token B milik sesi lain harus tetap hidup
        $this->withHeaders(['Authorization' => 'Bearer ' . $tokenA])
            ->call('post', '/api/v1/logout')
            ->assertStatus(200);

        $this->withHeaders(['Authorization' => 'Bearer ' . $tokenB])
            ->call('get', '/api/v1/events')
            ->assertStatus(200);
    }

    public function testLogoutRequiresAuth(): void
    {
        $this->call('post', '/api/v1/logout')->assertStatus(401);
    }

    // ─── Events ──────────────────────────────────────────────────────────

    public function testEventsRequiresAuth(): void
    {
        $this->call('get', '/api/v1/events')->assertStatus(401);
    }

    public function testEventsListContainsQuotaAndPrice(): void
    {
        $result = $this->withHeaders($this->customerHeaders())
            ->call('get', '/api/v1/events');

        $result->assertOK();
        $events = json_decode($result->getJSON(), true)['data'];
        $this->assertGreaterThanOrEqual(5, count($events));
        $this->assertArrayHasKey('quota_remaining', $events[0]);
        $this->assertArrayHasKey('price', $events[0]);
    }

    public function testEventsSearchFiltersByTitle(): void
    {
        $result = $this->withHeaders($this->customerHeaders())
            ->call('get', '/api/v1/events', ['search' => 'konser']);

        $result->assertOK();
        $events = json_decode($result->getJSON(), true)['data'];
        $this->assertCount(1, $events);
        $this->assertStringContainsString('Konser', $events[0]['title']);
    }

    // ─── Orders ──────────────────────────────────────────────────────────

    public function testCreateOrderSuccessAndQuotaDecremented(): void
    {
        $quotaBefore = (int) $this->db->table('events')->where('id', 1)->get()->getRow()->quota_remaining;

        $result = $this->withHeaders($this->customerHeaders())
            ->call('post', '/api/v1/orders', ['event_id' => 1, 'quantity' => 2]);

        $result->assertStatus(201);
        $data = json_decode($result->getJSON(), true)['data'];
        $this->assertSame('pending', $data['status']);
        $this->assertSame(150000.0, (float) $data['total_amount']);

        $quota = $this->db->table('events')->where('id', 1)->get()->getRow()->quota_remaining;
        $this->assertSame($quotaBefore - 2, (int) $quota);
    }

    public function testCreateOrderExceedingQuotaRejected(): void
    {
        $this->withHeaders($this->customerHeaders())
            ->call('post', '/api/v1/orders', ['event_id' => 4, 'quantity' => 999])
            ->assertStatus(422);
    }

    public function testCreateOrderZeroQuantityRejected(): void
    {
        $this->withHeaders($this->customerHeaders())
            ->call('post', '/api/v1/orders', ['event_id' => 1, 'quantity' => 0])
            ->assertStatus(422);
    }

    public function testCreateOrderUnknownEvent(): void
    {
        $this->withHeaders($this->customerHeaders())
            ->call('post', '/api/v1/orders', ['event_id' => 999, 'quantity' => 1])
            ->assertStatus(404);
    }

    // ─── Payment ─────────────────────────────────────────────────────────

    public function testPayWithoutProofFileRejected(): void
    {
        $orderId = $this->makeOrder();
        $this->withHeaders($this->customerHeaders())
            ->call('post', "/api/v1/orders/{$orderId}/pay")
            ->assertStatus(422);
    }

    public function testPayOrderOfOtherUserNotFound(): void
    {
        // Order milik customer (id=1) diakses dengan token officer (id=2)
        $orderId = $this->makeOrder(userId: 1);
        $this->withHeaders($this->officerHeaders())
            ->call('post', "/api/v1/orders/{$orderId}/pay")
            ->assertStatus(404);
    }

    public function testPayAlreadyPaidOrderRejected(): void
    {
        $orderId = $this->makeOrder(status: 'paid');
        $this->withHeaders($this->customerHeaders())
            ->call('post', "/api/v1/orders/{$orderId}/pay")
            ->assertStatus(422);
    }

    // ─── My Tickets ──────────────────────────────────────────────────────

    public function testMyTicketsEmptyInitially(): void
    {
        $result = $this->withHeaders($this->customerHeaders())
            ->call('get', '/api/v1/my-tickets');

        $result->assertOK();
        $this->assertSame([], json_decode($result->getJSON(), true)['data']);
    }

    public function testMyTicketsReturnsTicketWithEventInfo(): void
    {
        $orderId = $this->makeOrder(status: 'paid');
        $this->makeTicket($orderId, 'TEST-CODE-001');

        $result = $this->withHeaders($this->customerHeaders())
            ->call('get', '/api/v1/my-tickets');

        $result->assertOK();
        $tickets = json_decode($result->getJSON(), true)['data'];
        $this->assertCount(1, $tickets);
        $this->assertSame('TEST-CODE-001', $tickets[0]['ticket_code']);
        $this->assertSame('Konser Musik Kampus 2026', $tickets[0]['event']['title']);
    }

    // ─── Validate (Officer) ─────────────────────────────────────────────

    public function testValidateTicketSuccessMarksUsed(): void
    {
        $orderId = $this->makeOrder(status: 'paid');
        $this->makeTicket($orderId, 'VALID-CODE-001');

        $result = $this->withHeaders($this->officerHeaders())
            ->call('post', '/api/v1/tickets/validate', ['ticket_code' => 'VALID-CODE-001']);

        $result->assertOK();
        $body = json_decode($result->getJSON(), true);
        $this->assertTrue($body['valid']);
        $this->assertSame('Budi Customer', $body['data']['buyer_name']);

        $ticket = $this->db->table('tickets')->where('ticket_code', 'VALID-CODE-001')->get()->getRow();
        $this->assertSame('used', $ticket->status);
        $this->assertNotNull($ticket->used_at);
    }

    public function testValidateAlreadyUsedTicketRejected(): void
    {
        $orderId = $this->makeOrder(status: 'paid');
        $this->makeTicket($orderId, 'USED-CODE-001', 'used');

        $result = $this->withHeaders($this->officerHeaders())
            ->call('post', '/api/v1/tickets/validate', ['ticket_code' => 'USED-CODE-001']);

        $result->assertStatus(422);
        $body = json_decode($result->getJSON(), true);
        $this->assertFalse($body['valid']);
        $this->assertArrayHasKey('used_at', $body);
    }

    public function testValidateUnknownCodeRejected(): void
    {
        $result = $this->withHeaders($this->officerHeaders())
            ->call('post', '/api/v1/tickets/validate', ['ticket_code' => 'kode-palsu']);

        $result->assertStatus(422);
        $this->assertFalse(json_decode($result->getJSON(), true)['valid']);
    }

    public function testValidateByCustomerForbidden(): void
    {
        $this->withHeaders($this->customerHeaders())
            ->call('post', '/api/v1/tickets/validate', ['ticket_code' => 'apapun'])
            ->assertStatus(403);
    }

    public function testValidateWithoutTokenRejected(): void
    {
        $this->call('post', '/api/v1/tickets/validate', ['ticket_code' => 'x'])
            ->assertStatus(401);
    }
}
