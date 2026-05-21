<?php

require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../helpers/Response.php';

class PatientController {
    private $patientModel;

    public function __construct($db) {
        $this->patientModel = new Patient($db);
    }

    // Handle GET /api/patients
    public function getAll() {
        $patients = $this->patientModel->getAllPatients();
        Response::success("Patients fetched successfully", $patients);
    }

    // Handle GET /api/patients/{id}
    public function getOne($id) {
        $patient = $this->patientModel->getPatientById($id);

        if (!$patient) {
            Response::error("Patient not found", 404);
        }

        Response::success("Patient fetched successfully", $patient);
    }

    // Handle POST /api/patients
    public function create() {
        // Read raw JSON body from Postman
        $data = json_decode(file_get_contents("php://input"), true);

        // Validate required fields
        if (
            empty($data['name']) ||
            empty($data['age'])  ||
            empty($data['gender']) ||
            empty($data['phone'])
        ) {
            Response::error("All fields (name, age, gender, phone) are required", 400);
        }

        $newId = $this->patientModel->createPatient($data);

        if ($newId) {
            $newPatient = $this->patientModel->getPatientById($newId);
            Response::success("Patient created successfully", $newPatient, 201);
        } else {
            Response::error("Failed to create patient", 500);
        }
    }

    // Handle PUT /api/patients/{id}
    public function update($id) {
        $existing = $this->patientModel->getPatientById($id);
        if (!$existing) {
            Response::error("Patient not found", 404);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (
            empty($data['name']) ||
            empty($data['age'])  ||
            empty($data['gender']) ||
            empty($data['phone'])
        ) {
            Response::error("All fields (name, age, gender, phone) are required", 400);
        }

        $result = $this->patientModel->updatePatient($id, $data);

        if ($result) {
            $updated = $this->patientModel->getPatientById($id);
            Response::success("Patient updated successfully", $updated);
        } else {
            Response::error("Failed to update patient", 500);
        }
    }

    // Handle DELETE /api/patients/{id}
    public function delete($id) {
        $existing = $this->patientModel->getPatientById($id);
        if (!$existing) {
            Response::error("Patient not found", 404);
        }

        $result = $this->patientModel->deletePatient($id);

        if ($result) {
            Response::success("Patient deleted successfully");
        } else {
            Response::error("Failed to delete patient", 500);
        }
    }
}