<?php
require_once 'config.php';

class Health
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    /*
      Add Health Record
     */
    public function addHealthRecord($data)
    {
        try {
            $query = "INSERT INTO health_records (child_id, visit_date, visit_type, chief_complaint,
                      findings, blood_pressure, temperature, allergies, medications, health_provider_id, remarks)
                      VALUES (:child_id, :visit_date, :visit_type, :chief_complaint, :findings,
                      :blood_pressure, :temperature, :allergies, :medications, :health_provider_id, :remarks)";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':child_id', $data['child_id'], PDO::PARAM_INT);
            $stmt->bindParam(':visit_date', $data['visit_date']);
            $stmt->bindParam(':visit_type', $data['visit_type']);
            $stmt->bindParam(':chief_complaint', $data['chief_complaint']);
            $stmt->bindParam(':findings', $data['findings']);
            $stmt->bindParam(':blood_pressure', $data['blood_pressure']);
            $stmt->bindParam(':temperature', $data['temperature']);
            $stmt->bindParam(':allergies', $data['allergies']);
            $stmt->bindParam(':medications', $data['medications']);
            $stmt->bindParam(':health_provider_id', $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->bindParam(':remarks', $data['remarks']);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error adding health record: " . $e->getMessage());
            return false;
        }
    }

    public function getChildHealthRecords($child_id) {
    $query = "SELECT h.*,
                     u.full_name as provider_name,
                     u.role as provider_role
              FROM health_records h
              LEFT JOIN users u ON h.health_provider_id = u.user_id
              WHERE h.child_id = :child_id
              ORDER BY h.visit_date DESC";
    
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(':child_id', $child_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function getAllConsultations()
    {
        $query = "SELECT h.*,
                     c.first_name,
                     c.last_name,
                     u.full_name as recorded_by_name,
                     u.role as recorded_by_role
              FROM health_records h
              LEFT JOIN children c ON h.child_id = c.child_id
              LEFT JOIN users u ON h.health_provider_id = u.user_id
              ORDER BY h.visit_date DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchConsultations($searchTerm)
    {
        $query = "SELECT h.*,
                     c.first_name,
                     c.last_name,
                     u.full_name as recorded_by_name,
                     u.role as recorded_by_role
              FROM health_records h
              LEFT JOIN children c ON h.child_id = c.child_id
              LEFT JOIN users u ON h.health_provider_id = u.user_id
              WHERE CONCAT(c.first_name, ' ', c.last_name) LIKE :searchTerm
                 OR h.chief_complaint LIKE :searchTerm
                 OR h.findings LIKE :searchTerm
              ORDER BY h.visit_date DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':searchTerm' => '%' . $searchTerm . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
      Get consultation by ID
     */
    public function getConsultationById($health_id)
    {
        $query = "SELECT c.*, ch.first_name, ch.last_name, u.full_name as provider_name
                  FROM health_records c
                  JOIN children ch ON c.child_id = ch.child_id
                  LEFT JOIN users u ON c.health_provider_id = u.user_id
                  WHERE c.health_record_id = :health_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':health_id', $health_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
     Update health record
     */
    public function updateHealthRecord($health_id, $data)
    {
        try {
            $query = "UPDATE health_records SET 
                      visit_date = :visit_date,
                      visit_type = :visit_type,
                      chief_complaint = :chief_complaint,
                      findings = :findings,
                      blood_pressure = :blood_pressure,
                      temperature = :temperature,
                      allergies = :allergies,
                      medications = :medications,
                      remarks = :remarks
                      WHERE health_record_id = :health_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':health_id', $health_id, PDO::PARAM_INT);
            $stmt->bindParam(':visit_date', $data['visit_date']);
            $stmt->bindParam(':visit_type', $data['visit_type']);
            $stmt->bindParam(':chief_complaint', $data['chief_complaint']);
            $stmt->bindParam(':findings', $data['findings']);
            $stmt->bindParam(':blood_pressure', $data['blood_pressure']);
            $stmt->bindParam(':temperature', $data['temperature']);
            $stmt->bindParam(':allergies', $data['allergies']);
            $stmt->bindParam(':medications', $data['medications']);
            $stmt->bindParam(':remarks', $data['remarks']);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error updating health record: " . $e->getMessage());
            return false;
        }
    }

    /*
     Delete health record
     */
    public function deleteHealthRecord($health_id)
    {
        try {
            $query = "DELETE FROM health_records WHERE health_record_id = :health_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':health_id', $health_id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error deleting health record: " . $e->getMessage());
            return false;
        }
    }
   
    public function getAllHealthRecords()
    {
        $query = "SELECT h.*, c.first_name, c.last_name, u.full_name as provider_name 
              FROM health_records h
              LEFT JOIN children c ON h.child_id = c.child_id
              LEFT JOIN users u ON h.health_provider_id = u.user_id
              ORDER BY h.visit_date DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllHealthRecordsForReport()
    {
        $query = "SELECT h.*, c.first_name, c.last_name, u.full_name as provider_name,
                     CONCAT(c.first_name, ' ', c.last_name) as child_name
              FROM health_records h
              LEFT JOIN children c ON h.child_id = c.child_id
              LEFT JOIN users u ON h.health_provider_id = u.user_id
              ORDER BY h.visit_date DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
