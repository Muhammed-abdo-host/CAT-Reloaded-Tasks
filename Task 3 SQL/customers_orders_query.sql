SELECT
    Orders_Table.order_id,
    Orders_Table.order_total,
    Customers_Table.customer_name
FROM Orders_Table
JOIN Customers_Table
    ON Orders_Table.customer_id = Customers_Table.customer_id;
