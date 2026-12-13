-- Individual Project Enhancement: extra SAMPLE orders so the dashboard's
-- Monthly Sales Trend has more than one month to compare (Aug - Dec 2023).
-- Same kind of sample data as the original 10 November orders.
-- Uses existing staff (S001-S010), customers (C001-C020) and products (P001-P020).

-- August 2023 (2 orders)
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-08-09', 'S002', 'C002');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P011', 2), (LAST_INSERT_ID(), 'P001', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-08-24', 'S004', 'C004');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P012', 1);

-- September 2023 (3 orders)
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-09-06', 'S001', 'C006');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P013', 2), (LAST_INSERT_ID(), 'P010', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-09-17', 'S003', 'C008');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P004', 1), (LAST_INSERT_ID(), 'P011', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-09-28', 'S006', 'C010');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P006', 1);

-- October 2023 (3 orders)
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-10-04', 'S005', 'C012');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P005', 1), (LAST_INSERT_ID(), 'P013', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-10-15', 'S007', 'C014');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P015', 2), (LAST_INSERT_ID(), 'P002', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-10-27', 'S002', 'C016');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P008', 1), (LAST_INSERT_ID(), 'P011', 3);

-- December 2023 (4 orders)
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-12-03', 'S008', 'C018');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P013', 3), (LAST_INSERT_ID(), 'P003', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-12-10', 'S009', 'C020');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P019', 1), (LAST_INSERT_ID(), 'P017', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-12-16', 'S010', 'C001');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P005', 2), (LAST_INSERT_ID(), 'P009', 1);
INSERT INTO tbl_orders_a218538 (fld_order_date, fld_staff_num, fld_customer_num) VALUES ('2023-12-22', 'S001', 'C005');
INSERT INTO tbl_orders_details_a218538 (fld_order_num, fld_product_num, fld_order_detail_quantity) VALUES
  (LAST_INSERT_ID(), 'P020', 2), (LAST_INSERT_ID(), 'P013', 1), (LAST_INSERT_ID(), 'P007', 1);
