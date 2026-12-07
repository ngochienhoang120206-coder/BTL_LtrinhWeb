<?php
declare(strict_types=1);

class Validator
{
    private array $data;
    /** @var array<string, string> */
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    private function value(string $field): string
    {
        return trim((string) ($this->data[$field] ?? ''));
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function required(string $field, string $message = 'Trường này không được để trống.'): self
    {
        if ($this->value($field) === '') {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function email(string $field, string $message = 'Định dạng email không hợp lệ.'): self
    {
        $val = $this->value($field);
        if ($val !== '' && filter_var($val, FILTER_VALIDATE_EMAIL) === false) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function phone(string $field, string $message = 'Số điện thoại Việt Nam phải gồm 10 chữ số (bắt đầu bằng 0 hoặc +84).'): self
    {
        $val = preg_replace('/\s+/', '', $this->value($field)) ?? '';
        if ($val !== '' && !preg_match('/^(0|\+84)[0-9]{9}$/', $val)) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function minLength(string $field, int $min, ?string $message = null): self
    {
        $val = $this->value($field);
        if ($val !== '' && mb_strlen($val, 'UTF-8') < $min) {
            $this->addError($field, $message ?? "Vui lòng nhập tối thiểu {$min} ký tự.");
        }
        return $this;
    }

    public function maxLength(string $field, int $max, ?string $message = null): self
    {
        $val = $this->value($field);
        if ($val !== '' && mb_strlen($val, 'UTF-8') > $max) {
            $this->addError($field, $message ?? "Vui lòng nhập không quá {$max} ký tự.");
        }
        return $this;
    }

    public function numeric(string $field, ?float $min = null, ?float $max = null, string $message = 'Giá trị phải là số hợp lệ.'): self
    {
        $val = $this->value($field);
        if ($val === '') {
            return $this;
        }
        if (!is_numeric($val)) {
            $this->addError($field, $message);
            return $this;
        }
        $num = (float) $val;
        if ($min !== null && $num < $min) {
            $this->addError($field, "Giá trị không được nhỏ hơn {$min}.");
        }
        if ($max !== null && $num > $max) {
            $this->addError($field, "Giá trị không được lớn hơn {$max}.");
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $message = 'Giá trị lựa chọn không hợp lệ.'): self
    {
        $val = $this->value($field);
        if ($val !== '' && !in_array($val, $allowed, true)) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function match(string $field, string $targetField, string $message = 'Giá trị xác nhận không khớp.'): self
    {
        $val = (string) ($this->data[$field] ?? '');
        $target = (string) ($this->data[$targetField] ?? '');
        if ($val !== $target) {
            $this->addError($field, $message);
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        return $this->errors !== [] ? reset($this->errors) : null;
    }

    /** Làm sạch HTML từ trình soạn thảo WYSIWYG chống Stored XSS */
    public static function sanitizeHtml(string $html): string
    {
        $allowedTags = '<p><br><h2><h3><h4><strong><b><em><i><u><ul><ol><li><blockquote><a>';
        $clean = strip_tags($html, $allowedTags);
        // Loại bỏ toàn bộ thuộc tính sự kiện on* (onclick, onerror, onload...)
        $clean = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $clean) ?? '';
        // Chặn giao thức nguy hiểm javascript: / data: trong href
        $clean = preg_replace('/href\s*=\s*(["\'])\s*(?:javascript|vbscript|data):[^"\']*\1/iu', 'href="#"', $clean) ?? '';
        return trim($clean);
    }
}