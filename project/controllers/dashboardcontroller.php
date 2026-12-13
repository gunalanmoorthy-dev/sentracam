<?php

require_once 'core/gemini.php';

class DashboardController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("dashboardmodel");

        // RBAC: only Admin can open the Dashboard
        $this->requireAdmin('access the Dashboard page');
    }

    // Dashboard with two Gemini analyses of the real order data.
    // dashboardcontroller/index/refresh asks Gemini again even if the data has not changed.
    public function index($refresh = '') {
        $monthly  = $this->model->monthlySales();
        $weekly   = $this->model->weeklySales();
        $products = $this->model->productSales();

        $salesData = [
            'currency' => 'RM',
            'monthly_sales' => $monthly,
            'weekly_sales_week_starting_monday' => $weekly
        ];
        $productData = [
            'currency' => 'RM',
            'products' => $products
        ];

        $force = ($refresh === 'refresh');

        $this->view("dashboard", [
            "counts"        => $this->model->counts(),
            "monthly"       => $monthly,
            "weekly"        => $weekly,
            "products"      => $products,
            "salesAnalysis" => $this->analyse('sales', $salesData, $this->salesPrompt($salesData), $force),
            "productAnalysis" => $this->analyse('products', $productData, $this->productPrompt($productData), $force)
        ]);
    }

    // Ask Gemini once per version of the data. The answer is kept in the session and reused
    // until the data changes (e.g. an order is added, edited or deleted), then Gemini is asked again.
    private function analyse($name, $data, $prompt, $force) {
        $hash = md5(json_encode($data));
        $cached = $_SESSION['gemini'][$name] ?? null;

        if (!$force && $cached && $cached['hash'] === $hash) {
            return $cached['result'];
        }

        try {
            $answer = gemini_json($prompt);
            $result = [
                'ok'              => true,
                'headline'        => (string) ($answer['headline'] ?? ''),
                'insights'        => array_values(array_filter((array) ($answer['insights'] ?? []), 'is_string')),
                'recommendations' => array_values(array_filter((array) ($answer['recommendations'] ?? []), 'is_string')),
                'generated'       => date('d M Y, h:i A')
            ];
            $_SESSION['gemini'][$name] = ['hash' => $hash, 'result' => $result];
            return $result;
        } catch (RuntimeException $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    private function salesPrompt($data) {
        return "You are a sales analyst for SentraCam, a shop that sells smart home security cameras in Malaysia.\n"
            . "Analysis theme: Sales Performance Analysis - Monthly Sales Trend.\n"
            . "Task: analyse how sales change from month to month (and week to week inside each month), "
            . "and give possible reasons for any increase or decrease.\n\n"
            . "Rules:\n"
            . "- Use ONLY the numbers in the JSON data below. Do not invent, estimate or round to different figures.\n"
            . "- Quote exact figures from the data (revenue in RM with 2 decimals, order and unit counts).\n"
            . "- If there is only one month, say clearly that a month-to-month trend cannot be measured yet and use the weekly figures instead.\n"
            . "- Reasons must be phrased as possibilities (e.g. 'possibly because'), not as facts.\n"
            . "- Write in simple English for a business owner.\n\n"
            . "Return JSON with exactly these keys:\n"
            . "{\"headline\": \"one sentence summary\", \"insights\": [\"3 to 5 short findings with figures\"], "
            . "\"recommendations\": [\"2 or 3 short actions to improve future sales\"]}\n\n"
            . "Data:\n" . json_encode($data, JSON_PRETTY_PRINT);
    }

    private function productPrompt($data) {
        return "You are a sales analyst for SentraCam, a shop that sells smart home security cameras in Malaysia.\n"
            . "Analysis theme: Product Performance Analysis - Best-Selling Products.\n"
            . "Task: identify the products with the highest sales quantities, what they have in common "
            . "(resolution, installation location, price), and what this means for stock and promotion.\n\n"
            . "Rules:\n"
            . "- Use ONLY the numbers in the JSON data below. Do not invent, estimate or round to different figures.\n"
            . "- units_sold is the total quantity ordered; revenue is units_sold x price in RM.\n"
            . "- Name products by their product_name and product_id exactly as given.\n"
            . "- Write in simple English for a business owner.\n\n"
            . "Return JSON with exactly these keys:\n"
            . "{\"headline\": \"one sentence summary\", \"insights\": [\"3 to 5 short findings with figures\"], "
            . "\"recommendations\": [\"2 or 3 short actions for stock or promotion\"]}\n\n"
            . "Data:\n" . json_encode($data, JSON_PRETTY_PRINT);
    }
}

?>
