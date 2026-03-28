<?php
$pageTitle = 'Pure Vegetarian &amp; Jain Indian Restaurants &ndash; Singapore';
$metaDescription = 'Find 100% pure vegetarian Indian restaurants in Singapore. 37 restaurants across 7 areas - filter by South Indian, North Indian, Jain, Saatvik. Includes MRT directions, opening hours and maps.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<meta name="keywords" content="pure vegetarian restaurants Singapore, Jain restaurants Singapore, South Indian restaurants Singapore, vegetarian Indian food Singapore, no onion garlic Singapore, saatvik restaurants Singapore, Little India restaurants, A2B Singapore, Adyar Ananda Bhavan Singapore, Bikanervala Singapore, Ananda Bhavan Singapore">
<link rel="canonical" href="https://www.indianinsingapore.com/restaurants/pure-veg-jain/">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/restaurants/pure-veg-jain/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Pure Vegetarian &amp; Jain Indian Restaurants &ndash; Singapore">
<meta property="og:description" content="37 fully verified 100% pure vegetarian Indian restaurants across Singapore - with Jain, Saatvik and No Onion-Garlic options clearly marked.">
<meta property="og:image" content="https://indianinsingapore.com/assets/og-restaurants.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Pure vegetarian Indian food in Singapore">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Pure Vegetarian &amp; Jain Indian Restaurants &ndash; Singapore">
<meta name="twitter:description" content="37 verified 100% pure veg Indian restaurants across Singapore. Filter by Jain, Saatvik, South Indian, North Indian.">
<meta name="twitter:image" content="https://indianinsingapore.com/assets/og-restaurants.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "@id": "https://www.indianinsingapore.com/restaurants/pure-veg-jain/",
  "url": "https://www.indianinsingapore.com/restaurants/pure-veg-jain/",
  "name": "Pure Vegetarian & Jain Indian Restaurants - Singapore",
  "description": "37 fully verified 100% pure vegetarian Indian restaurants across Singapore.",
  "inLanguage": "en-SG",
  "isPartOf": { "@type": "WebSite", "url": "https://www.indianinsingapore.com/", "name": "Indian in Singapore" },
  "breadcrumb": {
    "@type": "BreadcrumbList",
    "itemListElement": [
      {"@type":"ListItem","position":1,"name":"Home","item":"https://www.indianinsingapore.com/"},
      {"@type":"ListItem","position":2,"name":"Restaurants","item":"https://www.indianinsingapore.com/restaurants/"},
      {"@type":"ListItem","position":3,"name":"Pure Veg & Jain","item":"https://www.indianinsingapore.com/restaurants/pure-veg-jain/"}
    ]
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Pure Vegetarian & Jain Indian Restaurants in Singapore",
  "numberOfItems": 37,
  "url": "https://www.indianinsingapore.com/restaurants/pure-veg-jain/"
}
</script>

<!-- Fonts: Cormorant Garamond for display headings, Outfit for all UI + body -->
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Leaflet — self-hosted to avoid Cloudflare CDN blocking -->
<link rel="stylesheet" href="/assets/leaflet.min.css">
<script src="/assets/leaflet.min.js"></script>
PAGE_HEAD_META;
$pageStyles = <<<'PAGE_STYLES'
<style>
/* ═══════════════════════════════════════════════
   1. RESET & ROOT VARIABLES (aligned with homepage)
═══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  /* Core palette */
  --saffron:#E8650A; --saffron-dark:#C4530A; --saffron-light:#FFF3EA; --saffron-mid:#FFE0C8;
  --teal:#007C7C; --teal-dark:#005F5F; --teal-light:#E4F4F4;
  --green:#1E7E34; --green-light:#E8F5EC;
  --amber:#D97706; --amber-light:#FFFBEB; --amber-border:#FCD34D;
  --charcoal:#1A1A2E; --charcoal-mid:#2D2D42;
  --white:#FFFFFF; --bg:#FDFAF6; --bg-card:#FFFFFF;
  --text:#1A1A1A; --text-mid:#3D3D3D; --text-light:#5A5A5A; --muted:#909090;
  --border:#E8E4DC; --border-light:#F0ECE4;
  --shadow-sm:0 1px 4px rgba(0,0,0,0.06); --shadow-md:0 4px 18px rgba(0,0,0,0.08); --shadow-lg:0 12px 40px rgba(0,0,0,0.12);
  --radius-sm:8px; --radius-md:14px; --radius-lg:20px;

  /* Category colours (used in footer dots) */
  --cat-settle:#2563EB; --cat-settle-light:#EFF6FF; --cat-settle-border:#BFDBFE;
  --cat-flavours:#E8650A; --cat-flavours-light:#FFF3EA; --cat-flavours-border:#FFD4A8;
  --cat-family:#1E7E34; --cat-family-light:#E8F5EC; --cat-family-border:#BBE0C5;
  --cat-community:#9333EA; --cat-community-light:#F5F3FF; --cat-community-border:#DDD6FE;

  /* Page-specific */
  --green-veg:#2D7A3A;   /* vegetarian brand green used in filter UI */
  --card-radius:12px;    /* restaurant card corner radius */
}

html { scroll-behavior:smooth; scroll-padding-top:200px; }

body {
  font-family:'Outfit',sans-serif;
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
  display:flex;
  flex-direction:column;
  line-height:1.6;
  -webkit-font-smoothing:antialiased;
}

img { max-width:100%; display:block; }

/* ═══════════════════════════════════════════════
   2. TRICOLOR STRIPE
═══════════════════════════════════════════════ */
.top-stripe {
  height:4px;
  background:linear-gradient(90deg,#FF9933 0%,#FF9933 33.33%,#FFFFFF 33.33%,#FFFFFF 66.66%,#138808 66.66%,#138808 100%);
  flex-shrink:0;
}

/* ═══════════════════════════════════════════════
   3. NAV — FULL DROPDOWN (matches homepage exactly)
═══════════════════════════════════════════════ */
.site-nav { position:sticky; top:0; z-index:200; background:rgba(253,250,246,0.95); backdrop-filter:blur(14px); -webkit-backdrop-filter:blur(14px); border-bottom:1px solid var(--border); }
.nav-inner { max-width:1140px; margin:0 auto; padding:0 24px; height:62px; display:flex; align-items:center; justify-content:space-between; gap:8px; position:relative; }

/* Logo */
.nav-logo { text-decoration:none; display:flex; align-items:center; gap:9px; flex-shrink:0; }
.nav-logo-mark { font-size:20px; line-height:1; }
.nav-logo-text { font-family:'Outfit',sans-serif; font-size:14.5px; font-weight:600; color:var(--text); white-space:nowrap; }
.nav-logo-text em { font-style:normal; color:var(--saffron); }

/* Desktop category nav */
.nav-links { display:flex; align-items:center; gap:4px; }

/* Dropdown wrapper */
.nav-dropdown { position:relative; }

/* Category button */
.nav-cat {
  display:inline-flex; align-items:center; gap:7px;
  font-size:15px; font-weight:700; color:var(--text-mid);
  background:none; border:none; padding:9px 16px;
  border-radius:var(--radius-sm); cursor:pointer;
  transition:background 0.18s, color 0.18s;
  white-space:nowrap; font-family:'Outfit',sans-serif; line-height:1;
}
.nav-cat:hover, .nav-cat:focus-visible { background:var(--saffron-light); color:var(--saffron); outline:none; }
.nav-cat-arrow { font-size:11px; opacity:0.5; transition:transform 0.2s; display:inline-block; }

/* Active subpage: highlight parent category button */
.nav-cat--active { background:var(--saffron-light); color:var(--saffron); }

.nav-dropdown.is-open .nav-cat,
.nav-dropdown.is-hover .nav-cat { background:var(--saffron-light); color:var(--saffron); }
.nav-dropdown.is-open .nav-cat-arrow,
.nav-dropdown.is-hover .nav-cat-arrow { transform:rotate(180deg); }

/* Dropdown panel */
.nav-dropdown-menu {
  display:none; position:absolute; top:calc(100% + 8px); left:50%; transform:translateX(-50%);
  background:var(--white); border:1.5px solid var(--border);
  border-top:3px solid var(--saffron);
  border-radius:var(--radius-md); box-shadow:0 16px 48px rgba(0,0,0,0.14), 0 2px 8px rgba(0,0,0,0.08);
  min-width:260px; padding:10px; z-index:300; flex-direction:column; gap:3px;
}
/* Transparent hover bridge — fills the 8px gap so mouse doesn't lose hover state */
.nav-dropdown-menu::before {
  content:''; position:absolute; top:-11px; left:0; right:0; height:11px;
  background:transparent;
}
.nav-dropdown.is-open .nav-dropdown-menu,
.nav-dropdown.is-hover .nav-dropdown-menu { display:flex; }

.nav-dropdown-menu a {
  display:flex; align-items:center; gap:11px;
  font-size:15px; font-weight:600; color:var(--text-mid);
  text-decoration:none; padding:12px 14px; border-radius:var(--radius-sm);
  transition:background 0.15s, color 0.15s;
}
.nav-dropdown-menu a:hover { background:var(--saffron-light); color:var(--saffron); }

/* Current page link inside dropdown */
.nav-dropdown-menu a[aria-current="page"] { background:var(--saffron-light); color:var(--saffron); font-weight:700; }

.nav-dropdown-menu .menu-label {
  font-size:10px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase;
  color:var(--muted); padding:6px 14px 4px; display:block;
  border-bottom:1px solid var(--border-light); margin-bottom:4px;
}
.nav-dropdown-menu .menu-soon {
  display:inline-block; font-size:8.5px; font-weight:700; letter-spacing:0.8px;
  text-transform:uppercase; background:var(--amber-light); color:var(--amber);
  border-radius:4px; padding:1px 6px; margin-left:auto; flex-shrink:0;
}
.nav-dropdown-menu a.is-soon { opacity:0.6; pointer-events:none; }

/* Nav CTA button */
.nav-cta {
  display:inline-flex; align-items:center; gap:7px;
  font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:700;
  background:var(--saffron); color:var(--white);
  border:none; padding:9px 18px; border-radius:var(--radius-sm);
  text-decoration:none; white-space:nowrap; cursor:pointer;
  transition:background 0.18s, transform 0.18s, box-shadow 0.18s;
  box-shadow:0 3px 12px rgba(232,101,10,0.28);
  flex-shrink:0; margin-left:6px;
}
.nav-cta:hover { background:var(--saffron-dark); transform:translateY(-1px); box-shadow:0 5px 18px rgba(232,101,10,0.38); }
.nav-cta:focus-visible { outline:3px solid var(--saffron); outline-offset:3px; }

/* Hamburger */
.nav-hamburger { display:none; background:none; border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:7px 11px; cursor:pointer; font-size:17px; color:var(--text); line-height:1; transition:border-color 0.18s; }
.nav-hamburger:hover { border-color:var(--saffron); color:var(--saffron); }

/* Mobile nav */
@media(max-width:780px){
  .nav-links { display:none; }
  .nav-links.is-open {
    display:flex; flex-direction:column; align-items:stretch;
    position:absolute; top:63px; left:0; right:0;
    background:var(--white); border-bottom:1px solid var(--border);
    padding:10px 16px 20px; gap:4px; box-shadow:var(--shadow-md);
    max-height:calc(100vh - 107px); overflow-y:auto; z-index:300;
  }
  .nav-hamburger { display:block; }
  .nav-cta { display:none; }
  .nav-dropdown { width:100%; }
  .nav-cat { width:100%; justify-content:space-between; padding:12px 14px; font-size:14px; border-radius:var(--radius-sm); border:1.5px solid var(--border-light); }
  .nav-cat:hover, .nav-cat--active, .nav-dropdown.is-open .nav-cat { border-color:var(--saffron-mid); }
  .nav-dropdown-menu {
    display:none; position:static; transform:none; box-shadow:none;
    border:none; background:var(--bg); border-radius:var(--radius-sm);
    margin:4px 0 4px 16px; padding:4px;
  }
  .nav-dropdown.is-open .nav-dropdown-menu { display:flex; }
  .nav-dropdown-menu a { font-size:13px; padding:9px 12px; }
  .nav-dropdown-menu .menu-label { display:none; }
}

/* ═══════════════════════════════════════════════
   4. LIVE TICKER
═══════════════════════════════════════════════ */
.ticker-wrap { background:#0E0E18; height:44px; display:flex; align-items:stretch; overflow:hidden; border-bottom:1px solid rgba(255,255,255,0.07); position:relative; z-index:199; }
.ticker-label { display:flex; align-items:center; gap:8px; background:var(--saffron); color:var(--white); font-size:9px; font-weight:800; letter-spacing:2.2px; text-transform:uppercase; padding:0 28px 0 20px; flex-shrink:0; white-space:nowrap; clip-path:polygon(0 0,calc(100% - 10px) 0,100% 50%,calc(100% - 10px) 100%,0 100%); }
.ticker-label-dot { width:6px; height:6px; background:rgba(255,255,255,0.9); border-radius:50%; animation:pulseDot 2s ease-in-out infinite; flex-shrink:0; }
@keyframes pulseDot { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.35;transform:scale(0.75);} }
.ticker-viewport { flex:1; overflow:hidden; -webkit-mask-image:linear-gradient(90deg,transparent 0%,black 3%,black 97%,transparent 100%); mask-image:linear-gradient(90deg,transparent 0%,black 3%,black 97%,transparent 100%); }
.ticker-track { display:inline-flex; align-items:center; height:44px; animation:tickerScroll 30s linear infinite; will-change:transform; }
.ticker-track:hover { animation-play-state:paused; }
@keyframes tickerScroll { from{transform:translateX(0);}to{transform:translateX(-50%);} }
.ticker-item { display:inline-flex; align-items:center; gap:10px; padding:0 24px; white-space:nowrap; height:100%; }
.ticker-item__tag { font-size:8.5px; font-weight:800; letter-spacing:1px; text-transform:uppercase; padding:2px 7px; border-radius:4px; line-height:1.6; flex-shrink:0; }
.tag--fx{background:rgba(99,179,237,0.18);color:#90cdf4;} .tag--gold{background:rgba(246,173,85,0.18);color:#f6ad55;} .tag--index{background:rgba(104,211,145,0.18);color:#68d391;} .tag--sky{background:rgba(154,230,180,0.18);color:#9ae6b4;} .tag--psi{background:rgba(197,191,255,0.18);color:#c3b5fd;}
.ticker-item__label { font-size:11px; font-weight:500; color:rgba(255,255,255,0.55); letter-spacing:0.2px; }
.ticker-item__value { font-size:13px; font-weight:700; color:#FFFFFF; font-variant-numeric:tabular-nums; letter-spacing:-0.2px; }
.ticker-item__change { font-size:11.5px; font-weight:700; font-variant-numeric:tabular-nums; }
.ticker-item__change--up{color:#68d391;} .ticker-item__change--down{color:#fc8181;} .ticker-item__change--flat{color:rgba(255,255,255,0.3);}
.ticker-sep { display:inline-block; width:3px; height:3px; border-radius:50%; background:rgba(255,255,255,0.18); flex-shrink:0; margin:0 4px; }
.ticker-loading { font-size:11px; color:rgba(255,255,255,0.28); padding:0 28px; animation:shimmer 1.5s ease-in-out infinite; }
@keyframes shimmer { 0%,100%{opacity:0.28;}50%{opacity:0.6;} }

/* ═══════════════════════════════════════════════
   5. CONTAINER UTILITY
═══════════════════════════════════════════════ */
.container { max-width:1140px; margin:0 auto; padding:0 24px; }

/* ═══════════════════════════════════════════════
   6. FOOTER — 5-COLUMN (matches homepage)
═══════════════════════════════════════════════ */
.site-footer { background:#111118; color:rgba(255,255,255,0.65); padding:56px 0 32px; margin-top:auto; }
.footer-container { max-width:1140px; margin:0 auto; padding:0 24px; }
.footer-grid {
  display:grid; grid-template-columns:1fr;
  gap:40px; padding-bottom:44px;
  border-bottom:1px solid rgba(255,255,255,0.09); margin-bottom:28px;
}
@media(min-width:640px){ .footer-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:960px){ .footer-grid { grid-template-columns:1.5fr 1fr 1fr 1fr 1fr; } }

/* Footer brand column */
.footer-logo { display:flex; align-items:center; gap:9px; text-decoration:none; margin-bottom:14px; }
.footer-logo-flag { font-size:20px; }
.footer-logo-text { font-family:'Outfit',sans-serif; font-size:15px; font-weight:700; color:var(--white); }
.footer-logo-text em { font-style:normal; color:var(--saffron); }
.footer-brand-desc { font-size:13px; color:rgba(255,255,255,0.45); line-height:1.7; max-width:260px; }

/* Footer category columns */
.footer-col-header {
  display:flex; align-items:center; gap:7px;
  font-size:10.5px; font-weight:700; letter-spacing:1.6px;
  text-transform:uppercase; margin-bottom:18px;
}
.footer-col-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
.footer-col-dot--settle   { background:var(--cat-settle); }
.footer-col-dot--flavours { background:var(--cat-flavours); }
.footer-col-dot--family   { background:var(--cat-family); }
.footer-col-dot--community{ background:var(--cat-community); }
.footer-col-header span { color:rgba(255,255,255,0.35); }

.footer-col ul { list-style:none; display:flex; flex-direction:column; gap:11px; }
.footer-col a { font-size:13.5px; color:rgba(255,255,255,0.58); text-decoration:none; transition:color 0.18s; display:inline-flex; align-items:center; gap:7px; }
.footer-col a:hover { color:var(--saffron); }
.footer-col a .soon-pill { font-size:8.5px; font-weight:700; letter-spacing:0.5px; text-transform:uppercase; background:rgba(217,119,6,0.2); color:#F6AD55; border-radius:4px; padding:1px 6px; }

.footer-bottom { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; font-size:12px; color:rgba(255,255,255,0.28); }
.footer-bottom a { color:rgba(255,255,255,0.35); text-decoration:none; transition:color 0.18s; }
.footer-bottom a:hover { color:var(--saffron); }
.footer-made { display:flex; align-items:center; gap:6px; }

/* ═══════════════════════════════════════════════
   7. JOIN COMMUNITY SECTION (matches homepage)
═══════════════════════════════════════════════ */
.join-section {
  background:linear-gradient(135deg,#1A1A2E 0%,#2D2D42 50%,#1A1A2E 100%);
  padding:80px 0 88px; position:relative; overflow:hidden;
}
.join-section::before {
  content:''; position:absolute; inset:0;
  background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.8' fill='%23E8650A' fill-opacity='0.06'/%3E%3C/svg%3E");
  pointer-events:none;
}
.join-section::after {
  content:''; position:absolute; top:-120px; right:-100px;
  width:500px; height:500px; border-radius:50%;
  background:radial-gradient(circle,rgba(232,101,10,0.12) 0%,transparent 65%);
  pointer-events:none;
}
.join-inner { display:grid; grid-template-columns:1fr; gap:48px; position:relative; z-index:1; }
@media(min-width:840px){ .join-inner { grid-template-columns:1fr 1fr; align-items:center; gap:64px; } }

.join-eyebrow {
  display:inline-flex; align-items:center; gap:8px;
  font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
  color:var(--saffron); background:rgba(232,101,10,0.12);
  border:1px solid rgba(232,101,10,0.25); border-radius:30px;
  padding:5px 16px; margin-bottom:24px;
}
.join-eyebrow-dot { width:6px; height:6px; background:var(--saffron); border-radius:50%; animation:pulseDot 2s ease-in-out infinite; }
.join-h2 {
  font-family:'Cormorant Garamond',serif;
  font-size:clamp(32px,4.5vw,52px); font-weight:700;
  line-height:1.08; letter-spacing:-0.025em;
  color:var(--white); margin-bottom:18px;
}
.join-h2 span { color:var(--saffron); }
.join-desc { font-size:15px; color:rgba(255,255,255,0.62); line-height:1.8; margin-bottom:28px; max-width:440px; }
.join-perks { display:flex; flex-direction:column; gap:12px; }
.join-perk { display:flex; align-items:flex-start; gap:12px; }
.join-perk-icon { font-size:18px; line-height:1; flex-shrink:0; margin-top:1px; }
.join-perk-text { font-size:13.5px; color:rgba(255,255,255,0.7); line-height:1.55; }
.join-perk-text strong { color:rgba(255,255,255,0.92); font-weight:600; }

.join-form-card {
  background:var(--white); border-radius:var(--radius-lg);
  padding:36px 32px 32px;
  box-shadow:0 24px 64px rgba(0,0,0,0.35), 0 4px 12px rgba(0,0,0,0.15);
}
.join-form-title { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; color:var(--text); letter-spacing:-0.02em; margin-bottom:6px; }
.join-form-subtitle { font-size:13px; color:var(--text-light); line-height:1.55; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--border-light); }

.join-form { display:flex; flex-direction:column; gap:14px; }
.join-field { display:flex; flex-direction:column; gap:5px; }
.join-field-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
@media(max-width:480px){ .join-field-row { grid-template-columns:1fr; } }
.join-label { font-size:11.5px; font-weight:700; letter-spacing:0.5px; color:var(--text-mid); text-transform:uppercase; }
.join-label span { color:var(--saffron); margin-left:2px; }
.join-input, .join-select {
  width:100%; padding:12px 14px;
  font-family:'Outfit',sans-serif; font-size:14px; color:var(--text);
  background:var(--bg); border:1.5px solid var(--border);
  border-radius:var(--radius-sm); outline:none;
  transition:border-color 0.18s, background 0.18s, box-shadow 0.18s;
  appearance:none; -webkit-appearance:none;
}
.join-input::placeholder { color:var(--muted); }
.join-input:focus, .join-select:focus { border-color:var(--saffron); background:var(--white); box-shadow:0 0 0 3px rgba(232,101,10,0.1); }

.join-phone-wrap { position:relative; display:flex; }
.join-phone-code {
  padding:0 8px 0 10px; background:var(--border-light);
  border:1.5px solid var(--border); border-right:none;
  border-radius:var(--radius-sm) 0 0 var(--radius-sm);
  font-size:13px; font-weight:600; color:var(--text-mid);
  white-space:nowrap; flex-shrink:0; cursor:pointer;
  appearance:none; -webkit-appearance:none;
  font-family:'Outfit',sans-serif; outline:none; min-width:90px;
  transition:border-color 0.18s, background 0.18s;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23909090'/%3E%3C/svg%3E");
  background-repeat:no-repeat; background-position:right 8px center; padding-right:22px;
}
.join-phone-code:focus { border-color:var(--saffron); background-color:var(--white); }
.join-phone-wrap .join-input { border-radius:0 var(--radius-sm) var(--radius-sm) 0; border-left:none; flex:1; min-width:0; }
.join-phone-wrap .join-input:focus { border-left:none; }

.join-select-wrap { position:relative; }
.join-select-wrap::after { content:'▾'; position:absolute; right:13px; top:50%; transform:translateY(-50%); font-size:11px; color:var(--muted); pointer-events:none; }
.join-select { padding-right:32px; cursor:pointer; }

.join-submit {
  width:100%; padding:15px 24px;
  font-family:'Outfit',sans-serif; font-size:15px; font-weight:700;
  background:var(--saffron); color:var(--white);
  border:none; border-radius:var(--radius-sm); cursor:pointer;
  transition:background 0.2s, transform 0.2s, box-shadow 0.2s;
  box-shadow:0 4px 18px rgba(232,101,10,0.32); margin-top:4px;
  display:flex; align-items:center; justify-content:center; gap:8px;
}
.join-submit:hover { background:var(--saffron-dark); transform:translateY(-1px); box-shadow:0 7px 24px rgba(232,101,10,0.42); }
.join-submit:active { transform:translateY(0); }
.join-submit:focus-visible { outline:3px solid var(--saffron); outline-offset:3px; }
.join-submit-icon { font-size:17px; }
.join-privacy { text-align:center; font-size:11.5px; color:var(--muted); line-height:1.5; margin-top:4px; }
.join-success { display:none; flex-direction:column; align-items:center; text-align:center; padding:20px 0 8px; gap:14px; }
.join-success.is-visible { display:flex; }
.join-success-icon { font-size:48px; line-height:1; }
.join-success-title { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; color:var(--text); line-height:1.15; }
.join-success-text { font-size:14px; color:var(--text-light); line-height:1.7; max-width:320px; }
.join-form-inner.is-hidden { display:none; }

/* ═══════════════════════════════════════════════
   8. MODAL OVERLAY (matches homepage)
═══════════════════════════════════════════════ */
.modal-overlay {
  position:fixed; inset:0; z-index:1000;
  background:rgba(15,15,25,0.72); backdrop-filter:blur(4px); -webkit-backdrop-filter:blur(4px);
  display:flex; align-items:center; justify-content:center; padding:16px;
  opacity:0; pointer-events:none;
  transition:opacity 0.35s cubic-bezier(0.22,1,0.36,1);
}
.modal-overlay.is-visible { opacity:1; pointer-events:all; }
.modal-box {
  background:var(--white); border-radius:var(--radius-lg);
  width:100%; max-width:560px; max-height:90vh; overflow-y:auto;
  box-shadow:0 32px 80px rgba(0,0,0,0.45);
  transform:translateY(28px) scale(0.97);
  transition:transform 0.38s cubic-bezier(0.22,1,0.36,1);
  position:relative;
}
.modal-overlay.is-visible .modal-box { transform:translateY(0) scale(1); }
.modal-box::before {
  content:''; display:block; height:5px;
  background:linear-gradient(90deg,#FF9933 0%,#E8650A 50%,#138808 100%);
  border-radius:var(--radius-lg) var(--radius-lg) 0 0;
}
.modal-close {
  position:absolute; top:14px; right:16px;
  background:var(--border-light); border:none; border-radius:50%;
  width:34px; height:34px; display:flex; align-items:center; justify-content:center;
  font-size:16px; cursor:pointer; color:var(--text-light); line-height:1;
  transition:background 0.18s, color 0.18s;
}
.modal-close:hover { background:var(--saffron-light); color:var(--saffron); }
.modal-close:focus-visible { outline:3px solid var(--saffron); outline-offset:2px; }
.modal-content { padding:28px 28px 24px; }
@media(max-width:480px){ .modal-content { padding:20px 18px 18px; } }
.modal-eyebrow {
  display:inline-flex; align-items:center; gap:7px;
  font-size:9.5px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase;
  color:var(--saffron); background:var(--saffron-light);
  border:1px solid var(--saffron-mid); border-radius:20px;
  padding:4px 13px; margin-bottom:14px;
}
.modal-h2 {
  font-family:'Cormorant Garamond',serif;
  font-size:clamp(24px,4vw,32px); font-weight:700;
  color:var(--text); line-height:1.12; letter-spacing:-0.02em; margin-bottom:8px;
}
.modal-h2 span { color:var(--saffron); }
.modal-desc { font-size:13.5px; color:var(--text-light); line-height:1.65; margin-bottom:20px; }
.modal-dismiss {
  display:block; width:100%; text-align:center;
  font-size:12px; color:var(--muted); margin-top:10px;
  cursor:pointer; background:none; border:none;
  font-family:'Outfit',sans-serif; padding:4px;
  transition:color 0.18s;
}
.modal-dismiss:hover { color:var(--text-light); }

/* ═══════════════════════════════════════════════
   9. HERO (restaurant-specific)
═══════════════════════════════════════════════ */
.hero { background:var(--bg); padding:64px 24px 56px; text-align:center; position:relative; overflow:hidden; }
.hero::before {
  content:''; position:absolute; inset:0;
  background:radial-gradient(ellipse 80% 50% at 50% -5%,rgba(232,101,10,0.09) 0%,transparent 60%),
              radial-gradient(ellipse 40% 30% at 85% 90%,rgba(0,124,124,0.06) 0%,transparent 55%),
              url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='%23E8650A' fill-opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none; z-index:0;
}
.hero-inner { position:relative; z-index:1; max-width:640px; margin:0 auto; }
.hero-inner > * { animation:fadeSlideUp 0.65s cubic-bezier(0.22,1,0.36,1) both; }
.hero-inner > *:nth-child(1){animation-delay:0.05s;} .hero-inner > *:nth-child(2){animation-delay:0.15s;} .hero-inner > *:nth-child(3){animation-delay:0.25s;} .hero-inner > *:nth-child(4){animation-delay:0.35s;} .hero-inner > *:nth-child(5){animation-delay:0.45s;} .hero-inner > *:nth-child(6){animation-delay:0.55s;}
@keyframes fadeSlideUp { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
.hero-eyebrow { display:block; font-size:10.5px; font-weight:700; letter-spacing:2.2px; text-transform:uppercase; color:var(--saffron); margin-bottom:18px; }
h1 { font-family:'Cormorant Garamond',serif; font-size:clamp(32px,6vw,56px); font-weight:700; line-height:1.1; letter-spacing:-0.025em; color:var(--text); margin-bottom:16px; }
h1 .c-saffron { color:var(--saffron); }
h1 .c-teal { color:var(--teal); }
.hero-divider { width:44px; height:3px; background:var(--saffron); border-radius:2px; margin:0 auto 20px; }
.hero-copy { font-size:clamp(14px,2.2vw,16.5px); color:var(--text-light); line-height:1.75; max-width:480px; margin:0 auto 28px; }
.hero-stats { display:inline-flex; align-items:stretch; border:1.5px solid var(--border); border-radius:var(--radius-md); background:var(--white); overflow:hidden; margin-bottom:28px; box-shadow:var(--shadow-sm); }
.stat-pill { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:12px 22px; border-right:1.5px solid var(--border); }
.stat-pill:last-child { border-right:none; }
.stat-num { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; color:var(--saffron); line-height:1; margin-bottom:3px; }
.stat-lbl { font-size:10px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.6px; white-space:nowrap; }
@media(max-width:400px){ .hero-stats{flex-wrap:wrap;} .stat-pill{padding:9px 14px;flex:1 0 33%;border-right-color:transparent;border-bottom:1.5px solid var(--border);} .stat-pill:nth-child(3){border-bottom:none;} .stat-num{font-size:22px;} }
.hero-ctas { display:flex; align-items:center; justify-content:center; gap:10px; flex-wrap:wrap; margin-bottom:22px; }
.btn-hero-primary { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:14px; font-weight:600; padding:13px 28px; background:var(--saffron); color:var(--white); border:1.5px solid var(--saffron); border-radius:var(--radius-sm); text-decoration:none; cursor:pointer; transition:background 0.2s,transform 0.2s,box-shadow 0.2s; box-shadow:0 4px 16px rgba(232,101,10,0.28); }
.btn-hero-primary:hover { background:var(--saffron-dark); border-color:var(--saffron-dark); transform:translateY(-1px); box-shadow:0 7px 22px rgba(232,101,10,0.36); }
.btn-hero-secondary { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:500; padding:12px 22px; background:transparent; color:var(--text-mid); border:1.5px solid var(--border); border-radius:var(--radius-sm); text-decoration:none; cursor:pointer; transition:background 0.2s,color 0.2s,border-color 0.2s; }
.btn-hero-secondary:hover { background:var(--saffron-light); color:var(--saffron); border-color:var(--saffron-mid); }
.hero-proof { display:flex; align-items:center; justify-content:center; gap:18px; flex-wrap:wrap; }
.proof-item { display:flex; align-items:center; gap:6px; font-size:11.5px; color:var(--text-light); }
.proof-dot { width:5px; height:5px; background:var(--green); border-radius:50%; flex-shrink:0; }

/* WhatsApp share strip */
.wa-share { text-align:center; padding:14px 24px; background:var(--bg); border-bottom:1px solid var(--border); }
.wa-btn { display:inline-flex; align-items:center; gap:8px; background:#25D366; color:#fff; border:none; border-radius:50px; padding:9px 20px; font-size:13px; font-weight:500; cursor:pointer; text-decoration:none; }
.wa-btn:hover { background:#1ebe5c; }

/* ═══════════════════════════════════════════════
   10. PAGE LAYOUT — sidebar + main
═══════════════════════════════════════════════ */
.page-body { display:flex; max-width:1100px; margin:0 auto; padding:0 20px 48px; gap:28px; align-items:flex-start; }

/* LEFT SIDEBAR */
.filter-sidebar { width:220px; flex-shrink:0; position:sticky; top:110px; background:var(--white); border:1px solid var(--border); border-radius:14px; padding:20px 16px; margin-top:28px; }
.filter-sidebar h3 { font-family:'Cormorant Garamond',serif; font-size:17px; font-weight:600; color:var(--text); margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
.filter-reset { font-family:'Outfit',sans-serif; font-size:11px; color:var(--saffron); background:none; border:none; cursor:pointer; font-weight:500; padding:0; }
.filter-reset:hover { text-decoration:underline; }
.filter-group { margin-bottom:20px; }
.filter-group-label { font-size:9.5px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); margin-bottom:8px; display:block; }
.filter-chip { display:block; width:100%; text-align:left; padding:7px 10px; border-radius:7px; border:none; background:none; font-family:'Outfit',sans-serif; font-size:12.5px; cursor:pointer; color:var(--text-light); transition:all 0.15s; margin-bottom:2px; }
.filter-chip:hover { background:#FFF3E8; color:var(--saffron); }
.filter-chip.active-cuisine { background:var(--saffron); color:#fff; font-weight:500; }
.filter-chip.active-area { background:var(--green-veg); color:#fff; font-weight:500; }
.filter-divider { border:none; border-top:1px solid var(--border); margin:16px 0; }

/* MAIN CONTENT */
.main-content { flex:1; min-width:0; padding-top:28px; }

/* ═══════════════════════════════════════════════
   11. MAP PANEL
═══════════════════════════════════════════════ */
.map-panel { background:var(--white); border:1px solid var(--border); border-radius:var(--radius-md); margin-bottom:20px; overflow:hidden; }
.map-toggle-btn { width:100%; padding:13px 16px; border:none; background:transparent; font-family:'Outfit',sans-serif; font-size:13px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; color:var(--text-light); }
.map-toggle-btn:hover { color:var(--saffron); }
#map { width:100%; height:300px; border-top:1px solid var(--border); display:none; }
.map-legend { display:none; flex-wrap:wrap; gap:12px; padding:10px 16px; font-size:11px; color:var(--muted); border-top:1px solid var(--border); }
.legend-item { display:flex; align-items:center; gap:5px; }
.legend-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }

/* ═══════════════════════════════════════════════
   12. NEAR ME
═══════════════════════════════════════════════ */
.near-me-bar { margin-bottom:16px; }
.near-me-btn { width:100%; padding:11px; background:var(--green-veg); color:#fff; border:none; border-radius:var(--radius-sm); font-size:13px; font-family:'Outfit',sans-serif; cursor:pointer; font-weight:500; transition:background 0.2s; }
.near-me-btn:hover { background:#255f2f; }
.near-me-btn:disabled { background:#aaa; cursor:default; }
.near-me-result { display:none; background:#F0FAF2; border:1.5px solid var(--green-veg); border-radius:var(--radius-sm); padding:14px 16px; margin-top:10px; }
.near-me-result.visible { display:block; }
.near-me-result__title { font-size:11px; font-weight:700; color:var(--green-veg); text-transform:uppercase; letter-spacing:1px; margin-bottom:10px; }
.near-me-result__list { display:flex; flex-direction:column; gap:6px; }
.near-me-result__item { display:flex; align-items:center; justify-content:space-between; background:#fff; border:1px solid #C8E6C9; border-radius:8px; padding:9px 12px; cursor:pointer; transition:border-color 0.15s,box-shadow 0.15s; }
.near-me-result__item:hover { border-color:var(--green-veg); box-shadow:0 2px 8px rgba(45,122,58,0.12); }
.near-me-result__item-name { font-size:13px; font-weight:600; color:var(--text); flex:1; }
.near-me-result__item-type { font-size:11px; color:var(--muted); margin-top:1px; }
.near-me-badge { font-size:11px; font-weight:700; color:var(--green-veg); background:#C8E6C9; border-radius:20px; padding:2px 9px; white-space:nowrap; flex-shrink:0; margin-left:10px; }
.near-me-result__dismiss { width:100%; margin-top:10px; padding:7px; background:none; border:1px solid #C8E6C9; border-radius:6px; font-size:12px; color:var(--green-veg); cursor:pointer; font-family:'Outfit',sans-serif; }
.near-me-result__dismiss:hover { background:#E8F5EC; }
.distance-chip { font-size:11px; background:#E8F5E9; color:var(--green-veg); border:1px solid #C8E6C9; border-radius:20px; padding:2px 8px; margin-left:6px; font-weight:600; }

/* ═══════════════════════════════════════════════
   13. SEARCH BAR
═══════════════════════════════════════════════ */
.search-bar { display:flex; gap:10px; align-items:center; margin-bottom:10px; }
.search-wrap { position:relative; flex:1; }
.search-wrap input { width:100%; padding:10px 36px 10px 38px; border:1.5px solid var(--border); border-radius:50px; font-family:'Outfit',sans-serif; font-size:14px; background:var(--white); outline:none; transition:border-color 0.2s; }
.search-wrap input:focus { border-color:var(--saffron); }
.search-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); font-size:15px; }
.search-clear { position:absolute; right:13px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; font-size:16px; color:var(--muted); display:none; }
.search-clear.visible { display:block; }
.open-now-btn { padding:9px 16px; border-radius:50px; border:1.5px solid var(--border); background:var(--white); font-size:13px; cursor:pointer; white-space:nowrap; font-family:'Outfit',sans-serif; display:flex; align-items:center; gap:6px; transition:all 0.18s; }
.open-now-btn .dot { width:8px; height:8px; border-radius:50%; background:#ccc; transition:background 0.2s; }
.open-now-btn.active .dot { background:var(--green-veg); }
.open-now-btn.active { border-color:var(--green-veg); color:var(--green-veg); }

/* PRICE KEY */
.price-key { font-size:11px; color:var(--muted); display:flex; gap:14px; flex-wrap:wrap; margin-bottom:18px; padding:8px 14px; background:var(--bg); border:1px solid var(--border); border-radius:8px; align-items:center; }
.price-key-label { font-weight:600; color:var(--text-light); margin-right:2px; }

/* ═══════════════════════════════════════════════
   14. RESTAURANT CARDS
═══════════════════════════════════════════════ */
.list-panel h2 { font-family:'Cormorant Garamond',serif; font-size:28px; font-weight:600; margin-bottom:16px; margin-top:24px; }
.count-badge { font-size:12px; background:var(--saffron-light); color:var(--saffron); padding:2px 10px; border-radius:50px; font-weight:500; }
.area-section { margin-bottom:28px; }
.area-title { font-family:'Cormorant Garamond',serif; font-size:16px; font-weight:600; color:var(--text-light); text-transform:uppercase; letter-spacing:1px; display:flex; align-items:center; gap:10px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid var(--saffron-light); }
.area-title::after { content:''; flex:1; height:1px; background:var(--border); }
.restaurant-card { background:var(--white); border:1px solid var(--border); border-left:4px solid #E8D8C8; border-radius:var(--card-radius); padding:16px 18px; margin-bottom:12px; cursor:pointer; transition:all 0.2s; }
.restaurant-card:hover, .restaurant-card:focus { border-color:var(--saffron); border-left-color:var(--saffron); box-shadow:0 4px 20px rgba(232,101,10,0.1); transform:translateY(-1px); outline:none; }
.card-header { display:flex; align-items:baseline; gap:8px; flex-wrap:wrap; margin-bottom:4px; }
.card-name { font-weight:600; font-size:15px; flex:1; min-width:120px; }
.cost-chip { font-size:12px; color:#888; font-weight:600; letter-spacing:0.5px; }
.card-rating { font-size:12px; color:var(--muted); margin-left:auto; }
.open-badge, .closed-badge { font-size:11px; padding:2px 8px; border-radius:20px; font-weight:600; margin-left:6px; }
.open-badge { background:#EAF5EC; color:var(--green-veg); }
.closed-badge { background:#FFF0EE; color:#C0392B; }
.card-address { font-size:12px; color:var(--muted); margin-bottom:8px; }
.badges { display:flex; flex-wrap:wrap; gap:5px; margin-bottom:8px; }
.badge { font-size:11px; padding:2px 9px; border-radius:20px; }
.badge-south { background:#FFF3E8; color:#C87137; border:1px solid #F5D5B0; }
.badge-north { background:#F0E8FF; color:#7B3F9E; border:1px solid #D5B8F5; }
.badge-nonog { background:#FFFDE8; color:#8A7500; border:1px solid #E5D980; }
.badge-michelin { background:#1A1A1A; color:#FFD700; border:none; font-weight:700; letter-spacing:0.3px; }
.card-info { font-size:12px; color:var(--text-light); display:flex; gap:12px; flex-wrap:wrap; margin-bottom:5px; align-items:center; }
.card-speciality { font-size:12px; color:var(--text-light); margin-bottom:10px; line-height:1.5; }
.nearby-row { display:flex; flex-wrap:wrap; gap:5px; margin-bottom:10px; }
.nearby-chip { font-size:11px; background:var(--bg); border:1px solid var(--border); border-radius:20px; padding:2px 9px; color:var(--muted); }
.nearby-chip.mrt { background:#1A1A1A; color:#fff; border:none; display:flex; align-items:center; gap:4px; }
.mrt-badge { font-size:10px; font-weight:700; padding:1px 5px; border-radius:3px; }
.card-actions { display:flex; gap:8px; flex-wrap:wrap; }
.card-link { font-size:12px; padding:5px 12px; border-radius:20px; border:1px solid var(--border); text-decoration:none; color:var(--text-light); transition:all 0.18s; }
.card-link:hover { border-color:var(--saffron); color:var(--saffron); }
.maps-btn { background:var(--saffron-light); border-color:var(--saffron); color:var(--saffron); }

/* ═══════════════════════════════════════════════
   15. DISCLAIMER BOX
═══════════════════════════════════════════════ */
.how-to-use { background:#FFF8F0; border:1.5px solid #F0C898; border-left:4px solid var(--saffron); border-radius:10px; padding:16px 20px; margin-bottom:20px; }
.how-to-use__title { font-size:13px; font-weight:600; color:var(--saffron); margin-bottom:10px; display:flex; align-items:center; gap:6px; cursor:pointer; user-select:none; justify-content:space-between; }
.how-to-use__chevron { font-size:11px; transition:transform 0.25s; display:inline-block; }
.how-to-use__chevron.open { transform:rotate(180deg); }
.how-to-use__body { font-size:12px; color:#5A3A1A; line-height:1.7; }
.how-to-use__body p { margin-bottom:8px; }
.how-to-use__body p:last-child { margin-bottom:0; }
.how-to-use__body ul { margin:6px 0 8px 18px; }
.how-to-use__body ul li { margin-bottom:3px; }
.how-to-use__note { font-size:11px; color:#8A5500; margin-top:10px; padding-top:10px; border-top:1px solid #F0C898; }

/* ═══════════════════════════════════════════════
   16. NO RESULTS
═══════════════════════════════════════════════ */
.no-results { text-align:center; padding:48px 24px; color:var(--muted); display:none; flex-direction:column; align-items:center; }
.no-results .emoji { font-size:36px; margin-bottom:12px; }

/* ═══════════════════════════════════════════════
   17. BACK TO TOP
═══════════════════════════════════════════════ */
.back-to-top { position:fixed; bottom:28px; right:24px; width:44px; height:44px; background:var(--saffron); color:#fff; border:none; border-radius:50%; font-size:20px; cursor:pointer; box-shadow:0 4px 14px rgba(0,0,0,0.2); opacity:0; transform:translateY(12px); transition:opacity 0.3s,transform 0.3s; z-index:999; display:flex; align-items:center; justify-content:center; }
.back-to-top.visible { opacity:1; transform:translateY(0); }

/* ═══════════════════════════════════════════════
   18. MOBILE RESPONSIVE
═══════════════════════════════════════════════ */
@media(max-width:700px){
  .page-body { flex-direction:column; padding:0 12px 32px; gap:0; }
  .filter-sidebar { width:100%; position:static; border-radius:10px; margin-top:12px; }
  .filter-chip { display:inline-flex; width:auto; margin-right:4px; margin-bottom:4px; }
  .main-content { padding-top:12px; }
}
</style>
PAGE_STYLES;
$navActiveGroup = 'flavours';
$navCurrentItem = 'restaurants';
$navShowFamilySoon = false;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
          <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Don't navigate Singapore alone — join a growing group of Indians who share guides, tips, leads and a WhatsApp group that actually helps.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:28px;font-style:italic;">
          Think of us as that well-connected friend who knows where to find the best Gujarati thali on a Sunday, which agent to trust for your HDB rental, and which school has the strongest Indian parent community.
        </p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox for confirmation — and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'restaurant-page-inline';
$joinErrorHtml = '';
$footerContainerClass = 'footer-container';
$footerBrandDescriptionHtml = <<<'FOOTER_BRAND_DESCRIPTION'
Community-curated guides for the Indian community in Singapore. From food to finance — your trusted companion in the Lion City.
FOOTER_BRAND_DESCRIPTION;
$footerBrandEmailHtml = <<<'FOOTER_BRAND_EMAIL'
<p style="margin-top:14px;"><a id="footerEmail" href="#" style="font-size:13px;color:rgba(255,255,255,0.55);text-decoration:none;">✉️ hey&#64;indianinsingapore.com</a></p>
FOOTER_BRAND_EMAIL;
$footerColumns = [
    [
        'title' => 'Settle',
        'items' => [
            [
                'href' => '/relocation/',
                'html' => '✈️ Relocation Guide',
                'id' => '',
                'ariaLabel' => '',
                'current' => false,
            ],
            [
                'href' => '/housing/',
                'html' => '🏡 Housing Guide',
                'id' => '',
                'ariaLabel' => '',
                'current' => false,
            ],
            [
                'href' => '/banking/',
                'html' => '🏦 Banking Guide',
                'id' => '',
                'ariaLabel' => '',
                'current' => false,
            ],
        ],
    ],
    [
        'title' => 'Flavours',
        'items' => [
            [
                'href' => '/restaurants/pure-veg-jain/',
                'html' => '🥗 Pure Veg &amp; Jain',
                'id' => '',
                'ariaLabel' => '',
                'current' => true,
            ],
            [
                'href' => '/groceries/',
                'html' => '🛒 Grocery Stores',
                'id' => '',
                'ariaLabel' => '',
                'current' => false,
            ],
            [
                'href' => '#',
                'html' => '🍽️ Know a restaurant we missed?',
                'id' => 'footerRestaurantTip',
                'ariaLabel' => '',
                'current' => false,
            ],
        ],
    ],
    [
        'title' => 'Family',
        'items' => [
            [
                'href' => '/schools/',
                'html' => '🏫 Schools Guide',
                'id' => '',
                'ariaLabel' => '',
                'current' => false,
            ],
            [
                'href' => '/childcare/',
                'html' => '🧒 Childcare &amp; Activities <span class="soon-pill">Soon</span>',
                'id' => '',
                'ariaLabel' => 'Childcare guide — coming soon',
                'current' => false,
            ],
        ],
    ],
    [
        'title' => 'Community',
        'items' => [
            [
                'href' => '/community/',
                'html' => '🏛️ Groups &amp; Associations',
                'id' => '',
                'ariaLabel' => '',
                'current' => false,
            ],
            [
                'href' => '/temples/',
                'html' => '🛕 Temples &amp; Worship <span class="soon-pill">Soon</span>',
                'id' => '',
                'ariaLabel' => 'Temples guide — coming soon',
                'current' => false,
            ],
        ],
    ],
];
$footerBottomTextHtml = <<<'FOOTER_BOTTOM_TEXT'
⚠️ Always verify hours &amp; Jain availability before visiting. &nbsp;·&nbsp; Last updated March 2026 &nbsp;·&nbsp; &copy; 2026 indianinsingapore.com
FOOTER_BOTTOM_TEXT;
$footerBottomCalloutHtml = <<<'FOOTER_BOTTOM_CALLOUT'
<a href="mailto:hey@indianinsingapore.com?subject=Suggestion%20for%20IndianInSingapore.com" style="display:inline-flex;align-items:center;gap:6px;background:rgba(232,101,10,0.15);color:#FFB27A;border:1px solid rgba(232,101,10,0.35);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:600;text-decoration:none;letter-spacing:0.2px;transition:background 0.18s,color 0.18s;" onmouseover="this.style.background='rgba(232,101,10,0.28)';this.style.color='#FFCFA0'" onmouseout="this.style.background='rgba(232,101,10,0.15)';this.style.color='#FFB27A'">💡 Have a suggestion, guide or tip to share?</a>
FOOTER_BOTTOM_CALLOUT;
$mailLinkMap = [
    'footerRestaurantTip' => '?subject=Restaurant%20Suggestion%20for%20IndianInSingapore.com',
];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'restaurant-page-modal';
$modalErrorHtml = '';
$pageScripts = <<<'PAGE_SCRIPTS'
<script defer>
(function(){
  var FINNHUB_KEY = 'd6rrithr01qrri5594t0d6rrithr01qrri5594tg';
  function fmt(n,dec){ if(n==null||isNaN(n)) return '--'; return Number(n).toLocaleString('en-SG',{minimumFractionDigits:dec,maximumFractionDigits:dec}); }
  function changeBadge(pct){ if(pct==null||isNaN(pct)) return ''; var cls=pct>0?'up':pct<0?'down':'flat',sign=pct>0?'▲':pct<0?'▼':'-'; return ' <span class="ticker-item__change ticker-item__change--'+cls+'">'+sign+' '+Math.abs(pct).toFixed(2)+'%</span>'; }
  function sep(){ return '<span class="ticker-sep" aria-hidden="true"></span>'; }
  function makeItem(tagClass,tagText,label,valueHtml){ return '<span class="ticker-item" role="listitem"><span class="ticker-item__tag '+tagClass+'">'+tagText+'</span><span class="ticker-item__label">'+label+'</span><span class="ticker-item__value">'+valueHtml+'</span></span>'+sep(); }
  function safeFetch(url,ms){ ms=ms||8000; return new Promise(function(resolve){ var t=setTimeout(function(){ resolve(null); },ms); fetch(url).then(function(r){ return r.ok?r.json():null; }).then(function(d){ clearTimeout(t); resolve(d); }).catch(function(){ clearTimeout(t); resolve(null); }); }); }
  function cleanForecast(raw){ if(!raw) return null; var map={'Thundery Showers':'Thunderstorms','Heavy Thundery Showers':'Heavy Thunder','Heavy Thundery Showers with Gusty Winds':'Gusty Thunder','Light Rain':'Light Rain','Moderate Rain':'Moderate Rain','Heavy Rain':'Heavy Rain','Showers':'Showers','Passing Showers':'Passing Showers','Light Showers':'Light Showers','Partly Cloudy (Day)':'Partly Cloudy','Partly Cloudy (Night)':'Partly Cloudy','Cloudy':'Cloudy','Overcast':'Overcast','Fair (Day)':'Sunny','Fair (Night)':'Clear','Fair & Warm':'Sunny & Warm','Windy':'Windy','Hazy':'Hazy'}; return map[raw]||raw; }
  Promise.all([
    safeFetch('https://open.er-api.com/v6/latest/SGD'),
    safeFetch('https://api.gold-api.com/price/XAU'),
    safeFetch('https://finnhub.io/api/v1/quote?symbol=%5EBSESN&token='+FINNHUB_KEY),
    safeFetch('https://finnhub.io/api/v1/quote?symbol=%5ESTI&token='+FINNHUB_KEY),
    safeFetch('https://api.data.gov.sg/v1/environment/2-hour-weather-forecast'),
    safeFetch('https://api.data.gov.sg/v1/environment/air-temperature'),
    safeFetch('https://api.data.gov.sg/v1/environment/psi')
  ]).then(function(res){
    var fx=res[0],gold=res[1],sensex=res[2],sti=res[3],weather=res[4],temp=res[5],psi=res[6];
    var items=[];
    if(fx&&fx.rates&&fx.rates.INR) items.push(makeItem('tag--fx','FX','SGD / INR','₹'+fmt(fx.rates.INR,2)));
    if(fx&&fx.rates&&fx.rates.USD) items.push(makeItem('tag--fx','FX','SGD / USD','US$'+fmt(fx.rates.USD,4)));
    if(gold&&gold.price&&fx&&fx.rates&&fx.rates.USD){ var spot=(gold.price/fx.rates.USD)/31.1035; items.push(makeItem('tag--gold','GOLD','22K / 24K per gram','S$'+fmt(spot*0.916*1.05,2)+'  ·  S$'+fmt(spot*1.05,2))); }
    if(sensex&&sensex.c&&sensex.c>0) items.push(makeItem('tag--index','INDEX','Sensex',fmt(sensex.c,0)+changeBadge(sensex.dp)));
    if(sti&&sti.c&&sti.c>0) items.push(makeItem('tag--index','INDEX','STI',fmt(sti.c,0)+changeBadge(sti.dp)));
    if(weather&&weather.items&&weather.items[0]&&weather.items[0].forecasts){
      var forecasts=weather.items[0].forecasts;
      var sg=forecasts.find(function(f){return f.area&&f.area.toLowerCase().indexOf('city')>-1;})||forecasts.find(function(f){return f.area&&f.area.toLowerCase().indexOf('central')>-1;})||forecasts[0];
      var avgTemp=null;
      if(temp&&temp.items&&temp.items[0]&&temp.items[0].readings){ var readings=temp.items[0].readings; if(readings.length){ var sum=readings.reduce(function(a,r){return a+r.value;},0); avgTemp=sum/readings.length; } }
      if(sg&&sg.forecast){ var ft=cleanForecast(sg.forecast),ts=avgTemp!==null?fmt(avgTemp,1)+'°C':''; items.push(makeItem('tag--sky','WEATHER','Singapore',ts?ts+'  '+ft:ft)); }
    }
    if(psi&&psi.items&&psi.items[0]){ var r2=psi.items[0].readings,pv=r2&&r2.psi_twenty_four_hourly?r2.psi_twenty_four_hourly.national:null; if(pv!=null){ var pl=pv<=50?'Good':pv<=100?'Moderate':pv<=200?'Unhealthy':'Hazardous'; items.push(makeItem('tag--psi','AIR','PSI 24hr',pv+' · '+pl)); } }
    var html=items.filter(Boolean).join('');
    if(!html) html=makeItem('tag--fx','DATA','Market','Unavailable');
    var track=document.getElementById('tickerTrack'); if(!track) return;
    track.innerHTML='<span role="list" style="display:inline-flex;align-items:center;height:44px;">'+html+html+'</span>';
  }).catch(function(e){ console.warn('Ticker error:',e); });
}());
</script>

<script>
// ═══════════════════════════════════════════════════════════════
//  RESTAURANTS DATA
// ═══════════════════════════════════════════════════════════════
const RESTAURANTS = [
  // Little India
  { name:'A2B – Adyar Ananda Bhavan (276 Serangoon Rd)', area:'little-india', cuisine:['south-indian'], price:'$$', rating:4.3, phone:'+65 6299 2786', address:'276–278 Serangoon Rd, S218106', hours:'8-23:30@Daily', lat:1.3118, lng:103.8554, mustTry:'Masala Dosa, Adyar Sweets & Mithai, Filter Coffee, Kesari Bath - Chennai-born chain with 50+ years of legacy; packaged sweets & savouries available to take home', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.4km'},{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.6km'}], nearby:['Mustafa Centre (0.3km)','Sri Srinivasa Perumal Temple (0.4km)'], jain:false, mapsUrl:'https://maps.google.com/?q=A2B+Adyar+Ananda+Bhavan+276+Serangoon+Rd+S218106' },
  { name:'A2B – Adyar Ananda Bhavan (462 Serangoon Rd)', area:'little-india', cuisine:['south-indian'], price:'$$', rating:4.3, phone:null, address:'462 Serangoon Rd, S218147', hours:'8-23:30@Daily', lat:1.3142, lng:103.8566, mustTry:'Masala Dosa, Adyar Sweets, Filter Coffee - newest outlet', note:'Recently opened - call ahead to confirm hours. Main line: +65 6299 2786', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.2km'}], nearby:['City Square Mall (0.6km)','Mustafa Centre (0.5km)'], jain:false, isNew:true, mapsUrl:'https://maps.google.com/?q=A2B+Adyar+Ananda+Bhavan+462+Serangoon+Rd+Singapore' },
  { name:'A2B – Adyar Ananda Bhavan (Dalhousie Lane)', area:'little-india', cuisine:['south-indian'], price:'$$', rating:4.3, phone:null, address:'1 Dalhousie Lane, S209664', hours:'8-23:30@Daily', lat:1.3103, lng:103.8568, mustTry:'Masala Dosa, South Indian Tiffin, Adyar Sweets', note:'Call ahead to confirm hours. Main line: +65 6299 2786', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['City Square Mall (0.5km)','Sri Srinivasa Perumal Temple (0.3km)'], jain:false, mapsUrl:'https://maps.google.com/?q=A2B+Adyar+Ananda+Bhavan+1+Dalhousie+Lane+S209664' },
  { name:'Ananda Bhavan Restaurant (448 Serangoon Rd)', area:'little-india', cuisine:['south-indian','north-indian','jain'], price:'$$', rating:4.1, phone:'+65 6299 4466', address:'448 Serangoon Rd, S218138', hours:'closed@Wed|7-22@Daily', lat:1.3136, lng:103.8556, mustTry:'Paper Masala Thosai, Rice Set Meal, Payasam - quieter neighbourhood vibe. Closed Wednesdays.', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['City Square Mall (0.4km)','Mustafa Centre (0.5km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Ananda+Bhavan+448+Serangoon+Rd+S218138' },
  { name:'Ananda Bhavan Restaurant (58 Serangoon Rd)', area:'little-india', cuisine:['south-indian','north-indian','jain'], price:'$$', rating:4.2, phone:'+65 6396 5464', address:'58 Serangoon Rd, S217964', hours:'7-22@Daily', lat:1.3072, lng:103.8519, mustTry:"Singapore's oldest Indian vegetarian restaurant, established 1924. Ghee Masala Thosai, South Indian Set Meal, Masala Tea. Dedicated Jain set meals available.", mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.2km'},{line:'DT',color:'#005ec4',name:'Little India MRT',dist:'0.2km'}], nearby:['Sri Veeramakaliamman Temple (0.3km)','Tekka Centre (0.4km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Ananda+Bhavan+58+Serangoon+Rd+S217964' },
  { name:'Ananda Bhavan Restaurant (95 Syed Alwi Rd)', area:'little-india', cuisine:['south-indian','north-indian','jain'], price:'$$', rating:4.2, phone:'+65 6398 0837', address:'95 Syed Alwi Rd, S207671', hours:'0-23:59@Daily', lat:1.3110, lng:103.8551, mustTry:'Idli Sambar, Bathura, Tandoori Roti Set, Masala Tea - the 24-hour outlet; your midnight idli craving is officially sorted.', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['Mustafa Centre (0.1km)','Sri Veeramakaliamman Temple (0.4km)'], jain:true, open24h:true, mapsUrl:'https://maps.google.com/?q=Ananda+Bhavan+95+Syed+Alwi+Rd+S207671' },
  { name:'Ananda Bhavan Restaurant (Buffalo Rd)', area:'little-india', cuisine:['south-indian','north-indian','jain'], price:'$$', rating:4.0, phone:'+65 6291 1943', address:'Blk 663 Buffalo Rd #01-10, S210663', hours:'11-22:30@Daily', lat:1.3086, lng:103.8535, mustTry:'South Indian Rice Meals, Thosai, Chaat - tucked inside the Buffalo Road HDB block', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.4km'},{line:'DT',color:'#005ec4',name:'Little India MRT',dist:'0.4km'}], nearby:['Tekka Centre (0.3km)','Sri Veeramakaliamman Temple (0.3km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Ananda+Bhavan+Blk+663+Buffalo+Rd+S210663' },
  { name:'Annapoorna (Original Pure Veg)', area:'little-india', cuisine:['south-indian'], price:'$', rating:4.7, phone:'+65 9680 9577', address:'320 Serangoon Rd #01-26, S218108', hours:'8-23@Daily', lat:1.3093, lng:103.8509, mustTry:'Paper Dosa, Rava Idli, Filter Coffee - a Little India classic since 1924', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.3km'},{line:'DT',color:'#005ec4',name:'Little India MRT',dist:'0.3km'}], nearby:['Tekka Centre (0.3km)','Sri Veeramakaliamman Temple (0.2km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Annapoorna+320+Serangoon+Rd+S218108' },
  { name:'Ballaji Bhawan', area:'little-india', cuisine:['north-indian'], price:'$$', rating:4.4, phone:'+65 9126 7797', address:'103 Syed Alwi Rd, S207679', hours:'11-23@Daily', lat:1.3105, lng:103.855, mustTry:'Dal Makhani, Paneer Tikka, Lassi - North Indian comfort food', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.4km'}], nearby:['Mustafa Centre (0.2km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Ballaji+Bhawan+103+Syed+Alwi+Rd+S207679' },
  { name:'Bazil Kitchen (Purely Veg & Jain)', area:'little-india', cuisine:['north-indian','jain'], price:'$$', rating:4.6, phone:'+65 8862 6088', address:'46 Race Course Rd, S218559', hours:'10:30-22@Daily', lat:1.3115, lng:103.8535, mustTry:'Jain Thali, Pav Bhaji, Gujarati Snacks - 100% Jain certified kitchen', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['Sri Srinivasa Perumal Temple (0.3km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Bazil+Kitchen+46+Race+Course+Rd+S218559' },
  { name:'Kailash Parbat (Little India)', area:'little-india', cuisine:['north-indian','jain'], price:'$$', rating:4.1, phone:'+65 6444 3444', address:'3 Belilios Rd #01-03, S219924', hours:'11-22:30@Daily', lat:1.3081, lng:103.8525, mustTry:'Papdi Chaat, Pav Bhaji, Dal Tadka - Sindhi street food legends', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['Mustafa Centre (0.4km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Kailash+Parbat+3+Belilios+Rd+S219924' },
  { name:'Komala Vilas Restaurant', area:'little-india', cuisine:['south-indian'], price:'$', rating:4.2, phone:'+65 6293 6980', address:'76-78 Serangoon Rd, S217981', hours:'closed@Daily', lat:1.307, lng:103.8518, mustTry:'Masala Dosa, Thali, South Indian Coffee - a Singapore institution since 1947.', note:'Currently showing as temporarily closed on Google Maps (March 2026) - call ahead before visiting.', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.3km'},{line:'DT',color:'#005ec4',name:'Little India MRT',dist:'0.3km'}], nearby:['Tekka Centre (0.4km)'], jain:false, tempClosed:true, mapsUrl:'https://maps.google.com/?q=Komala+Vilas+76-78+Serangoon+Rd+S217981' },
  { name:'Madras New Woodlands Restaurant', area:'little-india', cuisine:['south-indian'], price:'$', rating:4.2, phone:'+65 6297 1594', address:'14 Upper Dickson Rd, S207474', hours:'7:30-22:30@Daily', lat:1.3064, lng:103.8524, mustTry:'Ghee Masala Thosai, Sambar Vadai, Madras Coffee - a venerable breakfast institution', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.3km'}], nearby:['Tekka Centre (0.3km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Madras+New+Woodlands+14+Upper+Dickson+Rd+S207474' },
  { name:'Mini Panjab (Pure Veg)', area:'little-india', cuisine:['north-indian'], price:'$$', rating:4.7, phone:'+65 9765 1313', address:'34 Veerasamy Rd, S207338', hours:'11:30-23:59@Daily', lat:1.3105, lng:103.8549, mustTry:'Amritsari Kulcha, Chole Bhature, Lassi - authentic Punjabi flavours', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['Mustafa Centre (0.3km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Mini+Panjab+34+Veerasamy+Rd+S207338' },
  { name:'MTR Singapore', area:'little-india', cuisine:['south-indian'], price:'$$', rating:4.5, phone:'+65 6296 5800', address:'438 Serangoon Rd, S218133', hours:'closed@Mon|8:30-15@Tue-Thu|17:30-21:30@Tue-Thu|8:30-15:30@Fri-Sun|17:30-22@Fri-Sun', lat:1.3127, lng:103.8556, mustTry:"MTR Masala Dosa, Kesari Bath, Filter Coffee - Bengaluru's 100-year heritage brand (closed Mondays)", mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.2km'}], nearby:['City Square Mall (0.3km)'], jain:false, mapsUrl:'https://maps.google.com/?q=MTR+Singapore+438+Serangoon+Rd+S218133' },
  { name:'Murugan Idli Shop', area:'little-india', cuisine:['south-indian'], price:'$', rating:4.5, phone:'+65 6298 0858', address:'81 Syed Alwi Rd, S207660', hours:'9-23@Daily', lat:1.3108, lng:103.8548, mustTry:'Ghee Podi Idli, Masala Thosai, Ghee Pongal, Filter Coffee - legendary Chennai chain; served on banana leaf with four chutneys.', note:'Menu contains onion & garlic - not suitable for Jain or Saatvik diners.', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.3km'}], nearby:['Mustafa Centre (0.1km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Murugan+Idli+Shop+81+Syed+Alwi+Rd+S207660' },
  { name:'Nalan Restaurant (Little India)', area:'little-india', cuisine:['south-indian','north-indian','jain'], price:'$$', rating:4.4, phone:'+65 9171 8282', address:'82 Serangoon Rd, S217987', hours:'7:30-23:30@Daily', lat:1.307, lng:103.8515, mustTry:'Mock Soya Chunks Fried Rice, Idli Sambar, Tandoori - no-onion no-garlic, Jain options available', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.2km'},{line:'DT',color:'#005ec4',name:'Little India MRT',dist:'0.2km'}], nearby:['Mustafa Centre (0.4km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Nalan+Restaurant+82+Serangoon+Rd+S217987' },
  { name:'Podi & Poriyal', area:'little-india', cuisine:['south-indian'], price:'$$', rating:4.5, phone:'+65 9711 2400', address:'486 Serangoon Rd, S218151', hours:'closed@Tue|11-22@Daily', lat:1.3138, lng:103.8559, mustTry:'Podi Dosai, Which Podi Idli, Heritage Chettinad Curries - Michelin Guide recognised (closed Tuesdays)', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.2km'}], nearby:['City Square Mall (0.4km)'], jain:false, michelin:true, mapsUrl:'https://maps.google.com/?q=Podi+Poriyal+486+Serangoon+Rd+S218151' },
  { name:'Sampoorna Swadesi', area:'little-india', cuisine:['south-indian','north-indian'], price:'$$', rating:4.8, phone:'+65 9888 4544', address:'600 Serangoon Rd, S218211', hours:'closed@Tue|7:30-22@Daily', lat:1.3155, lng:103.8567, mustTry:'Ghee Pongal, Special Thali, Homestyle Rasam - warmly regarded neighbourhood gem (closed Tuesdays)', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.5km'}], nearby:['City Square Mall (0.5km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Sampoorna+Swadesi+600+Serangoon+Rd+S218211' },
  { name:'Saravanaa Bhavan', area:'little-india', cuisine:['south-indian'], price:'$$', rating:4.6, phone:'+65 6957 7184', address:'320 Serangoon Rd #01-12, S218108', hours:'7:30-23@Daily', lat:1.3091, lng:103.8507, mustTry:'Ghee Roast Dosa, Full Meals, Kesari - global South Indian chain with local heart', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.3km'},{line:'DT',color:'#005ec4',name:'Little India MRT',dist:'0.3km'}], nearby:['Tekka Centre (0.3km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Saravanaa+Bhavan+320+Serangoon+Rd+S218108' },
  { name:'Shivam Restaurant', area:'little-india', cuisine:['north-indian'], price:'$$', rating:4.3, phone:'+65 6908 2966', address:'87 Syed Alwi Rd, S207666', hours:'11:30-23:30@Daily', lat:1.3102, lng:103.8547, mustTry:'Shahi Paneer, Garlic Naan, Gulab Jamun - hearty North Indian dining', mrt:[{line:'NE',color:'#9900aa',name:'Farrer Park MRT',dist:'0.4km'}], nearby:['Mustafa Centre (0.2km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Shivam+Restaurant+87+Syed+Alwi+Rd+S207666' },
  { name:'Swaad – Art of Saatvik Food', area:'little-india', cuisine:['saatvik','north-indian'], price:'$$', rating:4.3, phone:'+65 8227 7470', address:'70 Desker Rd, S209593', hours:'11:30-15@Mon|11-22@Tue-Sun', lat:1.308, lng:103.854, mustTry:'Saatvik Thali, No-onion No-garlic North Indian dishes - pure Saatvik philosophy', mrt:[{line:'NE',color:'#9900aa',name:'Little India MRT',dist:'0.4km'}], nearby:['Tekka Centre (0.4km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Swaad+70+Desker+Rd+S209593' },
  // CBD
  { name:'Annalakshmi Restaurant', area:'cbd', cuisine:['south-indian','saatvik'], price:'$', rating:4.4, phone:'+65 6339 9993', address:'6A Shenton Way #03-26 Downtown Gallery, S068815', hours:'closed@Sun|closed@Mon|8-17@Tue-Sat', lat:1.2767, lng:103.8483, mustTry:'Unlimited buffet - pay what you wish from the heart. Daytime café (Tue–Sat 8am–5pm). Closed Sun & Mon.', mrt:[{line:'DT',color:'#005ec4',name:'Downtown MRT',dist:'0.3km'}], nearby:['Lau Pa Sat (0.4km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Annalakshmi+Restaurant+6A+Shenton+Way+S068815' },
  { name:'Nalan Restaurant (City Hall)', area:'cbd', cuisine:['south-indian','jain','saatvik'], price:'$$', rating:4.4, phone:'+65 9732 4289', address:'13 Stamford Rd #B2-54 Capitol Singapore, S178905', hours:'8-22@Sun|10-22@Daily', lat:1.2931, lng:103.851, mustTry:'Chettinad Meals, Nalan Special Dosa, Filter Coffee - Jain menu on request.', mrt:[{line:'EW',color:'#009645',name:'City Hall MRT',dist:'0.3km'},{line:'NS',color:'#d42e12',name:'City Hall MRT',dist:'0.3km'}], nearby:["St Andrew's Cathedral (0.2km)"], jain:true, mapsUrl:'https://maps.google.com/?q=Nalan+Restaurant+13+Stamford+Rd+Capitol+Singapore+S178905' },
  { name:'Udipi Ganesh Vilas', area:'cbd', cuisine:['south-indian'], price:'$', rating:4.8, phone:'+65 8177 8184', address:'4 Lim Teck Kim Rd, S088935', hours:'closed@Sun|7:30-22@Daily', lat:1.276, lng:103.842, mustTry:'Masala Dosa, Idli, Vada - South Indian breakfast gem loved by the office crowd (closed Sundays)', mrt:[{line:'EW',color:'#009645',name:'Tanjong Pagar MRT',dist:'0.3km'}], nearby:['Maxwell Food Centre (0.5km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Udipi+Ganesh+Vilas+4+Lim+Teck+Kim+Rd+S088935' },
  // East
  { name:'Ananda Bhavan Vegetarian (Changi)', area:'east', cuisine:['south-indian'], price:'$', rating:4.1, phone:'+65 6294 9595', address:'8 Changi Business Park Ave 1 #01-29, S486018', hours:'closed@Sun|8-21@Daily', lat:1.3335, lng:103.9643, mustTry:'South Indian Tiffin, Thali, Filter Coffee (closed Sundays)', mrt:[{line:'DT',color:'#005ec4',name:'Expo MRT',dist:'1km'}], nearby:['Changi Business Park (0.1km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Ananda+Bhavan+Vegetarian+Changi+S486018' },
  { name:'Bikanervala (Changi Airport T3)', area:'east', cuisine:['north-indian','south-indian','saatvik'], price:'$$', rating:3.8, phone:'+65 6584 2590', address:'65 Airport Boulevard #04-01 Level 4 Viewing Mall, T3, S819663', hours:'8-23@Daily', lat:1.3590, lng:103.9896, mustTry:'Raj Kachori, Chole Bhature, Pani Puri, Mithai - 100% Saatvik certified.', note:'Located in public Viewing Mall (Level 4) - no boarding pass required.', mrt:[{line:'CG',color:'#748477',name:'Changi Airport MRT',dist:'0.4km'}], nearby:['Jewel Changi Airport (0.5km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Bikanervala+65+Airport+Boulevard+Changi+Airport+T3+S819663' },
  { name:'Cow and Farmer', area:'east', cuisine:['north-indian','saatvik'], price:'$$', rating:4.6, phone:'+65 8414 1169', address:'1 Changi Business Park Cres Stall 2, S486025', hours:'closed@Sat|closed@Sun|8-20@Mon-Fri', lat:1.334, lng:103.964, mustTry:'Saatvik Thali, Gujarati Snacks, Chaas - organic farm-to-table ethos (Mon–Fri only)', mrt:[{line:'DT',color:'#005ec4',name:'Expo MRT',dist:'1.2km'}], nearby:['Changi Business Park (0.1km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Cow+and+Farmer+1+Changi+Business+Park+Cres+S486025' },
  { name:"Gopal's The Holy Cow", area:'east', cuisine:['south-indian','north-indian'], price:'$$', rating:4.4, phone:'+65 8897 9198', address:'50 Kaki Bukit Pl, S415926', hours:'11-16@Sat|11-16@Sun|11-15@Mon|11-21:30@Tue-Thu|11-16@Fri', lat:1.335, lng:103.898, mustTry:'Thali, Dosa varieties, North Indian Curries - popular lunch spot.', note:'Hours vary by day: Tue–Thu 11am–9:30pm; all other days 11am–4pm only.', mrt:[{line:'DT',color:'#005ec4',name:'Kaki Bukit MRT',dist:'0.5km'}], nearby:['Bedok Town Centre (2km)'], jain:false, mapsUrl:"https://maps.google.com/?q=Gopal's+The+Holy+Cow+50+Kaki+Bukit+Pl+S415926" },
  { name:'Kailash Parbat (Changi Business Park)', area:'east', cuisine:['north-indian','jain'], price:'$$', rating:3.9, phone:'+65 6636 5545', address:'1 Changi Business Park Cres #01-10, S486025', hours:'11:30-22@Daily', lat:1.3342, lng:103.9641, mustTry:'Papdi Chaat, Pav Bhaji, Lassi', mrt:[{line:'DT',color:'#005ec4',name:'Expo MRT',dist:'1.2km'}], nearby:['Singapore Expo (1.5km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Kailash+Parbat+1+Changi+Business+Park+Cres+S486025' },
  // North-East
  { name:'Green Leaf Cuisine (Sengkang)', area:'northeast', cuisine:['south-indian'], price:'$', rating:3.0, phone:'+65 6385 0822', address:'10 Sengkang Square #01-12, S544829', hours:'8-22@Daily', lat:1.3921, lng:103.8952, mustTry:'South Indian Tiffin, Thali - budget neighbourhood option', mrt:[{line:'PTC',color:'#748477',name:'Sengkang MRT',dist:'0.1km'}], nearby:['Compass One Mall (0.1km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Green+Leaf+Cuisine+10+Sengkang+Square+S544829' },
  // North
  { name:"Komala's Restaurant (Yishun)", area:'north', cuisine:['south-indian','north-indian'], price:'$', rating:3.9, phone:'+65 6257 9744', address:'51 Yishun Central 1 #01-05/06, S768794', hours:'8-22@Daily', lat:1.4298, lng:103.836, mustTry:'Self-service thali, crispy dosas - budget-friendly neighbourhood option', mrt:[{line:'NS',color:'#d42e12',name:'Yishun MRT',dist:'0.2km'}], nearby:['Northpoint City (0.2km)'], jain:false, mapsUrl:"https://maps.google.com/?q=Komala's+Restaurant+51+Yishun+Central+1+S768794" },
  { name:'Rathana Bhavan (Northpoint City)', area:'north', cuisine:['south-indian'], price:'$', rating:2.7, phone:'+65 8713 4343', address:'930 Yishun Ave 2 B2-12, S769098', hours:'9:30-21:30@Daily', lat:1.4297, lng:103.8357, mustTry:'South Indian Tiffin, Thali - convenience option inside Northpoint City', mrt:[{line:'NS',color:'#d42e12',name:'Yishun MRT',dist:'0.1km'}], nearby:['Northpoint City (0.0km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Rathana+Bhavan+930+Yishun+Ave+2+S769098' },
  // West
  { name:'Angu Vilas Vegetarian Food', area:'west', cuisine:['south-indian'], price:'$', rating:4.3, phone:'+65 6896 5565', address:'17A Jurong Gateway Rd #01-09, S608513', hours:'6-22@Daily', lat:1.333, lng:103.742, mustTry:'Early morning Idli, Vadai, South Indian Tiffin - opens at 6AM', mrt:[{line:'EW',color:'#009645',name:'Jurong East MRT',dist:'0.6km'}], nearby:['JEM & Westgate Mall (0.8km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Angu+Vilas+Vegetarian+17A+Jurong+Gateway+Rd+S608513' },
  { name:'Indian Tiffin Center (Taman Jurong)', area:'west', cuisine:['south-indian'], price:'$', rating:4.2, phone:'+65 8157 1149', address:'3 Yung Sheng Rd #02-113, S618499', hours:'6-23@Daily', lat:1.3425, lng:103.7236, mustTry:'South Indian Tiffin, Thali, Vegetable Biryani - HDB heartland comfort food since dawn', mrt:[{line:'EW',color:'#009645',name:'Boon Lay MRT',dist:'1.2km'}], nearby:['Taman Jurong Market (0.1km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Indian+Tiffin+Center+3+Yung+Sheng+Rd+S618499' },
  { name:'Swagat Indian Vegetarian', area:'west', cuisine:['north-indian'], price:'$', rating:4.3, phone:'+65 6694 3330', address:'3A International Business Park #01-09 ICON @ IBP, S609935', hours:'closed@Sun|8-18@Sat|7:30-19:30@Daily', lat:1.3322, lng:103.7473, mustTry:'North Indian Thali, Rotis, Home-style Curries (closed Sundays)', mrt:[{line:'EW',color:'#009645',name:'Jurong East MRT',dist:'1.2km'},{line:'NS',color:'#d42e12',name:'Jurong East MRT',dist:'1.2km'}], nearby:['ICON @ IBP (0.0km)'], jain:false, mapsUrl:'https://maps.google.com/?q=Swagat+Indian+Vegetarian+3A+International+Business+Park+S609935' },
  // Sentosa
  { name:'Kailash Parbat (Sentosa)', area:'sentosa', cuisine:['north-indian','jain'], price:'$$$', rating:3.9, phone:null, address:'Sentosa Station, Sentosa Island', hours:'10-21@Daily', lat:1.2556, lng:103.8198, mustTry:'Papdi Chaat, Pav Bhaji - convenient pure veg stop on Sentosa island', note:'Please call ahead to verify phone number and current opening hours.', mrt:[{line:'ST',color:'#748477',name:'Sentosa Station',dist:'0.1km'}], nearby:['Resorts World Sentosa (0.3km)','Universal Studios (0.4km)'], jain:true, mapsUrl:'https://maps.google.com/?q=Kailash+Parbat+Sentosa+Station+Sentosa+Island' },
];

// ═══════════════════════════════════════════════════════════════
//  AREA CONFIG
// ═══════════════════════════════════════════════════════════════
const AREA_ORDER = ['little-india','cbd','east','northeast','north','west','sentosa'];
const AREA_LABELS = {
  'little-india':'Little India &amp; Serangoon Road',
  'cbd':'CBD / City Hall / Tanjong Pagar',
  'east':'East Singapore (Siglap / Kaki Bukit / Changi)',
  'northeast':'North-East Singapore (Sengkang / Tampines)',
  'north':'North Singapore (Yishun / Woodlands)',
  'west':'West Singapore (Jurong East / Jurong West)',
  'sentosa':'Sentosa &amp; Resort World'
};
const AREA_COLORS = {
  'little-india':'#E8650A','cbd':'#2D7A3A','east':'#1A3A8A',
  'northeast':'#7B3F9E','north':'#C8A020','west':'#C0392B','sentosa':'#1A8A6A'
};

// ═══════════════════════════════════════════════════════════════
//  RENDER
// ═══════════════════════════════════════════════════════════════
function renderCard(r) {
  var badges = '';
  if (r.cuisine.includes('south-indian')) badges += '<span class="badge badge-south">South Indian</span>';
  if (r.cuisine.includes('north-indian')) badges += '<span class="badge badge-north">North Indian</span>';
  if (r.cuisine.includes('jain'))        badges += '<span class="badge badge-nonog">Jain-Friendly</span>';
  if (r.cuisine.includes('saatvik'))     badges += '<span class="badge badge-nonog">Saatvik / No O-G</span>';
  if (r.michelin) badges += '<span class="badge badge-michelin">Michelin Guide &#9733;</span>';
  if (r.isNew)    badges += '<span class="badge" style="background:#E8F5E9;color:#2D7A3A;border:1px solid #C8E6C9;">&#127381; New Branch</span>';
  if (r.open24h)  badges += '<span class="badge" style="background:#1A1A1A;color:#FFD700;font-weight:700;">&#9200; Open 24hrs</span>';
  var nearbyHtml = (r.nearby||[]).map(function(n){ return '<span class="nearby-chip">'+n+'</span>'; }).join('');
  var mrtHtml    = (r.mrt||[]).map(function(m){ return '<span class="nearby-chip mrt"><span class="mrt-badge" style="background:'+m.color+'">'+m.line+'</span>'+m.name+' ('+m.dist+')</span>'; }).join('');
  var safeName   = r.name.replace(/'/g, "\\'");
  var cuisineStr = r.cuisine.join(' ');
  var cardStyle  = r.tempClosed ? ' style="opacity:0.6;"' : '';
  return '<div class="restaurant-card" data-hours="'+r.hours+'" data-cuisine="'+cuisineStr+'" data-area="'+r.area+'" onclick="focusMap('+r.lat+','+r.lng+',\''+safeName+'\')" tabindex="0" role="button"'+cardStyle+'>'
    +'<div class="card-header">'
    +'<span class="card-name">'+r.name+'</span>'
    +'<span class="cost-chip">'+r.price+'</span>'
    +'<span class="card-rating">&#9733; '+r.rating+'</span>'
    +(r.tempClosed ? '<span class="closed-badge">TEMP. CLOSED</span>' : '')
    +'</div>'
    +'<div class="card-address">&#128205; '+r.address+'</div>'
    +'<div class="badges">'+badges+'</div>'
    +'<div class="card-info">'+(r.phone ? '<span>&#128222; '+r.phone+'</span>' : '<span style="color:#999">&#128222; Call to verify</span>')+'</div>'
    +'<div class="card-speciality"><strong>Must Try:</strong> '+r.mustTry+(r.note ? ' <span style="color:#C0392B;font-weight:500;">&#9888; '+r.note+'</span>' : '')+'</div>'
    +'<div class="nearby-row">'+nearbyHtml+mrtHtml+'</div>'
    +'<div class="card-actions">'
    +'<a href="'+r.mapsUrl+'" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Open in Google Maps</a>'
    +'</div>'
    +'</div>';
}

function renderAll() {
  var container = document.getElementById('restaurant-list');
  var html = '';
  AREA_ORDER.forEach(function(area) {
    var group = RESTAURANTS.filter(function(r){ return r.area === area; }).sort(function(a,b){ return a.name.localeCompare(b.name); });
    if (!group.length) return;
    html += '<div class="area-section" id="sec-'+area+'"><div class="area-title">'+AREA_LABELS[area]+'</div>'+group.map(renderCard).join('\n')+'</div>';
  });
  container.innerHTML = html;
  document.getElementById('totalCount').textContent = RESTAURANTS.length;
  document.getElementById('visibleCount').textContent = RESTAURANTS.length + ' shown';
}

// ═══════════════════════════════════════════════════════════════
//  OPEN NOW
// ═══════════════════════════════════════════════════════════════
var DAY_NAMES = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
function parseTimeToMins(str) { var p=str.trim().split(':'); return parseInt(p[0],10)*60+(p.length>1?parseInt(p[1],10):0); }
function dayInSpec(dayIdx,spec) {
  var s=spec.trim(); if(s==='Daily') return true;
  var m=s.match(/^(Mon|Tue|Wed|Thu|Fri|Sat|Sun)-(Mon|Tue|Wed|Thu|Fri|Sat|Sun)$/);
  if(m){ var st=DAY_NAMES.indexOf(m[1]),en=DAY_NAMES.indexOf(m[2]); return en>=st?(dayIdx>=st&&dayIdx<=en):(dayIdx>=st||dayIdx<=en); }
  return s.split(',').some(function(d){ return d.trim()===DAY_NAMES[dayIdx]; });
}
function isOpenNow(hoursStr) {
  if(!hoursStr) return null;
  var now=new Date(),utc=now.getTime()+now.getTimezoneOffset()*60000,sg=new Date(utc+8*3600000);
  var dayIdx=(sg.getDay()+6)%7,cur=sg.getHours()*60+sg.getMinutes();
  var segs=hoursStr.split('|'),dayMatched=false;
  for(var i=0;i<segs.length;i++){
    var seg=segs[i].trim(),ai=seg.indexOf('@'); if(ai===-1) continue;
    var tp=seg.substring(0,ai).trim(),ds=seg.substring(ai+1).trim();
    if(!dayInSpec(dayIdx,ds)) continue;
    if(tp.toLowerCase()==='closed') return false;
    var di=tp.indexOf('-'); if(di===-1) continue;
    var op=parseTimeToMins(tp.substring(0,di)),cl=parseTimeToMins(tp.substring(di+1));
    if(cl<=op) cl+=1440; if(cur>=op&&cur<cl) return true; dayMatched=true;
  }
  return dayMatched?false:null;
}
function to12h(str){ var p=str.trim().split(':'),h=parseInt(p[0],10),m=p.length>1?parseInt(p[1],10):0; return (h%12||12)+(m>0?':'+String(m).padStart(2,'0'):'')+(h>=12?'PM':'AM'); }

function injectOpenBadges() {
  document.querySelectorAll('.restaurant-card').forEach(function(card) {
    var r=isOpenNow(card.dataset.hours),hdr=card.querySelector('.card-header');
    var old=hdr.querySelector('.open-badge'); if(old) old.remove();
    if(r===true){ var b=document.createElement('span'); b.className='open-badge'; b.textContent='OPEN'; hdr.appendChild(b); }
    var h=card.dataset.hours,info=card.querySelector('.card-info');
    if(!h||!info||info.querySelector('.hours-display')) return;
    var segs=h.split('|'),firstOpen=null;
    for(var i=0;i<segs.length;i++){ if(!segs[i].trim().toLowerCase().startsWith('closed')){ firstOpen=segs[i].trim(); break; } }
    if(!firstOpen) return;
    var at=firstOpen.indexOf('@'); if(at===-1) return;
    var tp=firstOpen.substring(0,at).trim(),ds=firstOpen.substring(at+1).trim(),di=tp.indexOf('-'); if(di===-1) return;
    var timeStr=(tp==='0-23:59')?'24 Hours':to12h(tp.substring(0,di))+'\u2013'+to12h(tp.substring(di+1));
    var hasClosed=segs.some(function(s){ return s.trim().toLowerCase().startsWith('closed'); });
    var suffix=(hasClosed||segs.length>1)?' \u00b7 Hours vary':(ds==='Daily'?'':' \u00b7 '+ds);
    var span=document.createElement('span'); span.className='hours-display'; span.innerHTML='&#9200; '+timeStr+suffix; info.appendChild(span);
  });
}

// ═══════════════════════════════════════════════════════════════
//  FILTERS
// ═══════════════════════════════════════════════════════════════
var openNowActive = false;

function applyAllFilters() {
  var q=(document.getElementById('searchInput').value||'').toLowerCase().trim();
  var cards=document.querySelectorAll('.restaurant-card'), shown=0;
  var activeCuisineEl=document.querySelector('.filter-chip[data-cuisine].active-cuisine');
  var activeAreaEl=document.querySelector('.filter-chip[data-area].active-area');
  var activeCuisine=activeCuisineEl?activeCuisineEl.dataset.cuisine:'all';
  var activeArea=activeAreaEl?activeAreaEl.dataset.area:'all';
  cards.forEach(function(card){
    var c=card.dataset.cuisine||'',a=card.dataset.area||'';
    var ok=(activeCuisine==='all'||c.includes(activeCuisine))&&(activeArea==='all'||a===activeArea)&&(!q||card.innerText.toLowerCase().includes(q))&&(!openNowActive||isOpenNow(card.dataset.hours)===true);
    card.style.display=ok?'':'none'; if(ok) shown++;
  });
  document.getElementById('visibleCount').textContent=shown+' shown';
  document.getElementById('noResults').style.display=shown===0?'flex':'none';
  document.querySelectorAll('.area-section').forEach(function(sec){
    var any=Array.from(sec.querySelectorAll('.restaurant-card')).some(function(c){ return c.style.display!=='none'; });
    sec.style.display=any?'':'none';
  });
}
function applySearch(){ document.getElementById('searchClear').classList.toggle('visible',document.getElementById('searchInput').value.length>0); applyAllFilters(); }
function clearSearch(){ document.getElementById('searchInput').value=''; document.getElementById('searchClear').classList.remove('visible'); applyAllFilters(); }
function setCuisine(val,btn){
  document.querySelectorAll('.filter-chip[data-cuisine]').forEach(function(b){ b.classList.remove('active-cuisine'); });
  if(btn) btn.classList.add('active-cuisine'); applyAllFilters();
}
function setArea(val,btn){
  document.querySelectorAll('.filter-chip[data-area]').forEach(function(b){ b.classList.remove('active-area'); });
  if(btn) btn.classList.add('active-area'); applyAllFilters();
}
function resetAllFilters(){
  document.querySelectorAll('.filter-chip[data-cuisine]').forEach(function(b){ b.classList.remove('active-cuisine'); });
  document.querySelectorAll('.filter-chip[data-area]').forEach(function(b){ b.classList.remove('active-area'); });
  var c=document.querySelector('.filter-chip[data-cuisine="all"]'); if(c) c.classList.add('active-cuisine');
  var a=document.querySelector('.filter-chip[data-area="all"]'); if(a) a.classList.add('active-area');
  document.getElementById('searchInput').value=''; document.getElementById('searchClear').classList.remove('visible');
  if(openNowActive) toggleOpenNow(); applyAllFilters();
}
function toggleOpenNow(){
  openNowActive=!openNowActive;
  var btn=document.getElementById('openNowBtn');
  btn.classList.toggle('active',openNowActive); btn.setAttribute('aria-pressed',openNowActive?'true':'false');
  applyAllFilters();
}

// ═══════════════════════════════════════════════════════════════
//  MAP
// ═══════════════════════════════════════════════════════════════
var map,mapInitialized=false,markerObjects={},lastHighlighted=null;
function makeIcon(color,size,border){ var s=size||14,b=border||2; return L.divIcon({className:'',html:'<div style="width:'+s+'px;height:'+s+'px;border-radius:50%;background:'+color+';border:'+b+'px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.35)"></div>',iconSize:[s,s],iconAnchor:[s/2,s/2]}); }
function initMap(){
  if(mapInitialized) return; mapInitialized=true;
  map=L.map('map',{zoomControl:true}).setView([1.352,103.820],12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap contributors',maxZoom:19}).addTo(map);
  map.setMaxBounds(L.latLngBounds([[1.15,103.57],[1.48,104.10]]).pad(0.1));
  RESTAURANTS.forEach(function(r){
    var color=AREA_COLORS[r.area]||'#888';
    var marker=L.marker([r.lat,r.lng],{icon:makeIcon(color,14,2)}).addTo(map);
    marker.bindPopup('<strong>'+r.name+'</strong>'+(r.cuisine.includes('jain')?'<br><span style="color:#8A7500;font-size:11px">&#127825; Jain-Friendly</span>':''));
    marker._defaultColor=color; markerObjects[r.lat+','+r.lng]=marker;
  });
  map.fitBounds([[1.205,103.62],[1.470,103.99]],{padding:[10,10]});
}
function toggleMap(){
  var mapEl=document.getElementById('map'),legend=document.getElementById('mapLegend'),label=document.getElementById('mapToggleLabel');
  var isHidden=mapEl.style.display==='none'||mapEl.style.display==='';
  mapEl.style.display=isHidden?'block':'none'; legend.style.display=isHidden?'flex':'none';
  label.textContent=isHidden?'\u25b2 Hide Map':'\u25bc Show Map';
  if(isHidden){ setTimeout(function(){ initMap(); setTimeout(function(){ if(map){ map.invalidateSize(); map.fitBounds([[1.205,103.62],[1.470,103.99]],{padding:[10,10]}); } },300); },100); }
}
function focusMap(lat,lng,name){
  if(!mapInitialized||document.getElementById('map').style.display==='none') toggleMap();
  setTimeout(function(){
    map.setView([lat,lng],16);
    var key=lat+','+lng,marker=markerObjects[key];
    if(marker){ if(lastHighlighted&&lastHighlighted!==marker){ lastHighlighted.setIcon(makeIcon(lastHighlighted._defaultColor,14,2)); lastHighlighted.setZIndexOffset(0); } marker.setIcon(makeIcon('#FF5722',22,3)); marker.setZIndexOffset(1000); marker.openPopup(); lastHighlighted=marker; }
    document.querySelector('.map-panel').scrollIntoView({behavior:'smooth',block:'start'});
  },mapInitialized?50:350);
}

// ═══════════════════════════════════════════════════════════════
//  FIND NEAR ME
// ═══════════════════════════════════════════════════════════════
function haversineKm(la1,lo1,la2,lo2){ var R=6371,dLa=(la2-la1)*Math.PI/180,dLo=(lo2-lo1)*Math.PI/180,a=Math.sin(dLa/2)*Math.sin(dLa/2)+Math.cos(la1*Math.PI/180)*Math.cos(la2*Math.PI/180)*Math.sin(dLo/2)*Math.sin(dLo/2); return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a)); }

function findNearMe(){
  var btn=document.getElementById('nearMeBtn'),result=document.getElementById('nearMeResult'),list=document.getElementById('nearMeList');
  if(!navigator.geolocation){ list.innerHTML='<p style="font-size:12px;color:#C0392B;padding:4px 0;">Geolocation is not supported by your browser.</p>'; result.classList.add('visible'); return; }
  btn.disabled=true; btn.innerHTML='&#128205; Getting your location\u2026';
  navigator.geolocation.getCurrentPosition(
    function(pos){
      var uLat=pos.coords.latitude,uLng=pos.coords.longitude;
      btn.disabled=false; btn.innerHTML='&#128205; Find Restaurants Near Me';
      var cards=Array.from(document.querySelectorAll('.restaurant-card'));
      var withDist=cards.map(function(card){ var oc=card.getAttribute('onclick'),m=oc?oc.match(/focusMap\(([\d.]+),([\d.]+)/):null; return {card:card,km:m?haversineKm(uLat,uLng,parseFloat(m[1]),parseFloat(m[2])):9999}; }).sort(function(a,b){ return a.km-b.km; });
      document.querySelectorAll('.distance-chip').forEach(function(c){ c.remove(); });
      cards.forEach(function(c){ c.style.outline=''; c.style.background=''; });
      withDist.slice(0,5).forEach(function(item){ item.card.style.outline='2px solid #2D7A3A'; item.card.style.background='#F0FAF2'; });
      var cuisineLabels={'south-indian':'South Indian','north-indian':'North Indian','jain':'Jain','saatvik':'Saatvik'};
      list.innerHTML='';
      withDist.slice(0,5).forEach(function(item,i){
        var name=item.card.querySelector('.card-name').textContent;
        var cuisines=(item.card.dataset.cuisine||'').split(' ').map(function(c){ return cuisineLabels[c]||''; }).filter(Boolean).join(' · ');
        var oc=item.card.getAttribute('onclick')||'';
        var el=document.createElement('div'); el.className='near-me-result__item'; el.setAttribute('role','button'); el.setAttribute('tabindex','0');
        el.innerHTML='<div><div class="near-me-result__item-name">'+(i===0?'&#11088; ':'')+(i+1)+'. '+name+'</div><div class="near-me-result__item-type">'+cuisines+'</div></div><span class="near-me-badge">'+item.km.toFixed(1)+' km</span>';
        el.onclick=function(){ try{ new Function(oc)(); }catch(e){} item.card.scrollIntoView({behavior:'smooth',block:'center'}); };
        list.appendChild(el);
      });
      result.classList.add('visible');
      if(!mapInitialized||document.getElementById('map').style.display==='none') toggleMap();
      setTimeout(function(){
        if(map){ map.setView([uLat,uLng],14); L.marker([uLat,uLng],{icon:L.divIcon({className:'',html:'<div style="width:16px;height:16px;border-radius:50%;background:#2D7A3A;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.4)"></div>',iconSize:[16,16],iconAnchor:[8,8]})}).addTo(map).bindPopup('<strong>You are here</strong>').openPopup(); }
      },400);
      document.querySelector('.main-content').scrollIntoView({behavior:'smooth',block:'start'});
    },
    function(err){
      btn.disabled=false; btn.innerHTML='&#128205; Find Restaurants Near Me';
      var msgs={1:'Location access denied - allow location in browser settings.',2:'Location unavailable. Try again.',3:'Location request timed out.'};
      list.innerHTML='<p style="font-size:12px;color:#C0392B;padding:4px 0;">'+(msgs[err.code]||'Could not get location.')+'</p>';
      result.classList.add('visible');
    },
    {timeout:10000,maximumAge:60000}
  );
}

// ═══════════════════════════════════════════════════════════════
//  DISCLAIMER TOGGLE
// ═══════════════════════════════════════════════════════════════
function toggleDisclaimer(){
  var body=document.getElementById('disclaimerBody'),chevron=document.getElementById('disclaimerChevron'),toggle=document.getElementById('disclaimerToggle');
  var isOpen=body.style.display!=='none'; body.style.display=isOpen?'none':'';
  chevron.classList.toggle('open',!isOpen); toggle.setAttribute('aria-expanded',String(!isOpen));
}

// ═══════════════════════════════════════════════════════════════
//  BACK TO TOP
// ═══════════════════════════════════════════════════════════════
window.addEventListener('scroll',function(){ var b=document.getElementById('backToTop'); if(b) b.classList.toggle('visible',window.scrollY>400); });

// ═══════════════════════════════════════════════════════════════
//  EXPOSE GLOBALS + INIT
// ═══════════════════════════════════════════════════════════════
window.toggleMap=toggleMap; window.findNearMe=findNearMe;
window.setCuisine=setCuisine; window.setArea=setArea;
window.resetAllFilters=resetAllFilters; window.applySearch=applySearch;
window.clearSearch=clearSearch; window.toggleOpenNow=toggleOpenNow;
window.focusMap=focusMap; window.toggleDisclaimer=toggleDisclaimer;

renderAll();
injectOpenBadges();
// Auto-init map on page load (map starts visible)
setTimeout(function(){ initMap(); setTimeout(function(){ if(map){ map.invalidateSize(); map.fitBounds([[1.205,103.62],[1.470,103.99]],{padding:[10,10]}); } },300); },100);
document.querySelectorAll('.restaurant-card').forEach(function(card){ card.addEventListener('keydown',function(e){ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); card.click(); } }); });
</script>
PAGE_SCRIPTS;

$siteRoot = dirname(__DIR__, 2);
require $siteRoot . '/includes/header.php';
?>
<main>
<div class="page-body">

  <!-- LEFT SIDEBAR FILTER -->
  <aside class="filter-sidebar" aria-label="Filter restaurants">
    <h3>Filter <button class="filter-reset" onclick="resetAllFilters()" aria-label="Reset all filters">Reset all</button></h3>

    <div class="filter-group">
      <span class="filter-group-label">Cuisine</span>
      <button class="filter-chip active-cuisine" data-cuisine="all"          onclick="setCuisine('all',this)">All Cuisines</button>
      <button class="filter-chip"               data-cuisine="south-indian" onclick="setCuisine('south-indian',this)">🍛 South Indian</button>
      <button class="filter-chip"               data-cuisine="north-indian" onclick="setCuisine('north-indian',this)">🫓 North Indian</button>
      <button class="filter-chip"               data-cuisine="jain"         onclick="setCuisine('jain',this)">🍓 Jain Certified</button>
      <button class="filter-chip"               data-cuisine="saatvik"      onclick="setCuisine('saatvik',this)">🌿 Saatvik / No O-G</button>
    </div>

    <hr class="filter-divider">

    <div class="filter-group">
      <span class="filter-group-label">Area</span>
      <button class="filter-chip active-area" data-area="all"          onclick="setArea('all',this)">All Areas</button>
      <button class="filter-chip"             data-area="little-india" onclick="setArea('little-india',this)">📍 Little India</button>
      <button class="filter-chip"             data-area="cbd"          onclick="setArea('cbd',this)">📍 CBD / City</button>
      <button class="filter-chip"             data-area="east"         onclick="setArea('east',this)">📍 East</button>
      <button class="filter-chip"             data-area="northeast"    onclick="setArea('northeast',this)">📍 North-East</button>
      <button class="filter-chip"             data-area="north"        onclick="setArea('north',this)">📍 North</button>
      <button class="filter-chip"             data-area="west"         onclick="setArea('west',this)">📍 West</button>
      <button class="filter-chip"             data-area="sentosa"      onclick="setArea('sentosa',this)">📍 Sentosa</button>
    </div>

    <hr class="filter-divider">

    <div class="filter-group">
      <span class="filter-group-label">Map</span>
      <button class="filter-chip" onclick="toggleMap()" style="color:var(--saffron);font-weight:500;">🗺 Toggle Map</button>
    </div>

  </aside>

  <!-- MAIN CONTENT -->
  <div class="main-content">

    <!-- MAP PANEL -->
    <div class="map-panel" id="mapPanelWrap">
      <button class="map-toggle-btn" onclick="toggleMap()" id="mapToggleBtn">
        <span>🗺 Restaurant Map</span><span id="mapToggleLabel">▲ Hide Map</span>
      </button>
      <div id="map" style="display:block;" role="region" aria-label="Restaurant locations map"></div>
      <div class="map-legend" id="mapLegend" style="display:flex;">
        <div class="legend-item"><span class="legend-dot" style="background:#E8650A"></span>Little India</div>
        <div class="legend-item"><span class="legend-dot" style="background:#2D7A3A"></span>CBD / City</div>
        <div class="legend-item"><span class="legend-dot" style="background:#1A3A8A"></span>East</div>
        <div class="legend-item"><span class="legend-dot" style="background:#7B3F9E"></span>North-East</div>
        <div class="legend-item"><span class="legend-dot" style="background:#C8A020"></span>North</div>
        <div class="legend-item"><span class="legend-dot" style="background:#C0392B"></span>West</div>
        <div class="legend-item"><span class="legend-dot" style="background:#1A8A6A"></span>Sentosa</div>
      </div>
    </div>

    <!-- NEAR ME -->
    <div class="near-me-bar">
      <button class="near-me-btn" id="nearMeBtn" onclick="findNearMe()">📍 Find Restaurants Near Me</button>
      <div class="near-me-result" id="nearMeResult">
        <div class="near-me-result__title">📍 Nearest restaurants to you</div>
        <div class="near-me-result__list" id="nearMeList"></div>
        <button class="near-me-result__dismiss" onclick="document.getElementById('nearMeResult').classList.remove('visible')">✕ Dismiss</button>
      </div>
    </div>

    <!-- SEARCH + LIST -->
    <div class="list-panel">
      <h2>Restaurants <span class="count-badge" id="visibleCount">37 shown</span></h2>
      <div class="search-bar">
        <div class="search-wrap">
          <span class="search-icon">🔍</span>
          <input type="text" id="searchInput" placeholder="Search name, area, MRT, landmark…" oninput="applySearch()" autocomplete="off" aria-label="Search restaurants">
          <button class="search-clear" id="searchClear" onclick="clearSearch()" aria-label="Clear search">✕</button>
        </div>
        <button class="open-now-btn" id="openNowBtn" onclick="toggleOpenNow()" aria-pressed="false">
          <span class="dot"></span>⏰ Open Now
        </button>
      </div>

      <div class="price-key">
        <span class="price-key-label">Price per person:</span>
        <span><strong>$</strong> = Under S$10</span>
        <span><strong>$$</strong> = S$10–S$25</span>
        <span><strong>$$$</strong> = S$25+</span>
      </div>

      <!-- Disclaimer -->
      <div class="how-to-use">
        <div class="how-to-use__title" onclick="toggleDisclaimer()" id="disclaimerToggle" aria-expanded="true">
          <span>⚠️ Please verify before you visit</span>
          <span class="how-to-use__chevron open" id="disclaimerChevron">▼</span>
        </div>
        <div class="how-to-use__body" id="disclaimerBody">
          <p>Use this as a <strong>starting point</strong> — before making a trip always verify directly:</p>
          <ul>
            <li><strong>Opening hours</strong> — especially public holidays and Tuesday closures</li>
            <li><strong>Jain / Saatvik availability</strong> — call ahead to confirm kitchen practices</li>
            <li><strong>Current address</strong> — some outlets relocate without updating online</li>
          </ul>
          <p class="how-to-use__note">📍 Last updated March 2026 · IndianInSingapore.com is not affiliated with any restaurant listed.</p>
        </div>
      </div>

      <div class="no-results" id="noResults" role="status" aria-live="polite">
        <div class="emoji">🔍</div>
        <p style="font-weight:600;font-size:14px;color:var(--text);margin-bottom:8px;">No restaurants match your search.</p>
        <p style="font-size:13px;color:var(--text-light);margin-bottom:18px;line-height:1.6;">Try adjusting your filters or use <strong>Find Near Me</strong> to discover what's closest.</p>
        <button onclick="resetAllFilters()" style="padding:8px 20px;border-radius:50px;border:1.5px solid var(--saffron);background:var(--saffron-light);color:var(--saffron);font-family:'Outfit',sans-serif;font-size:13px;font-weight:500;cursor:pointer;">✕ Clear all filters</button>
      </div>

      <!-- Cards rendered by JS -->
      <div id="restaurant-list"></div>
    </div>

  </div><!-- end main-content -->
</div><!-- end page-body -->

<!-- ═══════════════════════════════════════════════════
     JOIN COMMUNITY SECTION (matches homepage)
════════════════════════════════════════════════════ -->
<?php require $siteRoot . '/includes/footer.php'; ?>