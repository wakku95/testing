<?php

if(isset($_GET['id']) && !empty($_GET['id'])) {
    require_once 'db.php';

    $id = $_GET['id'];

    $sql = "SELECT * FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        echo "Student not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}
//some comment
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    Update Student form  ddfdf
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>"><br>
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>
        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>
        <label for="course">Course:</label>
        <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br><br>
        <input type="submit" value="Update Student">
    </form>
    hello world
    <h1>Update Student</h1>
</body>
</html>