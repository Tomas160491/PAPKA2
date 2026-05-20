<?php
class Validator
{
    public static function registration(array $data): array
    {
        $errors = [];
        if (!preg_match('/^[A-Za-z0-9]{6,}$/', $data['login'] ?? '')) {
            $errors['login'] = 'Логин: латиница и цифры, минимум 6 символов.';
        }
        if (mb_strlen($data['password'] ?? '') < 8) {
            $errors['password'] = 'Пароль должен содержать минимум 8 символов.';
        }
        if (!preg_match('/^[А-Яа-яЁё\s]+$/u', $data['full_name'] ?? '')) {
            $errors['full_name'] = 'ФИО должно содержать только кириллицу и пробелы.';
        }
        if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $data['phone'] ?? '')) {
            $errors['phone'] = 'Телефон должен быть в формате 8(XXX)XXX-XX-XX.';
        }
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный адрес электронной почты.';
        }
        return $errors;
    }

    public static function application(array $data): array
    {
        $errors = [];
        if (trim($data['course_name'] ?? '') === '') {
            $errors['course_name'] = 'Введите наименование курса.';
        }
        if (empty($data['desired_start_date']) || !self::isDate($data['desired_start_date'])) {
            $errors['desired_start_date'] = 'Введите дату в формате ГГГГ-ММ-ДД.';
        }
        if (!in_array($data['payment_method'] ?? '', ['Наличными', 'Переводом по номеру телефона'], true)) {
            $errors['payment_method'] = 'Выберите способ оплаты.';
        }
        return $errors;
    }

    private static function isDate(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
