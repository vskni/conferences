# Проверка SQL-запросов

## Проверка 1. Наличие таблиц

Запрос:
```sql
SHOW TABLES;

## Проверка 2. Количество записей в справочниках

Запрос:
```sql
SELECT 'rooms' AS table_name, COUNT(*) AS total FROM rooms
UNION ALL
SELECT 'payment_methods', COUNT(*) FROM payment_methods
UNION ALL
SELECT 'statuses', COUNT(*) FROM statuses;

## Проверка 3. Работа внешних ключей

Запрос:
```sql
INSERT INTO bookings
(user_id, room_id, payment_method_id, status_id, start_date)
VALUES (999999, 4, 1, 1, '2027-01-15');

## Проверка 4. Уникальность логинов

Запрос:
```sql
SELECT login, COUNT(*) AS total
FROM users
GROUP BY login
HAVING COUNT(*) > 1;

## Проверка 5. Наличие администратора и хеша пароля

Запрос:
```sql
SELECT u.login, r.name AS role, LENGTH(u.password_hash) AS hash_length
FROM users u
JOIN roles r ON u.role_id = r.id
WHERE u.login = 'Conf2027';