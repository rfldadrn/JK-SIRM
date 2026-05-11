<?php
class LogAktivitasController extends Controller {
    private LogAktivitas $model;

    public function __construct() {
        Auth::requireRole(['admin']);
        $this->model = new LogAktivitas();
    }

    public function index(): void {
        $page   = max(1, (int)($this->get('page') ?? 1));
        $filter = [];
        foreach (['user_id','aksi','tanggal_dari','tanggal_sampai'] as $f) {
            if (!empty($_GET[$f])) $filter[$f] = $_GET[$f];
        }
        $result = $this->model->getAllPaginated($page, $filter);
        $users = (new User())->findAll([], 'nama ASC');
        $this->view('admin.log_aktivitas.index', [
            'title'      => 'Log Aktivitas',
            'logs'       => $result['data'],
            'pagination' => Helper::renderPagination($result, BASE_URL . '/admin/log'),
            'users'      => $users,
            'filter'     => $filter,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }
}
