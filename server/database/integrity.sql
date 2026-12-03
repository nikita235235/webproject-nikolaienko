USE webproject_nikolaienko;
-- Запускати від адміністратора БД; тимчасова процедура видаляється в кінці.
DROP PROCEDURE IF EXISTS pr15_integrity;
DELIMITER $$
CREATE PROCEDURE pr15_integrity()
BEGIN
    DECLARE fk_rejected INT DEFAULT 0;
    DECLARE email_rejected INT DEFAULT 0;
    DECLARE brand_rejected INT DEFAULT 0;
    DECLARE author_null INT DEFAULT 0;
    DECLARE favorites_left INT DEFAULT 0;
    START TRANSACTION;
    BEGIN
        DECLARE CONTINUE HANDLER FOR 1452 SET fk_rejected=1;
        INSERT INTO sneakers (brand_id,name,price) VALUES (999999,'Invalid brand test',100);
    END;
    BEGIN
        DECLARE CONTINUE HANDLER FOR 1062 SET email_rejected=1;
        INSERT INTO users (name,email,password_hash,role)
        SELECT 'Duplicate',email,password_hash,'user' FROM users WHERE id=2;
    END;
    BEGIN
        DECLARE CONTINUE HANDLER FOR 1451 SET brand_rejected=1;
        DELETE FROM brands WHERE id=1;
    END;
    DELETE FROM users WHERE id=3;
    SELECT COUNT(*) INTO author_null FROM sneakers WHERE id IN (9,11,12) AND author_id IS NULL;
    SELECT COUNT(*) INTO favorites_left FROM favorites WHERE user_id=3;
    ROLLBACK;
    SELECT '1. Invalid brand FK' AS test, IF(fk_rejected=1,'PASS: rejected','FAIL') AS result
    UNION ALL SELECT '2. Duplicate email',IF(email_rejected=1,'PASS: rejected','FAIL')
    UNION ALL SELECT '3. Brand RESTRICT',IF(brand_rejected=1,'PASS: rejected','FAIL')
    UNION ALL SELECT '4. User deletion',IF(author_null=3 AND favorites_left=0,'PASS: SET NULL + CASCADE','FAIL');
END$$
DELIMITER ;
CALL pr15_integrity();
DROP PROCEDURE pr15_integrity;
