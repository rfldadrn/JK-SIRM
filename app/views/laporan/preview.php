<?php require_once '../app/views/layouts/header.php'; ?>

<div class="flex items-center justify-between mb-4">
    <div>
        <p class="text-sm text-gray-500">Jenis: <span class="font-medium capitalize"><?= str_replace('_',' ',$laporan['jenis']) ?></span></p>
        <p class="text-sm text-gray-500">Periode: <?= $laporan['periode_awal'] ?> s/d <?= $laporan['periode_akhir'] ?></p>
    </div>
    <a href="<?= BASE_URL ?>/laporan/export-pdf/<?= $laporan['id'] ?>" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">Export PDF</a>
</div>

<div class="bg-white rounded-xl shadow-sm p-6">
    <div class="text-center mb-6 border-b pb-4">
        <h2 class="text-lg font-bold">UNIVERSITAS NEGERI PADANG</h2>
        <p class="text-sm text-gray-600">Sistem Informasi Manajemen Risiko</p>
        <hr class="mt-2 border-t-2 border-gray-800">
        <h3 class="text-base font-bold mt-3"><?= htmlspecialchars($laporan['judul']) ?></h3>
        <p class="text-xs text-gray-500">Dibuat: <?= $laporan['created_at'] ?> | Oleh: <?= htmlspecialchars($laporan['nama_pembuat'] ?? '-') ?></p>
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

    <div class="mt-6 pt-4 border-t text-center text-xs text-gray-500">
        <p>Sistem Informasi Manajemen Risiko - Universitas Negeri Padang</p>
        <p>Dicetak pada: <?= date('d/m/Y H:i') ?></p>
    </div>
</div>
<script>$(document).ready(function(){ $('#previewTable').DataTable({paging:false,language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'}}); });</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
