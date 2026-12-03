USE webproject_nikolaienko;
-- Виконати один раз після explain_before.sql.
CREATE INDEX idx_sneakers_name ON sneakers(name);
CREATE INDEX idx_sneakers_brand_date ON sneakers(brand_id,created_at,id);
CREATE INDEX idx_sneakers_author_date ON sneakers(author_id,created_at,id);
EXPLAIN SELECT name FROM sneakers WHERE name LIKE 'Nike%' ORDER BY name;
SHOW INDEX FROM sneakers;
