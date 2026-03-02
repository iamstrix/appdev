<!DOCTYPE html>
<html>
<head>
<style>
    /* Basic CSS to make the grid visible */
    table { border-collapse: collapse; }
    td {
        border: 1px solid black;
        width: 25px;
        height: 25px;
        text-align: center;
        font-weight: bold;
    }
</style>
</head>
<body>

<h3>Exercise 4</h3>

<table>
    <?php
    // Outer Loop: Rows 1 to 10
    for ($row = 1; $row <= 10; $row++) {
        echo "<tr>";

        // Inner Loop: Columns 1 to 10
        for ($col = 1; $col <= 10; $col++) {
            
            // Check for Border Condition:
            // First Row OR Last Row OR First Column OR Last Column
            if ($row == 1 || $row == 10 || $col == 1 || $col == 10) {
                echo "<td>*</td>";
            } else {
                // It's an inner cell, so print an empty cell
                echo "<td></td>";
            }
            
        }

        echo "</tr>";
    }
    ?>
</table>

</body>
</html>