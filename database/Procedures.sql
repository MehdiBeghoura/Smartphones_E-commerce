

-- procedure PlaceOrder
DELIMITER $$
CREATE PROCEDURE PlaceOrder(IN p_user_id INT)
BEGIN
    DECLARE v_total DECIMAL(10,2) DEFAULT 0;
    DECLARE v_order_id INT;
    SELECT SUM(s.price * c.quantity) INTO v_total
    FROM cart c
    INNER JOIN smartphones s ON c.smartphone_id = s.id
    WHERE c.user_id = p_user_id;
    IF v_total IS NULL THEN
        SET v_total = 0;
    END IF;
    IF v_total > 0 THEN
        INSERT INTO orders (user_id, total_price, status, created_at)
        VALUES (p_user_id, v_total, 'pending', NOW());
        SET v_order_id = LAST_INSERT_ID();
        INSERT INTO order_details (order_id, smartphone_id, quantity, price)
        SELECT v_order_id, smartphone_id, quantity, s.price
        FROM cart c
        INNER JOIN smartphones s ON c.smartphone_id = s.id
        WHERE c.user_id = p_user_id;
        DELETE FROM cart WHERE user_id = p_user_id;
    END IF;
END$$
DELIMITER ;



-- procedure OrderHistory
DELIMITER $$
CREATE PROCEDURE OrderHistory(IN p_user_id INT)
BEGIN
    SELECT 
        o.id AS order_id,
        o.created_at AS order_date,
        o.total_price,
        o.status,
        COUNT(od.id) AS total_items,
        SUM(od.quantity) AS total_quantity
    FROM orders o
    LEFT JOIN order_details od ON o.id = od.order_id
    WHERE o.user_id = p_user_id
    GROUP BY o.id
    ORDER BY o.created_at DESC;
END$$
DELIMITER ;




-- procedure OrderDetails
DELIMITER $$
CREATE PROCEDURE OrderDetails(IN p_order_id)
BEGIN
    SELECT 
        o.id AS order_id,
        o.created_at AS order_date,
        o.total_price,
        o.status,
        u.username,
        u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = p_order_id;
    SELECT 
        od.id AS order_detail_id,
        s.brand,
        s.model,
        od.quantity,
        od.price AS unit_price,
        (od.quantity * od.price) AS line_total
    FROM order_details od
    JOIN smartphones s ON od.smartphone_id = s.id
    WHERE od.order_id = p_order_id;
END$$
DELIMITER ;