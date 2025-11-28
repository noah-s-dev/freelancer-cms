<?php
/**
 * Availability Class
 * Handles availability management operations
 */

require_once __DIR__ . '/../config/config.php';

class Availability {
    private $db;
    private $table_name = "availability";

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Add new availability slot
     */
    public function addAvailability($user_id, $date, $start_time, $end_time, $status = 'available', $notes = '') {
        // Validate input
        if (empty($date) || empty($start_time) || empty($end_time)) {
            return ['success' => false, 'message' => 'Date, start time, and end time are required'];
        }

        // Validate date format
        if (!$this->isValidDate($date)) {
            return ['success' => false, 'message' => 'Invalid date format'];
        }

        // Validate time format and logic
        if (!$this->isValidTime($start_time) || !$this->isValidTime($end_time)) {
            return ['success' => false, 'message' => 'Invalid time format'];
        }

        if (strtotime($start_time) >= strtotime($end_time)) {
            return ['success' => false, 'message' => 'Start time must be before end time'];
        }

        // Check for overlapping availability
        if ($this->hasOverlap($user_id, $date, $start_time, $end_time)) {
            return ['success' => false, 'message' => 'This time slot overlaps with existing availability'];
        }

        // Insert availability
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, date, start_time, end_time, status, notes) 
                  VALUES (:user_id, :date, :start_time, :end_time, :status, :notes)";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':notes', $notes);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Availability added successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to add availability'];
        }
    }

    /**
     * Update availability slot
     */
    public function updateAvailability($id, $user_id, $date, $start_time, $end_time, $status, $notes = '') {
        // Validate input
        if (empty($date) || empty($start_time) || empty($end_time)) {
            return ['success' => false, 'message' => 'Date, start time, and end time are required'];
        }

        // Validate date and time formats
        if (!$this->isValidDate($date) || !$this->isValidTime($start_time) || !$this->isValidTime($end_time)) {
            return ['success' => false, 'message' => 'Invalid date or time format'];
        }

        if (strtotime($start_time) >= strtotime($end_time)) {
            return ['success' => false, 'message' => 'Start time must be before end time'];
        }

        // Check for overlapping availability (excluding current record)
        if ($this->hasOverlap($user_id, $date, $start_time, $end_time, $id)) {
            return ['success' => false, 'message' => 'This time slot overlaps with existing availability'];
        }

        $query = "UPDATE " . $this->table_name . " 
                  SET date = :date, start_time = :start_time, end_time = :end_time, 
                      status = :status, notes = :notes 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':notes', $notes);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Availability updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update availability'];
        }
    }

    /**
     * Delete availability slot
     */
    public function deleteAvailability($id, $user_id) {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $user_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Availability deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete availability'];
        }
    }

    /**
     * Get availability by ID
     */
    public function getAvailabilityById($id, $user_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Get user's availability
     */
    public function getUserAvailability($user_id, $start_date = null, $end_date = null, $limit = null) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id";
        
        if ($start_date && $end_date) {
            $query .= " AND date BETWEEN :start_date AND :end_date";
        } elseif ($start_date) {
            $query .= " AND date >= :start_date";
        }
        
        $query .= " ORDER BY date ASC, start_time ASC";
        
        if ($limit) {
            $query .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        
        if ($start_date && $end_date) {
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
        } elseif ($start_date) {
            $stmt->bindParam(':start_date', $start_date);
        }
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get public availability for a user
     */
    public function getPublicAvailability($user_id, $start_date = null, $end_date = null) {
        $query = "SELECT a.*, u.username, u.full_name, u.bio 
                  FROM " . $this->table_name . " a
                  JOIN users u ON a.user_id = u.id
                  WHERE a.user_id = :user_id AND u.is_active = 1";
        
        if ($start_date && $end_date) {
            $query .= " AND a.date BETWEEN :start_date AND :end_date";
        } elseif ($start_date) {
            $query .= " AND a.date >= :start_date";
        }
        
        $query .= " ORDER BY a.date ASC, a.start_time ASC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        
        if ($start_date && $end_date) {
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
        } elseif ($start_date) {
            $stmt->bindParam(':start_date', $start_date);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all users with availability
     */
    public function getAllUsersWithAvailability($start_date = null, $end_date = null) {
        $query = "SELECT DISTINCT u.id, u.username, u.full_name, u.bio 
                  FROM users u
                  JOIN " . $this->table_name . " a ON u.id = a.user_id
                  WHERE u.is_active = 1";
        
        if ($start_date && $end_date) {
            $query .= " AND a.date BETWEEN :start_date AND :end_date";
        } elseif ($start_date) {
            $query .= " AND a.date >= :start_date";
        }
        
        $query .= " ORDER BY u.full_name ASC";

        $stmt = $this->db->prepare($query);
        
        if ($start_date && $end_date) {
            $stmt->bindParam(':start_date', $start_date);
            $stmt->bindParam(':end_date', $end_date);
        } elseif ($start_date) {
            $stmt->bindParam(':start_date', $start_date);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Check for overlapping availability
     */
    private function hasOverlap($user_id, $date, $start_time, $end_time, $exclude_id = null) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE user_id = :user_id AND date = :date 
                  AND ((start_time < :end_time AND end_time > :start_time))";
        
        if ($exclude_id) {
            $query .= " AND id != :exclude_id";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        
        if ($exclude_id) {
            $stmt->bindParam(':exclude_id', $exclude_id);
        }

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Validate date format
     */
    private function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    /**
     * Validate time format
     */
    private function isValidTime($time) {
        $t = DateTime::createFromFormat('H:i', $time);
        return $t && $t->format('H:i') === $time;
    }

    /**
     * Get availability statistics for user
     */
    public function getAvailabilityStats($user_id) {
        $query = "SELECT 
                    COUNT(*) as total_slots,
                    COUNT(CASE WHEN status = 'available' THEN 1 END) as available_slots,
                    COUNT(CASE WHEN status = 'busy' THEN 1 END) as busy_slots,
                    COUNT(CASE WHEN status = 'tentative' THEN 1 END) as tentative_slots,
                    COUNT(CASE WHEN date >= CURDATE() THEN 1 END) as future_slots
                  FROM " . $this->table_name . " 
                  WHERE user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetch();
    }
}
?>

