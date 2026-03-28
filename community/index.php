<?php
$pageTitle = 'Indian Community Groups &amp; Associations in Singapore | IndianInSingapore.com';
$metaDescription = 'Find Indian community groups in Singapore - ICAI, IIT &amp; IIM alumni, SICCI, TiE, SIFAS, IWA, SGIA, SKA and more. 15 verified groups, 4 categories.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<meta name="keywords" content="Indian community groups Singapore, Indian associations Singapore, ICAI Singapore, IIT alumni Singapore, IIM alumni Singapore, SICCI Singapore, TiE Singapore, Indian Women Association Singapore, Singapore Indian Association, Singapore Khalsa Association, SINDA Singapore, SIFAS Singapore, Marwari Mitra Mandal Singapore, Ramakrishna Mission Singapore, Arya Samaj Singapore, IMSSA Singapore">
<link rel="canonical" href="https://www.indianinsingapore.com/community/">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/community/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Indian Community Groups &amp; Associations in Singapore">
<meta property="og:description" content="15 verified Indian community groups across 4 categories - professional, cultural, women's and sports. Find your tribe in Singapore.">
<meta property="og:image" content="https://www.indianinsingapore.com/assets/og-community.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Indian Community Groups &amp; Associations in Singapore">
<meta name="twitter:description" content="15 verified Indian community groups in Singapore - professional associations, cultural bodies, women's groups and sports clubs.">
<meta name="twitter:image" content="https://www.indianinsingapore.com/assets/og-community.png">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://www.indianinsingapore.com/community/",
      "url": "https://www.indianinsingapore.com/community/",
      "name": "Indian Community Groups & Associations in Singapore",
      "description": "15 verified Indian community groups and associations in Singapore across professional, cultural, women's and sports categories.",
      "inLanguage": "en-SG",
      "isPartOf": { "@type": "WebSite", "@id": "https://www.indianinsingapore.com/", "url": "https://www.indianinsingapore.com/", "name": "Indian in Singapore" },
      "breadcrumb": { "@type": "BreadcrumbList", "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.indianinsingapore.com/" },
        { "@type": "ListItem", "position": 2, "name": "Community", "item": "https://www.indianinsingapore.com/community/" },
        { "@type": "ListItem", "position": 3, "name": "Community Groups", "item": "https://www.indianinsingapore.com/community/" }
      ]}
    },
    { "@type": "ItemList", "name": "Indian Community Groups & Associations in Singapore", "numberOfItems": 15, "url": "https://www.indianinsingapore.com/community/" }
  ]
}
</script>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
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

  /* Page-specific (prefixed) */
  --community-green: #2D7A3A;
  --community-green-light: #EAF5EC;
  --community-card-radius: 12px;
}

html { scroll-behavior: smooth; scroll-padding-top: 110px; }
body { font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--text); -webkit-font-smoothing: antialiased; min-height: 100vh; display: flex; flex-direction: column; }
a { text-decoration: none; }

/* ═══════════════════════════════════════════════
   2. TRICOLOR STRIPE
═══════════════════════════════════════════════ */
.top-stripe { height: 4px; background: linear-gradient(90deg, #FF9933 0%, #FF9933 33.33%, #FFFFFF 33.33%, #FFFFFF 66.66%, #138808 66.66%, #138808 100%); }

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
.ticker-wrap { background: #0E0E18; height: 44px; display: flex; align-items: stretch; overflow: hidden; border-bottom: 1px solid rgba(255,255,255,0.07); z-index: 199; position: relative; }
.ticker-label { display: flex; align-items: center; gap: 8px; background: var(--saffron); color: #fff; font-size: 9px; font-weight: 800; letter-spacing: 2.2px; text-transform: uppercase; padding: 0 28px 0 20px; flex-shrink: 0; white-space: nowrap; clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%); }
.ticker-label-dot { width: 6px; height: 6px; background: rgba(255,255,255,0.9); border-radius: 50%; animation: pulseDot 2s ease-in-out infinite; flex-shrink: 0; }
@keyframes pulseDot { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.35; transform: scale(0.75); } }
.ticker-viewport { flex: 1; overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent 0%, black 3%, black 97%, transparent 100%); mask-image: linear-gradient(90deg, transparent 0%, black 3%, black 97%, transparent 100%); }
.ticker-track { display: inline-flex; align-items: center; height: 44px; animation: tickerScroll 30s linear infinite; will-change: transform; }
.ticker-track:hover { animation-play-state: paused; }
@keyframes tickerScroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.ticker-item { display: inline-flex; align-items: center; gap: 10px; padding: 0 24px; white-space: nowrap; height: 100%; }
.ticker-item__tag { font-size: 8.5px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; padding: 2px 7px; border-radius: 4px; line-height: 1.6; flex-shrink: 0; }
.tag--fx { background: rgba(99,179,237,0.18); color: #90cdf4; } .tag--gold { background: rgba(246,173,85,0.18); color: #f6ad55; } .tag--index { background: rgba(104,211,145,0.18); color: #68d391; } .tag--sky { background: rgba(154,230,180,0.18); color: #9ae6b4; } .tag--psi { background: rgba(197,191,255,0.18); color: #c3b5fd; }
.ticker-item__label { font-size: 11px; font-weight: 500; color: rgba(255,255,255,0.55); }
.ticker-item__value { font-size: 13px; font-weight: 700; color: #fff; font-variant-numeric: tabular-nums; }
.ticker-item__change { font-size: 11.5px; font-weight: 700; font-variant-numeric: tabular-nums; }
.ticker-item__change--up { color: #68d391; } .ticker-item__change--down { color: #fc8181; } .ticker-item__change--flat { color: rgba(255,255,255,0.3); }
.ticker-sep { display: inline-block; width: 3px; height: 3px; border-radius: 50%; background: rgba(255,255,255,0.18); flex-shrink: 0; margin: 0 4px; }
.ticker-loading { font-size: 11px; color: rgba(255,255,255,0.28); padding: 0 28px; animation: shimmer 1.5s ease-in-out infinite; }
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
.footer-made { font-size: 12px; color: rgba(255,255,255,0.28); }

/* ═══════════════════════════════════════════════
   8. COMMUNITY HERO (dark, preserved exactly)
═══════════════════════════════════════════════ */
.hero { position: relative; background: #0C0F1A; overflow: hidden; padding: 72px 24px 0; display: flex; flex-direction: column; align-items: center; }
.hero::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse 65% 50% at 20% 30%, rgba(232,101,10,0.18) 0%, transparent 60%), radial-gradient(ellipse 50% 40% at 80% 20%, rgba(123,63,158,0.15) 0%, transparent 55%), radial-gradient(ellipse 55% 45% at 50% 80%, rgba(0,124,124,0.14) 0%, transparent 55%), radial-gradient(ellipse 35% 30% at 75% 70%, rgba(45,122,58,0.12) 0%, transparent 50%); pointer-events: none; z-index: 0; }
.hero-network { position: absolute; inset: 0; pointer-events: none; z-index: 0; }
.hero-node { position: absolute; border-radius: 50%; background: var(--node-color, rgba(232,101,10,0.7)); box-shadow: 0 0 var(--glow, 12px) var(--node-color, rgba(232,101,10,0.4)); animation: nodePulse var(--dur, 3s) ease-in-out infinite; animation-delay: var(--delay, 0s); }
@keyframes nodePulse { 0%, 100% { opacity: 0.5; transform: scale(1); } 50% { opacity: 1; transform: scale(1.25); } }
.hero-badges { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 24px; animation: fadeUp 0.6s cubic-bezier(0.22,1,0.36,1) 0.1s both; position: relative; z-index: 2; }
.hero-badge { display: inline-flex; align-items: center; gap: 6px; font-family: 'Outfit', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.3px; padding: 5px 14px; border-radius: 20px; border: 1px solid; }
.hb-pro     { background: rgba(24,95,165,0.15);  color: #90cdf4; border-color: rgba(24,95,165,0.35); }
.hb-culture { background: rgba(232,101,10,0.15); color: #fbb07a; border-color: rgba(232,101,10,0.35); }
.hb-women   { background: rgba(123,63,158,0.15); color: #d6a8f8; border-color: rgba(123,63,158,0.35); }
.hb-sports  { background: rgba(45,122,58,0.15);  color: #68d391; border-color: rgba(45,122,58,0.35); }
.hero-inner { position: relative; z-index: 2; text-align: center; max-width: 660px; margin: 0 auto; }
.hero-kicker { display: block; font-family: 'Outfit', sans-serif; font-size: 10px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--saffron); margin-bottom: 20px; animation: fadeUp 0.6s cubic-bezier(0.22,1,0.36,1) 0.15s both; }
.hero-h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 6.5vw, 68px); font-weight: 700; line-height: 1.08; letter-spacing: -0.02em; color: #FFFFFF; margin-bottom: 18px; animation: fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.22s both; }
.hero-h1 .c-saffron { color: var(--saffron); } .hero-h1 .c-purple { color: #c084fc; }
.hero-sub { font-size: clamp(14px, 2vw, 16px); color: rgba(255,255,255,0.5); line-height: 1.75; max-width: 480px; margin: 0 auto 28px; animation: fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.3s both; }
.hero-stats-row { display: inline-flex; align-items: stretch; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; overflow: hidden; background: rgba(255,255,255,0.04); backdrop-filter: blur(8px); margin-bottom: 28px; animation: fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.38s both; }
.hero-stat { display: flex; flex-direction: column; align-items: center; padding: 13px 22px; border-right: 1px solid rgba(255,255,255,0.1); }
.hero-stat:last-child { border-right: none; }
.hero-stat__num { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: var(--saffron); line-height: 1; margin-bottom: 4px; }
.hero-stat__lbl { font-size: 9.5px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: rgba(255,255,255,0.32); white-space: nowrap; }
@media (max-width: 480px) { .hero-stats-row { flex-wrap: wrap; border-radius: 10px; } .hero-stat { flex: 1 0 33%; border-bottom: 1px solid rgba(255,255,255,0.1); } .hero-stat:nth-child(3) { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.1); } .hero-stat:last-child { flex: 1 0 100%; border-bottom: none; } }
.hero-ctas { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; animation: fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.46s both; margin-bottom: 20px; }
.hero-btn-primary { display: inline-flex; align-items: center; gap: 8px; font-family: 'Outfit', sans-serif; font-size: 14px; font-weight: 600; padding: 13px 28px; background: var(--saffron); color: #fff; border: 1.5px solid var(--saffron); border-radius: var(--radius-sm); transition: background 0.2s, transform 0.2s, box-shadow 0.2s; box-shadow: 0 4px 20px rgba(232,101,10,0.4); }
.hero-btn-primary:hover { background: #C4530A; transform: translateY(-1px); box-shadow: 0 8px 28px rgba(232,101,10,0.5); }
.hero-btn-secondary { display: inline-flex; align-items: center; gap: 8px; font-family: 'Outfit', sans-serif; font-size: 13.5px; font-weight: 500; padding: 12px 22px; background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.7); border: 1.5px solid rgba(255,255,255,0.14); border-radius: var(--radius-sm); transition: background 0.2s, border-color 0.2s; }
.hero-btn-secondary:hover { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.28); }
.hero-proof { display: flex; gap: 18px; justify-content: center; flex-wrap: wrap; animation: fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.52s both; padding-bottom: 0; }
.hero-proof-item { display: flex; align-items: center; gap: 6px; font-size: 11px; color: rgba(255,255,255,0.3); }
.hero-proof-dot { width: 4px; height: 4px; border-radius: 50%; background: #2D7A3A; flex-shrink: 0; }
.hero-mandala { position: relative; z-index: 1; width: 100%; margin-top: 40px; line-height: 0; opacity: 0.12; animation: fadeUp 0.8s cubic-bezier(0.22,1,0.36,1) 0.6s both; -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 80%); mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 0%, rgba(0,0,0,0) 80%); }
.hero-mandala svg { width: 100%; display: block; }
@keyframes fadeUp { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: translateY(0); } }
.hero-bridge { height: 220px; background: linear-gradient(to bottom, #0C0F1A 0%, rgba(12,15,26,0.85) 30%, rgba(12,15,26,0.5) 55%, rgba(12,15,26,0.15) 75%, rgba(12,15,26,0) 100%); margin-bottom: -80px; position: relative; z-index: 2; pointer-events: none; }

/* ═══════════════════════════════════════════════
   9. PAGE LAYOUT — sidebar + main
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
.filter-chip.active-all          { background: var(--saffron); color: #fff; font-weight: 500; }
.filter-chip.active-professional { background: #185FA5; color: #fff; font-weight: 500; }
.filter-chip.active-culture      { background: var(--saffron); color: #fff; font-weight: 500; }
.filter-chip.active-women        { background: #7B3F9E; color: #fff; font-weight: 500; }
.filter-chip.active-sports       { background: var(--community-green); color: #fff; font-weight: 500; }
.filter-divider { border: none; border-top: 1px solid var(--border); margin: 16px 0; }
.main-content { flex: 1; min-width: 0; padding-top: 28px; }
.list-header { display: flex; align-items: baseline; gap: 10px; margin: 24px 0 12px; }
.list-header h2 { font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; }
.count-badge { font-size: 12px; background: var(--saffron-light); color: var(--saffron); padding: 2px 10px; border-radius: 50px; font-weight: 500; }

/* SEARCH */
.search-bar { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; }
.search-wrap { position: relative; flex: 1; }
.search-wrap input { width: 100%; padding: 10px 36px 10px 38px; border: 1.5px solid var(--border); border-radius: 50px; font-family: 'Outfit', sans-serif; font-size: 14px; background: var(--white); outline: none; transition: border-color 0.2s; }
.search-wrap input:focus { border-color: var(--saffron); }
.search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; }
.search-clear { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 16px; color: var(--muted); display: none; }
.search-clear.visible { display: block; }

/* NOTE BOX */
.note-box { background: #FFF8F0; border: 1.5px solid #F0C898; border-left: 4px solid var(--saffron); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 12px; color: #5A3A1A; line-height: 1.7; }
.note-box strong { color: var(--saffron); }

/* SECTION HEADERS */
.group-section { margin-bottom: 32px; }
.section-title { font-family: 'Cormorant Garamond', serif; font-size: 17px; font-weight: 600; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.8px; display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--border); }
.section-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.section-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }

/* GROUP CARD */
.group-card { background: var(--white); border: 1px solid var(--border); border-left: 4px solid var(--cat-color, var(--saffron)); border-radius: var(--community-card-radius); margin-bottom: 14px; overflow: hidden; transition: box-shadow 0.2s; }
.group-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.07); }
.group-card.is-open { box-shadow: 0 6px 24px rgba(0,0,0,0.08); }
.card-top { padding: 14px 16px 0; }
.name-row { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 10px; }
.g-avatar { width: 44px; height: 44px; border-radius: 50%; background: var(--cat-color, var(--saffron)); color: #fff; font-size: 13px; font-weight: 600; display: flex; align-items: center; justify-content: center; flex-shrink: 0; opacity: 0.92; }
.name-info { flex: 1; min-width: 0; }
.card-name { font-size: 15px; font-weight: 600; color: var(--text); margin: 0 0 5px; line-height: 1.3; overflow-wrap: break-word; }
.meta-chips { display: flex; flex-wrap: wrap; gap: 5px; }
.chip { font-size: 11px; font-weight: 500; padding: 2px 9px; border-radius: 20px; border: 0.5px solid transparent; white-space: nowrap; }
.chip-cat    { background: var(--cat-bg, var(--saffron-light)); color: var(--cat-color, var(--saffron)); border-color: var(--cat-border, #F5C8A0); }
.chip-year, .chip-members { background: #F5F0EA; color: var(--text-light); border-color: var(--border); }
.best-for { display: flex; align-items: flex-start; gap: 7px; background: var(--cat-bg, var(--saffron-light)); border: 0.5px solid var(--cat-border, #F5C8A0); border-radius: 8px; padding: 7px 11px; margin-bottom: 10px; font-size: 11.5px; color: var(--cat-color, var(--saffron)); line-height: 1.55; overflow-wrap: break-word; }
.best-for-icon { font-size: 13px; flex-shrink: 0; margin-top: 1px; }
.card-desc { font-size: 12.5px; color: var(--text-light); line-height: 1.6; margin: 0 0 10px; overflow-wrap: break-word; }
.tags-row { display: flex; flex-wrap: wrap; gap: 5px; padding: 0 16px 12px; }
.tag { font-size: 11px; background: #F5F0EA; color: var(--text-light); border: 0.5px solid var(--border); padding: 2px 9px; border-radius: var(--community-card-radius); }
.about-bar { display: flex; align-items: center; justify-content: space-between; padding: 0 16px; min-height: 40px; background: #FAFAF8; border-top: 1px solid var(--border); cursor: pointer; user-select: none; -webkit-tap-highlight-color: transparent; transition: background 0.15s; }
.group-card.is-open .about-bar { background: var(--cat-bg, var(--saffron-light)); }
.about-left { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; color: var(--cat-color, var(--saffron)); }
.about-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--cat-color, var(--saffron)); flex-shrink: 0; }
.about-chevron svg { width: 14px; height: 14px; transition: transform 0.25s ease; display: block; }
.group-card.is-open .about-chevron svg { transform: rotate(180deg); }
.about-body { display: grid; grid-template-rows: 0fr; transition: grid-template-rows 0.28s ease; }
.about-body.open { grid-template-rows: 1fr; }
.about-inner { overflow: hidden; }
.about-text { padding: 13px 16px; font-size: 12.5px; color: var(--text-light); line-height: 1.75; border-bottom: 1px solid var(--border); overflow-wrap: break-word; }
.about-text strong { color: var(--text); }
.card-actions { display: flex; gap: 8px; padding: 10px 16px; flex-wrap: wrap; }
.btn { flex: 1; min-width: 120px; display: flex; align-items: center; justify-content: center; gap: 5px; padding: 8px 12px; font-family: 'Outfit', sans-serif; font-size: 12.5px; font-weight: 500; border-radius: 100px; text-decoration: none; cursor: pointer; transition: all 0.18s; -webkit-tap-highlight-color: transparent; white-space: nowrap; }
.btn-primary   { background: var(--cat-color, var(--saffron)); color: #fff; border: 1.5px solid var(--cat-color, var(--saffron)); }
.btn-primary:hover { opacity: 0.88; }
.btn-secondary { background: var(--white); color: var(--text-light); border: 1.5px solid var(--border); }
.btn-secondary:hover { border-color: var(--cat-color, var(--saffron)); color: var(--cat-color, var(--saffron)); }

/* NO RESULTS */
.no-results { text-align: center; padding: 48px 24px; color: var(--muted); display: none; flex-direction: column; align-items: center; }
.no-results .emoji { font-size: 36px; margin-bottom: 12px; }
.no-results p { font-size: 14px; margin-bottom: 16px; }
.no-results button { padding: 8px 20px; border-radius: 50px; border: 1.5px solid var(--saffron); background: var(--saffron-light); color: var(--saffron); font-family: 'Outfit', sans-serif; font-size: 13px; font-weight: 500; cursor: pointer; }

/* BACK TO TOP */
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
$navActiveGroup = 'community';
$navCurrentItem = 'community';
$navShowFamilySoon = true;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
          <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Beyond the formal associations above, there's a growing informal network of Indians in Singapore who share tips, leads and real-world advice every day.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:28px;font-style:italic;">Think of us as the welcoming connector — who knows which WhatsApp group is actually active, which professional event is worth attending, and who to message when you're new and don't know where to start.</p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox — and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'community-page-inline';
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
                'current' => true,
            ],
            [
                'href' => '/temples/',
                'html' => '🛕 Temples &amp; Worship <span class="soon-pill">Soon</span>',
                'id' => '',
                'ariaLabel' => 'Temples guide — coming soon',
                'current' => false,
            ],
            [
                'href' => '#',
                'html' => '🤝 Know a group we missed?',
                'id' => 'footerGroupTip',
                'ariaLabel' => '',
                'current' => false,
            ],
        ],
    ],
];
$footerBottomTextHtml = <<<'FOOTER_BOTTOM_TEXT'
Last updated March 2026 &nbsp;·&nbsp; &copy; 2026 indianinsingapore.com
FOOTER_BOTTOM_TEXT;
$footerBottomCalloutHtml = <<<'FOOTER_BOTTOM_CALLOUT'
<a href="mailto:hey@indianinsingapore.com?subject=Suggestion%20for%20IndianInSingapore.com" style="display:inline-flex;align-items:center;gap:6px;background:rgba(232,101,10,0.15);color:#FFB27A;border:1px solid rgba(232,101,10,0.35);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:600;text-decoration:none;letter-spacing:0.2px;transition:background 0.18s,color 0.18s;" onmouseover="this.style.background='rgba(232,101,10,0.28)';this.style.color='#FFCFA0'" onmouseout="this.style.background='rgba(232,101,10,0.15)';this.style.color='#FFB27A'">💡 Have a suggestion, guide or tip to share?</a>
FOOTER_BOTTOM_CALLOUT;
$mailLinkMap = [
    'footerGroupTip' => '?subject=Community%20Group%20Suggestion%20for%20IndianInSingapore.com',
];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'community-page-modal';
$modalErrorHtml = '⚠️ Network error — please try again';
$pageScripts = <<<'PAGE_SCRIPTS'
<script defer>
(function(){
  var FINNHUB_KEY='d6rrithr01qrri5594t0d6rrithr01qrri5594tg';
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
    if(weather&&weather.items&&weather.items[0]&&weather.items[0].forecasts){ var forecasts=weather.items[0].forecasts,sg=forecasts.find(function(f){return f.area&&f.area.toLowerCase().indexOf('city')>-1;})||forecasts[0]; var avgTemp=null; if(temp&&temp.items&&temp.items[0]&&temp.items[0].readings){ var readings=temp.items[0].readings; if(readings.length){ var sum=readings.reduce(function(a,r){return a+r.value;},0); avgTemp=sum/readings.length; } } if(sg&&sg.forecast){ var ft=cleanForecast(sg.forecast),ts=avgTemp!==null?fmt(avgTemp,1)+'°C':''; items.push(makeItem('tag--sky','WEATHER','Singapore',ts?ts+'  '+ft:ft)); } }
    if(psi&&psi.items&&psi.items[0]){ var r2=psi.items[0].readings,pv=r2&&r2.psi_twenty_four_hourly?r2.psi_twenty_four_hourly.national:null; if(pv!=null){ var pl=pv<=50?'Good':pv<=100?'Moderate':pv<=200?'Unhealthy':'Hazardous'; items.push(makeItem('tag--psi','AIR','PSI 24hr',pv+' · '+pl)); } }
    var html=items.filter(Boolean).join('');
    if(!html) html=makeItem('tag--fx','DATA','Market','Unavailable');
    var track=document.getElementById('tickerTrack'); if(!track) return;
    track.innerHTML='<span role="list" style="display:inline-flex;align-items:center;height:44px;">'+html+html+'</span>';
  }).catch(function(e){ console.warn('Ticker error:',e); });
}());
</script>

<script>
var SECTIONS = [
  { key:'professional', label:'Professional &amp; Business',  color:'#185FA5', bg:'#E6F1FB', border:'#B5D4F4' },
  { key:'culture',      label:'Community &amp; Culture',      color:'#E8650A', bg:'#FFF3E8', border:'#F5C8A0' },
  { key:'women',        label:"Women's Groups",              color:'#7B3F9E', bg:'#F0E8FF', border:'#D5B8F5' },
  { key:'sports',       label:'Sports &amp; Recreation',      color:'#2D7A3A', bg:'#EAF5EC', border:'#B8DFC0' }
];

var GROUPS = [
  { id:'icai', section:'professional', name:'ICAI Singapore Chapter', avatar:'IC', website:'https://icai.org.sg', websiteLabel:'icai.org.sg', mapsQuery:'ICAI+Singapore+Chapter+Indian+Chartered+Accountants', est:2009, members:'500+ members', bestFor:'Indian CAs new to Singapore seeking their professional tribe and a trusted finance career network from day one.', desc:'The premier body for Indian Chartered Accountants in Singapore - professional events, knowledge series, networking and mentorship across finance, tax, ESG and fintech.', tags:['Finance','Networking','Events','CAs','Mentorship'], about:"<strong>Who it's for:</strong> Indian Chartered Accountants (ACA/FCA) living and working in Singapore.<br><br><strong>What they do:</strong> Curates professional events on Finance, ESG, Tax, Fintech and Leadership. Members hold senior roles - CEOs, CFOs, Partners, Bankers across industries. A melting pot of 5–30+ year experienced CAs from diverse Indian backgrounds.<br><br><strong>How to join:</strong> Open to ICAI members based in Singapore. Contact via icai.org.sg." },
  { id:'iim', section:'professional', name:'IIM Alumni Singapore', avatar:'II', website:'https://iimalumni.sg', websiteLabel:'iimalumni.sg', mapsQuery:'IIM+Alumni+Association+Singapore', est:2005, members:'3,000+ alumni', bestFor:"IIM graduates across all campuses who want to connect with peers and build bridges with Singapore's business and government leaders.", desc:'The official alumni network for all IIMs in Singapore - building connections between 3,000+ alumni and Singapore government, MAS and the broader business community.', tags:['Management','Alumni Network','Leadership','Networking','Strategy'], about:"<strong>Who it's for:</strong> Alumni from all IIMs based in Singapore.<br><br><strong>What they do:</strong> Hosts management forums, speaker series and networking events. Partners with TiE Singapore for leadership dialogues. Active engagement with MAS and the Singapore Fintech Festival.<br><br><strong>How to join:</strong> Visit iimalumni.sg." },
  { id:'iitaas', section:'professional', name:'IIT Alumni Association Singapore (IITAAS)', avatar:'IT', website:'https://www.iitaas.org', websiteLabel:'iitaas.org', mapsQuery:'IIT+Alumni+Association+Singapore+IITAAS', est:1994, members:'3,500+ IITians', bestFor:"IIT graduates looking to connect with 3,500+ fellow IITians and tap into Singapore's thriving startup and engineering ecosystem.", desc:"The 2nd largest overseas IIT community globally - 3,500+ IITians and ~100 entrepreneurs across all IIT campuses, networking and mentoring each other in Singapore.", tags:['Engineering','Technology','Startups','Alumni','Mentorship'], about:"<strong>Who it's for:</strong> Graduates of any IIT living and working in Singapore.<br><br><strong>What they do:</strong> The 2nd largest overseas IIT community globally. Hosts networking events, Diwali celebrations and connects IITians across all batch years. Provides mentorship for newly arrived IIT graduates.<br><br><strong>How to join:</strong> Visit iitaas.org." },
  { id:'jito', section:'professional', name:'JITO Singapore - Jain International Trade Organisation', avatar:'JI', website:'https://www.jitoworld.org', websiteLabel:'jitoworld.org', mapsQuery:'Jain+community+Singapore+business+network', est:2007, members:'Open to Jain professionals', bestFor:'Jain entrepreneurs and business professionals seeking a global network rooted in ethical business practices and community empowerment.', desc:'Singapore chapter of the global JITO network - connecting Jain business professionals for economic empowerment, networking, education and social service.', tags:['Jain','Business','Entrepreneurs','Networking','Ethical Business','Global'], about:"<strong>Who it's for:</strong> Jain entrepreneurs, industrialists and professionals in Singapore.<br><br><strong>What they do:</strong> JITO has 32 international chapters including Singapore. Focuses on ethical business practices, socio-economic empowerment, value-based education and community welfare. Motto: 'Ekta Se Safalta'.<br><br><strong>How to join:</strong> Connect via jitoworld.org or reach out to the SJRS community for local contacts." },
  { id:'sicci', section:'professional', name:'SICCI - Singapore Indian Chamber of Commerce &amp; Industry', avatar:'SC', website:'https://sicci.com', websiteLabel:'sicci.com', mapsQuery:'SICCI+31+Stanley+Street+Singapore', est:1924, members:'600+ members', bestFor:"Indian business owners, entrepreneurs and professionals who want to grow with the backing of a century-old institution.", desc:"Singapore's oldest Indian business body - 100 years of connecting, enabling and advocating for Indian businesses. Trade matching, advisory, networking and SME support.", tags:['Business','Trade','SMEs','Advisory','Networking','Entrepreneurs'], about:"<strong>Who it's for:</strong> Indian-origin businesses, entrepreneurs and professionals in Singapore.<br><br><strong>What they do:</strong> Founded 1924 - Singapore's oldest Indian business institution. Celebrated 100 years in 2024 with President Tharman Shanmugaratnam as Guest of Honour. Provides trade documentation, business advisory, networking sessions, SME Centre@SICCI and the AEN Circle.<br><br><strong>How to join:</strong> Visit sicci.com." },
  { id:'tie', section:'professional', name:'TiE Singapore', avatar:'Ti', website:'https://singapore.tie.org', websiteLabel:'singapore.tie.org', mapsQuery:'TiE+Singapore+entrepreneurs', est:2002, members:'Open membership', bestFor:'Entrepreneurs, startup founders and investors who want mentorship, funding connections and access to a global innovation network.', desc:"Singapore's chapter of the world's largest entrepreneurship network - mentoring, funding, education and incubation for entrepreneurs at every stage.", tags:['Entrepreneurs','Startups','Funding','Mentoring','Innovation'], about:"<strong>Who it's for:</strong> Entrepreneurs, startup founders, investors and aspiring entrepreneurs of any background.<br><br><strong>What they do:</strong> Singapore chapter of the global TiE network (founded 1992, Silicon Valley). Five pillars: mentoring, networking, education, funding and incubation. Key programmes include TiE Women's Forum and TiE Young Entrepreneurs (TYE).<br><br><strong>How to join:</strong> Visit singapore.tie.org." },
  { id:'apsaras', section:'culture', name:'Apsaras Arts', avatar:'AA', website:'https://www.apsarasarts.com', websiteLabel:'apsarasarts.com', mapsQuery:'Apsaras+Arts+90+Goodman+Road+Singapore', est:null, members:'Open to all', bestFor:'Families and individuals who want to experience or learn world-class Indian classical dance in Singapore.', desc:"Singapore's leading Indian classical performing arts company - acclaimed international Bharatanatyam productions and an arts academy.", tags:['Bharatanatyam','Classical Dance','Arts Academy','Performances','Culture'], about:"<strong>Who it's for:</strong> Anyone who appreciates or wants to learn Indian classical dance. Academy accepts students of all ages.<br><br><strong>What they do:</strong> With 40+ years of experience, Apsaras Arts creates acclaimed international productions rooted in 2,000-year-old Bharatanatyam. Runs the Apsaras Arts Academy at 90 Goodman Road. NAC-funded and multiple arts awards recipient.<br><br><strong>How to join:</strong> Visit apsarasarts.com." },
  { id:'arya-samaj', section:'culture', name:'Arya Samaj Singapore', avatar:'AS', website:'https://www.aryasamajsingapore.org', websiteLabel:'aryasamajsingapore.org', mapsQuery:'Arya+Samaj+Singapore+113+Syed+Alwi+Road', est:1927, members:'Open to all', bestFor:'North Indian Hindu families seeking Vedic cultural grounding, Hindi education and a spiritual community in Singapore.', desc:'One of Singapore\'s oldest Indian organisations - Vedic philosophy, 12 DAV Hindi schools island-wide, yoga, havan ceremonies and interfaith dialogue since 1927.', tags:['Vedic','Hindi Education','Yoga','Spirituality','Cultural','North Indian'], about:"<strong>Who it's for:</strong> North Indian Hindu families and anyone interested in Vedic philosophy. Open to all.<br><br><strong>What they do:</strong> Established in Singapore 1927. Runs 12 DAV Hindi schools. Based at the Arya Samaj Bhavan, 113 Syed Alwi Road. Offers yoga, Vedic chanting, havan ceremonies and interfaith dialogue. Historical note: Pandit Jawaharlal Nehru visited their Rowell Road premises in 1937.<br><br><strong>How to visit:</strong> 113 Syed Alwi Road, Singapore 207681." },
  { id:'imssa', section:'culture', name:'IMSSA - Indian Muslim Social Service Association', avatar:'IM', website:'https://imssa.sg', websiteLabel:'imssa.sg', mapsQuery:'IMSSA+Indian+Muslim+Social+Service+Association+Singapore+Yishun', est:2004, members:'4,000+ families', bestFor:'Indian Muslim families seeking Islamic education programmes, social welfare support and a strong community network.', desc:'Non-profit body serving 4,000+ Indian Muslim families - Islamic education with MUIS, family welfare, health programmes and racial harmony initiatives.', tags:['Indian Muslim','Islamic Education','Welfare','Community','Health','Harmony'], about:"<strong>Who it's for:</strong> Indian Muslim families and individuals seeking Islamic education and community welfare.<br><br><strong>What they do:</strong> Runs six programme teams: Family Development, Health & Fitness, Religious & Cultural (with MUIS), Media, Umrah & Hajj, and Racial Harmony. Over 4,000 families benefit. Headquartered at A'POSH Bizhub, 1 Yishun Industrial Street 1.<br><br><strong>How to join:</strong> Visit imssa.sg." },
  { id:'marwari', section:'culture', name:'Marwari Mitra Mandal Singapore', avatar:'MM', website:'https://www.marwarimitramandal.com', websiteLabel:'marwarimitramandal.com', mapsQuery:'Marwari+Mitra+Mandal+Singapore', est:2005, members:'Open to all', bestFor:'Marwari families seeking a tight-knit community of shared culture, festivals and business values in Singapore.', desc:"The Marwari diaspora's home in Singapore - cultural celebrations, social events and welfare, with the annual Ritz-Carlton Diwali Ball as their flagship event.", tags:['Marwari','Festivals','Diwali','Cultural','Rajasthani','Community'], about:"<strong>Who it's for:</strong> Members of the Marwari community and their families in Singapore.<br><br><strong>What they do:</strong> Their annual Diwali Ball at the Ritz-Carlton Grand Ballroom is one of Singapore's most prestigious Indian community events, graced by the Indian High Commissioner and Singapore Government Ministers. Also organises Sundar Kaand, Holi, sports events and more.<br><br><strong>How to join:</strong> Visit marwarimitramandal.com." },
  { id:'ramakrishna', section:'culture', name:'Ramakrishna Mission Singapore', avatar:'RK', website:'https://www.ramakrishna.org.sg', websiteLabel:'ramakrishna.org.sg', mapsQuery:'Ramakrishna+Mission+Singapore+179+Bartley+Road', est:1928, members:'Open to all', bestFor:'Anyone seeking Vedanta spirituality, yoga, Sanskrit learning or community welfare services - open regardless of religion.', desc:"Singapore's branch of the global Ramakrishna Order - daily worship, yoga, Sanskrit, a kindergarten, boys' home, library and welfare services since 1928.", tags:['Vedanta','Yoga','Sanskrit','Spirituality','Welfare','Interfaith'], about:"<strong>Who it's for:</strong> Anyone seeking Vedanta spirituality, yoga or welfare services. Open to all regardless of religion.<br><br><strong>What they do:</strong> Established in Singapore 7 August 1928. Runs a kindergarten, Boys' Home, library with 11,522 books, homeopathy centre and WINGS counselling. Offers daily worship, bhajans, yoga, Sanskrit and retreats. Located at 179 Bartley Road, S539784.<br><br><strong>Temple hours:</strong> Morning 6:30–11:30am, Afternoon 3:30–8:30pm daily." },
  { id:'sifas', section:'culture', name:'SIFAS - Singapore Indian Fine Arts Society', avatar:'SF', website:'https://www.sifas.org', websiteLabel:'sifas.org', mapsQuery:'SIFAS+Singapore+Indian+Fine+Arts+Society+Middle+Road', est:1949, members:'1,800+ members', bestFor:"Students of all ages who want to learn Indian classical music or dance from Singapore's most established arts institution.", desc:"Singapore's pioneer Indian arts institution since 1949 - 18 disciplines including Bharatanatyam, Kathak, Carnatic, Hindustani and Veena, with 1,800+ members.", tags:['Bharatanatyam','Carnatic','Hindustani','Kathak','Dance','Music','Arts'], about:"<strong>Who it's for:</strong> Students of all ages wanting to learn Indian classical music or dance.<br><br><strong>What they do:</strong> Founded 1949 with 12 members - now 1,800+ members with 35 tutors teaching 18 disciplines. Annual Kala Ratna award recognises outstanding contributors since 1986. Celebrated 75 years in 2024 at Esplanade. Located at 250/252 Middle Road.<br><br><strong>How to join:</strong> Enrol at sifas.org. Bursary schemes available." },
  { id:'sinda', section:'culture', name:'SINDA - Singapore Indian Development Association', avatar:'SI', website:'https://www.sinda.org.sg', websiteLabel:'sinda.org.sg', mapsQuery:'SINDA+Singapore+Indian+Development+Association', est:1990, members:'60,000+ households', bestFor:'Singapore Citizen and PR Indian families - especially those with school-going children, youth or families needing social and financial support.', desc:"Singapore's statutory self-help group for the Indian community - 100+ programmes covering education, youth, family welfare, STEP tuition and financial assistance since 1990.", tags:['Education','Tuition','Youth','Welfare','Family','Single Mothers'], about:"<strong>Who it's for:</strong> Singapore Citizen and PR Indian families - especially those with school-going children or families needing assistance.<br><br><strong>What they do:</strong> Runs 100+ programmes: STEP tuition, Project Strive, SINDA Youth Club (18–35), Project Athena (single Indian mothers) and social & financial assistance. Reaches 60,000+ Indian households. All programmes heavily subsidised or free for Citizens and PRs.<br><br><strong>How to access:</strong> Visit sinda.org.sg." },
  { id:'sgs', section:'culture', name:'Singapore Gujarati Society (SGS)', avatar:'SG', website:'https://www.sgs.org.sg', websiteLabel:'sgs.org.sg', mapsQuery:'Singapore+Gujarati+Bhavan+13+Cuff+Road+Singapore+209724', est:1956, members:'Open to all Gujaratis', bestFor:'Gujarati families looking to stay connected to their culture, language and festivals while building a warm community in Singapore.', desc:"The Gujarati community's home in Singapore since 1956 - cultural festivals, Navratri, Utraan (kite festival), youth and women's programmes, based at Singapore Gujarati Bhavan in Little India.", tags:['Gujarati','Navratri','Cultural','Festivals','Women','Youth','Community'], about:"<strong>Who it's for:</strong> Gujaratis of all backgrounds in Singapore.<br><br><strong>What they do:</strong> Organises Navratri (Garba and Raas), Utraan, Diwali and cultural programmes. Based at the 5-storey Singapore Gujarati Bhavan, 13 Cuff Road, Little India. The sister Singapore Gujarati School (sgsl.org.sg, est. 1947) offers Saturday Gujarati classes leading to Cambridge-certified NTIL exams.<br><br><strong>How to join:</strong> Visit sgs.org.sg or email info@sgs.org.sg." },
  { id:'ssa', section:'culture', name:'Singapore Sindhi Association (SSA)', avatar:'SS', website:'https://singaporesindhi.com.sg', websiteLabel:'singaporesindhi.com.sg', mapsQuery:'Singapore+Sindhi+Association+795+Mountbatten+Road+Sindhu+House', est:1921, members:'650+ members', bestFor:'Sindhi families seeking cultural connection, religious events and a warm community of ~7,000 Sindhis.', desc:"One of Singapore's oldest Indian associations - 100 years of serving the Sindhi community from Sindhu House at 795 Mountbatten Road.", tags:['Sindhi','Community','Cultural','Religious Events','Charitable','Heritage','Business'], about:"<strong>Who it's for:</strong> All adult Sindhis in Singapore and their families.<br><br><strong>What they do:</strong> Founded 1921 - one of Singapore's oldest registered Indian associations. PM Lee Hsien Loong attended their centennial celebration in 2022. Based at Sindhu House, 795 Mountbatten Road (purchased 1955). Organises religious events, social events, charitable drives, pro bono legal clinics and sports activities.<br><br><strong>How to join:</strong> Visit singaporesindhi.com.sg." },
  { id:'sjrs', section:'culture', name:'SJRS - Singapore Jain Religious Society', avatar:'SJ', website:'https://www.sjrs.org.sg', websiteLabel:'sjrs.org.sg', mapsQuery:'Singapore+Jain+Religious+Society+18+Jalan+Yasin+Singapore+417991', est:1972, members:'1,500+ Jains in Singapore', bestFor:'Jain families seeking a spiritual home, Jain education for children and a unified Jain community regardless of sect.', desc:'The official Jain community in Singapore since 1972 - welcoming all Jains regardless of sect. Jain Shala classes, Paryushan, Das Lakshan, daily prayers at 18 Jalan Yasin.', tags:['Jain','Paryushan','Jain Shala','Spirituality','Ahimsa','Vegetarian'], about:"<strong>Who it's for:</strong> All Jains in Singapore regardless of sect - Sthanakvasi, Deravasi, Terapanthi, Digambar, Oswal or Porwad.<br><br><strong>What they do:</strong> The sole official representative of Singapore's Jain community. Based at 18 Jalan Yasin, S417991 (nearest MRT: Eunos). Runs Sunday Jain Shala classes, adult Swadhyay sessions, Paryushan and all Jain festivals.<br><br><strong>Visiting hours:</strong> Morning 8:00–11:00am Mon–Fri, 8:00am–12:30pm Sat/Sun/PH. Evening 6:00–8:00pm Mon–Sat. Visit sjrs.org.sg." },
  { id:'iwa', section:'women', name:"Indian Women's Association (IWA) Singapore", avatar:'IW', website:'https://www.iwasingapore.org', websiteLabel:'iwasingapore.org', mapsQuery:'Indian+Women+Association+Singapore+31+Cantonment+Road', est:1998, members:'12,000+ followers', bestFor:'Indian women newly arrived in Singapore who want instant community, genuine friendships and a support system beyond the office.', desc:"Singapore's most active pan-Indian women's community - cultural events, wellness, social gatherings, networking and charitable drives.", tags:["Women's Network",'Cultural Events','Wellness','Networking','Charity','Community'], about:"<strong>Who it's for:</strong> Indian women in Singapore - both expatriates and Singapore-based - of any age.<br><br><strong>What they do:</strong> Founded 1998. Runs cultural celebrations, wellness workshops, professional networking, social gatherings and charitable drives. With 12,000+ social media followers, IWA is the go-to for Indian women new to Singapore. Located at 31 Cantonment Road, S089747.<br><br><strong>How to join:</strong> Apply via iwasingapore.org." },
  { id:'sgia', section:'sports', name:'Singapore Indian Association (SGIA)', avatar:'SA', website:'https://sgia.sg', websiteLabel:'sgia.sg', mapsQuery:'Singapore+Indian+Association+SGIA+Balestier+Road', est:1923, members:'1,000+ members', bestFor:'Indian families and sports enthusiasts looking for weekend cricket, hockey, football and a century of vibrant community spirit at Balestier.', desc:"Singapore's oldest Indian social and sports club since 1923 - cricket, hockey, football, tennis, futsal and the annual National Day Carnival drawing 800+ attendees.", tags:['Cricket','Hockey','Football','Tennis','Futsal','Sports','Heritage'], about:"<strong>Who it's for:</strong> Indian community members of all ages - from families to competitive sports players.<br><br><strong>What they do:</strong> Established 1923. Located at the historic Balestier Plain clubhouse (PM Jawaharlal Nehru laid the foundation stone in 1951). The National Day Carnival draws 800+ attendees yearly. Regularly attended by Singapore MPs.<br><br><strong>How to join:</strong> Visit sgia.sg." },
  { id:'ska', section:'sports', name:'Singapore Khalsa Association (SKA)', avatar:'SK', website:'https://singaporekhalsa.org.sg', websiteLabel:'singaporekhalsa.org.sg', mapsQuery:'Singapore+Khalsa+Association+2+Tessensohn+Road', est:1931, members:'Open membership', bestFor:'Sikh and broader Indian community members who want competitive sports, cultural events and a vibrant social clubhouse in one place.', desc:'Premier sports, cultural and recreational institution since 1931 - SKA FC are 3 consecutive SFL1 champions (2022–24), plus football academies, hockey and Khalsa Kindergarten.', tags:['Football','Hockey','Cricket','Badminton','Sikh Community','Sports'], about:"<strong>Who it's for:</strong> Primarily the Sikh community, but open to the broader Indian and Singaporean community.<br><br><strong>What they do:</strong> Established 8 May 1931. Located at 2 Tessensohn Road, S217646. SKA FC are 3 consecutive Singapore Football League 1 champions (2022, 2023, 2024). Runs Khalsa Kindergarten (est. 1992) and Young Khalsa youth wing. A popular events and wedding venue.<br><br><strong>How to join:</strong> Visit singaporekhalsa.org.sg." }
];

var SECTION_MAP = {};
SECTIONS.forEach(function(s){ SECTION_MAP[s.key] = s; });

function renderCard(g){
  var sec=SECTION_MAP[g.section]||{},color=sec.color||'#E8650A',bg=sec.bg||'#FFF3E8',border=sec.border||'#F5C8A0',label=sec.label||'';
  var estChip=g.est?'<span class="chip chip-year">Est. '+g.est+'</span>':'';
  var membersChip=g.members?'<span class="chip chip-members">'+g.members+'</span>':'';
  var tagsHtml=g.tags.map(function(t){ return '<span class="tag">'+t+'</span>'; }).join('');
  var mapsUrl='https://maps.google.com/?q='+g.mapsQuery;
  var styleAttr='style="--cat-color:'+color+';--cat-bg:'+bg+';--cat-border:'+border+';"';
  var chevronSvg='<svg viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M3 5L7 9L11 5" stroke="'+color+'" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  return '<article class="group-card" '+styleAttr+' data-section="'+g.section+'" id="card-'+g.id+'">'
    +'<div class="card-top">'
    +'<div class="name-row"><div class="g-avatar" aria-hidden="true">'+g.avatar+'</div><div class="name-info"><p class="card-name">'+g.name+'</p><div class="meta-chips"><span class="chip chip-cat">'+label+'</span>'+estChip+membersChip+'</div></div></div>'
    +'<div class="best-for"><span class="best-for-icon" aria-hidden="true">💡</span><span><strong>Best for:</strong> '+g.bestFor+'</span></div>'
    +'<p class="card-desc">'+g.desc+'</p>'
    +'</div>'
    +'<div class="tags-row">'+tagsHtml+'</div>'
    +'<div class="about-bar" role="button" tabindex="0" aria-expanded="false" aria-controls="about-'+g.id+'" onclick="toggleAbout(\''+g.id+'\')" onkeydown="if(event.key===\'Enter\'||event.key===\' \')toggleAbout(\''+g.id+'\')">'
    +'<span class="about-left"><span class="about-dot"></span><span id="label-'+g.id+'">About this group</span></span>'
    +'<span class="about-chevron">'+chevronSvg+'</span>'
    +'</div>'
    +'<div class="about-body" id="about-'+g.id+'" role="region" aria-label="About '+g.name+'"><div class="about-inner"><div class="about-text">'+g.about+'</div></div></div>'
    +'<div class="card-actions">'
    +'<a href="'+g.website+'" target="_blank" rel="noopener noreferrer" class="btn btn-primary" onclick="event.stopPropagation()" aria-label="Visit '+g.name+' website">🌐 Visit Website</a>'
    +'<a href="'+mapsUrl+'" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" onclick="event.stopPropagation()" aria-label="Find '+g.name+' on Google Maps">🗺 Find on Maps</a>'
    +'</div>'
    +'</article>';
}

function renderAll(){
  var container=document.getElementById('groups-container'),html='';
  SECTIONS.forEach(function(sec){
    var cards=GROUPS.filter(function(g){ return g.section===sec.key; });
    if(!cards.length) return;
    html+='<section class="group-section" id="sec-'+sec.key+'" data-section="'+sec.key+'">'
      +'<h2 class="section-title"><span class="section-dot" style="background:'+sec.color+'" aria-hidden="true"></span>'+sec.label+'</h2>';
    cards.forEach(function(g){ html+=renderCard(g); });
    html+='</section>';
  });
  container.innerHTML=html;
  document.getElementById('totalCount').textContent=GROUPS.length;
  document.getElementById('visibleCount').textContent=GROUPS.length+' shown';
  var ests=GROUPS.filter(function(g){ return g.est; }).map(function(g){ return g.est; });
  if(ests.length) document.getElementById('oldestEst').textContent=Math.min.apply(null,ests);
}

function toggleAbout(id){
  var cardEl=document.getElementById('card-'+id),aboutBody=document.getElementById('about-'+id),bar=cardEl?cardEl.querySelector('.about-bar'):null,label=document.getElementById('label-'+id);
  if(!cardEl||!aboutBody) return;
  var isOpen=cardEl.classList.contains('is-open');
  cardEl.classList.toggle('is-open',!isOpen); aboutBody.classList.toggle('open',!isOpen);
  if(bar) bar.setAttribute('aria-expanded',String(!isOpen));
  if(label) label.textContent=isOpen?'About this group':'Hide details';
}

var activeSection='all';
function applyAllFilters(){
  var q=(document.getElementById('searchInput').value||'').toLowerCase().trim();
  var cards=document.querySelectorAll('.group-card'),shown=0;
  cards.forEach(function(card){ var vis=(activeSection==='all'||card.dataset.section===activeSection)&&(!q||card.innerText.toLowerCase().indexOf(q)!==-1); card.style.display=vis?'':'none'; if(vis) shown++; });
  document.querySelectorAll('.group-section').forEach(function(sec){ var any=Array.from(sec.querySelectorAll('.group-card')).some(function(c){ return c.style.display!=='none'; }); sec.style.display=any?'':'none'; });
  document.getElementById('visibleCount').textContent=shown+' shown';
  document.getElementById('noResults').style.display=shown===0?'flex':'none';
}
function setSection(val,btn){
  activeSection=val;
  document.querySelectorAll('.filter-chip[data-section]').forEach(function(b){ b.className='filter-chip'; b.setAttribute('aria-pressed','false'); });
  if(btn){ btn.className='filter-chip active-'+val; btn.setAttribute('aria-pressed','true'); }
  applyAllFilters();
}
function applySearch(){ var val=document.getElementById('searchInput').value; document.getElementById('searchClear').classList.toggle('visible',val.length>0); applyAllFilters(); }
function clearSearch(){ document.getElementById('searchInput').value=''; document.getElementById('searchClear').classList.remove('visible'); applyAllFilters(); }
function resetFilters(){
  activeSection='all';
  document.querySelectorAll('.filter-chip[data-section]').forEach(function(b){ b.className='filter-chip'; b.setAttribute('aria-pressed','false'); });
  var allBtn=document.querySelector('.filter-chip[data-section="all"]'); if(allBtn){ allBtn.className='filter-chip active-all'; allBtn.setAttribute('aria-pressed','true'); }
  document.getElementById('searchInput').value=''; document.getElementById('searchClear').classList.remove('visible');
  applyAllFilters();
}
window.addEventListener('scroll',function(){ var b=document.getElementById('backToTop'); if(b) b.classList.toggle('visible',window.scrollY>400); });
window.toggleAbout=toggleAbout; window.setSection=setSection;
window.applySearch=applySearch; window.clearSearch=clearSearch; window.resetFilters=resetFilters;
renderAll();
</script>
PAGE_SCRIPTS;

$siteRoot = dirname(__DIR__);
require $siteRoot . '/includes/header.php';
?>
<main id="main-content">
<div class="page-body">

  <!-- LEFT SIDEBAR — preserved exactly -->
  <aside class="filter-sidebar" aria-label="Filter community groups">
    <h3>Filter <button class="filter-reset" onclick="resetFilters()" aria-label="Reset all filters">Reset all</button></h3>
    <div class="filter-group">
      <span class="filter-group-label">Category</span>
      <button class="filter-chip active-all"    data-section="all"          onclick="setSection('all',this)"          aria-pressed="true">All Groups</button>
      <button class="filter-chip"               data-section="professional" onclick="setSection('professional',this)" aria-pressed="false">💼 Professional</button>
      <button class="filter-chip"               data-section="culture"      onclick="setSection('culture',this)"      aria-pressed="false">🪔 Community &amp; Culture</button>
      <button class="filter-chip"               data-section="women"        onclick="setSection('women',this)"        aria-pressed="false">👩 Women's Groups</button>
      <button class="filter-chip"               data-section="sports"       onclick="setSection('sports',this)"       aria-pressed="false">🏏 Sports &amp; Recreation</button>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <div class="list-header">
      <h2>Groups</h2>
      <span class="count-badge" id="visibleCount">15 shown</span>
    </div>

    <div class="search-bar" role="search">
      <div class="search-wrap">
        <span class="search-icon" aria-hidden="true">🔍</span>
        <input type="text" id="searchInput" placeholder="Search group name, category, activity…" oninput="applySearch()" autocomplete="off" aria-label="Search community groups">
        <button class="search-clear" id="searchClear" onclick="clearSearch()" aria-label="Clear search">✕</button>
      </div>
    </div>

    <div class="note-box" role="note">
      <strong>ℹ️ Before you reach out:</strong> Group details, membership fees and contact information may change. Always verify directly with the group via their official website before attending events. Last updated March 2026.
    </div>

    <div class="no-results" id="noResults" role="status" aria-live="polite">
      <div class="emoji">🔍</div>
      <p>No groups match your search. Try different keywords or reset the filter.</p>
      <button onclick="resetFilters()">✕ Clear filters</button>
    </div>

    <div id="groups-container" aria-label="Community groups directory"></div>
  </div><!-- end main-content -->

</div><!-- end page-body -->

<!-- ═══════════════════════════════════════════════════
     JOIN COMMUNITY SECTION
════════════════════════════════════════════════════ -->
<?php require $siteRoot . '/includes/footer.php'; ?>