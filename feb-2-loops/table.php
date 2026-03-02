<!DOCTYPE html>
<html>
<head>
<style>
    /* CSS to make the empty cells visible */
    table { border-collapse: collapse; }
    td { 
        border: 1px solid black; 
        width: 30px; 
        height: 30px; 
        text-align: center; 
    }
</style>
</head>
<body>

<h3>10x10 Alternate Column Table</h3>

<table>
    <?php
    // Outer Loop: 10 Rows
    for ($row = 1; $row <= 10; $row++) {
        echo "<tr>";

        // Inner Loop: 10 Columns
        for ($col = 1; $col <= 10; $col++) {
            
            // Check if column number is even (Alternate)
            if ($col % 2 == 0) {
                echo "<td>*</td>";
            } else {
                echo "<td></td>"; // Empty cell
            }
            
        }

        echo "</tr>";
    }
    ?>
</table>

</body>
</html>