<?php require_once '../app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500">Total: <?= count($units) ?> unit</p>
    <a href="<?= BASE_URL ?>/admin/unit-kerja/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Unit</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="unitTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Jenis</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($units as $u): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs"><?= htmlspecialchars($u['kode_unit']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($u['nama_unit']) ?></td>
                    <td class="px-4 py-3 capitalize text-xs hidden md:table-cell"><?= $u['jenis_unit'] ?></td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded-full text-xs <?= $u['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="<?= BASE_URL ?>/admin/unit-kerja/edit/<?= $u['id'] ?>" class="text-blue-600 hover:underline text-xs">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>$(document).ready(function(){ $('#unitTable').DataTable({language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'}}); });</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
