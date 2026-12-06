<?php
require_once "db.php";

// Delete user
if (isset($_POST["delete"])) {
    $matric = $_POST["matric"];

    $sql = "DELETE FROM users WHERE matric = :matric";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":matric" => $matric]);

    header("Location: user.php");
    exit();
}

// Display users
$sql = "SELECT matric, name, role FROM users";
$stmt = $conn->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
</head>
<body>

<h2>User List</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?php echo htmlspecialchars($user["matric"]); ?></td>
        <td><?php echo htmlspecialchars($user["name"]); ?></td>
        <td><?php echo htmlspecialchars($user["role"]); ?></td>

        <td>
            <a href="update.php?matric=<?php echo urlencode($user['matric']); ?>">Update</a>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="matric"
                    value="<?php echo htmlspecialchars($user['matric']); ?>">

                <button type="submit" name="delete"
                    onclick="return confirm('Are you sure you want to delete this user?');">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
