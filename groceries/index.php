<?php
$pageTitle = 'Indian Grocery Stores in Singapore – Supermarkets, Wet Markets &amp; Provision Shops';
$metaDescription = 'Find Indian grocery stores in Singapore - Mustafa Centre, Karthika, Tekka Market, Sheng Siong and more. 15 stores across 5 areas, with MRT directions, opening hours and maps.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<meta name="keywords" content="Indian grocery stores Singapore, Mustafa Centre grocery, Tekka Market Singapore, Indian supermarket Singapore, Karthika Supermarket Singapore, All India Supermart, Sri Murugan Supermarket, Indian provisions Singapore, buy Indian spices Singapore, Indian wet market Singapore, where to buy curry leaves Singapore">
<link rel="canonical" href="https://www.indianinsingapore.com/groceries/">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/groceries/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Indian Grocery Stores in Singapore – Where to Shop">
<meta property="og:description" content="15 Indian grocery stores and markets in Singapore - from Mustafa Centre to suburban provisions. Filter by area, find MRT directions and opening hours.">
<meta property="og:image" content="https://indianinsingapore.com/assets/og-groceries.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Colourful Indian spices at a market in Singapore">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Indian Grocery Stores in Singapore">
<meta name="twitter:description" content="15 Indian grocery stores and markets across Singapore - from Mustafa Centre to local provisions. With MRT directions and opening hours.">
<meta name="twitter:image" content="https://indianinsingapore.com/assets/og-groceries.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://www.indianinsingapore.com/groceries/",
      "url": "https://www.indianinsingapore.com/groceries/",
      "name": "Indian Grocery Stores in Singapore",
      "description": "A curated directory of Indian grocery stores, wet markets and supermarket chains in Singapore - with opening hours and MRT directions.",
      "inLanguage": "en-SG",
      "isPartOf": { "@type": "WebSite", "@id": "https://www.indianinsingapore.com/", "url": "https://www.indianinsingapore.com/", "name": "Indian in Singapore" },
      "breadcrumb": { "@type": "BreadcrumbList", "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.indianinsingapore.com/" },
        { "@type": "ListItem", "position": 2, "name": "Flavours", "item": "https://www.indianinsingapore.com/restaurants/pure-veg-jain/" },
        { "@type": "ListItem", "position": 3, "name": "Indian Groceries", "item": "https://www.indianinsingapore.com/groceries/" }
      ]}
    },
    {
      "@type": "ItemList",
      "name": "Indian Grocery Stores in Singapore",
      "numberOfItems": 15
    }
  ]
}
</script>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Self-hosted Leaflet — no CDN dependency -->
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
  /* Core palette — canonical homepage values */
  --saffron: #E8650A; --saffron-dark: #C4530A; --saffron-light: #FFF3EA; --saffron-mid: #FFE0C8;
  --teal: #007C7C; --teal-dark: #005F5F; --teal-light: #E4F4F4;
  --green: #1E7E34; --green-light: #E8F5EC;
  --amber: #D97706; --amber-light: #FFFBEB;
  --charcoal: #1A1A2E; --charcoal-mid: #2D2D42;
  --white: #FFFFFF; --bg: #FDFAF6; --bg-card: #FFFFFF;
  --text: #1A1A1A; --text-mid: #3D3D3D; --text-light: #5A5A5A; --muted: #909090;
  --border: #E8E4DC; --border-light: #F0ECE4;
  --shadow-sm: 0 1px 4px rgba(0,0,0,0.06); --shadow-md: 0 4px 18px rgba(0,0,0,0.08);
  --radius-sm: 8px; --radius-md: 14px; --radius-lg: 20px;

  /* Category colours */
  --cat-settle: #2563EB; --cat-settle-light: #EFF6FF;
  --cat-flavours: #E8650A; --cat-flavours-light: #FFF3EA; --cat-flavours-border: #FFD4A8;
  --cat-family: #1E7E34; --cat-family-light: #E8F5EC; --cat-family-border: #BBE0C5;
  --cat-community: #9333EA; --cat-community-light: #F5F3FF; --cat-community-border: #DDD6FE;

  /* Page-specific */
  --grocery-green: #2D7A3A; --grocery-green-light: #EAF5EC;
  --card-radius: 12px;
}

html { scroll-behavior: smooth; scroll-padding-top: 200px; }
body { font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; line-height: 1.6; -webkit-font-smoothing: antialiased; }
img { max-width: 100%; display: block; }

/* ═══════════════════════════════════════════════
   2. TRICOLOR STRIPE
═══════════════════════════════════════════════ */
.top-stripe { height: 4px; background: linear-gradient(90deg, #FF9933 0%, #FF9933 33.33%, #FFFFFF 33.33%, #FFFFFF 66.66%, #138808 66.66%, #138808 100%); flex-shrink: 0; }

/* ═══════════════════════════════════════════════
   3. NAV — FULL DROPDOWN (matches homepage)
═══════════════════════════════════════════════ */
.site-nav { position: sticky; top: 0; z-index: 200; background: rgba(253,250,246,0.95); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-bottom: 1px solid var(--border); }
.nav-inner { max-width: 1140px; margin: 0 auto; padding: 0 24px; height: 62px; display: flex; align-items: center; justify-content: space-between; gap: 8px; position: relative; }
.nav-logo { text-decoration: none; display: flex; align-items: center; gap: 9px; flex-shrink: 0; }
.nav-logo-mark { font-size: 20px; line-height: 1; }
.nav-logo-text { font-family: 'Outfit', sans-serif; font-size: 14.5px; font-weight: 600; color: var(--text); white-space: nowrap; }
.nav-logo-text em { font-style: normal; color: var(--saffron); }
.nav-links { display: flex; align-items: center; gap: 4px; }
.nav-dropdown { position: relative; }
.nav-cat { display: inline-flex; align-items: center; gap: 7px; font-size: 15px; font-weight: 700; color: var(--text-mid); background: none; border: none; padding: 9px 16px; border-radius: var(--radius-sm); cursor: pointer; transition: background 0.18s, color 0.18s; white-space: nowrap; font-family: 'Outfit', sans-serif; line-height: 1; }
.nav-cat:hover, .nav-cat:focus-visible { background: var(--saffron-light); color: var(--saffron); outline: none; }
.nav-cat-arrow { font-size: 11px; opacity: 0.5; transition: transform 0.2s; display: inline-block; }
.nav-cat--active { background: var(--saffron-light); color: var(--saffron); }
.nav-dropdown.is-open .nav-cat, .nav-dropdown.is-hover .nav-cat { background: var(--saffron-light); color: var(--saffron); }
.nav-dropdown.is-open .nav-cat-arrow, .nav-dropdown.is-hover .nav-cat-arrow { transform: rotate(180deg); }
.nav-dropdown-menu { display: none; position: absolute; top: calc(100% + 8px); left: 50%; transform: translateX(-50%); background: var(--white); border: 1.5px solid var(--border); border-top: 3px solid var(--saffron); border-radius: var(--radius-md); box-shadow: 0 16px 48px rgba(0,0,0,0.14), 0 2px 8px rgba(0,0,0,0.08); min-width: 260px; padding: 10px; z-index: 300; flex-direction: column; gap: 3px; }
.nav-dropdown-menu::before { content: ''; position: absolute; top: -11px; left: 0; right: 0; height: 11px; background: transparent; }
.nav-dropdown.is-open .nav-dropdown-menu, .nav-dropdown.is-hover .nav-dropdown-menu { display: flex; }
.nav-dropdown-menu a { display: flex; align-items: center; gap: 11px; font-size: 15px; font-weight: 600; color: var(--text-mid); text-decoration: none; padding: 12px 14px; border-radius: var(--radius-sm); transition: background 0.15s, color 0.15s; }
.nav-dropdown-menu a:hover { background: var(--saffron-light); color: var(--saffron); }
.nav-dropdown-menu a[aria-current="page"] { background: var(--saffron-light); color: var(--saffron); font-weight: 700; }
.nav-dropdown-menu .menu-label { font-size: 10px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; color: var(--muted); padding: 6px 14px 4px; display: block; border-bottom: 1px solid var(--border-light); margin-bottom: 4px; }
.nav-dropdown-menu .menu-soon { display: inline-block; font-size: 8.5px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; background: var(--amber-light); color: var(--amber); border-radius: 4px; padding: 1px 6px; margin-left: auto; flex-shrink: 0; }
.nav-cta { display: inline-flex; align-items: center; gap: 7px; font-family: 'Outfit', sans-serif; font-size: 13.5px; font-weight: 700; background: var(--saffron); color: var(--white); border: none; padding: 9px 18px; border-radius: var(--radius-sm); text-decoration: none; white-space: nowrap; cursor: pointer; transition: background 0.18s, transform 0.18s, box-shadow 0.18s; box-shadow: 0 3px 12px rgba(232,101,10,0.28); flex-shrink: 0; margin-left: 6px; }
.nav-cta:hover { background: var(--saffron-dark); transform: translateY(-1px); box-shadow: 0 5px 18px rgba(232,101,10,0.38); }
.nav-cta:focus-visible { outline: 3px solid var(--saffron); outline-offset: 3px; }
.nav-hamburger { display: none; background: none; border: 1.5px solid var(--border); border-radius: var(--radius-sm); padding: 7px 11px; cursor: pointer; font-size: 17px; color: var(--text); line-height: 1; transition: border-color 0.18s; }
.nav-hamburger:hover { border-color: var(--saffron); color: var(--saffron); }
@media (max-width: 780px) {
  .nav-links { display: none; }
  .nav-links.is-open { display: flex; flex-direction: column; align-items: stretch; position: absolute; top: 63px; left: 0; right: 0; background: var(--white); border-bottom: 1px solid var(--border); padding: 10px 16px 20px; gap: 4px; box-shadow: var(--shadow-md); max-height: calc(100vh - 107px); overflow-y: auto; z-index: 300; }
  .nav-hamburger { display: block; }
  .nav-cta { display: none; }
  .nav-dropdown { width: 100%; }
  .nav-cat { width: 100%; justify-content: space-between; padding: 12px 14px; font-size: 14px; border-radius: var(--radius-sm); border: 1.5px solid var(--border-light); }
  .nav-cat:hover, .nav-cat--active, .nav-dropdown.is-open .nav-cat { border-color: var(--saffron-mid); }
  .nav-dropdown-menu { display: none; position: static; transform: none; box-shadow: none; border: none; background: var(--bg); border-radius: var(--radius-sm); margin: 4px 0 4px 16px; padding: 4px; }
  .nav-dropdown.is-open .nav-dropdown-menu { display: flex; }
  .nav-dropdown-menu a { font-size: 13px; padding: 9px 12px; }
  .nav-dropdown-menu .menu-label { display: none; }
}

/* ═══════════════════════════════════════════════
   4. LIVE TICKER
═══════════════════════════════════════════════ */
.ticker-wrap { background: #0E0E18; height: 44px; display: flex; align-items: stretch; overflow: hidden; border-bottom: 1px solid rgba(255,255,255,0.07); position: relative; z-index: 199; }
.ticker-label { display: flex; align-items: center; gap: 8px; background: var(--saffron); color: var(--white); font-size: 9px; font-weight: 800; letter-spacing: 2.2px; text-transform: uppercase; padding: 0 28px 0 20px; flex-shrink: 0; white-space: nowrap; clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%); }
.ticker-label-dot { width: 6px; height: 6px; background: rgba(255,255,255,0.9); border-radius: 50%; animation: pulseDot 2s ease-in-out infinite; flex-shrink: 0; }
@keyframes pulseDot { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.35; transform: scale(0.75); } }
.ticker-viewport { flex: 1; overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent 0%, black 3%, black 97%, transparent 100%); mask-image: linear-gradient(90deg, transparent 0%, black 3%, black 97%, transparent 100%); }
.ticker-track { display: inline-flex; align-items: center; height: 44px; animation: tickerScroll 30s linear infinite; will-change: transform; }
.ticker-track:hover { animation-play-state: paused; }
@keyframes tickerScroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.ticker-item { display: inline-flex; align-items: center; gap: 10px; padding: 0 24px; white-space: nowrap; height: 100%; }
.ticker-item__tag { font-size: 8.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; padding: 2px 7px; border-radius: 4px; line-height: 1.6; flex-shrink: 0; }
.tag--fx { background: rgba(99,179,237,0.18); color: #90cdf4; } .tag--gold { background: rgba(246,173,85,0.18); color: #f6ad55; } .tag--index { background: rgba(104,211,145,0.18); color: #68d391; } .tag--sky { background: rgba(154,230,180,0.18); color: #9ae6b4; } .tag--psi { background: rgba(197,191,255,0.18); color: #c3b5fd; }
.ticker-item__label { font-size: 11px; font-weight: 500; color: rgba(255,255,255,0.55); letter-spacing: 0.2px; }
.ticker-item__value { font-size: 13px; font-weight: 700; color: #FFFFFF; font-variant-numeric: tabular-nums; letter-spacing: -0.2px; }
.ticker-item__change { font-size: 11.5px; font-weight: 700; font-variant-numeric: tabular-nums; }
.ticker-item__change--up { color: #68d391; } .ticker-item__change--down { color: #fc8181; } .ticker-item__change--flat { color: rgba(255,255,255,0.3); }
.ticker-sep { display: inline-block; width: 3px; height: 3px; border-radius: 50%; background: rgba(255,255,255,0.18); flex-shrink: 0; margin: 0 4px; }
.ticker-loading { font-size: 11px; color: rgba(255,255,255,0.28); padding: 0 28px; letter-spacing: 0.5px; animation: shimmer 1.5s ease-in-out infinite; }
@keyframes shimmer { 0%, 100% { opacity: 0.28; } 50% { opacity: 0.6; } }

/* ═══════════════════════════════════════════════
   5. JOIN COMMUNITY SECTION (matches homepage)
═══════════════════════════════════════════════ */
.join-section { background: linear-gradient(135deg, #1A1A2E 0%, #2D2D42 50%, #1A1A2E 100%); padding: 80px 0 88px; position: relative; overflow: hidden; }
.join-section::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.8' fill='%23E8650A' fill-opacity='0.06'/%3E%3C/svg%3E"); pointer-events: none; }
.join-section::after { content: ''; position: absolute; top: -120px; right: -100px; width: 500px; height: 500px; border-radius: 50%; background: radial-gradient(circle, rgba(232,101,10,0.12) 0%, transparent 65%); pointer-events: none; }
.join-container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }
.join-inner { display: grid; grid-template-columns: 1fr; gap: 48px; position: relative; z-index: 1; }
@media (min-width: 840px) { .join-inner { grid-template-columns: 1fr 1fr; align-items: center; gap: 64px; } }
.join-eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--saffron); background: rgba(232,101,10,0.12); border: 1px solid rgba(232,101,10,0.25); border-radius: 30px; padding: 5px 16px; margin-bottom: 24px; }
.join-eyebrow-dot { width: 6px; height: 6px; background: var(--saffron); border-radius: 50%; animation: pulseDot 2s ease-in-out infinite; }
.join-h2 { font-family: 'Cormorant Garamond', serif; font-size: clamp(32px, 4.5vw, 52px); font-weight: 700; line-height: 1.08; letter-spacing: -0.025em; color: var(--white); margin-bottom: 18px; }
.join-h2 span { color: var(--saffron); }
.join-desc { font-size: 15px; color: rgba(255,255,255,0.62); line-height: 1.8; margin-bottom: 28px; max-width: 440px; }
.join-perks { display: flex; flex-direction: column; gap: 12px; }
.join-perk { display: flex; align-items: flex-start; gap: 12px; }
.join-perk-icon { font-size: 18px; line-height: 1; flex-shrink: 0; margin-top: 1px; }
.join-perk-text { font-size: 13.5px; color: rgba(255,255,255,0.7); line-height: 1.55; }
.join-perk-text strong { color: rgba(255,255,255,0.92); font-weight: 600; }
.join-form-card { background: var(--white); border-radius: var(--radius-lg); padding: 36px 32px 32px; box-shadow: 0 24px 64px rgba(0,0,0,0.35), 0 4px 12px rgba(0,0,0,0.15); }
.join-form-title { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: var(--text); letter-spacing: -0.02em; margin-bottom: 6px; }
.join-form-subtitle { font-size: 13px; color: var(--text-light); line-height: 1.55; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border-light); }
.join-form { display: flex; flex-direction: column; gap: 14px; }
.join-field { display: flex; flex-direction: column; gap: 5px; }
.join-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 480px) { .join-field-row { grid-template-columns: 1fr; } }
.join-label { font-size: 11.5px; font-weight: 700; letter-spacing: 0.5px; color: var(--text-mid); text-transform: uppercase; }
.join-label span { color: var(--saffron); margin-left: 2px; }
.join-input, .join-select { width: 100%; padding: 12px 14px; font-family: 'Outfit', sans-serif; font-size: 14px; color: var(--text); background: var(--bg); border: 1.5px solid var(--border); border-radius: var(--radius-sm); outline: none; transition: border-color 0.18s, background 0.18s, box-shadow 0.18s; appearance: none; -webkit-appearance: none; }
.join-input::placeholder { color: var(--muted); }
.join-input:focus, .join-select:focus { border-color: var(--saffron); background: var(--white); box-shadow: 0 0 0 3px rgba(232,101,10,0.1); }
.join-phone-wrap { position: relative; display: flex; }
.join-phone-code { padding: 0 8px 0 10px; background: var(--border-light); border: 1.5px solid var(--border); border-right: none; border-radius: var(--radius-sm) 0 0 var(--radius-sm); font-size: 13px; font-weight: 600; color: var(--text-mid); white-space: nowrap; flex-shrink: 0; cursor: pointer; appearance: none; -webkit-appearance: none; font-family: 'Outfit', sans-serif; outline: none; min-width: 90px; transition: border-color 0.18s; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23909090'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 8px center; padding-right: 22px; }
.join-phone-code:focus { border-color: var(--saffron); }
.join-phone-wrap .join-input { border-radius: 0 var(--radius-sm) var(--radius-sm) 0; border-left: none; flex: 1; min-width: 0; }
.join-phone-wrap .join-input:focus { border-left: none; }
.join-select-wrap { position: relative; }
.join-select-wrap::after { content: '▾'; position: absolute; right: 13px; top: 50%; transform: translateY(-50%); font-size: 11px; color: var(--muted); pointer-events: none; }
.join-select { padding-right: 32px; cursor: pointer; }
.join-submit { width: 100%; padding: 15px 24px; font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; background: var(--saffron); color: var(--white); border: none; border-radius: var(--radius-sm); cursor: pointer; transition: background 0.2s, transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 18px rgba(232,101,10,0.32); margin-top: 4px; display: flex; align-items: center; justify-content: center; gap: 8px; }
.join-submit:hover { background: var(--saffron-dark); transform: translateY(-1px); box-shadow: 0 7px 24px rgba(232,101,10,0.42); }
.join-submit:focus-visible { outline: 3px solid var(--saffron); outline-offset: 3px; }
.join-submit-icon { font-size: 17px; }
.join-privacy { text-align: center; font-size: 11.5px; color: var(--muted); line-height: 1.5; margin-top: 4px; }
.join-success { display: none; flex-direction: column; align-items: center; text-align: center; padding: 20px 0 8px; gap: 14px; }
.join-success.is-visible { display: flex; }
.join-success-icon { font-size: 48px; line-height: 1; }
.join-success-title { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: var(--text); line-height: 1.15; }
.join-success-text { font-size: 14px; color: var(--text-light); line-height: 1.7; max-width: 320px; }
.join-form-inner.is-hidden { display: none; }

/* ═══════════════════════════════════════════════
   6. MODAL OVERLAY (matches homepage)
═══════════════════════════════════════════════ */
.modal-overlay { position: fixed; inset: 0; z-index: 1000; background: rgba(15,15,25,0.72); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; padding: 16px; opacity: 0; pointer-events: none; transition: opacity 0.35s cubic-bezier(0.22,1,0.36,1); }
.modal-overlay.is-visible { opacity: 1; pointer-events: all; }
.modal-box { background: var(--white); border-radius: var(--radius-lg); width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 32px 80px rgba(0,0,0,0.45); transform: translateY(28px) scale(0.97); transition: transform 0.38s cubic-bezier(0.22,1,0.36,1); position: relative; }
.modal-overlay.is-visible .modal-box { transform: translateY(0) scale(1); }
.modal-box::before { content: ''; display: block; height: 5px; background: linear-gradient(90deg, #FF9933 0%, #E8650A 50%, #138808 100%); border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
.modal-close { position: absolute; top: 14px; right: 16px; background: var(--border-light); border: none; border-radius: 50%; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; color: var(--text-light); line-height: 1; transition: background 0.18s, color 0.18s; }
.modal-close:hover { background: var(--saffron-light); color: var(--saffron); }
.modal-close:focus-visible { outline: 3px solid var(--saffron); outline-offset: 2px; }
.modal-content { padding: 28px 28px 24px; }
@media (max-width: 480px) { .modal-content { padding: 20px 18px 18px; } }
.modal-eyebrow { display: inline-flex; align-items: center; gap: 7px; font-size: 9.5px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; color: var(--saffron); background: var(--saffron-light); border: 1px solid var(--saffron-mid); border-radius: 20px; padding: 4px 13px; margin-bottom: 14px; }
.modal-h2 { font-family: 'Cormorant Garamond', serif; font-size: clamp(24px, 4vw, 32px); font-weight: 700; color: var(--text); line-height: 1.12; letter-spacing: -0.02em; margin-bottom: 8px; }
.modal-h2 span { color: var(--saffron); }
.modal-desc { font-size: 13.5px; color: var(--text-light); line-height: 1.65; margin-bottom: 20px; }
.modal-dismiss { display: block; width: 100%; text-align: center; font-size: 12px; color: var(--muted); margin-top: 10px; cursor: pointer; background: none; border: none; font-family: 'Outfit', sans-serif; padding: 4px; transition: color 0.18s; }
.modal-dismiss:hover { color: var(--text-light); }

/* ═══════════════════════════════════════════════
   7. FOOTER — 5-COLUMN (matches homepage)
═══════════════════════════════════════════════ */
.site-footer { background: #111118; color: rgba(255,255,255,0.65); padding: 56px 0 32px; margin-top: auto; }
.footer-container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }
.footer-grid { display: grid; grid-template-columns: 1fr; gap: 40px; padding-bottom: 44px; border-bottom: 1px solid rgba(255,255,255,0.09); margin-bottom: 28px; }
@media (min-width: 640px) { .footer-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 960px) { .footer-grid { grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr; } }
.footer-logo { display: flex; align-items: center; gap: 9px; text-decoration: none; margin-bottom: 14px; }
.footer-logo-flag { font-size: 20px; }
.footer-logo-text { font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; color: var(--white); }
.footer-logo-text em { font-style: normal; color: var(--saffron); }
.footer-brand-desc { font-size: 13px; color: rgba(255,255,255,0.45); line-height: 1.7; max-width: 260px; }
.footer-col-header { display: flex; align-items: center; gap: 7px; font-size: 10.5px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; margin-bottom: 18px; }
.footer-col-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.footer-col-dot--settle   { background: var(--cat-settle); }
.footer-col-dot--flavours { background: var(--cat-flavours); }
.footer-col-dot--family   { background: var(--cat-family); }
.footer-col-dot--community{ background: var(--cat-community); }
.footer-col-header span { color: rgba(255,255,255,0.35); }
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 11px; }
.footer-col a { font-size: 13.5px; color: rgba(255,255,255,0.58); text-decoration: none; transition: color 0.18s; display: inline-flex; align-items: center; gap: 7px; }
.footer-col a:hover { color: var(--saffron); }
.footer-col a .soon-pill { font-size: 8.5px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; background: rgba(217,119,6,0.2); color: #F6AD55; border-radius: 4px; padding: 1px 6px; }
.footer-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; font-size: 12px; color: rgba(255,255,255,0.28); }
.footer-bottom a { color: rgba(255,255,255,0.35); text-decoration: none; transition: color 0.18s; }
.footer-bottom a:hover { color: var(--saffron); }
.footer-made { display: flex; align-items: center; gap: 6px; font-size: 12px; color: rgba(255,255,255,0.28); }

/* ═══════════════════════════════════════════════
   8. PAGE HERO (light cream, preserved exactly)
═══════════════════════════════════════════════ */
.hero { background: var(--bg); padding: 64px 24px 56px; text-align: center; position: relative; overflow: hidden; }
.hero::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse 80% 50% at 50% -5%, rgba(232,101,10,0.09) 0%, transparent 60%), radial-gradient(ellipse 40% 30% at 85% 90%, rgba(0,124,124,0.06) 0%, transparent 55%), url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='%23E8650A' fill-opacity='0.04'/%3E%3C/svg%3E"); pointer-events: none; z-index: 0; }
.hero-inner { position: relative; z-index: 1; max-width: 640px; margin: 0 auto; }
.hero-inner > * { animation: fadeSlideUp 0.65s cubic-bezier(0.22,1,0.36,1) both; }
.hero-inner > *:nth-child(1) { animation-delay: 0.05s; } .hero-inner > *:nth-child(2) { animation-delay: 0.15s; } .hero-inner > *:nth-child(3) { animation-delay: 0.25s; } .hero-inner > *:nth-child(4) { animation-delay: 0.35s; } .hero-inner > *:nth-child(5) { animation-delay: 0.45s; } .hero-inner > *:nth-child(6) { animation-delay: 0.55s; }
@keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.hero-eyebrow { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: 2.2px; text-transform: uppercase; color: var(--saffron); margin-bottom: 18px; }
h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(34px, 6vw, 58px); font-weight: 700; line-height: 1.1; letter-spacing: -0.025em; color: var(--text); margin-bottom: 16px; }
h1 .c-saffron { color: var(--saffron); } h1 .c-teal { color: var(--teal); }
.hero-divider { width: 44px; height: 3px; background: var(--saffron); border-radius: 2px; margin: 0 auto 20px; }
.hero-copy { font-size: clamp(14px, 2.2vw, 16.5px); color: var(--text-light); line-height: 1.75; max-width: 480px; margin: 0 auto 28px; }
.hero-stats { display: inline-flex; align-items: stretch; border: 1.5px solid var(--border); border-radius: var(--radius-md); background: var(--white); overflow: hidden; margin-bottom: 28px; box-shadow: var(--shadow-sm); }
.stat-pill { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 12px 22px; border-right: 1.5px solid var(--border); }
.stat-pill:last-child { border-right: none; }
.stat-num { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: var(--saffron); line-height: 1; margin-bottom: 3px; }
.stat-lbl { font-size: 10px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.6px; white-space: nowrap; }
@media (max-width: 400px) { .hero-stats { flex-wrap: wrap; } .stat-pill { padding: 9px 14px; flex: 1 0 33%; border-right-color: transparent; border-bottom: 1.5px solid var(--border); } .stat-pill:nth-child(3) { border-bottom: none; } .stat-num { font-size: 22px; } }
.hero-ctas { display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 22px; }
.btn-hero-primary { display: inline-flex; align-items: center; gap: 8px; font-family: 'Outfit', sans-serif; font-size: 14px; font-weight: 600; padding: 13px 28px; background: var(--saffron); color: var(--white); border: 1.5px solid var(--saffron); border-radius: var(--radius-sm); text-decoration: none; cursor: pointer; transition: background 0.2s, transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 16px rgba(232,101,10,0.28); }
.btn-hero-primary:hover { background: var(--saffron-dark); border-color: var(--saffron-dark); transform: translateY(-1px); box-shadow: 0 7px 22px rgba(232,101,10,0.36); }
.btn-hero-secondary { display: inline-flex; align-items: center; gap: 8px; font-family: 'Outfit', sans-serif; font-size: 13.5px; font-weight: 500; padding: 12px 22px; background: transparent; color: var(--text-mid); border: 1.5px solid var(--border); border-radius: var(--radius-sm); text-decoration: none; cursor: pointer; transition: background 0.2s, color 0.2s, border-color 0.2s; }
.btn-hero-secondary:hover { background: var(--saffron-light); color: var(--saffron); border-color: var(--saffron-mid); }
.hero-proof { display: flex; align-items: center; justify-content: center; gap: 18px; flex-wrap: wrap; }
.proof-item { display: flex; align-items: center; gap: 6px; font-size: 11.5px; color: var(--text-light); }
.proof-dot { width: 5px; height: 5px; background: var(--grocery-green); border-radius: 50%; flex-shrink: 0; }
.wa-share { text-align: center; padding: 14px 24px; background: var(--bg); border-bottom: 1px solid var(--border); }
.wa-btn { display: inline-flex; align-items: center; gap: 8px; background: #25D366; color: #fff; border: none; border-radius: 50px; padding: 9px 20px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; }
.wa-btn:hover { background: #1ebe5c; }
.info-banner { background: #FFFDE8; border-bottom: 1px solid #E5D980; padding: 10px 24px; text-align: center; font-size: 12px; color: #5A4F00; }
.info-banner a { color: var(--saffron); font-weight: 600; text-decoration: none; }
.info-banner a:hover { text-decoration: underline; }

/* ═══════════════════════════════════════════════
   9. PAGE BODY + FILTER SIDEBAR
═══════════════════════════════════════════════ */
.page-body { display: flex; max-width: 1100px; margin: 0 auto; padding: 0 20px 48px; gap: 28px; align-items: flex-start; }
.filter-sidebar { width: 220px; flex-shrink: 0; position: sticky; top: 110px; background: var(--white); border: 1px solid var(--border); border-radius: 14px; padding: 20px 16px; margin-top: 28px; }
.filter-sidebar h3 { font-family: 'Cormorant Garamond', serif; font-size: 17px; font-weight: 600; color: var(--text); margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.filter-reset { font-family: 'Outfit', sans-serif; font-size: 11px; color: var(--saffron); background: none; border: none; cursor: pointer; font-weight: 500; padding: 0; }
.filter-reset:hover { text-decoration: underline; }
.filter-group { margin-bottom: 20px; }
.filter-group-label { font-size: 9.5px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; display: block; }
.filter-chip { display: block; width: 100%; text-align: left; padding: 7px 10px; border-radius: 7px; border: none; background: none; font-family: 'Outfit', sans-serif; font-size: 12.5px; cursor: pointer; color: var(--text-light); transition: all 0.15s; margin-bottom: 2px; }
.filter-chip:hover { background: var(--saffron-light); color: var(--saffron); }
.filter-chip.active { background: var(--saffron); color: #fff; font-weight: 500; }
.filter-chip.active-area { background: var(--grocery-green); color: #fff; font-weight: 500; }
.filter-divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }
.main-content { flex: 1; min-width: 0; padding-top: 28px; }

/* MAP PANEL */
.map-panel { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-md); margin-bottom: 20px; overflow: hidden; }
.map-toggle-btn { width: 100%; padding: 13px 16px; border: none; background: transparent; font-family: 'Outfit', sans-serif; font-size: 13px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; color: var(--text-light); }
.map-toggle-btn:hover { color: var(--saffron); }
#map { width: 100%; height: 300px; border-top: 1px solid var(--border); }
.near-me-bar { margin-bottom: 16px; }
.near-me-btn { width: 100%; padding: 11px; background: var(--grocery-green); color: #fff; border: none; border-radius: var(--radius-sm); font-size: 13px; font-family: 'Outfit', sans-serif; cursor: pointer; font-weight: 500; transition: background 0.2s; }
.near-me-btn:hover { background: #255f2f; }
.near-me-btn:disabled { background: #aaa; cursor: default; }
.near-me-result { display: none; background: var(--grocery-green-light); border: 1.5px solid var(--grocery-green); border-radius: var(--radius-sm); padding: 14px 16px; margin-top: 10px; }
.near-me-result.visible { display: block; }
.near-me-result__title { font-size: 11px; font-weight: 700; color: var(--grocery-green); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
.near-me-result__list { display: flex; flex-direction: column; gap: 6px; }
.near-me-result__item { display: flex; align-items: center; justify-content: space-between; background: #fff; border: 1px solid #C8E6C9; border-radius: 8px; padding: 9px 12px; cursor: pointer; transition: border-color 0.15s, box-shadow 0.15s; text-decoration: none; }
.near-me-result__item:hover { border-color: var(--grocery-green); box-shadow: 0 2px 8px rgba(45,122,58,0.12); }
.near-me-result__item-name { font-size: 13px; font-weight: 600; color: var(--text); flex: 1; }
.near-me-result__item-type { font-size: 11px; color: var(--muted); margin-top: 1px; }
.near-me-badge { font-size: 11px; font-weight: 700; color: var(--grocery-green); background: #C8E6C9; border-radius: 20px; padding: 2px 9px; white-space: nowrap; flex-shrink: 0; margin-left: 10px; }
.near-me-result__dismiss { width: 100%; margin-top: 10px; padding: 7px; background: none; border: 1px solid #C8E6C9; border-radius: 6px; font-size: 12px; color: var(--grocery-green); cursor: pointer; font-family: 'Outfit', sans-serif; }
.near-me-result__dismiss:hover { background: var(--grocery-green-light); }
.distance-chip { font-size: 11px; background: #E8F5E9; color: var(--grocery-green); border: 1px solid #C8E6C9; border-radius: 20px; padding: 2px 8px; margin-left: 6px; font-weight: 600; }
.map-legend { display: flex; flex-wrap: wrap; gap: 12px; padding: 10px 16px; font-size: 11px; color: var(--muted); border-top: 1px solid var(--border); }
.legend-item { display: flex; align-items: center; gap: 5px; }
.legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

/* SEARCH + STORE LISTING */
.search-bar { display: flex; gap: 10px; align-items: center; margin-bottom: 10px; }
.search-wrap { position: relative; flex: 1; }
.search-wrap input { width: 100%; padding: 10px 36px 10px 38px; border: 1.5px solid var(--border); border-radius: 50px; font-family: 'Outfit', sans-serif; font-size: 14px; background: var(--white); outline: none; transition: border-color 0.2s; }
.search-wrap input:focus { border-color: var(--saffron); }
.search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; }
.search-clear { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 16px; color: var(--muted); display: none; }
.search-clear.visible { display: block; }
.open-now-btn { padding: 9px 16px; border-radius: 50px; border: 1.5px solid var(--border); background: var(--white); font-size: 13px; cursor: pointer; white-space: nowrap; font-family: 'Outfit', sans-serif; display: flex; align-items: center; gap: 6px; transition: all 0.18s; }
.open-now-btn .dot { width: 8px; height: 8px; border-radius: 50%; background: #ccc; transition: background 0.2s; }
.open-now-btn.active .dot { background: var(--grocery-green); }
.open-now-btn.active { border-color: var(--grocery-green); color: var(--grocery-green); }
.list-panel h2 { font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; margin-bottom: 16px; margin-top: 24px; }
.count-badge { font-size: 12px; background: var(--saffron-light); color: var(--saffron); padding: 2px 10px; border-radius: 50px; font-weight: 500; }
.area-section { margin-bottom: 28px; }
.area-title { font-family: 'Cormorant Garamond', serif; font-size: 17px; font-weight: 600; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.8px; display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--border); }
.area-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }

/* STORE CARDS */
.store-card { background: var(--white); border: 1px solid var(--border); border-left: 3px solid var(--border); border-radius: var(--card-radius); padding: 16px 18px; margin-bottom: 12px; cursor: pointer; transition: all 0.2s; }
.store-card:hover, .store-card:focus { border-color: var(--saffron); box-shadow: 0 4px 20px rgba(232,101,10,0.08); transform: translateY(-1px); outline: none; }
.store-card.chain-card { border-left-color: var(--grocery-green); }
.store-card.chain-card:hover, .store-card.chain-card:focus { border-color: var(--grocery-green); box-shadow: 0 4px 20px rgba(45,122,58,0.08); }
.card-header { display: flex; align-items: baseline; gap: 8px; flex-wrap: wrap; margin-bottom: 4px; }
.card-name { font-weight: 600; font-size: 15px; flex: 1; min-width: 120px; }
.card-rating { font-size: 12px; color: var(--muted); margin-left: auto; }
.open-badge, .closed-badge { font-size: 11px; padding: 2px 8px; border-radius: 20px; font-weight: 600; margin-left: 6px; }
.open-badge { background: var(--grocery-green-light); color: var(--grocery-green); }
.closed-badge { background: #FFF0EE; color: #C0392B; }
.card-address { font-size: 12px; color: var(--muted); margin-bottom: 8px; }
.badges { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 8px; }
.badge { font-size: 11px; padding: 2px 9px; border-radius: 20px; }
.badge-supermarket { background: #E8F5E9; color: #1B5E20; border: 1px solid #C8E6C9; }
.badge-wetmarket { background: #FFF3E8; color: #BF360C; border: 1px solid #FFCCBC; }
.badge-provision { background: #FFF8E1; color: #E65100; border: 1px solid #FFE0B2; }
.badge-chain { background: #E3F2FD; color: #0D47A1; border: 1px solid #BBDEFB; }
.badge-24hrs { background: #1A1A1A; color: #FFD700; border: none; font-weight: 700; letter-spacing: 0.3px; }
.badge-fresh { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
.badge-puja { background: #FFF8E1; color: #F57F17; border: 1px solid #FFE082; }
.badge-bulk { background: #E8EAF6; color: #283593; border: 1px solid #C5CAE9; }
.badge-parking { background: #F5F5F5; color: #424242; border: 1px solid #E0E0E0; }
.badge-online-order { background: #F3E5F5; color: #7B1FA2; border: 1px solid #E1BEE7; }
.badge-early { background: #E3F2FD; color: #0D47A1; border: 1px solid #BBDEFB; }
.card-desc-toggle { display: flex; align-items: center; width: 100%; background: none; border: none; border-top: 1px solid var(--border); padding: 11px 0; cursor: pointer; font-family: 'Outfit', sans-serif; font-size: 13px; font-weight: 600; color: var(--saffron); margin-top: 8px; margin-bottom: 0; gap: 8px; line-height: 1; }
.card-desc-toggle .toggle-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--saffron); flex-shrink: 0; display: inline-block; }
.card-desc-toggle .toggle-label { flex: 1; text-align: left; }
.card-desc-toggle .toggle-arrow { font-size: 13px; transition: transform 0.25s; display: inline-block; color: var(--saffron); flex-shrink: 0; }
.card-desc-toggle[aria-expanded="true"] .toggle-arrow { transform: rotate(180deg); }
.card-desc-toggle:hover { opacity: 0.82; }
.card-desc-body { font-size: 12px; color: var(--text-light); line-height: 1.6; padding: 0; overflow: hidden; max-height: 0; opacity: 0; transition: max-height 0.35s ease, opacity 0.25s ease, padding 0.35s ease; }
.card-desc-body.open { max-height: 400px; padding: 6px 0 12px; opacity: 1; }
.card-info { font-size: 12px; color: var(--text-light); display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 6px; }
.nearby-row { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 10px; }
.nearby-chip { font-size: 11px; background: var(--bg); border: 1px solid var(--border); border-radius: 20px; padding: 2px 9px; color: var(--muted); }
.nearby-chip.mrt { background: #1A1A1A; color: #fff; border: none; display: flex; align-items: center; gap: 4px; }
.mrt-badge { font-size: 10px; font-weight: 700; padding: 1px 5px; border-radius: 3px; }
.card-actions { display: flex; gap: 10px; margin-top: 12px; }
.card-link { flex: 1; text-align: center; font-size: 13px; font-weight: 500; padding: 11px 8px; border-radius: 50px; border: 1.5px solid var(--border); text-decoration: none; color: var(--text-light); transition: all 0.18s; font-family: 'Outfit', sans-serif; }
.card-link:hover { opacity: 0.88; }
.maps-btn { background: var(--white); border-color: var(--border); color: var(--text-light); }
.maps-btn:hover { border-color: var(--text-light); }
.web-btn { background: var(--saffron); border-color: var(--saffron); color: #fff; }
.web-btn:hover { background: #d45a08; border-color: #d45a08; color: #fff; }
.chain-outlets { font-size: 11px; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px; margin-bottom: 10px; color: var(--text-light); line-height: 1.6; }
.chain-outlets strong { color: var(--text); }
.chain-outlets a { color: var(--saffron); text-decoration: none; }
.chain-outlets a:hover { text-decoration: underline; }
.no-results { text-align: center; padding: 48px 24px; color: var(--muted); display: none; flex-direction: column; align-items: center; }
.no-results .emoji { font-size: 36px; margin-bottom: 12px; }
.back-to-top { position: fixed; bottom: 28px; right: 24px; width: 44px; height: 44px; background: var(--saffron); color: #fff; border: none; border-radius: 50%; font-size: 20px; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,0.2); opacity: 0; transform: translateY(12px); transition: opacity 0.3s, transform 0.3s; z-index: 999; display: flex; align-items: center; justify-content: center; }
.back-to-top.visible { opacity: 1; transform: translateY(0); }

/* RESPONSIVE */
@media (max-width: 700px) {
  .page-body { flex-direction: column; padding: 0 12px 32px; gap: 0; }
  .filter-sidebar { width: 100%; position: static; border-radius: 10px; margin-top: 12px; }
  .filter-chip { display: inline-flex; width: auto; margin-right: 4px; margin-bottom: 4px; }
  .main-content { padding-top: 12px; }
}
</style>
PAGE_STYLES;
$navActiveGroup = 'flavours';
$navCurrentItem = 'groceries';
$navShowFamilySoon = true;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
          <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Don't navigate Singapore alone — join Indians who share the best grocery tips, new store finds and WhatsApp groups for weekly fresh produce orders.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:28px;font-style:italic;">Think of us as that well-connected friend who knows where curry leaves are cheapest on a Saturday morning, and which provision shop does the best bulk jeera prices in the neighbourhood.</p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox — and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'groceries-page-inline';
$joinErrorHtml = '⚠️ Network error — please try again';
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
                'html' => '🏦 Finance &amp; Banking',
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
                'current' => false,
            ],
            [
                'href' => '/groceries/',
                'html' => '🛒 Grocery Stores',
                'id' => '',
                'ariaLabel' => '',
                'current' => true,
            ],
            [
                'href' => '#',
                'html' => '🛒 Know a store we missed?',
                'id' => 'footerGroceryTip',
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
⚠️ Verify hours &amp; availability before visiting — details change without notice. &nbsp;·&nbsp; Last updated March 2026 &nbsp;·&nbsp; &copy; 2026 indianinsingapore.com
FOOTER_BOTTOM_TEXT;
$footerBottomCalloutHtml = <<<'FOOTER_BOTTOM_CALLOUT'
<a href="mailto:hey@indianinsingapore.com?subject=Suggestion%20for%20IndianInSingapore.com" style="display:inline-flex;align-items:center;gap:6px;background:rgba(232,101,10,0.15);color:#FFB27A;border:1px solid rgba(232,101,10,0.35);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:600;text-decoration:none;letter-spacing:0.2px;transition:background 0.18s,color 0.18s;" onmouseover="this.style.background='rgba(232,101,10,0.28)';this.style.color='#FFCFA0'" onmouseout="this.style.background='rgba(232,101,10,0.15)';this.style.color='#FFB27A'">💡 Have a suggestion, guide or tip to share?</a>
FOOTER_BOTTOM_CALLOUT;
$mailLinkMap = [
    'footerGroceryTip' => '?subject=Grocery%20Store%20Suggestion%20for%20IndianInSingapore.com',
];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'groceries-page-modal';
$modalErrorHtml = '⚠️ Network error — please try again';
$pageScripts = <<<'PAGE_SCRIPTS'
<script defer>
(function(){
  var FINNHUB_KEY='d6rrithr01qrri5594t0d6rrithr01qrri5594tg';
  function fmt(n,dec){ if(n==null||isNaN(n)) return '--'; return Number(n).toLocaleString('en-SG',{minimumFractionDigits:dec,maximumFractionDigits:dec}); }
  function changeBadge(pct){ if(pct==null||isNaN(pct)) return ''; var cls=pct>0?'up':pct<0?'down':'flat',sign=pct>0?'▲':pct<0?'▼':'—'; return ' <span class="ticker-item__change ticker-item__change--'+cls+'">'+sign+' '+Math.abs(pct).toFixed(2)+'%</span>'; }
  function sep(){ return '<span class="ticker-sep" aria-hidden="true"></span>'; }
  function makeItem(tagClass,tagText,label,valueHtml){ return '<span class="ticker-item" role="listitem"><span class="ticker-item__tag '+tagClass+'">'+tagText+'</span><span class="ticker-item__label">'+label+'</span><span class="ticker-item__value">'+valueHtml+'</span></span>'+sep(); }
  function safeFetch(url,ms){ ms=ms||8000; return new Promise(function(resolve){ var t=setTimeout(function(){resolve(null);},ms); fetch(url).then(function(r){return r.ok?r.json():null;}).then(function(d){clearTimeout(t);resolve(d);}).catch(function(){clearTimeout(t);resolve(null);}); }); }
  function cleanForecast(raw){ if(!raw) return null; var map={'Thundery Showers':'Thunderstorms','Heavy Thundery Showers':'Heavy Thunder','Heavy Thundery Showers with Gusty Winds':'Gusty Thunder','Light Rain':'Light Rain','Moderate Rain':'Moderate Rain','Heavy Rain':'Heavy Rain','Showers':'Showers','Passing Showers':'Passing Showers','Light Showers':'Light Showers','Partly Cloudy (Day)':'Partly Cloudy','Partly Cloudy (Night)':'Partly Cloudy','Cloudy':'Cloudy','Overcast':'Overcast','Fair (Day)':'Sunny','Fair (Night)':'Clear','Fair & Warm':'Sunny & Warm','Windy':'Windy','Hazy':'Hazy'}; return map[raw]||raw; }
  Promise.all([safeFetch('https://open.er-api.com/v6/latest/SGD'),safeFetch('https://api.gold-api.com/price/XAU'),safeFetch('https://finnhub.io/api/v1/quote?symbol=%5EBSESN&token='+FINNHUB_KEY),safeFetch('https://finnhub.io/api/v1/quote?symbol=%5ESTI&token='+FINNHUB_KEY),safeFetch('https://api.data.gov.sg/v1/environment/2-hour-weather-forecast'),safeFetch('https://api.data.gov.sg/v1/environment/air-temperature'),safeFetch('https://api.data.gov.sg/v1/environment/psi')]).then(function(res){
    var fx=res[0],gold=res[1],sensex=res[2],sti=res[3],weather=res[4],temp=res[5],psi=res[6],items=[];
    if(fx&&fx.rates&&fx.rates.INR) items.push(makeItem('tag--fx','FX','SGD / INR','₹'+fmt(fx.rates.INR,2)));
    if(fx&&fx.rates&&fx.rates.USD) items.push(makeItem('tag--fx','FX','SGD / USD','US$'+fmt(fx.rates.USD,4)));
    if(gold&&gold.price&&fx&&fx.rates&&fx.rates.USD){ var spot=(gold.price/fx.rates.USD)/31.1035; items.push(makeItem('tag--gold','GOLD','22K / 24K per gram','S$'+fmt(spot*0.916*1.05,2)+'  ·  S$'+fmt(spot*1.05,2))); }
    if(sensex&&sensex.c&&sensex.c>0) items.push(makeItem('tag--index','INDEX','Sensex',fmt(sensex.c,0)+changeBadge(sensex.dp)));
    if(sti&&sti.c&&sti.c>0) items.push(makeItem('tag--index','INDEX','STI',fmt(sti.c,0)+changeBadge(sti.dp)));
    if(weather&&weather.items&&weather.items[0]&&weather.items[0].forecasts){ var forecasts=weather.items[0].forecasts,sg=forecasts.find(function(f){return f.area&&f.area.toLowerCase().indexOf('city')>-1;})||forecasts.find(function(f){return f.area&&f.area.toLowerCase().indexOf('central')>-1;})||forecasts[0],avgTemp=null; if(temp&&temp.items&&temp.items[0]&&temp.items[0].readings){ var readings=temp.items[0].readings; if(readings.length){var sum=readings.reduce(function(a,r){return a+r.value;},0);avgTemp=sum/readings.length;}} if(sg&&sg.forecast){var ft=cleanForecast(sg.forecast),ts=avgTemp!==null?fmt(avgTemp,1)+'°C':''; items.push(makeItem('tag--sky','WEATHER','Singapore',ts?ts+'  '+ft:ft));}}
    if(psi&&psi.items&&psi.items[0]){var r=psi.items[0].readings,pv=r&&r.psi_twenty_four_hourly?r.psi_twenty_four_hourly.national:null; if(pv!=null){var pl=pv<=50?'Good':pv<=100?'Moderate':pv<=200?'Unhealthy':'Hazardous'; items.push(makeItem('tag--psi','AIR','PSI 24hr',pv+' · '+pl));}}
    var html=items.filter(Boolean).join(''); if(!html) html=makeItem('tag--fx','DATA','Market','Unavailable');
    var track=document.getElementById('tickerTrack'); if(!track) return;
    track.innerHTML='<span role="list" style="display:inline-flex;align-items:center;height:44px;">'+html+html+'</span>';
  }).catch(function(e){console.warn('Ticker error:',e);});
}());
</script>

<script>
document.getElementById('totalCount').textContent = document.querySelectorAll('.store-card').length;
document.getElementById('visibleCount').textContent = document.querySelectorAll('.store-card').length + ' shown';

var DAY_NAMES=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
function parseTimeToMins(str){var parts=str.trim().split(':');return parseInt(parts[0],10)*60+(parts.length>1?parseInt(parts[1],10):0);}
function dayInSpec(dayIdx,spec){var s=spec.trim();if(s==='Daily')return true;var rm=s.match(/^(Mon|Tue|Wed|Thu|Fri|Sat|Sun)-(Mon|Tue|Wed|Thu|Fri|Sat|Sun)$/);if(rm){var st=DAY_NAMES.indexOf(rm[1]),en=DAY_NAMES.indexOf(rm[2]);return en>=st?dayIdx>=st&&dayIdx<=en:dayIdx>=st||dayIdx<=en;}return s.split(',').some(function(d){return d.trim()===DAY_NAMES[dayIdx];});}
function isOpenNow(hoursStr){if(!hoursStr)return null;var now=new Date(),utc=now.getTime()+now.getTimezoneOffset()*60000,sg=new Date(utc+8*3600000);var dayIdx=(sg.getDay()+6)%7,cur=sg.getHours()*60+sg.getMinutes();var segs=hoursStr.split('|'),dayMatched=false;for(var i=0;i<segs.length;i++){var seg=segs[i].trim(),at=seg.indexOf('@');if(at===-1)continue;var tp=seg.substring(0,at).trim(),ds=seg.substring(at+1).trim();if(!dayInSpec(dayIdx,ds))continue;if(tp.toLowerCase()==='closed')return false;var di=tp.indexOf('-');if(di===-1)continue;var op=parseTimeToMins(tp.substring(0,di)),cl=parseTimeToMins(tp.substring(di+1));if(cl<=op)cl+=1440;if(cur>=op&&cur<cl)return true;dayMatched=true;}return dayMatched?false:null;}
function injectOpenBadges(){document.querySelectorAll('.store-card').forEach(function(card){var r=isOpenNow(card.dataset.hours),hdr=card.querySelector('.card-header');var old=hdr.querySelector('.open-badge,.closed-badge');if(old)old.remove();if(r===true){var b=document.createElement('span');b.className='open-badge';b.textContent='OPEN';hdr.appendChild(b);}else if(r===false){var b=document.createElement('span');b.className='closed-badge';b.textContent='CLOSED';hdr.appendChild(b);}});}
injectOpenBadges();
function to12h(str){var p=str.trim().split(':'),h=parseInt(p[0],10),m=p.length>1?parseInt(p[1],10):0;return (h%12||12)+(m>0?':'+String(m).padStart(2,'0'):'')+(h>=12?'PM':'AM');}
document.querySelectorAll('.store-card').forEach(function(card){var h=card.dataset.hours;if(!h)return;var info=card.querySelector('.card-info');if(!info)return;var segs=h.split('|'),firstOpen=null;for(var i=0;i<segs.length;i++){if(!segs[i].trim().toLowerCase().startsWith('closed')){firstOpen=segs[i].trim();break;}}if(!firstOpen)return;var at=firstOpen.indexOf('@');if(at===-1)return;var tp=firstOpen.substring(0,at).trim(),ds=firstOpen.substring(at+1).trim();var di=tp.indexOf('-');if(di===-1)return;var op=parseTimeToMins(tp.substring(0,di)),cl=parseTimeToMins(tp.substring(di+1));var timeStr=(op===0&&cl>=1439)?'Open 24 Hours':to12h(tp.substring(0,di))+'\u2013'+to12h(tp.substring(di+1));var hasClosed=segs.some(function(s){return s.trim().toLowerCase().startsWith('closed');});var suffix=(hasClosed||segs.length>1)?' \u00b7 Hours vary':(ds==='Daily'?'':' \u00b7 '+ds);var span=document.createElement('span');span.innerHTML='&#9200; '+timeStr+suffix;info.appendChild(span);});
document.querySelectorAll('.store-card').forEach(function(card){card.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();card.click();}});});
var openNowActive=false;
function toggleOpenNow(){openNowActive=!openNowActive;var btn=document.getElementById('openNowBtn');btn.classList.toggle('active',openNowActive);btn.setAttribute('aria-pressed',openNowActive?'true':'false');applyAllFilters();}
function haversineKm(lat1,lng1,lat2,lng2){var R=6371,dLat=(lat2-lat1)*Math.PI/180,dLng=(lng2-lng1)*Math.PI/180;var a=Math.sin(dLat/2)*Math.sin(dLat/2)+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)*Math.sin(dLng/2);return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));}
function applyAllFilters(){var q=(document.getElementById('searchInput').value||'').toLowerCase().trim();var cards=document.querySelectorAll('.store-card'),shown=0;var activeTypeEl=document.querySelector('.filter-chip[data-type].active');var activeAreaEl=document.querySelector('.filter-chip[data-area].active');var activeType=activeTypeEl?activeTypeEl.dataset.type:'all';var activeArea=activeAreaEl?activeAreaEl.dataset.area:'all';cards.forEach(function(card){var type=card.dataset.type||'',area=card.dataset.area||'';var vis=(activeType==='all'||type===activeType)&&(activeArea==='all'||area===activeArea||area==='chain')&&(!q||card.innerText.toLowerCase().indexOf(q)!==-1)&&(!openNowActive||isOpenNow(card.dataset.hours)===true);card.style.display=vis?'':'none';if(vis)shown++;});document.getElementById('visibleCount').textContent=shown+' shown';document.getElementById('noResults').style.display=shown===0?'flex':'none';document.querySelectorAll('.area-section').forEach(function(sec){var any=Array.from(sec.querySelectorAll('.store-card')).some(function(c){return c.style.display!=='none';});sec.style.display=any?'':'none';});}
function applySearch(){document.getElementById('searchClear').classList.toggle('visible',document.getElementById('searchInput').value.length>0);applyAllFilters();}
function clearSearch(){document.getElementById('searchInput').value='';document.getElementById('searchClear').classList.remove('visible');applyAllFilters();}
function setType(val,btn){document.querySelectorAll('.filter-chip[data-type]').forEach(function(b){b.classList.remove('active');});if(btn)btn.classList.add('active');applyAllFilters();}
function setArea(val,btn){document.querySelectorAll('.filter-chip[data-area]').forEach(function(b){b.classList.remove('active','active-area');});if(btn)btn.classList.add('active');applyAllFilters();}

var map,mapInitialized=false;
var areaColors={'little-india':'#E8650A','chain':'#2D7A3A','northeast':'#7B3F9E','north':'#C8A020','west':'#C0392B'};
var markers_data=[
  {name:'Mustafa Centre',lat:1.3108,lng:103.8546,area:'little-india'},
  {name:'Tekka Centre Wet Market',lat:1.3063,lng:103.8502,area:'little-india'},
  {name:'Karthika Supermarket',lat:1.3061,lng:103.8498,area:'little-india'},
  {name:'All India Supermart – Norris Road',lat:1.3072,lng:103.8487,area:'little-india'},
  {name:'Indian Supermarket Pte Ltd – Upper Weld Rd',lat:1.3148,lng:103.8556,area:'little-india'},
  {name:'Little India Arcade',lat:1.3068,lng:103.8515,area:'little-india'},
  {name:'Kerbau Road Provision Cluster',lat:1.3072,lng:103.8505,area:'little-india'},
  {name:'Sheng Siong (rep. pin – multiple outlets)',lat:1.3150,lng:103.856,area:'chain'},
  {name:'NTUC FairPrice (rep. pin – 150+ outlets)',lat:1.3090,lng:103.8525,area:'chain'},
  {name:'Sri Murugan Supermarket (rep. pin – Northpoint City)',lat:1.4294,lng:103.8350,area:'chain'},
  {name:'Sri Selvi Store – Serangoon Ave 1',lat:1.3534,lng:103.8712,area:'northeast'},
  {name:'Royal Trading & Supermart – Hougang',lat:1.3716,lng:103.8916,area:'northeast'},
  {name:'Indian Provision Shops – Sengkang',lat:1.3921,lng:103.8952,area:'northeast'},
  {name:'Indian Provision Shops – Yishun',lat:1.4298,lng:103.836,area:'north'},
  {name:'Indian Provision Shops – Taman Jurong',lat:1.3425,lng:103.7236,area:'west'}
];
var markerObjects={};
function makeIcon(color,size,border){var s=size||14,b=border||2;return L.divIcon({className:'',html:'<div style="width:'+s+'px;height:'+s+'px;border-radius:50%;background:'+color+';border:'+b+'px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.35)"></div>',iconSize:[s,s],iconAnchor:[s/2,s/2]});}
function initMap(){if(mapInitialized)return;mapInitialized=true;map=L.map('map',{zoomControl:true}).setView([1.352,103.820],12);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap contributors',maxZoom:19}).addTo(map);map.setMaxBounds(L.latLngBounds([[1.15,103.57],[1.48,104.10]]).pad(0.1));markers_data.forEach(function(m){var color=areaColors[m.area]||'#888';var marker=L.marker([m.lat,m.lng],{icon:makeIcon(color,14,2)}).addTo(map);marker.bindPopup('<strong>'+m.name+'</strong>');marker._defaultColor=color;markerObjects[m.lat+','+m.lng]=marker;});map.fitBounds([[1.205,103.62],[1.470,103.99]],{padding:[10,10]});}
var lastHighlighted=null;
function focusMap(lat,lng,name){if(!mapInitialized||document.getElementById('map').style.display==='none')toggleMap();setTimeout(function(){map.setView([lat,lng],16);var key=lat+','+lng,marker=markerObjects[key];if(marker){if(lastHighlighted&&lastHighlighted!==marker){lastHighlighted.setIcon(makeIcon(lastHighlighted._defaultColor,14,2));lastHighlighted.setZIndexOffset(0);}marker.setIcon(makeIcon('#FF5722',22,3));marker.setZIndexOffset(1000);marker.openPopup();lastHighlighted=marker;}document.querySelector('.map-panel').scrollIntoView({behavior:'smooth',block:'start'});},mapInitialized?50:350);}
function toggleMap(){var mapEl=document.getElementById('map'),legend=document.getElementById('mapLegend'),label=document.getElementById('mapToggleLabel');var isHidden=mapEl.style.display==='none'||mapEl.style.display==='';mapEl.style.display=isHidden?'block':'none';legend.style.display=isHidden?'flex':'none';label.textContent=isHidden?'\u25b2 Hide Map':'\u25bc Show Map';if(isHidden){setTimeout(function(){initMap();setTimeout(function(){if(map){map.invalidateSize();map.fitBounds([[1.205,103.62],[1.470,103.99]],{padding:[10,10]});}},300);},100);}}
function resetAllFilters(){document.querySelectorAll('.filter-chip[data-type]').forEach(function(b){b.classList.remove('active');});document.querySelectorAll('.filter-chip[data-area]').forEach(function(b){b.classList.remove('active','active-area');});var allType=document.querySelector('.filter-chip[data-type="all"]');var allArea=document.querySelector('.filter-chip[data-area="all"]');if(allType)allType.classList.add('active');if(allArea)allArea.classList.add('active');document.getElementById('searchInput').value='';document.getElementById('searchClear').classList.remove('visible');openNowActive=false;var btn=document.getElementById('openNowBtn');if(btn){btn.classList.remove('active');btn.setAttribute('aria-pressed','false');}applyAllFilters();}
function findNearMe(){var btn=document.getElementById('nearMeBtn'),result=document.getElementById('nearMeResult'),list=document.getElementById('nearMeList');if(!navigator.geolocation){list.innerHTML='<p style="font-size:12px;color:#C0392B;padding:4px 0;">Geolocation is not supported by your browser.</p>';result.classList.add('visible');return;}btn.disabled=true;btn.innerHTML='&#128205; Getting your location\u2026';navigator.geolocation.getCurrentPosition(function(pos){var uLat=pos.coords.latitude,uLng=pos.coords.longitude;btn.disabled=false;btn.innerHTML='&#128205; Find Stores Near Me';var cards=Array.from(document.querySelectorAll('.store-card'));var withDist=cards.map(function(card){var oc=card.getAttribute('onclick');var m=oc?oc.match(/focusMap\(([\d.]+),([\d.]+)/):null;return{card:card,km:m?haversineKm(uLat,uLng,parseFloat(m[1]),parseFloat(m[2])):9999};}).sort(function(a,b){return a.km-b.km;});document.querySelectorAll('.distance-chip').forEach(function(c){c.remove();});cards.forEach(function(c){c.style.outline='';c.style.background='';});withDist.slice(0,5).forEach(function(item){item.card.style.outline='2px solid #2D7A3A';item.card.style.background='#F0FAF2';});var typeLabels={supermarket:'Indian Supermarket',wetmarket:'Wet Market',provision:'Provision Shop',chain:'Supermarket Chain'};list.innerHTML='';withDist.slice(0,5).forEach(function(item,i){var name=item.card.querySelector('.card-name').textContent;var type=typeLabels[item.card.dataset.type]||'';var oc=item.card.getAttribute('onclick')||'';var el=document.createElement('div');el.className='near-me-result__item';el.setAttribute('role','button');el.setAttribute('tabindex','0');el.innerHTML='<div><div class="near-me-result__item-name">'+(i===0?'&#11088; ':(i+1)+'. ')+name+'</div><div class="near-me-result__item-type">'+type+'</div></div><span class="near-me-badge">'+item.km.toFixed(1)+' km</span>';el.onclick=function(){var fn=new Function(oc);fn();item.card.scrollIntoView({behavior:'smooth',block:'center'});};list.appendChild(el);});result.classList.add('visible');if(!mapInitialized||document.getElementById('map').style.display==='none')toggleMap();setTimeout(function(){if(map){map.setView([uLat,uLng],14);L.marker([uLat,uLng],{icon:L.divIcon({className:'',html:'<div style="width:16px;height:16px;border-radius:50%;background:#2D7A3A;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.4)"></div>',iconSize:[16,16],iconAnchor:[8,8]})}).addTo(map).bindPopup('<strong>You are here</strong>').openPopup();}},400);document.querySelector('.main-content').scrollIntoView({behavior:'smooth',block:'start'});},function(err){btn.disabled=false;btn.innerHTML='&#128205; Find Stores Near Me';var msgs={1:'Location access denied — please allow location in your browser settings.',2:'Location unavailable. Try again.',3:'Location request timed out. Try again.'};list.innerHTML='<p style="font-size:12px;color:#C0392B;padding:4px 0;">'+(msgs[err.code]||'Could not get location.')+'</p>';result.classList.add('visible');},{timeout:10000,maximumAge:60000});}
window.addEventListener('scroll',function(){var btn=document.getElementById('backToTop');if(btn)btn.classList.toggle('visible',window.scrollY>400);});
function toggleDesc(id,btn){var body=document.getElementById(id),isOpen=body.classList.contains('open');body.classList.toggle('open',!isOpen);btn.setAttribute('aria-expanded',isOpen?'false':'true');var label=btn.querySelector('.toggle-label');if(label)label.textContent=isOpen?'About this store':'Hide details';}
window.toggleMap=toggleMap;window.findNearMe=findNearMe;
window.setType=setType;window.setArea=setArea;
window.applySearch=applySearch;window.clearSearch=clearSearch;
window.toggleOpenNow=toggleOpenNow;window.focusMap=focusMap;
window.toggleDesc=toggleDesc;window.resetAllFilters=resetAllFilters;

/* Auto-init map on page load — only if Leaflet loaded successfully */
setTimeout(function(){
  if(typeof L !== 'undefined'){
    initMap();
    setTimeout(function(){ if(map){ map.invalidateSize(); map.fitBounds([[1.205,103.62],[1.470,103.99]],{padding:[10,10]}); } },300);
  } else {
    var mapEl=document.getElementById('map');
    var label=document.getElementById('mapToggleLabel');
    if(mapEl) mapEl.style.display='none';
    if(label) label.textContent='&#9660; Show Map';
    console.warn('Leaflet not loaded — map disabled. Check CSP and /assets/leaflet.min.js');
  }
},300);
</script>
PAGE_SCRIPTS;

$siteRoot = dirname(__DIR__);
require $siteRoot . '/includes/header.php';
?>
<main id="main-content">
<div class="page-body">
  <!-- Filter Sidebar — preserved exactly -->
  <aside class="filter-sidebar" aria-label="Filter stores">
    <h3>Filter <button class="filter-reset" onclick="resetAllFilters()" aria-label="Reset all filters">Reset all</button></h3>
    <div class="filter-group">
      <span class="filter-group-label">Store Type</span>
      <button class="filter-chip active" data-type="all" onclick="setType('all',this)">All Stores</button>
      <button class="filter-chip" data-type="supermarket" onclick="setType('supermarket',this)">&#127138; Indian Supermarkets</button>
      <button class="filter-chip" data-type="wetmarket" onclick="setType('wetmarket',this)">&#127810; Wet Markets</button>
      <button class="filter-chip" data-type="provision" onclick="setType('provision',this)">&#129524; Provision Shops</button>
      <button class="filter-chip" data-type="chain" onclick="setType('chain',this)">&#127873; Supermarket Chains</button>
    </div>
    <hr class="filter-divider">
    <div class="filter-group">
      <span class="filter-group-label">Area</span>
      <button class="filter-chip active" data-area="all" onclick="setArea('all',this)">All Areas</button>
      <button class="filter-chip" data-area="little-india" onclick="setArea('little-india',this)">&#128205; Little India</button>
      <button class="filter-chip" data-area="northeast" onclick="setArea('northeast',this)">&#128205; North-East</button>
      <button class="filter-chip" data-area="north" onclick="setArea('north',this)">&#128205; North</button>
      <button class="filter-chip" data-area="west" onclick="setArea('west',this)">&#128205; West</button>
    </div>
    <hr class="filter-divider">
    <div class="filter-group">
      <span class="filter-group-label">Map</span>
      <button class="filter-chip" onclick="toggleMap()" style="color:var(--saffron);font-weight:500;">&#128506; Toggle Store Map</button>
    </div>
  </aside>

  <div class="main-content">
    <!-- Map panel — open by default -->
    <div class="map-panel" id="mapPanelWrap">
      <button class="map-toggle-btn" onclick="toggleMap()" id="mapToggleBtn">
        <span>&#128506; Store Map</span><span id="mapToggleLabel">&#9650; Hide Map</span>
      </button>
      <div id="map" style="display:block;" role="region" aria-label="Store locations map"></div>
      <div class="map-legend" id="mapLegend" style="display:flex;">
        <div class="legend-item"><span class="legend-dot" style="background:#E8650A"></span>Little India</div>
        <div class="legend-item"><span class="legend-dot" style="background:#2D7A3A"></span>Island-Wide Chain</div>
        <div class="legend-item"><span class="legend-dot" style="background:#7B3F9E"></span>North-East</div>
        <div class="legend-item"><span class="legend-dot" style="background:#C8A020"></span>North</div>
        <div class="legend-item"><span class="legend-dot" style="background:#C0392B"></span>West</div>
      </div>
    </div>

    <div class="near-me-bar">
      <button class="near-me-btn" id="nearMeBtn" onclick="findNearMe()">&#128205; Find Stores Near Me</button>
      <div class="near-me-result" id="nearMeResult">
        <div class="near-me-result__title">&#128205; Nearest stores to you</div>
        <div class="near-me-result__list" id="nearMeList"></div>
        <button class="near-me-result__dismiss" onclick="document.getElementById('nearMeResult').classList.remove('visible')">&#10005; Dismiss</button>
      </div>
    </div>

    <h2>Stores &amp; Markets <span class="count-badge" id="visibleCount">15 shown</span></h2>
    <div class="search-bar">
      <div class="search-wrap">
        <span class="search-icon">&#128269;</span>
        <input type="text" id="searchInput" placeholder="Search by name, area, MRT, items&#8230;" oninput="applySearch()" autocomplete="off" aria-label="Search stores and markets">
        <button class="search-clear" id="searchClear" onclick="clearSearch()" aria-label="Clear search">&#10005;</button>
      </div>
      <button class="open-now-btn" id="openNowBtn" onclick="toggleOpenNow()" aria-pressed="false">
        <span class="dot"></span>&#9200; Open Now
      </button>
    </div>
    <div class="no-results" id="noResults" role="status" aria-live="polite">
      <div class="emoji">&#128269;</div>
      <p>No stores match your filters. Try a different combination.</p>
    </div>

    <!-- LITTLE INDIA — all 7 cards preserved exactly -->
    <div class="area-section" id="sec-little-india">
      <div class="area-title">Little India &amp; Serangoon Road</div>
      <div class="store-card" data-hours="0:00-23:59@Daily" data-type="supermarket" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3108,103.8546,'Mustafa Centre')">
        <div class="card-header"><span class="card-name">Mustafa Centre</span><span class="card-rating">&#9733; 4.6</span></div>
        <div class="card-address">&#128205; 145 Syed Alwi Rd, S207704</div>
        <div class="badges"><span class="badge badge-supermarket">Indian Supermarket</span><span class="badge badge-24hrs">24 Hours</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-puja">Puja Items</span><span class="badge badge-bulk">Bulk Buy</span><span class="badge badge-parking">Parking</span></div>
        <div class="card-info"><span>&#128222; +65 6295 5855</span></div>
        <div class="nearby-row">
          <span class="nearby-chip">On-site car park (paid)</span>
          <span class="nearby-chip">Sri Srinivasa Perumal Temple (0.3km)</span>
          <span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Farrer Park MRT (0.3km)</span>
        </div>
        <div class="nearby-row">
          <span class="nearby-chip">Tekka Food Centre (same building)</span>
          <span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Little India MRT (0.4km)</span>
          <span class="nearby-chip mrt"><span class="mrt-badge" style="background:#005ec4">DT</span>Little India MRT (0.4km)</span>
        </div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc1',this)" aria-controls="desc1"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc1">Singapore's definitive Indian grocery destination. 25&nbsp;kg rice bags, 100+ spice varieties, fresh curry leaves, the full Haldiram's &amp; MTR range, puja supplies, fresh coconut - and it never, ever closes. The first stop for any newly arrived Indian family.</div>
        <div class="card-actions">
          <a href="https://www.mustafa.com.sg" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Website</a>
          <a href="https://maps.google.com/?q=Mustafa+Centre+145+Syed+Alwi+Rd+S207704" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a>
        </div>
      </div>
      <div class="store-card" data-hours="6:30-20:00@Daily" data-type="wetmarket" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3063,103.8502,'Tekka Centre Wet Market')">
        <div class="card-header"><span class="card-name">Tekka Centre Wet Market</span><span class="card-rating">&#9733; 4.4</span></div>
        <div class="card-address">&#128205; 665 Buffalo Rd, S210665</div>
        <div class="badges"><span class="badge badge-wetmarket">Wet Market</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-early">Opens 6:30am</span></div>
        <div class="card-info"></div>
        <div class="nearby-row">
          <span class="nearby-chip">Tekka Centre (0.1km)</span>
          <span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Little India MRT (0.3km)</span>
        </div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc2',this)" aria-controls="desc2"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc2">The freshest Indian produce in Singapore - curry leaves, drumstick (murungakkai), raw banana, fresh coconut, banana leaves, Indian brinjal, fresh green chilli. Go before 10am for best selection and prices. The hawker centre upstairs makes it a complete morning out.</div>
        <div class="card-actions"><a href="https://maps.google.com/?q=Tekka+Centre+665+Buffalo+Rd+S210665+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
      <div class="store-card" data-hours="8:30-22:00@Daily" data-type="supermarket" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3061,103.8498,'Karthika Supermarket')">
        <div class="card-header"><span class="card-name">Karthika Supermarket</span><span class="card-rating">&#9733; 4.5</span></div>
        <div class="card-address">&#128205; 34 Buffalo Road, S219796</div>
        <div class="badges"><span class="badge badge-supermarket">Indian Supermarket</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-puja">Puja Items</span><span class="badge badge-online-order">Online Store</span></div>
        <div class="card-info"><span>&#128222; +65 6297 7533</span></div>
        <div class="nearby-row">
          <span class="nearby-chip">Mustafa Centre (0.3km)</span>
          <span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Little India MRT (0.3km)</span>
        </div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc3',this)" aria-controls="desc3"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc3">Singapore's other great Little India destination — three floors of Indian groceries, spices, household goods, puja supplies and cosmetics at competitive prices. Established in 1999. Free home delivery on orders above S$100. Also has an outlet in Yishun (101 Yishun Ave 5).</div>
        <div class="card-actions">
          <a href="https://www.karthika.sg" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Website</a>
          <a href="https://maps.google.com/?q=Karthika+Supermarket+34+Buffalo+Road+S219796" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a>
        </div>
      </div>
      <div class="store-card" data-hours="8:00-22:30@Daily" data-type="supermarket" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3072,103.8487,'All India Supermart')">
        <div class="card-header"><span class="card-name">All India Supermart</span><span class="card-rating">&#9733; 4.7</span></div>
        <div class="card-address">&#128205; 41 Norris Road, S208282</div>
        <div class="badges"><span class="badge badge-supermarket">Indian Supermarket</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-online-order">Home Delivery</span></div>
        <div class="card-info"><span>&#128222; +65 6291 6073</span></div>
        <div class="nearby-row"><span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Farrer Park MRT (0.5km)</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc4',this)" aria-controls="desc4"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc4">A highly rated Little India supermarket with a devoted local following. Multi-floor store stocking fresh vegetables, Indian dairy (Amul range), rice, dhals, masalas and decorative items at very competitive prices. Home delivery available.</div>
        <div class="card-actions"><a href="https://maps.google.com/?q=All+India+Supermart+41+Norris+Road+S208282" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
      <div class="store-card" data-hours="8:00-22:00@Daily" data-type="supermarket" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3148,103.8556,'Indian Supermarket Pte Ltd')">
        <div class="card-header"><span class="card-name">Indian Supermarket Pte Ltd</span></div>
        <div class="card-address">&#128205; 60 Upper Weld Road, S207413</div>
        <div class="badges"><span class="badge badge-supermarket">Indian Supermarket</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-online-order">Online Delivery</span></div>
        <div class="card-info"><span>&#128222; +65 6296 6291</span></div>
        <div class="chain-outlets"><strong>Other branches:</strong> Costa Rhu · Hougang Green Mall · Tampines Q Bay Residence · Tuas West Link. Shop online: <a href="https://www.indiansupermarket.sg" target="_blank" onclick="event.stopPropagation()">indiansupermarket.sg</a></div>
        <div class="nearby-row"><span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Little India MRT (0.2km)</span><span class="nearby-chip mrt"><span class="mrt-badge" style="background:#005ec4">DT</span>Little India MRT (0.2km)</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc5',this)" aria-controls="desc5"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc5">Dedicated Indian supermarket with 5 branches covering Little India, Hougang, Tampines, Tuas and Costa Rhu. Full range of dhals, spices and fresh produce. ⚠️ <strong>Verify opening hours before visiting.</strong></div>
        <div class="card-actions">
          <a href="https://www.indiansupermarket.sg" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Website</a>
          <a href="https://maps.google.com/?q=Indian+Supermarket+60+Upper+Weld+Road+S207413" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a>
        </div>
      </div>
      <div class="store-card" data-hours="9:00-21:30@Daily" data-type="provision" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3068,103.8515,'Little India Arcade')">
        <div class="card-header"><span class="card-name">Little India Arcade</span><span class="card-rating">&#9733; 4.2</span></div>
        <div class="card-address">&#128205; 48 Serangoon Rd, S217959</div>
        <div class="badges"><span class="badge badge-provision">Provision Shops</span><span class="badge badge-puja">Puja Items</span></div>
        <div class="card-info"></div>
        <div class="nearby-row"><span class="nearby-chip mrt"><span class="mrt-badge" style="background:#9900aa">NE</span>Little India MRT (0.3km)</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc6',this)" aria-controls="desc6"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc6">Puja flowers &amp; agarbatti, traditional Indian sweets and namkeen, chakli, incense, pooja oil lamps, mehndi products and silk fabric. More cultural shopping than pure grocery — an essential stop for festival season.</div>
        <div class="card-actions"><a href="https://maps.google.com/?q=Little+India+Arcade+48+Serangoon+Rd+S217959+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
      <div class="store-card" data-hours="7:00-21:00@Daily" data-type="provision" data-area="little-india" tabindex="0" role="button" onclick="focusMap(1.3072,103.8505,'Kerbau Road Provision Cluster')">
        <div class="card-header"><span class="card-name">Kerbau Road &amp; Buffalo Road Provision Cluster</span><span class="card-rating">&#9733; 4.1</span></div>
        <div class="card-address">&#128205; Kerbau Rd / Buffalo Rd / Dunlop St, Little India</div>
        <div class="badges"><span class="badge badge-provision">Provision Shops</span><span class="badge badge-bulk">Bulk Buy</span><span class="badge badge-fresh">Spices &amp; Dal</span></div>
        <div class="card-info"></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc7',this)" aria-controls="desc7"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc7">Bulk spices, all lentil varieties, rice types, Indian flours (atta, besan, rice flour) and fresh grated coconut. Multiple competing shops along these streets — browse 3–4 to compare prices. A 500g bag of jeera here often costs half the supermarket price.</div>
        <div class="card-actions"><a href="https://maps.google.com/?q=Kerbau+Road+Little+India+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
    </div>

    <!-- ISLAND-WIDE CHAINS — 3 cards preserved exactly -->
    <div class="area-section" id="sec-chain">
      <div class="area-title">Island-Wide Supermarket Chains</div>
      <div class="store-card chain-card" data-hours="8:00-23:00@Daily" data-type="chain" data-area="chain" tabindex="0" role="button" onclick="focusMap(1.3150,103.8560,'Sheng Siong')">
        <div class="card-header"><span class="card-name">Sheng Siong Supermarket</span><span class="card-rating">&#9733; 4.3</span></div>
        <div class="card-address">&#128205; Multiple outlets across Singapore</div>
        <div class="badges"><span class="badge badge-chain">Island-Wide Chain</span><span class="badge badge-fresh">Good Indian Section</span><span class="badge badge-parking">Most Outlets Have Parking</span></div>
        <div class="chain-outlets"><strong>Best outlets for Indian groceries:</strong> Serangoon Ave 4 · Yishun Central · Jurong East · Sengkang · Tampines. Check the <a href="https://www.shengsiong.com.sg/store-locator" target="_blank" onclick="event.stopPropagation()">store locator</a> for nearest outlet.</div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc8',this)" aria-controls="desc8"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc8">Affordable Indian staples - rice varieties, toor dal, chana dal, frozen parathas, yogurt, South Indian ready mixes (Aachi, Eastern brands), coconut milk. Prices are meaningfully lower than specialty stores. Ideal for the weekly big shop.</div>
        <div class="card-actions"><a href="https://www.shengsiong.com.sg/store-locator" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Find Nearest Outlet</a></div>
      </div>
      <div class="store-card chain-card" data-hours="8:00-23:00@Daily" data-type="chain" data-area="chain" tabindex="0" role="button" onclick="focusMap(1.3090,103.8525,'NTUC FairPrice')">
        <div class="card-header"><span class="card-name">NTUC FairPrice</span><span class="card-rating">&#9733; 4.1</span></div>
        <div class="card-address">&#128205; Island-wide — 150+ outlets across Singapore</div>
        <div class="badges"><span class="badge badge-chain">Island-Wide Chain</span><span class="badge badge-online-order">Online Delivery (RedMart)</span></div>
        <div class="chain-outlets"><strong>Online shopping:</strong> <a href="https://www.fairprice.com.sg" target="_blank" onclick="event.stopPropagation()">fairprice.com.sg</a> delivers island-wide — excellent for heavy items like rice bags.</div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc9',this)" aria-controls="desc9"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc9">Convenience — MTR ready mixes, Aachi masalas, MDH spices, frozen Indian snacks and Haldiram's products stocked at most outlets. Online delivery is the smart move for heavy weekly staples.</div>
        <div class="card-actions">
          <a href="https://www.fairprice.com.sg" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Shop Online</a>
          <a href="https://maps.google.com/?q=NTUC+FairPrice+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Find Nearest</a>
        </div>
      </div>
      <div class="store-card chain-card" data-hours="9:00-22:00@Daily" data-type="chain" data-area="chain" tabindex="0" role="button" onclick="focusMap(1.4294,103.8350,'Sri Murugan Supermarket')">
        <div class="card-header"><span class="card-name">Sri Murugan Supermarket</span><span class="card-rating">&#9733; 4.4</span></div>
        <div class="card-address">&#128205; 16+ outlets island-wide</div>
        <div class="badges"><span class="badge badge-chain">Indian Supermarket Chain</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-online-order">Home Delivery</span></div>
        <div class="chain-outlets"><strong>Key outlets:</strong> Northpoint City, Yishun · Rivervale Mall, Sengkang · Eastpoint Mall, Simei (flagship) · Enterprise Hub, 28 Buffalo Rd · AMK, Jurong East, Punggol. Full list: <a href="https://www.srimurugantrading.com.sg" target="_blank" onclick="event.stopPropagation()">srimurugantrading.com.sg</a></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc10',this)" aria-controls="desc10"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc10">The go-to Indian supermarket chain for suburban Singapore — outstanding coverage in Yishun, Sengkang, AMK, Jurong East and Simei. Stocks 3,000+ products including their own Udhayam-branded rice and pulses. Founded in 1969. Best single chain for Indians living outside Little India.</div>
        <div class="card-actions">
          <a href="https://www.srimurugantrading.com.sg" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; All Outlets &amp; Delivery</a>
          <a href="https://maps.google.com/?q=Sri+Murugan+Supermarket+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Find Nearest</a>
        </div>
      </div>
    </div>

    <!-- NORTH-EAST — 3 cards preserved exactly -->
    <div class="area-section" id="sec-northeast">
      <div class="area-title">North-East Singapore (Serangoon / Hougang / Sengkang)</div>
      <div class="store-card" data-hours="8:40-22:00@Daily" data-type="provision" data-area="northeast" tabindex="0" role="button" onclick="focusMap(1.3534,103.8712,'Sri Selvi Store')">
        <div class="card-header"><span class="card-name">Sri Selvi Store</span></div>
        <div class="card-address">&#128205; 408 Serangoon Ave 1, #01-K1, S550408 · also Hougang St 11</div>
        <div class="badges"><span class="badge badge-provision">Provision Shop</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-online-order">WhatsApp Delivery</span></div>
        <div class="card-info"><span>&#128222; +65 8797 6051</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc11',this)" aria-controls="desc11"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc11">Named, reliable Indian provision shop serving the Serangoon residential area — with a second outlet at 4 Hougang Street 11 (#01-79, The Minton). WhatsApp delivery available. A welcome alternative to the long trek to Little India.</div>
        <div class="card-actions">
          <a href="https://sriselvistore.com" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Website</a>
          <a href="https://maps.google.com/?q=Sri+Selvi+Store+408+Serangoon+Ave+1+S550408" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a>
        </div>
      </div>
      <div class="store-card" data-hours="7:00-22:00@Daily" data-type="provision" data-area="northeast" tabindex="0" role="button" onclick="focusMap(1.3716,103.8916,'Royal Trading Supermart')">
        <div class="card-header"><span class="card-name">Royal Trading &amp; Supermart (Our Indian Grocery Store)</span><span class="card-rating">&#9733; 4.8</span></div>
        <div class="card-address">&#128205; 4 outlets — Hougang, Cambridge Rd &amp; Strathmore Ave</div>
        <div class="badges"><span class="badge badge-provision">Provision Shops</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-online-order">WhatsApp Orders</span><span class="badge badge-early">Opens 7am</span></div>
        <div class="chain-outlets"><strong>Outlets:</strong> 42 Cambridge Road #01-01 · 932B Hougang Ave 9 · 528 Hougang Ave 6 · 78B Strathmore Avenue. Order online: <a href="https://www.ourindiangrocerystore.com" target="_blank" onclick="event.stopPropagation()">ourindiangrocerystore.com</a></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc12',this)" aria-controls="desc12"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc12">Neighbourhood Indian grocery with excellent suburban coverage — Hougang (northeast), Cambridge Road (central) and Strathmore Avenue (Queenstown). Open from 7am daily. WhatsApp ordering at each outlet makes this the most convenient local option.</div>
        <div class="card-actions">
          <a href="https://www.ourindiangrocerystore.com" target="_blank" class="card-link web-btn" onclick="event.stopPropagation()">&#127760; Website</a>
          <a href="https://maps.google.com/?q=Royal+Trading+Supermart+42+Cambridge+Road+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a>
        </div>
      </div>
      <div class="store-card" data-hours="7:00-21:00@Daily" data-type="provision" data-area="northeast" tabindex="0" role="button" onclick="focusMap(1.3921,103.8952,'Indian Provision Shops Sengkang')">
        <div class="card-header"><span class="card-name">Indian Provision Shops - Sengkang Square</span></div>
        <div class="card-address">&#128205; Around Sengkang Square / Compass One, Sengkang</div>
        <div class="badges"><span class="badge badge-provision">Provision Shops</span><span class="badge badge-fresh">Fresh Produce</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc13',this)" aria-controls="desc13"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc13">Indian provisions serving the Sengkang residential community. For a wider selection, Sri Murugan at Rivervale Mall (#02-01A) is nearby. ⚠️ <strong>Individual shop availability varies — call ahead to confirm.</strong></div>
        <div class="card-actions"><a href="https://maps.google.com/?q=Sengkang+Square+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
    </div>

    <!-- NORTH — 1 card preserved exactly -->
    <div class="area-section" id="sec-north">
      <div class="area-title">North Singapore (Yishun / Woodlands)</div>
      <div class="store-card" data-hours="7:00-21:00@Daily" data-type="provision" data-area="north" tabindex="0" role="button" onclick="focusMap(1.4298,103.836,'Indian Provision Shops Yishun')">
        <div class="card-header"><span class="card-name">Indian Provision Shops - Yishun Central</span></div>
        <div class="card-address">&#128205; Around Yishun Central 1 / Northpoint City, Yishun</div>
        <div class="badges"><span class="badge badge-provision">Provision Shops</span></div>
        <div class="nearby-row"><span class="nearby-chip mrt"><span class="mrt-badge" style="background:#d42e12">NS</span>Yishun MRT (0.2km)</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc14',this)" aria-controls="desc14"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc14">Indian provisions for Yishun. Sri Murugan Supermarket is inside Northpoint City (#01-07/08/09) and Karthika has an outlet at 101 Yishun Ave 5 (#01-61). Also check Sheng Siong Yishun. ⚠️ <strong>Individual small shops vary — verify before visiting.</strong></div>
        <div class="card-actions"><a href="https://maps.google.com/?q=Yishun+Central+1+Singapore" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
    </div>

    <!-- WEST — 1 card preserved exactly -->
    <div class="area-section" id="sec-west">
      <div class="area-title">West Singapore (Jurong / Boon Lay)</div>
      <div class="store-card" data-hours="7:00-21:00@Daily" data-type="provision" data-area="west" tabindex="0" role="button" onclick="focusMap(1.3425,103.7236,'Indian Provision Shops Taman Jurong')">
        <div class="card-header"><span class="card-name">Indian Provision Shops - Taman Jurong Market</span></div>
        <div class="card-address">&#128205; Taman Jurong Market &amp; Food Centre, 3 Yung Sheng Rd, S618499</div>
        <div class="badges"><span class="badge badge-provision">Provision Shops</span><span class="badge badge-fresh">Fresh Produce</span><span class="badge badge-bulk">Bulk Spices</span></div>
        <button class="card-desc-toggle" aria-expanded="false" onclick="event.stopPropagation();toggleDesc('desc15',this)" aria-controls="desc15"><span class="toggle-dot"></span><span class="toggle-label">About this store</span><span class="toggle-arrow">&#9662;</span></button>
        <div class="card-desc-body" id="desc15">Indian provisions for West Singapore. Sri Murugan also has an outlet at Jurong East (Blk 217A Jurong East St 21). ⚠️ <strong>Verify individual shop availability before visiting.</strong></div>
        <div class="card-actions"><a href="https://maps.google.com/?q=Taman+Jurong+Market+3+Yung+Sheng+Rd+S618499" target="_blank" class="card-link maps-btn" onclick="event.stopPropagation()">&#128506; Google Maps</a></div>
      </div>
    </div>

  </div><!-- end main-content -->
</div><!-- end page-body -->

<!-- ═══════════════════════════════════════════════════
     JOIN COMMUNITY SECTION
════════════════════════════════════════════════════ -->
<?php require $siteRoot . '/includes/footer.php'; ?>