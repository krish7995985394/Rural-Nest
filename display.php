-<?php require 'connect1.php';?>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<title>Data</title>
</head>
<body>
<table border = 1 cellspacing=0 cellpadding = 10>
<tr>
<td>#</td>
<td>address</td>
<td>phonenumber</td>
<td>Image</td>

</tr>
<?php
$i = 1;
$rows = mysqli_query($conn, "SELECT * FROM upload ORDER BY address,phonenumber DESC");
?>
<?php foreach($rows as $row): ?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo $row["address"]; ?></td>
<td><?php echo $row["phonenumber"]; ?></td>
<td> <img src="img/<?php echo $row['image']; ?>" alt="" height="250" width="250"/> </td>
</tr>
<?php endforeach; ?></table>
</body>
</html>