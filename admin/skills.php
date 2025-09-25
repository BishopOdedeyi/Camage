<?php
    session_start();
    if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
        header("Location: login.php");
        exit;
    }

    $dsn = "mysql:host=localhost;dbname=day1;charset=utf8mb4";
    $username = "root";
    $password = "";

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } catch (PDOException $e) {
        die("DB Connection failed: " . $e->getMessage());
    }

    $user_id = 1; // assuming single-user portfolio

    // =====================
    // Handle Add Skill
    // =====================
    if (isset($_POST["add_skill"])) {
        $name = $_POST["skill_name"];
        $proficiency = (int)$_POST["proficiency"];

        $stmt = $pdo->prepare("INSERT INTO skills (user_id, skill_name, proficiency) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $name, $proficiency]);

        header("Location: skills.php?success=1");
        exit;
    }

    // =====================
    // Handle Delete Skill
    // =====================
    if (isset($_GET["delete"])) {
        $id = (int)$_GET["delete"];
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);

        header("Location: skills.php?deleted=1");
        exit;
    }

    // =====================
    // Handle Update Skill
    // =====================
    if (isset($_POST["update_skill"])) {
        $id = (int)$_POST["skill_id"];
        $name = $_POST["skill_name"];
        $proficiency = (int)$_POST["proficiency"];

        $stmt = $pdo->prepare("UPDATE skills SET skill_name = ?, proficiency = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$name, $proficiency, $id, $user_id]);

        header("Location: skills.php?updated=1");
        exit;
    }

    // Fetch all skills
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Skills</title>
    <style>
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        button { padding: 6px 10px; margin-top: 10px; cursor: pointer; }
        .edit-form { background: #f9f9f9; padding: 10px; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <?php include "sidebar.php"; ?>
    <div class="content">
        <h1>Manage Skills</h1>

        <?php if (isset($_GET["success"])): ?>
            <p style="color:green;">Skill added successfully!</p>
        <?php elseif (isset($_GET["deleted"])): ?>
            <p style="color:red;">Skill deleted successfully!</p>
        <?php elseif (isset($_GET["updated"])): ?>
            <p style="color:blue;">Skill updated successfully!</p>
        <?php endif; ?>

        <!-- Add Skill -->
        <h2>Add New Skill</h2>
        <form method="post">
            <label>Skill Name</label>
            <input type="text" name="skill_name" required>
            <label>Proficiency (%)</label>
            <input type="number" name="proficiency" min="0" max="100" required>
            <button type="submit" name="add_skill">Add Skill</button>
        </form>

        <!-- Skills Table -->
        <h2>Existing Skills</h2>
        <?php if ($skills): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Skill</th>
                    <th>Proficiency</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><?= $skill["id"] ?></td>
                        <td><?= htmlspecialchars($skill["skill_name"]) ?></td>
                        <td><?= $skill["proficiency"] ?>%</td>
                        <td>
                            <!-- Delete -->
                            <a href="skills.php?delete=<?= $skill["id"] ?>" onclick="return confirm('Delete this skill?')">Delete</a>

                            <!-- Edit -->
                            <details>
                                <summary>Edit</summary>
                                <form method="post" class="edit-form">
                                    <input type="hidden" name="skill_id" value="<?= $skill["id"] ?>">
                                    <label>Skill Name</label>
                                    <input type="text" name="skill_name" value="<?= htmlspecialchars($skill["skill_name"]) ?>" required>
                                    <label>Proficiency (%)</label>
                                    <input type="number" name="proficiency" min="0" max="100" value="<?= $skill["proficiency"] ?>" required>
                                    <button type="submit" name="update_skill">Update</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No skills added yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
