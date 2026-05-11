<?php require_once '../app/views/layouts/header.php'; $role = Auth::role(); ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/risiko" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Daftar</a>
</div>

<!-- Risiko Info Card -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="font-mono text-sm text-gray-500"><?= htmlspecialchars($risiko['kode_risiko']) ?></span>
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium text-white" style="background-color:<?= Helper::getWarnaStatus($risiko['status']) ?>">
                    <?= Helper::getLabelStatus($risiko['status']) ?>
                </span>
            </div>
            <h2 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($risiko['judul']) ?></h2>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php if (in_array($risiko['status'], ['draft','ditolak']) && ($risiko['pemilik_risiko_id'] == Auth::id() || $role === 'admin')): ?>
                <a href="<?= BASE_URL ?>/risiko/edit/<?= $risiko['id'] ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg text-sm">Edit</a>
            <?php endif; ?>
            <?php if ($risiko['status'] === 'draft' && ($risiko['pemilik_risiko_id'] == Auth::id() || $role === 'admin')): ?>
                <form method="POST" action="<?= BASE_URL ?>/risiko/ajukan/<?= $risiko['id'] ?>" class="inline">
                    <?= Helper::csrfField() ?>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-sm" onclick="return confirm('Ajukan risiko ini?')">Ajukan</button>
                </form>
            <?php endif; ?>
            <?php if ($risiko['status'] === 'diajukan' && in_array($role, ['pengelola','admin'])): ?>
                <form method="POST" action="<?= BASE_URL ?>/risiko/review/<?= $risiko['id'] ?>" class="inline">
                    <?= Helper::csrfField() ?>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-3 py-1.5 rounded-lg text-sm">Review</button>
                </form>
            <?php endif; ?>
            <?php if (in_array($risiko['status'], ['diajukan','direview']) && in_array($role, ['pengelola','pimpinan','admin'])): ?>
                <form method="POST" action="<?= BASE_URL ?>/risiko/setujui/<?= $risiko['id'] ?>" class="inline">
                    <?= Helper::csrfField() ?>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-sm" onclick="return confirm('Setujui risiko ini?')">Setujui</button>
                </form>
                <button onclick="document.getElementById('tolakModal').classList.remove('hidden')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-sm">Tolak</button>
            <?php endif; ?>
            <?php if ($risiko['status'] === 'disetujui' && in_array($role, ['pengelola','admin'])): ?>
                <form method="POST" action="<?= BASE_URL ?>/risiko/selesai/<?= $risiko['id'] ?>" class="inline">
                    <?= Helper::csrfField() ?>
                    <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-3 py-1.5 rounded-lg text-sm" onclick="return confirm('Tandai selesai?')">Selesai</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($risiko['catatan_penolakan']): ?>
    <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700 mb-4">
        <strong>Catatan Penolakan:</strong> <?= htmlspecialchars($risiko['catatan_penolakan']) ?>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <div><span class="text-gray-500">Unit Kerja:</span> <strong><?= htmlspecialchars($risiko['nama_unit']) ?></strong></div>
        <div><span class="text-gray-500">Kategori:</span>
            <span class="inline-block px-2 py-0.5 rounded text-xs text-white" style="background-color:<?= $risiko['warna_hex'] ?>"><?= htmlspecialchars($risiko['nama_kategori']) ?></span>
        </div>
        <div><span class="text-gray-500">Pemilik:</span> <?= htmlspecialchars($risiko['nama_pemilik']) ?></div>
        <div><span class="text-gray-500">Periode:</span> <?= $risiko['tahun'] ?> - Semester <?= $risiko['semester'] ?></div>
        <div class="md:col-span-2"><span class="text-gray-500">Deskripsi:</span><p class="mt-1"><?= nl2br(htmlspecialchars($risiko['deskripsi'])) ?></p></div>
        <?php if ($risiko['penyebab']): ?>
        <div class="md:col-span-2"><span class="text-gray-500">Penyebab:</span><p class="mt-1"><?= nl2br(htmlspecialchars($risiko['penyebab'])) ?></p></div>
        <?php endif; ?>
        <?php if ($risiko['dampak_potensial']): ?>
        <div class="md:col-span-2"><span class="text-gray-500">Dampak Potensial:</span><p class="mt-1"><?= nl2br(htmlspecialchars($risiko['dampak_potensial'])) ?></p></div>
        <?php endif; ?>
        <?php if ($risiko['file_lampiran']): ?>
        <div><span class="text-gray-500">Lampiran:</span> <a href="<?= UPLOAD_URL . $risiko['file_lampiran'] ?>" target="_blank" class="text-blue-600 hover:underline"><?= basename($risiko['file_lampiran']) ?></a></div>
        <?php endif; ?>
        <?php if ($risiko['nama_reviewer']): ?>
        <div><span class="text-gray-500">Reviewer:</span> <?= htmlspecialchars($risiko['nama_reviewer']) ?> (<?= Helper::formatTanggal($risiko['reviewed_at']) ?>)</div>
        <?php endif; ?>
        <?php if ($risiko['nama_approver']): ?>
        <div><span class="text-gray-500">Approver:</span> <?= htmlspecialchars($risiko['nama_approver']) ?> (<?= Helper::formatTanggal($risiko['approved_at']) ?>)</div>
        <?php endif; ?>
    </div>
</div>

<!-- Tabs -->
<div class="mb-6">
    <div class="flex flex-wrap border-b border-gray-200 gap-1" id="tabs">
        <button onclick="switchTab('penilaian')" class="tab-btn px-4 py-2 text-sm font-medium border-b-2 border-blue-600 text-blue-600" data-tab="penilaian">Penilaian Risiko</button>
        <button onclick="switchTab('mitigasi')" class="tab-btn px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700" data-tab="mitigasi">Mitigasi</button>
        <button onclick="switchTab('pemantauan')" class="tab-btn px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700" data-tab="pemantauan">Pemantauan</button>
    </div>
</div>

<!-- Tab: Penilaian -->
<div id="tab-penilaian" class="tab-content">
    <!-- Heatmap -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-4">
        <h3 class="font-semibold text-gray-800 mb-4">Risk Matrix (Heatmap 5×5)</h3>
        <?= RiskMatrix::renderHeatmap($latestPen['kemungkinan'] ?? null, $latestPen['dampak'] ?? null) ?>
        <?php if ($latestPen): ?>
        <div class="text-center mt-3">
            <span class="inline-block px-3 py-1 rounded-lg text-sm font-bold text-white" style="background-color:<?= Helper::getWarnaBySkor((int)$latestPen['skor_risiko']) ?>">
                Skor: <?= $latestPen['skor_risiko'] ?> | Level: <?= Helper::getLabelLevel($latestPen['level_risiko']) ?>
            </span>
        </div>
        <?php endif; ?>
    </div>

    <!-- Form Penilaian -->
    <?php if (in_array($role, ['admin','unit_kerja','pengelola']) && $risiko['status'] !== 'draft'): ?>
    <div class="bg-white rounded-xl shadow-sm p-5 mb-4">
        <h3 class="font-semibold text-gray-800 mb-4">Tambah Penilaian</h3>
        <form method="POST" action="<?= BASE_URL ?>/penilaian/store/<?= $risiko['id'] ?>">
            <?= Helper::csrfField() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kemungkinan <span class="text-red-500">*</span></label>
                    <select name="kemungkinan" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih 1-5</option>
                        <option value="1">1 - Sangat Jarang</option>
                        <option value="2">2 - Jarang</option>
                        <option value="3">3 - Mungkin</option>
                        <option value="4">4 - Sering</option>
                        <option value="5">5 - Hampir Pasti</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dampak <span class="text-red-500">*</span></label>
                    <select name="dampak" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih 1-5</option>
                        <option value="1">1 - Tidak Signifikan</option>
                        <option value="2">2 - Minor</option>
                        <option value="3">3 - Moderat</option>
                        <option value="4">4 - Signifikan</option>
                        <option value="5">5 - Katastropik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis <span class="text-red-500">*</span></label>
                    <select name="jenis_penilaian" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="inherent">Inherent</option>
                        <option value="residual">Residual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_penilaian" required value="<?= date('Y-m-d') ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <input type="text" name="catatan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" placeholder="Catatan opsional">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">Simpan</button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- History Penilaian -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b"><h3 class="font-semibold text-gray-800">Riwayat Penilaian</h3></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Kemungkinan</th>
                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Dampak</th>
                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Skor</th>
                        <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Level</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Penilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (!empty($penilaian)): foreach ($penilaian as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2"><?= Helper::formatTanggal($p['tanggal_penilaian']) ?></td>
                        <td class="px-4 py-2 text-center"><?= $p['kemungkinan'] ?></td>
                        <td class="px-4 py-2 text-center"><?= $p['dampak'] ?></td>
                        <td class="px-4 py-2 text-center">
                            <span class="inline-block w-7 h-7 leading-7 rounded text-xs font-bold text-white text-center" style="background-color:<?= Helper::getWarnaBySkor((int)$p['skor_risiko']) ?>">
                                <?= $p['skor_risiko'] ?>
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center">
                            <span class="px-2 py-0.5 rounded text-xs font-medium text-white" style="background-color:<?= Helper::getWarnaBySkor((int)$p['skor_risiko']) ?>">
                                <?= Helper::getLabelLevel($p['level_risiko']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-2 capitalize text-xs"><?= $p['jenis_penilaian'] ?></td>
                        <td class="px-4 py-2 text-xs"><?= htmlspecialchars($p['nama_penilai']) ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada penilaian</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tab: Mitigasi -->
<div id="tab-mitigasi" class="tab-content hidden">
    <!-- Form Mitigasi -->
    <?php if (in_array($role, ['admin','pengelola']) && $risiko['status'] === 'disetujui'): ?>
    <div class="bg-white rounded-xl shadow-sm p-5 mb-4">
        <h3 class="font-semibold text-gray-800 mb-4">Tambah Rencana Mitigasi</h3>
        <form method="POST" action="<?= BASE_URL ?>/mitigasi/store/<?= $risiko['id'] ?>">
            <?= Helper::csrfField() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pengendalian <span class="text-red-500">*</span></label>
                    <select name="jenis_pengendalian" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="preventif">Preventif</option>
                        <option value="korektif">Korektif</option>
                        <option value="detektif">Detektif</option>
                        <option value="direktif">Direktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab <span class="text-red-500">*</span></label>
                    <select name="penanggung_jawab_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih PIC --</option>
                        <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nama']) ?> (<?= $u['role'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rencana Aksi <span class="text-red-500">*</span></label>
                    <textarea name="rencana_aksi" rows="2" required minlength="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" placeholder="Jelaskan rencana aksi mitigasi"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sumber Daya</label>
                    <input type="text" name="sumber_daya" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" placeholder="SDM, anggaran, dll">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Target Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="target_selesai" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm transition-colors">Tambah Mitigasi</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- List Mitigasi -->
    <div class="space-y-3">
        <?php if (!empty($mitigasi)): foreach ($mitigasi as $m): ?>
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                <div>
                    <span class="inline-block px-2 py-0.5 rounded text-xs font-medium text-white capitalize
                        <?php
                        $mc = ['preventif'=>'bg-blue-500','korektif'=>'bg-orange-500','detektif'=>'bg-purple-500','direktif'=>'bg-green-500'];
                        echo $mc[$m['jenis_pengendalian']] ?? 'bg-gray-500';
                        ?>"><?= ucfirst($m['jenis_pengendalian']) ?></span>
                    <span class="text-xs text-gray-500 ml-2">PIC: <?= htmlspecialchars($m['nama_pj']) ?></span>
                </div>
                <span class="text-xs text-gray-500">Target: <?= Helper::formatTanggal($m['target_selesai']) ?></span>
            </div>
            <p class="text-sm text-gray-700 mb-3"><?= nl2br(htmlspecialchars($m['rencana_aksi'])) ?></p>
            <?php if ($m['sumber_daya']): ?>
            <p class="text-xs text-gray-500 mb-2">Sumber Daya: <?= htmlspecialchars($m['sumber_daya']) ?></p>
            <?php endif; ?>

            <!-- Progress bar -->
            <div class="mb-3">
                <div class="flex items-center justify-between text-xs mb-1">
                    <span class="text-gray-600">Progres</span>
                    <span class="font-medium"><?= $m['progres_persen'] ?>%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="h-2.5 rounded-full transition-all <?= $m['progres_persen'] >= 100 ? 'bg-green-500' : 'bg-blue-500' ?>" style="width:<?= $m['progres_persen'] ?>%"></div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <span class="capitalize px-2 py-0.5 rounded-full
                    <?php
                    $sc = ['belum_mulai'=>'bg-gray-100 text-gray-600','sedang_berjalan'=>'bg-blue-100 text-blue-700','selesai'=>'bg-green-100 text-green-700','ditunda'=>'bg-yellow-100 text-yellow-700','dibatalkan'=>'bg-red-100 text-red-700'];
                    echo $sc[$m['status']] ?? 'bg-gray-100 text-gray-600';
                    ?>"><?= str_replace('_', ' ', $m['status']) ?></span>
                <?php if ($m['status'] !== 'selesai' && ($m['penanggung_jawab_id'] == Auth::id() || in_array($role, ['admin','pengelola']))): ?>
                <button onclick="document.getElementById('progresModal-<?= $m['id'] ?>').classList.remove('hidden')" class="text-blue-600 hover:underline">Update Progres</button>
                <?php endif; ?>
            </div>

            <?php if ($m['hasil_aktual']): ?>
            <div class="mt-2 p-2 bg-green-50 rounded text-xs text-green-700">
                <strong>Hasil:</strong> <?= nl2br(htmlspecialchars($m['hasil_aktual'])) ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Modal Update Progres -->
        <div id="progresModal-<?= $m['id'] ?>" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl p-6 w-full max-w-md">
                <h3 class="font-semibold mb-4">Update Progres Mitigasi</h3>
                <form method="POST" action="<?= BASE_URL ?>/mitigasi/updateProgres/<?= $m['id'] ?>">
                    <?= Helper::csrfField() ?>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Progres (%) <span class="text-red-500">*</span></label>
                        <input type="number" name="progres_persen" min="<?= $m['progres_persen'] ?>" max="100" value="<?= $m['progres_persen'] ?>" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hasil/Catatan</label>
                        <textarea name="hasil_aktual" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($m['hasil_aktual'] ?? '') ?></textarea>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">Simpan</button>
                        <button type="button" onclick="this.closest('.fixed').classList.add('hidden')" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endforeach; else: ?>
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500">Belum ada rencana mitigasi</div>
        <?php endif; ?>
    </div>
</div>

<!-- Tab: Pemantauan -->
<div id="tab-pemantauan" class="tab-content hidden">
    <?php if (in_array($role, ['admin','pengelola','unit_kerja']) && !in_array($risiko['status'], ['draft','ditolak'])): ?>
    <div class="bg-white rounded-xl shadow-sm p-5 mb-4">
        <h3 class="font-semibold text-gray-800 mb-4">Tambah Pemantauan</h3>
        <form method="POST" action="<?= BASE_URL ?>/pemantauan/store/<?= $risiko['id'] ?>">
            <?= Helper::csrfField() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mitigasi Terkait</label>
                    <select name="mitigasi_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Tidak ada --</option>
                        <?php foreach ($mitigasi as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars(substr($m['rencana_aksi'], 0, 60)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Terkini <span class="text-red-500">*</span></label>
                    <select name="kondisi_terkini" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="membaik">Membaik</option>
                        <option value="tetap">Tetap</option>
                        <option value="memburuk">Memburuk</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Pemantauan <span class="text-red-500">*</span></label>
                    <textarea name="hasil_pemantauan" rows="2" required minlength="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tindak Lanjut</label>
                    <textarea name="tindak_lanjut" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Tindak Lanjut <span class="text-red-500">*</span></label>
                    <select name="status_tindak_lanjut" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="tidak_diperlukan">Tidak Diperlukan</option>
                        <option value="diperlukan">Diperlukan</option>
                        <option value="sedang_proses">Sedang Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pemantauan <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_pantau" required value="<?= date('Y-m-d') ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Pantau Berikut</label>
                    <input type="date" name="jadwal_pantau_berikut"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm transition-colors">Simpan Pemantauan</button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- History Pemantauan -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kondisi</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hasil</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Tindak Lanjut</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pemantau</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (!empty($pemantauan)): foreach ($pemantauan as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 whitespace-nowrap"><?= Helper::formatTanggal($p['tanggal_pantau']) ?></td>
                        <td class="px-4 py-2">
                            <?php
                            $kc = ['membaik'=>'text-green-600','tetap'=>'text-yellow-600','memburuk'=>'text-red-600'];
                            ?>
                            <span class="font-medium capitalize <?= $kc[$p['kondisi_terkini']] ?? '' ?>"><?= $p['kondisi_terkini'] ?></span>
                        </td>
                        <td class="px-4 py-2 max-w-xs truncate"><?= htmlspecialchars($p['hasil_pemantauan']) ?></td>
                        <td class="px-4 py-2 hidden md:table-cell text-xs"><?= htmlspecialchars($p['tindak_lanjut'] ?? '-') ?></td>
                        <td class="px-4 py-2 text-xs"><?= htmlspecialchars($p['nama_pemantau']) ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada pemantauan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tolak -->
<div id="tolakModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="font-semibold mb-4">Tolak Risiko</h3>
        <form method="POST" action="<?= BASE_URL ?>/risiko/tolak/<?= $risiko['id'] ?>">
            <?= Helper::csrfField() ?>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Penolakan <span class="text-red-500">*</span></label>
                <textarea name="catatan_penolakan" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" placeholder="Berikan alasan penolakan"></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">Tolak</button>
                <button type="button" onclick="document.getElementById('tolakModal').classList.add('hidden')" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(el => {
        el.classList.remove('border-blue-600', 'text-blue-600');
        el.classList.add('border-transparent', 'text-gray-500');
    });
    document.getElementById('tab-' + tab).classList.remove('hidden');
    document.querySelector('[data-tab="' + tab + '"]').classList.remove('border-transparent', 'text-gray-500');
    document.querySelector('[data-tab="' + tab + '"]').classList.add('border-blue-600', 'text-blue-600');
}
</script>

<?php require_once '../app/views/layouts/footer.php'; ?>
