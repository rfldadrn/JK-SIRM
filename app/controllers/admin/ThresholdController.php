<?php
class ThresholdController extends Controller {
    private RiskThreshold $model;

    public function __construct() {
        Auth::requireRole(['admin']);
        $this->model = new RiskThreshold();
    }

    public function index(): void {
        if ($this->isPost()) {
            Helper::verifyCsrf();
            $ids  = $_POST['ids'] ?? [];
            $mins = $_POST['skor_min'] ?? [];
            $maxs = $_POST['skor_max'] ?? [];
            $colors = $_POST['warna'] ?? [];
            $descs  = $_POST['nama_threshold'] ?? [];
            foreach ($ids as $i => $id) {
                $this->model->update((int)$id, [
                    'skor_minimal'   => (int)($mins[$i] ?? 1),
                    'skor_maksimal'  => (int)($maxs[$i] ?? 25),
                    'warna_hex'      => $colors[$i] ?? '#6B7280',
                    'nama_threshold' => Helper::sanitize($descs[$i] ?? ''),
                ]);
            }
            Helper::logActivity('update_threshold', 'risk_threshold');
            Session::setFlash('success', 'Threshold berhasil diperbarui.');
            $this->redirect('admin/threshold');
        }

        $thresholds = $this->model->findAll([], 'skor_minimal ASC');
        $this->view('admin.threshold.index', [
            'title'      => 'Kelola Risk Threshold',
            'thresholds' => $thresholds,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }
}
