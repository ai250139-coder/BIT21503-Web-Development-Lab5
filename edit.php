
<?php

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $conn->prepare(
        'UPDATE students SET name=?, programme=? WHERE matric=?'
    );

    $stmt->bind_param(
        'sss',
        $_POST['name'],
        $_POST['programme'],
        $_POST['matric']
    );

    $stmt->execute();

    header('Location: index.php');
    exit;

}

?>

<h2>Edit Student</h2>

<form method="post">

    Existing matric:
    <input name="matric" required>
    <br><br>

    New name:
    <input name="name" maxlength="100" required>
    <br><br>

    New programme:
    <input name="programme" maxlength="30" required>
    <br><br>

    <button type="submit">Update</button>

</form>

<a href="index.php">Cancel</a>

