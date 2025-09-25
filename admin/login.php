<?php
    session_start();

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

    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $user = $_POST["username"];
        $pass = $_POST["password"];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account && password_verify($pass, $account["password_hash"])) {
            // success: start session
            $_SESSION["admin_logged_in"] = true;
            $_SESSION["username"] = $account["username"];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        label { display: block; margin: 10px 0 5px; }
        input { width: 100%; padding: 8px; margin-bottom: 15px; }
        button { width: 100%; padding: 10px; background: #2196F3; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1976D2; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <form action="" method="post">
        <h2>Admin Login</h2>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
</body>
</html>
