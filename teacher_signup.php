<?php
include('admin/dbcon.php');
session_start();
$username = $_POST['username'];
$password = $_POST['password'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$department_id = $_POST['department_id'];

$query = mysqli_query($conn,"select * from teacher where  username='$username'")or die(mysqli_error());
$row = mysqli_fetch_array($query);
$id = $row['teacher_id'];

$count = mysqli_num_rows($query);
if ($count > 0){
	echo 'false'.$username;
}else{
	mysqli_query($conn,"insert into teacher(username,firstname,lastname,password,department_id,location) Values('$username','$firstname','$lastname','$password','$department_id','uploads/NO-IMAGE-AVAILABLE.jpg') ")or die(mysqli_error());
	//$_SESSION['id']=$id;
	echo 'true';
	
}
?>