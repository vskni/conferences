-- Начальные значения справочников
USE conferences;
SET NAMES utf8mb4;

INSERT IGNORE INTO roles (name)
VALUES ('user'), ('admin');

INSERT IGNORE INTO rooms (name)
VALUES ('Аудитория'), ('Коворкинг'), ('Кинозал');

INSERT IGNORE INTO payment_methods (name)
VALUES ('При очном посещении'), ('Переводом по СБП');

INSERT IGNORE INTO statuses (name)
VALUES ('Новая'), ('Мероприятие назначено'), ('Завершено');