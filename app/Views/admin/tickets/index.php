<?= $this->extend('admin/layout', ['active' => 'tickets']) ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Tickets</h1>
        <p class="text-sm text-slate-500"><?= count($tickets) ?> tiket</p>
    </div>
    <div class="flex gap-2">
        <?php foreach ([null => 'Semua', 'paid' => 'Aktif', 'used' => 'Check-in'] as $key => $label): ?>
            <a href="/admin/tickets<?= $key ? "?status=$key" : '' ?>"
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
                <th class="px-5 py-3 font-medium">Kode Tiket</th>
                <th class="px-5 py-3 font-medium">Event</th>
                <th class="px-5 py-3 font-medium">Pemesan</th>
                <th class="px-5 py-3 font-medium">Status</th>
                <th class="px-5 py-3 font-medium">Check-in</th>
                <th class="px-5 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (empty($tickets)): ?>
            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Tidak ada tiket</td></tr>
        <?php endif; ?>
        <?php foreach ($tickets as $t): ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-mono text-xs"><?= esc($t['ticket_code']) ?></td>
                <td class="px-5 py-3"><?= esc($t['event_title']) ?></td>
                <td class="px-5 py-3"><?= esc($t['buyer_name']) ?></td>
                <td class="px-5 py-3">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold
                        <?= $t['status'] === 'used' ? 'bg-indigo-100 text-indigo-700' : 'bg-green-100 text-green-700' ?>">
                        <?= esc(strtoupper($t['status'])) ?>
                    </span>
                </td>
                <td class="px-5 py-3 text-slate-500 text-xs">
                    <?= $t['used_at'] ? esc(date('d M Y H:i', strtotime($t['used_at']))) : '—' ?>
                </td>
                <td class="px-5 py-3 text-right">
                    <?php if ($t['status'] === 'used'): ?>
                        <form method="post" action="/admin/tickets/<?= $t['id'] ?>/reset" class="inline"
                              onsubmit="return confirm('Reset tiket ke status paid?')">
                            <?= csrf_field() ?>
                            <button class="text-amber-600 hover:underline text-xs font-medium">Reset</button>
                        </form>
                    <?php else: ?>
                        <span class="text-xs text-slate-300">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
