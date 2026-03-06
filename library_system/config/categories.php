<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Categories</title>
</head>

<body>

<h2 style="text-align:center">Book Categories</h2>

<ul>

<?php

$query = "SELECT * FROM categories";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

echo "<li>".$row['category_name']."</li>";

}

?>

</ul>

</body>
</html>