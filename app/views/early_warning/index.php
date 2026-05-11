<?php require_once '../app/views/layouts/header.php'; ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-red-600"><?= $stats['sangat_tinggi'] ?? 0 ?></p>
        <p class="text-sm text-red-600">Sangat Tinggi</p>
    </div>
    <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-orange-600"><?= $stats['tinggi'] ?? 0 ?></p>
        <p class="text-sm text-orange-600">Tinggi</p>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
        <p class="text-3xl font-bold text-yellow-600"><?= $stats['sedang'] ?? 0 ?></p>
        <p class="text-sm text-yellow-600">Sedang</p>
    </div>
</div>

<?php if (!empty($heatmap)): ?>
<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <h3 class="text-sm font-semibold text-gray-700 mb-3">Risk Heatmap (5x5)</h3>
    <?= RiskMatrix::renderHeatmap() ?>
</div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="p-4 border-b">
        <h3 class="text-sm font-semibold text-gray-700">Risiko dengan Early Warning</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="ewsTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Risiko</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Unit</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Level</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Mitigasi Aktif</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($ewsData as $r): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs"><?= htmlspecialchars($r['kode_risiko']) ?></td>
                    <td class="px-4 py-3 text-xs"><?= htmlspecialchars($r['judul'] ?? '') ?></td>
                    <td class="px-4 py-3 text-xs hidden md:table-cell"><?= htmlspecialchars($r['nama_unit'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-center font-bold"><?= $r['skor_risiko'] ?></td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-white text-xs" style="background-color:<?= Helper::getWarnaBySkor($r['skor_risiko']) ?>">
                            <?= Helper::getLevelFromSkor($r['skor_risiko']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center text-xs hidden md:table-cell"><?= $r['mitigasi_count'] ?? 0 ?></td>
                    <td class="px-4 py-3 text-center">
                        <a href="<?= BASE_URL ?>/risiko/detail/<?= $r['id'] ?>" class="text-blue-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>$(document).ready(function(){ $('#ewsTable').DataTable({order:[[3,'desc']],language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'}}); });</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
