USE korochki_est;
INSERT INTO users (login, password_hash, full_name, phone, email)
VALUES ('student1', '$2y$10$BQOnXPVsiB3zyxhwrcFdNuM0U5s4Q8lV9IIZ1rKNrzt3TrfYtD4pa', 'Иванов Иван Иванович', '8(999)123-45-67', 'ivanov@example.com')
ON DUPLICATE KEY UPDATE login = login;
-- Пароль демонстрационного пользователя: password1
