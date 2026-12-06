<?php
require_once "db.php";

// Get matric number
$matric = $_GET["matric"] ?? "";

// Get existing user information
$sql = "SELECT * FROM users WHERE matric = :matric";
$stmt = $conn->prepare($sql);
$stmt->execute([":matric" => $matric]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found!");
}

// Update user information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $role = $_POST["role"];

    $sql = "UPDATE users SET name = :name, role = :role
            WHERE matric = :matric";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":name" => $name,
        ":role" => $role,
        ":matric" => $matric
    ]);

    header("Location: user.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    <label>Matric:</label><br>
    <input type="text"
           value="<?php echo htmlspecialchars($user['matric']); ?>"
           readonly>
    <br><br>

    <label>Name:</label><br>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>
    <br><br>

    <label>Access Level:</label><br>
    <select name="role">
        <option value="Admin"
            <?php if ($user['role'] == 'Admin') echo 'selected'; ?>>
            Admin
        </option>

        <option value="User"
            <?php if ($user['role'] == 'User') echo 'selected'; ?>>
            User
        </option>
    </select>
    <br><br>

    <button type="submit">Update</button>
    <a href="user.php">Cancel</a>

</form>

</body>
</html>
