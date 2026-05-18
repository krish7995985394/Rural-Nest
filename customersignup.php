<?php
include('connect1.php');
if(isset($_POST['submit']))
{
$name = $_POST['name'];
$phonenumber = $_POST['phonenumber'];
$createpassword = $_POST['createpassword'];
$confirmpassword = $_POST['confirmpassword'];
if($createpassword == $confirmpassword){
$query = "INSERT INTO signup2 VALUES ('$name','$phonenumber','$createpassword','$confirmpassword')";
}
else {
echo " <script> alert('password not match')</script>";
echo '<script>setTimeout(function(){ window.location.href = "signup2.php"; },);</script>';
}
$query_run = mysqli_query($conn,$query);
if($query_run)
{
echo "<script>alert('data inserted successfully')</script> ";
echo '<script>setTimeout(function(){ window.location.href = "homepage2.php"; },);</script>';
}
else{
echo "there is a problem";
}
}
?>
