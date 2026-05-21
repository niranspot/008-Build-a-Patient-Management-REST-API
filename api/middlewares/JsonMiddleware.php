<?php

class JsonMiddleware {
    public static function handle() {
        // Tell the client: "I will always respond with JSON"
        header("Content-Type: application/json");

        // Allow requests from any origin (useful for Postman & frontend apps)
        header("Access-Control-Allow-Origin: *");

        // Allowed HTTP methods
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

        // Allowed headers in requests
        header("Access-Control-Allow-Headers: Content-Type, Authorization");

        // Handle preflight OPTIONS request (browsers send this before POST/PUT)
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }
}