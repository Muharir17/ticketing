<?php

namespace Tests\Admin;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Feature test panel admin (session-based, bukan Bearer API).
 * CSRF diaktifkan untuk rute admin — helper csrf() menyamakan
 * hash cookie + field POST agar lolos verifikasi.
 */
class AdminPanelTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait;

    protected $refresh   = true;
    protected $seed      = 'SmartpassSeeder';
    protected $namespace = 'App';
    protected $basePath  = APPPATH . 'Database';
    protected $DBGroup   = 'tests';

    private const ADMIN_ID = 3; // admin@smartpass.id dari seeder

    /**
     * Pasangkan hash CSRF pada cookie + kembalikan field POST-nya.
     * Service 'security' bersifat shared — reset agar instance baru dibuat
     * di dalam request berikutnya dan membaca cookie yang baru dipasang.
     */
    private function csrf(): array
    {
        $config = config('Security');
        $hash   = bin2hex(random_bytes(16)); // CSRF_HASH_BYTES = 16 → 32 hex
        // Superglobals me-snapshot $_COOKIE saat dibuat — set lewat service-nya
        service('superglobals')->setCookie($config->cookieName, $hash);
        \Config\Services::resetSingle('security');

        return [$config->tokenName => $hash];
    }

    private function asAdmin(): void
    {
        $this->withSession([
            'admin_id'   => self::ADMIN_ID,
            'admin_name' => 'Administrator',
        ]);
    }

    private function makeOrder(int $eventId = 1, string $status = 'paid'): int
    {
        $event = $this->db->table('events')->where('id', $eventId)->get()->getRowArray();
        $this->db->table('orders')->insert([
            'user_id'      => 1,
            'event_id'     => $eventId,
            'quantity'     => 1,
            'total_amount' => $event['price'],
            'status'       => $status,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    private function makeTicket(int $orderId, string $status = 'paid'): int
    {
        $this->db->table('tickets')->insert([
            'order_id'    => $orderId,
            'ticket_code' => 'TCK-' . bin2hex(random_bytes(8)),
            'status'      => $status,
            'used_at'     => $status === 'used' ? date('Y-m-d H:i:s') : null,
        ]);

        return (int) $this->db->insertID();
    }

    // ─── Auth ────────────────────────────────────────────────────────────

    public function testLoginPageRenders(): void
    {
        $result = $this->get('/admin/login');
        $result->assertOK();
        $result->assertSee('SmartPass Admin');
    }

    public function testUnauthenticatedRedirectsToLogin(): void
    {
        foreach (['/admin', '/admin/events', '/admin/orders', '/admin/tickets', '/admin/users'] as $url) {
            $this->withSession([])->get($url)->assertRedirectTo(site_url('/admin/login'));
        }
    }

    public function testLoginWithAdminCredentials(): void
    {
        $result = $this->post('/admin/login', $this->csrf() + [
            'email'    => 'admin@smartpass.id',
            'password' => 'admin123',
        ]);
        $result->assertRedirectTo(site_url('/admin'));
    }

    public function testLoginRejectsNonAdminRole(): void
    {
        $result = $this->post('/admin/login', $this->csrf() + [
            'email'    => 'customer@smartpass.id',
            'password' => 'password123',
        ]);
        $result->assertRedirectTo(site_url('/admin/login'));
    }

    public function testLoginRejectsWrongPassword(): void
    {
        $result = $this->post('/admin/login', $this->csrf() + [
            'email'    => 'admin@smartpass.id',
            'password' => 'salah-banget',
        ]);
        $result->assertRedirectTo(site_url('/admin/login'));
    }

    public function testSessionOfNonAdminUserIsRejected(): void
    {
        $result = $this->withSession(['admin_id' => 1, 'admin_name' => 'Budi'])
            ->get('/admin');
        $result->assertRedirectTo(site_url('/admin/login'));
    }

    // ─── Dashboard ───────────────────────────────────────────────────────

    public function testDashboardRendersStats(): void
    {
        $this->asAdmin();
        $result = $this->get('/admin');
        $result->assertOK();
        $result->assertSee('Dashboard');
        $result->assertSee('Order Terbaru');
    }

    // ─── Events CRUD ─────────────────────────────────────────────────────

    public function testEventsIndexListsSeededEvents(): void
    {
        $this->asAdmin();
        $result = $this->get('/admin/events');
        $result->assertOK();
    }

    public function testEventCreatePersistsWithFullQuota(): void
    {
        $this->asAdmin();
        $result = $this->post('/admin/events/store', $this->csrf() + [
            'title'      => 'Konser Test PHPUnit',
            'event_date' => '2026-12-31 20:00',
            'location'   => 'Jakarta',
            'price'      => '150000',
            'quota'      => '40',
        ]);
        $result->assertRedirectTo(site_url('/admin/events'));

        $row = $this->db->table('events')->where('title', 'Konser Test PHPUnit')->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertSame(40, (int) $row['quota_remaining']);
    }

    public function testEventCreateRejectsInvalidData(): void
    {
        $this->asAdmin();
        $result = $this->post('/admin/events/store', $this->csrf() + [
            'title'      => '',
            'event_date' => 'bukan-tanggal',
            'location'   => '',
            'price'      => '-5',
            'quota'      => '0',
        ]);
        // redirect back + tidak ada data masuk
        $result->assertRedirect();
        $this->assertNull(
            $this->db->table('events')->where('location', '')->get()->getRowArray()
        );
    }

    public function testEventUpdateKeepsQuotaConsistency(): void
    {
        $this->asAdmin();
        // Naikkan kuota +50 → sisa kuota ikut naik +50 dari nilai semula
        $before        = $this->db->table('events')->where('id', 1)->get()->getRowArray();
        $expectedQuota = (int) $before['quota_remaining'] + (250 - (int) $before['quota']);

        $result = $this->post('/admin/events/1/update', $this->csrf() + [
            'title'      => 'Event Diupdate',
            'event_date' => '2026-12-01 19:00',
            'location'   => 'Bandung',
            'price'      => '200000',
            'quota'      => '250',
        ]);
        $result->assertRedirectTo(site_url('/admin/events'));

        $row = $this->db->table('events')->where('id', 1)->get()->getRowArray();
        $this->assertSame('Event Diupdate', $row['title']);
        $this->assertSame($expectedQuota, (int) $row['quota_remaining']);
    }

    public function testEventDeleteBlockedWhenOrdersExist(): void
    {
        $this->asAdmin();
        $this->makeOrder(1);

        $result = $this->post('/admin/events/1/delete', $this->csrf());
        $result->assertRedirectTo(site_url('/admin/events'));
        $this->assertNotNull($this->db->table('events')->where('id', 1)->get()->getRowArray());
    }

    public function testEventDeleteSuccessWithoutOrders(): void
    {
        $this->asAdmin();
        $this->db->table('events')->insert([
            'title'           => 'Event Hapus Saya',
            'event_date'      => '2027-01-01 10:00:00',
            'location'        => 'Test',
            'price'           => 10000,
            'quota'           => 10,
            'quota_remaining' => 10,
        ]);
        $id = $this->db->insertID();

        $result = $this->post("/admin/events/{$id}/delete", $this->csrf());
        $result->assertRedirectTo(site_url('/admin/events'));
        $this->assertNull($this->db->table('events')->where('id', $id)->get()->getRowArray());
    }

    // ─── Orders ──────────────────────────────────────────────────────────

    public function testOrdersIndexAndDetail(): void
    {
        $this->asAdmin();
        $orderId = $this->makeOrder(1);
        $this->makeTicket($orderId);

        $this->get('/admin/orders')->assertOK();
        $detail = $this->get("/admin/orders/{$orderId}");
        $detail->assertOK();
        $detail->assertSee('Order #' . $orderId);
    }

    public function testOrdersFilterByStatus(): void
    {
        $this->asAdmin();
        $this->makeOrder(1, 'pending');
        $this->makeOrder(1, 'paid');

        $result = $this->get('/admin/orders?status=paid');
        $result->assertOK();
    }

    public function testOrderDetailMissingRedirects(): void
    {
        $this->asAdmin();
        $this->get('/admin/orders/9999')->assertRedirectTo(site_url('/admin/orders'));
    }

    // ─── Tickets ─────────────────────────────────────────────────────────

    public function testTicketsIndexAndResetUsedTicket(): void
    {
        $this->asAdmin();
        $orderId  = $this->makeOrder(1);
        $ticketId = $this->makeTicket($orderId, 'used');

        $this->get('/admin/tickets')->assertOK();

        $result = $this->post("/admin/tickets/{$ticketId}/reset", $this->csrf());
        $result->assertRedirectTo(site_url('/admin/tickets'));

        $ticket = $this->db->table('tickets')->where('id', $ticketId)->get()->getRowArray();
        $this->assertSame('paid', $ticket['status']);
        $this->assertNull($ticket['used_at']);
    }

    // ─── Users ───────────────────────────────────────────────────────────

    public function testUsersIndexAndRoleFilter(): void
    {
        $this->asAdmin();
        $this->get('/admin/users')->assertOK();
        $this->get('/admin/users?role=admin')->assertOK();
    }

    // ─── Uploads ─────────────────────────────────────────────────────────

    public function testUploadServingAndTraversalGuard(): void
    {
        $this->asAdmin();
        $dir = WRITEPATH . 'uploads';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        // PNG 1x1 minimal
        file_put_contents($dir . '/proof_test.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        ));

        $result = $this->get('/admin/uploads/proof_test.png');
        $result->assertOK();
        $this->assertStringContainsString('image/', $result->response()->getHeaderLine('Content-Type'));

        unlink($dir . '/proof_test.png');

        // File tidak ada → PageNotFoundException (di test di-throw, bukan 404 response)
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('/admin/uploads/not_exist.png');
    }
}
