<?= $this->extend('admin/layout', ['active' => 'orders']) ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Orders</h1>
        <p class="text-sm text-slate-500"><?= count($orders) ?> order</p>
    </div>
    <div class="flex gap-2">
        <?php foreach ([null => 'Semua', 'pending' => 'Pending', 'paid' => 'Lunas'] as $key => $label): ?>
            <a href="/admin/orders<?= $key ? "?status=$key" : '' ?>"
               class="rounded-lg px-3 py-1.5 text-sm font-medium transition
                      <?= ($status ?? null) === $key ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-300 text-slate-600 hover:bg-slate-50' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">ID</th>
                <th class="px-5 py-3 font-medium">Pemesan</th>
                <th class="px-5 py-3 font-medium">Event</th>
                <th class="px-5 py-3 font-medium">Qty</th>
                <th class="px-5 py-3 font-medium">Total</th>
                <th class="px-5 py-3 font-medium">Status</th>
                <th class="px-5 py-3 font-medium">Bukti</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (empty($orders)): ?>
            <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">Tidak ada order</td></tr>
        <?php endif; ?>
        <?php foreach ($orders as $o): ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3">
                    <a href="/admin/orders/<?= $o['id'] ?>" class="font-mono text-indigo-600 hover:underline">#<?= esc($o['id']) ?></a>
                </td>
                <td class="px-5 py-3">
                    <p class="font-medium"><?= esc($o['buyer_name']) ?></p>
                    <p class="text-xs text-slate-400"><?= esc($o['buyer_email']) ?></p>
                </td>
                <td class="px-5 py-3"><?= esc($o['event_title']) ?></td>
                <td class="px-5 py-3"><?= esc($o['quantity']) ?></td>
                <td class="px-5 py-3">Rp <?= number_format((float) $o['total_amount'], 0, ',', '.') ?></td>
                <td class="px-5 py-3">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold
                        <?= $o['status'] === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' ?>">
                        <?= esc(strtoupper($o['status'])) ?>
                    </span>
                </td>
                <td class="px-5 py-3">
                    <?php if ($o['payment_proof_path']): ?>
                        <a href="/admin/uploads/<?= esc($o['payment_proof_path']) ?>" target="_blank"
                           class="text-indigo-600 hover:underline text-xs font-medium">Lihat</a>
                    <?php else: ?>
                        <span class="text-xs text-slate-400">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
