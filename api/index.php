<?php

// Load middleware first (sets headers for every request)
require_once __DIR__ . '/middlewares/JsonMiddleware.php';
JsonMiddleware::handle();

// Load database and controller
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/PatientController.php';
require_once __DIR__ . '/helpers/Response.php';

// Create DB connection
$database = new Database();
$db       = $database->getConnection();

// Create controller instance
$controller = new PatientController($db);

// --- Read the URL ---
// Apache rewrites /api/patients/5 → index.php?request=patients/5
$request = isset($_GET['request']) ? trim($_GET['request'], '/') : '';
$parts   = explode('/', $request); // ["patients"] or ["patients", "5"]

$resource = $parts[0] ?? '';       // "patients"
$id       = $parts[1] ?? null;     // "5" or null

$method = $_SERVER['REQUEST_METHOD']; // GET, POST, PUT, DELETE

// --- Route matching ---
if ($resource === 'patients') {

    if ($id === null) {
        // /api/patients
        if ($method === 'GET') {
            $controller->getAll();

        } elseif ($method === 'POST') {
            $controller->create();

        } else {
            Response::error("Method not allowed", 405);
        }

    } else {
        // /api/patients/{id}
        if ($method === 'GET') {
            $controller->getOne($id);

        } elseif ($method === 'PUT') {
            $controller->update($id);

        } elseif ($method === 'DELETE') {
            $controller->delete($id);

        } else {
            Response::error("Method not allowed", 405);
        }
    }

} else {
    Response::error("Endpoint not found", 404);
}