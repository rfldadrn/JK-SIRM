<?php
class App {
    protected $controller = 'DashboardController';
    protected $method     = 'index';
    protected $params     = [];

    public function __construct() {
        $url = $this->parseUrl();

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
        ];

        $adminMap = [
            'users'      => 'UserController',
            'unit-kerja' => 'UnitKerjaController',
            'kategori'   => 'KategoriController',
            'threshold'  => 'ThresholdController',
            'log'        => 'LogAktivitasController',
        ];

        if ($url) {
            if ($url[0] === 'admin') {
                // Admin sub-routing
                $subPath  = $url[1] ?? 'users';
                $ctrlName = $adminMap[$subPath] ?? null;
                if ($ctrlName) {
                    $this->controller = $ctrlName;
                    $this->method = isset($url[2]) ? $this->toCamelCase($url[2]) : 'index';
                    $this->params = array_values(array_slice($url, 3));
                }
            } elseif (isset($controllerMap[$url[0]])) {
                $this->controller = $controllerMap[$url[0]];
                $this->method = isset($url[1]) ? $this->toCamelCase($url[1]) : 'index';
                $this->params = array_values(array_slice($url, 2));
            }
        }

        if (!class_exists($this->controller)) {
            // Redirect to dashboard if controller not found
            if (!Auth::check()) {
                header('Location: ' . BASE_URL . '/auth/login');
                exit;
            }
            $this->controller = 'DashboardController';
            $this->method = 'index';
            $this->params = [];
        }

        $ctrl = new $this->controller();

        if (!method_exists($ctrl, $this->method)) {
            $this->method = 'index';
        }

        call_user_func_array([$ctrl, $this->method], $this->params);
    }

    protected function parseUrl(): array {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }

    protected function toCamelCase(string $str): string {
        return lcfirst(str_replace('-', '', ucwords($str, '-')));
    }
}
