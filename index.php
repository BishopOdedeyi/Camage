<?php
// =======================
// DB CONNECTION
// =======================
$dsn = "mysql:host=localhost;dbname=day1;charset=utf8mb4";
$username = "root";  // change as needed
$password = "";      // change as needed

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// =======================
// FETCH DATA
// =======================
$settings = $pdo->query("SELECT * FROM settings WHERE user_id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$skills   = $pdo->query("SELECT * FROM skills WHERE user_id = 1")->fetchAll(PDO::FETCH_ASSOC);
$projects = $pdo->query("SELECT * FROM portfolio WHERE user_id = 1")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("
    SELECT pc.role, pc.color_hex 
    FROM user_palette up
    JOIN palette_colors pc ON up.palette_id = pc.palette_id
    WHERE up.user_id = 1
");
$stmt->execute();
$palette = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // role => color
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($settings['site_title']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($settings['site_description']) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary: <?= $palette['primary'] ?? '#2196F3' ?>;
            --secondary: <?= $palette['secondary'] ?? '#1976D2' ?>;
            --background: <?= $palette['background'] ?? '#F5F5F5' ?>;
            --text: <?= $palette['text'] ?? '#212121' ?>;
            --accent: <?= $palette['accent'] ?? '#FFC107' ?>;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: var(--secondary);
            padding: 10px;
            z-index: 1000;
        }
        nav a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover { color: var(--accent); }
        header {
            height: 100vh;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: var(--primary) url("<?= htmlspecialchars($settings['hero_banner']) ?>") no-repeat center/cover;
        }
        header h1 { font-size: 3rem; margin: 0; }
        header p { font-size: 1.2rem; }
        section { padding: 60px 20px; max-width: 900px; margin: auto; }
        h2 { color: var(--secondary); text-align: center; margin-bottom: 20px; }
        .skills span {
            display: inline-block;
            background: var(--accent);
            color: #fff;
            padding: 5px 10px;
            margin: 5px;
            border-radius: 5px;
        }
        .portfolio-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            background: #fff;
        }
        .portfolio-item img {
            max-width: 100%;
            border-radius: 5px;
        }
        footer {
            background: var(--secondary);
            color: white;
            text-align: center;
            padding: 20px;
        }
        @media (max-width: 768px) {
            header h1 { font-size: 2rem; }
            section { padding: 30px 15px; }
            .skills span { display: block; margin: 8px 0; }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#portfolio">Portfolio</a>
        <a href="#contact">Contact</a>
    </nav>

    <!-- Hero Section -->
    <header>
        <h1><?= htmlspecialchars($settings['hero_title']) ?></h1>
        <p><?= htmlspecialchars($settings['hero_subtitle']) ?></p>
    </header>

    <!-- About Me -->
    <section id="about">
        <h2>About Me</h2>
        <p><?= $settings['about_me'] ? nl2br(htmlspecialchars($settings['about_me'])) : "No bio added yet." ?></p>
    </section>

    <!-- Skills -->
    <section id="skills">
        <h2>My Skills</h2>
        <div class="skills">
            <?php if ($skills): ?>
                <?php foreach ($skills as $skill): ?>
                    <span><?= htmlspecialchars($skill['skill_name']) ?> (<?= $skill['proficiency'] ?>%)</span>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No skills added yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Portfolio -->
    <section id="portfolio">
        <h2>My Portfolio</h2>
        <?php if ($projects): ?>
            <?php foreach ($projects as $project): ?>
                <div class="portfolio-item">
                    <h3><?= htmlspecialchars($project['project_title']) ?></h3>
                    <?php if ($project['project_image']): ?>
                        <img src="<?= htmlspecialchars($project['project_image']) ?>" alt="<?= htmlspecialchars($project['project_title']) ?>" loading="lazy" width="260" height="200">
                    <?php endif; ?>
                    <p><?= htmlspecialchars($project['project_description']) ?></p>
                    <?php if ($project['project_link']): ?>
                        <a href="<?= htmlspecialchars($project['project_link']) ?>" target="_blank">View Project</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No projects yet. Check back soon!</p>
        <?php endif; ?>
    </section>

    <!-- Contact -->
    <section id="contact">
        <h2>Contact Me</h2>
        <p>Email: <a href="mailto:<?= htmlspecialchars($settings['contact_email']) ?>"><?= htmlspecialchars($settings['contact_email']) ?></a></p>
        <p>Phone: <?= htmlspecialchars($settings['contact_phone']) ?></p>
    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($settings['site_title']) ?></p>
    </footer>
</body>
</html>
