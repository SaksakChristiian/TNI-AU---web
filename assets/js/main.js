/* =========================================================
   TNI ANGKATAN UDARA — main.js
   Interaksi ringan tanpa dependency: menu mobile, reveal-on-scroll,
   counter animasi, progress bar, filter, dan validasi form.
   ========================================================= */
(function () {
  "use strict";

  /* ---------- Mobile nav toggle ---------- */
  var navToggle = document.getElementById("navToggle");
  var navMenu   = document.getElementById("navMenu");

  if (navToggle && navMenu) {
    navToggle.addEventListener("click", function () {
      var isOpen = navMenu.classList.toggle("open");
      navToggle.classList.toggle("open", isOpen);
      navToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    // Tutup menu saat salah satu link ditekan (khusus tampilan mobile)
    navMenu.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        navMenu.classList.remove("open");
        navToggle.classList.remove("open");
        navToggle.setAttribute("aria-expanded", "false");
      });
    });
  }

  /* ---------- Progress bar tipis di bawah navbar ---------- */
  var navProgress = document.getElementById("navProgress");
  function updateProgress() {
    if (!navProgress) return;
    var scrollTop = window.scrollY;
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    var pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    navProgress.style.width = pct + "%";
  }
  window.addEventListener("scroll", updateProgress, { passive: true });
  updateProgress();

  /* ---------- Tombol kembali ke atas ---------- */
  var backToTop = document.getElementById("backToTop");
  if (backToTop) {
    window.addEventListener("scroll", function () {
      backToTop.classList.toggle("show", window.scrollY > 480);
    }, { passive: true });
    backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  /* ---------- Reveal on scroll (IntersectionObserver) ---------- */
  var revealEls = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("in-view");
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });

    revealEls.forEach(function (el, i) {
      el.style.setProperty("--i", i % 8);
      io.observe(el);
    });
  } else {
    revealEls.forEach(function (el) { el.classList.add("in-view"); });
  }

  /* ---------- Counter angka statistik ---------- */
  var statNums = document.querySelectorAll(".stat-num[data-count]");
  if (statNums.length) {
    var counted = new WeakSet();
    var counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting && !counted.has(entry.target)) {
          counted.add(entry.target);
          animateCount(entry.target);
        }
      });
    }, { threshold: 0.5 });
    statNums.forEach(function (el) { counterObserver.observe(el); });
  }

  function animateCount(el) {
    var target = parseInt(el.getAttribute("data-count"), 10) || 0;
    var suffixEl = el.querySelector(".suffix");
    var suffixText = suffixEl ? suffixEl.outerHTML : "";
    var duration = 1200;
    var start = null;

    function step(ts) {
      if (!start) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      var current = Math.floor(eased * target);
      el.innerHTML = current + suffixText;
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  /* ---------- Radar blips acak di hero ---------- */
  var radar = document.querySelector(".hero-radar");
  if (radar) {
    for (var b = 0; b < 4; b++) {
      var blip = document.createElement("span");
      blip.className = "radar-blip";
      var angle = Math.random() * 2 * Math.PI;
      var dist = 60 + Math.random() * 240;
      blip.style.left = "calc(50% + " + Math.cos(angle) * dist + "px)";
      blip.style.top = "calc(50% + " + Math.sin(angle) * dist + "px)";
      blip.style.animationDelay = (Math.random() * 2.6) + "s";
      radar.appendChild(blip);
    }
  }

  /* ---------- Filter pill (berita & galeri) ---------- */
  var filterRow = document.querySelector("[data-filter-group]");
  if (filterRow) {
    var pills = filterRow.querySelectorAll(".filter-pill");
    var items = document.querySelectorAll("[data-filter-item]");

    pills.forEach(function (pill) {
      pill.addEventListener("click", function () {
        pills.forEach(function (p) { p.classList.remove("active"); });
        pill.classList.add("active");
        var value = pill.getAttribute("data-filter");

        items.forEach(function (item) {
          var cat = item.getAttribute("data-filter-item");
          var show = value === "semua" || value === cat;
          item.style.display = show ? "" : "none";
          if (show) {
            item.classList.remove("in-view");
            requestAnimationFrame(function () {
              requestAnimationFrame(function () { item.classList.add("in-view"); });
            });
          }
        });
      });
    });
  }

  /* ---------- Validasi ringan form kontak (sisi klien) ---------- */
  var contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      var required = contactForm.querySelectorAll("[required]");
      var valid = true;
      required.forEach(function (field) {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = "#B4233A";
        } else {
          field.style.borderColor = "";
        }
      });
      if (!valid) e.preventDefault();
    });
  }

  /* ---------- Smooth scroll untuk anchor internal ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      var targetId = this.getAttribute("href");
      if (targetId.length > 1) {
        var target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: "smooth", block: "start" });
        }
      }
    });
  });

})();
