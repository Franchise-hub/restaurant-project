(function () {
  "use strict";

  /* ---------- Settings: change these to your real details ---------- */
  var WHATSAPP_NUMBER = (window.SITE_CONFIG && window.SITE_CONFIG.whatsappNumber) || "2349012786222"; // configured in config.php

  var waBase = "https://wa.me/" + WHATSAPP_NUMBER;

  /* Point every WhatsApp link at the number above */
  document.querySelectorAll("a[data-wa]").forEach(function (a) {
    var url = a.getAttribute("href") || "";
    var q = url.indexOf("?");
    a.setAttribute("href", waBase + (q > -1 ? url.slice(q) : ""));
  });
  document.querySelectorAll("a[data-wa-item]").forEach(function (a) {
    var msg = "Hello Scintillicious, I'd like to order: " + a.getAttribute("data-wa-item");
    a.setAttribute("href", waBase + "?text=" + encodeURIComponent(msg));
  });

  /* ---------- Images that fail to load fall back to a branded block ---------- */
  document.querySelectorAll(".img-wrap img").forEach(function (img) {
    img.addEventListener("error", function () {
      img.parentElement.classList.add("noimg");
      img.style.display = "none";
    });
  });

  /* ---------- Footer year ---------- */
  document.getElementById("year").textContent = new Date().getFullYear();

  /* ---------- Header shadow on scroll ---------- */
  var header = document.querySelector(".site-header");
  function onScroll() { header.classList.toggle("scrolled", window.scrollY > 10); }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile menu ---------- */
  var toggle = document.getElementById("menuToggle");
  var nav = document.getElementById("nav");
  function setMenu(open) {
    nav.classList.toggle("open", open);
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
  }
  toggle.addEventListener("click", function () {
    setMenu(toggle.getAttribute("aria-expanded") !== "true");
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && nav.classList.contains("open")) { setMenu(false); toggle.focus(); }
  });
  window.addEventListener("resize", function () { if (window.innerWidth > 860) setMenu(false); });

  /* ---------- Smooth scroll ---------- */
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener("click", function (e) {
      var id = link.getAttribute("href");
      if (id.length < 2) return;
      var target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      setMenu(false);
      target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
      history.replaceState(null, "", id);
    });
  });
  var logo = document.querySelector(".logo");
  logo.addEventListener("click", function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
  });

  /* ---------- Hero sparkles ---------- */
  var field = document.getElementById("sparkles");
  for (var i = 0; i < 16; i++) {
    var s = document.createElement("span");
    s.className = "sparkle";
    s.style.left = (Math.random() * 100) + "%";
    s.style.top = (Math.random() * 100) + "%";
    s.style.setProperty("--s", (8 + Math.random() * 16).toFixed(0) + "px");
    s.style.setProperty("--d", (3 + Math.random() * 3).toFixed(1) + "s");
    s.style.setProperty("--delay", (Math.random() * 4).toFixed(1) + "s");
    field.appendChild(s);
  }

  /* ---------- Menu filter ---------- */
  var filters = document.querySelectorAll(".filter");
  var dishes = document.querySelectorAll(".dish");
  filters.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var cat = btn.getAttribute("data-filter");
      filters.forEach(function (b) { b.setAttribute("aria-pressed", String(b === btn)); });
      dishes.forEach(function (d) {
        d.hidden = !(cat === "all" || d.getAttribute("data-cat") === cat);
      });
    });
  });

  /* ---------- Lightbox ---------- */
  var lb = document.getElementById("lightbox");
  var lbImg = document.getElementById("lbImg");
  var lbCap = document.getElementById("lbCap");
  var lastFocus = null;
  var current = 0;

  function visibleDishes() {
    return Array.prototype.filter.call(dishes, function (d) { return !d.hidden; });
  }
  function showDish(index) {
    var list = visibleDishes();
    if (!list.length) return;
    current = (index + list.length) % list.length;
    var d = list[current];
    var img = d.querySelector("img");
    lbImg.src = img.src.replace(/w=\d+/, "w=1400");
    lbImg.alt = img.alt;
    lbCap.innerHTML = "";
    lbCap.appendChild(document.createTextNode(d.querySelector("h3").textContent));
    var price = document.createElement("span");
    price.textContent = d.querySelector(".price").textContent;
    lbCap.appendChild(price);
  }
  function openLightbox(dish) {
    lastFocus = document.activeElement;
    showDish(visibleDishes().indexOf(dish));
    lb.classList.add("open");
    document.body.style.overflow = "hidden";
    document.getElementById("lbClose").focus();
  }
  function closeLightbox() {
    lb.classList.remove("open");
    document.body.style.overflow = "";
    lbImg.src = "";
    if (lastFocus) lastFocus.focus();
  }
  dishes.forEach(function (d) {
    d.querySelector(".thumb").addEventListener("click", function () { openLightbox(d); });
  });
  document.getElementById("lbClose").addEventListener("click", closeLightbox);
  document.getElementById("lbPrev").addEventListener("click", function () { showDish(current - 1); });
  document.getElementById("lbNext").addEventListener("click", function () { showDish(current + 1); });
  lb.addEventListener("click", function (e) { if (e.target === lb) closeLightbox(); });
  document.addEventListener("keydown", function (e) {
    if (!lb.classList.contains("open")) return;
    if (e.key === "Escape") closeLightbox();
    if (e.key === "ArrowLeft") showDish(current - 1);
    if (e.key === "ArrowRight") showDish(current + 1);
  });

  /* ---------- Contact form validation ---------- */
  var form = document.getElementById("contactForm");

  function setInvalid(input, bad) {
    input.closest(".field").classList.toggle("invalid", bad);
    input.setAttribute("aria-invalid", String(bad));
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    var name = form.elements.name;
    var phone = form.elements.phone;
    var type = form.elements.eventType;
    var message = form.elements.message;

    var phoneClean = phone.value.replace(/[\s\-()]/g, "");
    var checks = [
      { el: name, bad: name.value.trim().length < 2, msg: "Please enter your full name." },
      { el: phone, bad: !/^(\+?234|0)[789][01]\d{8}$/.test(phoneClean), msg: "Please enter a valid Nigerian phone number, for example 08012345678." },
      { el: type, bad: !type.value, msg: "Please choose an event type." },
      { el: message, bad: message.value.trim().length < 10, msg: "Please tell us a little more in your message (at least 10 characters)." }
    ];

    var problems = [];
    var firstBad = null;
    checks.forEach(function (c) {
      setInvalid(c.el, c.bad);
      if (c.bad) { problems.push("• " + c.msg); if (!firstBad) firstBad = c.el; }
    });

    if (problems.length) {
      alert("Please fix the following:\n\n" + problems.join("\n"));
      firstBad.focus();
      return;
    }

    var text =
      "Hello Scintillicious, I'd like a quote.\n" +
      "Name: " + name.value.trim() + "\n" +
      "Phone: " + phone.value.trim() + "\n" +
      "Event: " + type.value + "\n" +
      "Details: " + message.value.trim();

    alert("Thank you, " + name.value.trim().split(" ")[0] + "! We'll now open WhatsApp so you can send your request to us.");
    window.open(waBase + "?text=" + encodeURIComponent(text), "_blank", "noopener");
    form.reset();
    checks.forEach(function (c) { setInvalid(c.el, false); });
  });

  /* Clear a field's error as soon as the person edits it */
  form.querySelectorAll("input, select, textarea").forEach(function (el) {
    el.addEventListener("input", function () { setInvalid(el, false); });
  });
})();
