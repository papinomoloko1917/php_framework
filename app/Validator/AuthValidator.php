<?php

namespace App\Validator;

class AuthValidator
{
    public array $errors = [];

    public function name(string $name)
    {
        if (trim($name) === '') {
            $this->errors['name'] = 'Имя не может быть пустым';
        } elseif (mb_strlen($name) <= 3) {
            $this->errors['name'] = 'Поле "Имя" не должно быть короче трех символов';
        } elseif (strlen($name) > 50) {
            $this->errors['name'] = 'Поле "Имя" слишком длинное';
        }

        return $this->errors;
    }

    public function email(string $email)
    {
        if (!$email) {
            $this->errors['email'] = 'Email не может быть пустым';
        }

        if (strlen($email) <= 6) {
            $this->errors['email'] = 'Поле "Email" не должно быть короче трех символов';
        }

        return $this->errors;
    }

    public function password(string $password)
    {
        if (!$password) {
            $this->errors['password'] = 'Пароль не может быть пустым';
        }

        if (strlen($password) <= 6) {
            $this->errors['password'] = 'Поле "Пароль" не должно быть короче трех символов';
        }

        return $this->errors;
    }
}
