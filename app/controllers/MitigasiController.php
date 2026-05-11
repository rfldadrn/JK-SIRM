<?php
class MitigasiController extends Controller {
    private Mitigasi $model;

    public function __construct() {
        Auth::requireLogin();
        $this->model = new Mitigasi();
    }

    public function store(int $risikoId): void {
        Auth::requireRole(['admin','pengelola']);
        Helper::verifyCsrf();

        // Check max 10 active
        if ($this->model->countActiveByRisiko($risikoId) >= 10) {
            Session::setFlash('error', 'Maksimal 10 mitigasi aktif per risiko.');
            $this->redirect('risiko/detail/' . $risikoId);
        }

        $v = new Validation();
        if (!$v->validate($_POST, [
            'jenis_pengendalian'  => 'required|in:preventif,korektif,detektif,direktif',
            'rencana_aksi'        => 'required|min:10',
            'penanggung_jawab_id' => 'required|integer',
            'target_selesai'      => 'required|date',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('risiko/detail/' . $risikoId);
        }

        // Verify PIC is active
        $pic = (new User())->findById((int)$this->post('penanggung_jawab_id'));
        if (!$pic || !$pic['is_active']) {
            Session::setFlash('error', 'Penanggung jawab tidak valid.');
            $this->redirect('risiko/detail/' . $risikoId);
        }

        $id = $this->model->insert([
            'risiko_id'           => $risikoId,
            'jenis_pengendalian'  => $this->post('jenis_pengendalian'),
            'rencana_aksi'        => Helper::sanitize($this->post('rencana_aksi')),
            'penanggung_jawab_id' => (int)$this->post('penanggung_jawab_id'),
            'sumber_daya'         => Helper::sanitize($this->post('sumber_daya', '')),
            'target_selesai'      => $this->post('target_selesai'),
            'dibuat_oleh'         => Auth::id(),
        ]);

        // Notify PIC
        $risiko = (new Risiko())->findById($risikoId);
        Notif::send((int)$this->post('penanggung_jawab_id'),
            "Anda ditugaskan sebagai PIC mitigasi",
            "Anda ditugaskan untuk menangani mitigasi risiko \"{$risiko['judul']}\".",
            'info', BASE_URL . '/risiko/detail/' . $risikoId, $risikoId
        );

        Helper::logActivity('create_mitigasi', 'mitigasi', $id);
        Session::setFlash('success', 'Rencana mitigasi berhasil ditambahkan.');
        $this->redirect('risiko/detail/' . $risikoId);
    }

    public function updateProgres(int $id): void {
        Helper::verifyCsrf();
        $mitigasi = $this->model->findById($id);
        if (!$mitigasi) { $this->redirect('risiko'); }

        // Only PIC, pengelola, or admin can update
        if ($mitigasi['penanggung_jawab_id'] != Auth::id() && !in_array(Auth::role(), ['admin','pengelola'])) {
            Session::setFlash('error', 'Anda tidak berwenang mengupdate progres ini.');
            $this->redirect('risiko/detail/' . $mitigasi['risiko_id']);
        }

        $progres = (int)$this->post('progres_persen');
        // Cannot reduce unless admin
        if ($progres < $mitigasi['progres_persen'] && Auth::role() !== 'admin') {
            Session::setFlash('error', 'Progres tidak dapat dikurangi.');
            $this->redirect('risiko/detail/' . $mitigasi['risiko_id']);
        }

        $this->model->updateProgres($id, $progres, $this->post('hasil_aktual', ''));
        Helper::logActivity('update_progres_mitigasi', 'mitigasi', $id, ['progres' => $progres]);
        Session::setFlash('success', 'Progres mitigasi berhasil diupdate.');
        $this->redirect('risiko/detail/' . $mitigasi['risiko_id']);
    }
}
