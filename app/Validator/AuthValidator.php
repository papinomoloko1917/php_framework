<?php

namespace App\Validator;

class AuthValidator
{
    private array $errors = [];

    public function validate(string $name, string $email, string $password)
    {
        $this->errors = [];

        $this->name($name);
        $this->email($email);
        $this->password($password);

        return $this->errors;
    }

    private function name(string $name)
    {
        if (trim($name) === '') {
            $this->errors['name'] = 'Имя не может быть пустым';
        } elseif (mb_strlen($name) <= 3) {
            $this->errors['name'] = 'Поле "Имя" не должно быть короче трех символов';
        } elseif (strlen($name) > 50) {
            $this->errors['name'] = 'Поле "Имя" слишком длинное';
        }
    }

    private function email(string $email)
    {
        if (!$email) {
            $this->errors['email'] = 'Email не может быть пустым';
        } elseif (strlen($email) <= 6) {
            $this->errors['email'] = 'Поле "Email" не должно быть короче трех символов';
        }
    }

    private function password(string $password)
    {
        if (!$password) {
            $this->errors['password'] = 'Пароль не может быть пустым';
        } elseif (strlen($password) <= 6) {
            $this->errors['password'] = 'Поле "Пароль" не должно быть короче трех символов';
        }
    }
}
