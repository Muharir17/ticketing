<?= $this->extend('admin/layout', ['active' => 'events']) ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Events</h1>
        <p class="text-sm text-slate-500"><?= count($events) ?> event terdaftar</p>
    </div>
    <a href="/admin/events/create"
       class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
        + Tambah Event
    </a>
</div>

<form method="get" class="mb-4">
    <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari judul event…"
           class="w-72 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
</form>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">Event</th>
                <th class="px-5 py-3 font-medium">Tanggal</th>
                <th class="px-5 py-3 font-medium">Lokasi</th>
                <th class="px-5 py-3 font-medium">Harga</th>
                <th class="px-5 py-3 font-medium">Kuota</th>
                <th class="px-5 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php if (empty($events)): ?>
            <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Tidak ada event</td></tr>
        <?php endif; ?>
        <?php foreach ($events as $e): ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-medium"><?= esc($e['title']) ?></td>
                <td class="px-5 py-3 text-slate-600"><?= esc(date('d M Y, H:i', strtotime($e['event_date']))) ?></td>
                <td class="px-5 py-3 text-slate-600"><?= esc($e['location']) ?></td>
                <td class="px-5 py-3">Rp <?= number_format((float) $e['price'], 0, ',', '.') ?></td>
                <td class="px-5 py-3">
                    <span class="font-semibold <?= (int) $e['quota_remaining'] === 0 ? 'text-red-600' : '' ?>">
                        <?= esc($e['quota_remaining']) ?>
                    </span>
                    <span class="text-slate-400">/ <?= esc($e['quota']) ?></span>
                </td>
                <td class="px-5 py-3 text-right whitespace-nowrap">
                    <a href="/admin/events/<?= $e['id'] ?>/edit" class="text-indigo-600 hover:underline font-medium">Edit</a>
                    <form method="post" action="/admin/events/<?= $e['id'] ?>/delete" class="inline"
                          onsubmit="return confirm('Hapus event ini?')">
                        <?= csrf_field() ?>
                        <button class="ml-3 text-red-600 hover:underline font-medium">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
