
<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare(
        'INSERT INTO students (matric, name, programme)
         VALUES (?, ?, ?)'
    );

    $stmt->bind_param(
        'sss',
        $_POST['matric'],
        $_POST['name'],
        $_POST['programme']
    );

    $stmt->execute();

    echo 'Student added successfully!';

}

?>

<h2>Add Student</h2>

<form method="post">

    Matric:
    <input name="matric" maxlength="10" required>
    <br><br>

    Name:
    <input name="name" maxlength="100" required>
    <br><br>

    Programme:
    <input name="programme" maxlength="30" required>
    <br><br>

    <button type="submit">Add Student</button>

</form>

