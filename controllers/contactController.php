<?php

include "../config/db.php";
include "../models/Contact.php";

$contactModel=new Contact($conn);

if(isset($_POST['submit_contact'])){

$fname=$_POST['first_name'];
$lname=$_POST['last_name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$msg=$_POST['msg'];

$contactModel->save($fname,$lname,$email,$phone,$msg);

header("Location: ../index.php");

}

?>