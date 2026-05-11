<?php require_once '../app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500">Total: <?= count($users) ?> pengguna</p>
    <a href="<?= BASE_URL ?>/admin/users/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Pengguna</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="usersTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Unit Kerja</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($users as $u): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium"><?= htmlspecialchars($u['nama']) ?></td>
                    <td class="px-4 py-3 text-xs"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="px-2 py-0.5 rounded text-xs capitalize bg-blue-100 text-blue-700"><?= str_replace('_',' ',$u['role']) ?></span>
                    </td>
                    <td class="px-4 py-3 text-xs hidden lg:table-cell"><?= htmlspecialchars($u['nama_unit'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs <?= $u['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <a href="<?= BASE_URL ?>/admin/users/edit/<?= $u['id'] ?>" class="text-blue-600 hover:underline text-xs">Edit</a>
                        <?php if ($u['id'] != Auth::id()): ?>
                        <form method="POST" action="<?= BASE_URL ?>/admin/users/toggle/<?= $u['id'] ?>" class="inline">
                            <?= Helper::csrfField() ?>
                            <button type="submit" class="text-xs ml-2 <?= $u['is_active'] ? 'text-red-600' : 'text-green-600' ?> hover:underline"
                                onclick="return confirm('<?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?> user ini?')">
                                <?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>$(document).ready(function(){ $('#usersTable').DataTable({language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'}}); });</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
