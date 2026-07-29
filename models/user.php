<?php

class User{

private $conn;

public function __construct($db){
$this->conn=$db;
$this->ensureProfileColumns();
}

/**
 * Ensure extended profile columns exist in users table
 */
private function ensureProfileColumns() {
    $columns = ['full_name', 'phone', 'address', 'is_student', 'avatar_initial'];
    $types = [
        'full_name'       => "VARCHAR(100) DEFAULT NULL",
        'phone'           => "VARCHAR(20) DEFAULT NULL",
        'address'         => "VARCHAR(200) DEFAULT NULL",
        'is_student'      => "TINYINT(1) DEFAULT 0",
        'avatar_initial'  => "VARCHAR(10) DEFAULT NULL"
    ];
    foreach($columns as $col) {
        $check = @$this->conn->query("SHOW COLUMNS FROM users LIKE '$col'");
        if($check && $check->num_rows === 0) {
            @$this->conn->query("ALTER TABLE users ADD COLUMN $col {$types[$col]}");
        }
    }
}

public function register($username,$email,$password){

$password=password_hash($password,PASSWORD_DEFAULT);

$sql="INSERT INTO users(username,email,password)
VALUES(?,?,?)";

$stmt=$this->conn->prepare($sql);
$stmt->bind_param("sss",$username,$email,$password);

return $stmt->execute();

}

public function login($username,$password){

$sql="SELECT * FROM users WHERE username=?";
$stmt=$this->conn->prepare($sql);
$stmt->bind_param("s",$username);
$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows>0){

$user=$result->fetch_assoc();

if(password_verify($password,$user['password'])){
return $user;
}

}

return false;

}

public function getAllUsers() {
    $sql="SELECT id, username, email, role, created_at FROM users ORDER BY id DESC";
    $result=$this->conn->query($sql);
    $users = [];
    if($result->num_rows>0){
        while($row = $result->fetch_assoc()){
            $users[] = $row;
        }
    }
    return $users;
}

public function getUserByUsername($username) {
    $sql="SELECT id, username, email, role, created_at, full_name, phone, address, is_student, avatar_initial FROM users WHERE username=?";
    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result=$stmt->get_result();
    if($result->num_rows>0){
        return $result->fetch_assoc();
    }
    return false;
}

public function updateProfile($currentUsername, $newUsername, $email, $password, $fullName, $phone, $address, $isStudent) {
    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username=?, email=?, password=?, full_name=?, phone=?, address=?, is_student=? WHERE username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssss", $newUsername, $email, $password, $fullName, $phone, $address, $isStudent, $currentUsername);
    } else {
        $sql = "UPDATE users SET username=?, email=?, full_name=?, phone=?, address=?, is_student=? WHERE username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssss", $newUsername, $email, $fullName, $phone, $address, $isStudent, $currentUsername);
    }
    return $stmt->execute();
}

public function updateUser($currentUsername, $newUsername, $email, $password) {
    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username=?, email=?, password=? WHERE username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $newUsername, $email, $password, $currentUsername);
    } else {
        $sql = "UPDATE users SET username=?, email=? WHERE username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $newUsername, $email, $currentUsername);
    }
    return $stmt->execute();
}

public function deleteUser($id) {
    $sql="DELETE FROM users WHERE id=?";
    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

public function updateUserRole($id, $role) {
    $sql="UPDATE users SET role=? WHERE id=?";
    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("si", $role, $id);
    return $stmt->execute();
}

public function getUserTicketCount($username) {
    $sql = "SELECT COUNT(*) as total, SUM(fare) as total_spent FROM fares WHERE username=?";
    $stmt = $this->conn->prepare($sql);
    if(!$stmt) return ['total' => 0, 'total_spent' => 0];
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()) return $row;
    return ['total' => 0, 'total_spent' => 0];
}

public function getRecentTickets($username, $limit = 5) {
    $sql = "SELECT source, destination, fare, is_student, payment_status, created_at FROM fares WHERE username=? ORDER BY created_at DESC LIMIT ?";
    $stmt = $this->conn->prepare($sql);
    if(!$stmt) return [];
    $stmt->bind_param("si", $username, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $tickets = [];
    while($row = $result->fetch_assoc()) $tickets[] = $row;
    return $tickets;
}

}

?>