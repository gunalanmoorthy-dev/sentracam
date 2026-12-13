<?php

// Reads the historical order data that the dashboard sends to Gemini.
// Revenue = quantity ordered x the product's price.
class DashboardModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Number of records in each table (for the summary cards)
    public function counts() {
        $counts = [];
        foreach (['products' => 'tbl_products_a218538', 'customers' => 'tbl_customers_a218538',
                  'staffs' => 'tbl_staffs_a218538', 'orders' => 'tbl_orders_a218538'] as $key => $table) {
            $counts[$key] = (int) $this->db->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        }
        return $counts;
    }

    // Theme a) Sales Performance - Monthly Sales Trend
    public function monthlySales() {
        $sql = "SELECT DATE_FORMAT(o.fld_order_date, '%Y-%m') AS month,
                       COUNT(DISTINCT o.fld_order_num) AS orders,
                       COALESCE(SUM(d.fld_order_detail_quantity), 0) AS units,
                       ROUND(COALESCE(SUM(d.fld_order_detail_quantity * p.fld_product_price), 0), 2) AS revenue
                FROM tbl_orders_a218538 o
                LEFT JOIN tbl_orders_details_a218538 d ON d.fld_order_num = o.fld_order_num
                LEFT JOIN tbl_products_a218538 p ON p.fld_product_num = d.fld_product_num
                WHERE o.fld_order_date IS NOT NULL
                GROUP BY month
                ORDER BY month ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Weekly totals inside each month, so a trend is visible even when there are few months
    public function weeklySales() {
        $sql = "SELECT DATE_SUB(o.fld_order_date, INTERVAL WEEKDAY(o.fld_order_date) DAY) AS week_start,
                       COUNT(DISTINCT o.fld_order_num) AS orders,
                       COALESCE(SUM(d.fld_order_detail_quantity), 0) AS units,
                       ROUND(COALESCE(SUM(d.fld_order_detail_quantity * p.fld_product_price), 0), 2) AS revenue
                FROM tbl_orders_a218538 o
                LEFT JOIN tbl_orders_details_a218538 d ON d.fld_order_num = o.fld_order_num
                LEFT JOIN tbl_products_a218538 p ON p.fld_product_num = d.fld_product_num
                WHERE o.fld_order_date IS NOT NULL
                GROUP BY week_start
                ORDER BY week_start ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Theme b) Product Performance - Best-Selling Products (every product, highest quantity first)
    public function productSales() {
        $sql = "SELECT p.fld_product_num AS product_id,
                       p.fld_product_name AS product_name,
                       p.fld_product_resolution AS resolution,
                       p.fld_product_location AS location,
                       ROUND(p.fld_product_price, 2) AS price,
                       COALESCE(SUM(d.fld_order_detail_quantity), 0) AS units_sold,
                       COUNT(DISTINCT d.fld_order_num) AS orders,
                       ROUND(COALESCE(SUM(d.fld_order_detail_quantity * p.fld_product_price), 0), 2) AS revenue
                FROM tbl_products_a218538 p
                LEFT JOIN tbl_orders_details_a218538 d ON d.fld_product_num = p.fld_product_num
                GROUP BY p.fld_product_num, p.fld_product_name, p.fld_product_resolution,
                         p.fld_product_location, p.fld_product_price
                ORDER BY units_sold DESC, revenue DESC, p.fld_product_num ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
