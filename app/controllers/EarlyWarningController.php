<?php
class EarlyWarningController extends Controller {
    public function index(): void {
        Auth::requireLogin();
        Auth::requireRole(['admin','pengelola','pimpinan']);

        $ewsData = EarlyWarning::getEWSData();

        // Calculate stats from EWS data
        $stats = ['sangat_tinggi' => 0, 'tinggi' => 0, 'sedang' => 0];
        $heatmapData = [];
        foreach ($ewsData as $r) {
            $level = $r['level_risiko'] ?? Helper::getLevelFromSkor($r['skor_risiko']);
            if (isset($stats[$level])) $stats[$level]++;
            // Count mitigasi aktif per risiko
            $db = Database::getInstance()->getConnection();
            $mStmt = $db->prepare("SELECT COUNT(*) FROM mitigasi WHERE risiko_id = ? AND status IN ('belum_mulai','sedang_berjalan')");
            $mStmt->execute([$r['id']]);
            $r['mitigasi_count'] = (int)$mStmt->fetchColumn();
            // Heatmap data
            if ($r['kemungkinan'] && $r['dampak']) {
                $key = $r['kemungkinan'] . '_' . $r['dampak'];
                $heatmapData[$key] = ($heatmapData[$key] ?? 0) + 1;
            }
        }

        // Re-fetch with mitigasi count
        $enrichedData = [];
        foreach ($ewsData as $r) {
            $db = Database::getInstance()->getConnection();
            $mStmt = $db->prepare("SELECT COUNT(*) FROM mitigasi WHERE risiko_id = ? AND status IN ('belum_mulai','sedang_berjalan')");
            $mStmt->execute([$r['id']]);
            $r['mitigasi_count'] = (int)$mStmt->fetchColumn();
            $enrichedData[] = $r;
        }

        $this->view('early_warning.index', [
            'title'   => 'Early Warning System',
            'ewsData' => $enrichedData,
            'stats'   => $stats,
            'heatmap' => $heatmapData,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }
}
