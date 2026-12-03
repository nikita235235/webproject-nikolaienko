USE webproject_nikolaienko;

-- 1. Сторінка каталогу Nike (3 записи, з пропуском першого).
SELECT id, name, price, created_at
FROM sneakers WHERE brand_id = 1
ORDER BY created_at DESC, id DESC LIMIT 3 OFFSET 1;

-- 2. Пошук за частиною назви (5 записів).
SELECT id, name, price FROM sneakers
WHERE name LIKE '%Nike%' ORDER BY name;

-- 3. Товари з брендом і автором (15 записів).
SELECT s.id, s.name, b.name AS brand, u.name AS author
FROM sneakers s JOIN brands b ON b.id=s.brand_id
LEFT JOIN users u ON u.id=s.author_id ORDER BY s.id;

-- 4. Кількість товарів за брендами, включно з порожнім (5 записів).
SELECT b.name AS brand, COUNT(s.id) AS total
FROM brands b LEFT JOIN sneakers s ON s.brand_id=b.id
GROUP BY b.id,b.name ORDER BY b.id;

-- 5. Автори з не менше 3 товарами (3 записи).
SELECT u.name AS author, COUNT(s.id) AS total
FROM users u JOIN sneakers s ON s.author_id=u.id
GROUP BY u.id,u.name HAVING COUNT(s.id)>=3 ORDER BY total DESC,u.id;

-- 6. Оновлення та видалення одного запису. ROLLBACK відновлює тестові дані.
START TRANSACTION;
UPDATE sneakers SET price=4300 WHERE id=1;
SELECT ROW_COUNT() AS updated_rows;
DELETE FROM sneakers WHERE id=15;
SELECT ROW_COUNT() AS deleted_rows;
ROLLBACK;
