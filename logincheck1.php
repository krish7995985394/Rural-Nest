<?php
include('connect1.php');
$phonenumber = $_POST['phonenumber'];
$password = $_POST['password'];

if($conn->connect_error) 
{

die("Failed to connect: .$conn->connect_error");

} 
else 
{
$stmt = $conn->prepare("select * from signup1 where phonenumber = ?");

$stmt->bind_param("s", $phonenumber);

$stmt->execute();

$stmt_result = $stmt->get_result(); 

if($stmt_result->num_rows > 0) 
{

$data = $stmt_result->fetch_assoc(); 

if($data['confirmpassword'] ==$password) 
{
echo '<script> alert ("login successfully") </script>';
echo '<script>setTimeout(function(){ window.location.href = "homepage1.php"; },);</script>';
}
 else {

echo "<script> alert('Invalid phonenumber or password') </script>";
echo '<script>setTimeout(function(){ window.location.href = "loginpage1.php"; },);</script>';

}

} 

}
?>