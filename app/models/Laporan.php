<?php
class Laporan extends Model {
    protected $table = 'laporan';

    public function getAll(int $page = 1): array {
        $offset = ($page - 1) * PER_PAGE;
        $data = $this->query(
            "SELECT l.*, u.nama as nama_pembuat, u.role as role_pembuat, u.jabatan as jabatan_pembuat, uk.nama_unit
             FROM laporan l
             JOIN users u ON l.dibuat_oleh = u.id
             LEFT JOIN unit_kerja uk ON l.unit_kerja_id = uk.id
             ORDER BY l.created_at DESC LIMIT ? OFFSET ?",
            [PER_PAGE, $offset]
        );
        $total = $this->count();
        return Helper::paginate($data, $total, $page, PER_PAGE);
    }

    public function getById(int $id): ?array {
        $data = $this->query(
            "SELECT l.*, u.nama as nama_pembuat, u.role as role_pembuat, u.jabatan as jabatan_pembuat, uk.nama_unit
             FROM laporan l
             JOIN users u ON l.dibuat_oleh = u.id
             LEFT JOIN unit_kerja uk ON l.unit_kerja_id = uk.id
             WHERE l.id = ?",
            [$id]
        );
        return $data[0] ?? null;
    }
}
