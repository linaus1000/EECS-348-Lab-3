<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $size = $_POST["size"];
    echo "<h2>{$size} x {$size} Multiplication Table</h2><br><br>";
    echo "<table>";
    echo "<tr><td></td>";
    for ($i = 1; $i <= $size; $i++) {
        echo "<td>$i</td>";
    }
    echo "</tr>";
    for ($i = 1; $i <= $size; $i++) {
        echo "<tr>";
        echo "<td>$i</td>";
        for ($j = 1; $j <= $size; $j++) {
            $product = $i * $j;
            echo "<td>$product</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>