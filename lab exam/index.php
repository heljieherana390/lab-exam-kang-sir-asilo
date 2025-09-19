<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>tudent List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Student List</h2>
    <a href="add.php" class="btn">+ Add New Student</a>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM student");
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn-edit'>Edit</a>
                    <a href='delete.php?id={$row['id']}' class='btn-del' onclick=\"return confirm('Are you sure?')\">Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
