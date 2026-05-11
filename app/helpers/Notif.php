<?php
class Notif {
    private static function db(): PDO {
        return Database::getInstance()->getConnection();
    }

    public static function send(int $penerimaId, string $judul, string $pesan, string $jenis, string $actionUrl = '', int $risikoId = 0, int $pengirimId = 0): void {
        $stmt = self::db()->prepare("INSERT INTO notifikasi
            (penerima_id, pengirim_id, risiko_id, judul, pesan, jenis, action_url)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $penerimaId,
            $pengirimId ?: null,
            $risikoId ?: null,
            $judul, $pesan, $jenis, $actionUrl
        ]);
    }

    public static function sendToRole(string $role, string $judul, string $pesan, string $jenis, string $actionUrl = '', int $risikoId = 0): void {
        $stmt = self::db()->prepare("SELECT id FROM users WHERE role = ? AND is_active = 1");
        $stmt->execute([$role]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $userId) {
            self::send((int)$userId, $judul, $pesan, $jenis, $actionUrl, $risikoId, Auth::id() ?? 0);
        }
    }

    public static function sendToRoles(array $roles, string $judul, string $pesan, string $jenis, string $actionUrl = '', int $risikoId = 0): void {
        foreach ($roles as $role) {
            self::sendToRole($role, $judul, $pesan, $jenis, $actionUrl, $risikoId);
        }
    }

    public static function countUnread(int $userId): int {
        $stmt = self::db()->prepare("SELECT COUNT(*) FROM notifikasi WHERE penerima_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function getLatest(int $userId, int $limit = 5): array {
        $stmt = self::db()->prepare("SELECT * FROM notifikasi WHERE penerima_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
