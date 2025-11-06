<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['create'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
    if ($conn->query($sql) === TRUE) {
        echo "<div>New record created successfully!</div>";
    } else {
        echo "<div>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        echo "<div>Record updated successfully!</div>";
    } else {
        echo "<div>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM users WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        echo "<div>Record deleted successfully!</div>";
    } else {
        echo "<div>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD Example</title>
</head>
<body>

    <div>
        <h1>PHP CRUD Example</h1>

        <h2>Create New User</h2>
        <form method="POST">
            <div>
                <input type="text" name="name" placeholder="Enter Name" required>
            </div>
            <div>
                <input type="email" name="email" placeholder="Enter Email" required>
            </div>
            <button type="submit" name="create">Create User</button>
        </form>

        <hr>

        <h2>Users List</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['id']."</td>
                            <td>".$row['name']."</td>
                            <td>".$row['email']."</td>
                            <td>
                                <form method='POST' style='display:inline'>
                                    <input type='hidden' name='id' value='".$row['id']."'>
                                    <input type='text' name='name' value='".$row['name']."' required>
                                    <input type='email' name='email' value='".$row['email']."' required>
                                    <button type='submit' name='update'>Update</button>
                                </form>

                                <form method='POST' style='display:inline'>
                                    <input type='hidden' name='id' value='".$row['id']."'>
                                    <button type='submit' name='delete'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No records found</td></tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>

<?php
$conn->close();
?>
