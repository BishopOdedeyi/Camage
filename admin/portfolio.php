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

    $user_id = 1;

    // =====================
    // Handle Add Project
    // =====================
    if (isset($_POST["add_project"])) {
        $title = $_POST["project_title"];
        $desc  = $_POST["project_description"];
        $link  = $_POST["project_link"];

        $image = null;
        if (!empty($_FILES["project_image"]["name"])) {
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            $filename = time() . "_" . basename($_FILES["project_image"]["name"]);
            $target_file = $upload_dir . $filename;
            if (move_uploaded_file($_FILES["project_image"]["tmp_name"], $target_file)) {
                $image = "uploads/" . $filename;
            }
        }

        $stmt = $pdo->prepare("INSERT INTO portfolio (user_id, project_title, project_description, project_image, project_link) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $desc, $image, $link]);

        header("Location: portfolio.php?success=1");
        exit;
    }

    // =====================
    // Handle Delete Project
    // =====================
    if (isset($_GET["delete"])) {
        $id = (int)$_GET["delete"];
        $stmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);

        header("Location: portfolio.php?deleted=1");
        exit;
    }

    // =====================
    // Handle Update Project
    // =====================
    if (isset($_POST["update_project"])) {
        $id    = (int)$_POST["project_id"];
        $title = $_POST["project_title"];
        $desc  = $_POST["project_description"];
        $link  = $_POST["project_link"];

        // fetch current
        $stmt = $pdo->prepare("SELECT project_image FROM portfolio WHERE id=? AND user_id=?");
        $stmt->execute([$id, $user_id]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);
        $image = $project["project_image"];

        if (!empty($_FILES["project_image"]["name"])) {
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            $filename = time() . "_" . basename($_FILES["project_image"]["name"]);
            $target_file = $upload_dir . $filename;
            if (move_uploaded_file($_FILES["project_image"]["tmp_name"], $target_file)) {
                $image = "uploads/" . $filename;
            }
        }

        $stmt = $pdo->prepare("UPDATE portfolio SET project_title=?, project_description=?, project_link=?, project_image=? WHERE id=? AND user_id=?");
        $stmt->execute([$title, $desc, $link, $image, $id, $user_id]);

        header("Location: portfolio.php?updated=1");
        exit;
    }

    // Fetch projects
    $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Portfolio</title>
    <style>
        form { margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], textarea { width: 100%; padding: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; vertical-align: top; }
        img { max-width: 100px; height: auto; display: block; }
        button { padding: 6px 10px; margin-top: 10px; cursor: pointer; }
        .edit-form { background: #f9f9f9; padding: 10px; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <?php include "sidebar.php"; ?>
    <div class="content">
        <h1>Manage Portfolio</h1>

        <?php if (isset($_GET["success"])): ?>
            <p style="color:green;">Project added successfully!</p>
        <?php elseif (isset($_GET["deleted"])): ?>
            <p style="color:red;">Project deleted successfully!</p>
        <?php elseif (isset($_GET["updated"])): ?>
            <p style="color:blue;">Project updated successfully!</p>
        <?php endif; ?>

        <!-- Add Project -->
        <h2>Add New Project</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Project Title</label>
            <input type="text" name="project_title" required>
            <label>Description</label>
            <textarea name="project_description" rows="4"></textarea>
            <label>Project Image</label>
            <input type="file" name="project_image">
            <label>Project Link</label>
            <input type="text" name="project_link">
            <button type="submit" name="add_project">Add Project</button>
        </form>

        <!-- List Projects -->
        <h2>Existing Projects</h2>
        <?php if ($projects): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Link</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($projects as $proj): ?>
                    <tr>
                        <td><?= $proj["id"] ?></td>
                        <td>
                            <?php if ($proj["project_image"]): ?>
                                <img src="../<?= htmlspecialchars($proj["project_image"]) ?>" alt="">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($proj["project_title"]) ?></td>
                        <td><?= nl2br(htmlspecialchars($proj["project_description"])) ?></td>
                        <td>
                            <?php if ($proj["project_link"]): ?>
                                <a href="<?= htmlspecialchars($proj["project_link"]) ?>" target="_blank">View</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Delete -->
                            <a href="portfolio.php?delete=<?= $proj["id"] ?>" onclick="return confirm('Delete this project?')">Delete</a>

                            <!-- Edit -->
                            <details>
                                <summary>Edit</summary>
                                <form method="post" enctype="multipart/form-data" class="edit-form">
                                    <input type="hidden" name="project_id" value="<?= $proj["id"] ?>">
                                    <label>Title</label>
                                    <input type="text" name="project_title" value="<?= htmlspecialchars($proj["project_title"]) ?>" required>
                                    <label>Description</label>
                                    <textarea name="project_description" rows="4"><?= htmlspecialchars($proj["project_description"]) ?></textarea>
                                    <label>Project Image</label>
                                    <input type="file" name="project_image">
                                    <?php if ($proj["project_image"]): ?>
                                        <small>Current: <?= htmlspecialchars($proj["project_image"]) ?></small>
                                    <?php endif; ?>
                                    <label>Project Link</label>
                                    <input type="text" name="project_link" value="<?= htmlspecialchars($proj["project_link"]) ?>">
                                    <button type="submit" name="update_project">Update</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No projects added yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
