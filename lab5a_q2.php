
<?php

$students = [
    ['name'=>'Alice', 'program'=>'BIP', 'age'=>21],
    ['name'=>'Bob', 'program'=>'BIS', 'age'=>20],
    ['name'=>'Raju', 'program'=>'BIT', 'age'=>22],
    ['name'=>'Aina', 'program'=>'BIP', 'age'=>21]
];

?>

<h2>Student Records</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Program</th>
    <th>Age</th>
</tr>

<?php foreach ($students as $student) { ?>

<tr>
    <td><?= $student['name'] ?></td>
    <td><?= $student['program'] ?></td>
    <td><?= $student['age'] ?></td>
</tr>

<?php } ?>

</table>

