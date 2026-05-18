<?php
include ('connect1.php');
if(isset($_POST['submit']))
{
$propertytitle = $_POST["propertytitle"];
$phonenumber = $_POST["phonenumber"];
$pancardnumber = $_POST["pancardnumber"];
$adharnumber = $_POST["adharnumber"];
$address = $_POST["address"];
$nearbylocation= $_POST["nearbylocation"];
$htype = $_POST["htype"];
$rtype = $_POST["rtype"];

}

$fileName = $_FILES["image"]["name"]; 

$fileSize = $_FILES["image"]["size"];

$tmpName = $_FILES["image"]["tmp_name"];

$validImageExtension = ['jpg', 'jpeg', 'png']; 

$imageExtension = explode('.', $fileName);

$imageExtension = strtolower(end($imageExtension)); 

if(!in_array($imageExtension, $validImageExtension))
{
echo

"<script> alert('Image Does Not Exist') </script>";
}
else if($fileSize > 1000000) 
{

echo

"<script> alert('Image Size Is Too Large') </script>";

}
else
{
$newImageName = uniqid();

$newImageName .= '.' . $imageExtension;

move_uploaded_file($tmpName, 'img/'. $newImageName);

$query = "INSERT INTO upload VALUES('$propertytitle','$phonenumber','$pancardnumber','$adharnumber','$address','$nearbylocation','$htype','$rtype','$newImageName')"; 
$query_run = mysqli_query($conn,$query);
if($query_run)
{

echo

"<script> alert('Success') </script>";
echo '<script>setTimeout(function(){ window.location.href = "homepage1.php"; },);</script>';
}
}
?>











