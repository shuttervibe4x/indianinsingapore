<?php
$pageTitle = 'Relocation Guide for Indians in Singapore – Your First 30 Days';
$metaDescription = 'A practical relocation guide for Indians moving to Singapore. Covers Employment Pass, housing, banking, schools, healthcare, Indian food and your first-week checklist.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<meta name="keywords" content="relocation guide Singapore Indians, moving to Singapore from India, Employment Pass Singapore, housing Singapore expats, Indian community Singapore, cost of living Singapore Indians">
<link rel="canonical" href="https://www.indianinsingapore.com/relocation/">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/relocation/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Relocation Guide for Indians in Singapore – Your First 30 Days">
<meta property="og:description" content="Practical, no-fluff guide for Indians moving to Singapore - visas, housing, banking, schools, healthcare and a first-week checklist.">
<meta property="og:image" content="https://indianinsingapore.com/assets/og-relocation.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Singapore skyline - relocation guide for Indians">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Relocation Guide for Indians in Singapore">
<meta name="twitter:description" content="Practical guide for Indians moving to Singapore - visas, housing, banking, schools and your first-week checklist.">
<meta name="twitter:image" content="https://indianinsingapore.com/assets/og-relocation.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://www.indianinsingapore.com/relocation/",
      "url": "https://www.indianinsingapore.com/relocation/",
      "name": "Relocation Guide for Indians in Singapore – Your First 30 Days",
      "description": "A practical, community-vetted relocation guide for Indians moving to Singapore.",
      "inLanguage": "en-SG",
      "isPartOf": { "@type": "WebSite", "@id": "https://www.indianinsingapore.com/", "url": "https://www.indianinsingapore.com/", "name": "Indian in Singapore" },
      "breadcrumb": { "@type": "BreadcrumbList", "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.indianinsingapore.com/" },
        { "@type": "ListItem", "position": 2, "name": "Settle", "item": "https://www.indianinsingapore.com/relocation/" },
        { "@type": "ListItem", "position": 3, "name": "Relocation Guide", "item": "https://www.indianinsingapore.com/relocation/" }
      ]}
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        { "@type": "Question", "name": "Is Singapore expensive for Indians?", "acceptedAnswer": { "@type": "Answer", "text": "Singapore is a high cost-of-living city. Housing is the biggest expense - expect S$2,200–S$5,500/month for a family-sized apartment. However, hawker meals cost S$4–S$7 and public transport is world-class and affordable at ~S$128/month for an unlimited pass." } },
        { "@type": "Question", "name": "Which areas are good for Indian families?", "acceptedAnswer": { "@type": "Answer", "text": "Little India (Serangoon Road area) is the cultural heart. For families, Districts 15/16 (East Coast, Katong), Tampines, and Woodlands are popular with a strong Indian community presence, Indian grocery stores and temples nearby." } },
        { "@type": "Question", "name": "Can I find vegetarian or Jain food easily in Singapore?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Singapore has 37 verified 100% pure vegetarian Indian restaurants across 7 areas, with Jain and Saatvik options clearly marked. Little India has the highest concentration." } }
      ]
    }
  ]
}
</script>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
PAGE_HEAD_META;
$pageStyles = <<<'PAGE_STYLES'
<style>
/* ═══════════════════════════════════════════════
   1. RESET & ROOT VARIABLES (aligned with homepage)
═══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }

:root {
  /* Core palette — canonical homepage values */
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

  /* Category colours */
  --cat-settle:#2563EB; --cat-settle-light:#EFF6FF; --cat-settle-border:#BFDBFE;
  --cat-flavours:#E8650A; --cat-flavours-light:#FFF3EA; --cat-flavours-border:#FFD4A8;
  --cat-family:#1E7E34; --cat-family-light:#E8F5EC; --cat-family-border:#BBE0C5;
  --cat-community:#9333EA; --cat-community-light:#F5F3FF; --cat-community-border:#DDD6FE;

  /* Page-specific (prefixed to avoid stomping homepage palette) */
  --reloc-green:#2D7A3A; --reloc-green-light:#EAF5EC;
  --amber-page:#F59E0B; --amber-page-light:#FFFBEB;
  --red-page:#C0392B; --red-page-light:#FFF0EE;
  --card-radius:12px;
}

html { scroll-behavior:smooth; scroll-padding-top:110px; }
body { font-family:'Outfit',sans-serif; background:var(--bg); color:var(--text); line-height:1.6; min-height:100vh; display:flex; flex-direction:column; -webkit-font-smoothing:antialiased; }

/* ═══════════════════════════════════════════════
   2. TRICOLOR STRIPE
═══════════════════════════════════════════════ */
.top-stripe { height:4px; background:linear-gradient(90deg,#FF9933 0%,#FF9933 33.33%,#FFFFFF 33.33%,#FFFFFF 66.66%,#138808 66.66%,#138808 100%); flex-shrink:0; }

/* ═══════════════════════════════════════════════
   3. NAV — FULL DROPDOWN (matches homepage exactly)
═══════════════════════════════════════════════ */
.site-nav { position:sticky; top:0; z-index:200; background:rgba(253,250,246,0.95); backdrop-filter:blur(14px); -webkit-backdrop-filter:blur(14px); border-bottom:1px solid var(--border); }
.nav-inner { max-width:1140px; margin:0 auto; padding:0 24px; height:62px; display:flex; align-items:center; justify-content:space-between; gap:8px; position:relative; }
.nav-logo { text-decoration:none; display:flex; align-items:center; gap:9px; flex-shrink:0; }
.nav-logo-mark { font-size:20px; line-height:1; }
.nav-logo-text { font-family:'Outfit',sans-serif; font-size:14.5px; font-weight:600; color:var(--text); white-space:nowrap; }
.nav-logo-text em { font-style:normal; color:var(--saffron); }
.nav-links { display:flex; align-items:center; gap:4px; }
.nav-dropdown { position:relative; }
.nav-cat { display:inline-flex; align-items:center; gap:7px; font-size:15px; font-weight:700; color:var(--text-mid); background:none; border:none; padding:9px 16px; border-radius:var(--radius-sm); cursor:pointer; transition:background 0.18s, color 0.18s; white-space:nowrap; font-family:'Outfit',sans-serif; line-height:1; }
.nav-cat:hover, .nav-cat:focus-visible { background:var(--saffron-light); color:var(--saffron); outline:none; }
.nav-cat-arrow { font-size:11px; opacity:0.5; transition:transform 0.2s; display:inline-block; }
.nav-cat--active { background:var(--saffron-light); color:var(--saffron); }
.nav-dropdown.is-open .nav-cat, .nav-dropdown.is-hover .nav-cat { background:var(--saffron-light); color:var(--saffron); }
.nav-dropdown.is-open .nav-cat-arrow, .nav-dropdown.is-hover .nav-cat-arrow { transform:rotate(180deg); }
.nav-dropdown-menu { display:none; position:absolute; top:calc(100% + 8px); left:50%; transform:translateX(-50%); background:var(--white); border:1.5px solid var(--border); border-top:3px solid var(--saffron); border-radius:var(--radius-md); box-shadow:0 16px 48px rgba(0,0,0,0.14), 0 2px 8px rgba(0,0,0,0.08); min-width:260px; padding:10px; z-index:300; flex-direction:column; gap:3px; }
.nav-dropdown-menu::before { content:''; position:absolute; top:-11px; left:0; right:0; height:11px; background:transparent; }
.nav-dropdown.is-open .nav-dropdown-menu, .nav-dropdown.is-hover .nav-dropdown-menu { display:flex; }
.nav-dropdown-menu a { display:flex; align-items:center; gap:11px; font-size:15px; font-weight:600; color:var(--text-mid); text-decoration:none; padding:12px 14px; border-radius:var(--radius-sm); transition:background 0.15s, color 0.15s; }
.nav-dropdown-menu a:hover { background:var(--saffron-light); color:var(--saffron); }
.nav-dropdown-menu a[aria-current="page"] { background:var(--saffron-light); color:var(--saffron); font-weight:700; }
.nav-dropdown-menu .menu-label { font-size:10px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; color:var(--muted); padding:6px 14px 4px; display:block; border-bottom:1px solid var(--border-light); margin-bottom:4px; }
.nav-dropdown-menu .menu-soon { display:inline-block; font-size:8.5px; font-weight:700; letter-spacing:0.8px; text-transform:uppercase; background:var(--amber-light); color:var(--amber); border-radius:4px; padding:1px 6px; margin-left:auto; flex-shrink:0; }
.nav-cta { display:inline-flex; align-items:center; gap:7px; font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:700; background:var(--saffron); color:var(--white); border:none; padding:9px 18px; border-radius:var(--radius-sm); text-decoration:none; white-space:nowrap; cursor:pointer; transition:background 0.18s, transform 0.18s, box-shadow 0.18s; box-shadow:0 3px 12px rgba(232,101,10,0.28); flex-shrink:0; margin-left:6px; }
.nav-cta:hover { background:var(--saffron-dark); transform:translateY(-1px); box-shadow:0 5px 18px rgba(232,101,10,0.38); }
.nav-cta:focus-visible { outline:3px solid var(--saffron); outline-offset:3px; }
.nav-hamburger { display:none; background:none; border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:7px 11px; cursor:pointer; font-size:17px; color:var(--text); line-height:1; transition:border-color 0.18s; }
.nav-hamburger:hover { border-color:var(--saffron); color:var(--saffron); }
@media(max-width:780px){
  .nav-links { display:none; }
  .nav-links.is-open { display:flex; flex-direction:column; align-items:stretch; position:absolute; top:63px; left:0; right:0; background:var(--white); border-bottom:1px solid var(--border); padding:10px 16px 20px; gap:4px; box-shadow:var(--shadow-md); max-height:calc(100vh - 107px); overflow-y:auto; z-index:300; }
  .nav-hamburger { display:block; }
  .nav-cta { display:none; }
  .nav-dropdown { width:100%; }
  .nav-cat { width:100%; justify-content:space-between; padding:12px 14px; font-size:14px; border-radius:var(--radius-sm); border:1.5px solid var(--border-light); }
  .nav-cat:hover, .nav-cat--active, .nav-dropdown.is-open .nav-cat { border-color:var(--saffron-mid); }
  .nav-dropdown-menu { display:none; position:static; transform:none; box-shadow:none; border:none; background:var(--bg); border-radius:var(--radius-sm); margin:4px 0 4px 16px; padding:4px; }
  .nav-dropdown.is-open .nav-dropdown-menu { display:flex; }
  .nav-dropdown-menu a { font-size:13px; padding:9px 12px; }
  .nav-dropdown-menu .menu-label { display:none; }
}

/* ═══════════════════════════════════════════════
   4. LIVE TICKER
═══════════════════════════════════════════════ */
.ticker-wrap { background:#0E0E18; height:44px; display:flex; align-items:stretch; overflow:hidden; border-bottom:1px solid rgba(255,255,255,0.07); z-index:199; position:relative; }
.ticker-label { display:flex; align-items:center; gap:8px; background:var(--saffron); color:#fff; font-size:9px; font-weight:800; letter-spacing:2.2px; text-transform:uppercase; padding:0 28px 0 20px; flex-shrink:0; white-space:nowrap; clip-path:polygon(0 0,calc(100% - 10px) 0,100% 50%,calc(100% - 10px) 100%,0 100%); }
.ticker-label-dot { width:6px; height:6px; background:rgba(255,255,255,0.9); border-radius:50%; animation:pulseDot 2s ease-in-out infinite; flex-shrink:0; }
@keyframes pulseDot { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.35;transform:scale(0.75);} }
.ticker-viewport { flex:1; overflow:hidden; -webkit-mask-image:linear-gradient(90deg,transparent 0%,black 3%,black 97%,transparent 100%); mask-image:linear-gradient(90deg,transparent 0%,black 3%,black 97%,transparent 100%); }
.ticker-track { display:inline-flex; align-items:center; height:44px; animation:tickerScroll 30s linear infinite; will-change:transform; }
.ticker-track:hover { animation-play-state:paused; }
@keyframes tickerScroll { from{transform:translateX(0);}to{transform:translateX(-50%);} }
.ticker-item { display:inline-flex; align-items:center; gap:10px; padding:0 24px; white-space:nowrap; height:100%; }
.ticker-item__tag { font-size:8.5px; font-weight:800; letter-spacing:1px; text-transform:uppercase; padding:2px 7px; border-radius:4px; line-height:1.6; flex-shrink:0; }
.tag--fx{background:rgba(99,179,237,0.18);color:#90cdf4;} .tag--gold{background:rgba(246,173,85,0.18);color:#f6ad55;} .tag--index{background:rgba(104,211,145,0.18);color:#68d391;} .tag--sky{background:rgba(154,230,180,0.18);color:#9ae6b4;} .tag--psi{background:rgba(197,191,255,0.18);color:#c3b5fd;}
.ticker-item__label{font-size:11px;font-weight:500;color:rgba(255,255,255,0.55);}
.ticker-item__value{font-size:13px;font-weight:700;color:#fff;font-variant-numeric:tabular-nums;}
.ticker-item__change{font-size:11.5px;font-weight:700;font-variant-numeric:tabular-nums;}
.ticker-item__change--up{color:#68d391;} .ticker-item__change--down{color:#fc8181;} .ticker-item__change--flat{color:rgba(255,255,255,0.3);}
.ticker-sep{display:inline-block;width:3px;height:3px;border-radius:50%;background:rgba(255,255,255,0.18);flex-shrink:0;margin:0 4px;}
.ticker-loading{font-size:11px;color:rgba(255,255,255,0.28);padding:0 28px;animation:shimmer 1.5s ease-in-out infinite;}
@keyframes shimmer{0%,100%{opacity:0.28;}50%{opacity:0.6;}}

/* ═══════════════════════════════════════════════
   5. JOIN COMMUNITY SECTION (matches homepage)
═══════════════════════════════════════════════ */
.join-section { background:linear-gradient(135deg,#1A1A2E 0%,#2D2D42 50%,#1A1A2E 100%); padding:80px 0 88px; position:relative; overflow:hidden; }
.join-section::before { content:''; position:absolute; inset:0; background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.8' fill='%23E8650A' fill-opacity='0.06'/%3E%3C/svg%3E"); pointer-events:none; }
.join-section::after { content:''; position:absolute; top:-120px; right:-100px; width:500px; height:500px; border-radius:50%; background:radial-gradient(circle,rgba(232,101,10,0.12) 0%,transparent 65%); pointer-events:none; }
.join-inner { display:grid; grid-template-columns:1fr; gap:48px; position:relative; z-index:1; }
@media(min-width:840px){ .join-inner { grid-template-columns:1fr 1fr; align-items:center; gap:64px; } }
.join-container { max-width:1140px; margin:0 auto; padding:0 24px; }
.join-eyebrow { display:inline-flex; align-items:center; gap:8px; font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--saffron); background:rgba(232,101,10,0.12); border:1px solid rgba(232,101,10,0.25); border-radius:30px; padding:5px 16px; margin-bottom:24px; }
.join-eyebrow-dot { width:6px; height:6px; background:var(--saffron); border-radius:50%; animation:pulseDot 2s ease-in-out infinite; }
.join-h2 { font-family:'Cormorant Garamond',serif; font-size:clamp(32px,4.5vw,52px); font-weight:700; line-height:1.08; letter-spacing:-0.025em; color:var(--white); margin-bottom:18px; }
.join-h2 span { color:var(--saffron); }
.join-desc { font-size:15px; color:rgba(255,255,255,0.62); line-height:1.8; margin-bottom:28px; max-width:440px; }
.join-perks { display:flex; flex-direction:column; gap:12px; }
.join-perk { display:flex; align-items:flex-start; gap:12px; }
.join-perk-icon { font-size:18px; line-height:1; flex-shrink:0; margin-top:1px; }
.join-perk-text { font-size:13.5px; color:rgba(255,255,255,0.7); line-height:1.55; }
.join-perk-text strong { color:rgba(255,255,255,0.92); font-weight:600; }
.join-form-card { background:var(--white); border-radius:var(--radius-lg); padding:36px 32px 32px; box-shadow:0 24px 64px rgba(0,0,0,0.35), 0 4px 12px rgba(0,0,0,0.15); }
.join-form-title { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; color:var(--text); letter-spacing:-0.02em; margin-bottom:6px; }
.join-form-subtitle { font-size:13px; color:var(--text-light); line-height:1.55; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid var(--border-light); }
.join-form { display:flex; flex-direction:column; gap:14px; }
.join-field { display:flex; flex-direction:column; gap:5px; }
.join-field-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
@media(max-width:480px){ .join-field-row { grid-template-columns:1fr; } }
.join-label { font-size:11.5px; font-weight:700; letter-spacing:0.5px; color:var(--text-mid); text-transform:uppercase; }
.join-label span { color:var(--saffron); margin-left:2px; }
.join-input, .join-select { width:100%; padding:12px 14px; font-family:'Outfit',sans-serif; font-size:14px; color:var(--text); background:var(--bg); border:1.5px solid var(--border); border-radius:var(--radius-sm); outline:none; transition:border-color 0.18s, background 0.18s, box-shadow 0.18s; appearance:none; -webkit-appearance:none; }
.join-input::placeholder { color:var(--muted); }
.join-input:focus, .join-select:focus { border-color:var(--saffron); background:var(--white); box-shadow:0 0 0 3px rgba(232,101,10,0.1); }
.join-phone-wrap { position:relative; display:flex; }
.join-phone-code { padding:0 8px 0 10px; background:var(--border-light); border:1.5px solid var(--border); border-right:none; border-radius:var(--radius-sm) 0 0 var(--radius-sm); font-size:13px; font-weight:600; color:var(--text-mid); white-space:nowrap; flex-shrink:0; cursor:pointer; appearance:none; -webkit-appearance:none; font-family:'Outfit',sans-serif; outline:none; min-width:90px; transition:border-color 0.18s, background 0.18s; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23909090'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 8px center; padding-right:22px; }
.join-phone-code:focus { border-color:var(--saffron); background-color:var(--white); }
.join-phone-wrap .join-input { border-radius:0 var(--radius-sm) var(--radius-sm) 0; border-left:none; flex:1; min-width:0; }
.join-phone-wrap .join-input:focus { border-left:none; }
.join-select-wrap { position:relative; }
.join-select-wrap::after { content:'▾'; position:absolute; right:13px; top:50%; transform:translateY(-50%); font-size:11px; color:var(--muted); pointer-events:none; }
.join-select { padding-right:32px; cursor:pointer; }
.join-submit { width:100%; padding:15px 24px; font-family:'Outfit',sans-serif; font-size:15px; font-weight:700; background:var(--saffron); color:var(--white); border:none; border-radius:var(--radius-sm); cursor:pointer; transition:background 0.2s, transform 0.2s, box-shadow 0.2s; box-shadow:0 4px 18px rgba(232,101,10,0.32); margin-top:4px; display:flex; align-items:center; justify-content:center; gap:8px; }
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
   6. MODAL OVERLAY (matches homepage)
═══════════════════════════════════════════════ */
.modal-overlay { position:fixed; inset:0; z-index:1000; background:rgba(15,15,25,0.72); backdrop-filter:blur(4px); -webkit-backdrop-filter:blur(4px); display:flex; align-items:center; justify-content:center; padding:16px; opacity:0; pointer-events:none; transition:opacity 0.35s cubic-bezier(0.22,1,0.36,1); }
.modal-overlay.is-visible { opacity:1; pointer-events:all; }
.modal-box { background:var(--white); border-radius:var(--radius-lg); width:100%; max-width:560px; max-height:90vh; overflow-y:auto; box-shadow:0 32px 80px rgba(0,0,0,0.45); transform:translateY(28px) scale(0.97); transition:transform 0.38s cubic-bezier(0.22,1,0.36,1); position:relative; }
.modal-overlay.is-visible .modal-box { transform:translateY(0) scale(1); }
.modal-box::before { content:''; display:block; height:5px; background:linear-gradient(90deg,#FF9933 0%,#E8650A 50%,#138808 100%); border-radius:var(--radius-lg) var(--radius-lg) 0 0; }
.modal-close { position:absolute; top:14px; right:16px; background:var(--border-light); border:none; border-radius:50%; width:34px; height:34px; display:flex; align-items:center; justify-content:center; font-size:16px; cursor:pointer; color:var(--text-light); line-height:1; transition:background 0.18s, color 0.18s; }
.modal-close:hover { background:var(--saffron-light); color:var(--saffron); }
.modal-close:focus-visible { outline:3px solid var(--saffron); outline-offset:2px; }
.modal-content { padding:28px 28px 24px; }
@media(max-width:480px){ .modal-content { padding:20px 18px 18px; } }
.modal-eyebrow { display:inline-flex; align-items:center; gap:7px; font-size:9.5px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; color:var(--saffron); background:var(--saffron-light); border:1px solid var(--saffron-mid); border-radius:20px; padding:4px 13px; margin-bottom:14px; }
.modal-h2 { font-family:'Cormorant Garamond',serif; font-size:clamp(24px,4vw,32px); font-weight:700; color:var(--text); line-height:1.12; letter-spacing:-0.02em; margin-bottom:8px; }
.modal-h2 span { color:var(--saffron); }
.modal-desc { font-size:13.5px; color:var(--text-light); line-height:1.65; margin-bottom:20px; }
.modal-dismiss { display:block; width:100%; text-align:center; font-size:12px; color:var(--muted); margin-top:10px; cursor:pointer; background:none; border:none; font-family:'Outfit',sans-serif; padding:4px; transition:color 0.18s; }
.modal-dismiss:hover { color:var(--text-light); }

/* ═══════════════════════════════════════════════
   7. FOOTER — 5-COLUMN (matches homepage)
═══════════════════════════════════════════════ */
.site-footer { background:#111118; color:rgba(255,255,255,0.65); padding:56px 0 32px; margin-top:auto; }
.footer-container { max-width:1140px; margin:0 auto; padding:0 24px; }
.footer-grid { display:grid; grid-template-columns:1fr; gap:40px; padding-bottom:44px; border-bottom:1px solid rgba(255,255,255,0.09); margin-bottom:28px; }
@media(min-width:640px){ .footer-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:960px){ .footer-grid { grid-template-columns:1.5fr 1fr 1fr 1fr 1fr; } }
.footer-logo { display:flex; align-items:center; gap:9px; text-decoration:none; margin-bottom:14px; }
.footer-logo-flag { font-size:20px; }
.footer-logo-text { font-family:'Outfit',sans-serif; font-size:15px; font-weight:700; color:var(--white); }
.footer-logo-text em { font-style:normal; color:var(--saffron); }
.footer-brand-desc { font-size:13px; color:rgba(255,255,255,0.45); line-height:1.7; max-width:260px; }
.footer-col-header { display:flex; align-items:center; gap:7px; font-size:10.5px; font-weight:700; letter-spacing:1.6px; text-transform:uppercase; margin-bottom:18px; }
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
.footer-made { font-size:12px; color:rgba(255,255,255,0.28); }

/* ═══════════════════════════════════════════════
   8. PAGE-SPECIFIC: HERO (dark)
═══════════════════════════════════════════════ */
.hero-bridge { height:220px; background:linear-gradient(to bottom,#0F1117 0%,rgba(15,17,23,0.85) 30%,rgba(15,17,23,0.5) 55%,rgba(15,17,23,0.15) 75%,rgba(15,17,23,0) 100%); margin-bottom:-80px; position:relative; z-index:2; pointer-events:none; }
.info-banner { background:#FFFDE8; border-bottom:1px solid #E5D980; padding:10px 24px; text-align:center; font-size:12px; color:#5A4F00; }
.info-banner a { color:var(--saffron); font-weight:600; text-decoration:none; }
.info-banner a:hover { text-decoration:underline; }

.hero { position:relative; min-height:540px; background:#0F1117; overflow:hidden; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:72px 24px 0; }
.hero::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse 70% 55% at 15% 20%,rgba(232,101,10,0.22) 0%,transparent 60%),radial-gradient(ellipse 50% 40% at 85% 75%,rgba(0,124,124,0.18) 0%,transparent 55%),radial-gradient(ellipse 40% 35% at 55% 10%,rgba(232,101,10,0.1) 0%,transparent 50%); pointer-events:none; }
.hero-stars { position:absolute; inset:0; pointer-events:none; overflow:hidden; }
.hero-star { position:absolute; border-radius:50%; background:rgba(255,255,255,0.55); animation:twinkle var(--dur,3s) ease-in-out infinite; animation-delay:var(--delay,0s); }
@keyframes twinkle { 0%,100%{opacity:0.15;transform:scale(1);}50%{opacity:0.9;transform:scale(1.4);} }
.hero-journey { display:flex; align-items:center; gap:12px; margin-bottom:20px; animation:fadeUp 0.6s cubic-bezier(0.22,1,0.36,1) 0.1s both; }
.journey-flag { font-size:22px; filter:drop-shadow(0 2px 8px rgba(0,0,0,0.5)); }
.journey-arrow { display:flex; align-items:center; gap:3px; }
.journey-arrow span { display:inline-block; width:6px; height:6px; border-top:1.5px solid rgba(232,101,10,0.8); border-right:1.5px solid rgba(232,101,10,0.8); transform:rotate(45deg); animation:arrowPulse 1.8s ease-in-out infinite; }
.journey-arrow span:nth-child(2){animation-delay:0.2s;opacity:0.6;} .journey-arrow span:nth-child(3){animation-delay:0.4s;opacity:0.35;}
@keyframes arrowPulse { 0%,100%{opacity:0.8;}50%{opacity:0.25;} }
.journey-label { font-family:'Outfit',sans-serif; font-size:10px; font-weight:700; letter-spacing:2.5px; text-transform:uppercase; color:rgba(255,255,255,0.45); }
.hero-inner { position:relative; z-index:2; text-align:center; max-width:720px; margin:0 auto; }
.hero-kicker { display:inline-block; font-family:'Outfit',sans-serif; font-size:10px; font-weight:700; letter-spacing:2.5px; text-transform:uppercase; color:var(--saffron); background:rgba(232,101,10,0.12); border:1px solid rgba(232,101,10,0.3); border-radius:20px; padding:4px 14px; margin-bottom:22px; animation:fadeUp 0.6s cubic-bezier(0.22,1,0.36,1) 0.15s both; }
.hero-h1 { font-family:'Cormorant Garamond',serif; font-size:clamp(38px,7vw,72px); font-weight:700; line-height:1.05; letter-spacing:-0.025em; color:#FFFFFF; margin-bottom:4px; animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.22s both; }
.hero-h1 .accent-saffron{color:var(--saffron);} .hero-h1 .accent-teal{color:#4DD6D6;}
.hero-sub { font-size:clamp(14px,2vw,16px); color:rgba(255,255,255,0.55); line-height:1.7; max-width:500px; margin:16px auto 28px; animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.3s both; }
.hero-stats-row { display:inline-flex; gap:0; border:1px solid rgba(255,255,255,0.12); border-radius:12px; overflow:hidden; background:rgba(255,255,255,0.04); backdrop-filter:blur(8px); margin-bottom:28px; animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.38s both; }
.hero-stat { display:flex; flex-direction:column; align-items:center; padding:14px 22px; border-right:1px solid rgba(255,255,255,0.1); }
.hero-stat:last-child{border-right:none;}
.hero-stat__num { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; color:var(--saffron); line-height:1; margin-bottom:4px; }
.hero-stat__lbl { font-size:9.5px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:rgba(255,255,255,0.35); white-space:nowrap; }
@media(max-width:480px){ .hero-stats-row{flex-wrap:wrap;border-radius:10px;} .hero-stat{flex:1 0 50%;border-right:1px solid rgba(255,255,255,0.1);border-bottom:1px solid rgba(255,255,255,0.1);} .hero-stat:nth-child(2n){border-right:none;} .hero-stat:nth-last-child(-n+2){border-bottom:none;} }
.hero-ctas { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.46s both; margin-bottom:20px; }
.hero-btn-primary { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:14px; font-weight:600; padding:13px 28px; background:var(--saffron); color:#fff; border:1.5px solid var(--saffron); border-radius:8px; text-decoration:none; transition:background 0.2s,transform 0.2s,box-shadow 0.2s; box-shadow:0 4px 20px rgba(232,101,10,0.4); }
.hero-btn-primary:hover{background:#C4530A;transform:translateY(-1px);box-shadow:0 8px 28px rgba(232,101,10,0.5);}
.hero-btn-secondary { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:500; padding:12px 22px; background:rgba(255,255,255,0.07); color:rgba(255,255,255,0.75); border:1.5px solid rgba(255,255,255,0.15); border-radius:8px; text-decoration:none; transition:background 0.2s,border-color 0.2s; }
.hero-btn-secondary:hover{background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.28);}
.hero-proof { display:flex; gap:20px; justify-content:center; flex-wrap:wrap; animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.52s both; padding-bottom:0; }
.hero-proof-item { display:flex; align-items:center; gap:6px; font-size:11px; color:rgba(255,255,255,0.35); }
.hero-proof-dot { width:4px; height:4px; border-radius:50%; background:var(--reloc-green); flex-shrink:0; }
.hero-skyline { position:relative; z-index:1; width:100%; margin-top:36px; opacity:0.18; animation:fadeUp 0.8s cubic-bezier(0.22,1,0.36,1) 0.6s both; overflow:hidden; line-height:0; -webkit-mask-image:linear-gradient(to bottom,rgba(0,0,0,1) 0%,rgba(0,0,0,0) 85%); mask-image:linear-gradient(to bottom,rgba(0,0,0,1) 0%,rgba(0,0,0,0) 85%); }
.hero-skyline svg { width:100%; display:block; }
@keyframes fadeUp { from{opacity:0;transform:translateY(22px);}to{opacity:1;transform:translateY(0);} }

/* ═══════════════════════════════════════════════
   9. SUMMARY STRIP, SECTION NAV
═══════════════════════════════════════════════ */
.summary-strip { background:var(--white); border-bottom:1px solid var(--border); padding:16px 20px; }
.summary-inner { max-width:900px; margin:0 auto; display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:12px; }
.summary-card { background:var(--bg); border:1px solid var(--border); border-radius:var(--card-radius); padding:14px 16px; }
.summary-icon{font-size:20px;margin-bottom:6px;} .summary-title{font-size:12px;text-transform:uppercase;letter-spacing:0.8px;color:var(--muted);margin-bottom:4px;} .summary-value{font-size:18px;font-weight:600;font-family:'Cormorant Garamond',serif;color:var(--text);} .summary-sub{font-size:11px;color:var(--muted);margin-top:2px;}
.section-nav { background:var(--white); border-bottom:2px solid var(--border); padding:16px 20px; }
.section-nav-inner { max-width:900px; margin:0 auto; }
.section-nav h2 { font-family:'Cormorant Garamond',serif; font-size:18px; font-weight:600; margin-bottom:12px; color:var(--text-light); }
.nav-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:8px; }
.nav-chip { display:flex; align-items:center; gap:8px; padding:8px 12px; background:var(--bg); border:1px solid var(--border); border-radius:8px; text-decoration:none; font-size:12px; color:var(--text-light); transition:all 0.18s; }
.nav-chip:hover { border-color:var(--saffron); color:var(--saffron); background:var(--saffron-light); }
.nav-chip-icon{font-size:14px;flex-shrink:0;}

/* ═══════════════════════════════════════════════
   10. MAIN LAYOUT (content + sidebar)
═══════════════════════════════════════════════ */
.main-layout { max-width:900px; margin:0 auto; padding:0 20px 60px; display:grid; grid-template-columns:1fr 260px; gap:32px; align-items:start; }
@media(max-width:740px){ .main-layout{grid-template-columns:1fr;} .sidebar{display:none;} }
.content-area{min-width:0;}
.guide-section{margin-bottom:40px;padding-top:24px;border-top:1px solid var(--border);}
.guide-section:first-child{border-top:none;}
.section-heading{font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:600;color:var(--text);margin-bottom:12px;display:flex;align-items:center;gap:10px;}
.section-icon{font-size:22px;}
.section-body{font-size:14px;color:var(--text-light);line-height:1.75;margin-bottom:14px;}
.section-body p{margin-bottom:10px;} .section-body p:last-child{margin-bottom:0;} .section-body strong{color:var(--text);}
.section-body a{color:var(--saffron);text-decoration:none;} .section-body a:hover{text-decoration:underline;}

/* CALLOUTS */
.callout{border-radius:8px;padding:12px 16px;margin:14px 0;font-size:13px;line-height:1.6;}
.callout-label{font-weight:600;font-size:12px;display:flex;align-items:center;gap:6px;margin-bottom:4px;}
.callout-tip{background:var(--amber-page-light);border-left:3px solid var(--amber-page);}
.callout-tip .callout-label{color:#92400E;} .callout-tip .callout-body{color:#78350F;}
.callout-mistake{background:var(--red-page-light);border-left:3px solid var(--red-page);}
.callout-mistake .callout-label{color:#C0392B;} .callout-mistake .callout-body{color:#7B241C;}
.callout-info{background:var(--saffron-light);border-left:3px solid var(--saffron);}
.callout-info .callout-label{color:#92400E;} .callout-info .callout-body{color:#78350F;}

/* FACT TABLE */
.fact-table{width:100%;border-collapse:collapse;font-size:13px;margin:12px 0;}
.fact-table th{text-align:left;padding:8px 12px;background:var(--bg);border:1px solid var(--border);font-weight:600;color:var(--text-light);font-size:11px;text-transform:uppercase;letter-spacing:0.5px;}
.fact-table td{padding:8px 12px;border:1px solid var(--border);color:var(--text-light);vertical-align:top;}
.fact-table tr:hover td{background:#FDFAF6;}

/* PASS CARDS */
.pass-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:12px 0;}
@media(max-width:500px){.pass-grid{grid-template-columns:1fr;}}
.pass-card{background:var(--white);border:1px solid var(--border);border-radius:8px;padding:12px 14px;}
.pass-name{font-weight:600;font-size:13px;color:var(--text);margin-bottom:4px;}
.pass-tag{font-size:10px;font-weight:600;padding:1px 7px;border-radius:10px;display:inline-block;margin-bottom:6px;}
.pass-tag-ep{background:#EAF5EC;color:#1D5E20;border:1px solid #C8E6C9;} .pass-tag-sp{background:#E8F4FD;color:#0D47A1;border:1px solid #BBDEFB;} .pass-tag-student{background:#FFF3E8;color:#BF360C;border:1px solid #FFCCBC;} .pass-tag-dp{background:#F3E5F5;color:#7B1FA2;border:1px solid #E1BEE7;}
.pass-detail{font-size:12px;color:var(--muted);line-height:1.5;} .pass-detail strong{color:var(--text-light);}

/* CHECKLIST */
.checklist-section{background:var(--white);border:1px solid var(--border);border-radius:var(--card-radius);padding:20px;margin-top:8px;}
.checklist-title{font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;margin-bottom:16px;color:var(--text);}
.checklist-item{display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);cursor:pointer;}
.checklist-item:last-child{border-bottom:none;}
.checklist-item input[type=checkbox]{width:18px;height:18px;margin-top:1px;flex-shrink:0;accent-color:var(--reloc-green);cursor:pointer;}
.checklist-label{font-size:13px;color:var(--text-light);line-height:1.5;transition:color 0.2s;} .checklist-label.done{color:var(--muted);text-decoration:line-through;}
.checklist-sub{font-size:11px;color:var(--muted);margin-top:2px;}

/* FAQ */
.faq-section{margin-top:8px;}
.faq-item{border:1px solid var(--border);border-radius:8px;margin-bottom:8px;overflow:hidden;}
.faq-q{width:100%;text-align:left;background:var(--white);border:none;padding:14px 16px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:500;color:var(--text);cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:12px;transition:background 0.18s;}
.faq-q:hover{background:var(--bg);} .faq-q.open{background:var(--saffron-light);color:var(--saffron);}
.faq-chevron{font-size:12px;flex-shrink:0;transition:transform 0.25s;} .faq-q.open .faq-chevron{transform:rotate(180deg);}
.faq-a{display:none;padding:12px 16px;background:var(--bg);font-size:13px;color:var(--text-light);line-height:1.7;border-top:1px solid var(--border);}
.faq-a.open{display:block;} .faq-a a{color:var(--saffron);text-decoration:none;} .faq-a a:hover{text-decoration:underline;}

/* SIDEBAR */
.sidebar{position:sticky;top:110px;}
.sidebar-card{background:var(--white);border:1px solid var(--border);border-radius:var(--card-radius);padding:16px;margin-bottom:16px;}
.sidebar-title{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:var(--muted);margin-bottom:12px;}
.sidebar-link{display:block;font-size:13px;color:var(--saffron);text-decoration:none;padding:5px 0;border-bottom:1px solid var(--border);line-height:1.4;} .sidebar-link:last-child{border-bottom:none;padding-bottom:0;} .sidebar-link:hover{text-decoration:underline;}
.sidebar-link.soon{color:var(--muted);cursor:default;font-size:12px;} .sidebar-link.soon:hover{text-decoration:none;}
.live-dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--reloc-green);margin-right:5px;vertical-align:middle;}
.sidebar-cta{background:var(--saffron);color:#fff;border:none;border-radius:8px;padding:10px 14px;font-family:'Outfit',sans-serif;font-size:13px;font-weight:500;cursor:pointer;width:100%;text-align:center;transition:background 0.2s;display:block;text-decoration:none;}
.sidebar-cta:hover{background:#c9540a;}
.disclaimer-box{font-size:11px;color:var(--muted);background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:10px 12px;line-height:1.6;}
.verify-banner{background:#FFF8E1;border:1px solid #FFE082;border-radius:8px;padding:10px 14px;font-size:12px;color:#5D4037;margin-bottom:16px;line-height:1.6;} .verify-banner strong{color:#3E2723;}
.area-tag{display:inline-block;font-size:11px;padding:2px 8px;border-radius:20px;margin-right:4px;margin-bottom:4px;background:var(--saffron-light);color:var(--saffron);border:1px solid #F5C8A0;}

/* BACK TO TOP */
.back-to-top{position:fixed;bottom:28px;right:24px;width:44px;height:44px;background:var(--saffron);color:#fff;border:none;border-radius:50%;font-size:20px;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,0,0.2);opacity:0;transform:translateY(12px);transition:opacity 0.3s,transform 0.3s;z-index:999;display:flex;align-items:center;justify-content:center;}
.back-to-top.visible{opacity:1;transform:translateY(0);}
</style>
PAGE_STYLES;
$navActiveGroup = 'settle';
$navCurrentItem = 'relocation';
$navShowFamilySoon = true;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
          <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Don't navigate Singapore alone — join a growing group of Indians who share guides, tips, leads and a WhatsApp group that actually helps.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:28px;font-style:italic;">Think of us as that well-connected friend who knows which agent to trust for your HDB rental, where the best Gujarati thali is on a Sunday, and which school has the strongest Indian parent community.</p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox — and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'relocation-page-inline';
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
                'current' => true,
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
            [
                'href' => '#',
                'html' => '✈️ Something wrong or outdated?',
                'id' => 'footerGuideTip',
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
⚠️ Verify all info at official sources before making decisions. &nbsp;·&nbsp; Last updated March 2026 &nbsp;·&nbsp; &copy; 2026 indianinsingapore.com
FOOTER_BOTTOM_TEXT;
$footerBottomCalloutHtml = <<<'FOOTER_BOTTOM_CALLOUT'
<a href="mailto:hey@indianinsingapore.com?subject=Suggestion%20for%20IndianInSingapore.com" style="display:inline-flex;align-items:center;gap:6px;background:rgba(232,101,10,0.15);color:#FFB27A;border:1px solid rgba(232,101,10,0.35);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:600;text-decoration:none;letter-spacing:0.2px;transition:background 0.18s,color 0.18s;" onmouseover="this.style.background='rgba(232,101,10,0.28)';this.style.color='#FFCFA0'" onmouseout="this.style.background='rgba(232,101,10,0.15)';this.style.color='#FFB27A'">💡 Have a suggestion, guide or tip to share?</a>
FOOTER_BOTTOM_CALLOUT;
$mailLinkMap = [
    'footerGuideTip' => '?subject=Relocation%20Guide%20Feedback',
    'sidebarEmail' => '',
];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'relocation-page-modal';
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

    if(fx&&fx.rates&&fx.rates.INR){
      var rate=fx.rates.INR;
      items.push(makeItem('tag--fx','FX','SGD / INR','₹'+fmt(rate,2)));
      /* Inject live FX into hero stat, summary card and banking callout */
      [document.getElementById('fxRateStat'),document.getElementById('fxRateCard')].forEach(function(el){ if(el) el.textContent='₹'+fmt(rate,2); });
      var ct=document.getElementById('fxCalloutText');
      if(ct){ var now=new Date(),months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],ds=now.getDate()+' '+months[now.getMonth()]+' '+now.getFullYear(); ct.textContent='As of '+ds+': 1 SGD \u2248 \u20b9'+fmt(rate,2)+' (live mid-market rate)'; }
    }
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
/* FAQ accordion */
function toggleFaq(btn){
  var answer=btn.nextElementSibling,isOpen=btn.classList.contains('open');
  document.querySelectorAll('.faq-q.open').forEach(function(q){ q.classList.remove('open'); q.nextElementSibling.classList.remove('open'); });
  if(!isOpen){ btn.classList.add('open'); answer.classList.add('open'); }
}
window.toggleFaq=toggleFaq;

/* Checklist — localStorage persistence */
document.querySelectorAll('.checklist-item input').forEach(function(cb,i){
  var key='reloc_check_'+i;
  try{ if(localStorage.getItem(key)==='1'){ cb.checked=true; cb.closest('.checklist-item').querySelector('.checklist-label').classList.add('done'); } }catch(e){}
  cb.addEventListener('change',function(){ try{ localStorage.setItem(key,cb.checked?'1':'0'); }catch(e){} });
});
function tickItem(cb){ var label=cb.closest('.checklist-item').querySelector('.checklist-label'); label.classList.toggle('done',cb.checked); }
window.tickItem=tickItem;

/* Back to top */
window.addEventListener('scroll',function(){ var b=document.getElementById('backToTop'); if(b) b.classList.toggle('visible',window.scrollY>400); });

/* Smooth scroll for section-nav chips */
document.querySelectorAll('.nav-chip').forEach(function(chip){
  chip.addEventListener('click',function(e){ var href=chip.getAttribute('href'); if(href&&href.startsWith('#')){ e.preventDefault(); var t=document.querySelector(href); if(t) t.scrollIntoView({behavior:'smooth',block:'start'}); } });
});
</script>
PAGE_SCRIPTS;

$siteRoot = dirname(__DIR__);
require $siteRoot . '/includes/header.php';
?>
<main id="main-content">
<div class="main-layout">
  <div class="content-area">

    <div class="verify-banner">
      <strong>&#9888; A note on accuracy:</strong> Figures like EP minimum salaries, polyclinic fees and school fees change periodically. We always link to official sources - please verify before making decisions. Last reviewed March 2026.
    </div>

    <!-- VISAS -->
    <div class="guide-section" id="visas">
      <div class="section-heading"><span class="section-icon">&#128196;</span>Visas &amp; Work Passes</div>
      <div class="section-body">
        <p>Most Indian professionals come to Singapore on an <strong>Employment Pass (EP)</strong> or <strong>S Pass</strong>. Your employer applies on your behalf via the Ministry of Manpower (MOM) - you cannot apply yourself.</p>
        <p>Processing typically takes <strong>3–8 weeks</strong> for EP and up to <strong>8 weeks</strong> for S Pass, though it can take longer if additional documents are requested.</p>
      </div>
      <div class="pass-grid">
        <div class="pass-card">
          <div class="pass-name">Employment Pass (EP)</div>
          <span class="pass-tag pass-tag-ep">Professionals</span>
          <div class="pass-detail"><strong>For:</strong> Managers, executives, specialists<br><strong>Min. salary:</strong> S$5,600/month (Financial Services: S$6,200/month) - <a href="https://www.mom.gov.sg/passes-and-permits/employment-pass/eligibility" target="_blank">verify current at MOM.gov.sg</a><br><strong>Validity:</strong> 1–2 years, renewable</div>
        </div>
        <div class="pass-card">
          <div class="pass-name">S Pass</div>
          <span class="pass-tag pass-tag-sp">Mid-skilled</span>
          <div class="pass-detail"><strong>For:</strong> Mid-skilled technicians and staff<br><strong>Min. salary:</strong> S$3,150/month - <a href="https://www.mom.gov.sg/passes-and-permits/s-pass/eligibility" target="_blank">verify at MOM.gov.sg</a><br><strong>Note:</strong> Subject to employer quota limits</div>
        </div>
        <div class="pass-card">
          <div class="pass-name">Student Pass</div>
          <span class="pass-tag pass-tag-student">Students</span>
          <div class="pass-detail"><strong>For:</strong> Full-time students at approved institutions<br><strong>Applied by:</strong> Your educational institution via ICA's SOLAR system<br><strong>Validity:</strong> Duration of course</div>
        </div>
        <div class="pass-card">
          <div class="pass-name">Dependant&rsquo;s Pass (DP)</div>
          <span class="pass-tag pass-tag-dp">Dependants</span>
          <div class="pass-detail"><strong>For:</strong> Spouses and children of EP holders<br><strong>Requirement:</strong> EP holder must earn min. S$6,000/month<br><strong>Work:</strong> DP holders can apply for a Letter of Consent (LOC) to work</div>
        </div>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Download the <strong>SGWorkPass app</strong> from MOM. You can track your pass application status in real time and store your In-Principle Approval (IPA) letter digitally.</div></div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Starting work before your pass card is issued.</strong> The IPA letter confirms approval but is NOT a work permit. You can only legally start work once you hold the physical pass card.</div></div>
    </div>

    <!-- HOUSING -->
    <div class="guide-section" id="housing">
      <div class="section-heading"><span class="section-icon">&#127968;</span>Housing: Finding Your Base</div>
      <div class="section-body">
        <p>As a foreigner on an EP, you can rent (not buy) HDB flats or private condominiums. <strong>HDB flats</strong> are Singapore's public housing - well-maintained, affordable, and spread across every part of the island. <strong>Condominiums</strong> offer more amenities (pool, gym) but at a significantly higher cost.</p>
        <p>Areas popular with Indian families include: <span class="area-tag">Little India / Serangoon</span> <span class="area-tag">East Coast (D15/D16)</span> <span class="area-tag">Tampines</span> <span class="area-tag">Woodlands</span> <span class="area-tag">Jurong East</span></p>
      </div>
      <table class="fact-table">
        <thead><tr><th>Property Type</th><th>Monthly Rent (Approx.)</th><th>Notes</th></tr></thead>
        <tbody>
          <tr><td>HDB 2-Room</td><td>S$2,500 – S$3,000</td><td>Good for couples; market rates vary by location</td></tr>
          <tr><td>HDB 3-Room</td><td>S$2,800 – S$3,500</td><td>Most popular for families of 3–4</td></tr>
          <tr><td>Condo (3-bed)</td><td>S$4,500 – S$6,500</td><td>Wide range depending on location &amp; age</td></tr>
        </tbody>
      </table>
      <p style="font-size:11px;color:var(--muted);margin-top:6px;">&#9432; Check <a href="https://www.propertyguru.com.sg" target="_blank" style="color:var(--saffron);">PropertyGuru</a> or <a href="https://www.99.co" target="_blank" style="color:var(--saffron);">99.co</a> for current listings.</p>
      <div class="section-body" style="margin-top:12px;"><p>Most leases are <strong>12 or 24 months</strong>. The standard practice is to pay <strong>1 month&rsquo;s deposit + 1 month&rsquo;s advance rent</strong> on signing.</p></div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Filter for <strong>"No Agent Fee"</strong> listings on PropertyGuru or 99.co to save half to one month&rsquo;s rent in commission. Always negotiate - most landlords expect it.</div></div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Signing a Letter of Intent (LOI) without a Diplomatic Clause.</strong> A Diplomatic Clause allows you to terminate the lease early (typically after 12 months with 2 months' notice) if your employment ends. Without it, you're locked into the full lease term regardless.</div></div>
    </div>

    <!-- COST OF LIVING -->
    <div class="guide-section" id="cost">
      <div class="section-heading"><span class="section-icon">&#128181;</span>Cost of Living</div>
      <div class="section-body"><p>Singapore is an expensive city by global standards, but many costs are offset by what you don't need: a car, private security, bottled water, or a generator. Public infrastructure is world-class and largely free or subsidised.</p></div>
      <table class="fact-table">
        <thead><tr><th>Item</th><th>Typical Cost</th></tr></thead>
        <tbody>
          <tr><td>Hawker centre meal</td><td>S$4 – S$7 per person</td></tr>
          <tr><td>Cai fan / economy rice</td><td>S$3.50 – S$5</td></tr>
          <tr><td>Restaurant meal (mid-range)</td><td>S$15 – S$40 per person</td></tr>
          <tr><td>Monthly groceries (family of 3)</td><td>S$400 – S$700</td></tr>
          <tr><td>Monthly MRT + bus pass (adult)</td><td>~S$128 (verify current)</td></tr>
          <tr><td>Grab ride across town</td><td>S$10 – S$25</td></tr>
          <tr><td>Monthly utilities (3-bed flat)</td><td>S$150 – S$250</td></tr>
          <tr><td>Broadband internet (1Gbps fibre)</td><td>S$30 – S$50/month</td></tr>
          <tr><td>Mobile postpaid plan (50GB+)</td><td>S$25 – S$45/month</td></tr>
          <tr><td>Polyclinic visit (Citizens/PRs)</td><td>~S$15 – S$35 (subsidised)</td></tr>
          <tr><td>Polyclinic visit (foreigners)</td><td>S$40 – S$100+ (non-subsidised)</td></tr>
          <tr><td>Private GP visit</td><td>S$50 – S$120</td></tr>
        </tbody>
      </table>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Singapore's hidden savings are significant - no car needed, world-class parks are free, and the country is genuinely safe. These quality-of-life gains offset a lot of the sticker shock.</div></div>
    </div>

    <!-- BANKING -->
    <div class="guide-section" id="banking">
      <div class="section-heading"><span class="section-icon">&#127981;</span>Banking &amp; Finances</div>
      <div class="section-body">
        <p>Open a bank account as soon as possible - you need it for salary crediting, rent payments and utility registration. Major banks are <strong>DBS</strong>, <strong>OCBC</strong>, <strong>UOB</strong>, <strong>Standard Chartered</strong> and <strong>HSBC</strong>.</p>
        <p><strong>Documents typically required:</strong> Passport + Employment Pass card (or IPA letter if pass not yet issued), local phone number, and sometimes an employer letter.</p>
        <p>Set up <strong>PayNow</strong> once your account is active - it's Singapore's instant bank transfer system, used universally for splitting bills, paying hawkers and rent.</p>
        <p>For <strong>sending money to India</strong>, compare rates on <a href="https://wise.com" target="_blank">Wise</a>, <a href="https://www.instarem.com" target="_blank">Instarem</a>, and <strong>DBS Remit</strong>. Bank telegraphic transfers are significantly more expensive.</p>
      </div>
      <div class="callout callout-info" style="margin-bottom:6px;">
        <div class="callout-label">&#8377; SGD / INR Exchange Rate</div>
        <div class="callout-body">
          <strong id="fxCalloutText">As of March 2026: 1 SGD ≈ ₹72.04 (mid-market rate)</strong><br>
          The rate has ranged between ₹63–₹73 over the past 12 months - it moves daily.<br>
          <span style="font-size:11px;opacity:0.85;">Compare <a href="https://wise.com/us/currency-converter/sgd-to-inr-rate" target="_blank">Wise</a>, <a href="https://www.instarem.com" target="_blank">Instarem</a> and <a href="https://www.bookmyforex.com/currency-converter/sgd-to-inr/" target="_blank">BookMyForex</a> before transferring.</span>
        </div>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">DBS Multiplier and OCBC 360 accounts pay meaningfully higher interest rates when you credit your salary and meet spending criteria. Worth setting up correctly from day one.</div></div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Using your Indian debit/credit card for daily expenses.</strong> Foreign transaction fees (typically 3–3.5%) add up fast. Get a local debit or multi-currency card within the first week.</div></div>
    </div>

    <!-- HEALTHCARE -->
    <div class="guide-section" id="healthcare">
      <div class="section-heading"><span class="section-icon">&#128138;</span>Healthcare</div>
      <div class="section-body">
        <p>Singapore has world-class healthcare, but it is expensive without insurance. Most employers provide <strong>outpatient and/or hospitalisation insurance</strong> for EP holders. Check whether your policy covers dependants, dental and optical.</p>
        <p><strong>Polyclinics</strong> are government-subsidised primary care clinics. As a foreigner, you pay non-subsidised rates (S$40–S$100+ per visit) but polyclinics are still cheaper than private GPs. Find your nearest at <a href="https://www.healthhub.sg/directory/polyclinics" target="_blank">HealthHub.sg</a>.</p>
        <p><strong>Private GP clinics</strong> are found on almost every HDB block. Consultation fees range from S$50–S$120. Most accept walk-ins.</p>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Register on the <strong>HealthHub app</strong> (linked to SingPass) to view your medical records, book polyclinic appointments and track health screenings.</div></div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Assuming your employer's insurance is comprehensive.</strong> Most basic corporate plans do not cover dental, optical, specialist visits or pre-existing conditions. Consider a top-up integrated shield plan early.</div></div>
    </div>

    <!-- SCHOOLS -->
    <div class="guide-section" id="schools">
      <div class="section-heading"><span class="section-icon">&#127979;</span>Schools for Indian Families</div>
      <div class="section-body">
        <p><strong>Singapore government schools</strong> follow the MOE curriculum and are significantly cheaper than international schools - but places for non-Citizens are limited. Contact MOE directly at <a href="https://www.moe.gov.sg" target="_blank">moe.gov.sg</a>.</p>
        <p><strong>Indian international schools</strong> catering to Indian families include:</p>
        <ul style="margin:8px 0 8px 20px;font-size:13px;color:var(--text-light);line-height:1.8;">
          <li><strong>Global Indian International School (GIIS)</strong> - Two campuses: Smart Campus in Punggol and East Coast Campus. CBSE, Cambridge IGCSE and IB curricula.</li>
          <li><strong>NPS International School</strong> - Bedok area. One of Singapore's top IB performers. CBSE and IB/Cambridge pathways.</li>
          <li><strong>GIG International School</strong> - Central Singapore. Cambridge IGCSE pathway; smaller class sizes.</li>
          <li><strong>DPS International</strong> - Kovan and Alexandra Road campuses. The only school in Singapore offering the ICSE/ISC board.</li>
          <li><strong>Yuvabharathi International School (YBIS)</strong> - West Singapore. One of the most affordable options with CBSE and Cambridge.</li>
        </ul>
        <p>For full school profiles, preschools, curricula comparisons and MRT directions, see our complete guide: <a href="/schools/">Schools in Singapore for Indian Families &rarr;</a></p>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Apply to schools <strong>6–12 months before your move</strong>. Waitlists at GIIS and NPS can be long, particularly for mid-year intake.</div></div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Assuming all Indian boards are accepted everywhere.</strong> CBSE and ICSE have different acceptance profiles globally. Verify your target school's curriculum is recognised in your eventual destination before enrolling.</div></div>
    </div>

    <!-- TRANSPORT -->
    <div class="guide-section" id="transport">
      <div class="section-heading"><span class="section-icon">&#128649;</span>Getting Around Singapore</div>
      <div class="section-body">
        <p>Singapore's public transport - MRT and bus network - is fast, clean, air-conditioned and reliable. The <strong>EZ-Link card</strong> (or SimplyGo using your bank card) lets you tap in and out across both MRT and buses.</p>
        <p><strong>Grab</strong> is Singapore's primary ride-hailing app. Taxis are also widely available via app or street hail.</p>
        <p><strong>Owning a car is extremely expensive</strong> due to the COE system. A Toyota Corolla Altis can cost well over S$100,000. Most expat families find it unnecessary.</p>
      </div>
      <table class="fact-table">
        <thead><tr><th>Transport</th><th>Estimated Cost</th></tr></thead>
        <tbody>
          <tr><td>Adult monthly concession pass (MRT + bus)</td><td>~S$128 (verify at <a href="https://www.transitlink.com.sg" target="_blank">transitlink.com.sg</a>)</td></tr>
          <tr><td>Single MRT trip</td><td>S$0.92 – S$2.20 (distance-based)</td></tr>
          <tr><td>Grab ride (short-medium distance)</td><td>S$8 – S$25</td></tr>
          <tr><td>EZ-Link card (initial top-up)</td><td>S$12 (S$7 card + S$5 stored value)</td></tr>
        </tbody>
      </table>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body"><strong>Citymapper</strong> and <strong>Google Maps</strong> both work excellently for Singapore public transport - real-time arrivals and bus crowding information included.</div></div>
    </div>

    <!-- FOOD -->
    <div class="guide-section" id="food">
      <div class="section-heading"><span class="section-icon">&#127858;</span>Indian Food &amp; Groceries</div>
      <div class="section-body">
        <p>Finding Indian food in Singapore is effortless. Little India (Serangoon Road) is the heart of Indian dining and grocery shopping, but Indian restaurants and provisions are spread across the entire island.</p>
        <p>For <strong>verified 100% pure vegetarian Indian restaurants</strong> across 7 areas - with Jain and Saatvik options marked - see our <a href="/restaurants/pure-veg-jain/">Pure Veg &amp; Jain Restaurant Directory</a>.</p>
        <p>For <strong>Indian grocery stores</strong> including Mustafa Centre (open 24 hours), Tekka Market and suburban provision shops, see our <a href="/groceries/">Indian Grocery Stores guide</a>.</p>
        <p>Major chains <strong>Sheng Siong</strong> and <strong>NTUC FairPrice</strong> stock Indian staples - rice varieties, toor dal, MTR and Aachi ready mixes, Haldiram's snacks and Aashirvaad atta - at most outlets island-wide.</p>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Join local WhatsApp and Telegram groups for Indians in Singapore - many tiffin services advertise home-cooked Indian meals for delivery. Search "Indians in Singapore" on both platforms.</div></div>
    </div>

    <!-- UTILITIES -->
    <div class="guide-section" id="utilities">
      <div class="section-heading"><span class="section-icon">&#9889;</span>Utilities &amp; Mobile</div>
      <div class="section-body">
        <p><strong>Electricity and water</strong> are managed by <a href="https://www.spgroup.com.sg" target="_blank">SP Group</a>. Register via the SP app before or immediately upon moving in.</p>
        <p>Average monthly utility bill for a 3-bedroom HDB flat: <strong>S$150 – S$250</strong> depending on air-conditioning use.</p>
        <p><strong>Internet:</strong> 1Gbps residential fibre at S$30–S$50/month. Providers include Singtel, StarHub, M1 and MyRepublic.</p>
        <p><strong>Mobile SIM cards:</strong> Prepaid SIMs available at Changi Airport arrival halls from around S$15–S$30 for 30 days of data. Postpaid plans from approximately S$20–S$45/month.</p>
        <p><strong>SingPass</strong> is Singapore's national digital identity - you need it to access virtually all government services online. Register at <a href="https://www.singpass.gov.sg" target="_blank">singpass.gov.sg</a> as soon as your EP is issued.</p>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body"><strong>Get SingPass set up in your first week.</strong> It unlocks almost every digital government service - filing taxes, checking CPF, renewing passes and booking polyclinic appointments.</div></div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Not transferring the utilities account into your name.</strong> Register immediately on your tenancy start date to avoid billing disputes.</div></div>
    </div>

    <!-- WORK CULTURE -->
    <div class="guide-section" id="work">
      <div class="section-heading"><span class="section-icon">&#128188;</span>Work Culture</div>
      <div class="section-body">
        <p>Singapore's workplace culture is <strong>professional, results-driven and multicultural</strong>. Standard office hours are typically 9am–6pm, though many MNCs and tech companies have flexible arrangements.</p>
        <p><strong>Written communication is formal</strong> even in organisations that feel relaxed in person. Email etiquette matters - reply promptly and use proper salutations.</p>
        <p><strong>Hierarchy is respected</strong> but collaboration across levels is expected. Decision-making can be deliberate and consensus-driven.</p>
        <p>Singapore has <strong>11 official public holidays</strong>, including <strong>Deepavali</strong> and <strong>Hari Raya Puasa</strong>.</p>
        <p>The <strong>CPF (Central Provident Fund)</strong> applies to Singapore Citizens and PRs - as an EP holder, you are generally not required to contribute.</p>
      </div>
      <div class="callout callout-mistake"><div class="callout-label">&#9888; Common Mistake</div><div class="callout-body"><strong>Being overly casual in written communication.</strong> Written emails remain formal in Singapore's work culture, regardless of how relaxed the office feels verbally.</div></div>
    </div>

    <!-- COMMUNITY -->
    <div class="guide-section" id="community">
      <div class="section-heading"><span class="section-icon">&#127960;</span>Community Life</div>
      <div class="section-body">
        <p>The Indian community in Singapore is vibrant, well-organised and spans Tamil, Telugu, Hindi, Malayali, Gujarati and Punjabi communities. Festivals like <strong>Deepavali</strong>, <strong>Pongal</strong>, <strong>Navaratri</strong> and <strong>Holi</strong> are celebrated publicly.</p>
        <p><strong>Key temples:</strong></p>
        <ul style="margin:8px 0 8px 20px;font-size:13px;color:var(--text-light);line-height:1.8;">
          <li><strong>Sri Veeramakaliamman Temple</strong> - 141 Serangoon Rd (Little India). One of the oldest and most visited.</li>
          <li><strong>Sri Srinivasa Perumal Temple</strong> - 397 Serangoon Rd. Famous for Thaipusam procession.</li>
          <li><strong>Sri Mariamman Temple</strong> - 244 South Bridge Rd, Chinatown. Oldest Hindu temple in Singapore.</li>
          <li><strong>Sri Thendayuthapani Temple (Chettiars' Temple)</strong> - 15 Tank Rd. Important for Thaipusam festival.</li>
          <li><strong>Siddh Peeth Shree Lakshminarayan Temple</strong> - 5 Chander Rd, Little India. Singapore's first dedicated place of worship for North Indian Hindus.</li>
        </ul>
        <p>For Indian community groups and associations in Singapore, see our <a href="/community/">Community Guide</a>.</p>
      </div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Attend the <strong>Little India Deepavali light-up</strong> in October/November - it's a genuinely moving experience and one of the finest community celebrations in Singapore.</div></div>
    </div>

    <!-- LAWS -->
    <div class="guide-section" id="laws">
      <div class="section-heading"><span class="section-icon">&#9878;</span>Laws &amp; Etiquette</div>
      <div class="section-body"><p>Singapore enforces its laws strictly. Ignorance is not accepted as an excuse. Refer to official sources for current information.</p></div>
      <table class="fact-table">
        <thead><tr><th>Rule</th><th>Penalty / Note</th></tr></thead>
        <tbody>
          <tr><td>Littering</td><td>S$300 fine (first offence), S$600 (second), court summons for subsequent</td></tr>
          <tr><td>Jaywalking</td><td>Fine up to S$500. Always use pedestrian crossings within 50m</td></tr>
          <tr><td>Chewing gum</td><td>Sale is banned. Import for personal use in small quantities permitted</td></tr>
          <tr><td>Smoking</td><td>Only in designated areas. Substantial fines for prohibited areas</td></tr>
          <tr><td>Drug offences</td><td>Extremely severe penalties. Trafficking above specified amounts carries mandatory death penalty</td></tr>
          <tr><td>Public intoxication</td><td>Alcohol consumption in public restricted after 10:30pm</td></tr>
          <tr><td>Queuing</td><td>Not a legal rule - but queue-cutting is deeply frowned upon everywhere</td></tr>
        </tbody>
      </table>
      <div class="section-body" style="margin-top:12px;"><p><strong>Always carry your Employment Pass card</strong> when outside. You can be asked to produce it by authorities.</p></div>
      <div class="callout callout-tip"><div class="callout-label">&#128161; Quick Tip</div><div class="callout-body">Download the <strong>OneService app</strong> to report municipal issues. It's genuinely responsive and shows you're engaging as a responsible resident - which matters when PR applications are considered.</div></div>
    </div>

    <!-- CHECKLIST -->
    <div class="guide-section" id="checklist">
      <div class="section-heading"><span class="section-icon">&#9989;</span>Your First-Week Checklist</div>
      <p style="font-size:13px;color:var(--muted);margin-bottom:14px;">Tick these off as you complete them. Progress is saved in your browser.</p>
      <div class="checklist-section">
        <div class="checklist-title">Week 1 Essentials</div>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Collect your Employment Pass card from MOM</div><div class="checklist-sub">Book your collection appointment at mom.gov.sg</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Get a local SIM card</div><div class="checklist-sub">Singtel, StarHub and M1 counters in Changi Airport arrival halls</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Open a local bank account</div><div class="checklist-sub">DBS, OCBC or UOB - bring EP card, passport and phone number</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Register with SP Group for utilities</div><div class="checklist-sub">spgroup.com.sg - do this before or on your tenancy start date</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Set up SingPass</div><div class="checklist-sub">singpass.gov.sg - essential for all government services online</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Get an EZ-Link card or enable SimplyGo</div><div class="checklist-sub">Available at any MRT station - S$12 initial top-up</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Visit a polyclinic and register as a patient</div><div class="checklist-sub">Find nearest at healthhub.sg/directory/polyclinics</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Set up PayNow on your new bank account</div><div class="checklist-sub">Needed for rent, hawker payments, splitting bills</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Explore Mustafa Centre (open 24h)</div><div class="checklist-sub">145 Syed Alwi Rd - everything Indian you could possibly need</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Download key apps: Grab, Citymapper, HealthHub, SGWorkPass</div><div class="checklist-sub">Your daily companions for the first few months</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Join a local Indian community group</div><div class="checklist-sub">Search "Indians in Singapore" on Facebook and Telegram</div></div></label>
        <label class="checklist-item"><input type="checkbox" onchange="tickItem(this)"><div><div class="checklist-label">Explore your neighbourhood on foot</div><div class="checklist-sub">Find the nearest hawker centre, polyclinic, Indian grocery shop and MRT station</div></div></label>
      </div>
    </div>

    <!-- FAQ -->
    <div class="guide-section" id="faq">
      <div class="section-heading">&#10067; Frequently Asked Questions</div>
      <div class="faq-section">
        <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Is Singapore expensive for Indians? <span class="faq-chevron">&#9660;</span></button><div class="faq-a">Singapore has a high cost of living, particularly for housing. However, daily expenses can be very affordable if you use hawker centres (S$4–S$7/meal), public transport and neighbourhood wet markets. A family of 3 can live comfortably on a combined income of S$10,000/month depending on lifestyle and housing choices.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Which areas are best for Indian families? <span class="faq-chevron">&#9660;</span></button><div class="faq-a">Little India (Serangoon Road area) is the cultural heart and most convenient for Indian food, temples and groceries. For families with children, Districts 15/16 (East Coast, Katong), Tampines, Woodlands and Jurong East all have established Indian communities and good schools nearby.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Can I find vegetarian or Jain food easily in Singapore? <span class="faq-chevron">&#9660;</span></button><div class="faq-a">Very easily. We have verified 37 100% pure vegetarian Indian restaurants across 7 areas, with Jain-certified and Saatvik/No Onion-Garlic options clearly marked. See our <a href="/restaurants/pure-veg-jain/">Pure Veg & Jain Restaurant Directory</a>.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">HDB vs condo - which should I choose? <span class="faq-chevron">&#9660;</span></button><div class="faq-a">HDB flats are larger for the price, extremely well-maintained, and usually closer to wet markets, hawker centres and MRT stations. Condominiums offer swimming pools and gyms but at a significant cost premium. Many Indian expat families find a well-located HDB 4-room or 5-room flat better value than a condo - especially in the first year.</div></div>
        <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Do I need a car in Singapore? <span class="faq-chevron">&#9660;</span></button><div class="faq-a">No - the vast majority of Indian expat families manage comfortably without one. Owning a car costs well over S$100,000 for a basic model (due to the COE system) plus insurance, parking and petrol. Most families find the monthly transport savings significant.</div></div>
      </div>
    </div>

  </div><!-- end content-area -->

  <!-- SIDEBAR -->
  <aside class="sidebar" aria-label="Explore more">
    <div class="sidebar-card">
      <div class="sidebar-title">Explore More</div>
      <a class="sidebar-link" href="/restaurants/pure-veg-jain/"><span class="live-dot"></span>🥗 Pure Veg &amp; Jain Restaurants</a>
      <a class="sidebar-link" href="/groceries/"><span class="live-dot"></span>🛒 Indian Grocery Stores</a>
      <a class="sidebar-link" href="/schools/"><span class="live-dot"></span>🏫 Schools Guide</a>
      <a class="sidebar-link" href="/housing/"><span class="live-dot"></span>🏡 Housing Guide</a>
      <a class="sidebar-link" href="/community/"><span class="live-dot"></span>🤝 Community</a>
      <span class="sidebar-link soon">🏛 Temples &amp; Community <em>(coming soon)</em></span>
      <span class="sidebar-link soon">🏦 Banking Guide <em>(coming soon)</em></span>
      <span class="sidebar-link soon">✈️ PR &amp; Citizenship Guide <em>(coming soon)</em></span>
    </div>
    <div class="sidebar-card">
      <div class="sidebar-title">Official Sources</div>
      <a class="sidebar-link" href="https://www.mom.gov.sg" target="_blank">🔗 MOM - Work Passes</a>
      <a class="sidebar-link" href="https://www.ica.gov.sg" target="_blank">🔗 ICA - Immigration</a>
      <a class="sidebar-link" href="https://www.moe.gov.sg" target="_blank">🔗 MOE - Education</a>
      <a class="sidebar-link" href="https://www.singpass.gov.sg" target="_blank">🔗 SingPass</a>
      <a class="sidebar-link" href="https://www.spgroup.com.sg" target="_blank">🔗 SP Group - Utilities</a>
    </div>
    <div class="sidebar-card">
      <div class="sidebar-title">Need Help?</div>
      <p style="font-size:12px;color:var(--muted);margin-bottom:12px;line-height:1.6;">Know something we got wrong, or have a tip to add? Help us keep this guide accurate.</p>
      <a class="sidebar-cta" id="sidebarEmail" href="#">&#9993; Email Us</a>
    </div>
    <div class="disclaimer-box">&#9888; This guide is for general information only. Verify all figures - especially salary thresholds, fees and pass requirements - at official sources before making decisions.</div>
  </aside>

</div><!-- end main-layout -->

<!-- ═══════════════════════════════════════════════════
     JOIN COMMUNITY SECTION
════════════════════════════════════════════════════ -->
<?php require $siteRoot . '/includes/footer.php'; ?>