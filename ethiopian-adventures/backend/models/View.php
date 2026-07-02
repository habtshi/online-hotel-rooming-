<?php
class View {
    private $conn;
    private $table_name = "property_views";

    public $id;
    public $property_id;
    public $user_id;
    public $viewed_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function track() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET property_id=:property_id, user_id=:user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":property_id", $this->property_id);
        $stmt->bindParam(":user_id", $this->user_id);
        
        return $stmt->execute();
    }

    public function getStats() {
        $stats = array();
        
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_views'] = $row['total'];
        
        $query = "SELECT p.title, COUNT(v.id) as view_count 
                 FROM " . $this->table_name . " v 
                 JOIN properties p ON v.property_id = p.id 
                 GROUP BY v.property_id 
                 ORDER BY view_count DESC 
                 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['most_viewed'] = $row['title'] ?? '-';
        
        $query = "SELECT COUNT(DISTINCT user_id) as unique_visitors FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['unique_visitors'] = $row['unique_visitors'];
        
        return $stats;
    }

    public function getViewsByProperty($property_id) {
        $query = "SELECT COUNT(*) as view_count FROM " . $this->table_name . " WHERE property_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $property_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['view_count'];
    }
}
?>