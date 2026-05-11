<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
    <?php require_once '../app/views/layouts/sidebar.php'; ?>
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Navbar -->
        <nav class="bg-white shadow-sm px-4 md:px-6 py-3 flex items-center justify-between sticky top-0 z-40">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="font-semibold text-gray-800 text-sm md:text-base truncate"><?= $title ?? '' ?></h1>
            </div>
            <div class="flex items-center gap-2 md:gap-4">
                <!-- Notifikasi -->
                <div class="relative" id="notif-wrapper">
                    <button onclick="toggleNotif()" class="relative p-2 hover:bg-gray-100 rounded-full">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <?php if (!empty($unread_notif) && $unread_notif > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?= $unread_notif > 9 ? '9+' : $unread_notif ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-72 md:w-80 bg-white shadow-lg rounded-lg z-50 border">
                        <div class="p-3 border-b font-semibold text-sm text-gray-700 flex justify-between items-center">
                            <span>Notifikasi</span>
                            <?php if (!empty($unread_notif) && $unread_notif > 0): ?>
                            <a href="<?= BASE_URL ?>/notifikasi/readAll" class="text-xs text-blue-600 hover:underline">Tandai semua dibaca</a>
                            <?php endif; ?>
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            <?php if (!empty($latest_notif)): foreach ($latest_notif as $n): ?>
                            <a href="<?= BASE_URL ?>/notifikasi/read/<?= $n['id'] ?>?redirect=<?= urlencode($n['action_url'] ?? BASE_URL . '/notifikasi') ?>"
                               class="block px-4 py-3 hover:bg-gray-50 border-b <?= $n['is_read'] ? '' : 'bg-blue-50' ?>">
                                <p class="text-sm font-medium text-gray-800 truncate"><?= htmlspecialchars($n['judul']) ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?= Helper::formatTanggal($n['created_at']) ?></p>
                            </a>
                            <?php endforeach; else: ?>
                            <p class="p-4 text-sm text-gray-500 text-center">Tidak ada notifikasi</p>
                            <?php endif; ?>
                        </div>
                        <a href="<?= BASE_URL ?>/notifikasi" class="block p-3 text-center text-sm text-blue-600 border-t hover:bg-gray-50">Lihat semua</a>
                    </div>
                </div>
                <!-- User info -->
                <span class="hidden md:inline text-sm text-gray-600"><?= htmlspecialchars(Auth::user()['nama'] ?? '') ?></span>
                <a href="<?= BASE_URL ?>/auth/logout" class="text-sm text-red-500 hover:underline">Logout</a>
            </div>
        </nav>

        <!-- Flash messages -->
        <?php foreach (['success','error','info','warning'] as $type):
            $msg = Session::getFlash($type); if (!$msg) continue;
            $colors = ['success'=>'green','error'=>'red','info'=>'blue','warning'=>'yellow'];
            $c = $colors[$type]; ?>
        <div class="mx-4 md:mx-6 mt-4 p-3 rounded-lg bg-<?=$c?>-50 text-<?=$c?>-800 border border-<?=$c?>-200 text-sm flex items-center justify-between flash-msg">
            <span><?= htmlspecialchars($msg) ?></span>
            <button onclick="this.parentElement.remove()" class="text-<?=$c?>-600 hover:text-<?=$c?>-800 ml-2">&times;</button>
        </div>
        <?php endforeach; ?>

        <main class="flex-1 p-4 md:p-6">
