<?php require_once '../app/views/layouts/header.php'; ?>

<?php
function getJenisLaporanText(array $laporan): string {
    $labels = [
        'ringkasan_eksekutif'       => 'Ringkasan Eksekutif',
        'per_unit'                  => 'Laporan Per Unit Kerja',
        'per_kategori'              => 'Laporan Per Kategori',
        'tren_risiko'               => 'Tren Risiko',
        'kinerja_mitigasi'          => 'Kinerja Mitigasi',
        'custom'                    => 'Laporan Custom',
        'risk_register_per_unit'    => 'Laporan Risk Register (Per Unit)',
        'profil_risiko_universitas' => 'Laporan Profil Risiko Universitas (Gabungan)',
        'risk_heatmap'              => 'Laporan Visualisasi Peta Risiko (Risk Heatmap)',
    ];

    $template = null;
    if (!empty($laporan['parameter'])) {
        $parameter = json_decode((string)$laporan['parameter'], true);
        if (is_array($parameter) && !empty($parameter['report_template'])) {
            $template = (string)$parameter['report_template'];
        }
    }

    $jenis = $template ?: (string)$laporan['jenis'];
    return $labels[$jenis] ?? ucwords(str_replace('_', ' ', $jenis));
}
?>

<div class="flex items-center justify-between mb-4">
    <p class="text-sm text-gray-500">Total: <?= count($laporans) ?> laporan</p>
    <?php if (in_array(Auth::role(), ['admin','pengelola'])): ?>
    <a href="<?= BASE_URL ?>/laporan/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">+ Generate Laporan</a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="laporanTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Jenis</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Periode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Unit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Tanggal</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($laporans as $l): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium"><?= htmlspecialchars($l['judul']) ?></td>
                    <td class="px-4 py-3 text-xs hidden md:table-cell"><?= htmlspecialchars(getJenisLaporanText($l)) ?></td>
                    <td class="px-4 py-3 text-xs hidden lg:table-cell"><?= $l['periode_awal'] ?> s/d <?= $l['periode_akhir'] ?></td>
                    <td class="px-4 py-3 text-xs hidden lg:table-cell"><?= htmlspecialchars($l['nama_unit'] ?? 'Semua') ?></td>
                    <td class="px-4 py-3 text-xs hidden md:table-cell"><?= $l['created_at'] ?></td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <a href="<?= BASE_URL ?>/laporan/preview/<?= $l['id'] ?>" class="text-blue-600 hover:underline text-xs">Lihat</a>
                        <a href="<?= BASE_URL ?>/laporan/export-pdf/<?= $l['id'] ?>" class="text-green-600 hover:underline text-xs ml-2">PDF</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>$(document).ready(function(){ $('#laporanTable').DataTable({language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'}}); });</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
