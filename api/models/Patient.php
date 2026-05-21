<?php

class Patient {
    private $conn;
    private $table = "patients";

    public function __construct($db) {
        $this->conn = $db;
    }

    // GET all patients
    public function getAllPatients() {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";

        // No user input here so normal query is fine
        $result = mysqli_query($this->conn, $query);

        $patients = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $patients[] = $row;
        }
        return $patients;
    }

    // GET single patient by ID
    public function getPatientById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";

        // Prepare the query — ? is the placeholder
        $stmt = mysqli_prepare($this->conn, $query);

        // Bind $id as integer (i) to the ?
        mysqli_stmt_bind_param($stmt, "i", $id);

        // Execute it
        mysqli_stmt_execute($stmt);

        // Get the result
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 0) {
            return null; // No patient found
        }

        return mysqli_fetch_assoc($result);
    }

    // POST create new patient
    public function createPatient($data) {
        $query = "INSERT INTO {$this->table} (name, age, gender, phone)
                  VALUES (?, ?, ?, ?)";

        // Prepare the query
        $stmt = mysqli_prepare($this->conn, $query);

        // Bind all 4 values
        // s = string, i = integer, s = string, s = string
        mysqli_stmt_bind_param($stmt, "siss",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone']
        );

        // Execute it
        if (mysqli_stmt_execute($stmt)) {
            // Return the new patient's auto generated ID
            return mysqli_insert_id($this->conn);
        }

        return false;
    }

    // PUT update existing patient
    public function updatePatient($id, $data) {
        $query = "UPDATE {$this->table}
                  SET name = ?, age = ?, gender = ?, phone = ?
                  WHERE id = ?";

        // Prepare the query
        $stmt = mysqli_prepare($this->conn, $query);

        // Bind all 5 values
        // s = name, i = age, s = gender, s = phone, i = id
        mysqli_stmt_bind_param($stmt, "sissi",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone'],
            $id
        );

        return mysqli_stmt_execute($stmt);
    }

    // DELETE patient
    public function deletePatient($id) {
        $query = "DELETE FROM {$this->table} WHERE id = ?";

        // Prepare the query
        $stmt = mysqli_prepare($this->conn, $query);

        // Bind $id as integer
        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }
}