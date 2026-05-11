<?php
class UserController extends Controller {
    private User $model;

    public function __construct() {
        Auth::requireRole(['admin']);
        $this->model = new User();
    }

    public function index(): void {
        $users = $this->model->getWithUnit();
        $this->view('admin.users.index', [
            'title' => 'Kelola Pengguna',
            'users' => $users,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function create(): void {
        $units = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('admin.users.create', [
            'title' => 'Tambah Pengguna',
            'units' => $units,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function store(): void {
        Helper::verifyCsrf();

        $v = new Validation();
        if (!$v->validate($_POST, [
            'nama'     => 'required|min:3|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,unit_kerja,pengelola,pimpinan',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('admin/users/create');
        }

        $this->model->insert([
            'nama'          => Helper::sanitize($this->post('nama')),
            'email'         => $this->post('email'),
            'password'      => password_hash($this->post('password'), PASSWORD_DEFAULT),
            'role'          => $this->post('role'),
            'unit_kerja_id' => $this->post('unit_kerja_id') ? (int)$this->post('unit_kerja_id') : null,
            'nip'           => $this->post('nip') ? Helper::sanitize($this->post('nip')) : null,
            'jabatan'       => $this->post('jabatan') ? Helper::sanitize($this->post('jabatan')) : null,
            'no_hp'         => $this->post('no_hp') ? Helper::sanitize($this->post('no_hp')) : null,
        ]);

        Helper::logActivity('create_user', 'users');
        Session::setFlash('success', 'Pengguna berhasil ditambahkan.');
        $this->redirect('admin/users');
    }

    public function edit(int $id): void {
        $user  = $this->model->findById($id);
        if (!$user) { $this->redirect('admin/users'); }
        $units = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('admin.users.edit', [
            'title'    => 'Edit Pengguna',
            'editUser' => $user,
            'units'    => $units,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function update(int $id): void {
        Helper::verifyCsrf();
        $user = $this->model->findById($id);
        if (!$user) { $this->redirect('admin/users'); }

        $data = [
            'nama'          => Helper::sanitize($this->post('nama')),
            'email'         => $this->post('email'),
            'role'          => $this->post('role'),
            'unit_kerja_id' => $this->post('unit_kerja_id') ? (int)$this->post('unit_kerja_id') : null,
            'nip'           => $this->post('nip') ? Helper::sanitize($this->post('nip')) : null,
            'jabatan'       => $this->post('jabatan') ? Helper::sanitize($this->post('jabatan')) : null,
            'no_hp'         => $this->post('no_hp') ? Helper::sanitize($this->post('no_hp')) : null,
            'is_active'     => (int)$this->post('is_active', 1),
        ];

        if ($this->post('password')) {
            $data['password'] = password_hash($this->post('password'), PASSWORD_DEFAULT);
        }

        // Check email uniqueness if changed
        if ($data['email'] !== $user['email']) {
            $exists = $this->model->findOne(['email' => $data['email']]);
            if ($exists) {
                Session::setFlash('error', 'Email sudah digunakan.');
                $this->redirect('admin/users/edit/' . $id);
            }
        }

        $this->model->update($id, $data);
        Helper::logActivity('update_user', 'users', $id);
        Session::setFlash('success', 'Pengguna berhasil diperbarui.');
        $this->redirect('admin/users');
    }

    public function toggle(int $id): void {
        Helper::verifyCsrf();
        $user = $this->model->findById($id);
        if (!$user || $user['id'] == Auth::id()) { $this->redirect('admin/users'); }
        $this->model->update($id, ['is_active' => $user['is_active'] ? 0 : 1]);
        Helper::logActivity('toggle_user', 'users', $id);
        Session::setFlash('success', 'Status pengguna berhasil diubah.');
        $this->redirect('admin/users');
    }
}
