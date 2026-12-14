<?= $this->extend('admin/layout', ['active' => 'orders']) ?>
<?= $this->section('content') ?>

<a href="/admin/orders" class="text-sm text-indigo-600 hover:underline">← Kembali ke Orders</a>

<div class="grid lg:grid-cols-3 gap-6 mt-4">
    <!-- Detail order -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h1 class="text-xl font-bold">Order #<?= esc($order['id']) ?></h1>
                    <p class="text-sm text-slate-500"><?= esc($order['created_at']) ?></p>
                </div>
                <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold
                    <?= $order['status'] === 'paid' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' ?>">
                    <?= esc(strtoupper($order['status'])) ?>
                </span>
            </div>
            <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div><dt class="text-slate-500">Pemesan</dt><dd class="font-medium"><?= esc($order['buyer_name']) ?> (<?= esc($order['buyer_email']) ?>)</dd></div>
                <div><dt class="text-slate-500">Event</dt><dd class="font-medium"><?= esc($order['event_title']) ?></dd></div>
                <div><dt class="text-slate-500">Tanggal Event</dt><dd class="font-medium"><?= esc(date('d M Y, H:i', strtotime($order['event_date']))) ?></dd></div>
                <div><dt class="text-slate-500">Lokasi</dt><dd class="font-medium"><?= esc($order['location']) ?></dd></div>
                <div><dt class="text-slate-500">Jumlah Tiket</dt><dd class="font-medium"><?= esc($order['quantity']) ?></dd></div>
                <div><dt class="text-slate-500">Total Bayar</dt><dd class="font-bold text-lg">Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></dd></div>
            </dl>
        </div>

        <!-- Tiket dari order ini -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 font-semibold">Tiket (<?= count($tickets) ?>)</div>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                <?php if (empty($tickets)): ?>
                    <tr><td class="px-5 py-6 text-center text-slate-400">Belum ada tiket — menunggu pembayaran</td></tr>
                <?php endif; ?>
                <?php foreach ($tickets as $t): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-mono text-xs"><?= esc($t['ticket_code']) ?></td>
                        <td class="px-5 py-3 text-right">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold
                                <?= $t['status'] === 'used' ? 'bg-indigo-100 text-indigo-700' : 'bg-green-100 text-green-700' ?>">
                                <?= esc(strtoupper($t['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bukti pembayaran -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-fit">
        <h2 class="font-semibold mb-4">Bukti Pembayaran</h2>
        <?php if ($order['payment_proof_path']): ?>
            <a href="/admin/uploads/<?= esc($order['payment_proof_path']) ?>" target="_blank">
                <img src="/admin/uploads/<?= esc($order['payment_proof_path']) ?>"
                     alt="Bukti pembayaran" class="w-full rounded-lg border border-slate-200">
            </a>
            <p class="mt-2 text-xs text-slate-400 break-all"><?= esc($order['payment_proof_path']) ?></p>
        <?php else: ?>
            <div class="rounded-lg border-2 border-dashed border-slate-200 p-8 text-center text-sm text-slate-400">
                Belum diunggah
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
