<?php
class User extends Model {
    protected $table = 'users';

    public function getWithUnit(): array {
        return $this->query(
            "SELECT u.*, uk.nama_unit FROM users u LEFT JOIN unit_kerja uk ON u.unit_kerja_id = uk.id ORDER BY u.nama ASC"
        );
    }

    public function getByUnit(int $unitId): array {
        return $this->query(
            "SELECT * FROM users WHERE unit_kerja_id = ? AND is_active = 1 ORDER BY nama ASC",
            [$unitId]
        );
    }
}
