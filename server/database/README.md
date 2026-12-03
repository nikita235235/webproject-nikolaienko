# SneakerDrop — ПР15
База webproject_nikolaienko, InnoDB, utf8mb4_unicode_ci.
На порожній базі виконати schema.sql, seed.sql, queries.sql, integrity.sql,
explain_before.sql, indexes.sql саме в такому порядку.
Seed містить лише тестові акаунти з bcrypt-хешами, не реальні паролі користувачів.
Запити UPDATE/DELETE і перевірки цілісності відкочуються через ROLLBACK.
brands → sneakers: RESTRICT, users → sneakers: SET NULL,
users/sneakers → favorites: CASCADE. Автор доданий до товару для аудиту,
image — для фото профілю ПР14, created_at — для сортування.
Обліковий запис застосунку створюється локально з правами SELECT, INSERT,
UPDATE, DELETE лише на цю базу; пароль не записувати в репозиторій.
Дамп експортувати з phpMyAdmin після створення індексів.
