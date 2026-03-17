# Portfolio Website

This is my personal portfolio website built with **PHP, SASS, and JavaScript**, using **Laragon** for the local PHP server and **BrowserSync** for live reload. The project is structured for maintainability and professional workflow.

---

## 📁 Folder Structure

portfolio/
├─ public/             # Publicly accessible files (web root)
│   ├─ index.php        # Main page
│   ├─ css/             # Compiled CSS from SCSS
│   │    └─ main.css
│   ├─ js/              # JavaScript files
│   │    └─ main.js
│   └─ images/          # Image assets
│
├─ src/                # Source files (not directly served to browser)
│   └─ scss/           # SASS source files
│        └─ main.scss
│
├─ includes/           # PHP includes (header, footer, etc.)
│   ├─ header.php
│   └─ footer.php
│
├─ node_modules/       # NPM dependencies
├─ package.json        # NPM project configuration
├─ package-lock.json   # NPM lockfile
└─ README.md           # Project documentation (this file)

---

## ⚡ Development Setup

1. Install dependencies:

npm install

2. Start the development environment:

npm run dev

This will:

- Compile SASS from src/scss/ → public/css/
- Start BrowserSync at: http://localhost:3000/portfolio/public
- Watch for changes in .php, .css, and .js files and auto-reload

3. Open your browser at the URL above to see the site live.

---

## ✏️ Editing Files

- **PHP pages:** Put them in public/. Example: public/about.php  
- **CSS:** Edit SCSS in src/scss/, it will compile automatically to public/css/main.css  
- **JS:** Edit JS in public/js/ (or later move to src/js/ with a build step)  
- **Includes:** Put reusable PHP code in includes/ and include in pages like:

<?php include '../includes/header.php'; ?>

---

## 🛠 Deployment Notes

- Only the contents of public/ need to be uploaded to your server  
- src/ and node_modules/ are **development-only**  
- Ensure your server has **PHP installed** to run the pages  
- All relative paths to CSS and JS should be from public/  

---

## 📌 Tips

- Keep public/ as the browser-facing folder; everything else is for development  
- Use BrowserSync for fast feedback when editing SCSS, JS, or PHP  
- Later, a build step can be added to automatically copy JS from src/js/ → public/js/  

---

## 🖼 Optional Visual Map

src/scss/main.scss  ---->  public/css/main.css  ---> Browser  
src/js/main.js  ---->  (optional build step) ---> public/js/main.js  ---> Browser  
public/*.php  ---------------------------------> Browser  
includes/*.php  -----------------------------> Included by PHP pages  

---

**This README ensures your project is clean, professional, and easy to maintain.**