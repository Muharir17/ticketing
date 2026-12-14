<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="text-sm text-slate-500">Ringkasan sistem SmartPass</p>
    </div>
</div>

<!-- Kartu statistik -->
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <p class="text-xs font-medium text-slate-500 uppercase">Events</p>
        <p class="mt-1 text-2xl font-bold"><?= esc($events) ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <p class="text-xs font-medium text-slate-500 uppercase">Orders</p>
        <p class="mt-1 text-2xl font-bold"><?= esc($orders) ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <p class="text-xs font-medium text-slate-500 uppercase">Order Lunas</p>
        <p class="mt-1 text-2xl font-bold text-green-600"><?= esc($orders_paid) ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <p class="text-xs font-medium text-slate-500 uppercase">Tiket Terbit</p>
        <p class="mt-1 text-2xl font-bold"><?= esc($tickets) ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <p class="text-xs font-medium text-slate-500 uppercase">Check-in</p>
        <p class="mt-1 text-2xl font-bold text-indigo-600"><?= esc($tickets_used) ?></p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
        <p class="text-xs font-medium text-slate-500 uppercase">Pendapatan</p>
        <p class="mt-1 text-xl font-bold">Rp <?= number_format($revenue, 0, ',', '.') ?></p>
    </div>
</div>

<!-- Order terbaru -->
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-semibold">Order Terbaru</h2>
        <a href="/admin/orders" class="text-sm text-indigo-600 hover:underline">Lihat semua →</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">ID</th>
                <th class="px-5 py-3 font-medium">Pemesan</th>
                <th class="px-5 py-3 font-medium">Event</th>
                <th class="px-5 py-3 font-medium">Qty</th>
                <th class="px-5 py-3 font-medium">Total</th>
                <th class="px-5 py-3 font-medium">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (empty($recent_orders)): ?>
            <tr><td colspan="6" class="px-5 py-6 text-center text-slate-400">Belum ada order</td></tr>
        <?php endif; ?>
        <?php foreach ($recent_orders as $o): ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-mono">#<?= esc($o['id']) ?></td>
                <td class="px-5 py-3"><?= esc($o['buyer_name']) ?></td>
                <td class="px-5 py-3"><?= esc($o['event_title']) ?></td>
                <td class="px-5 py-3"><?= esc($o['quantity']) ?></td>
                <td class="px-5 py-3">Rp <?= number_format((float) $o['total_amount'], 0, ',', '.') ?></td>
                <td class="px-5 py-3">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold
                        <?= $o['status'] === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' ?>">
                        <?= esc(strtoupper($o['status'])) ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
