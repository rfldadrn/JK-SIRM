<?php $role = Auth::role(); $current = $_GET['url'] ?? ''; ?>
<aside id="sidebar" class="w-64 bg-gray-900 text-white flex flex-col min-h-screen fixed lg:static z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
    <div class="p-5 border-b border-gray-700 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-lg tracking-wide">SIMR UNP</h2>
            <p class="text-xs text-gray-400 mt-1">Manajemen Risiko</p>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <?php
        $menus = [
            'dashboard' => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>','label'=>'Dashboard','roles'=>['admin','unit_kerja','pengelola','pimpinan']],
            'risiko'    => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>','label'=>'Risiko','roles'=>['admin','unit_kerja','pengelola','pimpinan']],
            'early-warning' => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>','label'=>'Early Warning','roles'=>['admin','pengelola','pimpinan']],
            'laporan'   => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>','label'=>'Laporan','roles'=>['admin','pengelola','pimpinan']],
            'notifikasi'=> ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>','label'=>'Notifikasi','roles'=>['admin','unit_kerja','pengelola','pimpinan']],
        ];

        $adminMenus = [
            'admin/users'     => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>','label'=>'Pengguna'],
            'admin/unit-kerja'=> ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>','label'=>'Unit Kerja'],
            'admin/kategori'  => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>','label'=>'Kategori'],
            'admin/threshold' => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>','label'=>'Threshold'],
            'admin/log'       => ['icon'=>'<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>','label'=>'Log Aktivitas'],
        ];

        foreach ($menus as $path => $menu):
            if (!in_array($role, $menu['roles'])) continue;
            $active = ($current === $path || str_starts_with($current, $path . '/')) ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white';
        ?>
        <a href="<?= BASE_URL ?>/<?= $path ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors <?= $active ?>">
            <?= $menu['icon'] ?>
            <span><?= $menu['label'] ?></span>
        </a>
        <?php endforeach; ?>

        <?php if ($role === 'admin'): ?>
        <div class="mt-4 pt-4 border-t border-gray-700">
            <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Administrasi</p>
            <?php foreach ($adminMenus as $path => $menu):
                $active = str_starts_with($current, $path) ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white';
            ?>
            <a href="<?= BASE_URL ?>/<?= $path ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors <?= $active ?>">
                <?= $menu['icon'] ?>
                <span><?= $menu['label'] ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </nav>
    <div class="p-4 border-t border-gray-700">
        <p class="text-sm font-medium"><?= htmlspecialchars(Auth::user()['nama'] ?? '') ?></p>
        <p class="text-xs text-gray-400 mt-0.5 capitalize"><?= str_replace('_', ' ', Auth::role() ?? '') ?></p>
    </div>
</aside>
<!-- Sidebar overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>
