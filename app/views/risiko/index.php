<?php require_once '../app/views/layouts/header.php'; ?>

<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-3">
    <div>
        <p class="text-sm text-gray-500">Total: <?= $risiko['total'] ?> risiko</p>
    </div>
    <?php if (in_array(Auth::role(), ['admin','unit_kerja','pengelola'])): ?>
    <a href="<?= BASE_URL ?>/risiko/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors whitespace-nowrap">
        + Input Risiko Baru
    </a>
    <?php endif; ?>
</div>

<!-- Filter -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-4">
    <form method="GET" action="<?= BASE_URL ?>/risiko" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" placeholder="Cari judul/kode..." value="<?= htmlspecialchars($filter['search'] ?? '') ?>"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Status</option>
            <?php foreach (['draft','diajukan','direview','disetujui','ditolak','selesai'] as $s): ?>
            <option value="<?= $s ?>" <?= ($filter['status'] ?? '') === $s ? 'selected' : '' ?>><?= Helper::getLabelStatus($s) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="kategori_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Kategori</option>
            <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>" <?= ($filter['kategori_id'] ?? '') == $k['id'] ? 'selected' : '' ?>><?= htmlspecialchars($k['nama']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (Auth::role() !== 'unit_kerja'): ?>
        <select name="unit_kerja_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Unit</option>
            <?php foreach ($units as $u): ?>
            <option value="<?= $u['id'] ?>" <?= ($filter['unit_kerja_id'] ?? '') == $u['id'] ? 'selected' : '' ?>><?= htmlspecialchars($u['nama_unit']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php endif; ?>
        <div class="flex gap-2">
            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg text-sm transition-colors flex-1">Filter</button>
            <a href="<?= BASE_URL ?>/risiko" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm transition-colors">Reset</a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="risikoTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Unit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Kategori</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Level</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($risiko['data'])): foreach ($risiko['data'] as $r): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-mono text-xs whitespace-nowrap"><?= htmlspecialchars($r['kode_risiko']) ?></td>
                    <td class="px-4 py-3 max-w-xs truncate"><?= htmlspecialchars($r['judul']) ?></td>
                    <td class="px-4 py-3 text-xs hidden md:table-cell"><?= htmlspecialchars($r['nama_unit']) ?></td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-block px-2 py-0.5 rounded text-xs text-white" style="background-color:<?= $r['warna_hex'] ?>">
                            <?= htmlspecialchars($r['nama_kategori']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <?php if ($r['skor_risiko']): ?>
                        <span class="inline-block w-8 h-8 leading-8 rounded text-xs font-bold text-white text-center" style="background-color:<?= Helper::getWarnaBySkor((int)$r['skor_risiko']) ?>">
                            <?= $r['skor_risiko'] ?>
                        </span>
                        <?php else: ?><span class="text-gray-400">-</span><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <?php if ($r['level_risiko']): ?>
                        <span class="inline-block px-2 py-0.5 rounded text-xs font-medium text-white" style="background-color:<?= Helper::getWarnaBySkor((int)$r['skor_risiko']) ?>">
                            <?= Helper::getLabelLevel($r['level_risiko']) ?>
                        </span>
                        <?php else: ?><span class="text-gray-400">-</span><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium text-white" style="background-color:<?= Helper::getWarnaStatus($r['status']) ?>">
                            <?= Helper::getLabelStatus($r['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <a href="<?= BASE_URL ?>/risiko/detail/<?= $r['id'] ?>" class="text-blue-600 hover:underline text-xs">Detail</a>
                        <?php if (in_array($r['status'], ['draft','ditolak']) && ($r['pemilik_risiko_id'] == Auth::id() || Auth::role() === 'admin')): ?>
                        <a href="<?= BASE_URL ?>/risiko/edit/<?= $r['id'] ?>" class="text-yellow-600 hover:underline text-xs ml-2">Edit</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Tidak ada data risiko ditemukan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    $params = http_build_query(array_filter($filter));
    $baseUrl = BASE_URL . '/risiko' . ($params ? '?' . $params : '');
    echo Helper::renderPagination($risiko, $baseUrl);
    ?>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
