<?php
class Booking {
    private $conn;
    private $table_name = "bookings";

    public $id;
    public $user_id;
    public $property_id;
    public $guest_name;
    public $guest_email;
    public $guest_phone;
    public $check_in;
    public $check_out;
    public $guests;
    public $special_requests;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET user_id=:user_id, property_id=:property_id, guest_name=:guest_name, 
                    guest_email=:guest_email, guest_phone=:guest_phone, check_in=:check_in, 
                    check_out=:check_out, guests=:guests, special_requests=:special_requests";
        
        $stmt = $this->conn->prepare($query);
        
        $this->guest_name = htmlspecialchars(strip_tags($this->guest_name));
        $this->guest_email = htmlspecialchars(strip_tags($this->guest_email));
        $this->guest_phone = htmlspecialchars(strip_tags($this->guest_phone));
        $this->special_requests = htmlspecialchars(strip_tags($this->special_requests));
        
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":property_id", $this->property_id);
        $stmt->bindParam(":guest_name", $this->guest_name);
        $stmt->bindParam(":guest_email", $this->guest_email);
        $stmt->bindParam(":guest_phone", $this->guest_phone);
        $stmt->bindParam(":check_in", $this->check_in);
        $stmt->bindParam(":check_out", $this->check_out);
        $stmt->bindParam(":guests", $this->guests);
        $stmt->bindParam(":special_requests", $this->special_requests);
        
        return $stmt->execute();
    }

    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>