<?php require_once '../app/views/layouts/header.php'; ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Risiko</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_risiko ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-red-500">
        <p class="text-sm text-gray-500">Risiko Kritis</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $risiko_kritis ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">% Termitigasi</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $pct_termitigasi ?>%</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-cyan-500">
        <p class="text-sm text-gray-500">Risiko Selesai</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $risiko_selesai ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Distribusi Level</h3>
        <canvas id="chartLevel" height="250"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Top 10 Unit Kerja</h3>
        <canvas id="chartUnit" height="250"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Tren 12 Bulan</h3>
        <canvas id="chartTren" height="250"></canvas>
    </div>
</div>

<!-- Top 10 Risiko Tertinggi -->
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4">Top 10 Risiko Tertinggi</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Skor</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Level</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($top10 as $i => $r): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><?= $i + 1 ?></td>
                    <td class="px-4 py-3 font-mono text-xs"><?= htmlspecialchars($r['kode_risiko']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($r['judul']) ?></td>
                    <td class="px-4 py-3 text-xs"><?= htmlspecialchars($r['nama_unit']) ?></td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block px-2 py-1 rounded text-xs font-bold text-white" style="background-color:<?= Helper::getWarnaBySkor((int)$r['skor_risiko']) ?>">
                            <?= $r['skor_risiko'] ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block px-2 py-1 rounded text-xs font-bold text-white" style="background-color:<?= Helper::getWarnaBySkor((int)$r['skor_risiko']) ?>">
                            <?= Helper::getLabelLevel($r['level_risiko']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block px-2 py-1 rounded-full text-xs text-white" style="background-color:<?= Helper::getWarnaStatus($r['status']) ?>">
                            <?= Helper::getLabelStatus($r['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="<?= BASE_URL ?>/risiko/detail/<?= $r['id'] ?>" class="text-blue-600 hover:underline text-xs">Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($top10)): ?>
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const levelData = <?= json_encode($per_level) ?>;
const levelColors = {'sangat_rendah':'#22C55E','rendah':'#86EFAC','sedang':'#FCD34D','tinggi':'#F97316','sangat_tinggi':'#EF4444'};
const levelLabels = {'sangat_rendah':'Sangat Rendah','rendah':'Rendah','sedang':'Sedang','tinggi':'Tinggi','sangat_tinggi':'Sangat Tinggi'};

new Chart(document.getElementById('chartLevel'), {
    type: 'pie',
    data: { labels: levelData.map(d => levelLabels[d.level_risiko] || d.level_risiko), datasets: [{ data: levelData.map(d => d.total), backgroundColor: levelData.map(d => levelColors[d.level_risiko] || '#6B7280') }] },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

const unitData = <?= json_encode($per_unit) ?>;
new Chart(document.getElementById('chartUnit'), {
    type: 'bar',
    data: { labels: unitData.map(d => d.nama_unit), datasets: [{ label: 'Jumlah', data: unitData.map(d => d.total), backgroundColor: '#3B82F6', borderRadius: 5 }] },
    options: { responsive: true, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

const trenData = <?= json_encode($tren) ?>;
new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: { labels: trenData.map(d => d.bulan), datasets: [{ label: 'Risiko Baru', data: trenData.map(d => d.total), borderColor: '#3B82F6', backgroundColor: 'rgba(59,130,246,0.1)', fill: true, tension: 0.3 }] },
    options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }, plugins: { legend: { display: false } } }
});
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
