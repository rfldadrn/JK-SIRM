<?php
class PenilaianController extends Controller {
    private PenilaianRisiko $model;

    public function __construct() {
        Auth::requireLogin();
        $this->model = new PenilaianRisiko();
    }

    public function store(int $risikoId): void {
        Auth::requireRole(['admin','unit_kerja','pengelola']);
        Helper::verifyCsrf();

        $v = new Validation();
        if (!$v->validate($_POST, [
            'kemungkinan'       => 'required|between:1,5',
            'dampak'            => 'required|between:1,5',
            'jenis_penilaian'   => 'required|in:inherent,residual',
            'tanggal_penilaian' => 'required|date',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('risiko/detail/' . $risikoId);
        }

        // Check residual: must have completed mitigasi
        if ($this->post('jenis_penilaian') === 'residual') {
            $mitigasiSelesai = (new Mitigasi())->count(['risiko_id' => $risikoId, 'status' => 'selesai']);
            if ($mitigasiSelesai === 0) {
                Session::setFlash('error', 'Penilaian residual hanya bisa dilakukan setelah ada mitigasi yang selesai.');
                $this->redirect('risiko/detail/' . $risikoId);
            }
        }

        $id = $this->model->store($risikoId, $_POST);

        // Check EWS
        $risiko = (new Risiko())->getDetail($risikoId);
        $skor   = (int)$_POST['kemungkinan'] * (int)$_POST['dampak'];
        EarlyWarning::checkAndNotify($risiko, $skor);

        Helper::logActivity('create_penilaian', 'penilaian_risiko', $id);
        Session::setFlash('success', 'Penilaian risiko berhasil disimpan.');
        $this->redirect('risiko/detail/' . $risikoId);
    }
}
