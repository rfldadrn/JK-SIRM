<?php
class NotifikasiController extends Controller {
    private Notifikasi $model;

    public function __construct() {
        Auth::requireLogin();
        $this->model = new Notifikasi();
    }

    public function index(): void {
        $page = max(1, (int)($this->get('page') ?? 1));
        $result = $this->model->getAll(Auth::id(), $page);
        $this->view('notifikasi.index', [
            'title'       => 'Notifikasi',
            'notifikasis' => $result['data'],
            'pagination'  => Helper::renderPagination($result, BASE_URL . '/notifikasi'),
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function read(int $id): void {
        $this->model->markRead($id, Auth::id());
        $redirect = $this->get('redirect');
        if ($redirect && filter_var($redirect, FILTER_VALIDATE_URL)) {
            header('Location: ' . $redirect);
            exit;
        }
        $this->redirect('notifikasi');
    }

    public function readAll(): void {
        $this->model->markAllRead(Auth::id());
        Session::setFlash('success', 'Semua notifikasi ditandai telah dibaca.');
        $this->redirect('notifikasi');
    }
}
