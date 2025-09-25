<?php
    session_start();
    if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
        header("Location: login.php");
        exit;
    }

    // DB Connection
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

    // Fetch current settings
    $stmt = $pdo->query("SELECT * FROM settings WHERE user_id = 1 LIMIT 1");
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $site_title = $_POST['site_title'];
        $site_description = $_POST['site_description'];
        $hero_title = $_POST['hero_title'];
        $hero_subtitle = $_POST['hero_subtitle'];
        $about_me = $_POST['about_me'];
        $contact_email = $_POST['contact_email'];
        $contact_phone = $_POST['contact_phone'];

        // Handle banner upload
        $hero_banner = $settings['hero_banner'];
        if (!empty($_FILES['hero_banner']['name'])) {
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            $filename = time() . "_" . basename($_FILES['hero_banner']['name']);
            $target_file = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['hero_banner']['tmp_name'], $target_file)) {
                $hero_banner = "uploads/" . $filename;
            }
        }

        // Update DB
        $stmt = $pdo->prepare("UPDATE settings 
            SET site_title=?, site_description=?, hero_title=?, hero_subtitle=?, about_me=?, contact_email=?, contact_phone=?, hero_banner=? 
            WHERE user_id=1");
        $stmt->execute([$site_title, $site_description, $hero_title, $hero_subtitle, $about_me, $contact_email, $contact_phone, $hero_banner]);

        header("Location: settings.php?success=1");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Site Settings</title>
    <style>
        form { max-width: 600px; margin: auto; display: flex; flex-direction: column; }
        label { margin-top: 15px; font-weight: bold; }
        input, textarea { padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px; background: #2196F3; color: white; border: none; cursor: pointer; }
        button:hover { background: #1976D2; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content">
        <h1>Edit Site Settings</h1>

        <?php if (isset($_GET['success'])): ?>
            <p style="color: green;">Settings updated successfully!</p>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <label>Site Title</label>
            <input type="text" name="site_title" value="<?= htmlspecialchars($settings['site_title']) ?>">

            <label>Site Description (SEO)</label>
            <input type="text" name="site_description" value="<?= htmlspecialchars($settings['site_description']) ?>">

            <label>Hero Title</label>
            <input type="text" name="hero_title" value="<?= htmlspecialchars($settings['hero_title']) ?>">

            <label>Hero Subtitle</label>
            <input type="text" name="hero_subtitle" value="<?= htmlspecialchars($settings['hero_subtitle']) ?>">

            <label>Hero Banner</label>
            <input type="file" name="hero_banner">
            <small>Current: <?= htmlspecialchars($settings['hero_banner']) ?></small>

            <label>About Me</label>
            <textarea name="about_me" rows="5"><?= htmlspecialchars($settings['about_me']) ?></textarea>

            <label>Contact Email</label>
            <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email']) ?>">

            <label>Contact Phone</label>
            <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone']) ?>">

            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
