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
                $stmt = $db->prepare("SELECT COUNT(*) FROM `$table` WHERE `$col` = ?");
                $stmt->execute([$value]);
                if ($stmt->fetchColumn() > 0) $this->errors[$field] = "$label sudah digunakan.";
                break;
        }
    }

    public function errors(): array  { return $this->errors; }
    public function fails(): bool    { return !empty($this->errors); }
    public function passes(): bool   { return empty($this->errors); }
}
