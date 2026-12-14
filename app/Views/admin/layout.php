<?php
/** @var string $title judul halaman */
$title  = $title ?? 'Admin SmartPass';
$active = $active ?? '';
$menu   = [
    'dashboard' => ['Dashboard', '/admin', 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10'],
    'events'    => ['Events', '/admin/events', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
    'orders'    => ['Orders', '/admin/orders', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
    'tickets'   => ['Tickets', '/admin/tickets', 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
    'users'     => ['Users', '/admin/users', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> — SmartPass Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: '#4f46e5' } } } }
    </script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-60 bg-slate-900 text-slate-300 flex flex-col shrink-0">
        <div class="px-5 py-5 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                <div>
                    <p class="font-bold text-white leading-tight">SmartPass</p>
                    <p class="text-xs text-slate-500">Admin Panel</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1">
            <?php foreach ($menu as $key => [$label, $url, $icon]): ?>
                <a href="<?= $url ?>"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                          <?= $active === $key ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $icon ?>"/></svg>
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="px-4 py-4 border-t border-slate-800 text-xs text-slate-500">
            <?= esc(session()->get('admin_name') ?? 'Admin') ?>
            <a href="/admin/logout" class="block mt-1 text-red-400 hover:text-red-300 font-medium">Keluar →</a>
        </div>
    </aside>

    <!-- Konten utama -->
    <main class="flex-1 p-8 overflow-x-auto">
        <?php if ($msg = session()->getFlashdata('success')): ?>
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"><?= esc($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = session()->getFlashdata('error')): ?>
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><?= esc($msg) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>
</body>
</html>
