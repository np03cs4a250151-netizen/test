
<?php
require "connect.php";

// Insert student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $courseID = $_POST['courseID'];

    $stmt = $pdo->prepare(
        "INSERT INTO exam_students (name, age, courseID)
         VALUES (:name, :age, :courseID)"
    );

    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':age', $age);
    $stmt->bindValue(':courseID', $courseID);

    $stmt->execute();

    header("Location: index.php");
    exit();
}

	// Get courses for dropdown
	$stmt = $pdo->query("SELECT * FROM exam_courses");
	$courses = $stmt->fetchAll();

// Get students using JOIN
$stmt = $pdo->query("
    SELECT exam_students.*, exam_courses.courseName
    FROM exam_students
    JOIN exam_courses
    ON exam_students.courseID = exam_courses.courseID
");

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Students Learning Platform</h1>

<!-- Student Form -->
<form action="" method="POST">

    <label for="name">Name:</label><br>
    <input type="text" id="name" name="name" placeholder="Enter name" required><br>

    <label for="age">Age:</label><br>
    <input type="number" id="age" name="age" placeholder="Enter age" required><br>

    <label for="courseID">Course:</label><br>

    <select name="courseID" id="courseID" required>
        <?php foreach ($courses as $course): ?>
            <option value="<?= htmlspecialchars($course['courseID']) ?>">
                <?= htmlspecialchars($course['courseName']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Submit</button>

</form>

<br>

<!-- Display Students -->
<table>

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $student): ?>

    <tr>
        <td><?= htmlspecialchars($student['studentID']) ?></td>

        <td><?= htmlspecialchars($student['name']) ?></td>

        <td><?= htmlspecialchars($student['age']) ?></td>

        <td><?= htmlspecialchars($student['courseName']) ?></td>

        <td>
            <a href="edit.php?id=<?= htmlspecialchars($student['studentID']) ?>">Edit</a>

            <a href="delete.php?id=<?= htmlspecialchars($student['studentID']) ?>">Delete</a>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

</body>
</html>
