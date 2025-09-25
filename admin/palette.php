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

$user_id = 1; // assume single admin user

// =====================
// Handle Set Active Palette
// =====================
if (isset($_GET["set_active"])) {
    $palette_id = (int)$_GET["set_active"];
    $stmt = $pdo->prepare("SELECT id FROM palettes WHERE id = ?");
    $stmt->execute([$palette_id]);
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("SELECT id FROM user_palette WHERE user_id = ?");
        $stmt->execute([$user_id]);
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare("UPDATE user_palette SET palette_id = ? WHERE user_id = ?");
            $stmt->execute([$palette_id, $user_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO user_palette (user_id, palette_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $palette_id]);
        }
        header("Location: palette.php?active_set=1");
        exit;
    }
}

// =====================
// Handle Add Palette (manual)
// =====================
if (isset($_POST["add_palette"])) {
    $name = $_POST["name"];
    $description = $_POST["description"];

    $stmt = $pdo->prepare("INSERT INTO palettes (name, description) VALUES (?, ?)");
    $stmt->execute([$name, $description]);
    $palette_id = $pdo->lastInsertId();

    foreach ($_POST["role"] as $i => $role) {
        $color = $_POST["color"][$i];
        if (!empty($role) && !empty($color)) {
            $stmt = $pdo->prepare("INSERT INTO palette_colors (palette_id, role, color_hex) VALUES (?, ?, ?)");
            $stmt->execute([$palette_id, $role, strtoupper($color)]);
        }
    }
    header("Location: palette.php?added=1");
    exit;
}

// =====================
// Utility Functions
// =====================
function rgb2hex($r, $g, $b) {
    return sprintf("#%02x%02x%02x", $r, $g, $b);
}
function brightness($hex) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    return ($r * 299 + $g * 587 + $b * 114) / 1000;
}
function luminance($hex) {
    $hex = str_replace('#', '', $hex);
    $rgb = [
        hexdec(substr($hex, 0, 2)) / 255,
        hexdec(substr($hex, 2, 2)) / 255,
        hexdec(substr($hex, 4, 2)) / 255
    ];
    foreach ($rgb as &$v) {
        $v = ($v <= 0.03928) ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
    }
    return 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
}
function contrastRatio($hex1, $hex2) {
    $l1 = luminance($hex1) + 0.05;
    $l2 = luminance($hex2) + 0.05;
    return ($l1 > $l2) ? $l1 / $l2 : $l2 / $l1;
}

// Extract top N colors from image
function extractColors($file, $num = 5) {
    $img = @imagecreatefromstring(file_get_contents($file));
    if (!$img) return [];

    $thumb = imagecreatetruecolor(150, 150);
    $w = imagesx($img); $h = imagesy($img);
    imagecopyresampled($thumb, $img, 0, 0, 0, 0, 150, 150, $w, $h);

    $colors = [];
    for ($y = 0; $y < 150; $y++) {
        for ($x = 0; $x < 150; $x++) {
            $index = imagecolorat($thumb, $x, $y);
            $rgb = imagecolorsforindex($thumb, $index);
            $hex = rgb2hex($rgb['red'], $rgb['green'], $rgb['blue']);
            $colors[$hex] = ($colors[$hex] ?? 0) + 1;
        }
    }
    arsort($colors);
    return array_slice(array_keys($colors), 0, $num);
}

// Auto assign roles
function assignRoles($colors) {
    $roles = [];

    // Background = lightest
    usort($colors, fn($a,$b) => brightness($b) <=> brightness($a));
    $roles['background'] = $colors[0];

    // Text = darkest with enough contrast
    usort($colors, fn($a,$b) => brightness($a) <=> brightness($b));
    foreach ($colors as $c) {
        if (contrastRatio($roles['background'], $c) >= 4.5) {
            $roles['text'] = $c;
            break;
        }
    }
    if (!isset($roles['text'])) {
        $roles['text'] = '#212121';
    }

    // Primary / Secondary / Accent
    $roles['primary'] = $colors[1] ?? '#1976D2';
    $roles['secondary'] = $colors[2] ?? '#1565C0';
    $roles['accent'] = $colors[count($colors)-1] ?? '#FFC107';

    return $roles;
}

// =====================
// Handle Extract Palette from Image
// =====================
$extracted_roles = [];
if (isset($_POST["extract_palette"])) {
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {
        $tmp = $_FILES["image"]["tmp_name"];
        $colors = extractColors($tmp, 5);
        $extracted_roles = assignRoles($colors);
    }
}

// =====================
// Fetch Palettes
// =====================
$stmt = $pdo->query("SELECT * FROM palettes");
$palettes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$palette_colors = [];
foreach ($palettes as $p) {
    $stmt = $pdo->prepare("SELECT role, color_hex FROM palette_colors WHERE palette_id = ?");
    $stmt->execute([$p["id"]]);
    $palette_colors[$p["id"]] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$stmt = $pdo->prepare("SELECT palette_id FROM user_palette WHERE user_id = ?");
$stmt->execute([$user_id]);
$current_palette = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Palettes</title>
    <style>
        .palette-box { display:inline-block; margin:10px; padding:10px; border:1px solid #ccc; border-radius:8px; width:220px; vertical-align:top; }
        .color-swatch { width:30px; height:30px; display:inline-block; margin:2px; border-radius:4px; border:1px solid #999; }
        .active-label { color:green; font-weight:bold; }
        form { margin-top:20px; padding:15px; border:1px solid #ccc; border-radius:8px; background:#f9f9f9; }
    </style>
</head>
<body>
<?php include "sidebar.php"; ?>
<div class="content">
    <h1>Manage Palettes</h1>

    <h2>Available Palettes</h2>
    <?php foreach ($palettes as $p): ?>
        <div class="palette-box">
            <h3><?= htmlspecialchars($p["name"]) ?></h3>
            <p><?= htmlspecialchars($p["description"]) ?></p>
            <div>
                <?php foreach ($palette_colors[$p["id"]] as $c): ?>
                    <div class="color-swatch" title="<?= $c["role"] ?>: <?= $c["color_hex"] ?>" style="background:<?= $c["color_hex"] ?>"></div>
                <?php endforeach; ?>
            </div>
            <?php if ($current_palette == $p["id"]): ?>
                <p class="active-label">Active</p>
            <?php else: ?>
                <a href="palette.php?set_active=<?= $p["id"] ?>">Set Active</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <h2>Extract Palette from Image</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="extract_palette">Extract & Preview</button>
    </form>

    <?php if (!empty($extracted_roles)): ?>
        <h3>Preview Extracted Palette</h3>
        <form method="post">
            <input type="hidden" name="name" value="Auto Palette">
            <input type="hidden" name="description" value="Auto-extracted and role-assigned">
            <?php foreach ($extracted_roles as $role => $hex): ?>
                <div>
                    <input type="text" name="role[]" value="<?= $role ?>" readonly>
                    <input type="text" name="color[]" value="<?= $hex ?>" readonly>
                    <div class="color-swatch" style="background:<?= $hex ?>"></div>
                </div>
            <?php endforeach; ?>
            <button type="submit" name="add_palette">Save Palette</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
