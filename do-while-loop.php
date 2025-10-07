<table border='1'>
    <th>No</th>
    <th>Nama</th>

<?php
$i = 1;

do{
    echo "
        <tr>
            <th>".$i."</th>
            <th>Wildan".$i."</th>
        </th>
    ";
    $i++;
} while ($i<=11);
?>
</table>