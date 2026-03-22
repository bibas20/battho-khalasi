<?php

class User{

private $conn;

public function __construct($db){
$this->conn=$db;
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
    $sql="SELECT id, username, email, role, created_at FROM users WHERE username=?";
    $stmt=$this->conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result=$stmt->get_result();
    if($result->num_rows>0){
        return $result->fetch_assoc();
    }
    return false;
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

}

?>