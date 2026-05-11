<?php
class Mitigasi extends Model {
    protected $table = 'mitigasi';

    public function getByRisiko(int $risikoId): array {
        return $this->query(
            "SELECT m.*, u.nama as nama_pj FROM mitigasi m
             JOIN users u ON m.penanggung_jawab_id = u.id
             WHERE m.risiko_id = ? ORDER BY m.created_at ASC",
            [$risikoId]
        );
    }

    public function updateProgres(int $id, int $progres, string $hasil = ''): bool {
        $status = $progres >= 100 ? 'selesai' : 'sedang_berjalan';
        $data   = [
            'progres_persen' => $progres,
            'status'         => $status,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];
        if ($hasil) $data['hasil_aktual'] = $hasil;
        if ($status === 'selesai') $data['tanggal_selesai_aktual'] = date('Y-m-d');
        return $this->update($id, $data);
    }

    public function countActiveByRisiko(int $risikoId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM mitigasi WHERE risiko_id = ? AND status IN ('belum_mulai','sedang_berjalan')");
        $stmt->execute([$risikoId]);
        return (int)$stmt->fetchColumn();
    }
}
