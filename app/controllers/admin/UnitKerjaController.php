<?php
class UnitKerjaController extends Controller {
    private UnitKerja $model;

    public function __construct() {
        Auth::requireRole(['admin']);
        $this->model = new UnitKerja();
    }

    public function index(): void {
        $units = $this->model->findAll([], 'nama_unit ASC');
        $this->view('admin.unit_kerja.index', [
            'title' => 'Kelola Unit Kerja',
            'units' => $units,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function create(): void {
        $this->view('admin.unit_kerja.form', [
            'title' => 'Tambah Unit Kerja',
            'unit'  => null,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function store(): void {
        Helper::verifyCsrf();
        $v = new Validation();
        if (!$v->validate($_POST, [
            'kode_unit'  => 'required|max:20|unique:unit_kerja,kode_unit',
            'nama_unit'  => 'required|max:100',
            'jenis_unit' => 'required|in:fakultas,biro,lembaga,upt,sekolah',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('admin/unit-kerja/create');
        }

        $this->model->insert([
            'kode_unit'  => strtoupper(Helper::sanitize($this->post('kode_unit'))),
            'nama_unit'  => Helper::sanitize($this->post('nama_unit')),
            'jenis_unit' => $this->post('jenis_unit'),
            'deskripsi'  => Helper::sanitize($this->post('deskripsi', '')),
        ]);

        Helper::logActivity('create_unit_kerja', 'unit_kerja');
        Session::setFlash('success', 'Unit kerja berhasil ditambahkan.');
        $this->redirect('admin/unit-kerja');
    }

    public function edit(int $id): void {
        $unit = $this->model->findById($id);
        if (!$unit) { $this->redirect('admin/unit-kerja'); }
        $this->view('admin.unit_kerja.form', [
            'title' => 'Edit Unit Kerja',
            'unit'  => $unit,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function update(int $id): void {
        Helper::verifyCsrf();
        $unit = $this->model->findById($id);
        if (!$unit) { $this->redirect('admin/unit-kerja'); }

        $data = [
            'nama_unit'  => Helper::sanitize($this->post('nama_unit')),
            'jenis_unit' => $this->post('jenis_unit'),
            'deskripsi'  => Helper::sanitize($this->post('deskripsi', '')),
            'is_active'  => (int)$this->post('is_active', 1),
        ];

        // Check kode uniqueness if changed
        $newKode = strtoupper(Helper::sanitize($this->post('kode_unit')));
        if ($newKode !== $unit['kode_unit']) {
            $exists = $this->model->findOne(['kode_unit' => $newKode]);
            if ($exists) {
                Session::setFlash('error', 'Kode unit sudah digunakan.');
                $this->redirect('admin/unit-kerja/edit/' . $id);
            }
            $data['kode_unit'] = $newKode;
        }

        $this->model->update($id, $data);
        Helper::logActivity('update_unit_kerja', 'unit_kerja', $id);
        Session::setFlash('success', 'Unit kerja berhasil diperbarui.');
        $this->redirect('admin/unit-kerja');
    }
}
