document.documentElement.classList.add("js");

const themeToggle = document.getElementById("theme-toggle");
const menuToggle = document.getElementById("menu-toggle");
const mainNav = document.getElementById("main-nav");
const root = document.documentElement;

const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
const savedTheme = root.getAttribute("data-theme") || localStorage.getItem("club_theme");

function setTheme(mode) {
  if (mode === "dark") {
    root.setAttribute("data-theme", "dark");
    localStorage.setItem("club_theme", "dark");
    if (themeToggle) {
      themeToggle.setAttribute("aria-pressed", "true");
      themeToggle.setAttribute("aria-label", "تفعيل الوضع الفاتح");
    }
  } else {
    root.setAttribute("data-theme", "light");
    localStorage.setItem("club_theme", "light");
    if (themeToggle) {
      themeToggle.setAttribute("aria-pressed", "false");
      themeToggle.setAttribute("aria-label", "تفعيل الوضع الداكن");
    }
  }
}

setTheme(savedTheme || (prefersDark ? "dark" : "light"));

if (themeToggle) {
  themeToggle.addEventListener("click", () => {
    const isDark = root.getAttribute("data-theme") === "dark";
    setTheme(isDark ? "light" : "dark");
  });
}

function setMenuOpen(open) {
  if (!menuToggle || !mainNav) return;
  mainNav.classList.toggle("open", open);
  menuToggle.setAttribute("aria-expanded", String(open));
}

if (menuToggle && mainNav) {
  menuToggle.addEventListener("click", () => {
    const isOpen = mainNav.classList.contains("open");
    setMenuOpen(!isOpen);
  });

  document.addEventListener("click", (event) => {
    if (!mainNav.classList.contains("open")) return;
    if (event.target.closest("#main-nav, #menu-toggle")) return;
    setMenuOpen(false);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && mainNav.classList.contains("open")) {
      setMenuOpen(false);
      menuToggle.focus();
    }
  });
}

const backToTop = document.createElement("button");
backToTop.type = "button";
backToTop.id = "back-to-top";
backToTop.className = "back-to-top";
backToTop.setAttribute("aria-label", "العودة إلى الأعلى");
backToTop.textContent = "↑";
document.body.appendChild(backToTop);

window.addEventListener("scroll", () => {
  backToTop.classList.toggle("show", window.scrollY > 400);
});

backToTop.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
