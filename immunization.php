<?php
class Immunization
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function addImmunization($data)
    {
        try {
            $query = "INSERT INTO immunizations
                      (child_id, vaccine_name, dose_number, date_administered, administered_by, next_dose_date, status, remarks)
                      VALUES
                      (:child_id, :vaccine_name, :dose_number, :date_administered, :administered_by, :next_dose_date, :status, :remarks)";

            $stmt = $this->db->prepare($query);

            $stmt->bindParam(':child_id', $data['child_id'], PDO::PARAM_INT);
            $stmt->bindParam(':vaccine_name', $data['vaccine_name'], PDO::PARAM_STR);
            $stmt->bindParam(':dose_number', $data['dose_number'], PDO::PARAM_INT);

            // Handle NULL for pending status
            $date_admin = $data['date_administered'] === null ? null : $data['date_administered'];
            $admin_by = $data['status'] === 'pending' ? null : $_SESSION['user_id'];

            $stmt->bindParam(':date_administered', $date_admin);
            $stmt->bindParam(':administered_by', $admin_by, PDO::PARAM_INT);
            $stmt->bindParam(':next_dose_date', $data['next_dose_date']);
            $stmt->bindParam(':status', $data['status'], PDO::PARAM_STR);
            $stmt->bindParam(':remarks', $data['remarks'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error adding immunization: " . $e->getMessage());
            return false;
        }
    }

    public function getChildImmunizations($child_id)
    {
        $query = "SELECT i.*,
                     u.full_name as administered_by_name,
                     u.role as administered_by_role
              FROM immunizations i
              LEFT JOIN users u ON i.administered_by = u.user_id
              WHERE i.child_id = :child_id
              ORDER BY i.dose_number ASC, i.next_dose_date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':child_id', $child_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    /**
     * Get upcoming immunizations (next 30 days + overdue)
     * @return array
     */
    public function getUpcomingImmunizations()
    {
        $query = "SELECT i.*, c.first_name, c.last_name, c.guardian_contact
              FROM immunizations i
              JOIN children c ON i.child_id = c.child_id
              WHERE i.status = 'pending'
              AND i.next_dose_date IS NOT NULL
              AND i.next_dose_date <= DATE_ADD(DATE(NOW()), INTERVAL 30 DAY)
              ORDER BY i.next_dose_date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get overdue immunizations
     * @return array
     */
    public function getOverdueImmunizations()
    {
        $query = "SELECT i.*, c.first_name, c.last_name, c.guardian_contact
                  FROM immunizations i
                  JOIN children c ON i.child_id = c.child_id
                  WHERE i.status = 'pending'
                  AND i.next_dose_date IS NOT NULL
                  AND i.next_dose_date < DATE(NOW())
                  ORDER BY i.next_dose_date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all pending immunizations for a child
     * @param int $child_id
     * @return array
     */
    public function getChildPendingImmunizations($child_id)
    {
        $query = "SELECT i.*
                  FROM immunizations i
                  WHERE i.child_id = :child_id
                  AND i.status = 'pending'
                  AND i.next_dose_date IS NOT NULL
                  ORDER BY i.next_dose_date ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':child_id', $child_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mark immunization as completed
     * @param int $immunization_id
     * @param string $date_administered
     * @return bool
     */
    public function completeImmunization($immunization_id, $date_administered = null)
    {
        try {
            $date = $date_administered ?? date('Y-m-d');

            $query = "UPDATE immunizations 
                      SET status = 'completed',
                          date_administered = :date_administered,
                          administered_by = :administered_by,
                          next_dose_date = NULL
                      WHERE immunization_id = :immunization_id";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':immunization_id', $immunization_id, PDO::PARAM_INT);
            $stmt->bindParam(':date_administered', $date);
            $stmt->bindParam(':administered_by', $_SESSION['user_id'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log("Error completing immunization: " . $e->getMessage());
            return false;
        }
    }
   
    public function getImmunizationStatistics()
    {
        $query = "SELECT vaccine_name, 
                     COUNT(*) as total,
                     SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                     SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
              FROM immunizations
              GROUP BY vaccine_name
              ORDER BY vaccine_name ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllImmunizations()
    {
        $query = "SELECT i.*, u.full_name as administered_by_name,
                     c.first_name, c.last_name
              FROM immunizations i
              LEFT JOIN users u ON i.administered_by = u.user_id
              LEFT JOIN children c ON i.child_id = c.child_id
              ORDER BY i.date_administered DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
