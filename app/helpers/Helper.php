<?php
class Helper {
    public static function generateKodeRisiko(string $kodeUnit, string $kodeKat, int $tahun): string {
        $db    = Database::getInstance()->getConnection();
        $stmt  = $db->prepare(
            "SELECT COUNT(*) FROM risiko WHERE unit_kerja_id = (SELECT id FROM unit_kerja WHERE kode_unit = ?)
             AND kategori_id = (SELECT id FROM kategori_risiko WHERE kode = ?) AND tahun = ?"
        );
        $stmt->execute([$kodeUnit, $kodeKat, $tahun]);
        $count  = (int)$stmt->fetchColumn();
        $urutan = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        return strtoupper("$kodeUnit/$kodeKat/$tahun/$urutan");
    }

    public static function getLevelFromSkor(int $skor): string {
        if ($skor <= 4)  return 'sangat_rendah';
        if ($skor <= 8)  return 'rendah';
        if ($skor <= 14) return 'sedang';
        if ($skor <= 19) return 'tinggi';
        return 'sangat_tinggi';
    }

    public static function getWarnaBySkor(int $skor): string {
        $colors = [
            'sangat_rendah' => '#22C55E',
            'rendah'        => '#86EFAC',
            'sedang'        => '#FCD34D',
            'tinggi'        => '#F97316',
            'sangat_tinggi' => '#EF4444',
        ];
        return $colors[self::getLevelFromSkor($skor)];
    }

    public static function getLabelLevel(string $level): string {
        $labels = [
            'sangat_rendah' => 'Sangat Rendah',
            'rendah'        => 'Rendah',
            'sedang'        => 'Sedang',
            'tinggi'        => 'Tinggi',
            'sangat_tinggi' => 'Sangat Tinggi',
        ];
        return $labels[$level] ?? $level;
    }

    public static function getLabelStatus(string $status): string {
        $labels = [
            'draft'      => 'Draft',
            'diajukan'   => 'Diajukan',
            'direview'   => 'Direview',
            'disetujui'  => 'Disetujui',
            'ditolak'    => 'Ditolak',
            'selesai'    => 'Selesai',
        ];
        return $labels[$status] ?? $status;
    }

    public static function getWarnaStatus(string $status): string {
        $colors = [
            'draft'      => '#6B7280',
            'diajukan'   => '#3B82F6',
            'direview'   => '#8B5CF6',
            'disetujui'  => '#10B981',
            'ditolak'    => '#EF4444',
            'selesai'    => '#06B6D4',
        ];
        return $colors[$status] ?? '#6B7280';
    }

    public static function formatTanggal(string $date): string {
        $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $ts = strtotime($date);
        if (!$ts) return $date;
        return date('d', $ts) . ' ' . $months[(int)date('m', $ts) - 1] . ' ' . date('Y', $ts);
    }

    public static function sanitize(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    public static function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string {
        return '<input type="hidden" name="csrf_token" value="' . self::csrfToken() . '">';
    }

    public static function verifyCsrf(): void {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            http_response_code(419);
            die('CSRF token tidak valid. Silakan refresh halaman.');
        }
    }

    public static function paginate(array $data, int $total, int $page, int $perPage): array {
        return [
            'data'         => $data,
            'total'        => $total,
            'current_page' => $page,
            'per_page'     => $perPage,
            'last_page'    => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public static function logActivity(string $aksi, string $tabel = '', int $recordId = 0, array $detail = []): void {
        $db   = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO log_aktivitas
            (user_id, nama_user, role_user, aksi, tabel_target, record_id, detail, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            Auth::id(),
            Auth::user()['nama'] ?? 'System',
            Auth::role() ?? '-',
            $aksi,
            $tabel ?: null,
            $recordId ?: null,
            $detail ? json_encode($detail) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    }

    public static function renderPagination(array $pagination, string $baseUrl): string {
        if ($pagination['last_page'] <= 1) return '';
        $html = '<div class="flex items-center justify-between mt-4"><div class="text-sm text-gray-600">Menampilkan ' . count($pagination['data']) . ' dari ' . $pagination['total'] . ' data</div><div class="flex gap-1">';
        $current = $pagination['current_page'];
        $last    = $pagination['last_page'];
        $sep     = strpos($baseUrl, '?') !== false ? '&' : '?';

        if ($current > 1) {
            $html .= '<a href="' . $baseUrl . $sep . 'page=' . ($current - 1) . '" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">&laquo;</a>';
        }
        for ($i = max(1, $current - 2); $i <= min($last, $current + 2); $i++) {
            $active = $i === $current ? 'bg-blue-600 text-white' : 'hover:bg-gray-100';
            $html .= '<a href="' . $baseUrl . $sep . 'page=' . $i . '" class="px-3 py-1 border rounded text-sm ' . $active . '">' . $i . '</a>';
        }
        if ($current < $last) {
            $html .= '<a href="' . $baseUrl . $sep . 'page=' . ($current + 1) . '" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">&raquo;</a>';
        }
        $html .= '</div></div>';
        return $html;
    }
}
