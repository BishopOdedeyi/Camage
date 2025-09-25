<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="settings.php">Site Settings</a></li>
        <li><a href="skills.php">Manage Skills</a></li>
        <li><a href="portfolio.php">Manage Portfolio</a></li>
        <li><a href="palette.php">Theme & Palette</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<style>
    .sidebar {
        width: 220px;
        height: 100vh;
        background: #222;
        color: #fff;
        position: fixed;
        top: 0; left: 0;
        padding: 20px;
    }
    .sidebar h2 {
        font-size: 1.4rem;
        margin-bottom: 20px;
    }
    .sidebar ul { list-style: none; padding: 0; }
    .sidebar li { margin-bottom: 15px; }
    .sidebar a {
        color: #ddd;
        text-decoration: none;
        display: block;
        padding: 8px;
        border-radius: 5px;
    }
    .sidebar a:hover {
        background: #444;
        color: #fff;
    }
    .content {
        margin-left: 240px;
        padding: 20px;
    }
</style>
