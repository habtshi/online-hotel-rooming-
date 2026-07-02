<?php
class Property {
    private $conn;
    private $table_name = "properties";

    public $id;
    public $title;
    public $type;
    public $image_url;
    public $location;
    public $price;
    public $availability_date;
    public $description;
    public $featured;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readByType($type) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE type = ? ORDER BY featured DESC, created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $type);
        
        if (!$stmt->execute()) {
            error_log("Error reading properties by type: " . implode(", ", $stmt->errorInfo()));
            return false;
        }
        return $stmt;
    }

    public function create() {
        // Validate required fields
        if (empty($this->title) || empty($this->type) || empty($this->image_url) || empty($this->location) || empty($this->price)) {
            error_log("Missing required fields in Property::create()");
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " 
                SET title=:title, type=:type, image_url=:image_url, location=:location, 
                    price=:price, availability_date=:availability_date, 
                    description=:description, featured=:featured";
        
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            error_log("Failed to prepare query: " . implode(", ", $this->conn->errorInfo()));
            return false;
        }
        
       
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->availability_date = htmlspecialchars(strip_tags($this->availability_date));
        $this->description = htmlspecialchars(strip_tags($this->description));
        
       
        $this->featured = (int)$this->featured;
        
        try {
            $stmt->bindParam(":title", $this->title);
            $stmt->bindParam(":type", $this->type);
            $stmt->bindParam(":image_url", $this->image_url);
            $stmt->bindParam(":location", $this->location);
            $stmt->bindParam(":price", $this->price);
            $stmt->bindParam(":availability_date", $this->availability_date);
            $stmt->bindParam(":description", $this->description);
            $stmt->bindParam(":featured", $this->featured, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            } else {
                $error = $stmt->errorInfo();
                error_log("Failed to execute Property::create(): " . implode(", ", $error));
                return false;
            }
        } catch (PDOException $e) {
            error_log("PDO Exception in Property::create(): " . $e->getMessage());
            return false;
        }
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if ($stmt->execute()) {
            return true;
        } else {
            error_log("Failed to delete property: " . implode(", ", $stmt->errorInfo()));
            return false;
        }
    }

    
    public function getLastError() {
        return $this->conn->errorInfo();
    }
}
?>