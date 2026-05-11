<?php require_once '../app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500"><?= $unread_notif ?> belum dibaca</p>
    <?php if ($unread_notif > 0): ?>
    <form method="POST" action="<?= BASE_URL ?>/notifikasi/readAll">
        <?= Helper::csrfField() ?>
        <button type="submit" class="text-blue-600 hover:underline text-sm">Tandai Semua Dibaca</button>
    </form>
    <?php endif; ?>
</div>

<div class="space-y-2">
    <?php if (empty($notifikasis)): ?>
    <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500">Tidak ada notifikasi.</div>
    <?php endif; ?>
    <?php foreach ($notifikasis as $n): ?>
    <div class="bg-white rounded-xl shadow-sm p-4 flex items-start gap-3 <?= !$n['is_read'] ? 'border-l-4 border-blue-500' : '' ?>">
        <div class="flex-1">
            <p class="text-sm <?= !$n['is_read'] ? 'font-semibold' : 'text-gray-600' ?>"><?= htmlspecialchars($n['judul']) ?></p>
            <p class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($n['pesan']) ?></p>
            <p class="text-xs text-gray-400 mt-1"><?= Helper::formatTanggal($n['created_at']) ?></p>
        </div>
        <?php if (!$n['is_read']): ?>
        <form method="POST" action="<?= BASE_URL ?>/notifikasi/read/<?= $n['id'] ?>">
            <?= Helper::csrfField() ?>
            <button type="submit" class="text-xs text-blue-600 hover:underline whitespace-nowrap">Tandai Dibaca</button>
        </form>
        <?php endif; ?>
        <?php if (!empty($n['action_url'])): ?>
        <a href="<?= htmlspecialchars($n['action_url']) ?>" class="text-xs text-green-600 hover:underline whitespace-nowrap">Lihat</a>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<?php if (!empty($pagination)): ?>
<div class="mt-4"><?= $pagination ?></div>
<?php endif; ?>

<?php require_once '../app/views/layouts/footer.php'; ?>
