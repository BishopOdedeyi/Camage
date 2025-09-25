# 🎨 Camage (Experimental)

A lightweight CMS-style portfolio/website system with a twist instead of just picking pre-made themes like in WordPress, this project **extracts color palettes directly from your images** and builds styles around them.

Think of it as a portfolio CMS where your own photos define your color story. It’s not perfect (yet), but it’s a fresh approach compared to conventional CMS platforms.

---

## ✨ Features

* **Image → Color Palette Extraction**
  Upload an image, and the system automatically detects dominant colors and builds a palette.
* **Manual + Auto Palettes**
  Add your own palettes by hand, or let the system generate one for you.
* **Harmony Detection (Experimental)**
  Detects simple harmony types (Analogous, Complementary, Triadic, etc.) for extracted palettes.
* **Basic CMS Setup**
  A simple PHP/MySQL setup, no heavy frameworks required.
* **Free & Open Source**
  You can use, modify, and improve it.

---

## 🚀 Why It’s Different From WordPress

* WordPress and most CMS platforms give you pre-made templates and color settings.
* **This project tries to make colors dynamic**, influenced by your content (images).
* It’s experimental results aren’t as polished as tools like Coolors, but the **idea is to make your portfolio “self-styled” by your own media**.

---

## ⚙️ Setup Instructions

### 1. Install XAMPP

Follow the official XAMPP installation guide:
👉 [Download & Setup XAMPP](https://www.apachefriends.org/index.html)

### 2. Install Composer (Optional, for PHP package management)

👉 [Install Composer](https://getcomposer.org/download/)

### 3. Database Setup

* Start Apache & MySQL in XAMPP.
* Create a new database (default in code is `day1`).
* Import database.sql.

### 4. Run the Project

* Place the project folder inside `htdocs` (e.g. `C:\xampp\htdocs\camage`).
* Visit in your browser:

  ```
  http://localhost/camage/
  ```

That’s it you should see the dashboard and palette manager.

---

## 🤝 Contributing

This project was built in about **24 hours** ⏱️, so it’s far from perfect:

* **CSS/Styling is minimal.** I rushed the UI just to get functionality working. If you’re good at frontend, please help polish it.
* **Palette logic can be smarter.** Right now, the extraction + harmony detection is basic. If you know color theory, AI, or clever algorithms, contributions are welcome!
* **Feature ideas welcome.** The end goal is a CMS that styles itself from user images, but there’s lots of room for innovation.

---

## 💡 Project Status

* ✅ Works (extracts colors, builds palettes, stores them, sets active palette).
* ⚠️ Not perfect needs improvements in:

  * Color harmony detection
  * Automatic theme application
  * UI/UX

---

## 📜 License

This project is **free and open source**. Use it, modify it, share it.

---

🔥 If you have ideas on **making palette extraction more like Coolors**, or ways to match colors better, your contributions are especially needed.
