<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Scintillicious Sweets N More | Restaurant, Cakes &amp; Event Planning in Lagos</title>
<meta name="description" content="Scintillicious Sweets N More is a Lagos restaurant, bakery and event planner. Cakes, pastries, small chops, food trays and catering for weddings, birthdays and corporate events.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<?php require_once __DIR__ . '/config.php'; ?>
<body>

<!-- ============ HEADER ============ -->
<header class="site-header" id="top">
  <div class="container header-inner">
    <a href="#top" class="logo" aria-label="Scintillicious Sweets N More, home">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0l2.9 8.3L24 12l-9.1 3.7L12 24l-2.9-8.3L0 12l9.1-3.7z"/></svg>
      Scintillicious
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="nav">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav" id="nav" aria-label="Main">
      <ul class="nav-list">
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#why">Why Us</a></li>
        <li><a href="#testimonials">Reviews</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="https://wa.me/2349012786222?text=Hello%20Scintillicious%2C%20I%27d%20like%20to%20place%20an%20order." class="btn btn-burgundy header-cta" data-wa target="_blank" rel="noopener">Order Now</a></li>
      </ul>
    </nav>
  </div>
</header>

<main>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="sparkle-field" id="sparkles" aria-hidden="true"></div>
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="tagline">Every Bite Sparkles, Every Event Shines</p>
      <h1 id="hero-title">We Make Your Events Unforgettable</h1>
      <p class="sub">From showstopping celebration cakes and small chops to full wedding, birthday and corporate catering, Scintillicious Sweets N More brings taste and elegance to every table in Lagos.</p>
      <div class="hero-actions">
        <a href="https://wa.me/2349012786222?text=Hello%20Scintillicious%2C%20I%27d%20like%20to%20place%20an%20order." class="btn btn-gold" data-wa target="_blank" rel="noopener">Order Now</a>
        <a href="#contact" class="btn btn-outline-light">Plan Your Event</a>
      </div>
    </div>

    <div class="hero-art">
      <div class="arch">
        <div class="img-wrap">
          <img src="https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=900&q=80" alt="An elegant celebration cake decorated with fresh berries" fetchpriority="high">
        </div>
      </div>
      <div class="hero-chip">
        <div class="img-wrap" style="width:100%;height:100%">
          <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=500&q=80" alt="A beautifully styled event table" loading="lazy">
        </div>
      </div>
      <div class="hero-badge"><strong>Weddings &middot; Birthdays</strong>Corporate events &amp; more</div>
    </div>
  </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="band" id="about" aria-labelledby="about-title">
  <div class="container about-grid">
    <div class="about-art">
      <div class="about-main img-wrap">
        <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80" alt="Freshly baked pastries on a table" loading="lazy">
      </div>
      <div class="about-sub img-wrap">
        <img src="https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=500&q=80" alt="Glazed doughnuts on a cake stand" loading="lazy">
      </div>
    </div>

    <div class="about-copy">
      <h2 id="about-title">A little sparkle in every kitchen, every celebration</h2>
      <p>Scintillicious Sweets N More started with one oven, one big love for sugar and a belief that every celebration deserves food people talk about for weeks. Today we are a Lagos restaurant, bakery and event team under one roof.</p>
      <p>We bake our cakes and pastries fresh, cook our small chops and party trays from scratch, and plan events down to the last napkin, so you can enjoy your own party.</p>
      <div class="about-stats">
        <div><strong>6</strong><span>Ways we serve you</span></div>
        <div><strong>100%</strong><span>Made fresh daily</span></div>
        <div><strong>Lagos</strong><span>Delivered across the city</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="band band-tint" id="services" aria-labelledby="services-title">
  <div class="container">
    <div class="section-head">
      <hr class="rule">
      <h2 id="services-title">Everything your table needs</h2>
      <p>Order a single cake or hand us the whole event. We cover the sweet, the savoury and the setup.</p>
    </div>

    <div class="services-grid">
      <article class="service">
        <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v3"/><path d="M5 12a7 7 0 0 1 14 0"/><path d="M3 12h18v3a6 6 0 0 1-6 6H9a6 6 0 0 1-6-6z"/><path d="M8 12v2M12 12v3M16 12v2"/></svg></div>
        <h3>Cakes &amp; Pastries</h3>
        <p>Custom celebration cakes, cupcakes, cookies and buttery pastries baked fresh to your flavour and design.</p>
      </article>
      <article class="service">
        <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10"/><path d="M17 21V3c-2.5 1.5-4 4.5-4 8h4"/></svg></div>
        <h3>Restaurant Dining</h3>
        <p>Sit down for freshly cooked Nigerian and continental meals in a warm, elegant setting.</p>
      </article>
      <article class="service">
        <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/><path d="M12 13l1 2 2 .3-1.5 1.4.4 2.1-1.9-1-1.9 1 .4-2.1L9 15.3l2-.3z"/></svg></div>
        <h3>Event Planning</h3>
        <p>Concept, decor, vendors and timeline. We plan weddings, birthdays and corporate events end to end.</p>
      </article>
      <article class="service">
        <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 15h18"/><path d="M5 15a7 7 0 0 1 14 0"/><path d="M12 8V6"/><path d="M10 6h4"/><path d="M4 19h16"/></svg></div>
        <h3>Catering Services</h3>
        <p>Full-service catering with buffet setup, servers and clean-up for crowds of 30 to 1,000 guests.</p>
      </article>
      <article class="service">
        <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="9" r="4"/><circle cx="16.5" cy="9.5" r="3.5"/><circle cx="12" cy="17" r="4"/></svg></div>
        <h3>Small Chops &amp; Finger Foods</h3>
        <p>Puff puff, samosa, spring rolls, peppered snail and more, packed hot and ready to share.</p>
      </article>
      <article class="service">
        <div class="icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="9" width="18" height="10" rx="2"/><path d="M6 9a6 6 0 0 1 12 0"/><path d="M9 14h6"/></svg></div>
        <h3>Food Trays</h3>
        <p>Party jollof, fried rice, grilled chicken, assorted meat and sides in trays sized for your guest list.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ MENU GALLERY ============ -->
<section class="band" id="menu" aria-labelledby="menu-title">
  <div class="container">
    <div class="section-head">
      <hr class="rule">
      <h2 id="menu-title">Our best-loved menu</h2>
      <p>A taste of what leaves our kitchen every day. Tap any photo to see it larger.</p>
    </div>

    <div class="filters" role="group" aria-label="Filter menu">
      <button class="filter" type="button" data-filter="all" aria-pressed="true">All</button>
      <button class="filter" type="button" data-filter="sweet" aria-pressed="false">Cakes &amp; Pastries</button>
      <button class="filter" type="button" data-filter="savoury" aria-pressed="false">Savoury &amp; Trays</button>
    </div>

    <div class="menu-grid" id="menuGrid">
      <article class="dish" data-cat="sweet">
        <button class="thumb" type="button" aria-label="View Chocolate Fudge Cake larger">
          <span class="img-wrap"><img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=80" alt="Rich chocolate celebration cake" loading="lazy"></span>
        </button>
        <div class="dish-body">
          <div class="dish-top"><h3>Chocolate Fudge Cake</h3><span class="price">₦28,000</span></div>
          <p>Three layers of moist chocolate sponge with silky fudge ganache.</p>
          <a class="order-link" href="https://wa.me/2349012786222" data-wa-item="Chocolate Fudge Cake" target="_blank" rel="noopener">Order this</a>
        </div>
      </article>

      <article class="dish" data-cat="sweet">
        <button class="thumb" type="button" aria-label="View Strawberry Cream Cake larger">
          <span class="img-wrap"><img src="https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=900&q=80" alt="Cream cake topped with fresh strawberries" loading="lazy"></span>
        </button>
        <div class="dish-body">
          <div class="dish-top"><h3>Strawberry Cream Cake</h3><span class="price">₦35,000</span></div>
          <p>Vanilla sponge, whipped cream and fresh strawberries. A birthday favourite.</p>
          <a class="order-link" href="https://wa.me/2349012786222" data-wa-item="Strawberry Cream Cake" target="_blank" rel="noopener">Order this</a>
        </div>
      </article>

      <article class="dish" data-cat="sweet">
        <button class="thumb" type="button" aria-label="View Butter Croissant Box larger">
          <span class="img-wrap"><img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80" alt="Golden butter croissants" loading="lazy"></span>
        </button>
        <div class="dish-body">
          <div class="dish-top"><h3>Butter Croissant Box</h3><span class="price">₦15,000</span></div>
          <p>Twelve flaky, golden croissants baked fresh each morning.</p>
          <a class="order-link" href="https://wa.me/2349012786222" data-wa-item="Butter Croissant Box" target="_blank" rel="noopener">Order this</a>
        </div>
      </article>

      <article class="dish" data-cat="savoury">
        <button class="thumb" type="button" aria-label="View Small Chops Platter larger">
          <span class="img-wrap"><img src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=900&q=80" alt="Platter of assorted small chops and finger foods" loading="lazy"></span>
        </button>
        <div class="dish-body">
          <div class="dish-top"><h3>Small Chops Platter</h3><span class="price">₦25,000</span></div>
          <p>Puff puff, samosa, spring rolls, mini sausage rolls and chicken wings for 10 guests.</p>
          <a class="order-link" href="https://wa.me/2349012786222" data-wa-item="Small Chops Platter" target="_blank" rel="noopener">Order this</a>
        </div>
      </article>

      <article class="dish" data-cat="savoury">
        <button class="thumb" type="button" aria-label="View Party Jollof and Chicken Tray larger">
          <span class="img-wrap"><img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80" alt="Plated food with grilled chicken and sides" loading="lazy"></span>
        </button>
        <div class="dish-body">
          <div class="dish-top"><h3>Party Jollof &amp; Chicken Tray</h3><span class="price">₦45,000</span></div>
          <p>Smoky party jollof with grilled chicken and fried plantain, serves 10 to 12.</p>
          <a class="order-link" href="https://wa.me/2349012786222" data-wa-item="Party Jollof & Chicken Tray" target="_blank" rel="noopener">Order this</a>
        </div>
      </article>

      <article class="dish" data-cat="savoury">
        <button class="thumb" type="button" aria-label="View Restaurant Signature Plate larger">
          <span class="img-wrap"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=80" alt="Elegantly plated restaurant dish" loading="lazy"></span>
        </button>
        <div class="dish-body">
          <div class="dish-top"><h3>Restaurant Signature Plate</h3><span class="price">₦8,500</span></div>
          <p>Our chef's daily plate with a protein, rich sauce and two sides.</p>
          <a class="order-link" href="https://wa.me/2349012786222" data-wa-item="Restaurant Signature Plate" target="_blank" rel="noopener">Order this</a>
        </div>
      </article>
    </div>

    <p class="menu-note">Prices are starting prices. Custom cakes and large trays are quoted to your order.</p>
  </div>
</section>

<!-- ============ WHY CHOOSE US ============ -->
<section class="band why" id="why" aria-labelledby="why-title">
  <div class="container">
    <div class="section-head">
      <hr class="rule">
      <h2 id="why-title">Why Lagos celebrates with us</h2>
      <p>Three promises we keep on every order.</p>
    </div>

    <div class="why-grid">
      <div class="why-item">
        <div class="ring"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22c4.4 0 8-3.1 8-7.5C20 9 15 6 12 2 9 6 4 9 4 14.5 4 18.9 7.6 22 12 22z"/><path d="M12 12v5M9.5 14.5h5"/></svg></div>
        <h3>Fresh Daily</h3>
        <p>Nothing sits on a shelf. We bake and cook the day you need it, with quality ingredients.</p>
      </div>
      <div class="why-item">
        <div class="ring"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l3 2"/><path d="M9 2h6"/></svg></div>
        <h3>On-Time Delivery</h3>
        <p>Your cake and trays arrive when promised, so your event never waits on the food.</p>
      </div>
      <div class="why-item">
        <div class="ring"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.5 5.5L20 9.3l-4 4 1 5.7-5-2.8L7 19l1-5.7-4-4 5.5-.8z"/></svg></div>
        <h3>Custom Made</h3>
        <p>Your colours, your theme, your flavours. Every order is shaped around your celebration.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="band" id="testimonials" aria-labelledby="testi-title">
  <div class="container">
    <div class="section-head">
      <hr class="rule">
      <h2 id="testi-title">Kind words from happy tables</h2>
      <p>What clients say after the last slice is gone.</p>
    </div>

    <div class="quotes">
      <figure class="quote">
        <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>Our wedding cake was the talk of the reception, and the small chops finished before the speeches did. Every guest asked who the caterer was.</blockquote>
        <figcaption><strong>Adaeze &amp; Tunde O.</strong>Wedding, Lekki</figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>They delivered 80 food trays to our office on time and still hot. Our team has asked for Scintillicious at every event since.</blockquote>
        <figcaption><strong>Ngozi A.</strong>Corporate lunch, Victoria Island</figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
        <blockquote>I described my daughter's unicorn party in a few lines and the cake looked even better than my idea. Moist, not too sweet, perfect.</blockquote>
        <figcaption><strong>Bimpe K.</strong>Birthday party, Ikeja</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="band band-tint" id="contact" aria-labelledby="contact-title">
  <div class="container contact-grid">
    <div class="contact-info">
      <h2 id="contact-title">Let's plan something delicious</h2>
      <p>Tell us what you're celebrating and we'll reply with ideas and a quote. Prefer to chat? Message us on WhatsApp.</p>

      <ul class="info-list">
        <li>
          <span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
          <div><strong>Visit us</strong><span>Lagos, Nigeria</span></div>
        </li>
        <li>
          <span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span>
          <div><strong>Call or WhatsApp</strong><a href="tel:+2349012786222">+234 9012 7862 22</a></div>
        </li>
        <li>
          <span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
          <div><strong>Opening hours</strong><span>Mon to Sat, 8am to 8pm &middot; Sun, 12pm to 7pm</span></div>
        </li>
      </ul>
    </div>

    <form class="form-card" id="contactForm" novalidate>
      <h3>Request a quote</h3>

      <div class="form-row">
        <div class="field">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name" autocomplete="name" placeholder="Your name">
          <div class="err">Enter your full name.</div>
        </div>
        <div class="field">
          <label for="phone">Phone number</label>
          <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="080 1234 5678">
          <div class="err">Enter a valid Nigerian phone number.</div>
        </div>
      </div>

      <div class="field">
        <label for="eventType">Event type</label>
        <select id="eventType" name="eventType">
          <option value="">Select an event type</option>
          <option>Wedding</option>
          <option>Birthday</option>
          <option>Corporate event</option>
          <option>Cake or pastry order</option>
          <option>Small chops or food trays</option>
          <option>Other</option>
        </select>
        <div class="err">Choose an event type.</div>
      </div>

      <div class="field">
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Date, number of guests, location and anything you have in mind"></textarea>
        <div class="err">Tell us a little more (at least 10 characters).</div>
      </div>

      <button type="submit" class="btn btn-burgundy">Send request</button>
      <p class="form-fine">After you send, we'll open WhatsApp so you can confirm your details with us.</p>
    </form>
  </div>
</section>

</main>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <a href="#top" class="logo">Scintillicious</a>
      <p>Scintillicious Sweets N More. Restaurant, cakes, small chops, food trays and event planning in Lagos, Nigeria.</p>
      <div class="socials" aria-label="Social media">
        <a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg></a>
        <a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/></svg></a>
        <a href="https://tiktok.com/" target="_blank" rel="noopener" aria-label="TikTok"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 3v10.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M16 3c.3 2.2 1.8 3.7 4 4"/></svg></a>
        <a href="https://wa.me/2348000000000" data-wa target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.6-4.9A8.5 8.5 0 1 1 8 19.5z"/><path d="M9 9c0 3 3 6 6 6l1-1.5-2-1-1 .7c-.8-.4-1.600-1.200-2-2l.7-1-1-2z"/></svg></a>
      </div>
    </div>
    <div>
      <h4>Explore</h4>
      <ul class="footer-links">
        <li><a href="#about">About us</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#testimonials">Reviews</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4>Get in touch</h4>
      <ul class="footer-links">
        <li>Lagos,Nigeria</li>
        <li><a href="tel:+2349012786222">+234 9012 786 222</a></li>
        <li>Mon to Sat, 8am to 8pm</li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">&copy; <span id="year">2026</span> Scintillicious Sweets N More. All rights reserved.</div>
</footer>

<!-- Floating WhatsApp -->
<a class="wa-float" href="https://wa.me/2348000000000?text=Hello%20Scintillicious%2C%20I%27d%20like%20to%20make%20an%20enquiry." data-wa target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.04 3C8.84 3 3 8.8 3 15.96c0 2.28.6 4.5 1.74 6.46L3 29l6.76-1.7a13.1 13.1 0 0 0 6.28 1.6C23.2 28.9 29 23.1 29 15.96 29 8.8 23.2 3 16.04 3zm0 23.7c-1.96 0-3.88-.52-5.56-1.5l-.4-.24-4.02 1.02 1.06-3.9-.26-.4a10.6 10.6 0 0 1-1.64-5.7c0-5.9 4.82-10.7 10.82-10.7 5.9 0 10.7 4.8 10.7 10.7s-4.8 10.72-10.7 10.72zm5.9-8c-.32-.16-1.9-.94-2.2-1.04-.3-.1-.5-.16-.72.16-.22.32-.84 1.04-1.02 1.26-.2.2-.38.24-.7.08-1.9-.94-3.14-1.7-4.4-3.84-.34-.58.34-.54.96-1.8.1-.2.06-.4-.02-.56-.08-.16-.72-1.74-1-2.38-.26-.62-.52-.54-.72-.54h-.6c-.2 0-.56.08-.84.4-.3.32-1.12 1.1-1.12 2.68s1.14 3.1 1.3 3.32c.16.2 2.26 3.44 5.46 4.84 2.02.88 2.82.96 3.84.8.62-.1 1.9-.78 2.16-1.52.26-.76.26-1.4.18-1.54-.08-.14-.3-.22-.62-.38z"/></svg>
</a>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Menu photo viewer">
  <button class="lb-btn lb-close" id="lbClose" type="button" aria-label="Close">&times;</button>
  <button class="lb-btn lb-prev" id="lbPrev" type="button" aria-label="Previous photo">&#8249;</button>
  <figure>
    <img id="lbImg" src="" alt="">
    <figcaption id="lbCap"></figcaption>
  </figure>
  <button class="lb-btn lb-next" id="lbNext" type="button" aria-label="Next photo">&#8250;</button>
</div>

<script>window.SITE_CONFIG = <?php echo json_encode(['whatsappNumber' => WHATSAPP_NUMBER], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;</script>
<script src="script.js" defer></script>
</body>
</html>
