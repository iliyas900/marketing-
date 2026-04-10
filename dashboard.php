/* ========================================
   GLOBAL STYLES - Blue, Green & Black Theme
   Font size: 20px (modern no. 20)
   No emojis - only Font Awesome icons
   ======================================== */

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
  background-color: #000000;
  color: #eef2ff;
  font-size: 20px;
  line-height: 1.4;
  scroll-behavior: smooth;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
  width: 8px;
}
::-webkit-scrollbar-track {
  background: #0a0f1a;
}
::-webkit-scrollbar-thumb {
  background: #2c7a4d;
  border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
  background: #1e5a3a;
}

/* Container */
.container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 32px;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
  font-weight: 700;
  letter-spacing: -0.02em;
}

h1 {
  font-size: 64px;
  line-height: 1.2;
}

h2 {
  font-size: 48px;
  margin-bottom: 16px;
}

h3 {
  font-size: 28px;
  margin-bottom: 12px;
}

h4 {
  font-size: 24px;
  margin-bottom: 10px;
}

/* Section Styles */
section {
  padding: 80px 0;
  border-bottom: 1px solid rgba(46, 125, 90, 0.25);
}

.section-title {
  font-size: 48px;
  font-weight: 700;
  margin-bottom: 16px;
  background: linear-gradient(125deg, #FFFFFF 30%, #6be2ac 80%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.section-subtitle {
  font-size: 20px;
  color: #97b7a8;
  max-width: 680px;
  margin-bottom: 48px;
}

/* Button Styles */
.btn-primary {
  background: linear-gradient(105deg, #0f6e3f 0%, #1e8b57 100%);
  border: none;
  padding: 12px 28px;
  border-radius: 48px;
  font-weight: 600;
  font-size: 20px;
  color: white;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
}

.btn-primary:hover {
  background: linear-gradient(105deg, #1a7a48 0%, #2ba46a 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 180, 100, 0.3);
}

.btn-outline {
  background: transparent;
  border: 1.5px solid #2c9b6e;
  padding: 10px 24px;
  border-radius: 48px;
  font-weight: 500;
  font-size: 20px;
  color: #c0f0dc;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
}

.btn-outline:hover {
  background: rgba(44, 155, 110, 0.15);
  border-color: #45d48e;
  color: white;
}

/* Card Styles */
.card {
  background: #0a1812;
  border-radius: 32px;
  padding: 32px 24px;
  border: 1px solid #1c4e3a;
  transition: all 0.2s ease;
}

.card:hover {
  border-color: #33b57a;
  transform: translateY(-5px);
  background: #0c2119;
}

.card-icon {
  font-size: 48px;
  color: #36d98f;
  margin-bottom: 20px;
}

.card p {
  color: #b9d6ca;
  font-size: 18px;
}

/* Grid Layouts */
.grid-2cols {
  display: flex;
  flex-wrap: wrap;
  gap: 48px;
  align-items: center;
}

.grid-3cols {
  display: flex;
  flex-wrap: wrap;
  gap: 32px;
  justify-content: center;
}

.grid-4cols {
  display: flex;
  flex-wrap: wrap;
  gap: 32px;
  justify-content: center;
}

.grid-item {
  flex: 1;
  min-width: 250px;
}

/* Navbar Styles */
.navbar {
  background: rgba(3, 6, 11, 0.95);
  border-bottom: 1px solid #1e3a2f;
  padding: 18px 0;
  position: sticky;
  top: 0;
  z-index: 100;
  backdrop-filter: blur(10px);
}

.nav-flex {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

.logo-area {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-icon {
  background: #1f8a5c;
  width: 42px;
  height: 42px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
}

.logo-text {
  font-size: 26px;
  font-weight: 700;
  background: linear-gradient(130deg, #b2f0c5, #3bc98a);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.nav-links {
  display: flex;
  gap: 32px;
  align-items: center;
  flex-wrap: wrap;
}

.nav-links a {
  color: #cfecdd;
  text-decoration: none;
  font-weight: 500;
  transition: 0.2s;
}

.nav-links a:hover {
  color: #44e69c;
}

.nav-signin {
  background: #0f6e3f;
  padding: 8px 18px;
  border-radius: 40px;
}

/* Footer Styles */
footer {
  background: #020805;
  padding: 56px 0 32px;
  border-top: 1px solid #194b36;
}

.footer-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 40px;
}

.footer-grid h4 {
  margin-bottom: 16px;
  font-size: 20px;
  color: #5ad496;
}

.footer-grid p {
  margin-bottom: 10px;
  color: #8bbaa6;
  cursor: pointer;
}

.footer-grid p:hover {
  color: #3bc98a;
}

.footer-copyright {
  margin-top: 48px;
  text-align: center;
  font-size: 16px;
  color: #588d74;
}

/* Image Placeholder Styles */
.image-placeholder {
  background: linear-gradient(145deg, #0c3122, #021008);
  border-radius: 48px;
  padding: 20px;
  text-align: center;
  border: 1px solid #2e7d5a;
}

.image-placeholder img {
  max-width: 100%;
  border-radius: 32px;
  display: block;
  margin: 0 auto;
}

/* Responsive */
@media (max-width: 800px) {
  body {
    font-size: 18px;
  }
  .container {
    padding: 0 20px;
  }
  h1 {
    font-size: 44px;
  }
  h2, .section-title {
    font-size: 36px;
  }
  .nav-links {
    gap: 20px;
    margin-top: 15px;
  }
  .nav-flex {
    flex-direction: column;
    gap: 15px;
  }
  section {
    padding: 50px 0;
  }
}