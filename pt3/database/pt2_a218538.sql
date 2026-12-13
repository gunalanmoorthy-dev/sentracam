-- SentraCam PT2 tables (Matric Number: A218538 | Name: Gunalan A/L Moorthy)
-- Run in phpMyAdmin (http://lrgs.ftsm.ukm.my/phpmyadmin/) on database a218538.
-- The bicycle fields Condition and Manufacturing Year are replaced with
-- Resolution and Installation Location to suit security cameras.

CREATE TABLE `tbl_products_a218538` (
  `fld_product_num` varchar(255) NOT NULL,
  `fld_product_name` varchar(255) NOT NULL,
  `fld_product_price` float NOT NULL,
  `fld_product_brand` varchar(255) NOT NULL,
  `fld_product_resolution` varchar(255) NOT NULL,
  `fld_product_location` varchar(255) NOT NULL,
  `fld_product_quantity` int NOT NULL,
  `fld_product_image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_product_num`)
);

INSERT INTO `tbl_products_a218538` (`fld_product_num`,`fld_product_name`,`fld_product_price`,`fld_product_brand`,`fld_product_resolution`,`fld_product_location`,`fld_product_quantity`,`fld_product_image`) VALUES
('P001','Tapo C103',129.00,'Tapo','1080p','Indoor/Outdoor',20,'tapo-c103.png'),
('P002','Tapo C104',139.00,'Tapo','1080p','Indoor/Outdoor',18,'tapo-c104.png'),
('P003','Tapo C236',219.00,'Tapo','3K','Indoor/Outdoor',12,'tapo-c236.png'),
('P004','Tapo C113',169.00,'Tapo','2K','Indoor/Outdoor',16,'tapo-c113.png'),
('P005','Tapo C246D',299.00,'Tapo','2K dual lens','Indoor/Outdoor',8,'tapo-c246d.png'),
('P006','Tapo C207',159.00,'Tapo','1080p','Indoor/Outdoor',15,'tapo-c207.png'),
('P007','Tapo C217',199.00,'Tapo','2K','Indoor/Outdoor',14,'tapo-c217.png'),
('P008','Tapo C460',499.00,'Tapo','4K','Indoor/Outdoor',6,'tapo-c460.png'),
('P009','Tapo C216',189.00,'Tapo','2K','Indoor/Outdoor',10,'tapo-c216.png'),
('P010','Tapo C206',149.00,'Tapo','1080p','Indoor/Outdoor',18,'tapo-c206.png'),
('P011','Tapo C100',89.00,'Tapo','1080p','Indoor',25,'tapo-c100.png'),
('P012','Tapo C210',119.00,'Tapo','2K','Indoor',20,'tapo-c210.jpg'),
('P013','Tapo C220',149.00,'Tapo','2K','Indoor',15,'tapo-c220.jpg'),
('P014','Tapo C120',139.00,'Tapo','2K','Indoor/Outdoor',14,'tapo-c120.jpg'),
('P015','Tapo C320WS',229.00,'Tapo','2K','Outdoor',10,'tapo-c320ws.png'),
('P016','Tapo C500',179.00,'Tapo','1080p','Outdoor',12,'tapo-c500.png'),
('P017','Tapo C520WS',279.00,'Tapo','2K','Outdoor',9,'tapo-c520ws.jpg'),
('P018','Tapo C400',249.00,'Tapo','1080p','Outdoor',8,'tapo-c400.png'),
('P019','Tapo C425',349.00,'Tapo','2K','Indoor/Outdoor',7,'tapo-c425.png'),
('P020','Tapo C510W',229.00,'Tapo','2K','Outdoor',10,'tapo-c510w.png');

CREATE TABLE `tbl_customers_a218538` (
  `fld_customer_num` varchar(255) NOT NULL,
  `fld_customer_name` varchar(255) DEFAULT NULL,
  `fld_customer_gender` varchar(255) DEFAULT NULL,
  `fld_customer_phone` varchar(255) DEFAULT NULL,
  `fld_customer_register_date` date DEFAULT NULL,
  PRIMARY KEY (`fld_customer_num`)
);

INSERT INTO `tbl_customers_a218538` (`fld_customer_num`,`fld_customer_name`,`fld_customer_gender`,`fld_customer_phone`,`fld_customer_register_date`) VALUES
('C001','Ahmad Faizal','Male','+60123456701','2023-01-15'),
('C002','Siti Nurhaliza','Female','+60123456702','2023-01-22'),
('C003','Lim Wei Jie','Male','+60123456703','2023-02-03'),
('C004','Nur Aisyah','Female','+60123456704','2023-02-18'),
('C005','Rajesh Kumar','Male','+60123456705','2023-03-05'),
('C006','Tan Mei Ling','Female','+60123456706','2023-03-19'),
('C007','Muhammad Hafiz','Male','+60123456707','2023-04-02'),
('C008','Priya Devi','Female','+60123456708','2023-04-21'),
('C009','Wong Chee Keong','Male','+60123456709','2023-05-10'),
('C010','Farah Hanim','Female','+60123456710','2023-05-27'),
('C011','Arun Pillai','Male','+60123456711','2023-06-08'),
('C012','Chong Li Wen','Female','+60123456712','2023-06-23'),
('C013','Ibrahim Hassan','Male','+60123456713','2023-07-11'),
('C014','Kavitha Rani','Female','+60123456714','2023-07-29'),
('C015','Lee Jun Hao','Male','+60123456715','2023-08-14'),
('C016','Nadia Zulkifli','Female','+60123456716','2023-08-30'),
('C017','Suresh Menon','Male','+60123456717','2023-09-12'),
('C018','Ong Su Yin','Female','+60123456718','2023-09-25'),
('C019','Azlan Shah','Male','+60123456719','2023-10-09'),
('C020','Melissa Tan','Female','+60123456720','2023-10-24');

CREATE TABLE `tbl_staffs_a218538` (
  `fld_staff_num` varchar(255) NOT NULL,
  `fld_staff_name` varchar(255) DEFAULT NULL,
  `fld_staff_phone` varchar(255) DEFAULT NULL,
  `fld_staff_email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_staff_num`)
);

INSERT INTO `tbl_staffs_a218538` (`fld_staff_num`,`fld_staff_name`,`fld_staff_phone`,`fld_staff_email`) VALUES
('S001','Daniel Wong','+60123456801','daniel.wong@example.com'),
('S002','Aminah Yusof','+60123456802','aminah.yusof@example.com'),
('S003','Kumar Selvam','+60123456803','kumar.selvam@example.com'),
('S004','Michelle Chia','+60123456804','michelle.chia@example.com'),
('S005','Hafiz Rahman','+60123456805','hafiz.rahman@example.com'),
('S006','Grace Tan','+60123456806','grace.tan@example.com'),
('S007','Vijay Anand','+60123456807','vijay.anand@example.com'),
('S008','Nurul Izzah','+60123456808','nurul.izzah@example.com'),
('S009','Kevin Ooi','+60123456809','kevin.ooi@example.com'),
('S010','Shalini Nair','+60123456810','shalini.nair@example.com');

CREATE TABLE `tbl_orders_a218538` (
  `fld_order_num` int NOT NULL AUTO_INCREMENT,
  `fld_order_date` date DEFAULT NULL,
  `fld_staff_num` varchar(255) DEFAULT NULL,
  `fld_customer_num` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_order_num`)
);

INSERT INTO `tbl_orders_a218538` (`fld_order_date`,`fld_staff_num`,`fld_customer_num`) VALUES
('2023-11-01','S001','C001'),
('2023-11-03','S002','C003'),
('2023-11-05','S003','C005'),
('2023-11-08','S004','C007'),
('2023-11-12','S005','C009'),
('2023-11-15','S006','C011'),
('2023-11-19','S007','C013'),
('2023-11-22','S008','C015'),
('2023-11-26','S009','C017'),
('2023-11-30','S010','C019');

CREATE TABLE `tbl_orders_details_a218538` (
  `fld_order_detail_num` int NOT NULL AUTO_INCREMENT,
  `fld_order_num` varchar(255) NOT NULL,
  `fld_product_num` varchar(255) NOT NULL,
  `fld_order_detail_quantity` int DEFAULT NULL,
  PRIMARY KEY (`fld_order_detail_num`)
);

INSERT INTO `tbl_orders_details_a218538` (`fld_order_num`,`fld_product_num`,`fld_order_detail_quantity`) VALUES
('1','P001',2),
('1','P007',1),
('2','P004',3),
('3','P011',2),
('4','P002',1),
('4','P015',1),
('5','P008',2),
('6','P013',5),
('6','P014',2),
('7','P016',1),
('8','P010',2),
('8','P018',1),
('9','P019',1),
('9','P003',1),
('10','P005',3),
('10','P006',2),
('10','P009',1),
('2','P012',2),
('5','P017',1),
('7','P020',2);
