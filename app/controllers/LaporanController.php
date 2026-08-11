<?php
class LaporanController extends Controller {
    private Laporan $model;
    private const REPORT_LABELS = [
        'ringkasan_eksekutif'       => 'Ringkasan Eksekutif',
        'per_unit'                  => 'Laporan Per Unit Kerja',
        'per_kategori'              => 'Laporan Per Kategori',
        'tren_risiko'               => 'Tren Risiko',
        'kinerja_mitigasi'          => 'Kinerja Mitigasi',
        'custom'                    => 'Laporan Custom',
        'risk_register_per_unit'    => 'Laporan Risk Register (Per Unit)',
        'profil_risiko_universitas' => 'Laporan Profil Risiko Universitas (Gabungan)',
        'risk_heatmap'              => 'Laporan Visualisasi Peta Risiko (Risk Heatmap)',
    ];

    private const STORAGE_JENIS_MAP = [
        'risk_register_per_unit'    => 'per_unit',
        'profil_risiko_universitas' => 'ringkasan_eksekutif',
        'risk_heatmap'              => 'custom',
    ];

    public function __construct() {
        Auth::requireLogin();
        Auth::requireRole(['admin','pengelola','pimpinan']);
        $this->model = new Laporan();
    }

    public function index(): void {
        $page     = max(1, (int)($this->get('page') ?? 1));
        $result   = $this->model->getAll($page);
        $this->view('laporan.index', [
            'title'    => 'Laporan',
            'laporans' => $result['data'],
            'pagination' => Helper::renderPagination($result, BASE_URL . '/laporan'),
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function create(): void {
        $units = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('laporan.form', [
            'title' => 'Buat Laporan Baru',
            'units' => $units,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function generate(): void {
        Helper::verifyCsrf();

        $requestedJenis = (string)$this->post('jenis_laporan');
        $jenis          = self::STORAGE_JENIS_MAP[$requestedJenis] ?? $requestedJenis;
        $periodeAwal = $this->post('periode_awal');
        $periodeAkhir= $this->post('periode_akhir');
        $unitId      = $this->post('unit_kerja_id') ? (int)$this->post('unit_kerja_id') : null;
        $defaultJudul = 'Laporan ' . ($this->getJenisLabel($requestedJenis) ?: ucfirst(str_replace('_', ' ', $requestedJenis)));
        $judul        = $this->post('judul', $defaultJudul);

        $parameter = $_POST;
        if (isset(self::STORAGE_JENIS_MAP[$requestedJenis])) {
            $parameter['report_template'] = $requestedJenis;
        }

        $id = $this->model->insert([
            'judul'         => Helper::sanitize($judul),
            'jenis'         => $jenis,
            'periode_awal'  => $periodeAwal,
            'periode_akhir' => $periodeAkhir,
            'unit_kerja_id' => $unitId,
            'parameter'     => json_encode($parameter),
            'dibuat_oleh'   => Auth::id(),
        ]);

        Helper::logActivity('generate_laporan', 'laporan', $id);
        $this->redirect('laporan/preview/' . $id);
    }

    public function preview(int $id): void {
        $laporan = $this->model->getById($id);
        if (!$laporan) { $this->redirect('laporan'); }

        $db = Database::getInstance()->getConnection();
        $reportData = $this->getReportData($laporan, $db);
        $template = $this->extractReportTemplate($laporan);
        $letterhead = $this->getLetterheadData();
        $signatory = $this->getSignatory($laporan);

        $this->view('laporan.preview', [
            'title'      => 'Preview Laporan',
            'laporan'    => $laporan,
            'data'       => $reportData['risiko'] ?? [],
            'reportData' => $reportData,
            'jenis_text' => $this->getJenisLabel($template ?: $laporan['jenis']),
            'report_template' => $template,
            'letterhead' => $letterhead,
            'signatory' => $signatory,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function exportPdf(int $id): void {
        $laporan = $this->model->getById($id);
        if (!$laporan) { $this->redirect('laporan'); }

        $db   = Database::getInstance()->getConnection();
        $data = $this->getReportData($laporan, $db);

        // Get unit name if applicable
        $unitName = '';
        if ($laporan['unit_kerja_id']) {
            $unit = (new UnitKerja())->findById($laporan['unit_kerja_id']);
            $unitName = $unit ? $unit['nama_unit'] : '';
        }

        $letterhead = $this->getLetterheadData();
        $signatory = $this->getSignatory($laporan);
        $logoDataUri = $this->buildLogoDataUri((string)$letterhead['logo_fs_path']);

        // Generate PDF HTML
        $html = $this->generatePdfHtml($laporan, $data, $unitName, $letterhead, $signatory, $logoDataUri);

        // Use Dompdf
        $dompdfPath = __DIR__ . '/../../vendor/autoload.php';
        if (file_exists($dompdfPath)) {
            require_once $dompdfPath;
            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'sans-serif');
            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $filename = 'Laporan_SIMR_' . date('Ymd_His') . '.pdf';
            $dompdf->stream($filename, ['Attachment' => true]);
        } else {
            // Fallback: render as HTML for print
            echo $html;
            echo '<script>window.print();</script>';
        }
        exit;
    }

    private function getReportData(array $laporan, PDO $db): array {
        $where  = ["r.created_at BETWEEN ? AND ?"];
        $params = [$laporan['periode_awal'], $laporan['periode_akhir'] . ' 23:59:59'];

        if ($laporan['unit_kerja_id']) {
            $where[]  = "r.unit_kerja_id = ?";
            $params[] = $laporan['unit_kerja_id'];
        }

        $whereStr = implode(' AND ', $where);

        $data = [];

        // Common: Risiko list
        $stmt = $db->prepare("SELECT r.*, u.nama_unit, u.kode_unit, k.nama as nama_kategori,
                usr.nama as nama_pemilik,
                pr.skor_risiko, pr.level_risiko, pr.kemungkinan, pr.dampak
            FROM risiko r
            JOIN unit_kerja u ON r.unit_kerja_id = u.id
            JOIN kategori_risiko k ON r.kategori_id = k.id
            JOIN users usr ON r.pemilik_risiko_id = usr.id
            LEFT JOIN penilaian_risiko pr ON pr.id = (
                SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1
            )
            WHERE $whereStr
            ORDER BY pr.skor_risiko DESC");
        $stmt->execute($params);
        $data['risiko'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Summary stats
        $data['total_risiko'] = count($data['risiko']);
        $data['per_level'] = [];
        $data['per_kategori'] = [];
        $data['per_status'] = [];
        $data['heatmap_matrix'] = [];
        for ($d = 1; $d <= 5; $d++) {
            for ($k = 1; $k <= 5; $k++) {
                $data['heatmap_matrix'][$d][$k] = 0;
            }
        }
        foreach ($data['risiko'] as $r) {
            $level = $r['level_risiko'] ?? 'belum_dinilai';
            $data['per_level'][$level] = ($data['per_level'][$level] ?? 0) + 1;
            $data['per_kategori'][$r['nama_kategori']] = ($data['per_kategori'][$r['nama_kategori']] ?? 0) + 1;
            $data['per_status'][$r['status']] = ($data['per_status'][$r['status']] ?? 0) + 1;

            $kemungkinan = isset($r['kemungkinan']) ? (int)$r['kemungkinan'] : 0;
            $dampak      = isset($r['dampak']) ? (int)$r['dampak'] : 0;
            if ($kemungkinan >= 1 && $kemungkinan <= 5 && $dampak >= 1 && $dampak <= 5) {
                $data['heatmap_matrix'][$dampak][$kemungkinan]++;
            }
        }

        // Mitigasi summary
        $mitStmt = $db->prepare("SELECT m.status, COUNT(*) as total FROM mitigasi m
            JOIN risiko r ON m.risiko_id = r.id
            WHERE $whereStr GROUP BY m.status");
        $mitStmt->execute($params);
        $data['mitigasi_summary'] = $mitStmt->fetchAll(PDO::FETCH_ASSOC);

        return $data;
    }

    private function generatePdfHtml(
        array $laporan,
        array $data,
        string $unitName,
        array $letterhead,
        array $signatory,
        ?string $logoDataUri
    ): string {
        $template = $this->extractReportTemplate($laporan);
        $jenisText = $this->getJenisLabel($template ?: $laporan['jenis']);

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>
            body { font-family: "Helvetica Neue", Arial, sans-serif; font-size: 11px; color: #333; margin: 0; }
            .container { padding: 20px; }
            .kop { border-bottom: 3px double #0f172a; padding-bottom: 10px; margin-bottom: 18px; }
            .kop-table { width: 100%; border-collapse: collapse; }
            .kop-table td { border: none; vertical-align: middle; padding: 0; }
            .kop-logo-cell { width: 90px; text-align: left; }
            .kop-logo { width: 74px; height: 74px; object-fit: contain; }
            .kop-logo-placeholder { width: 74px; height: 74px; border: 1px dashed #94a3b8; color: #64748b; font-size: 9px; text-align: center; line-height: 74px; }
            .kop-text { text-align: center; }
            .kop-instansi { font-size: 18px; font-weight: bold; color: #0f172a; margin: 0; }
            .kop-unit { font-size: 14px; font-weight: bold; color: #0f172a; margin: 2px 0 0; }
            .kop-sistem { font-size: 12px; color: #334155; margin: 2px 0; }
            .kop-alamat { font-size: 10px; color: #475569; margin: 0; }
            .judul-laporan { text-align: center; margin: 14px 0 10px; }
            .judul-laporan h2 { font-size: 14px; margin: 0; color: #0f172a; }
            .judul-laporan p { margin: 4px 0 0; color: #64748b; font-size: 10px; }
            .section { margin-bottom: 15px; }
            .section h3 { font-size: 13px; color: #1e3a8a; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
            th { background-color: #1e3a8a; color: white; padding: 6px 8px; text-align: left; font-size: 10px; }
            td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
            tr:nth-child(even) { background-color: #f8fafc; }
            .badge { padding: 2px 8px; border-radius: 10px; color: white; font-size: 9px; font-weight: bold; display: inline-block; }
            .footer { text-align: center; border-top: 1px solid #e2e8f0; padding-top: 10px; margin-top: 30px; font-size: 9px; color: #94a3b8; }
            .info-table { width: auto; }
            .info-table td { border: none; padding: 3px 10px 3px 0; }
            .info-table td:first-child { font-weight: bold; color: #4a5568; }
            .signature-wrap { margin-top: 22px; width: 100%; }
            .signature-box { width: 280px; margin-left: auto; text-align: center; page-break-inside: avoid; }
            .signature-location { font-size: 10px; margin-bottom: 2px; color: #334155; }
            .signature-role { font-size: 10px; margin-bottom: 50px; color: #334155; }
            .signature-name { font-size: 11px; font-weight: bold; text-decoration: underline; color: #0f172a; }
            .signature-title { font-size: 10px; margin-top: 2px; color: #475569; }
            @page { margin: 20mm 15mm; }
        </style></head><body><div class="container">';

        // Header / Kop Surat
        $html .= '<div class="kop"><table class="kop-table"><tr>';
        $html .= '<td class="kop-logo-cell">';
        if ($logoDataUri) {
            $html .= '<img class="kop-logo" src="' . $logoDataUri . '" alt="Logo Instansi">';
        } else {
            $html .= '<div class="kop-logo-placeholder">LOGO</div>';
        }
        $html .= '</td>';
        $html .= '<td class="kop-text">';
        $html .= '<p class="kop-instansi">' . htmlspecialchars((string)$letterhead['institution']) . '</p>';
        $html .= '<p class="kop-unit">' . htmlspecialchars((string)$letterhead['unit']) . '</p>';
        $html .= '<p class="kop-sistem">' . htmlspecialchars((string)$letterhead['system']) . '</p>';
        $html .= '<p class="kop-alamat">' . htmlspecialchars((string)$letterhead['address']) . '</p>';
        $html .= '</td>';
        $html .= '<td style="width:90px;"></td>';
        $html .= '</tr></table></div>';

        $html .= '<div class="judul-laporan">';
        $html .= '<h2>' . htmlspecialchars($laporan['judul']) . '</h2>';
        $html .= '<p>Jenis: ' . htmlspecialchars($jenisText) . '</p>';
        $html .= '</div>';

        // Info
        $html .= '<div class="section"><table class="info-table">';
        $html .= '<tr><td>Periode</td><td>: ' . Helper::formatTanggal($laporan['periode_awal']) . ' s/d ' . Helper::formatTanggal($laporan['periode_akhir']) . '</td></tr>';
        if ($unitName) {
            $html .= '<tr><td>Unit Kerja</td><td>: ' . htmlspecialchars($unitName) . '</td></tr>';
        }
        $html .= '<tr><td>Tanggal Cetak</td><td>: ' . Helper::formatTanggal(date('Y-m-d')) . '</td></tr>';
        $html .= '</table></div>';

        // Summary
        $html .= '<div class="section"><h3>Ringkasan</h3>';
        $html .= '<table><tr><th>Metrik</th><th>Jumlah</th></tr>';
        $html .= '<tr><td>Total Risiko</td><td>' . $data['total_risiko'] . '</td></tr>';
        foreach ($data['per_level'] as $level => $count) {
            $html .= '<tr><td>Level ' . Helper::getLabelLevel($level) . '</td><td>' . $count . '</td></tr>';
        }
        $html .= '</table></div>';

        // Per status
        if (!empty($data['per_status'])) {
            $html .= '<div class="section"><h3>Distribusi Status</h3><table><tr><th>Status</th><th>Jumlah</th></tr>';
            foreach ($data['per_status'] as $status => $count) {
                $html .= '<tr><td>' . Helper::getLabelStatus($status) . '</td><td>' . $count . '</td></tr>';
            }
            $html .= '</table></div>';
        }

        // Per kategori
        if (!empty($data['per_kategori'])) {
            $html .= '<div class="section"><h3>Distribusi Kategori</h3><table><tr><th>Kategori</th><th>Jumlah</th></tr>';
            foreach ($data['per_kategori'] as $kat => $count) {
                $html .= '<tr><td>' . htmlspecialchars($kat) . '</td><td>' . $count . '</td></tr>';
            }
            $html .= '</table></div>';
        }

        if (($template ?: $laporan['jenis']) === 'risk_heatmap' && !empty($data['heatmap_matrix'])) {
            $html .= '<div class="section"><h3>Peta Risiko (Risk Heatmap)</h3>';
            $html .= '<table><tr><th rowspan="2">Dampak \\ Kemungkinan</th><th colspan="5">Kemungkinan</th></tr><tr>';
            for ($k = 1; $k <= 5; $k++) {
                $html .= '<th>' . $k . '</th>';
            }
            $html .= '</tr>';
            for ($d = 5; $d >= 1; $d--) {
                $html .= '<tr><th>' . $d . '</th>';
                for ($k = 1; $k <= 5; $k++) {
                    $count = $data['heatmap_matrix'][$d][$k] ?? 0;
                    $color = RiskMatrix::getColor($k, $d);
                    $html .= '<td style="background-color:' . $color . ';text-align:center;font-weight:bold;">' . $count . '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</table></div>';
        }

        // Detail table
        $html .= '<div class="section"><h3>Daftar Risiko</h3>';
        $html .= '<table><tr><th>No</th><th>Kode</th><th>Judul</th><th>Unit</th><th>Kategori</th><th>Skor</th><th>Level</th><th>Status</th></tr>';
        foreach ($data['risiko'] as $i => $r) {
            $skor  = $r['skor_risiko'] ?? '-';
            $level = $r['level_risiko'] ? Helper::getLabelLevel($r['level_risiko']) : '-';
            $color = $r['skor_risiko'] ? Helper::getWarnaBySkor((int)$r['skor_risiko']) : '#6B7280';
            $html .= '<tr>';
            $html .= '<td>' . ($i + 1) . '</td>';
            $html .= '<td>' . htmlspecialchars($r['kode_risiko']) . '</td>';
            $html .= '<td>' . htmlspecialchars($r['judul']) . '</td>';
            $html .= '<td>' . htmlspecialchars($r['nama_unit']) . '</td>';
            $html .= '<td>' . htmlspecialchars($r['nama_kategori']) . '</td>';
            $html .= '<td>' . $skor . '</td>';
            $html .= '<td><span class="badge" style="background-color:' . $color . '">' . $level . '</span></td>';
            $html .= '<td>' . Helper::getLabelStatus($r['status']) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</table></div>';

        // Mitigasi summary
        if (!empty($data['mitigasi_summary'])) {
            $html .= '<div class="section"><h3>Status Mitigasi</h3><table><tr><th>Status</th><th>Jumlah</th></tr>';
            $statusLabels = ['belum_mulai'=>'Belum Mulai','sedang_berjalan'=>'Sedang Berjalan','selesai'=>'Selesai','ditunda'=>'Ditunda','dibatalkan'=>'Dibatalkan'];
            foreach ($data['mitigasi_summary'] as $ms) {
                $html .= '<tr><td>' . ($statusLabels[$ms['status']] ?? $ms['status']) . '</td><td>' . $ms['total'] . '</td></tr>';
            }
            $html .= '</table></div>';
        }

        // Signature
        $html .= '<div class="signature-wrap"><div class="signature-box">';
        $html .= '<div class="signature-location">Padang, ' . Helper::formatTanggal(date('Y-m-d')) . '</div>';
        $html .= '<div class="signature-role">Penanggung Jawab Laporan</div>';
        $html .= '<div class="signature-name">' . htmlspecialchars((string)$signatory['name']) . '</div>';
        $html .= '<div class="signature-title">' . htmlspecialchars((string)$signatory['title']) . '</div>';
        $html .= '</div></div>';

        // Footer
        $html .= '<div class="footer">';
        $html .= '<p>Dokumen ini dicetak secara otomatis oleh SIMR UNP pada ' . date('d/m/Y H:i:s') . '</p>';
        $html .= '</div>';

        $html .= '</div></body></html>';
        return $html;
    }

    private function getLetterheadData(): array {
        $logoWebPath = '/assets/img/logo-unp.png';
        return [
            'institution' => 'UNIVERSITAS NEGERI PADANG',
            'unit' => 'SISTEM INFORMASI MANAJEMEN RISIKO',
            'system' => 'SIMR',
            'address' => 'Jl. Prof. Dr. Hamka, Air Tawar, Kota Padang, Sumatera Barat',
            'logo_web_path' => BASE_URL . $logoWebPath,
            'logo_fs_path' => dirname(__DIR__, 2) . '/public' . $logoWebPath,
        ];
    }

    private function getSignatory(array $laporan): array {
        $name = trim((string)($laporan['nama_pembuat'] ?? ''));
        $name = $name !== '' ? $name : '........................................';

        $title = trim((string)($laporan['jabatan_pembuat'] ?? ''));
        if ($title === '') {
            $title = $this->getRoleLabel((string)($laporan['role_pembuat'] ?? ''));
        }

        return [
            'name' => $name,
            'title' => $title,
        ];
    }

    private function getRoleLabel(string $role): string {
        $labels = [
            'admin' => 'Administrator SIMR',
            'unit_kerja' => 'Perwakilan Unit Kerja',
            'pengelola' => 'Pengelola Risiko',
            'pimpinan' => 'Pimpinan',
        ];

        return $labels[$role] ?? 'Penanggung Jawab';
    }

    private function buildLogoDataUri(string $logoPath): ?string {
        if (!is_file($logoPath) || !is_readable($logoPath)) {
            return null;
        }

        $mime = mime_content_type($logoPath);
        if (!is_string($mime) || strpos($mime, 'image/') !== 0) {
            return null;
        }

        $raw = file_get_contents($logoPath);
        if ($raw === false) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }

    private function extractReportTemplate(array $laporan): ?string {
        if (empty($laporan['parameter'])) {
            return null;
        }

        $parameter = json_decode((string)$laporan['parameter'], true);
        if (!is_array($parameter) || empty($parameter['report_template'])) {
            return null;
        }

        return (string)$parameter['report_template'];
    }

    private function getJenisLabel(string $jenis): string {
        return self::REPORT_LABELS[$jenis] ?? ucwords(str_replace('_', ' ', $jenis));
    }
}
