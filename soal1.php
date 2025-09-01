<?php

$jml = $_GET['jml'];
// border style collapse
echo "<table border=1 style='border-collapse: collapse;'>\n";
for ($a = $jml; $a > 0; $a--)
{
    // calculate total
    $total = $a * ($a + 1) / 2;
    echo "<tr><td colspan='$jml'>TOTAL: $total</td></tr>\n";
    
    echo "<tr>\n";
    if ($a == 1) {
        // merge last column
        echo "<td colspan='$jml'>1</td>";
    } else {
        for ($b = $a; $b > 0; $b--)
        {
            echo "<td>$b</td>";
        }
    }
    echo "</tr>\n";
}
echo "</table>";

?>