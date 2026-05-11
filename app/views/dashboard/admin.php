<?php require_once '../app/views/layouts/header.php'; ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Pengguna</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_users ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Total Risiko</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_risiko ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
        <p class="text-sm text-gray-500">Unit Kerja Aktif</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_unit ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500">
        <p class="text-sm text-gray-500">Kategori Risiko</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_kategori ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Distribusi Level -->
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Distribusi Level Risiko</h3>
        <canvas id="chartLevel" height="200"></canvas>
    </div>
    <!-- Risiko per Unit -->
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Risiko per Unit Kerja</h3>
        <canvas id="chartUnit" height="200"></canvas>
    </div>
</div>

<!-- Status breakdown -->
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4">Risiko per Status</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
        <?php foreach ($risiko_by_status as $s): ?>
        <div class="text-center p-3 rounded-lg" style="background-color: <?= Helper::getWarnaStatus($s['status']) ?>15; border: 1px solid <?= Helper::getWarnaStatus($s['status']) ?>40">
            <p class="text-2xl font-bold" style="color: <?= Helper::getWarnaStatus($s['status']) ?>"><?= $s['total'] ?></p>
            <p class="text-xs text-gray-600 mt-1"><?= Helper::getLabelStatus($s['status']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
const levelData = <?= json_encode($per_level) ?>;
const levelColors = {'sangat_rendah':'#22C55E','rendah':'#86EFAC','sedang':'#FCD34D','tinggi':'#F97316','sangat_tinggi':'#EF4444'};
const levelLabels = {'sangat_rendah':'Sangat Rendah','rendah':'Rendah','sedang':'Sedang','tinggi':'Tinggi','sangat_tinggi':'Sangat Tinggi'};

new Chart(document.getElementById('chartLevel'), {
    type: 'doughnut',
    data: {
        labels: levelData.map(d => levelLabels[d.level_risiko] || d.level_risiko),
        datasets: [{
            data: levelData.map(d => d.total),
            backgroundColor: levelData.map(d => levelColors[d.level_risiko] || '#6B7280'),
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

const unitData = <?= json_encode($per_unit) ?>;
new Chart(document.getElementById('chartUnit'), {
    type: 'bar',
    data: {
        labels: unitData.map(d => d.nama_unit),
        datasets: [{
            label: 'Jumlah Risiko',
            data: unitData.map(d => d.total),
            backgroundColor: '#3B82F6',
            borderRadius: 5,
        }]
    },
    options: {
        responsive: true, indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
