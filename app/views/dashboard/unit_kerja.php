<?php require_once '../app/views/layouts/header.php'; ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Risiko</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_risiko ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Risiko Aktif</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $risiko_aktif ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500">
        <p class="text-sm text-gray-500">Draft</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $risiko_draft ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-cyan-500">
        <p class="text-sm text-gray-500">Selesai</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $risiko_selesai ?></p>
    </div>
</div>

<div class="flex items-center justify-between mb-4">
    <h3 class="font-semibold text-gray-800">Risiko Unit Anda</h3>
    <a href="<?= BASE_URL ?>/risiko/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
        + Input Risiko Baru
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($risiko_list['data'])): foreach ($risiko_list['data'] as $r): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs"><?= htmlspecialchars($r['kode_risiko']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($r['judul']) ?></td>
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-1 rounded text-xs text-white" style="background-color:<?= $r['warna_hex'] ?>"><?= htmlspecialchars($r['nama_kategori']) ?></span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <?php if ($r['skor_risiko']): ?>
                        <span class="inline-block px-2 py-1 rounded text-xs font-bold text-white" style="background-color:<?= Helper::getWarnaBySkor((int)$r['skor_risiko']) ?>">
                            <?= $r['skor_risiko'] ?>
                        </span>
                        <?php else: ?>
                        <span class="text-gray-400">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium text-white" style="background-color:<?= Helper::getWarnaStatus($r['status']) ?>">
                            <?= Helper::getLabelStatus($r['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="<?= BASE_URL ?>/risiko/detail/<?= $r['id'] ?>" class="text-blue-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data risiko</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
