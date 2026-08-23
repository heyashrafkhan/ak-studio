const body = document.body;
const header = document.querySelector("[data-header]");
const navToggle = document.querySelector("[data-nav-toggle]");
const navMenu = document.querySelector("[data-nav-menu]");
const navLinks = navMenu ? navMenu.querySelectorAll('a[href^="#"]') : [];
const homeUrl = body.dataset.homeUrl || `${window.location.origin}/`;
const year = document.querySelector("[data-year]");

const scrollToSavedAnchor = () => {
  try {
    const savedAnchor = sessionStorage.getItem('ak-studio-scroll-target');
    if (savedAnchor) {
      const section = document.querySelector(savedAnchor);
      if (section) {
        section.scrollIntoView({ behavior: 'smooth' });
      }
      sessionStorage.removeItem('ak-studio-scroll-target');
    }
  } catch (err) {
    /* Ignore storage errors */
  }
};

if (!window.location.hash) {
  scrollToSavedAnchor();
}

if (year) {
  year.textContent = String(new Date().getFullYear());
}

if (header) {
  const updateHeader = () => {
    header.classList.toggle("is-scrolled", window.scrollY > 10);
  };

  updateHeader();
  window.addEventListener("scroll", updateHeader, { passive: true });
}

if (navToggle && navMenu) {
  const closeMenu = () => {
    body.classList.remove("nav-open");
    navMenu.classList.remove("is-open");
    navToggle.setAttribute("aria-expanded", "false");
    navToggle.setAttribute("aria-label", "Open menu");
  };

  navToggle.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("is-open");
    body.classList.toggle("nav-open", isOpen);
    navToggle.setAttribute("aria-expanded", String(isOpen));
    navToggle.setAttribute("aria-label", isOpen ? "Close menu" : "Open menu");
  });

  const homePath = new URL(homeUrl, window.location.origin).pathname.replace(/\/$/, '');
  const isHomePage = window.location.pathname.replace(/\/$/, '') === homePath;

  const handleInternalAnchor = (anchor) => {
    const targetId = anchor.getAttribute('href');
    if (targetId && targetId.startsWith('#')) {
      const section = document.querySelector(targetId);
      if (section) {
        section.scrollIntoView({ behavior: 'smooth' });
        return true;
      }
      if (!isHomePage && targetId.length > 1) {
        try {
          sessionStorage.setItem('ak-studio-scroll-target', targetId);
        } catch (err) {
          /* Ignore storage errors */
        }
        window.location.href = `${homeUrl.replace(/\/$/, '')}`;
        return true;
      }
    }
    return false;
  };

  navMenu.addEventListener("click", (event) => {
    const target = event.target instanceof HTMLAnchorElement ? event.target : event.target.closest('a[href^="#"]');
    if (target && handleInternalAnchor(target)) {
      event.preventDefault();
      closeMenu();
    }
  });

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented) {
      return;
    }
    const anchor = event.target instanceof HTMLAnchorElement ? event.target : event.target.closest('a[href^="#"]');
    if (anchor && handleInternalAnchor(anchor)) {
      event.preventDefault();
    }
  });

  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      closeMenu();
    }
  });
}

const revealItems = document.querySelectorAll(".reveal");

if ("IntersectionObserver" in window && revealItems.length) {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.16 }
  );

  revealItems.forEach((item) => observer.observe(item));
} else {
  revealItems.forEach((item) => item.classList.add("is-visible"));
}

// Update rail counter on scroll (only 5 main sections)
const railCount = document.querySelector(".rail-count span:first-child");
const mainSections = ["#home", "#services", "#about", "#process", "#contact"];

if (railCount && "IntersectionObserver" in window) {
  const sectionElements = mainSections.map((id) => document.querySelector(id)).filter(Boolean);
  
  if (sectionElements.length) {
    const sectionObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const sectionIndex = mainSections.findIndex((id) => id === `#${entry.target.getAttribute("id")}`) + 1;
            if (sectionIndex >= 1) {
              railCount.textContent = String(sectionIndex).padStart(2, "0");
            }
          }
        });
      },
      { threshold: 0.4, rootMargin: "-20% 0px -20% 0px" }
    );

    sectionElements.forEach((section) => sectionObserver.observe(section));
  }
}