<?php
class Validator
{
    public array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = array_map(fn($v) => is_string($v) ? trim($v) : $v, $data);
    }

    public function get(string $field): string
    {
        return (string)($this->data[$field] ?? '');
    }

    private function add(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function required(string $field, string $label): self
    {
        if ($this->get($field) === '') {
            $this->add($field, "$label оруулна уу.");
        }
        return $this;
    }

    public function length(string $field, string $label, int $min, int $max): self
    {
        $len = mb_strlen($this->get($field));
        if ($len < $min || $len > $max) {
            $this->add($field, "$label $min-$max тэмдэгт.");
        }
        return $this;
    }

    public function name(string $field, string $label): self
    {
        if (!preg_match('/^[\p{L}\-\. ]{2,50}$/u', $this->get($field))) {
            $this->add($field, 'Зөвхөн үсэг, 2-50 тэмдэгт.');
        }
        return $this;
    }

    public function email(string $field): self
    {
        if (!filter_var($this->get($field), FILTER_VALIDATE_EMAIL)) {
            $this->add($field, 'И-мэйл хаяг буруу байна.');
        }
        return $this;
    }

    public function phone(string $field): self
    {
        if (!preg_match('/^[6-9]\d{7}$/', $this->get($field))) {
            $this->add($field, 'Утас 8 оронтой, 6-9-өөр эхэлнэ.');
        }
        return $this;
    }

    public function registerNo(string $field): self
    {
        if (!preg_match('/^[А-ЯЁӨҮ]{2}\d{8}$/u', mb_strtoupper($this->get($field)))) {
            $this->add($field, '2 үсэг, 8 тоо (УБ99010112).');
        }
        return $this;
    }

    public function password(string $field, string $confirmField): self
    {
        $p = (string)($this->data[$field] ?? '');
        if (strlen($p) < 8 || !preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) {
            $this->add($field, '8+ тэмдэгт, үсэг ба тоо орно.');
        } elseif ($p !== ($this->data[$confirmField] ?? '')) {
            $this->add($confirmField, 'Нууц үг таарахгүй байна.');
        }
        return $this;
    }

    public function isbn(string $field): self
    {
        $isbn = str_replace('-', '', $this->get($field));
        if (!preg_match('/^(\d{9}[\dX]|\d{13})$/', $isbn)) {
            $this->add($field, 'ISBN 10 эсвэл 13 оронтой байна.');
        }
        return $this;
    }

    public function intRange(string $field, string $label, int $min, int $max): self
    {
        $v = filter_var($this->get($field), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        if ($v === false) {
            $this->add($field, "$label $min-$max хооронд.");
        }
        return $this;
    }

    public function custom(bool $ok, string $field, string $message): self
    {
        if (!$ok) {
            $this->add($field, $message);
        }
        return $this;
    }

    public function ok(): bool
    {
        return empty($this->errors);
    }
}
