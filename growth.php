<?php
require_once 'config.php';

class Growth
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Calculate BMI and determine nutritional status
    public function calculateBMIAndStatus($weight_kg, $height_cm)
    {
        if ($height_cm <= 0 || $weight_kg <= 0) {
            return ['bmi' => 0, 'status' => 'Invalid'];
        }

        // Convert height from cm to meters
        $height_m = $height_cm / 100;
        // Calculate BMI: weight (kg) / height (m)²
        $bmi = $weight_kg / ($height_m * $height_m);

        // Determine nutritional status based on BMI
        if ($bmi < 18.5) {
            $status = 'Underweight';
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            $status = 'Normal';
        } elseif ($bmi >= 25 && $bmi < 30) {
            $status = 'Overweight';
        } else {
            $status = 'Obese';
        }

        return [
            'bmi' => round($bmi, 2),
            'status' => $status
        ];
    }

    public function addGrowthRecord($data)
    {
        try {
            // Calculate BMI and nutritional status automatically
            $bmiData = $this->calculateBMIAndStatus($data['weight_kg'], $data['height_cm']);

            $query = "INSERT INTO growth_records (child_id, record_date, weight_kg, height_cm, bmi, nutritional_status, recorded_by, remarks)
                      VALUES (:child_id, :record_date, :weight_kg, :height_cm, :bmi, :nutritional_status, :recorded_by, :remarks)";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':child_id', $data['child_id'], PDO::PARAM_INT);
            $stmt->bindParam(':record_date', $data['record_date']);
            $stmt->bindParam(':weight_kg', $data['weight_kg']);
            $stmt->bindParam(':height_cm', $data['height_cm']);
            $stmt->bindParam(':bmi', $bmiData['bmi']);
            $stmt->bindParam(':nutritional_status', $bmiData['status']);
            $stmt->bindParam(':recorded_by', $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->bindParam(':remarks', $data['remarks']);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Growth Record Insert Error: " . $e->getMessage());
            return false;
        }
    }

    public function getChildGrowthRecords($child_id)
    {
        $query = "SELECT g.*,
                     u.full_name as recorded_by_name,
                     u.role as recorded_by_role
              FROM growth_records g
              LEFT JOIN users u ON g.recorded_by = u.user_id
              WHERE g.child_id = :child_id
              ORDER BY g.record_date DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':child_id', $child_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    // Get all growth records for monitoring page
    public function getAllGrowthRecords()
    {
        $query = "SELECT gr.*,
                         c.first_name as child_first_name,
                         c.last_name as child_last_name,
                         CONCAT(c.first_name, ' ', c.last_name) as childname,
                         u.full_name as recorded_by_name,
                         u.role as recorded_by_role
                  FROM growth_records gr
                  LEFT JOIN children c ON gr.child_id = c.child_id
                  LEFT JOIN users u ON gr.recorded_by = u.user_id
                  ORDER BY gr.record_date DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getNutritionalStatusSummary()
    {
        $query = "SELECT nutritional_status, COUNT(*) as count
                  FROM growth_records
                  WHERE nutritional_status IS NOT NULL
                  GROUP BY nutritional_status";

        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestGrowthRecord($childId)
    {
        $query = "SELECT * FROM growth_records 
              WHERE child_id = :child_id 
              ORDER BY record_date DESC 
              LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':child_id', $childId);
        $stmt->execute();
        return $stmt->fetch();
    }
}
