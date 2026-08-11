<?php require_once '../app/views/layouts/header.php'; ?>

<?php
$template = $report_template ?? null;
$logoUrl = $letterhead['logo_web_path'] ?? '';
$logoPath = $letterhead['logo_fs_path'] ?? '';
$hasLogo = $logoPath && is_file($logoPath);
?>

<div class="flex items-center justify-between mb-4">
    <div>
        <p class="text-sm text-gray-500">Jenis: <span class="font-medium"><?= htmlspecialchars($jenis_text ?? str_replace('_',' ',$laporan['jenis'])) ?></span></p>
        <p class="text-sm text-gray-500">Periode: <?= $laporan['periode_awal'] ?> s/d <?= $laporan['periode_akhir'] ?></p>
    </div>
    <a href="<?= BASE_URL ?>/laporan/export-pdf/<?= $laporan['id'] ?>" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">Export PDF</a>
</div>

<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="mb-6 border-b-4 border-double border-gray-800 pb-4">
        <div class="grid grid-cols-[88px_1fr_88px] items-center gap-2">
            <div class="flex justify-start">
                <?php if ($hasLogo): ?>
                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo Instansi" class="h-20 w-20 object-contain">
                <?php else: ?>
                <div class="h-20 w-20 border border-dashed border-gray-400 text-gray-500 text-[10px] flex items-center justify-center">LOGO</div>
                <?php endif; ?>
            </div>
            <div class="text-center">
                <h2 class="text-lg font-bold leading-tight"><?= htmlspecialchars($letterhead['institution'] ?? 'UNIVERSITAS NEGERI PADANG') ?></h2>
                <p class="text-sm font-semibold text-gray-700 leading-tight"><?= htmlspecialchars($letterhead['unit'] ?? 'SISTEM INFORMASI MANAJEMEN RISIKO') ?></p>
                <p class="text-xs text-gray-600 leading-tight"><?= htmlspecialchars($letterhead['system'] ?? 'SIMR') ?></p>
                <p class="text-xs text-gray-500 leading-tight mt-1"><?= htmlspecialchars($letterhead['address'] ?? 'Jl. Prof. Dr. Hamka, Air Tawar, Kota Padang, Sumatera Barat') ?></p>
            </div>
            <div></div>
        </div>
        <h3 class="text-base font-bold mt-4 text-center"><?= htmlspecialchars($laporan['judul']) ?></h3>
        <p class="text-xs text-gray-500 text-center mt-1">Dibuat: <?= $laporan['created_at'] ?> | Oleh: <?= htmlspecialchars($laporan['nama_pembuat'] ?? '-') ?></p>
    </div>

    <?php if (!empty($data)): ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm border" id="previewTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border px-3 py-2 text-xs">No</th>
                    <th class="border px-3 py-2 text-xs">Kode</th>
                    <th class="border px-3 py-2 text-xs">Nama Risiko</th>
                    <th class="border px-3 py-2 text-xs hidden md:table-cell">Unit</th>
                    <th class="border px-3 py-2 text-xs hidden md:table-cell">Kategori</th>
                    <th class="border px-3 py-2 text-xs">Skor</th>
                    <th class="border px-3 py-2 text-xs">Level</th>
                    <th class="border px-3 py-2 text-xs hidden lg:table-cell">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $i => $r): ?>
                <tr>
                    <td class="border px-3 py-2 text-center text-xs"><?= $i+1 ?></td>
                    <td class="border px-3 py-2 text-xs font-mono"><?= htmlspecialchars($r['kode_risiko'] ?? '-') ?></td>
                    <td class="border px-3 py-2 text-xs"><?= htmlspecialchars($r['judul'] ?? $r['nama_risiko'] ?? '-') ?></td>
                    <td class="border px-3 py-2 text-xs hidden md:table-cell"><?= htmlspecialchars($r['nama_unit'] ?? '-') ?></td>
                    <td class="border px-3 py-2 text-xs hidden md:table-cell"><?= htmlspecialchars($r['nama_kategori'] ?? '-') ?></td>
                    <td class="border px-3 py-2 text-center text-xs"><?= $r['skor_risiko'] ?? '-' ?></td>
                    <td class="border px-3 py-2 text-center text-xs">
                        <span class="px-2 py-0.5 rounded text-white text-xs" style="background-color:<?= Helper::getWarnaBySkor($r['skor_risiko'] ?? 0) ?>">
                            <?= Helper::getLabelLevel(Helper::getLevelFromSkor($r['skor_risiko'] ?? 0)) ?>
                        </span>
                    </td>
                    <td class="border px-3 py-2 text-center text-xs capitalize hidden lg:table-cell"><?= $r['status'] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <p class="text-center text-gray-500 py-8">Tidak ada data untuk periode ini.</p>
    <?php endif; ?>

    <?php if ($template === 'risk_heatmap' && !empty($reportData['heatmap_matrix'])): ?>
    <div class="mt-8 border-t pt-5">
        <h4 class="text-sm font-semibold mb-3">Peta Risiko (Risk Heatmap)</h4>
        <div class="overflow-x-auto">
            <table class="w-full max-w-3xl text-sm border mx-auto">
                <thead>
                    <tr>
                        <th class="border px-3 py-2 text-xs" rowspan="2">Dampak \ Kemungkinan</th>
                        <th class="border px-3 py-2 text-xs text-center" colspan="5">Kemungkinan</th>
                    </tr>
                    <tr>
                        <?php for ($k = 1; $k <= 5; $k++): ?>
                        <th class="border px-3 py-2 text-xs text-center"><?= $k ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($d = 5; $d >= 1; $d--): ?>
                    <tr>
                        <th class="border px-3 py-2 text-xs text-center"><?= $d ?></th>
                        <?php for ($k = 1; $k <= 5; $k++): ?>
                        <?php $count = (int)($reportData['heatmap_matrix'][$d][$k] ?? 0); ?>
                        <td class="border px-3 py-2 text-center font-semibold text-xs" style="background-color: <?= RiskMatrix::getColor($k, $d) ?>">
                            <?= $count ?>
                        </td>
                        <?php endfor; ?>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="mt-8 pt-4 border-t">
        <div class="flex justify-end">
            <div class="w-full max-w-xs text-center text-sm">
                <p class="text-xs text-gray-600">Padang, <?= date('d/m/Y') ?></p>
                <p class="text-xs text-gray-600 mb-16">Penanggung Jawab Laporan</p>
                <p class="font-semibold underline"><?= htmlspecialchars($signatory['name'] ?? '........................................') ?></p>
                <p class="text-xs text-gray-600 mt-1"><?= htmlspecialchars($signatory['title'] ?? 'Penanggung Jawab') ?></p>
            </div>
        </div>
    </div>

    <div class="mt-5 pt-4 border-t text-center text-xs text-gray-500">
        <p>Sistem Informasi Manajemen Risiko - Universitas Negeri Padang</p>
        <p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
    </div>
</div>
<script>$(document).ready(function(){ $('#previewTable').DataTable({paging:false,language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'}}); });</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
