<?php
class PenilaianRisiko extends Model {
    protected $table = 'penilaian_risiko';

    public function getByRisiko(int $risikoId): array {
        return $this->query(
            "SELECT p.*, u.nama as nama_penilai FROM penilaian_risiko p
             JOIN users u ON p.penilai_id = u.id
             WHERE p.risiko_id = ? ORDER BY p.created_at DESC",
            [$risikoId]
        );
    }

    public function getLatestByRisiko(int $risikoId): ?array {
        $result = $this->query(
            "SELECT * FROM penilaian_risiko WHERE risiko_id = ? ORDER BY created_at DESC LIMIT 1",
            [$risikoId]
        );
        return $result[0] ?? null;
    }

    public function store(int $risikoId, array $data): int {
        $skor  = (int)$data['kemungkinan'] * (int)$data['dampak'];
        $level = Helper::getLevelFromSkor($skor);
        return $this->insert([
            'risiko_id'         => $risikoId,
            'penilai_id'        => Auth::id(),
            'kemungkinan'       => $data['kemungkinan'],
            'dampak'            => $data['dampak'],
            'skor_risiko'       => $skor,
            'level_risiko'      => $level,
            'jenis_penilaian'   => $data['jenis_penilaian'],
            'catatan'           => $data['catatan'] ?? null,
            'tanggal_penilaian' => $data['tanggal_penilaian'],
        ]);
    }
}
