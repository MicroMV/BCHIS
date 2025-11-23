<?php

require_once 'config.php';

class Child
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function addChild($data)
    {
        $data['first_name'] = ucwords(strtolower($data['first_name']));
        $data['last_name'] = ucwords(strtolower($data['last_name']));
        $data['middle_name'] = ucwords(strtolower($data['middle_name'] ?? ''));
        $data['guardian_name'] = ucwords(strtolower($data['guardian_name']));

        // Check if child already exists
        $checkQuery = "SELECT COUNT(*) as count FROM children 
                  WHERE first_name = :first_name 
                  AND last_name = :last_name 
                  AND birth_date = :birth_date 
                  AND gender = :gender";

        $stmt = $this->db->prepare($checkQuery);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':birth_date', $data['birth_date']);
        $stmt->bindParam(':gender', $data['gender']);
        $stmt->execute();

        $result = $stmt->fetch();
        if ($result['count'] > 0) {
            return false; // Child already exists
        }

        // Proceed with insertion if no duplicate found
        $query = "INSERT INTO children (first_name, last_name, middle_name, birth_date, gender,
              address, guardian_name, guardian_contact, guardian_relation, registered_by)
              VALUES (:first_name, :last_name, :middle_name, :birth_date, :gender,
              :address, :guardian_name, :guardian_contact, :guardian_relation, :registered_by)";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':middle_name', $data['middle_name']);
        $stmt->bindParam(':birth_date', $data['birth_date']);
        $stmt->bindParam(':gender', $data['gender']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':guardian_name', $data['guardian_name']);
        $stmt->bindParam(':guardian_contact', $data['guardian_contact']);
        $stmt->bindParam(':guardian_relation', $data['guardian_relation']);
        $stmt->bindParam(':registered_by', $_SESSION['user_id']);

        return $stmt->execute();
    }

    public function getAllChildren()
    {
        $query = "SELECT c.*, 
                  TIMESTAMPDIFF(YEAR, c.birth_date, CURDATE()) as age_years,
                  TIMESTAMPDIFF(MONTH, c.birth_date, CURDATE()) % 12 as age_months
                  FROM children c 
                  ORDER BY c.last_name, c.first_name";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll();
    }

    public function getChildById($child_id)
    {
        $query = "SELECT c.*, 
                  TIMESTAMPDIFF(YEAR, c.birth_date, CURDATE()) as age_years,
                  TIMESTAMPDIFF(MONTH, c.birth_date, CURDATE()) % 12 as age_months
                  FROM children c 
                  WHERE c.child_id = :child_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':child_id', $child_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function updateChild($child_id, $data)
    {
        // Convert names to proper case (first letter capital)
        $data['first_name'] = ucwords(strtolower($data['first_name']));
        $data['last_name'] = ucwords(strtolower($data['last_name']));
        $data['middle_name'] = ucwords(strtolower($data['middle_name'] ?? ''));
        $data['guardian_name'] = ucwords(strtolower($data['guardian_name']));

        $query = "UPDATE children SET 
                  first_name = :first_name,
                  last_name = :last_name,
                  middle_name = :middle_name,
                  birth_date = :birth_date,
                  gender = :gender,
                  address = :address,
                  guardian_name = :guardian_name,
                  guardian_contact = :guardian_contact,
                  guardian_relation = :guardian_relation
                  WHERE child_id = :child_id";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':child_id', $child_id);
        $stmt->bindParam(':first_name', $data['first_name']);
        $stmt->bindParam(':last_name', $data['last_name']);
        $stmt->bindParam(':middle_name', $data['middle_name']);
        $stmt->bindParam(':birth_date', $data['birth_date']);
        $stmt->bindParam(':gender', $data['gender']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':guardian_name', $data['guardian_name']);
        $stmt->bindParam(':guardian_contact', $data['guardian_contact']);
        $stmt->bindParam(':guardian_relation', $data['guardian_relation']);

        return $stmt->execute();
    }

    public function deleteChild($child_id)
    {
        $query = "DELETE FROM children WHERE child_id = :child_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':child_id', $child_id);
        return $stmt->execute();
    }

    public function searchChildren($search_term)
    {
        $search = "%{$search_term}%";
        $query = "SELECT c.*, 
                  TIMESTAMPDIFF(YEAR, c.birth_date, CURDATE()) as age_years,
                  TIMESTAMPDIFF(MONTH, c.birth_date, CURDATE()) % 12 as age_months
                  FROM children c 
                  WHERE c.first_name LIKE :search 
                  OR c.last_name LIKE :search 
                  OR c.guardian_name LIKE :search
                  ORDER BY c.last_name, c.first_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':search', $search);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}
