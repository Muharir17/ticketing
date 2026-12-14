<?php $isEdit = $event !== null; ?>
<?= $this->extend('admin/layout', ['active' => 'events']) ?>
<?= $this->section('content') ?>

<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-1"><?= $isEdit ? 'Edit Event' : 'Tambah Event' ?></h1>
    <p class="text-sm text-slate-500 mb-6">
        <?= $isEdit ? 'Perbarui detail event' : 'Buat event baru untuk dijual' ?>
    </p>

    <?php if (isset($validation) && $validation->getErrors()): ?>
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-0.5">
                <?php foreach ($validation->getErrors() as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post"
          action="<?= $isEdit ? "/admin/events/{$event['id']}/update" : '/admin/events/store' ?>"
          class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5">
        <?= csrf_field() ?>

        <div>
            <label class="block text-sm font-medium mb-1">Judul Event</label>
            <input type="text" name="title" required
                   value="<?= esc(old('title', $event['title'] ?? '')) ?>"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal &amp; Waktu</label>
                <input type="datetime-local" name="event_date" required
                       value="<?= esc(old('event_date', isset($event) ? date('Y-m-d\TH:i', strtotime($event['event_date'])) : '')) ?>"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Lokasi</label>
                <input type="text" name="location" required
                       value="<?= esc(old('location', $event['location'] ?? '')) ?>"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Harga Tiket (Rp)</label>
                <input type="number" name="price" min="0" step="500" required
                       value="<?= esc(old('price', $event['price'] ?? '')) ?>"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kuota Tiket</label>
                <input type="number" name="quota" min="1" required
                       value="<?= esc(old('quota', $event['quota'] ?? '')) ?>"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <?php if ($isEdit): ?>
                    <p class="mt-1 text-xs text-slate-500">Sisa kuota saat ini: <?= esc($event['quota_remaining']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                <?= $isEdit ? 'Simpan Perubahan' : 'Buat Event' ?>
            </button>
            <a href="/admin/events" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
