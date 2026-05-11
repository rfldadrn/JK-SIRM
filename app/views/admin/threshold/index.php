<?php require_once '../app/views/layouts/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="POST" action="<?= BASE_URL ?>/admin/threshold">
            <?= Helper::csrfField() ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Level</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor Min</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor Max</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Warna</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($thresholds as $i => $t): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <input type="hidden" name="ids[]" value="<?= $t['id'] ?>">
                                <span class="font-medium capitalize"><?= str_replace('_',' ',$t['level']) ?></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="number" name="skor_min[]" value="<?= $t['skor_minimal'] ?>" min="1" max="25"
                                    class="w-20 px-2 py-1 border border-gray-300 rounded text-center focus:ring-2 focus:ring-blue-500">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="number" name="skor_max[]" value="<?= $t['skor_maksimal'] ?>" min="1" max="25"
                                    class="w-20 px-2 py-1 border border-gray-300 rounded text-center focus:ring-2 focus:ring-blue-500">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="color" name="warna[]" value="<?= $t['warna_hex'] ?>"
                                    class="w-10 h-8 border border-gray-300 rounded cursor-pointer">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" name="nama_threshold[]" value="<?= htmlspecialchars($t['nama_threshold'] ?? '') ?>"
                                    class="w-full px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-6 pt-4 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
