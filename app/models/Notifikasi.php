<?php
class Notifikasi extends Model {
    protected $table = 'notifikasi';

    public function getAll(int $userId, int $page = 1): array {
        $offset = ($page - 1) * PER_PAGE;
        $data = $this->query(
            "SELECT * FROM notifikasi WHERE penerima_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$userId, PER_PAGE, $offset]
        );
        $total = $this->count(['penerima_id' => $userId]);
        return Helper::paginate($data, $total, $page, PER_PAGE);
    }

    public function markRead(int $id, int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifikasi SET is_read=1, read_at=NOW() WHERE id=? AND penerima_id=?");
        return $stmt->execute([$id, $userId]);
    }

    public function markAllRead(int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifikasi SET is_read=1, read_at=NOW() WHERE penerima_id=? AND is_read=0");
        return $stmt->execute([$userId]);
    }
}
