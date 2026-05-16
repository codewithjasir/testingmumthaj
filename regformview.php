<?php

$conn = mysqli_connect("localhost","root","","studentdb");

if(!$conn){

    die("Connection Failed");
}

$sql = "SELECT * FROM students";

$result = mysqli_query($conn, $sql)

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students Data</title>
</head>
<body>

<h2>Students Record</h2>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Phone</th>
<th>Address</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['address']; ?></td>

</tr>

<?php
}

?>
</table>
    
</body>
</html>