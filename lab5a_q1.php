
<!DOCTYPE html>
<html>
<body>

<?php
$name = "Ali Ahmad";
$matric = "CI260001";
$programme = "BIT";
$year = "Year 2";
?>

<h2>Student Information</h2>

<table border="1">
    <tr>
        <td>Name</td>
        <td><?= $name ?></td>
    </tr>
    <tr>
        <td>Matric Number</td>
        <td><?= $matric ?></td>
    </tr>
    <tr>
        <td>Programme</td>
        <td><?= $programme ?></td>
    </tr>
    <tr>
        <td>Year of Study</td>
        <td><?= $year ?></td>
    </tr>
</table>

</body>
</html>
