<?php
class EarlyWarning {
    private static function db(): PDO {
        return Database::getInstance()->getConnection();
    }

    public static function checkAndNotify(array $risiko, int $skor): void {
        if ($skor < EWS_THRESHOLD) return;

        $stmt = self::db()->prepare("SELECT COUNT(*) FROM notifikasi
            WHERE risiko_id = ? AND jenis = 'early_warning' AND DATE(created_at) = CURDATE()");
        $stmt->execute([$risiko['id']]);
        if ($stmt->fetchColumn() > 0) return;

        $level  = Helper::getLevelFromSkor($skor);
        $label  = Helper::getLabelLevel($level);
        $url    = BASE_URL . '/risiko/detail/' . $risiko['id'];
        $judul  = "[PERINGATAN] Risiko {$risiko['kode_risiko']} mencapai level $label";
        $pesan  = "Risiko \"{$risiko['judul']}\" dari unit {$risiko['nama_unit']} memiliki skor $skor (level $label). Segera lakukan tindakan pengendalian.";

        Notif::sendToRoles(['pengelola', 'pimpinan'], $judul, $pesan, 'early_warning', $url, $risiko['id']);
    }

    public static function checkEskalasi(): void {
        $sql = "SELECT r.*, u.kode_unit, u.nama_unit,
                    (SELECT skor_risiko FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1) as skor_terakhir
                FROM risiko r
                JOIN unit_kerja u ON r.unit_kerja_id = u.id
                WHERE r.status = 'disetujui'
                AND r.approved_at < DATE_SUB(NOW(), INTERVAL ? DAY)
                AND NOT EXISTS (
                    SELECT 1 FROM mitigasi m
                    WHERE m.risiko_id = r.id AND m.status IN ('belum_mulai','sedang_berjalan')
                )
                HAVING skor_terakhir >= ?";

        $stmt = self::db()->prepare($sql);
        $stmt->execute([ESKALASI_DAYS, EWS_THRESHOLD]);
        $risikoList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($risikoList as $risiko) {
            $cek = self::db()->prepare("SELECT COUNT(*) FROM notifikasi
                WHERE risiko_id = ? AND jenis = 'eskalasi' AND DATE(created_at) = CURDATE()");
            $cek->execute([$risiko['id']]);
            if ($cek->fetchColumn() > 0) continue;

            $url   = BASE_URL . '/risiko/detail/' . $risiko['id'];
            $judul = "[ESKALASI] Risiko {$risiko['kode_risiko']} belum dimitigasi > " . ESKALASI_DAYS . " hari";
            $pesan = "Risiko \"{$risiko['judul']}\" (skor: {$risiko['skor_terakhir']}) telah disetujui lebih dari " . ESKALASI_DAYS . " hari namun belum memiliki rencana mitigasi aktif.";
            Notif::sendToRole('pimpinan', $judul, $pesan, 'eskalasi', $url, $risiko['id']);
        }
    }

    public static function checkReminderMitigasi(): void {
        $db   = self::db();
        $days = [7, 1];
        foreach ($days as $day) {
            $stmt = $db->prepare("SELECT m.*, r.kode_risiko, r.judul as judul_risiko
                FROM mitigasi m JOIN risiko r ON m.risiko_id = r.id
                WHERE m.status IN ('belum_mulai','sedang_berjalan')
                AND m.target_selesai = DATE_ADD(CURDATE(), INTERVAL ? DAY)");
            $stmt->execute([$day]);
            foreach ($stmt->fetchAll() as $mit) {
                $url   = BASE_URL . '/risiko/detail/' . $mit['risiko_id'];
                $judul = "[H-$day] Deadline mitigasi risiko {$mit['kode_risiko']}";
                $pesan = "Rencana mitigasi \"{$mit['rencana_aksi']}\" untuk risiko \"{$mit['judul_risiko']}\" akan jatuh tempo dalam $day hari.";
                Notif::send($mit['penanggung_jawab_id'], $judul, $pesan, 'mitigasi_jatuh_tempo', $url, $mit['risiko_id']);
                Notif::sendToRole('pengelola', $judul, $pesan, 'mitigasi_jatuh_tempo', $url, $mit['risiko_id']);
            }
        }
    }

    public static function getHighRiskList(): array {
        $sql = "SELECT r.*, u.kode_unit, u.nama_unit, k.nama as nama_kategori, k.warna_hex,
                    usr.nama as nama_pemilik,
                    pr.skor_risiko, pr.level_risiko, pr.kemungkinan, pr.dampak
                FROM risiko r
                JOIN unit_kerja u ON r.unit_kerja_id = u.id
                JOIN kategori_risiko k ON r.kategori_id = k.id
                JOIN users usr ON r.pemilik_risiko_id = usr.id
                JOIN penilaian_risiko pr ON pr.id = (
                    SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1
                )
                WHERE pr.skor_risiko >= ? AND r.status NOT IN ('draft','selesai')
                ORDER BY pr.skor_risiko DESC";
        $stmt = self::db()->prepare($sql);
        $stmt->execute([EWS_THRESHOLD]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getEWSData(): array {
        $db = self::db();
        $stmt = $db->prepare("SELECT r.*, u.kode_unit, u.nama_unit, k.nama as nama_kategori, k.warna_hex,
                    usr.nama as nama_pemilik,
                    pr.skor_risiko, pr.level_risiko, pr.kemungkinan, pr.dampak
                FROM risiko r
                JOIN unit_kerja u ON r.unit_kerja_id = u.id
                JOIN kategori_risiko k ON r.kategori_id = k.id
                JOIN users usr ON r.pemilik_risiko_id = usr.id
                JOIN penilaian_risiko pr ON pr.id = (
                    SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1
                )
                WHERE pr.skor_risiko >= ? AND r.status NOT IN ('draft','selesai')
                ORDER BY pr.skor_risiko DESC");
        $stmt->execute([EWS_THRESHOLD]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
