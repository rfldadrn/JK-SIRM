<?php
class KategoriController extends Controller {
    private KategoriRisiko $model;

    public function __construct() {
        Auth::requireRole(['admin']);
        $this->model = new KategoriRisiko();
    }

    public function index(): void {
        $kategori = $this->model->findAll([], 'nama ASC');
        $this->view('admin.kategori.index', [
            'title'    => 'Kelola Kategori Risiko',
            'kategori' => $kategori,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function create(): void {
        $this->view('admin.kategori.form', [
            'title'    => 'Tambah Kategori',
            'kategori' => null,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function store(): void {
        Helper::verifyCsrf();
        $v = new Validation();
        if (!$v->validate($_POST, [
            'kode' => 'required|max:10|unique:kategori_risiko,kode',
            'nama' => 'required|max:100',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('admin/kategori/create');
        }

        $this->model->insert([
            'kode'      => strtoupper(Helper::sanitize($this->post('kode'))),
            'nama'      => Helper::sanitize($this->post('nama')),
            'deskripsi' => Helper::sanitize($this->post('deskripsi', '')),
            'warna_hex' => $this->post('warna_hex', '#6B7280'),
        ]);

        Helper::logActivity('create_kategori', 'kategori_risiko');
        Session::setFlash('success', 'Kategori berhasil ditambahkan.');
        $this->redirect('admin/kategori');
    }

    public function edit(int $id): void {
        $kategori = $this->model->findById($id);
        if (!$kategori) { $this->redirect('admin/kategori'); }
        $this->view('admin.kategori.form', [
            'title'    => 'Edit Kategori',
            'kategori' => $kategori,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function update(int $id): void {
        Helper::verifyCsrf();
        $this->model->update($id, [
            'nama'      => Helper::sanitize($this->post('nama')),
            'deskripsi' => Helper::sanitize($this->post('deskripsi', '')),
            'warna_hex' => $this->post('warna_hex', '#6B7280'),
            'is_active' => (int)$this->post('is_active', 1),
        ]);
        Helper::logActivity('update_kategori', 'kategori_risiko', $id);
        Session::setFlash('success', 'Kategori berhasil diperbarui.');
        $this->redirect('admin/kategori');
    }
}
