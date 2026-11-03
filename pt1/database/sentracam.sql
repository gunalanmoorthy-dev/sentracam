-- SentraCam database (Matric Number: A218538 | Name: Gunalan A/L Moorthy)
-- Column names match the HTML form "name" attributes in the PT1 pages.

DROP DATABASE IF EXISTS sentracam;
CREATE DATABASE sentracam CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sentracam;

CREATE TABLE products (
    product_num        VARCHAR(10)   NOT NULL,
    product_name       VARCHAR(100)  NOT NULL,
    product_price      DECIMAL(10,2) NOT NULL,
    product_brand      VARCHAR(50)   NOT NULL,
    product_resolution VARCHAR(20)   NOT NULL,
    product_location   VARCHAR(20)   NOT NULL,
    product_quantity   INT           NOT NULL DEFAULT 0,
    product_image      VARCHAR(255)  DEFAULT NULL,
    PRIMARY KEY (product_num)
);

CREATE TABLE customers (
    customer_num    VARCHAR(10)  NOT NULL,
    customer_name   VARCHAR(100) NOT NULL,
    customer_gender VARCHAR(10)  NOT NULL,
    customer_phone  VARCHAR(20)  NOT NULL,
    register_date   DATE         NOT NULL,
    PRIMARY KEY (customer_num)
);

CREATE TABLE staffs (
    staff_num   VARCHAR(10)  NOT NULL,
    staff_name  VARCHAR(100) NOT NULL,
    staff_phone VARCHAR(20)  NOT NULL,
    staff_email VARCHAR(100) NOT NULL,
    PRIMARY KEY (staff_num)
);

CREATE TABLE orders (
    order_num    VARCHAR(10) NOT NULL,
    order_date   DATE        NOT NULL,
    staff_num    VARCHAR(10) NOT NULL,
    customer_num VARCHAR(10) NOT NULL,
    PRIMARY KEY (order_num),
    FOREIGN KEY (staff_num) REFERENCES staffs (staff_num),
    FOREIGN KEY (customer_num) REFERENCES customers (customer_num)
);

CREATE TABLE order_details (
    orderdetail_num INT         NOT NULL AUTO_INCREMENT,
    order_num       VARCHAR(10) NOT NULL,
    product_num     VARCHAR(10) NOT NULL,
    quantity        INT         NOT NULL,
    PRIMARY KEY (orderdetail_num),
    FOREIGN KEY (order_num) REFERENCES orders (order_num) ON DELETE CASCADE,
    FOREIGN KEY (product_num) REFERENCES products (product_num)
);

INSERT INTO products VALUES
('P001', 'Tapo C103',  129.00, 'Tapo', '1080p',        'Indoor/Outdoor', 20, 'tapo-c103.png'),
('P002', 'Tapo C104',  139.00, 'Tapo', '1080p',        'Indoor/Outdoor', 18, 'tapo-c104.png'),
('P003', 'Tapo C236',  219.00, 'Tapo', '3K',           'Indoor/Outdoor', 12, 'tapo-c236.png'),
('P004', 'Tapo C113',  169.00, 'Tapo', '2K',           'Indoor/Outdoor', 16, 'tapo-c113.png'),
('P005', 'Tapo C246D', 299.00, 'Tapo', '2K dual lens', 'Indoor/Outdoor',  8, 'tapo-c246d.png'),
('P006', 'Tapo C207',  159.00, 'Tapo', '1080p',        'Indoor/Outdoor', 15, 'tapo-c207.png'),
('P007', 'Tapo C217',  199.00, 'Tapo', '2K',           'Indoor/Outdoor', 14, 'tapo-c217.png'),
('P008', 'Tapo C460',  499.00, 'Tapo', '4K',           'Indoor/Outdoor',  6, 'tapo-c460.png'),
('P009', 'Tapo C216',  189.00, 'Tapo', '2K',           'Indoor/Outdoor', 10, 'tapo-c216.png'),
('P010', 'Tapo C206',  149.00, 'Tapo', '1080p',        'Indoor/Outdoor', 18, 'tapo-c206.png');

INSERT INTO customers VALUES
('C001', 'Alice Johnson', 'Female', '012-3456789', '2026-10-03'),
('C002', 'Daniel Lee',    'Male',   '013-4567890', '2026-10-05'),
('C003', 'Priya Kumar',   'Female', '014-5678901', '2026-10-07');

INSERT INTO staffs VALUES
('S001', 'Jane Smith',  '011-23456789', 'jane@example.com'),
('S002', 'Amir Rahman', '012-6789012',  'amir@example.com'),
('S003', 'Mei Tan',     '016-7890123',  'mei@example.com');

INSERT INTO orders VALUES
('O001', '2026-10-03', 'S001', 'C001'),
('O002', '2026-10-05', 'S002', 'C002'),
('O003', '2026-10-07', 'S003', 'C003');

INSERT INTO order_details (order_num, product_num, quantity) VALUES
('O001', 'P001', 2),
('O001', 'P008', 1);
