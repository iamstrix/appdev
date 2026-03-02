

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Exercise 2</h3>
    <?php
// Exercise 2

for ($i = 5; $i >= 1; $i--) { // Var i for rows
    for ($j = 1; $j <= $i; $j++) { // Var j for columns. If var j is less/equal to var i, add star
        echo "* "; // Row 2 = 2 stars
    }
    echo "<br>"; // Break line for row
}
?>
</body>
</html>