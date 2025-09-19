<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Student</h2>
    <?php
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM student WHERE id=$id");
    $row = $result->fetch_assoc();
    ?>
    <form method="POST">
        <label>Name:</label><input type="text" name="name" value="<?= $row['name']; ?>" required><br>
        <label>Email:</label><input type="email" name="email" value="<?= $row['email']; ?>" required><br>
        <label>Course:</label><input type="text" name="course" value="<?= $row['course']; ?>" required><br>
        <button type="submit" name="update" class="btn">Update</button>
    </form>

    <?php
    if(isset($_POST['update'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        $sql = "UPDATE student SET name='$name', email='$email', course='$course' WHERE id=$id";
        if($conn->query($sql) === TRUE){
            echo "<p class='success'>Record updated!</p>";
        } else {
            echo "<p class='error'>Error: ".$conn->error."</p>";
        }
    }
    ?>
    <a href="index.php">Back to list</a>
</body>
</html>
