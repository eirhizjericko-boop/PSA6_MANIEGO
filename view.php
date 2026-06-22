<?php

$conn = mysqli_connect("localhost", "root", "", "M6-FORMATIVE");

$sql = "SELECT * FROM `my dog`";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dog View</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php

$count = 1;

while ($row = mysqli_fetch_assoc($result)) {
?>

<div class="dog-box">

    <strong>Dog <?php echo $count; ?></strong><br><br>

    Name: <?php echo $row['name']; ?><br>
    Breed: <?php echo $row['breed']; ?><br>
    Age: <?php echo $row['age']; ?><br>
    Address: <?php echo $row['address']; ?><br>
    Color: <?php echo $row['color']; ?><br>
    Height: <?php echo $row['height']; ?><br>
    Weight: <?php echo $row['weight']; ?><br>

</div>

<?php
$count++;
}
?>

</div>

</body>
</html>