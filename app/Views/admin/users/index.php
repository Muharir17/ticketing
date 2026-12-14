<?= $this->extend('admin/layout', ['active' => 'users']) ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold">Users</h1>
        <p class="text-sm text-slate-500"><?= count($users) ?> pengguna terdaftar</p>
    </div>
    <div class="flex gap-2">
        <?php foreach ([null => 'Semua', 'customer' => 'Customer', 'officer' => 'Officer', 'admin' => 'Admin'] as $key => $label): ?>
            <a href="/admin/users<?= $key ? "?role=$key" : '' ?>"
               class="rounded-lg px-3 py-1.5 text-sm font-medium transition
                      <?= ($role ?? null) === $key ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-300 text-slate-600 hover:bg-slate-50' ?>">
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
                <th class="px-5 py-3 font-medium">Nama</th>
                <th class="px-5 py-3 font-medium">Email</th>
                <th class="px-5 py-3 font-medium">Role</th>
                <th class="px-5 py-3 font-medium">Terdaftar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
        <?php foreach ($users as $u): ?>
            <?php $badge = match ($u['role']) {
                'admin'    => 'bg-purple-100 text-purple-700',
                'officer'  => 'bg-blue-100 text-blue-700',
                default    => 'bg-slate-100 text-slate-600',
            }; ?>
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-mono">#<?= esc($u['id']) ?></td>
                <td class="px-5 py-3 font-medium"><?= esc($u['name']) ?></td>
                <td class="px-5 py-3 text-slate-600"><?= esc($u['email']) ?></td>
                <td class="px-5 py-3">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $badge ?>">
                        <?= esc(strtoupper($u['role'])) ?>
                    </span>
                </td>
                <td class="px-5 py-3 text-slate-500 text-xs"><?= esc($u['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
