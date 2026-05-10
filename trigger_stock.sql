DELIMITER //

CREATE TRIGGER after_book_stock_update
AFTER UPDATE ON books
FOR EACH ROW
BEGIN
  IF OLD.available_stock = 0 AND NEW.available_stock > 0 THEN
    UPDATE bookings
    SET
      status = 'active',
      activated_at = NOW(),
      expires_at = DATE_ADD(NOW(), INTERVAL 60 MINUTE),
      updated_at = NOW()
    WHERE book_id = NEW.id
      AND status = 'waiting'
      AND id = (
        SELECT id FROM (
          SELECT id FROM bookings
          WHERE book_id = NEW.id
            AND status = 'waiting'
          ORDER BY created_at ASC
          LIMIT 1
        ) AS first_in_queue
      );
  END IF;
END//

DELIMITER ;
