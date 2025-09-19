<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add Student</h2>
    <form method="POST">
        <label>Name:</label><input type="text" name="name" required><br>
        <label>Email:</label><input type="email" name="email" required><br>
        <label>Course:</label><input type="text" name="course" required><br>
        <button type="submit" name="submit" class="btn">Add</button>
    </form>

    <?php
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        $sql = "INSERT INTO student (name, email, course) VALUES ('$name','$email','$course')";
        if($conn->query($sql) === TRUE){
            echo "<p class='success'>New student added!</p>";
        } else {
            echo "<p class='error'>Error: ".$conn->error."</p>";
        }
    }
    ?>
    <a href="index.php">Back to list</a>
</body>
</html>
