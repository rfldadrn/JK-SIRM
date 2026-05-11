<?php
class RisikoController extends Controller {
    private Risiko $model;

    public function __construct() {
        Auth::requireLogin();
        $this->model = new Risiko();
    }

    public function index(): void {
        $role   = Auth::role();
        $filter = [];
        if ($role === 'unit_kerja') {
            $filter['unit_kerja_id'] = Auth::user()['unit_kerja_id'];
        }
        foreach (['status','kategori_id','tahun','unit_kerja_id','search'] as $f) {
            if (!empty($_GET[$f])) $filter[$f] = $_GET[$f];
        }
        $page    = max(1, (int)($this->get('page') ?? 1));
        $risiko  = $this->model->getAllWithRelations($filter, $page);
        $kategori = (new KategoriRisiko())->findAll([], 'nama ASC');
        $units    = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('risiko.index', compact('risiko','kategori','units') + [
            'title'   => 'Daftar Risiko',
            'filter'  => $filter,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function create(): void {
        Auth::requireRole(['admin','unit_kerja','pengelola']);
        $kategori = (new KategoriRisiko())->findAll(['is_active' => 1], 'nama ASC');
        $units    = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('risiko.create', [
            'title'    => 'Input Risiko Baru',
            'kategori' => $kategori,
            'units'    => $units,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function store(): void {
        Auth::requireRole(['admin','unit_kerja','pengelola']);
        Helper::verifyCsrf();

        $v = new Validation();
        if (!$v->validate($_POST, [
            'judul'       => 'required|min:10|max:200',
            'deskripsi'   => 'required|min:20',
            'kategori_id' => 'required',
            'tahun'       => 'required|integer',
            'semester'    => 'required|in:1,2',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('risiko/create');
        }

        $user   = Auth::user();
        $unitId = $user['unit_kerja_id'] ?? (int)$this->post('unit_kerja_id');
        if (!$unitId) {
            Session::setFlash('error', 'Unit kerja wajib dipilih.');
            $this->redirect('risiko/create');
        }
        $kode   = $this->model->generateKode($unitId, (int)$this->post('kategori_id'), (int)$this->post('tahun'));
        $lampiran = null;

        try {
            if (!empty($_FILES['file_lampiran']['name'])) {
                $lampiran = Upload::file('file_lampiran', 'lampiran');
            }
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('risiko/create');
        }

        $aksi   = $this->post('aksi', 'draft');
        $status = $aksi === 'ajukan' ? 'diajukan' : 'draft';

        $id = $this->model->insert([
            'kode_risiko'       => $kode,
            'judul'             => Helper::sanitize($this->post('judul')),
            'deskripsi'         => Helper::sanitize($this->post('deskripsi')),
            'penyebab'          => Helper::sanitize($this->post('penyebab', '')),
            'dampak_potensial'  => Helper::sanitize($this->post('dampak_potensial', '')),
            'kategori_id'       => (int)$this->post('kategori_id'),
            'unit_kerja_id'     => $unitId,
            'pemilik_risiko_id' => Auth::id(),
            'status'            => $status,
            'tahun'             => (int)$this->post('tahun'),
            'semester'          => (int)$this->post('semester'),
            'file_lampiran'     => $lampiran,
        ]);

        if ($status === 'diajukan') {
            Notif::sendToRole('pengelola',
                "Risiko baru diajukan: $kode",
                "Risiko \"{$_POST['judul']}\" memerlukan review.",
                'review_required',
                BASE_URL . '/risiko/detail/' . $id,
                $id
            );
        }

        Helper::logActivity('create_risiko', 'risiko', $id);
        Session::setFlash('success', "Risiko $kode berhasil disimpan.");
        $this->redirect('risiko/detail/' . $id);
    }

    public function detail(int $id): void {
        $risiko = $this->model->getDetail($id);
        if (!$risiko) { http_response_code(404); die('Risiko tidak ditemukan.'); }

        // Check access for unit_kerja role
        if (Auth::role() === 'unit_kerja' && $risiko['unit_kerja_id'] != Auth::user()['unit_kerja_id']) {
            http_response_code(403); die('Akses ditolak.');
        }

        $penilaian  = (new PenilaianRisiko())->getByRisiko($id);
        $mitigasi   = (new Mitigasi())->getByRisiko($id);
        $pemantauan = (new Pemantauan())->getByRisiko($id);
        $latestPen  = (new PenilaianRisiko())->getLatestByRisiko($id);
        $users      = (new User())->findAll(['is_active' => 1], 'nama ASC');

        $this->view('risiko.detail', [
            'title'      => 'Detail Risiko',
            'risiko'     => $risiko,
            'penilaian'  => $penilaian,
            'mitigasi'   => $mitigasi,
            'pemantauan' => $pemantauan,
            'latestPen'  => $latestPen,
            'users'      => $users,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function edit(int $id): void {
        $risiko = $this->model->getDetail($id);
        if (!$risiko || !in_array($risiko['status'], ['draft','ditolak'])) {
            Session::setFlash('error', 'Risiko tidak dapat diedit.');
            $this->redirect('risiko');
        }
        if ($risiko['pemilik_risiko_id'] != Auth::id() && Auth::role() !== 'admin') {
            $this->redirect('risiko');
        }

        $kategori = (new KategoriRisiko())->findAll(['is_active' => 1], 'nama ASC');
        $units    = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('risiko.edit', [
            'title'    => 'Edit Risiko',
            'risiko'   => $risiko,
            'kategori' => $kategori,
            'units'    => $units,
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function update(int $id): void {
        Helper::verifyCsrf();
        $risiko = $this->model->findById($id);
        if (!$risiko || !in_array($risiko['status'], ['draft','ditolak'])) {
            $this->redirect('risiko');
        }

        $v = new Validation();
        if (!$v->validate($_POST, [
            'judul'       => 'required|min:10|max:200',
            'deskripsi'   => 'required|min:20',
            'kategori_id' => 'required',
            'tahun'       => 'required|integer',
            'semester'    => 'required|in:1,2',
        ])) {
            Session::setFlash('error', implode(' ', $v->errors()));
            $this->redirect('risiko/edit/' . $id);
        }

        $lampiran = $risiko['file_lampiran'];
        try {
            if (!empty($_FILES['file_lampiran']['name'])) {
                Upload::delete($lampiran);
                $lampiran = Upload::file('file_lampiran', 'lampiran');
            }
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('risiko/edit/' . $id);
        }

        $aksi   = $this->post('aksi', 'draft');
        $status = $aksi === 'ajukan' ? 'diajukan' : 'draft';

        $this->model->update($id, [
            'judul'            => Helper::sanitize($this->post('judul')),
            'deskripsi'        => Helper::sanitize($this->post('deskripsi')),
            'penyebab'         => Helper::sanitize($this->post('penyebab', '')),
            'dampak_potensial' => Helper::sanitize($this->post('dampak_potensial', '')),
            'kategori_id'      => (int)$this->post('kategori_id'),
            'tahun'            => (int)$this->post('tahun'),
            'semester'         => (int)$this->post('semester'),
            'file_lampiran'    => $lampiran,
            'status'           => $status,
            'catatan_penolakan'=> null,
        ]);

        if ($status === 'diajukan') {
            Notif::sendToRole('pengelola',
                "Risiko {$risiko['kode_risiko']} diajukan ulang",
                "Risiko telah diperbarui dan diajukan kembali untuk review.",
                'review_required',
                BASE_URL . '/risiko/detail/' . $id,
                $id
            );
        }

        Helper::logActivity('update_risiko', 'risiko', $id);
        Session::setFlash('success', 'Risiko berhasil diperbarui.');
        $this->redirect('risiko/detail/' . $id);
    }

    public function ajukan(int $id): void {
        Helper::verifyCsrf();
        $risiko = $this->model->findById($id);
        if (!$risiko || $risiko['status'] !== 'draft') { $this->redirect('risiko'); }
        if ($risiko['pemilik_risiko_id'] !== Auth::id() && Auth::role() !== 'admin') {
            $this->redirect('risiko');
        }
        $this->model->updateStatus($id, 'diajukan');
        Notif::sendToRole('pengelola',
            "Risiko {$risiko['kode_risiko']} diajukan",
            "Risiko \"{$risiko['judul']}\" memerlukan review.",
            'review_required', BASE_URL . '/risiko/detail/' . $id, $id
        );
        Helper::logActivity('ajukan_risiko', 'risiko', $id);
        Session::setFlash('success', 'Risiko berhasil diajukan.');
        $this->redirect('risiko/detail/' . $id);
    }

    public function review(int $id): void {
        Auth::requireRole(['pengelola','admin']);
        Helper::verifyCsrf();
        $this->model->updateStatus($id, 'direview', ['reviewed_by' => Auth::id(), 'reviewed_at' => date('Y-m-d H:i:s')]);
        Helper::logActivity('review_risiko', 'risiko', $id);
        Session::setFlash('success', 'Risiko berhasil masuk tahap review.');
        $this->redirect('risiko/detail/' . $id);
    }

    public function setujui(int $id): void {
        Auth::requireRole(['pengelola','pimpinan','admin']);
        Helper::verifyCsrf();
        $this->model->updateStatus($id, 'disetujui', ['approved_by' => Auth::id(), 'approved_at' => date('Y-m-d H:i:s')]);
        $risiko = $this->model->findById($id);
        Notif::send($risiko['pemilik_risiko_id'],
            "Risiko {$risiko['kode_risiko']} disetujui",
            "Risiko Anda telah disetujui dan siap untuk dibuatkan rencana mitigasi.",
            'status_update', BASE_URL . '/risiko/detail/' . $id, $id
        );
        Helper::logActivity('setujui_risiko', 'risiko', $id);
        Session::setFlash('success', 'Risiko berhasil disetujui.');
        $this->redirect('risiko/detail/' . $id);
    }

    public function tolak(int $id): void {
        Auth::requireRole(['pengelola','pimpinan','admin']);
        Helper::verifyCsrf();
        $catatan = Helper::sanitize($this->post('catatan_penolakan', ''));
        $this->model->updateStatus($id, 'ditolak', ['catatan_penolakan' => $catatan]);
        $risiko = $this->model->findById($id);
        Notif::send($risiko['pemilik_risiko_id'],
            "Risiko {$risiko['kode_risiko']} ditolak",
            "Risiko Anda ditolak. Catatan: $catatan",
            'status_update', BASE_URL . '/risiko/detail/' . $id, $id
        );
        Helper::logActivity('tolak_risiko', 'risiko', $id, ['catatan' => $catatan]);
        Session::setFlash('info', 'Risiko ditolak.');
        $this->redirect('risiko/detail/' . $id);
    }

    public function selesai(int $id): void {
        Auth::requireRole(['pengelola','admin']);
        Helper::verifyCsrf();
        $this->model->updateStatus($id, 'selesai');
        Helper::logActivity('selesai_risiko', 'risiko', $id);
        Session::setFlash('success', 'Risiko ditandai selesai.');
        $this->redirect('risiko/detail/' . $id);
    }
}
