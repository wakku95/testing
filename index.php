<?php

require_once 'db.php';

$sql = "SELECT * FROM students";
$stmt = $conn->prepare($sql);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <button><a href="auth/signup.php">Sign Up</a></button>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo $student['id']; ?></td>
                <td><?php echo $student['name']; ?></td>
                <td><?php echo $student['email']; ?></td>
                <td><?php echo $student['course']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $student['id']; ?>">Edit</a>
                    <a href="delete.php?id=<?php echo $student['id']; ?>"
                       onclick="return confirm('Do you want to delete this student?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <footer>this is a footer</footer>
</body>
</html>