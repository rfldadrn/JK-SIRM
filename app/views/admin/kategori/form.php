<?php require_once '../app/views/layouts/header.php'; ?>

<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="POST" action="<?= BASE_URL ?>/admin/kategori/<?= $kategori ? 'update/' . $kategori['id'] : 'store' ?>">
            <?= Helper::csrfField() ?>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-red-500">*</span></label>
                    <input type="text" name="kode" required maxlength="10"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        value="<?= htmlspecialchars($kategori['kode'] ?? '') ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" required maxlength="100"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        value="<?= htmlspecialchars($kategori['nama'] ?? '') ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($kategori['deskripsi'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Warna</label>
                    <input type="color" name="warna_hex" value="<?= $kategori['warna_hex'] ?? '#6B7280' ?>"
                        class="w-16 h-10 border border-gray-300 rounded cursor-pointer">
                </div>
                <?php if ($kategori): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="is_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="1" <?= $kategori['is_active'] ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= !$kategori['is_active'] ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            <div class="flex gap-3 mt-6 pt-4 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm">Simpan</button>
                <a href="<?= BASE_URL ?>/admin/kategori" class="text-gray-600 hover:text-gray-800 px-6 py-2 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
