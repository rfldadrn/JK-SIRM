# BRD — Sistem Informasi Manajemen Risiko (SIMR) UNP
**Versi:** 2.0 | **Stack:** PHP Native >= 7.4 + MVC + MySQL | **Env:** Laragon

---

## 1. STRUKTUR PROJECT

```
simr_unp/
├── app/
│   ├── config/
│   │   ├── Database.php          ← koneksi PDO MySQL
│   │   └── Config.php            ← konstanta global (BASE_URL, UPLOAD_PATH, dll)
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── RisikoController.php
│   │   ├── PenilaianController.php
│   │   ├── MitigasiController.php
│   │   ├── PemantauanController.php
│   │   ├── LaporanController.php
│   │   ├── NotifikasiController.php
│   │   └── admin/
│   │       ├── UserController.php
│   │       ├── UnitKerjaController.php
│   │       ├── KategoriController.php
│   │       └── ThresholdController.php
│   ├── models/
│   │   ├── User.php
│   │   ├── UnitKerja.php
│   │   ├── Risiko.php
│   │   ├── KategoriRisiko.php
│   │   ├── PenilaianRisiko.php
│   │   ├── Mitigasi.php
│   │   ├── Pemantauan.php
│   │   ├── Notifikasi.php
│   │   ├── Laporan.php
│   │   ├── RiskThreshold.php
│   │   └── LogAktivitas.php
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── header.php
│   │   │   ├── sidebar.php       ← sidebar dinamis per role
│   │   │   └── footer.php
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── forgot_password.php
│   │   ├── dashboard/
│   │   │   ├── admin.php
│   │   │   ├── unit_kerja.php
│   │   │   ├── pengelola.php
│   │   │   └── pimpinan.php
│   │   ├── risiko/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   ├── detail.php
│   │   │   └── edit.php
│   │   ├── penilaian/
│   │   │   ├── index.php
│   │   │   └── form.php
│   │   ├── mitigasi/
│   │   │   ├── index.php
│   │   │   ├── form.php
│   │   │   └── update_progres.php
│   │   ├── pemantauan/
│   │   │   ├── index.php
│   │   │   └── form.php
│   │   ├── laporan/
│   │   │   ├── index.php
│   │   │   ├── form.php
│   │   │   └── preview.php
│   │   ├── notifikasi/
│   │   │   └── index.php
│   │   ├── early_warning/
│   │   │   └── index.php
│   │   └── admin/
│   │       ├── users/
│   │       │   ├── index.php
│   │       │   ├── create.php
│   │       │   └── edit.php
│   │       ├── unit_kerja/
│   │       │   ├── index.php
│   │       │   └── form.php
│   │       ├── kategori/
│   │       │   ├── index.php
│   │       │   └── form.php
│   │       ├── threshold/
│   │       │   └── index.php
│   │       └── log_aktivitas/
│   │           └── index.php
│   └── helpers/
│       ├── Session.php           ← session management + flash message
│       ├── Validation.php        ← validasi input form
│       ├── Upload.php            ← upload file lampiran
│       ├── Helper.php            ← fungsi umum (kode risiko, format tanggal, dll)
│       ├── Auth.php              ← cek login, cek role, middleware manual
│       ├── RiskMatrix.php        ← hitung skor, level, warna
│       ├── Notif.php             ← helper kirim notifikasi in-app
│       └── EarlyWarning.php      ← logika EWS & eskalasi
├── core/
│   ├── App.php                   ← router utama (parse URL → controller@method)
│   ├── Controller.php            ← base controller (render view, redirect)
│   └── Model.php                 ← base model (PDO wrapper, query builder sederhana)
├── public/
│   ├── index.php                 ← entry point
│   ├── .htaccess                 ← rewrite semua ke index.php
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── app.js
│   └── uploads/
│       ├── lampiran/             ← file lampiran risiko
│       └── foto_profil/
├── .htaccess                     ← redirect ke public/
├── database/
│   ├── simr_unp.sql              ← DDL lengkap + seed data
│   └── migrations/               ← optional: file SQL per tabel
├── README.md
└── SETUP_GUIDE.md
```

---

## 2. CORE FILES

### `core/App.php` — Router
```php
<?php
class App {
    protected $controller = 'DashboardController';
    protected $method     = 'index';
    protected $params     = [];

    public function __construct() {
        $url = $this->parseUrl();

        // Mapping URL ke controller
        $controllerMap = [
            'auth'          => 'AuthController',
            'dashboard'     => 'DashboardController',
            'risiko'        => 'RisikoController',
            'penilaian'     => 'PenilaianController',
            'mitigasi'      => 'MitigasiController',
            'pemantauan'    => 'PemantauanController',
            'laporan'       => 'LaporanController',
            'notifikasi'    => 'NotifikasiController',
            'early-warning' => 'EarlyWarningController',
            'admin'         => 'admin/' . ($url[1] ?? 'UserController'),
        ];

        if ($url && isset($controllerMap[$url[0]])) {
            $segment   = $controllerMap[$url[0]];
            $ctrlFile  = '../app/controllers/' . $segment . '.php';
            if (file_exists($ctrlFile)) {
                require_once $ctrlFile;
                $ctrlClass = basename($segment);
                $this->controller = $ctrlClass;
            }
        }

        $ctrl = new $this->controller;

        if (isset($url[1]) && method_exists($ctrl, $url[1])) {
            $this->method = $url[1];
        }

        $this->params = $url ? array_values(array_slice($url, 2)) : [];

        call_user_func_array([$ctrl, $this->method], $this->params);
    }

    protected function parseUrl(): array {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
```

### `core/Controller.php` — Base Controller
```php
<?php
class Controller {
    protected function view(string $view, array $data = []): void {
        extract($data);
        $viewFile = '../app/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            die("View [$view] tidak ditemukan.");
        }
        require_once $viewFile;
    }

    protected function redirect(string $url): void {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    protected function json(array $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function post(string $key, $default = null) {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    protected function get(string $key, $default = null) {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }
}
```

### `core/Model.php` — Base Model
```php
<?php
class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll(array $where = [], string $order = '', int $limit = 0): array {
        $sql    = "SELECT * FROM {$this->table}";
        $params = [];
        if ($where) {
            $clauses = array_map(fn($k) => "$k = ?", array_keys($where));
            $sql    .= ' WHERE ' . implode(' AND ', $clauses);
            $params  = array_values($where);
        }
        if ($order) $sql .= " ORDER BY $order";
        if ($limit)  $sql .= " LIMIT $limit";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findOne(array $where): ?array {
        $result = $this->findAll($where, '', 1);
        return $result[0] ?? null;
    }

    public function findById(int $id): ?array {
        return $this->findOne(['id' => $id]);
    }

    public function insert(array $data): int {
        $cols   = implode(', ', array_keys($data));
        $places = implode(', ', array_fill(0, count($data), '?'));
        $stmt   = $this->db->prepare("INSERT INTO {$this->table} ($cols) VALUES ($places)");
        $stmt->execute(array_values($data));
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sets  = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $stmt  = $this->db->prepare("UPDATE {$this->table} SET $sets WHERE id = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(array $where = []): int {
        $sql    = "SELECT COUNT(*) FROM {$this->table}";
        $params = [];
        if ($where) {
            $clauses = array_map(fn($k) => "$k = ?", array_keys($where));
            $sql    .= ' WHERE ' . implode(' AND ', $clauses);
            $params  = array_values($where);
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function query(string $sql, array $params = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function execute(string $sql, array $params = []): bool {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
```

### `app/config/Database.php`
```php
<?php
class Database {
    private static ?Database $instance = null;
    private PDO $conn;

    private function __construct() {
        $host   = DB_HOST;
        $dbname = DB_NAME;
        $user   = DB_USER;
        $pass   = DB_PASS;
        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user, $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->conn;
    }
}
```

### `app/config/Config.php`
```php
<?php
// APP
define('APP_NAME',    'SIMR UNP');
define('BASE_URL',    'http://localhost/simr_unp/public');
define('UPLOAD_PATH', __DIR__ . '/../../public/uploads/');
define('UPLOAD_URL',  BASE_URL . '/uploads/');

// DATABASE
define('DB_HOST', 'localhost');
define('DB_NAME', 'simr_unp');
define('DB_USER', 'root');
define('DB_PASS', '');

// SESSION
define('SESSION_NAME',    'simr_session');
define('SESSION_TIMEOUT', 7200); // 2 jam

// UPLOAD
define('MAX_FILE_SIZE',   5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES',   ['pdf', 'doc', 'docx']);

// RISK THRESHOLD
define('EWS_THRESHOLD', 15); // skor >= 15 = early warning
define('ESKALASI_DAYS', 7);  // hari tanpa mitigasi sebelum eskalasi

// PAGINATION
define('PER_PAGE', 15);
```

### `public/index.php`
```php
<?php
session_name('simr_session');
session_start();

require_once '../app/config/Config.php';
require_once '../app/config/Database.php';
require_once '../core/Model.php';
require_once '../core/Controller.php';

// Auto-load helpers
foreach (glob('../app/helpers/*.php') as $helper) {
    require_once $helper;
}

// Auto-load models
foreach (glob('../app/models/*.php') as $model) {
    require_once $model;
}

// Auto-load controllers
foreach (glob('../app/controllers/*.php') as $ctrl) {
    require_once $ctrl;
}
foreach (glob('../app/controllers/admin/*.php') as $ctrl) {
    require_once $ctrl;
}

require_once '../core/App.php';
new App();
```

### `public/.htaccess`
```apache
Options -Indexes
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.+)$ index.php?url=$1 [QSA,L]
```

### `.htaccess` (root project)
```apache
RewriteEngine On
RewriteRule ^$ public/ [L]
RewriteRule (.*) public/$1 [L]
```

---

## 3. ROLE & MATRIX HAK AKSES

| Fitur | Admin | Unit Kerja | Pengelola | Pimpinan |
|---|:---:|:---:|:---:|:---:|
| Kelola pengguna & sistem | ✅ | ❌ | ❌ | ❌ |
| Input risiko baru | ✅ | ✅ | ✅ | ❌ |
| Lihat semua risiko | ✅ | Unit sendiri | ✅ | ✅ |
| Nilai risiko | ✅ | Milik sendiri | ✅ | ❌ |
| Buat rencana mitigasi | ✅ | ❌ | ✅ | ❌ |
| Update progres mitigasi | ✅ | Jika PIC | ✅ | ❌ |
| Review & approve risiko | ❌ | ❌ | ✅ | ✅ |
| Dashboard eksekutif | ✅ | Terbatas | ✅ | ✅ |
| Generate laporan & ekspor | ✅ | ❌ | ✅ | ✅ |
| Log aktivitas | ✅ | ❌ | ❌ | ❌ |

---

## 4. HELPERS

### `app/helpers/Auth.php`
```php
<?php
class Auth {
    public static function check(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function user(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function role(): ?string {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function id(): ?int {
        return $_SESSION['user_id'] ?? null;
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            Session::setFlash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
        // Cek session timeout
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
            session_destroy();
            header('Location: ' . BASE_URL . '/auth/login?timeout=1');
            exit;
        }
        $_SESSION['last_activity'] = time();
    }

    public static function requireRole(array $roles): void {
        self::requireLogin();
        if (!in_array(self::role(), $roles)) {
            http_response_code(403);
            die('Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }
    }

    public static function login(array $user): void {
        $_SESSION['user_id']       = $user['id'];
        $_SESSION['user']          = $user;
        $_SESSION['last_activity'] = time();
    }

    public static function logout(): void {
        session_unset();
        session_destroy();
    }
}
```

### `app/helpers/Session.php`
```php
<?php
class Session {
    public static function setFlash(string $key, string $message): void {
        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }

    public static function hasFlash(string $key): bool {
        return isset($_SESSION['flash'][$key]);
    }

    public static function set(string $key, $value): void {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function remove(string $key): void {
        unset($_SESSION[$key]);
    }
}
```

### `app/helpers/Helper.php`
```php
<?php
class Helper {
    // Generate kode risiko: FT/OPS/2025/001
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

    // Hitung level risiko dari skor
    public static function getLevelFromSkor(int $skor): string {
        if ($skor <= 4)  return 'sangat_rendah';
        if ($skor <= 8)  return 'rendah';
        if ($skor <= 14) return 'sedang';
        if ($skor <= 19) return 'tinggi';
        return 'sangat_tinggi';
    }

    // Warna hex per level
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

    // Label level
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

    // Label status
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

    // Warna badge status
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
            'last_page'    => (int)ceil($total / $perPage),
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
            $tabel,
            $recordId ?: null,
            $detail ? json_encode($detail) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    }
}
```

### `app/helpers/Upload.php`
```php
<?php
class Upload {
    public static function file(string $inputName, string $folder = 'lampiran'): ?string {
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $file     = $_FILES[$inputName];
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_TYPES)) {
            throw new Exception("Tipe file tidak diizinkan. Hanya: " . implode(', ', ALLOWED_TYPES));
        }
        if ($file['size'] > MAX_FILE_SIZE) {
            throw new Exception("Ukuran file melebihi batas 5MB.");
        }
        $dir = UPLOAD_PATH . $folder . '/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = uniqid() . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            throw new Exception("Gagal menyimpan file.");
        }
        return $folder . '/' . $filename;
    }

    public static function delete(?string $path): void {
        if ($path && file_exists(UPLOAD_PATH . $path)) {
            unlink(UPLOAD_PATH . $path);
        }
    }
}
```

### `app/helpers/Validation.php`
```php
<?php
class Validation {
    private array $errors = [];
    private array $data   = [];

    public function validate(array $input, array $rules): bool {
        $this->errors = [];
        $this->data   = $input;
        foreach ($rules as $field => $ruleStr) {
            $value = $input[$field] ?? '';
            foreach (explode('|', $ruleStr) as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }
        return empty($this->errors);
    }

    private function applyRule(string $field, $value, string $rule): void {
        [$ruleName, $param] = array_pad(explode(':', $rule, 2), 2, null);
        $label = ucfirst(str_replace('_', ' ', $field));
        switch ($ruleName) {
            case 'required':
                if ($value === '' || $value === null) $this->errors[$field] = "$label wajib diisi.";
                break;
            case 'min':
                if (strlen((string)$value) < (int)$param) $this->errors[$field] = "$label minimal $param karakter.";
                break;
            case 'max':
                if (strlen((string)$value) > (int)$param) $this->errors[$field] = "$label maksimal $param karakter.";
                break;
            case 'between':
                [$min, $max] = explode(',', $param);
                if ((int)$value < (int)$min || (int)$value > (int)$max)
                    $this->errors[$field] = "$label harus antara $min dan $max.";
                break;
            case 'in':
                if (!in_array($value, explode(',', $param))) $this->errors[$field] = "$label tidak valid.";
                break;
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) $this->errors[$field] = "$label tidak valid.";
                break;
            case 'integer':
                if (!is_numeric($value)) $this->errors[$field] = "$label harus angka.";
                break;
            case 'date':
                if (!strtotime($value)) $this->errors[$field] = "$label bukan tanggal valid.";
                break;
            case 'unique':
                [$table, $col] = explode(',', $param);
                $db   = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT COUNT(*) FROM $table WHERE $col = ?");
                $stmt->execute([$value]);
                if ($stmt->fetchColumn() > 0) $this->errors[$field] = "$label sudah digunakan.";
                break;
        }
    }

    public function errors(): array  { return $this->errors; }
    public function fails(): bool    { return !empty($this->errors); }
    public function passes(): bool   { return empty($this->errors); }
}
```

### `app/helpers/Notif.php`
```php
<?php
class Notif {
    private static function db(): PDO {
        return Database::getInstance()->getConnection();
    }

    public static function send(int $penerimaId, string $judul, string $pesan, string $jenis, string $actionUrl = '', int $risikoId = 0, int $pengirimId = 0): void {
        $stmt = self::db()->prepare("INSERT INTO notifikasi
            (penerima_id, pengirim_id, risiko_id, judul, pesan, jenis, action_url)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $penerimaId,
            $pengirimId ?: null,
            $risikoId ?: null,
            $judul, $pesan, $jenis, $actionUrl
        ]);
    }

    public static function sendToRole(string $role, string $judul, string $pesan, string $jenis, string $actionUrl = '', int $risikoId = 0): void {
        $stmt = self::db()->prepare("SELECT id FROM users WHERE role = ? AND is_active = 1");
        $stmt->execute([$role]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $userId) {
            self::send((int)$userId, $judul, $pesan, $jenis, $actionUrl, $risikoId, Auth::id() ?? 0);
        }
    }

    public static function sendToRoles(array $roles, string $judul, string $pesan, string $jenis, string $actionUrl = '', int $risikoId = 0): void {
        foreach ($roles as $role) {
            self::sendToRole($role, $judul, $pesan, $jenis, $actionUrl, $risikoId);
        }
    }

    public static function countUnread(int $userId): int {
        $stmt = self::db()->prepare("SELECT COUNT(*) FROM notifikasi WHERE penerima_id = ? AND is_read = 0");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function getLatest(int $userId, int $limit = 5): array {
        $stmt = self::db()->prepare("SELECT * FROM notifikasi WHERE penerima_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### `app/helpers/EarlyWarning.php`
```php
<?php
class EarlyWarning {
    private static function db(): PDO {
        return Database::getInstance()->getConnection();
    }

    // Dipanggil setiap kali penilaian disimpan
    public static function checkAndNotify(array $risiko, int $skor): void {
        if ($skor < EWS_THRESHOLD) return;

        // Cek: sudah ada notif EWS hari ini untuk risiko ini?
        $stmt = self::db()->prepare("SELECT COUNT(*) FROM notifikasi
            WHERE risiko_id = ? AND jenis = 'early_warning' AND DATE(created_at) = CURDATE()");
        $stmt->execute([$risiko['id']]);
        if ($stmt->fetchColumn() > 0) return;

        $level  = Helper::getLevelFromSkor($skor);
        $label  = Helper::getLabelLevel($level);
        $url    = BASE_URL . '/risiko/detail/' . $risiko['id'];
        $judul  = "[PERINGATAN] Risiko {$risiko['kode_risiko']} mencapai level $label";
        $pesan  = "Risiko \"{$risiko['judul']}\" dari unit {$risiko['nama_unit']} memiliki skor $skor (level $label). Segera lakukan tindakan pengendalian.";

        Notif::sendToRoles(['pengelola', 'pimpinan'], $judul, $pesan, 'early_warning', $url, $risiko['id']);
    }

    // Dipanggil via cron / script harian
    public static function checkEskalasi(): void {
        $sql = "SELECT r.*, u.kode_unit, u.nama_unit,
                    (SELECT skor_risiko FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1) as skor_terakhir
                FROM risiko r
                JOIN unit_kerja u ON r.unit_kerja_id = u.id
                WHERE r.status = 'disetujui'
                AND r.approved_at < DATE_SUB(NOW(), INTERVAL ? DAY)
                AND NOT EXISTS (
                    SELECT 1 FROM mitigasi m
                    WHERE m.risiko_id = r.id AND m.status IN ('belum_mulai','sedang_berjalan')
                )
                HAVING skor_terakhir >= ?";

        $stmt = self::db()->prepare($sql);
        $stmt->execute([ESKALASI_DAYS, EWS_THRESHOLD]);
        $risikoList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($risikoList as $risiko) {
            // Cek: sudah ada notif eskalasi hari ini?
            $cek = self::db()->prepare("SELECT COUNT(*) FROM notifikasi
                WHERE risiko_id = ? AND jenis = 'eskalasi' AND DATE(created_at) = CURDATE()");
            $cek->execute([$risiko['id']]);
            if ($cek->fetchColumn() > 0) continue;

            $url   = BASE_URL . '/risiko/detail/' . $risiko['id'];
            $judul = "[ESKALASI] Risiko {$risiko['kode_risiko']} belum dimitigasi > " . ESKALASI_DAYS . " hari";
            $pesan = "Risiko \"{$risiko['judul']}\" (skor: {$risiko['skor_terakhir']}) telah disetujui lebih dari " . ESKALASI_DAYS . " hari namun belum memiliki rencana mitigasi aktif.";
            Notif::sendToRole('pimpinan', $judul, $pesan, 'eskalasi', $url, $risiko['id']);
        }
    }

    // Reminder deadline mitigasi - dipanggil via cron
    public static function checkReminderMitigasi(): void {
        $db   = self::db();
        $days = [7, 1];
        foreach ($days as $day) {
            $stmt = $db->prepare("SELECT m.*, r.kode_risiko, r.judul as judul_risiko
                FROM mitigasi m JOIN risiko r ON m.risiko_id = r.id
                WHERE m.status IN ('belum_mulai','sedang_berjalan')
                AND m.target_selesai = DATE_ADD(CURDATE(), INTERVAL ? DAY)");
            $stmt->execute([$day]);
            foreach ($stmt->fetchAll() as $mit) {
                $url   = BASE_URL . '/risiko/detail/' . $mit['risiko_id'];
                $judul = "[H-$day] Deadline mitigasi risiko {$mit['kode_risiko']}";
                $pesan = "Rencana mitigasi \"{$mit['rencana_aksi']}\" untuk risiko \"{$mit['judul_risiko']}\" akan jatuh tempo dalam $day hari.";
                Notif::send($mit['penanggung_jawab_id'], $judul, $pesan, 'mitigasi_jatuh_tempo', $url, $mit['risiko_id']);
                Notif::sendToRole('pengelola', $judul, $pesan, 'mitigasi_jatuh_tempo', $url, $mit['risiko_id']);
            }
        }
    }
}
```

---

## 5. MODELS

### `app/models/Risiko.php`
```php
<?php
class Risiko extends Model {
    protected $table = 'risiko';

    public function getAllWithRelations(array $filter = [], int $page = 1): array {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filter['unit_kerja_id'])) {
            $where[] = 'r.unit_kerja_id = ?'; $params[] = $filter['unit_kerja_id'];
        }
        if (!empty($filter['status'])) {
            $where[] = 'r.status = ?'; $params[] = $filter['status'];
        }
        if (!empty($filter['kategori_id'])) {
            $where[] = 'r.kategori_id = ?'; $params[] = $filter['kategori_id'];
        }
        if (!empty($filter['tahun'])) {
            $where[] = 'r.tahun = ?'; $params[] = $filter['tahun'];
        }
        if (!empty($filter['level'])) {
            $where[] = 'pr.level_risiko = ?'; $params[] = $filter['level'];
        }

        $whereStr = implode(' AND ', $where);
        $offset   = ($page - 1) * PER_PAGE;

        $sql = "SELECT r.*,
                    u.nama_unit, u.kode_unit,
                    k.nama as nama_kategori, k.warna_hex,
                    usr.nama as nama_pemilik,
                    pr.skor_risiko, pr.level_risiko, pr.kemungkinan, pr.dampak
                FROM risiko r
                JOIN unit_kerja u      ON r.unit_kerja_id = u.id
                JOIN kategori_risiko k ON r.kategori_id = k.id
                JOIN users usr         ON r.pemilik_risiko_id = usr.id
                LEFT JOIN penilaian_risiko pr ON pr.id = (
                    SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1
                )
                WHERE $whereStr
                ORDER BY r.updated_at DESC
                LIMIT ? OFFSET ?";

        $params[] = PER_PAGE;
        $params[] = $offset;

        $data  = $this->query($sql, $params);
        $total = $this->countFilter($filter);
        return Helper::paginate($data, $total, $page, PER_PAGE);
    }

    public function getDetail(int $id): ?array {
        $sql = "SELECT r.*,
                    u.nama_unit, u.kode_unit,
                    k.nama as nama_kategori, k.warna_hex, k.kode as kode_kategori,
                    usr.nama as nama_pemilik,
                    rv.nama as nama_reviewer,
                    apv.nama as nama_approver
                FROM risiko r
                JOIN unit_kerja u      ON r.unit_kerja_id = u.id
                JOIN kategori_risiko k ON r.kategori_id = k.id
                JOIN users usr         ON r.pemilik_risiko_id = usr.id
                LEFT JOIN users rv     ON r.reviewed_by = rv.id
                LEFT JOIN users apv    ON r.approved_by = apv.id
                WHERE r.id = ?";
        $result = $this->query($sql, [$id]);
        return $result[0] ?? null;
    }

    public function generateKode(int $unitId, int $kategoriId, int $tahun): string {
        $unit = $this->query("SELECT kode_unit FROM unit_kerja WHERE id = ?", [$unitId]);
        $kat  = $this->query("SELECT kode FROM kategori_risiko WHERE id = ?", [$kategoriId]);
        $kodeUnit = $unit[0]['kode_unit'] ?? 'XX';
        $kodeKat  = $kat[0]['kode'] ?? 'XX';
        $count    = $this->count(['unit_kerja_id' => $unitId, 'kategori_id' => $kategoriId, 'tahun' => $tahun]);
        $urutan   = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        return "$kodeUnit/$kodeKat/$tahun/$urutan";
    }

    public function updateStatus(int $id, string $status, array $extra = []): bool {
        $data = array_merge(['status' => $status, 'updated_at' => date('Y-m-d H:i:s')], $extra);
        return $this->update($id, $data);
    }

    public function countFilter(array $filter): int {
        $where  = ['1=1'];
        $params = [];
        if (!empty($filter['unit_kerja_id'])) { $where[] = 'r.unit_kerja_id = ?'; $params[] = $filter['unit_kerja_id']; }
        if (!empty($filter['status']))         { $where[] = 'r.status = ?';        $params[] = $filter['status']; }
        if (!empty($filter['kategori_id']))    { $where[] = 'r.kategori_id = ?';   $params[] = $filter['kategori_id']; }
        if (!empty($filter['tahun']))          { $where[] = 'r.tahun = ?';         $params[] = $filter['tahun']; }
        $sql  = "SELECT COUNT(*) FROM risiko r WHERE " . implode(' AND ', $where);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
}
```

### `app/models/PenilaianRisiko.php`
```php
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
```

### `app/models/Mitigasi.php`
```php
<?php
class Mitigasi extends Model {
    protected $table = 'mitigasi';

    public function getByRisiko(int $risikoId): array {
        return $this->query(
            "SELECT m.*, u.nama as nama_pj FROM mitigasi m
             JOIN users u ON m.penanggung_jawab_id = u.id
             WHERE m.risiko_id = ? ORDER BY m.created_at ASC",
            [$risikoId]
        );
    }

    public function updateProgres(int $id, int $progres, string $hasil = ''): bool {
        $status = $progres >= 100 ? 'selesai' : 'sedang_berjalan';
        $data   = [
            'progres_persen' => $progres,
            'status'         => $status,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];
        if ($hasil) $data['hasil_aktual'] = $hasil;
        if ($status === 'selesai') $data['tanggal_selesai_aktual'] = date('Y-m-d');
        return $this->update($id, $data);
    }
}
```

### `app/models/Notifikasi.php`
```php
<?php
class Notifikasi extends Model {
    protected $table = 'notifikasi';

    public function getAll(int $userId, int $page = 1): array {
        $offset = ($page - 1) * PER_PAGE;
        $data = $this->query(
            "SELECT * FROM notifikasi WHERE penerima_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$userId, PER_PAGE, $offset]
        );
        $total = $this->count(['penerima_id' => $userId]);
        return Helper::paginate($data, $total, $page, PER_PAGE);
    }

    public function markRead(int $id, int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifikasi SET is_read=1, read_at=NOW() WHERE id=? AND penerima_id=?");
        return $stmt->execute([$id, $userId]);
    }

    public function markAllRead(int $userId): bool {
        $stmt = $this->db->prepare("UPDATE notifikasi SET is_read=1, read_at=NOW() WHERE penerima_id=? AND is_read=0");
        return $stmt->execute([$userId]);
    }
}
```

---

## 6. CONTROLLERS

### `app/controllers/AuthController.php`
```php
<?php
class AuthController extends Controller {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login(): void {
        if (Auth::check()) { $this->redirect('dashboard'); }

        if ($this->isPost()) {
            Helper::verifyCsrf();
            $email    = $this->post('email');
            $password = $this->post('password');
            $user     = $this->userModel->findOne(['email' => $email, 'is_active' => 1]);

            if ($user && password_verify($password, $user['password'])) {
                Auth::login($user);
                $this->userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
                Helper::logActivity('login');
                $this->redirect('dashboard');
            }
            Session::setFlash('error', 'Email atau password salah.');
        }
        $this->view('auth.login', ['title' => 'Login - ' . APP_NAME]);
    }

    public function logout(): void {
        Helper::logActivity('logout');
        Auth::logout();
        $this->redirect('auth/login');
    }
}
```

### `app/controllers/DashboardController.php`
```php
<?php
class DashboardController extends Controller {
    public function index(): void {
        Auth::requireLogin();
        $role = Auth::role();
        $user = Auth::user();
        $db   = Database::getInstance()->getConnection();

        $data = ['title' => 'Dashboard', 'user' => $user];
        $data['unread_notif'] = Notif::countUnread(Auth::id());
        $data['latest_notif'] = Notif::getLatest(Auth::id());

        switch ($role) {
            case 'admin':
                $data['total_users']  = (new User())->count();
                $data['total_risiko'] = (new Risiko())->count();
                $data['total_unit']   = (new UnitKerja())->count();
                $this->view('dashboard.admin', $data);
                break;

            case 'unit_kerja':
                $unitId = $user['unit_kerja_id'];
                $data['total_risiko']   = (new Risiko())->count(['unit_kerja_id' => $unitId]);
                $data['risiko_aktif']   = (new Risiko())->count(['unit_kerja_id' => $unitId, 'status' => 'disetujui']);
                $data['risiko_selesai'] = (new Risiko())->count(['unit_kerja_id' => $unitId, 'status' => 'selesai']);
                $data['risiko_list']    = (new Risiko())->getAllWithRelations(['unit_kerja_id' => $unitId]);
                $this->view('dashboard.unit_kerja', $data);
                break;

            case 'pengelola':
                $risiko = new Risiko();
                $data['total_risiko']   = $risiko->count();
                $data['menunggu_review']= $risiko->count(['status' => 'diajukan']);
                $data['risiko_tinggi']  = $this->countRisikoTinggi($db);
                $data['mitigasi_berjalan'] = (new Mitigasi())->count(['status' => 'sedang_berjalan']);
                $data['per_level']      = $this->getDistribusiLevel($db);
                $data['per_unit']       = $this->getRisikoPerUnit($db);
                $data['tren']           = $this->getTren($db);
                $this->view('dashboard.pengelola', $data);
                break;

            case 'pimpinan':
                $risiko = new Risiko();
                $data['total_risiko']   = $risiko->count();
                $data['risiko_kritis']  = $this->countRisikoTinggi($db);
                $data['pct_termitigasi']= $this->getPctTermitigasi($db);
                $data['risiko_selesai'] = $risiko->count(['status' => 'selesai']);
                $data['per_level']      = $this->getDistribusiLevel($db);
                $data['per_unit']       = $this->getRisikoPerUnit($db);
                $data['tren']           = $this->getTren($db);
                $data['top10']          = $this->getTop10($db);
                $this->view('dashboard.pimpinan', $data);
                break;
        }
    }

    private function countRisikoTinggi(PDO $db): int {
        $stmt = $db->prepare("SELECT COUNT(DISTINCT r.id) FROM risiko r
            JOIN penilaian_risiko pr ON pr.id = (SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1)
            WHERE pr.skor_risiko >= ? AND r.status != 'selesai'");
        $stmt->execute([EWS_THRESHOLD]);
        return (int)$stmt->fetchColumn();
    }

    private function getPctTermitigasi(PDO $db): float {
        $total = (new Risiko())->count(['status' => 'disetujui']);
        if ($total === 0) return 0;
        $stmt = $db->query("SELECT COUNT(DISTINCT risiko_id) FROM mitigasi");
        return round(($stmt->fetchColumn() / $total) * 100, 1);
    }

    private function getDistribusiLevel(PDO $db): array {
        $stmt = $db->query("SELECT level_risiko, COUNT(*) as total FROM penilaian_risiko pr
            WHERE pr.id IN (SELECT MAX(id) FROM penilaian_risiko GROUP BY risiko_id)
            GROUP BY level_risiko");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getRisikoPerUnit(PDO $db): array {
        $stmt = $db->query("SELECT u.nama_unit, COUNT(r.id) as total FROM risiko r
            JOIN unit_kerja u ON r.unit_kerja_id = u.id
            WHERE r.status NOT IN ('draft')
            GROUP BY r.unit_kerja_id ORDER BY total DESC LIMIT 10");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getTren(PDO $db): array {
        $stmt = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total
            FROM risiko WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY bulan ORDER BY bulan ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getTop10(PDO $db): array {
        $stmt = $db->query("SELECT r.kode_risiko, r.judul, r.status, u.nama_unit,
                pr.skor_risiko, pr.level_risiko, r.id
            FROM risiko r
            JOIN unit_kerja u ON r.unit_kerja_id = u.id
            JOIN penilaian_risiko pr ON pr.id = (SELECT id FROM penilaian_risiko WHERE risiko_id = r.id ORDER BY created_at DESC LIMIT 1)
            WHERE r.status != 'draft'
            ORDER BY pr.skor_risiko DESC LIMIT 10");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### `app/controllers/RisikoController.php`
```php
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
        // Filter dari GET
        foreach (['status','kategori_id','tahun','unit_kerja_id'] as $f) {
            if (!empty($_GET[$f])) $filter[$f] = $_GET[$f];
        }
        $page    = max(1, (int)($this->get('page') ?? 1));
        $risiko  = $this->model->getAllWithRelations($filter, $page);
        $kategori = (new KategoriRisiko())->findAll([], 'nama ASC');
        $units    = (new UnitKerja())->findAll(['is_active' => 1], 'nama_unit ASC');
        $this->view('risiko.index', compact('risiko','kategori','units') + [
            'title' => 'Daftar Risiko',
            'unread_notif' => Notif::countUnread(Auth::id()),
            'latest_notif' => Notif::getLatest(Auth::id()),
        ]);
    }

    public function create(): void {
        Auth::requireRole(['admin','unit_kerja','pengelola']);
        $kategori = (new KategoriRisiko())->findAll(['is_active' => 1]);
        $this->view('risiko.create', [
            'title'   => 'Input Risiko Baru',
            'kategori'=> $kategori,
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

        $user     = Auth::user();
        $unitId   = $user['unit_kerja_id'] ?? (int)$this->post('unit_kerja_id');
        $kode     = $this->model->generateKode($unitId, (int)$this->post('kategori_id'), (int)$this->post('tahun'));
        $lampiran = null;

        try {
            if (!empty($_FILES['file_lampiran']['name'])) {
                $lampiran = Upload::file('file_lampiran', 'lampiran');
            }
        } catch (Exception $e) {
            Session::setFlash('error', $e->getMessage());
            $this->redirect('risiko/create');
        }

        $aksi     = $this->post('aksi', 'draft'); // 'draft' atau 'ajukan'
        $status   = $aksi === 'ajukan' ? 'diajukan' : 'draft';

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
                "Risiko \"{$_POST['judul']}\" dari unit perlu direview.",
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
        $risiko     = $this->model->getDetail($id);
        if (!$risiko) { http_response_code(404); die('Risiko tidak ditemukan.'); }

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
}
```

---

## 7. ROUTING CONVENTION

URL pattern: `BASE_URL/{controller}/{method}/{param1}/{param2}`

| URL | Controller | Method | Param |
|---|---|---|---|
| `/` | DashboardController | index | — |
| `/auth/login` | AuthController | login | — |
| `/auth/logout` | AuthController | logout | — |
| `/risiko` | RisikoController | index | — |
| `/risiko/create` | RisikoController | create | — |
| `/risiko/store` | RisikoController | store | — |
| `/risiko/detail/5` | RisikoController | detail | 5 |
| `/risiko/edit/5` | RisikoController | edit | 5 |
| `/risiko/ajukan/5` | RisikoController | ajukan | 5 |
| `/risiko/setujui/5` | RisikoController | setujui | 5 |
| `/penilaian/store/5` | PenilaianController | store | 5 |
| `/mitigasi/store/5` | MitigasiController | store | 5 |
| `/mitigasi/updateProgres/3` | MitigasiController | updateProgres | 3 |
| `/pemantauan/store/5` | PemantauanController | store | 5 |
| `/early-warning` | EarlyWarningController | index | — |
| `/laporan` | LaporanController | index | — |
| `/laporan/generate` | LaporanController | generate | — |
| `/notifikasi` | NotifikasiController | index | — |
| `/notifikasi/read/3` | NotifikasiController | read | 3 |
| `/notifikasi/readAll` | NotifikasiController | readAll | — |
| `/admin/users` | admin/UserController | index | — |
| `/admin/unit-kerja` | admin/UnitKerjaController | index | — |
| `/admin/threshold` | admin/ThresholdController | index | — |
| `/admin/log` | admin/LogAktivitasController | index | — |

---

## 8. DATABASE DDL

```sql
-- ================================================
-- unit_kerja
-- ================================================
CREATE TABLE unit_kerja (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_unit  VARCHAR(20)  NOT NULL UNIQUE,
    nama_unit  VARCHAR(100) NOT NULL,
    jenis_unit ENUM('fakultas','biro','lembaga','upt','sekolah') NOT NULL,
    deskripsi  TEXT,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO unit_kerja (kode_unit, nama_unit, jenis_unit) VALUES
('FIP','Fakultas Ilmu Pendidikan','fakultas'),
('FBS','Fakultas Bahasa dan Seni','fakultas'),
('FMIPA','Fakultas Matematika dan IPA','fakultas'),
('FIS','Fakultas Ilmu Sosial','fakultas'),
('FT','Fakultas Teknik','fakultas'),
('FIK','Fakultas Ilmu Keolahragaan','fakultas'),
('FE','Fakultas Ekonomi','fakultas'),
('FPP','Fakultas Pariwisata dan Perhotelan','fakultas'),
('FPsi','Fakultas Psikologi','fakultas'),
('FH','Fakultas Hukum','fakultas'),
('SPS','Sekolah Pascasarjana','sekolah'),
('BIRO-AUK','Biro Administrasi Umum & Keuangan','biro'),
('BIRO-AKD','Biro Administrasi Akademik','biro'),
('LP2M','Lembaga Penelitian & Pengabdian Masyarakat','lembaga'),
('LP3M','Lembaga Pengembangan Pembelajaran','lembaga');

-- ================================================
-- users
-- ================================================
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('admin','unit_kerja','pengelola','pimpinan') NOT NULL,
    unit_kerja_id INT UNSIGNED NULL,
    nip           VARCHAR(30) NULL,
    jabatan       VARCHAR(100) NULL,
    no_hp         VARCHAR(20) NULL,
    foto          VARCHAR(255) NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at TIMESTAMP NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (unit_kerja_id) REFERENCES unit_kerja(id) ON DELETE SET NULL
);

-- Default admin: admin@unp.ac.id / Admin1234
INSERT INTO users (nama, email, password, role) VALUES
('Administrator', 'admin@unp.ac.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ================================================
-- kategori_risiko
-- ================================================
CREATE TABLE kategori_risiko (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode      VARCHAR(10) NOT NULL UNIQUE,
    nama      VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    warna_hex VARCHAR(7) DEFAULT '#6B7280',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO kategori_risiko (kode, nama, warna_hex) VALUES
('ADM','Administratif','#3B82F6'),
('OPS','Operasional','#10B981'),
('KEU','Keuangan','#F59E0B'),
('SDM','Sumber Daya Manusia','#8B5CF6'),
('TI','Teknologi Informasi','#EF4444'),
('HKM','Hukum & Kepatuhan','#EC4899'),
('REP','Reputasi','#F97316'),
('AKD','Akademik','#06B6D4');

-- ================================================
-- risiko
-- ================================================
CREATE TABLE risiko (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_risiko       VARCHAR(25) NOT NULL UNIQUE,
    judul             VARCHAR(200) NOT NULL,
    deskripsi         TEXT NOT NULL,
    penyebab          TEXT,
    dampak_potensial  TEXT,
    kategori_id       INT UNSIGNED NOT NULL,
    unit_kerja_id     INT UNSIGNED NOT NULL,
    pemilik_risiko_id INT UNSIGNED NOT NULL,
    status            ENUM('draft','diajukan','direview','disetujui','ditolak','selesai') NOT NULL DEFAULT 'draft',
    tahun             YEAR NOT NULL,
    semester          TINYINT(1) NOT NULL DEFAULT 1,
    file_lampiran     VARCHAR(255) NULL,
    catatan_penolakan TEXT NULL,
    reviewed_by       INT UNSIGNED NULL,
    reviewed_at       TIMESTAMP NULL,
    approved_by       INT UNSIGNED NULL,
    approved_at       TIMESTAMP NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id)       REFERENCES kategori_risiko(id),
    FOREIGN KEY (unit_kerja_id)     REFERENCES unit_kerja(id),
    FOREIGN KEY (pemilik_risiko_id) REFERENCES users(id),
    FOREIGN KEY (reviewed_by)       REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by)       REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status   (status),
    INDEX idx_unit     (unit_kerja_id),
    INDEX idx_kategori (kategori_id),
    INDEX idx_tahun    (tahun, semester)
);

-- ================================================
-- penilaian_risiko
-- ================================================
CREATE TABLE penilaian_risiko (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id         INT UNSIGNED NOT NULL,
    penilai_id        INT UNSIGNED NOT NULL,
    kemungkinan       TINYINT(1) NOT NULL,
    dampak            TINYINT(1) NOT NULL,
    skor_risiko       TINYINT(2) NOT NULL,
    level_risiko      ENUM('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
    jenis_penilaian   ENUM('inherent','residual') NOT NULL DEFAULT 'inherent',
    catatan           TEXT,
    tanggal_penilaian DATE NOT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)  REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (penilai_id) REFERENCES users(id),
    INDEX idx_pen_risiko  (risiko_id),
    INDEX idx_pen_tanggal (tanggal_penilaian)
);

-- ================================================
-- mitigasi
-- ================================================
CREATE TABLE mitigasi (
    id                     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id              INT UNSIGNED NOT NULL,
    jenis_pengendalian     ENUM('preventif','korektif','detektif','direktif') NOT NULL,
    rencana_aksi           TEXT NOT NULL,
    penanggung_jawab_id    INT UNSIGNED NOT NULL,
    sumber_daya            VARCHAR(255) NULL,
    target_selesai         DATE NOT NULL,
    status                 ENUM('belum_mulai','sedang_berjalan','selesai','ditunda','dibatalkan') NOT NULL DEFAULT 'belum_mulai',
    progres_persen         TINYINT(3) NOT NULL DEFAULT 0,
    hasil_aktual           TEXT NULL,
    tanggal_selesai_aktual DATE NULL,
    dibuat_oleh            INT UNSIGNED NOT NULL,
    created_at             TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at             TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)           REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (penanggung_jawab_id) REFERENCES users(id),
    FOREIGN KEY (dibuat_oleh)         REFERENCES users(id),
    INDEX idx_mit_risiko  (risiko_id),
    INDEX idx_mit_pj      (penanggung_jawab_id),
    INDEX idx_mit_target  (target_selesai)
);

-- ================================================
-- pemantauan
-- ================================================
CREATE TABLE pemantauan (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    risiko_id            INT UNSIGNED NOT NULL,
    mitigasi_id          INT UNSIGNED NULL,
    pemantau_id          INT UNSIGNED NOT NULL,
    hasil_pemantauan     TEXT NOT NULL,
    kondisi_terkini      ENUM('membaik','tetap','memburuk') NOT NULL,
    tindak_lanjut        TEXT,
    status_tindak_lanjut ENUM('diperlukan','sedang_proses','selesai','tidak_diperlukan') NOT NULL DEFAULT 'tidak_diperlukan',
    tanggal_pantau       DATE NOT NULL,
    jadwal_pantau_berikut DATE NULL,
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risiko_id)   REFERENCES risiko(id) ON DELETE CASCADE,
    FOREIGN KEY (mitigasi_id) REFERENCES mitigasi(id) ON DELETE SET NULL,
    FOREIGN KEY (pemantau_id) REFERENCES users(id),
    INDEX idx_pmt_risiko  (risiko_id),
    INDEX idx_pmt_jadwal  (jadwal_pantau_berikut)
);

-- ================================================
-- notifikasi
-- ================================================
CREATE TABLE notifikasi (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    penerima_id INT UNSIGNED NOT NULL,
    pengirim_id INT UNSIGNED NULL,
    risiko_id   INT UNSIGNED NULL,
    judul       VARCHAR(200) NOT NULL,
    pesan       TEXT NOT NULL,
    jenis       ENUM('early_warning','status_update','mitigasi_jatuh_tempo','review_required','approval_required','eskalasi','info') NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    read_at     TIMESTAMP NULL,
    action_url  VARCHAR(255) NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (penerima_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (pengirim_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (risiko_id)   REFERENCES risiko(id) ON DELETE SET NULL,
    INDEX idx_notif (penerima_id, is_read)
);

-- ================================================
-- laporan
-- ================================================
CREATE TABLE laporan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul         VARCHAR(200) NOT NULL,
    jenis         ENUM('ringkasan_eksekutif','per_unit','per_kategori','tren_risiko','kinerja_mitigasi','custom') NOT NULL,
    periode_awal  DATE NOT NULL,
    periode_akhir DATE NOT NULL,
    unit_kerja_id INT UNSIGNED NULL,
    parameter     TEXT NULL,
    file_pdf      VARCHAR(255) NULL,
    dibuat_oleh   INT UNSIGNED NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dibuat_oleh)   REFERENCES users(id),
    FOREIGN KEY (unit_kerja_id) REFERENCES unit_kerja(id) ON DELETE SET NULL
);

-- ================================================
-- risk_threshold
-- ================================================
CREATE TABLE risk_threshold (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_threshold VARCHAR(100) NOT NULL,
    skor_minimal   TINYINT(2) NOT NULL,
    skor_maksimal  TINYINT(2) NOT NULL,
    level          ENUM('sangat_rendah','rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
    warna_hex      VARCHAR(7) NOT NULL,
    notif_otomatis TINYINT(1) NOT NULL DEFAULT 1,
    updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO risk_threshold VALUES
(1,'Sangat Rendah', 1, 4, 'sangat_rendah','#22C55E',1),
(2,'Rendah',        5, 8, 'rendah',       '#86EFAC',1),
(3,'Sedang',        9,14, 'sedang',       '#FCD34D',1),
(4,'Tinggi',       15,19, 'tinggi',       '#F97316',1),
(5,'Sangat Tinggi',20,25, 'sangat_tinggi','#EF4444',1);

-- ================================================
-- log_aktivitas
-- ================================================
CREATE TABLE log_aktivitas (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NULL,
    nama_user    VARCHAR(100) NULL,
    role_user    VARCHAR(20) NULL,
    aksi         VARCHAR(100) NOT NULL,
    tabel_target VARCHAR(50) NULL,
    record_id    INT UNSIGNED NULL,
    detail       TEXT NULL,
    ip_address   VARCHAR(45) NULL,
    user_agent   VARCHAR(255) NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_log_user    (user_id),
    INDEX idx_log_tanggal (created_at)
);
```

---

## 9. VIEWS — LAYOUT TEMPLATE

### `app/views/layouts/header.php`
```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
    <?php require_once '../app/views/layouts/sidebar.php'; ?>
    <div class="flex-1 flex flex-col">
        <!-- Navbar -->
        <nav class="bg-white shadow-sm px-6 py-3 flex items-center justify-between">
            <h1 class="font-semibold text-gray-800"><?= $title ?? '' ?></h1>
            <div class="flex items-center gap-4">
                <!-- Notifikasi -->
                <div class="relative" id="notif-wrapper">
                    <button onclick="toggleNotif()" class="relative p-2">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <?php if (!empty($unread_notif) && $unread_notif > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?= $unread_notif > 9 ? '9+' : $unread_notif ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-lg z-50 border">
                        <div class="p-3 border-b font-semibold text-sm text-gray-700">Notifikasi</div>
                        <div class="max-h-64 overflow-y-auto">
                            <?php if (!empty($latest_notif)): foreach ($latest_notif as $n): ?>
                            <a href="<?= BASE_URL ?>/notifikasi/read/<?= $n['id'] ?>?redirect=<?= urlencode($n['action_url']) ?>"
                               class="block px-4 py-3 hover:bg-gray-50 <?= $n['is_read'] ? '' : 'bg-blue-50' ?>">
                                <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($n['judul']) ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?= Helper::formatTanggal($n['created_at']) ?></p>
                            </a>
                            <?php endforeach; else: ?>
                            <p class="p-4 text-sm text-gray-500 text-center">Tidak ada notifikasi</p>
                            <?php endif; ?>
                        </div>
                        <a href="<?= BASE_URL ?>/notifikasi" class="block p-3 text-center text-sm text-blue-600 border-t hover:bg-gray-50">Lihat semua</a>
                    </div>
                </div>
                <!-- User info -->
                <span class="text-sm text-gray-600"><?= htmlspecialchars(Auth::user()['nama'] ?? '') ?></span>
                <a href="<?= BASE_URL ?>/auth/logout" class="text-sm text-red-500 hover:underline">Logout</a>
            </div>
        </nav>

        <!-- Flash messages -->
        <?php foreach (['success','error','info','warning'] as $type):
            $msg = Session::getFlash($type); if (!$msg) continue;
            $colors = ['success'=>'green','error'=>'red','info'=>'blue','warning'=>'yellow'];
            $c = $colors[$type]; ?>
        <div class="mx-6 mt-4 p-3 rounded bg-<?=$c?>-100 text-<?=$c?>-800 border border-<?=$c?>-300 text-sm">
            <?= htmlspecialchars($msg) ?>
        </div>
        <?php endforeach; ?>

        <main class="flex-1 p-6">
```

### `app/views/layouts/sidebar.php`
```php
<?php $role = Auth::role(); $current = $_GET['url'] ?? ''; ?>
<aside class="w-64 bg-gray-900 text-white flex flex-col min-h-screen">
    <div class="p-6 border-b border-gray-700">
        <h2 class="font-bold text-lg">SIMR UNP</h2>
        <p class="text-xs text-gray-400 mt-1">Manajemen Risiko</p>
    </div>
    <nav class="flex-1 p-4 space-y-1">
        <?php
        $menus = [
            'dashboard' => ['icon'=>'🏠','label'=>'Dashboard','roles'=>['admin','unit_kerja','pengelola','pimpinan']],
            'risiko'    => ['icon'=>'🛡','label'=>'Risiko','roles'=>['admin','unit_kerja','pengelola','pimpinan']],
            'early-warning' => ['icon'=>'⚠️','label'=>'Early Warning','roles'=>['admin','pengelola','pimpinan']],
            'laporan'   => ['icon'=>'📊','label'=>'Laporan','roles'=>['admin','pengelola','pimpinan']],
            'notifikasi'=> ['icon'=>'🔔','label'=>'Notifikasi','roles'=>['admin','unit_kerja','pengelola','pimpinan']],
            'admin/users'    => ['icon'=>'👥','label'=>'Pengguna','roles'=>['admin']],
            'admin/unit-kerja'=> ['icon'=>'🏢','label'=>'Unit Kerja','roles'=>['admin']],
            'admin/kategori' => ['icon'=>'🏷','label'=>'Kategori','roles'=>['admin']],
            'admin/threshold'=> ['icon'=>'⚙️','label'=>'Threshold','roles'=>['admin']],
            'admin/log'      => ['icon'=>'📋','label'=>'Log Aktivitas','roles'=>['admin']],
        ];
        foreach ($menus as $path => $menu):
            if (!in_array($role, $menu['roles'])) continue;
            $active = str_starts_with($current, $path) ? 'bg-blue-600' : 'hover:bg-gray-800';
        ?>
        <a href="<?= BASE_URL ?>/<?= $path ?>"
           class="flex items-center gap-3 px-3 py-2 rounded text-sm <?= $active ?>">
            <span><?= $menu['icon'] ?></span>
            <span><?= $menu['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="p-4 border-t border-gray-700 text-xs text-gray-400">
        <p><?= htmlspecialchars(Auth::user()['nama'] ?? '') ?></p>
        <p class="mt-1 capitalize"><?= Auth::role() ?></p>
    </div>
</aside>
```

### `app/views/layouts/footer.php`
```php
        </main>
    </div>
</div>
<script>
function toggleNotif() {
    const d = document.getElementById('notif-dropdown');
    d.classList.toggle('hidden');
}
document.addEventListener('click', function(e) {
    const w = document.getElementById('notif-wrapper');
    if (w && !w.contains(e.target)) {
        document.getElementById('notif-dropdown').classList.add('hidden');
    }
});
</script>
<?php if (isset($extraJs)): ?>
<script><?= $extraJs ?></script>
<?php endif; ?>
</body>
</html>
```

---

## 10. BUSINESS RULES

| Rule | Detail |
|---|---|
| Kode risiko | Auto-generate `{KODE_UNIT}/{KODE_KAT}/{TAHUN}/{NO_URUT}`, tidak bisa edit manual |
| Edit risiko | Hanya jika status = `draft` atau `ditolak` |
| Penilaian residual | Hanya bisa setelah ada mitigasi `selesai` |
| Progres mitigasi | Tidak bisa dikurangi (kecuali admin) |
| PIC mitigasi | Harus user `is_active = 1` |
| Mitigasi per risiko | Maksimal 10 aktif bersamaan |
| CSRF | Semua form POST wajib ada `csrf_token` |
| File upload | Tipe: pdf/doc/docx, maks 5MB |
| Password | Bcrypt via `password_hash()` |

### Workflow Status

```
draft → diajukan        (pemilik)
diajukan → direview     (pengelola)
diajukan → ditolak      (pengelola, wajib catatan)
direview → disetujui    (pengelola / pimpinan)
direview → ditolak      (pengelola / pimpinan, wajib catatan)
ditolak → draft         (otomatis, dapat diedit)
disetujui → selesai     (pengelola, semua mitigasi = selesai)
```

---

## 11. SETUP GUIDE

```bash
# 1. Clone / ekstrak project ke folder htdocs Laragon
#    contoh: C:/laragon/www/simr_unp/

# 2. Buat database di HeidiSQL / phpMyAdmin
CREATE DATABASE simr_unp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 3. Import DDL
#    Buka database/simr_unp.sql di HeidiSQL dan jalankan

# 4. Sesuaikan Config.php
define('BASE_URL', 'http://localhost/simr_unp/public');
define('DB_NAME',  'simr_unp');

# 5. Buat folder uploads
mkdir public/uploads/lampiran
mkdir public/uploads/foto_profil

# 6. Buka browser
http://localhost/simr_unp/public

# 7. Login default
Email    : admin@unp.ac.id
Password : password
```

### Cron Job (Reminder & EWS — opsional, jalankan manual atau via Task Scheduler)

```php
// buat file: cron/run.php
<?php
require_once '../app/config/Config.php';
require_once '../app/config/Database.php';
require_once '../core/Model.php';
foreach (glob('../app/models/*.php') as $f) require_once $f;
foreach (glob('../app/helpers/*.php') as $f) require_once $f;

EarlyWarning::checkEskalasi();
EarlyWarning::checkReminderMitigasi();
echo "Cron selesai: " . date('Y-m-d H:i:s') . PHP_EOL;
```

```
# Windows Task Scheduler / Linux Cron
# Jalankan setiap hari jam 08:00:
# php C:/laragon/www/simr_unp/cron/run.php
```

---

## 12. PROMPT VIBE CODING (PHP NATIVE MVC)

### Prompt Utama

```
Bangun aplikasi PHP native MVC "Sistem Informasi Manajemen Risiko (SIMR) UNP"
tanpa framework. Gunakan PHP >= 7.4, MySQL, Tailwind CSS via CDN, Chart.js.
Jalankan di Laragon (localhost).

STRUKTUR PROJECT:
simr_unp/
├── app/config/Database.php (PDO singleton)
├── app/config/Config.php   (konstanta global)
├── app/controllers/        (AuthController, DashboardController, RisikoController, dll)
├── app/models/             (User, Risiko, PenilaianRisiko, Mitigasi, dll)
├── app/views/layouts/      (header.php, sidebar.php, footer.php)
├── app/views/              (auth/, dashboard/, risiko/, mitigasi/, dll)
├── app/helpers/            (Auth.php, Session.php, Helper.php, Notif.php, EarlyWarning.php)
├── core/App.php            (router: parse URL → controller@method)
├── core/Controller.php     (base: view(), redirect(), json())
├── core/Model.php          (base: PDO wrapper CRUD)
├── public/index.php        (entry point, require semua)
└── public/.htaccess        (RewriteRule ke index.php?url=)

ROUTING: BASE_URL/{controller}/{method}/{param}
Contoh: /risiko/detail/5 → RisikoController::detail(5)

4 ROLE: admin, unit_kerja, pengelola, pimpinan
Auth::requireRole(['pengelola']) → di awal setiap method yang butuh proteksi

DATABASE: [paste DDL dari seksi 8]

BANGUN URUTAN INI:
1. core/ (App.php router, Controller.php, Model.php)
2. Config.php + Database.php (PDO singleton)
3. Helpers (Auth, Session, Helper, Validation, Upload, Notif, EarlyWarning)
4. Model User + AuthController + views/auth/login.php
5. Layouts (header.php sidebar.php footer.php) dengan Tailwind CDN
6. DashboardController (4 view berbeda per role) + Chart.js
7. Model Risiko + RisikoController (index, create, store, detail, ajukan, review, setujui, tolak)
8. Model PenilaianRisiko + PenilaianController (index, store) + heatmap 5x5 CSS
9. Model Mitigasi + MitigasiController (index, store, updateProgres)
10. Notifikasi (badge navbar, dropdown, halaman index)
11. EarlyWarning (halaman /early-warning)
12. LaporanController (generate, preview, ekspor PDF via mpdf atau TCPDF)
13. Admin controllers (users, unit-kerja, kategori, threshold, log)

BUSINESS RULES:
- Kode risiko: {KODE_UNIT}/{KODE_KAT}/{TAHUN}/{NO_URUT} contoh: FT/OPS/2025/001
- Skor = kemungkinan × dampak; level: 1-4=sangat_rendah,5-8=rendah,9-14=sedang,15-19=tinggi,20-25=sangat_tinggi
- CSRF token di semua form POST (Helper::csrfToken() / Helper::verifyCsrf())
- password_hash() untuk simpan password, password_verify() untuk login
- Upload: pdf/doc/docx max 5MB ke public/uploads/lampiran/

UI: Tailwind CSS CDN, Bahasa Indonesia, sidebar abu gelap, responsive.
Warna level: #22C55E #86EFAC #FCD34D #F97316 #EF4444

Mulai dari: core/ + config/ + Auth + Login + Dashboard routing.
```

---

### Prompt Modul: Heatmap Penilaian

```
Tambahkan halaman penilaian risiko (tab di detail risiko).

Form POST ke /penilaian/store/{risiko_id}:
- kemungkinan: select 1-5
- dampak: select 1-5
- jenis_penilaian: radio inherent/residual
- tanggal_penilaian: date
- catatan: textarea opsional
- csrf_token: hidden

Heatmap 5×5 (CSS grid, PHP render):
<?php
$colors = ['#22C55E','#22C55E','#22C55E','#22C55E','#86EFAC',
           '#86EFAC','#86EFAC','#86EFAC','#FCD34D','#FCD34D',
           ...]; // 25 sel, baris 5 = dampak, kolom = kemungkinan
// Skor = (dampak-1)*5 + kemungkinan
?>
Tandai sel skor terkini dengan border tebal.
Semua sel punya tooltip: "Skor X | Level Y"

PenilaianController@store:
- Validasi input
- $skor = kemungkinan × dampak
- $level = Helper::getLevelFromSkor($skor)
- Simpan ke penilaian_risiko
- Panggil EarlyWarning::checkAndNotify($risiko, $skor)
- Helper::logActivity('create_penilaian', 'penilaian_risiko', $id)
- Flash success, redirect ke /risiko/detail/{risiko_id}
```

---

### Prompt Modul: Dashboard Pimpinan

```
Buat views/dashboard/pimpinan.php dengan data dari DashboardController.

4 KPI cards (Tailwind grid-cols-4):
- Total Risiko: COUNT risiko WHERE status != 'draft'
- Risiko Kritis: COUNT dengan skor terbaru >= 15 AND status != 'selesai'
- % Termitigasi: float (milik mitigasi / total disetujui × 100)
- Risiko Selesai: COUNT WHERE status = 'selesai'

Chart.js (data dikirim via PHP echo json_encode()):
- Pie chart: distribusi per level (5 warna threshold)
- Bar chart horizontal: top 10 unit kerja
- Line chart: risiko baru per bulan 12 bulan terakhir

Tabel top 10 risiko tertinggi:
kolom: kode_risiko | judul | unit | level (badge warna) | status (badge) | link detail
```

---

*BRD v2.0 — PHP Native MVC untuk SIMR UNP*
*Stack: PHP >= 7.4 + MySQL + Laragon | Tanpa Framework*
