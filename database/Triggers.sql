-- trigger to check stock before order
DELIMITER $$
CREATE TRIGGER trg_StockCheck
BEFORE INSERT ON order_details
FOR EACH ROW
BEGIN
    DECLARE available INT;
    SELECT stock INTO available FROM smartphones WHERE id = NEW.smartphone_id;
    IF available < NEW.quantity THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient stock for this product.';
    END IF;
END$$
DELIMITER ;

-- trigger to update stock when an order is completed
DELIMITER $$
CREATE TRIGGER trg_UpdateStock
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.status = 'completed' AND OLD.status = 'pending' THEN
        UPDATE smartphones s
        INNER JOIN order_details od ON s.id = od.smartphone_id
        SET s.stock = s.stock - od.quantity
        WHERE od.order_id = NEW.id;
    END IF;
END$$
DELIMITER ;

--trigger to restore stock after cancellation
DELIMITER $$
CREATE TRIGGER trg_RestoreStock
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.status = 'cancelled' AND OLD.status <> 'cancelled' THEN
        UPDATE smartphones s
        JOIN order_details od ON s.id = od.smartphone_id
        SET s.stock = s.stock + od.quantity
        WHERE od.order_id = NEW.id;
        INSERT INTO cancelled_orders (order_id, user_id, total_price, cancellation_reason)
        VALUES (NEW.id, NEW.user_id, NEW.total_price, 'Order cancelled');
    END IF;
END$$
DELIMITER ;