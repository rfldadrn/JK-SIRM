<?php require_once '../app/views/layouts/header.php'; ?>

<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form method="POST" action="<?= BASE_URL ?>/laporan/generate">
            <?= Helper::csrfField() ?>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Laporan <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Laporan <span class="text-red-500">*</span></label>
                    <select name="jenis_laporan" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="ringkasan_eksekutif">Ringkasan Eksekutif</option>
                        <option value="per_unit">Laporan Per Unit</option>
                        <option value="per_kategori">Laporan Per Kategori</option>
                        <option value="tren_risiko">Tren Risiko</option>
                        <option value="kinerja_mitigasi">Kinerja Mitigasi</option>
                        <option value="risk_register_per_unit">Laporan Risk Register (Per Unit)</option>
                        <option value="profil_risiko_universitas">Laporan Profil Risiko Universitas (Gabungan)</option>
                        <option value="risk_heatmap">Laporan Visualisasi Peta Risiko (Risk Heatmap)</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Periode Awal <span class="text-red-500">*</span></label>
                        <input type="date" name="periode_awal" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Periode Akhir <span class="text-red-500">*</span></label>
                        <input type="date" name="periode_akhir" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Kerja</label>
                    <select name="unit_kerja_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Unit</option>
                        <?php foreach ($units as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nama_unit']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 mt-6 pt-4 border-t">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm">Generate</button>
                <a href="<?= BASE_URL ?>/laporan" class="text-gray-600 hover:text-gray-800 px-6 py-2 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
