<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD Example</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h2>User List</h2>
        <a href="add.php" class="btn">➕ Add New User</a>

        <table>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM users");
            while($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['phone']); ?></td>
                <td class="action-links">
                    <a href="edit.php?id=<?= $row['id']; ?>" class="edit">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>" class="delete" onclick="return confirm('Delete this record?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
