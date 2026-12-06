<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST["matric"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    try {
        $sql = "INSERT INTO users (matric, name, password, role)
                VALUES (:matric, :name, :password, :role)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":matric" => $matric,
            ":name" => $name,
            ":password" => $password,
            ":role" => $role
        ]);

        $message = "Registration successful!";

    } catch (PDOException $e) {
        $message = "Registration failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
</head>
<body>

    <h2>User Registration</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" action="">

        <label>Matric Number:</label><br>
        <input type="text" name="matric" required><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="Admin">Admin</option>
            <option value="User">User</option>
        </select><br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>