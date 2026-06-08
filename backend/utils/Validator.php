<?php

class Validator {
    private $errors = [];
    private $data = [];

    public function __construct($data) {
        $this->data = $data;
    }

    public function required($fields) {
        foreach ((array)$fields as $field) {
            if (!isset($this->data[$field]) || trim($this->data[$field]) === '') {
                $this->errors[$field][] = "El campo {$field} es obligatorio";
            }
        }
        return $this;
    }

    public function email($field) {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "El campo {$field} debe ser un email válido";
        }
        return $this;
    }

    public function min($field, $length) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[$field][] = "El campo {$field} debe tener al menos {$length} caracteres";
        }
        return $this;
    }

    public function max($field, $length) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[$field][] = "El campo {$field} debe tener máximo {$length} caracteres";
        }
        return $this;
    }

    public function numeric($field) {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field][] = "El campo {$field} debe ser numérico";
        }
        return $this;
    }

    public function minValue($field, $value) {
        if (isset($this->data[$field]) && $this->data[$field] < $value) {
            $this->errors[$field][] = "El campo {$field} debe ser mayor o igual a {$value}";
        }
        return $this;
    }

    public function maxValue($field, $value) {
        if (isset($this->data[$field]) && $this->data[$field] > $value) {
            $this->errors[$field][] = "El campo {$field} debe ser menor o igual a {$value}";
        }
        return $this;
    }

    public function in($field, $values) {
        if (isset($this->data[$field]) && !in_array($this->data[$field], (array)$values)) {
            $this->errors[$field][] = "El campo {$field} debe ser uno de: " . implode(', ', (array)$values);
        }
        return $this;
    }

    public function sanitize($field, $type = 'string') {
        if (isset($this->data[$field])) {
            switch ($type) {
                case 'email':
                    $this->data[$field] = filter_var($this->data[$field], FILTER_SANITIZE_EMAIL);
                    break;
                case 'url':
                    $this->data[$field] = filter_var($this->data[$field], FILTER_SANITIZE_URL);
                    break;
                case 'int':
                    $this->data[$field] = (int)filter_var($this->data[$field], FILTER_SANITIZE_NUMBER_INT);
                    break;
                case 'float':
                    $this->data[$field] = (float)filter_var($this->data[$field], FILTER_SANITIZE_NUMBER_FLOAT);
                    break;
                case 'string':
                default:
                    $this->data[$field] = htmlspecialchars(strip_tags($this->data[$field]), ENT_QUOTES, 'UTF-8');
                    break;
            }
        }
        return $this;
    }

    public function getData() {
        return $this->data;
    }

    public function fails() {
        return !empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }

    public static function validate($data, $rules) {
        $validator = new self($data);
        foreach ($rules as $field => $rule) {
            $parts = explode('|', $rule);
            foreach ($parts as $part) {
                if (strpos($part, ':') !== false) {
                    list($ruleName, $ruleValue) = explode(':', $part);
                    if (method_exists($validator, $ruleName)) {
                        $validator->$ruleName($field, $ruleValue);
                    }
                } else {
                    if (method_exists($validator, $part)) {
                        $validator->$part($field);
                    }
                }
            }
        }
        return $validator;
    }
}