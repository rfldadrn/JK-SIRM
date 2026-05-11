<?php
class LogAktivitas extends Model {
    protected $table = 'log_aktivitas';

    public function getAllPaginated(int $page = 1, array $filter = []): array {
        $where  = ['1=1'];
        $params = [];
        if (!empty($filter['user_id'])) {
            $where[] = 'l.user_id = ?'; $params[] = $filter['user_id'];
        }
        if (!empty($filter['aksi'])) {
            $where[] = 'l.aksi LIKE ?'; $params[] = '%' . $filter['aksi'] . '%';
        }
        if (!empty($filter['tanggal_dari'])) {
            $where[] = 'DATE(l.created_at) >= ?'; $params[] = $filter['tanggal_dari'];
        }
        if (!empty($filter['tanggal_sampai'])) {
            $where[] = 'DATE(l.created_at) <= ?'; $params[] = $filter['tanggal_sampai'];
        }

        $whereStr = implode(' AND ', $where);
        $offset   = ($page - 1) * PER_PAGE;

        $data = $this->query(
            "SELECT l.* FROM log_aktivitas l WHERE $whereStr ORDER BY l.created_at DESC LIMIT ? OFFSET ?",
            array_merge($params, [PER_PAGE, $offset])
        );

        $countSql  = "SELECT COUNT(*) FROM log_aktivitas l WHERE $whereStr";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        return Helper::paginate($data, $total, $page, PER_PAGE);
    }
}
