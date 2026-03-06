<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Books</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2 style="text-align:center">Available Books</h2>

<table border="1" width="80%" align="center" cellpadding="10">
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Category</th>
<th>Status</th>
</tr>

<?php

$query = "SELECT books.*, categories.category_name 
          FROM books 
          JOIN categories ON books.category_id = categories.id";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['category_name']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>