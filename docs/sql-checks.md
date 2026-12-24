# Проверка SQL-запросов

## Предварительная проверка. Наличие таблиц

Запрос:

```sql
SHOW TABLES;
```

Результат: в базе данных присутствуют все семь таблиц: `roles`, `users`, `rooms`, `payment_methods`, `statuses`, `bookings`, `reviews`.

## Проверка 1. Наличие записей в справочниках

Запрос:

```sql
SELECT id, name FROM statuses;
SELECT id, name FROM rooms;
SELECT id, name FROM payment_methods;
```

Результат: справочники содержат необходимые значения:
- Статусы: «Новая», «Мероприятие назначено», «Завершено».
- Помещения: «Аудитория», «Коворкинг», «Кинозал».
- Способы оплаты: «При очном посещении», «Переводом по СБП».

## Проверка 2. Наличие администратора

Запрос:

```sql
SELECT
    users.id,
    users.login,
    roles.name AS role,
    CHAR_LENGTH(users.password_hash) AS hash_length
FROM users
JOIN roles ON users.role_id = roles.id
WHERE users.login = 'Conf2027';
```

Результат: администратор `Conf2027` найден, ему назначена роль `admin`. Длина хеша пароля составляет 60 символов. Пароль `Demo77` успешно проверен с помощью `password_verify()`.

## Проверка 3. Работа внешних ключей

Запрос:

```sql
INSERT INTO bookings
(user_id, room_id, start_date, payment_method_id)
VALUES (9999, 4, '2027-03-01', 1);
```

Ожидаемый результат: ошибка MySQL `1452` — нарушение внешнего ключа, поскольку пользователь с указанным идентификатором отсутствует.

Фактический результат: получена ошибка `1452`. Проверка пройдена.

## Проверка 4. Автоматическое назначение статуса

Запрос:

```sql
INSERT INTO bookings
(user_id, room_id, start_date, payment_method_id)
VALUES (1, 4, '2027-03-01', 1);

SELECT
    bookings.id,
    bookings.status_id,
    statuses.name AS status
FROM bookings
JOIN statuses ON bookings.status_id = statuses.id
ORDER BY bookings.id DESC
LIMIT 1;
```

Результат: новая заявка автоматически получает `status_id = 1`, соответствующий статусу «Новая».

Фактический результат: заявка № 4 получила статус «Новая».

## Проверка 5. Вывод заявок с данными связанных таблиц

Запрос:

```sql
SELECT
    bookings.id,
    users.login,
    rooms.name AS room,
    bookings.start_date,
    payment_methods.name AS payment_method,
    statuses.name AS status,
    bookings.created_at
FROM bookings
JOIN users ON bookings.user_id = users.id
JOIN rooms ON bookings.room_id = rooms.id
JOIN payment_methods
    ON bookings.payment_method_id = payment_methods.id
JOIN statuses ON bookings.status_id = statuses.id
ORDER BY bookings.created_at DESC;
```

Результат: запрос объединяет данные из таблиц заявок, пользователей, помещений, способов оплаты и статусов.

Работа связей дополнительно проверена отдельными запросами. Для заявки № 4 подтверждены пользователь `Conf2027`, помещение «Аудитория», способ оплаты «При очном посещении», статус «Новая» и дата создания.

