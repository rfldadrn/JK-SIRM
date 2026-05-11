<?php
class DashboardController extends Controller {
    public function index(): void {
        Auth::requireLogin();
        $role = Auth::role();
        $user = Auth::user();
        $db   = Database::getInstance()->getConnection();

        $data = ['title' => 'Dashboard', 'user' => $user];
        $data['unread_notif'] = Notif::countUnread(Auth::id());
        $data['latest_notif'] = Notif::getLatest(Auth::id());

        switch ($role) {
            case 'admin':
                $data['total_users']  = (new User())->count();
                $data['total_risiko'] = (new Risiko())->count();
                $data['total_unit']   = (new UnitKerja())->count(['is_active' => 1]);
                $data['total_kategori'] = (new KategoriRisiko())->count();
                $data['risiko_by_status'] = $this->getRisikoByStatus($db);
                $data['per_level'] = $this->getDistribusiLevel($db);
                $data['per_unit']  = $this->getRisikoPerUnit($db);
                $this->view('dashboard.admin', $data);
                break;

            case 'unit_kerja':
                $unitId = $user['unit_kerja_id'];
                $data['total_risiko']   = (new Risiko())->count(['unit_kerja_id' => $unitId]);
                $data['risiko_aktif']   = (new Risiko())->count(['unit_kerja_id' => $unitId, 'status' => 'disetujui']);
                $data['risiko_draft']   = (new Risiko())->count(['unit_kerja_id' => $unitId, 'status' => 'draft']);
                $data['risiko_selesai'] = (new Risiko())->count(['unit_kerja_id' => $unitId, 'status' => 'selesai']);
                $data['risiko_list']    = (new Risiko())->getAllWithRelations(['unit_kerja_id' => $unitId]);
                $this->view('dashboard.unit_kerja', $data);
                break;

            case 'pengelola':
                $risiko = new Risiko();
                $data['total_risiko']      = $risiko->count();
                $data['menunggu_review']   = $risiko->count(['status' => 'diajukan']);
                $data['risiko_tinggi']     = $this->countRisikoTinggi($db);
                $data['mitigasi_berjalan'] = (new Mitigasi())->count(['status' => 'sedang_berjalan']);
                $data['per_level']         = $this->getDistribusiLevel($db);
                $data['per_unit']          = $this->getRisikoPerUnit($db);
                $data['tren']              = $this->getTren($db);
                $this->view('dashboard.pengelola', $data);
                break;

            case 'pimpinan':
                $risiko = new Risiko();
                $data['total_risiko']    = $risiko->count();
                $data['risiko_kritis']   = $this->countRisikoTinggi($db);
                $data['pct_termitigasi'] = $this->getPctTermitigasi($db);
                $data['risiko_selesai']  = $risiko->count(['status' => 'selesai']);
                $data['per_level']       = $this->getDistribusiLevel($db);
                $data['per_unit']        = $this->getRisikoPerUnit($db);
                $data['tren']            = $this->getTren($db);
                $data['top10']           = $this->getTop10($db);
                $this->view('dashboard.pimpinan', $data);
                break;
        }
    }

    private function countRisikoTinggi(PDO $db): int {
        $stmt = $db->prepare("SELECT COUNT(DISTINCT r.id) FROM risiko r
            JOIN penilaian_risiko pr ON pr.id = (SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1)
            WHERE pr.skor_risiko >= ? AND r.status NOT IN ('selesai','draft')");
        $stmt->execute([EWS_THRESHOLD]);
        return (int)$stmt->fetchColumn();
    }

    private function getPctTermitigasi(PDO $db): float {
        $total = (new Risiko())->count(['status' => 'disetujui']);
        if ($total === 0) return 0;
        $stmt = $db->query("SELECT COUNT(DISTINCT risiko_id) FROM mitigasi WHERE status IN ('sedang_berjalan','selesai')");
        return round(($stmt->fetchColumn() / $total) * 100, 1);
    }

    private function getDistribusiLevel(PDO $db): array {
        $stmt = $db->query("SELECT level_risiko, COUNT(*) as total FROM penilaian_risiko pr
            WHERE pr.id IN (SELECT MAX(id) FROM penilaian_risiko GROUP BY risiko_id)
            GROUP BY level_risiko");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getRisikoPerUnit(PDO $db): array {
        $stmt = $db->query("SELECT u.nama_unit, COUNT(r.id) as total FROM risiko r
            JOIN unit_kerja u ON r.unit_kerja_id = u.id
            WHERE r.status NOT IN ('draft')
            GROUP BY r.unit_kerja_id ORDER BY total DESC LIMIT 10");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getTren(PDO $db): array {
        $stmt = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total
            FROM risiko WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY bulan ORDER BY bulan ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getTop10(PDO $db): array {
        $stmt = $db->query("SELECT r.kode_risiko, r.judul, r.status, u.nama_unit,
                pr.skor_risiko, pr.level_risiko, r.id
            FROM risiko r
            JOIN unit_kerja u ON r.unit_kerja_id = u.id
            JOIN penilaian_risiko pr ON pr.id = (SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1)
            WHERE r.status NOT IN ('draft')
            ORDER BY pr.skor_risiko DESC LIMIT 10");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getRisikoByStatus(PDO $db): array {
        $stmt = $db->query("SELECT status, COUNT(*) as total FROM risiko GROUP BY status");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
