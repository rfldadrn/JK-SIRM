<?php require_once '../app/views/layouts/header.php'; ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Risiko</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $total_risiko ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-orange-500">
        <p class="text-sm text-gray-500">Menunggu Review</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $menunggu_review ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-red-500">
        <p class="text-sm text-gray-500">Risiko Tinggi/Kritis</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $risiko_tinggi ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Mitigasi Berjalan</p>
        <p class="text-2xl font-bold text-gray-800 mt-1"><?= $mitigasi_berjalan ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Distribusi Level Risiko</h3>
        <canvas id="chartLevel" height="200"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Risiko per Unit Kerja</h3>
        <canvas id="chartUnit" height="200"></canvas>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4">Tren Risiko Baru (12 Bulan Terakhir)</h3>
    <canvas id="chartTren" height="100"></canvas>
</div>

<script>
const levelData = <?= json_encode($per_level) ?>;
const levelColors = {'sangat_rendah':'#22C55E','rendah':'#86EFAC','sedang':'#FCD34D','tinggi':'#F97316','sangat_tinggi':'#EF4444'};
const levelLabels = {'sangat_rendah':'Sangat Rendah','rendah':'Rendah','sedang':'Sedang','tinggi':'Tinggi','sangat_tinggi':'Sangat Tinggi'};

new Chart(document.getElementById('chartLevel'), {
    type: 'pie',
    data: {
        labels: levelData.map(d => levelLabels[d.level_risiko] || d.level_risiko),
        datasets: [{ data: levelData.map(d => d.total), backgroundColor: levelData.map(d => levelColors[d.level_risiko] || '#6B7280') }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

const unitData = <?= json_encode($per_unit) ?>;
new Chart(document.getElementById('chartUnit'), {
    type: 'bar',
    data: {
        labels: unitData.map(d => d.nama_unit),
        datasets: [{ label: 'Jumlah', data: unitData.map(d => d.total), backgroundColor: '#3B82F6', borderRadius: 5 }]
    },
    options: { responsive: true, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

const trenData = <?= json_encode($tren) ?>;
new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {
        labels: trenData.map(d => d.bulan),
        datasets: [{ label: 'Risiko Baru', data: trenData.map(d => d.total), borderColor: '#3B82F6', backgroundColor: 'rgba(59,130,246,0.1)', fill: true, tension: 0.3 }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }, plugins: { legend: { display: false } } }
});
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
