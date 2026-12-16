# 🛢️ WellDatabase — Landing Page

A modern, responsive landing page for **WellDatabase**, built with **HTML5**, **CSS3**, **PHP**, and **jQuery / Slick Slider**. Designed for oil & gas teams to explore well data, analytics, and connected workflows.

🌐 **Live Demo:** [http://welldatabase-html.infinityfree.me](http://welldatabase-html.infinityfree.me)

---

## ✨ Features

- 📱 **Responsive Navigation & Mobile Drawer** — Sticky header with dropdown submenus, outside-click-to-close, and body scroll locking (`no-scroll`).
- 🎯 **Interactive Key Feature Accordion** — Smooth CSS Grid accordion transitions with dynamic preview image switching.
- 💬 **Testimonials Carousel** — Slick-powered card slider with a custom animated horizontal progress-bar pagination.
- 🏢 **Partner Logo Marquee** — Continuous, smooth-scrolling client logo strip.
- ♿ **Accessibility (a11y) Optimized** — Semantic `<main>` landmark, `aria-label` / `aria-expanded` attributes on interactive controls, and valid ARIA/list structures.
- 🎨 **Clean CSS Architecture** — Centralized `:root` CSS variables for colors, typography, shadows, and transitions.

---

## 🛠️ Tech Stack

- 🐘 **PHP** — Modular templates (`include/head.php`, `include/header.php`, `include/footer.php`)
- 🧱 **HTML5** — Semantic, accessible markup
- 🎨 **CSS3** — Custom properties (`:root`), Flexbox, CSS Grid, and responsive media queries
- ⚡ **jQuery & Slick Slider** — Interactive UI components and carousels
- ✨ **AOS (Animate On Scroll)** — Smooth scroll-triggered animations

---

## 📁 Project Structure

```text
WellDatabase/
├── 📂 assets/
│   ├── 📂 css/
│   │   ├── 🎨 style.css        # Main stylesheet with :root variables
│   │   └── 📱 media.css        # Responsive breakpoints
│   ├── 📂 images/              # Logos, icons, and section graphics
│   └── 📂 js/
│       └── ⚙️ setting.js       # Menu, accordion, and Slick slider logic
├── 📂 include/
│   ├── 🧠 head.php             # Meta tags and stylesheet links
│   ├── 🧭 header.php           # Top navigation and mobile toggle
│   └── 🦶 footer.php           # Footer links, social icons, and contact info
└── 📄 index.php                # Main landing page
```

---

## 🚀 Getting Started

1. **Clone the repository**
   ```bash
   git clone https://github.com/rohilshah14/welldatabse-html-project.git
   ```
2. **Run locally**
   - Place the folder inside your local PHP server directory (e.g., `htdocs` in XAMPP).
   - Start Apache and open `http://localhost/WellDatabase/` in your browser.
