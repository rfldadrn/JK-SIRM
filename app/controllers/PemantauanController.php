<?php
class PemantauanController extends Controller {
    private Pemantauan $model;

    public function __construct() {
        Auth::requireLogin();
        $this->model = new Pemantauan();
    }

    public function store(int $risikoId): void {
        Auth::requireRole(['admin','pengelola','unit_kerja']);
        Helper::verifyCsrf();

        $v = new Validation();
        if (!$v->validate($_POST, [
            'hasil_pemantauan'     => 'required|min:10',
            'kondisi_terkini'      => 'required|in:membaik,tetap,memburuk',
            'status_tindak_lanjut' => 'required|in:diperlukan,sedang_proses,selesai,tidak_diperlukan',
            'tanggal_pantau'       => 'required|date',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('risiko/detail/' . $risikoId);
        }

        $id = $this->model->insert([
            'risiko_id'            => $risikoId,
            'mitigasi_id'          => $this->post('mitigasi_id') ? (int)$this->post('mitigasi_id') : null,
            'pemantau_id'          => Auth::id(),
            'hasil_pemantauan'     => Helper::sanitize($this->post('hasil_pemantauan')),
            'kondisi_terkini'      => $this->post('kondisi_terkini'),
            'tindak_lanjut'        => Helper::sanitize($this->post('tindak_lanjut', '')),
            'status_tindak_lanjut' => $this->post('status_tindak_lanjut'),
            'tanggal_pantau'       => $this->post('tanggal_pantau'),
            'jadwal_pantau_berikut'=> $this->post('jadwal_pantau_berikut') ?: null,
        ]);

        Helper::logActivity('create_pemantauan', 'pemantauan', $id);
        Session::setFlash('success', 'Pemantauan berhasil dicatat.');
        $this->redirect('risiko/detail/' . $risikoId);
    }
}
