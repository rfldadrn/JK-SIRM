<?php require_once '../app/views/layouts/header.php'; ?>

<div class="bg-white rounded-xl shadow-sm p-4 mb-4">
    <form method="GET" action="<?= BASE_URL ?>/admin/log" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="user" placeholder="Nama user..." value="<?= htmlspecialchars($_GET['user'] ?? '') ?>"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
        <input type="text" name="aksi" placeholder="Aksi..." value="<?= htmlspecialchars($_GET['aksi'] ?? '') ?>"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
        <input type="date" name="tanggal" value="<?= htmlspecialchars($_GET['tanggal'] ?? '') ?>"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Tabel</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($logs as $l): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-xs whitespace-nowrap"><?= $l['created_at'] ?></td>
                    <td class="px-4 py-3 text-xs"><?= htmlspecialchars($l['nama_user'] ?? 'System') ?></td>
                    <td class="px-4 py-3 text-xs"><?= htmlspecialchars($l['aksi']) ?></td>
                    <td class="px-4 py-3 text-xs hidden md:table-cell"><?= htmlspecialchars($l['tabel_target'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-xs font-mono hidden lg:table-cell"><?= htmlspecialchars($l['ip_address'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($pagination)): ?>
    <div class="px-4 py-3 border-t"><?= $pagination ?></div>
    <?php endif; ?>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
