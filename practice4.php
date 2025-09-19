<?php
if (isset($_POST['size'])) {
    $size = intval($_POST['size']);

    if ($size > 0) {
        echo "<h1>Multiplication Table (1 to $size)</h1>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";

        // Print the top header row (column indexes)
        echo "<tr><th></th>";
        for ($col = 1; $col <= $size; $col++) {
            echo "<th>$col</th>";
        }
        echo "</tr>";

        // Print each row with the row index and multiplication results
        for ($row = 1; $row <= $size; $row++) {
            echo "<tr>";
            echo "<th>$row</th>"; // Row header (row index)

            for ($col = 1; $col <= $size; $col++) {
                echo "<td>" . ($row * $col) . "</td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Please enter a positive number greater than zero.";
    }
} else {
    echo "Please submit a number to generate the multiplication table.";
}
?>
