<?php
class Pemantauan extends Model {
    protected $table = 'pemantauan';

    public function getByRisiko(int $risikoId): array {
        return $this->query(
            "SELECT p.*, u.nama as nama_pemantau, m.rencana_aksi as nama_mitigasi
             FROM pemantauan p
             JOIN users u ON p.pemantau_id = u.id
             LEFT JOIN mitigasi m ON p.mitigasi_id = m.id
             WHERE p.risiko_id = ? ORDER BY p.created_at DESC",
            [$risikoId]
        );
    }
}
