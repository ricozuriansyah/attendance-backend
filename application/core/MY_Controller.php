<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    public function __construct()
    {
        parent::__construct();

        // === CORS handling ===
        $allowed_origins = [
            'http://frontend.tld:5173',
            'http://localhost:5173'
        ];
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if (in_array($origin, $allowed_origins, true)) {
            header("Access-Control-Allow-Origin: $origin");
        }

        header("Vary: Origin");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        header("Access-Control-Allow-Credentials: true");

        // Preflight response
		if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
			if (in_array($origin, $allowed_origins, true)) {
				header("Access-Control-Allow-Origin: $origin");
			}
			header("Vary: Origin");
			header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
			header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
			header("Access-Control-Allow-Credentials: true");

			http_response_code(200); // lebih aman daripada 204
			exit;
		}
    }

    // === JSON helper ===
    protected function json($data, $code = 200) {
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_status_header($code)
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
    }

    protected function get_json_input() {
        $raw = $this->input->raw_input_stream;
        return json_decode($raw ?: '[]', true);
    }
}
