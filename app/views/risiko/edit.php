<?php require_once '../app/views/layouts/header.php'; ?>

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="mb-4">
            <span class="text-sm text-gray-500">Kode: <strong><?= htmlspecialchars($risiko['kode_risiko']) ?></strong></span>
            <?php if ($risiko['catatan_penolakan']): ?>
            <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
                <strong>Catatan Penolakan:</strong> <?= htmlspecialchars($risiko['catatan_penolakan']) ?>
            </div>
            <?php endif; ?>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/risiko/update/<?= $risiko['id'] ?>" enctype="multipart/form-data">
            <?= Helper::csrfField() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Risiko <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" required minlength="10" maxlength="200"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="<?= htmlspecialchars($risiko['judul']) ?>">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" rows="3" required minlength="20"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($risiko['deskripsi']) ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <?php foreach ($kategori as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $risiko['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                    <select name="tahun" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <?php for ($y = date('Y') + 1; $y >= date('Y') - 2; $y--): ?>
                        <option value="<?= $y ?>" <?= $risiko['tahun'] == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-red-500">*</span></label>
                    <select name="semester" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="1" <?= $risiko['semester'] == 1 ? 'selected' : '' ?>>Semester 1</option>
                        <option value="2" <?= $risiko['semester'] == 2 ? 'selected' : '' ?>>Semester 2</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penyebab</label>
                    <textarea name="penyebab" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($risiko['penyebab'] ?? '') ?></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dampak Potensial</label>
                    <textarea name="dampak_potensial" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($risiko['dampak_potensial'] ?? '') ?></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lampiran (PDF/DOC/DOCX, maks 5MB)</label>
                    <?php if ($risiko['file_lampiran']): ?>
                    <p class="text-xs text-gray-500 mb-1">File saat ini: <a href="<?= UPLOAD_URL . $risiko['file_lampiran'] ?>" target="_blank" class="text-blue-600 hover:underline"><?= basename($risiko['file_lampiran']) ?></a></p>
                    <?php endif; ?>
                    <input type="file" name="file_lampiran" accept=".pdf,.doc,.docx"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t">
                <button type="submit" name="aksi" value="draft" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2.5 rounded-lg text-sm transition-colors">
                    Simpan sebagai Draft
                </button>
                <button type="submit" name="aksi" value="ajukan" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm transition-colors">
                    Simpan & Ajukan
                </button>
                <a href="<?= BASE_URL ?>/risiko/detail/<?= $risiko['id'] ?>" class="text-center text-gray-600 hover:text-gray-800 px-6 py-2.5 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
