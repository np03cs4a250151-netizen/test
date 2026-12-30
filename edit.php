
<?php
require "connect.php";

// Get student ID
$id = $_GET['id'];

// Update student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $courseID = $_POST['courseID'];

    $stmt = $pdo->prepare(
        "UPDATE exam_students
         SET name = :name, age = :age, courseID = :courseID
         WHERE studentID = :id"
    );

    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':age', $age);
    $stmt->bindValue(':courseID', $courseID);
    $stmt->bindValue(':id', $id);

    $stmt->execute();

    header("Location: index.php");
    exit();
}

// Find student details
$stmt = $pdo->prepare(
    "SELECT * FROM exam_students WHERE studentID = :id"
);

$stmt->bindValue(':id', $id);
$stmt->execute();

$student = $stmt->fetch();

// Get courses
$stmt = $pdo->query("SELECT * FROM exam_courses");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Student</h1>

<form action="" method="POST">

    <label for="name">Name:</label>
    <input type="text" name="name"
    value="<?= htmlspecialchars($student['name']) ?>" required>

    <label for="age">Age:</label>
    <input type="number" name="age"
    value="<?= htmlspecialchars($student['age']) ?>" required>

    <label for="courseID">Course:</label>

    <select name="courseID" id="courseID">

        <?php foreach ($courses as $course): ?>

            <option value="<?= htmlspecialchars($course['courseID']) ?>"
                <?= ($course['courseID'] == $student['courseID']) ? 'selected' : '' ?>>

                <?= htmlspecialchars($course['courseName']) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>
