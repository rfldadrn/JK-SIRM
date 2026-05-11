<?php
class Risiko extends Model {
    protected $table = 'risiko';

    public function getAllWithRelations(array $filter = [], int $page = 1): array {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filter['unit_kerja_id'])) {
            $where[] = 'r.unit_kerja_id = ?'; $params[] = $filter['unit_kerja_id'];
        }
        if (!empty($filter['status'])) {
            $where[] = 'r.status = ?'; $params[] = $filter['status'];
        }
        if (!empty($filter['kategori_id'])) {
            $where[] = 'r.kategori_id = ?'; $params[] = $filter['kategori_id'];
        }
        if (!empty($filter['tahun'])) {
            $where[] = 'r.tahun = ?'; $params[] = $filter['tahun'];
        }
        if (!empty($filter['level'])) {
            $where[] = 'pr.level_risiko = ?'; $params[] = $filter['level'];
        }
        if (!empty($filter['search'])) {
            $where[] = '(r.judul LIKE ? OR r.kode_risiko LIKE ?)';
            $params[] = '%' . $filter['search'] . '%';
            $params[] = '%' . $filter['search'] . '%';
        }

        $whereStr = implode(' AND ', $where);
        $offset   = ($page - 1) * PER_PAGE;

        $sql = "SELECT r.*,
                    u.nama_unit, u.kode_unit,
                    k.nama as nama_kategori, k.warna_hex,
                    usr.nama as nama_pemilik,
                    pr.skor_risiko, pr.level_risiko, pr.kemungkinan, pr.dampak
                FROM risiko r
                JOIN unit_kerja u      ON r.unit_kerja_id = u.id
                JOIN kategori_risiko k ON r.kategori_id = k.id
                JOIN users usr         ON r.pemilik_risiko_id = usr.id
                LEFT JOIN penilaian_risiko pr ON pr.id = (
                    SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1
                )
                WHERE $whereStr
                ORDER BY r.updated_at DESC
                LIMIT ? OFFSET ?";

        $params[] = PER_PAGE;
        $params[] = $offset;

        $data  = $this->query($sql, $params);
        $total = $this->countFilter($filter);
        return Helper::paginate($data, $total, $page, PER_PAGE);
    }

    public function getDetail(int $id): ?array {
        $sql = "SELECT r.*,
                    u.nama_unit, u.kode_unit,
                    k.nama as nama_kategori, k.warna_hex, k.kode as kode_kategori,
                    usr.nama as nama_pemilik,
                    rv.nama as nama_reviewer,
                    apv.nama as nama_approver
                FROM risiko r
                JOIN unit_kerja u      ON r.unit_kerja_id = u.id
                JOIN kategori_risiko k ON r.kategori_id = k.id
                JOIN users usr         ON r.pemilik_risiko_id = usr.id
                LEFT JOIN users rv     ON r.reviewed_by = rv.id
                LEFT JOIN users apv    ON r.approved_by = apv.id
                WHERE r.id = ?";
        $result = $this->query($sql, [$id]);
        return $result[0] ?? null;
    }

    public function generateKode(int $unitId, int $kategoriId, int $tahun): string {
        $unit = $this->query("SELECT kode_unit FROM unit_kerja WHERE id = ?", [$unitId]);
        $kat  = $this->query("SELECT kode FROM kategori_risiko WHERE id = ?", [$kategoriId]);
        $kodeUnit = $unit[0]['kode_unit'] ?? 'XX';
        $kodeKat  = $kat[0]['kode'] ?? 'XX';
        $count    = $this->count(['unit_kerja_id' => $unitId, 'kategori_id' => $kategoriId, 'tahun' => $tahun]);
        $urutan   = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        return "$kodeUnit/$kodeKat/$tahun/$urutan";
    }

    public function updateStatus(int $id, string $status, array $extra = []): bool {
        $data = array_merge(['status' => $status, 'updated_at' => date('Y-m-d H:i:s')], $extra);
        return $this->update($id, $data);
    }

    public function countFilter(array $filter): int {
        $where  = ['1=1'];
        $params = [];
        if (!empty($filter['unit_kerja_id'])) { $where[] = 'r.unit_kerja_id = ?'; $params[] = $filter['unit_kerja_id']; }
        if (!empty($filter['status']))         { $where[] = 'r.status = ?';        $params[] = $filter['status']; }
        if (!empty($filter['kategori_id']))    { $where[] = 'r.kategori_id = ?';   $params[] = $filter['kategori_id']; }
        if (!empty($filter['tahun']))          { $where[] = 'r.tahun = ?';         $params[] = $filter['tahun']; }
        if (!empty($filter['search'])) {
            $where[] = '(r.judul LIKE ? OR r.kode_risiko LIKE ?)';
            $params[] = '%' . $filter['search'] . '%';
            $params[] = '%' . $filter['search'] . '%';
        }
        $sql  = "SELECT COUNT(*) FROM risiko r WHERE " . implode(' AND ', $where);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
}
