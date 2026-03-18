<?php

class Contact{

private $conn;

public function __construct($db){
$this->conn=$db;
}

public function save($fname,$lname,$email,$phone,$msg){

$sql="INSERT INTO contacts(first_name,last_name,email,phone,message)
VALUES(?,?,?,?,?)";

$stmt=$this->conn->prepare($sql);
$stmt->bind_param("sssss",$fname,$lname,$email,$phone,$msg);

return $stmt->execute();

}

}

?>