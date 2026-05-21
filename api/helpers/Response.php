<?php

class Response {

    // Send a success response
    public static function success($message, $data = [], $statusCode = 200) {
        http_response_code($statusCode);
        echo json_encode([
            "status"  => true,
            "message" => $message,
            "data"    => $data
        ]);
        exit();
    }

    // Send an error response
    public static function error($message, $statusCode = 400) {
        http_response_code($statusCode);
        echo json_encode([
            "status"  => false,
            "message" => $message,
            "data"    => []
        ]);
        exit();
    }
}