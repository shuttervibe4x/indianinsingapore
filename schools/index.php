<?php
$pageTitle = 'Schools Guide for Indian Families – Singapore | IndianInSingapore.com';
$metaDescription = 'The complete guide to schools in Singapore for Indian families - preschools, Indian international schools (GIIS, NPS, DPS, YBIS, GIG, OWIS, OFS, Dimensions), curriculum compared (CBSE, IB, Cambridge, ICSE). With addresses, MRT directions and fee ranges.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<meta name="keywords" content="Indian schools Singapore, GIIS Singapore, NPS International School Singapore, DPS Singapore, OWIS Singapore, CBSE schools Singapore, IB schools Singapore, Maple Bear Singapore, MindChamps Singapore, Khalsa Kindergarten Singapore, Yuvabharathi International School Singapore, Dimensions International College Singapore, GIG International School Singapore, OFS Singapore, Little Footprints Preschool Singapore, international schools Singapore Indian">
<link rel="canonical" href="https://www.indianinsingapore.com/schools/">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/schools/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Schools Guide for Indian Families – Singapore">
<meta property="og:description" content="Preschools, Indian international schools and K-12 options for Indian families in Singapore. GIIS, NPS, DPS, OWIS and more - with curriculum, fees and MRT directions.">
<meta property="og:image" content="https://www.indianinsingapore.com/assets/og-schools.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Schools Guide for Indian Families – Singapore">
<meta name="twitter:description" content="Preschools, Indian international schools and K-12 options in Singapore. GIIS, NPS, DPS, OWIS - curriculum compared.">
<meta name="twitter:image" content="https://www.indianinsingapore.com/assets/og-schools.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [{
    "@type": "WebPage",
    "@id": "https://www.indianinsingapore.com/schools/",
    "url": "https://www.indianinsingapore.com/schools/",
    "name": "Schools Guide for Indian Families – Singapore",
    "description": "The complete guide to preschools and international schools in Singapore for Indian families.",
    "inLanguage": "en-SG",
    "isPartOf": { "@type": "WebSite", "@id": "https://www.indianinsingapore.com/", "url": "https://www.indianinsingapore.com/", "name": "Indian in Singapore" },
    "breadcrumb": {
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.indianinsingapore.com/" },
        { "@type": "ListItem", "position": 2, "name": "Family", "item": "https://www.indianinsingapore.com/schools/" },
        { "@type": "ListItem", "position": 3, "name": "Schools Guide", "item": "https://www.indianinsingapore.com/schools/" }
      ]
    }
  }]
}
</script>
PAGE_HEAD_META;
$pageStyles = <<<'PAGE_STYLES'
<style>
/* ═══════════════════════════════════════════════
   1. RESET & ROOT VARIABLES (aligned with homepage)
═══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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

  /* Page-specific — schools (prefixed to avoid overriding homepage palette) */
  --school-green:#2D7A3A; --school-green-light:#EAF5EC;
  --school-teal:#0F6E56;  --school-teal-light:#E1F5EE;
  --blue:#185FA5;         --blue-light:#E6F1FB;
  --purple:#534AB7;       --purple-light:#EEEDFE;
  --red:#C0392B;          --red-light:#FCEBEB;
  --card-radius:12px;
}

html { scroll-behavior:smooth; scroll-padding-top:110px; }
body { font-family:'Outfit',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; display:flex; flex-direction:column; line-height:1.6; -webkit-font-smoothing:antialiased; }
img { max-width:100%; display:block; }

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
   5. JOIN COMMUNITY SECTION (matches homepage)
═══════════════════════════════════════════════ */
.join-section { background:linear-gradient(135deg,#1A1A2E 0%,#2D2D42 50%,#1A1A2E 100%); padding:80px 0 88px; position:relative; overflow:hidden; }
.join-section::before { content:''; position:absolute; inset:0; background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.8' fill='%23E8650A' fill-opacity='0.06'/%3E%3C/svg%3E"); pointer-events:none; }
.join-section::after { content:''; position:absolute; top:-120px; right:-100px; width:500px; height:500px; border-radius:50%; background:radial-gradient(circle,rgba(232,101,10,0.12) 0%,transparent 65%); pointer-events:none; }
.join-inner { display:grid; grid-template-columns:1fr; gap:48px; position:relative; z-index:1; }
@media(min-width:840px){ .join-inner { grid-template-columns:1fr 1fr; align-items:center; gap:64px; } }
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
.footer-made { display:flex; align-items:center; gap:6px; }

/* ═══════════════════════════════════════════════
   8. HERO (schools-specific)
═══════════════════════════════════════════════ */
.hero { background:var(--bg); padding:64px 24px 56px; text-align:center; position:relative; overflow:hidden; }
.hero::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse 80% 50% at 50% -5%,rgba(232,101,10,0.09) 0%,transparent 60%),radial-gradient(ellipse 40% 30% at 85% 90%,rgba(0,124,124,0.06) 0%,transparent 55%),url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='%23E8650A' fill-opacity='0.04'/%3E%3C/svg%3E"); pointer-events:none; z-index:0; }
.hero-inner { position:relative; z-index:1; max-width:640px; margin:0 auto; }
.hero-inner > * { animation:fadeSlideUp 0.65s cubic-bezier(0.22,1,0.36,1) both; }
.hero-inner > *:nth-child(1){animation-delay:0.05s;} .hero-inner > *:nth-child(2){animation-delay:0.15s;} .hero-inner > *:nth-child(3){animation-delay:0.25s;} .hero-inner > *:nth-child(4){animation-delay:0.35s;} .hero-inner > *:nth-child(5){animation-delay:0.45s;} .hero-inner > *:nth-child(6){animation-delay:0.55s;}
@keyframes fadeSlideUp { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
.hero-eyebrow { display:block; font-size:10.5px; font-weight:700; letter-spacing:2.2px; text-transform:uppercase; color:var(--saffron); margin-bottom:18px; }
h1 { font-family:'Cormorant Garamond',serif; font-size:clamp(34px,6vw,58px); font-weight:700; line-height:1.1; letter-spacing:-0.025em; color:var(--text); margin-bottom:16px; }
h1 .c-saffron { color:var(--saffron); }
.hero-divider { width:44px; height:3px; background:var(--saffron); border-radius:2px; margin:0 auto 20px; }
.hero-copy { font-size:clamp(14px,2.2vw,16.5px); color:var(--text-light); line-height:1.75; max-width:480px; margin:0 auto 28px; }
.hero-stats { display:inline-flex; align-items:stretch; border:1.5px solid var(--border); border-radius:var(--radius-md); background:var(--white); overflow:hidden; margin-bottom:28px; box-shadow:var(--shadow-sm); }
.stat-pill { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:12px 22px; border-right:1.5px solid var(--border); }
.stat-pill:last-child { border-right:none; }
.stat-num { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; color:var(--saffron); line-height:1; margin-bottom:3px; }
.stat-lbl { font-size:10px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.6px; white-space:nowrap; }
@media(max-width:400px){ .hero-stats{flex-wrap:wrap;} .stat-pill{padding:9px 14px;flex:1 0 33%;border-right-color:transparent;border-bottom:1.5px solid var(--border);} .stat-pill:nth-child(3){border-bottom:none;} .stat-num{font-size:22px;} }
.hero-ctas { display:flex; align-items:center; justify-content:center; gap:10px; flex-wrap:wrap; margin-bottom:22px; }
.btn-hero-primary { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:14px; font-weight:600; padding:13px 28px; background:var(--saffron); color:var(--white); border:1.5px solid var(--saffron); border-radius:var(--radius-sm); text-decoration:none; cursor:pointer; transition:background 0.2s, transform 0.2s, box-shadow 0.2s; box-shadow:0 4px 16px rgba(232,101,10,0.28); }
.btn-hero-primary:hover { background:var(--saffron-dark); border-color:var(--saffron-dark); transform:translateY(-1px); box-shadow:0 7px 22px rgba(232,101,10,0.36); }
.btn-hero-secondary { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:500; padding:12px 22px; background:transparent; color:var(--text-mid); border:1.5px solid var(--border); border-radius:var(--radius-sm); text-decoration:none; cursor:pointer; transition:background 0.2s, color 0.2s, border-color 0.2s; }
.btn-hero-secondary:hover { background:var(--saffron-light); color:var(--saffron); border-color:var(--saffron-mid); }
.hero-proof { display:flex; align-items:center; justify-content:center; gap:18px; flex-wrap:wrap; }
.proof-item { display:flex; align-items:center; gap:6px; font-size:11.5px; color:var(--text-light); }
.proof-dot { width:5px; height:5px; background:var(--school-green); border-radius:50%; flex-shrink:0; }

/* WhatsApp share strip */
.wa-share { text-align:center; padding:14px 24px; background:var(--bg); border-bottom:1px solid var(--border); }
.wa-btn { display:inline-flex; align-items:center; gap:8px; background:#25D366; color:#fff; border:none; border-radius:50px; padding:9px 20px; font-size:13px; font-weight:500; cursor:pointer; text-decoration:none; }
.wa-btn:hover { background:#1ebe5c; }

/* ═══════════════════════════════════════════════
   9. PAGE LAYOUT — sidebar + main
═══════════════════════════════════════════════ */
.container { max-width:1140px; margin:0 auto; padding:0 24px; }
.page-body { display:flex; max-width:1100px; margin:0 auto; padding:0 20px 48px; gap:28px; align-items:flex-start; }
.filter-sidebar { width:220px; flex-shrink:0; position:sticky; top:110px; background:#FFFFFF; border:1px solid var(--border); border-radius:14px; padding:20px 16px; margin-top:28px; }
.filter-sidebar h3 { font-family:'Cormorant Garamond',serif; font-size:17px; font-weight:600; color:var(--text); margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
.filter-reset { font-family:'Outfit',sans-serif; font-size:11px; color:var(--saffron); background:none; border:none; cursor:pointer; font-weight:500; padding:0; }
.filter-reset:hover { text-decoration:underline; }
.filter-group { margin-bottom:20px; }
.filter-group-label { font-size:9.5px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); margin-bottom:8px; display:block; }
.filter-chip { display:block; width:100%; text-align:left; padding:7px 10px; border-radius:7px; border:none; background:none; font-family:'Outfit',sans-serif; font-size:12.5px; cursor:pointer; color:var(--text-light); transition:all 0.15s; margin-bottom:2px; }
.filter-chip:hover { background:#FFF3E8; color:var(--saffron); }
.filter-chip.active { background:var(--saffron); color:#fff; font-weight:500; }
.filter-chip.active-area { background:var(--school-green); color:#fff; font-weight:500; }
.filter-chip.active-curriculum { background:var(--blue); color:#fff; font-weight:500; }
.fee-slider-wrap { margin-top:4px; }
.fee-slider-labels { display:flex; justify-content:space-between; font-size:10px; color:var(--muted); margin-bottom:4px; }
.fee-slider-current { font-size:12px; font-weight:600; color:var(--saffron); text-align:center; margin-top:4px; }
input[type=range].fee-slider { -webkit-appearance:none; width:100%; height:4px; border-radius:2px; background:var(--border); outline:none; }
input[type=range].fee-slider::-webkit-slider-thumb { -webkit-appearance:none; width:16px; height:16px; border-radius:50%; background:var(--saffron); cursor:pointer; border:2px solid #fff; box-shadow:0 1px 4px rgba(0,0,0,0.2); }
.filter-divider { border:none; border-top:1px solid var(--border); margin:16px 0; }

/* MAIN CONTENT */
.main-content { flex:1; min-width:0; padding-top:28px; }
.search-bar { display:flex; gap:10px; align-items:center; margin-bottom:12px; }
.search-wrap { position:relative; flex:1; }
.search-wrap input { width:100%; padding:10px 36px 10px 38px; border:1.5px solid var(--border); border-radius:50px; font-family:'Outfit',sans-serif; font-size:14px; background:#FFFFFF; outline:none; transition:border-color 0.2s; }
.search-wrap input:focus { border-color:var(--saffron); }
.search-icon { position:absolute; left:13px; top:50%; transform:translateY(-50%); font-size:15px; }
.search-clear { position:absolute; right:13px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; font-size:16px; color:var(--muted); display:none; }
.search-clear.visible { display:block; }
.active-filters { display:flex; flex-wrap:wrap; gap:5px; margin-bottom:10px; }
.active-pill { font-size:11px; background:var(--saffron-light); color:var(--saffron); border:1px solid #F5C8A0; border-radius:20px; padding:2px 10px; display:flex; align-items:center; gap:5px; }
.active-pill .pill-x { cursor:pointer; font-size:13px; line-height:1; }
.fee-key { font-size:11px; color:var(--muted); display:flex; gap:14px; flex-wrap:wrap; margin-bottom:14px; padding:8px 14px; background:var(--bg); border:1px solid var(--border); border-radius:8px; align-items:center; }
.fee-key-label { font-weight:600; color:var(--text-light); }
.how-to-use { background:#F0F7FF; border:1.5px solid #B5D4F4; border-left:4px solid #185FA5; border-radius:10px; padding:16px 20px; margin-bottom:20px; }
.how-to-use__title { font-size:13px; font-weight:600; color:#185FA5; margin-bottom:10px; display:flex; align-items:center; gap:6px; }
.how-to-use__body { font-size:12px; color:#2A4A6A; line-height:1.7; }
.how-to-use__body p { margin-bottom:8px; }
.how-to-use__body p:last-child { margin-bottom:0; }
.how-to-use__body ul { margin:6px 0 8px 18px; }
.how-to-use__body ul li { margin-bottom:3px; }
.how-to-use__note { font-size:11px; color:#4A6A8A; margin-top:10px; padding-top:10px; border-top:1px solid #B5D4F4; }
.list-panel h2 { font-family:'Cormorant Garamond',serif; font-size:28px; font-weight:600; margin-bottom:16px; margin-top:24px; }
.count-badge { font-size:12px; background:var(--saffron-light); color:var(--saffron); padding:2px 10px; border-radius:50px; font-weight:500; }
.school-section { margin-bottom:32px; }
.section-title { font-family:'Cormorant Garamond',serif; font-size:17px; font-weight:600; color:var(--text-light); text-transform:uppercase; letter-spacing:0.8px; display:flex; align-items:center; gap:10px; margin-bottom:14px; padding-bottom:8px; border-bottom:1px solid var(--border); }
.section-title::after { content:''; flex:1; height:1px; background:var(--border); }

/* ── SCHOOL CARD ── */
.school-card { background:#FFFFFF; border:1px solid var(--border); border-left:4px solid var(--border); border-radius:var(--card-radius); margin-bottom:14px; overflow:hidden; transition:border-left-color .2s, box-shadow .2s; }
.school-card.is-open { border-left-color:var(--saffron); box-shadow:0 6px 24px rgba(232,101,10,.07); }
.card-top { padding:14px 16px 10px; }
.name-row { display:flex; align-items:flex-start; gap:8px; margin-bottom:5px; }
.card-name { font-weight:600; font-size:15px; line-height:1.3; flex:1; min-width:0; overflow-wrap:break-word; }
.card-rating { font-size:11px; color:var(--muted); flex-shrink:0; white-space:nowrap; margin-top:2px; }
.fee-badge { flex-shrink:0; font-size:10px; font-weight:700; padding:3px 8px; border-radius:6px; white-space:nowrap; }
.fee-1 { background:#F0FFF4; color:var(--school-green); border:1px solid #C8EDD0; }
.fee-2 { background:#FFF3E8; color:#C85A00; border:1px solid #FFDCC0; }
.fee-3 { background:#FFF0F0; color:var(--red); border:1px solid #FFCDD2; }
.card-address { font-size:12px; color:var(--muted); margin-bottom:4px; overflow-wrap:break-word; word-break:break-word; }
.card-phone   { font-size:12px; color:var(--muted); margin-bottom:6px; }
.mrt-row { display:flex; flex-wrap:wrap; gap:5px; margin-bottom:10px; margin-top:4px; }
.mrt-chip { display:inline-flex; align-items:center; gap:4px; font-size:11px; color:#444; background:#F5F0EA; border:1px solid var(--border); border-radius:100px; padding:3px 9px; white-space:nowrap; }
.mrt-dot { width:7px; height:7px; border-radius:50%; flex-shrink:0; }
.chips-row { display:flex; flex-wrap:wrap; gap:5px; margin-bottom:10px; }
.chip { display:inline-flex; align-items:center; font-size:11px; font-weight:500; padding:3px 9px; border-radius:100px; border:1px solid transparent; white-space:nowrap; }
.chip-preschool     { background:#FFF3E8; color:#C85A00; border-color:#FFDCC0; }
.chip-k12           { background:var(--school-green-light); color:var(--school-green); border-color:#B8DFC0; }
.chip-international { background:var(--blue-light); color:var(--blue); border-color:#B5D4F4; }
.chip-language      { background:var(--school-teal-light); color:var(--school-teal); border-color:#9FE1CB; }
.chip-curr          { background:#FFFDE8; color:#7A6500; border-color:#E5D980; }
.chip-age           { background:var(--blue-light); color:#1A5FAB; border-color:#BDD9FF; }
.chain-note { display:flex; align-items:flex-start; gap:7px; background:#F0FFF4; border-radius:8px; padding:7px 10px; margin-bottom:0; font-size:11.5px; color:var(--school-green); line-height:1.5; overflow-wrap:break-word; word-break:break-word; }
.about-bar { display:flex; align-items:center; justify-content:space-between; min-height:40px; padding:0 16px; background:#FAFAF8; border-top:1px solid var(--border); cursor:pointer; -webkit-tap-highlight-color:transparent; user-select:none; transition:background .15s; margin-top:10px; }
.about-bar:active, .school-card.is-open .about-bar { background:#FFF6EE; }
.about-bar-left { display:flex; align-items:center; gap:8px; font-size:12px; font-weight:600; color:#C87030; }
.about-dot { width:7px; height:7px; border-radius:50%; background:var(--saffron); flex-shrink:0; }
.about-chevron svg { width:14px; height:14px; transition:transform .25s ease; display:block; }
.school-card.is-open .about-chevron svg { transform:rotate(180deg); }
.about-body { display:grid; grid-template-rows:0fr; transition:grid-template-rows .28s ease; }
.about-body.open { grid-template-rows:1fr; }
.about-body-inner { overflow:hidden; }
.about-text { padding:12px 16px; font-size:12.5px; color:var(--text-light); line-height:1.7; border-bottom:1px solid var(--border); overflow-wrap:break-word; word-break:break-word; }
.card-actions { display:flex; gap:8px; padding:10px 16px; flex-wrap:wrap; }
.btn-primary { flex:1; min-width:120px; display:flex; align-items:center; justify-content:center; gap:5px; padding:8px 12px; font-family:'Outfit',sans-serif; font-size:12.5px; font-weight:600; border-radius:100px; text-decoration:none; background:var(--saffron); color:#fff; border:none; cursor:pointer; transition:background .18s; -webkit-tap-highlight-color:transparent; }
.btn-primary:hover { background:#C85500; }
.btn-secondary { flex:1; min-width:110px; display:flex; align-items:center; justify-content:center; gap:5px; padding:8px 12px; font-family:'Outfit',sans-serif; font-size:12.5px; font-weight:500; border-radius:100px; text-decoration:none; background:#fff; color:#666; border:1px solid var(--border); cursor:pointer; transition:all .18s; -webkit-tap-highlight-color:transparent; }
.btn-secondary:hover { background:var(--bg); border-color:#C8B89A; color:#444; }
.btn-green { flex:1; min-width:110px; display:flex; align-items:center; justify-content:center; gap:5px; padding:8px 12px; font-family:'Outfit',sans-serif; font-size:12.5px; font-weight:500; border-radius:100px; text-decoration:none; background:var(--school-green-light); color:var(--school-green); border:1px solid #B8DFC0; cursor:pointer; transition:all .18s; }
.btn-green:hover { background:#D4EED8; }
.no-results { text-align:center; padding:48px 24px; color:var(--muted); display:none; flex-direction:column; align-items:center; }
.no-results .emoji { font-size:36px; margin-bottom:12px; }
.back-to-top { position:fixed; bottom:28px; right:24px; width:44px; height:44px; background:var(--saffron); color:#fff; border:none; border-radius:50%; font-size:20px; cursor:pointer; box-shadow:0 4px 14px rgba(0,0,0,0.2); opacity:0; transform:translateY(12px); transition:opacity 0.3s, transform 0.3s; z-index:999; display:flex; align-items:center; justify-content:center; }
.back-to-top.visible { opacity:1; transform:translateY(0); }

@media(max-width:700px){
  .page-body { flex-direction:column; padding:0 12px 32px; gap:0; }
  .filter-sidebar { width:100%; position:static; border-radius:10px; margin-top:12px; }
  .filter-chip { display:inline-flex; width:auto; margin-right:4px; margin-bottom:4px; }
  .main-content { padding-top:12px; }
}
</style>
PAGE_STYLES;
$navActiveGroup = 'family';
$navCurrentItem = 'schools';
$navShowFamilySoon = true;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
          <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Don't navigate Singapore alone — join a growing group of Indians who share guides, tips, leads and a WhatsApp group that actually helps.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:28px;font-style:italic;">Think of us as that well-connected friend who knows which school has the strongest Indian parent community, where to find the best Gujarati thali, and which agent to trust for your HDB rental.</p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox — and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'schools-page-inline';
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
                'current' => true,
            ],
            [
                'href' => '/childcare/',
                'html' => '🧒 Childcare &amp; Activities <span class="soon-pill">Soon</span>',
                'id' => '',
                'ariaLabel' => 'Childcare guide — coming soon',
                'current' => false,
            ],
            [
                'href' => '#',
                'html' => '🏫 Know a school we missed?',
                'id' => 'footerSchoolTip',
                'ariaLabel' => '',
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
Last updated March 2026 &nbsp;·&nbsp; &copy; 2026 indianinsingapore.com &nbsp;·&nbsp; Curated with ❤️ for the Indian community in Singapore
FOOTER_BOTTOM_TEXT;
$footerBottomCalloutHtml = <<<'FOOTER_BOTTOM_CALLOUT'
<a href="mailto:hey@indianinsingapore.com?subject=Suggestion%20for%20IndianInSingapore.com" style="display:inline-flex;align-items:center;gap:6px;background:rgba(232,101,10,0.15);color:#FFB27A;border:1px solid rgba(232,101,10,0.35);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:600;text-decoration:none;letter-spacing:0.2px;transition:background 0.18s,color 0.18s;" onmouseover="this.style.background='rgba(232,101,10,0.28)';this.style.color='#FFCFA0'" onmouseout="this.style.background='rgba(232,101,10,0.15)';this.style.color='#FFB27A'">💡 Have a suggestion, guide or tip to share?</a>
FOOTER_BOTTOM_CALLOUT;
$mailLinkMap = [
    'footerSchoolTip' => '?subject=School%20Suggestion%20for%20IndianInSingapore.com',
];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'schools-page-modal';
$modalErrorHtml = '⚠️ Network error — please try again';
$pageScripts = <<<'PAGE_SCRIPTS'
<script defer>
(function(){
  var FINNHUB_KEY = 'd6rrithr01qrri5594t0d6rrithr01qrri5594tg';
  function fmt(n,dec){ if(n==null||isNaN(n)) return '--'; return Number(n).toLocaleString('en-SG',{minimumFractionDigits:dec,maximumFractionDigits:dec}); }
  function changeBadge(pct){ if(pct==null||isNaN(pct)) return ''; var cls=pct>0?'up':pct<0?'down':'flat',sign=pct>0?'▲':pct<0?'▼':'-'; return ' <span class="ticker-item__change ticker-item__change--'+cls+'">'+sign+' '+Math.abs(pct).toFixed(2)+'%</span>'; }
  function sep(){ return '<span class="ticker-sep" aria-hidden="true"></span>'; }
  function makeItem(tc,tt,label,val){ return '<span class="ticker-item" role="listitem"><span class="ticker-item__tag '+tc+'">'+tt+'</span><span class="ticker-item__label">'+label+'</span><span class="ticker-item__value">'+val+'</span></span>'+sep(); }
  function sf(url,ms){ ms=ms||8000; return new Promise(function(r){ var t=setTimeout(function(){ r(null); },ms); fetch(url).then(function(x){ return x.ok?x.json():null; }).then(function(d){ clearTimeout(t); r(d); }).catch(function(){ clearTimeout(t); r(null); }); }); }
  function cf(raw){ if(!raw) return null; var m={'Thundery Showers':'Thunderstorms','Heavy Thundery Showers':'Heavy Thunder','Heavy Thundery Showers with Gusty Winds':'Gusty Thunder','Light Rain':'Light Rain','Moderate Rain':'Moderate Rain','Heavy Rain':'Heavy Rain','Showers':'Showers','Passing Showers':'Passing Showers','Light Showers':'Light Showers','Partly Cloudy (Day)':'Partly Cloudy','Partly Cloudy (Night)':'Partly Cloudy','Cloudy':'Cloudy','Overcast':'Overcast','Fair (Day)':'Sunny','Fair (Night)':'Clear','Fair & Warm':'Sunny & Warm','Windy':'Windy','Hazy':'Hazy'}; return m[raw]||raw; }
  Promise.all([sf('https://open.er-api.com/v6/latest/SGD'),sf('https://api.gold-api.com/price/XAU'),sf('https://finnhub.io/api/v1/quote?symbol=%5EBSESN&token='+FINNHUB_KEY),sf('https://finnhub.io/api/v1/quote?symbol=%5ESTI&token='+FINNHUB_KEY),sf('https://api.data.gov.sg/v1/environment/2-hour-weather-forecast'),sf('https://api.data.gov.sg/v1/environment/air-temperature'),sf('https://api.data.gov.sg/v1/environment/psi')]).then(function(res){
    var fx=res[0],gold=res[1],sensex=res[2],sti=res[3],weather=res[4],temp=res[5],psi=res[6],items=[];
    if(fx&&fx.rates&&fx.rates.INR) items.push(makeItem('tag--fx','FX','SGD / INR','₹'+fmt(fx.rates.INR,2)));
    if(fx&&fx.rates&&fx.rates.USD) items.push(makeItem('tag--fx','FX','SGD / USD','US$'+fmt(fx.rates.USD,4)));
    if(gold&&gold.price&&fx&&fx.rates&&fx.rates.USD){ var s=(gold.price/fx.rates.USD)/31.1035; items.push(makeItem('tag--gold','GOLD','22K / 24K per gram','S$'+fmt(s*0.916*1.05,2)+'  ·  S$'+fmt(s*1.05,2))); }
    if(sensex&&sensex.c&&sensex.c>0) items.push(makeItem('tag--index','INDEX','Sensex',fmt(sensex.c,0)+changeBadge(sensex.dp)));
    if(sti&&sti.c&&sti.c>0) items.push(makeItem('tag--index','INDEX','STI',fmt(sti.c,0)+changeBadge(sti.dp)));
    if(weather&&weather.items&&weather.items[0]&&weather.items[0].forecasts){ var f=weather.items[0].forecasts,sg=f.find(function(x){return x.area&&x.area.toLowerCase().indexOf('city')>-1;})||f.find(function(x){return x.area&&x.area.toLowerCase().indexOf('central')>-1;})||f[0],avgT=null; if(temp&&temp.items&&temp.items[0]&&temp.items[0].readings){ var rd=temp.items[0].readings; if(rd.length){ var sm=rd.reduce(function(a,r){return a+r.value;},0); avgT=sm/rd.length; } } if(sg&&sg.forecast){ var ft=cf(sg.forecast),ts=avgT!==null?fmt(avgT,1)+'°C':''; items.push(makeItem('tag--sky','WEATHER','Singapore',ts?ts+'  '+ft:ft)); } }
    if(psi&&psi.items&&psi.items[0]){ var r2=psi.items[0].readings,pv=r2&&r2.psi_twenty_four_hourly?r2.psi_twenty_four_hourly.national:null; if(pv!=null){ var pl=pv<=50?'Good':pv<=100?'Moderate':pv<=200?'Unhealthy':'Hazardous'; items.push(makeItem('tag--psi','AIR','PSI 24hr',pv+' · '+pl)); } }
    var html=items.filter(Boolean).join('');
    if(!html) html=makeItem('tag--fx','DATA','Market','Unavailable');
    var track=document.getElementById('tickerTrack'); if(track) track.innerHTML='<span role="list" style="display:inline-flex;align-items:center;height:44px;">'+html+html+'</span>';
  }).catch(function(e){ console.warn('Ticker:',e); });
}());
</script>

<script>
var SCHOOLS = [
  // ── PRESCHOOLS & KINDERGARTENS ───────────────────────────
  {id:'etonhouse',section:'preschool',name:'EtonHouse International Pre-Schools',type:'preschool',area:'multiple',curriculum:'ib',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'9m \u2013 6 yrs (preschool) \u00b7 up to Year 13 (Orchard)',address:'13 campuses across Singapore \u2014 East, Central, West, Sentosa \u0026 more',phone:'+65 6346 0800',est:1995,rating:4.5,website:'https://www.etonhouse.edu.sg/school/',websiteLabel:'Find Your Campus',mapsQuery:'EtonHouse+International+Pre-School+Singapore',extraBtn:null,isChain:true,chainNote:'13 campuses: Mountbatten (718 \u0026 223), Broadrick, Newton, Vanda, Sentosa, Collyer Quay \u0026 more \u00b7 <strong>Hindi \u0026 Tamil at select campuses</strong>',mrt:[{label:'Aljunied EW (687m \u00b7 10 min)',color:'#009645'},{label:'Mountbatten CC (\u02dc1km)',color:'#748477'}],about:'<strong>About:</strong> Singapore\u2019s most awarded preschool group \u2014 Gold Award for Best Bilingual Programme (Pre-School) and Silver for Singapore Pre-School of the Year at HoneyKids Awards 2025. Reggio Emilia-inspired inquiry curriculum (the only group in Singapore in the Reggio Children International Network). English + Mandarin bilingual base, with <strong>Hindi and Tamil offered as mother tongue languages at select campuses</strong> \u2014 actively supporting Indian families to maintain language continuity. IB PYP at select campuses. Broadrick campus (K-12) is one of Singapore\u2019s oldest and most respected IB schools with a genuine Hindi second-language programme. Orchard campus offers IGCSE and IB Diploma through to Year 13. Fees vary significantly by campus \u2014 check individual campus pages for current rates.'},
  {id:'khalsa-kg',section:'preschool',name:'Khalsa Kindergarten',type:'preschool',area:'central',curriculum:'moe',fee:'$',feeRange:'Under S$12k/yr',ages:'4\u20136 (Nursery, K1 \u0026 K2)',address:'Main: 2 Tessensohn Rd #05-00, S217646 \u00b7 Also: 1 Beatty Road, S209943',phone:'+65 6297 3583',est:1992,rating:4.5,website:'https://khalsakindergarten.com',websiteLabel:'khalsakindergarten.com',mapsQuery:'Khalsa+Kindergarten+2+Tessensohn+Road+Singapore+217646',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Farrer Park NE (650m \u00b7 9 min)',color:'#9900aa'},{label:'Boon Keng NE (850m \u00b7 12 min)',color:'#9900aa'}],about:'<strong>About:</strong> The only kindergarten in Singapore that teaches <strong>Hindi, Tamil and Punjabi</strong> as second languages alongside English \u2014 a truly unique offering for Indian and Sikh families. Run by the Singapore Khalsa Association (SKA) since 1992. ECDA-registered and SPARK-certified. Fees from S$779.35/term (Citizens/PRs) to S$915.60/term (foreigners) \u2014 one of Singapore\u2019s most affordable private kindergartens. Holistic MOE-aligned curriculum with phonics, Mandarin, music, computer literacy and swimming. Strong emphasis on cultural values and community involvement. Two centres (Tessensohn Road and Beatty Road). Online registration only \u2014 check website for intake dates.'},
  {id:'little-footprints',section:'preschool',name:'Little Footprints Preschool',type:'preschool',area:'multiple',curriculum:'moe',fee:'$',feeRange:'Under S$12k/yr',ages:'2m \u2013 6 yrs',address:'37 centres island-wide \u2014 North, South, East, West \u0026 Central Singapore',phone:null,est:null,rating:null,website:'https://littlefootprints.edu.sg',websiteLabel:'littlefootprints.edu.sg',mapsQuery:'Little+Footprints+Preschool+Singapore',extraBtn:{label:'&#128205; Find Nearest Centre',url:'https://littlefootprints.edu.sg/centre-list',cls:'btn-green'},isChain:true,chainNote:'37 preschools + 7 infant care centres island-wide (Punggol, Sengkang, AMK, Yishun, Woodlands, Bishan, Thomson, West Coast \u0026 more)',mrt:[{label:'Most within walking distance of MRT',color:'#748477'}],about:'<strong>Curriculum:</strong> MOE \u0026 ECDA-mapped framework with bilingual English and Mandarin immersion. SPARK-certified and ECDA Partner Operator (POP) \u2014 qualifies for government subsidies, making fees very affordable for Singapore Citizens and PRs. Strong focus on holistic character development through their \u201cVitamin C\u201d programme. Experiential, play-based learning with phonics (Song of Sounds), literacy and numeracy foundations. Very popular with Indian families in the heartlands for its quality-to-cost ratio and island-wide accessibility.'},
  {id:'maple-bear',section:'preschool',name:'Maple Bear Singapore',type:'preschool',area:'multiple',curriculum:'canadian',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'18m \u2013 6 yrs',address:'Multiple outlets across Singapore \u2014 check website for nearest',phone:null,est:null,rating:null,website:'https://www.maplebear.sg',websiteLabel:'maplebear.sg',mapsQuery:'Maple+Bear+Singapore+preschool',extraBtn:null,isChain:true,chainNote:'Franchise \u00b7 30+ outlets island-wide (Bishan, Buona Vista, Clementi, Toa Payoh, Woodlands, Yishun \u0026 more)',mrt:[{label:'Multiple MRT locations',color:'#748477'}],about:'<strong>Curriculum:</strong> Canadian bilingual programme \u2014 English with Mandarin immersion. Play-based, inquiry-led learning. Strong academic reputation for producing school-ready children. Popular with Indian expat families for its structured English foundation and international outlook.'},
  {id:'mindchamps',section:'preschool',name:'MindChamps PreSchool',type:'preschool',area:'multiple',curriculum:'proprietary',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'18m \u2013 6 yrs',address:'Multiple outlets across Singapore \u2014 check website for nearest',phone:null,est:null,rating:null,website:'https://www.mindchamps.org',websiteLabel:'mindchamps.org',mapsQuery:'MindChamps+PreSchool+Singapore',extraBtn:null,isChain:true,chainNote:'Singapore-homegrown \u00b7 30+ outlets (AMK, Bukit Timah, Jurong, Paya Lebar, Punggol, Sengkang, Tampines, Toa Payoh \u0026 more)',mrt:[{label:'Multiple MRT locations',color:'#748477'}],about:'<strong>Curriculum:</strong> Proprietary Championship Mindset programme developed with neuroscience research. Focus on building resilience, a love of learning and leadership skills. Uses research-backed techniques to develop language, numeracy and cognitive skills. Well-regarded by parents for building confident learners.'},
  {id:'pcf-sparkletots',section:'preschool',name:'PCF Sparkletots Preschool',type:'preschool',area:'multiple',curriculum:'moe',fee:'$',feeRange:'Under S$12k/yr',ages:'18m \u2013 6 yrs',address:'200+ centres island-wide \u2014 most HDB estates covered',phone:null,est:null,rating:null,website:'https://www.pcf.org.sg/sparkletots',websiteLabel:'pcf.org.sg',mapsQuery:'PCF+Sparkletots+Singapore',extraBtn:null,isChain:true,chainNote:"Singapore\u2019s largest preschool network \u00b7 200+ centres \u00b7 Run by PAP Community Foundation \u00b7 Subsidies for Citizens \u0026 PRs",mrt:[{label:'Most HDB estates \u00b7 Walk from home',color:'#748477'}],about:'<strong>Curriculum:</strong> Follows MOE\u2019s Nurturing Early Learners (NEL) framework. Bilingual (English + Mother Tongue). Emphasis on holistic development, play-based learning and school readiness. For families on a tight budget, PCF offers excellent value with strong government oversight.'},
  // ── INDIAN INTERNATIONAL K-12 ────────────────────────────
  {id:'dps-alexandra',section:'k12',name:'DPS International School \u2013 Alexandra Campus',type:'k12',area:'central',curriculum:'icse cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201312 (Primary only)',address:'456 Alexandra Road, Level 11, S119962',phone:'+65 6285 6300 (main line)',est:null,rating:null,website:'https://dps.edu.sg',websiteLabel:'dps.edu.sg',mapsQuery:'DPS+International+School+456+Alexandra+Road+Singapore',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Labrador Park CC (0.8km)',color:'#748477'},{label:'Queenstown EW (1km)',color:'#009645'}],about:'<strong>About:</strong> DPS\u2019s central Singapore campus, serving primary-level students (ages 3\u201312). Convenient for families living in the CBD, Queenstown, Buona Vista and Tanjong Pagar areas. Same ICSE/Cambridge curriculum as the Kovan campus. \u26a0\ufe0f <strong>Verify current grades offered and availability directly with DPS admissions.</strong>'},
  {id:'dps-kovan',section:'k12',name:'DPS International School \u2013 Kovan Campus',type:'k12',area:'northeast',curriculum:'icse cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'2\u201318 (Pre-Nursery\u2013Grade 12)',address:'36 Aroozoo Avenue, S539842',phone:'+65 6285 6300',est:2004,rating:4.1,website:'https://dps.edu.sg',websiteLabel:'dps.edu.sg',mapsQuery:'DPS+International+School+36+Aroozoo+Avenue+S539842',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Kovan NE (0.8km)',color:'#9900aa'},{label:'Hougang NE (1km)',color:'#9900aa'}],about:'<strong>About:</strong> Founded in 2004 to serve Singapore\u2019s growing Indian expat community. Massive 240,000 sq ft main campus in the leafy Kovan neighbourhood. Unique in offering the ICSE/ISC board \u2014 ideal for families planning to return to India where ICSE is widely accepted. Also offers Cambridge IGCSE and A-Levels. Extensive sports facilities: cricket pitches, soccer fields, basketball courts, 1,000-seat covered stage. Languages: Hindi, Tamil, French. School hours 9:00am\u20133:30pm. School bus service island-wide.'},
  {id:'gig',section:'k12',name:'GIG International School (GIGIS)',type:'k12',area:'central',curriculum:'cambridge',fee:'$',feeRange:'Under S$12k/yr',ages:'6\u201318 (Classes 1\u201312)',address:'1 Selegie Road, GR.iD Building, Central Singapore',phone:'+65 6323 1220',est:2003,rating:4.2,website:'https://gigis.edu.sg',websiteLabel:'gigis.edu.sg',mapsQuery:'GIG+International+School+1+Selegie+Road+Singapore',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Bencoolen DT (3 min walk)',color:'#005ec4'},{label:'Dhoby Ghaut NS+NE (5 min walk)',color:'#d42e12'}],about:'<strong>About:</strong> One of Singapore\u2019s most affordable Indian-linked international schools \u2014 annual fees from S$10,990 to S$16,150, all-inclusive (tuition, activities, resources, CCAs). Managed by Singapore-based Cognizance International Academy (CIA), which has trained 2,000+ teachers since 2003. Curriculum: Cambridge Primary (Classes 1\u20135) \u2192 Cambridge Secondary (Classes 6\u20138) \u2192 Cambridge IGCSE (Classes 9\u201310) \u2192 Cambridge AS \u0026 A-Levels (Classes 11\u201312). Languages offered: English, Hindi, French, Tamil. Proprietary 4Q Learning Framework. Smart classrooms, science labs, indoor sports area, auditorium. Small class sizes (capped at 25). Indian academic year (April\u2013March). Scholarship programmes available.'},
  {id:'giis-east',section:'k12',name:'GIIS East Coast Campus (Cheviot Hill)',type:'k12',area:'east',curriculum:'cbse ib cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201318 (Nursery\u2013Grade 12)',address:'82 Cheviot Hill, East Coast, S459663',phone:'+65 6914 7001 (central admissions)',est:2002,rating:4.3,website:'https://singapore.giis.edu.sg',websiteLabel:'giis.edu.sg',mapsQuery:'GIIS+East+Coast+Campus+Cheviot+Hill+Singapore',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Kembangan EW (1.2km \u00b7 16 min)',color:'#009645'},{label:'Siglap TE (1.5km \u00b7 20 min)',color:'#748477'}],about:'<strong>About:</strong> GIIS\u2019s original Singapore campus, established in 2002 with 48 students. Now a mature, well-established school in the residential East Coast area. Same curricula as Smart Campus (CBSE, IB PYP, Cambridge IGCSE, IB DP). Smaller, more intimate campus than Punggol. Very well-regarded by the East Singapore Indian expat community. Admissions through central GIIS admissions team.'},
  {id:'giis-smart',section:'k12',name:'GIIS Smart Campus (Punggol)',type:'k12',area:'northeast',curriculum:'cbse ib cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201318 (Nursery\u2013Grade 12)',address:'27 Punggol Field Walk, S828649',phone:'+65 6914 7001',est:2002,rating:4.4,website:'https://singapore.giis.edu.sg',websiteLabel:'giis.edu.sg',mapsQuery:'GIIS+Smart+Campus+27+Punggol+Field+Walk+S828649',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Coral Edge LRT PE3 (\u02dc400m nearest)',color:'#748477'},{label:'Punggol MRT (1.2km via LRT)',color:'#9900aa'}],about:'<strong>About:</strong> Asia\u2019s first SMART campus \u2014 130+ digital classrooms, 60+ skills studios including TV/radio studios, culinary labs, cricket pitches and robotics. Over 3,600 students from 40+ nationalities. Multiple curriculum choices: CBSE (Grades 1\u201312), IB PYP (Early Years\u2013Grade 5), Cambridge IGCSE (Grades 6\u201310) and IB Diploma (Grades 11\u201312). One of Singapore\u2019s most affordable Indian international schools. IB 2025 average score: 37.2 with 100% pass rate. Over 300 graduates placed in Top 20 global universities.'},
  {id:'nps',section:'k12',name:'NPS International School',type:'k12',area:'east',curriculum:'cbse ib cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201318 (Nursery\u2013Grade 12)',address:'Bedok area \u00b7 \u26a0\ufe0f Verify exact address on website',phone:'Check website for campus numbers',est:2008,rating:4.5,website:'https://www.npsinternational.com.sg',websiteLabel:'npsinternational.com.sg',mapsQuery:'NPS+International+School+Singapore',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Bedok MRT EW (area)',color:'#009645'}],about:'<strong>About:</strong> One of Singapore\u2019s top-performing Indian international schools. IB 2025 average score of 38.6 \u2014 significantly above the Singapore average of 35.43, with a 100% pass rate. 55% of students scored 40+ IB points. Dual pathway: CBSE (Grades 1\u201312) or IB/Cambridge international track. Part of the NPS Group from Bangalore \u2014 India\u2019s NPS schools have a strong CBSE track record. One of Singapore\u2019s most affordable IB schools. Class sizes: ~16 students for IBDP, ~22 for IGCSE. Languages offered: French, Spanish, Hindi.'},
  {id:'yuvabharathi',section:'k12',name:'Yuvabharathi International School (YBIS)',type:'k12',area:'west',curriculum:'cbse cambridge montessori',fee:'$',feeRange:'Under S$12k/yr',ages:'3\u201317 (Montessori\u2013Class 12)',address:'3 Hu Ching Road, Jurong West, S619651',phone:'+65 6265 2342',est:2009,rating:4.1,website:'https://www.yuvabharathi.sg',websiteLabel:'yuvabharathi.sg',mapsQuery:'Yuvabharathi+International+School+3+Hu+Ching+Road+Jurong+West+Singapore',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Lakeside EW (\u02dc1.5km \u00b7 bus from here)',color:'#009645'},{label:'Chinese Garden EW (\u02dc1.5km \u00b7 bus)',color:'#009645'}],about:'<strong>About:</strong> A hidden gem for Indian families in West Singapore \u2014 one of only 5 schools in Singapore offering the full Indian CBSE curriculum. Fees from S$7,530/yr (Pre-KG) to S$13,950/yr (Secondary) make it one of Singapore\u2019s most affordable Indian schools. Montessori for preschool (ages 3\u20135), CBSE from Class 1\u201312 with Cambridge pathway also available. Languages: English, Hindi, Tamil, French. Vegetarian cafeteria, science labs, computer lab, multipurpose hall, soccer \u0026 cricket fields, basketball \u0026 badminton courts, butterfly garden, music \u0026 dance rooms. School year: April\u2013March. Bus service available. Sibling discount (5%). Popular with Indian families in Jurong, Clementi, Buona Vista and West Singapore.'},
  // ── OTHER INTERNATIONAL SCHOOLS ─────────────────────────
  {id:'canadian-international',section:'international',name:'Canadian International School (CIS)',type:'international',area:'multiple',curriculum:'ib',fee:'$$$',feeRange:'S$30k+/yr',ages:'3\u201318 (Pre-K\u2013Grade 12)',address:'Tanjong Katong: 371 Tanjong Katong Road, S437128 \u00b7 Lakeside: 7 Jurong West Street 41, S649414',phone:'Check cis.edu.sg for admissions',est:1996,rating:4.4,website:'https://www.cis.edu.sg',websiteLabel:'cis.edu.sg',mapsQuery:'Canadian+International+School+Tanjong+Katong+Singapore',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Tanjong Katong TE (Tanjong Katong campus)',color:'#748477'},{label:'Lakeside EW (\u02dc1km \u00b7 Lakeside campus)',color:'#009645'}],about:'<strong>About:</strong> One of Singapore\u2019s largest and most established international schools with over 3,500 students from 80+ nationalities. Two campuses: Tanjong Katong (East) and Lakeside (West Singapore). IB World School offering IB PYP (Pre-K\u2013Grade 5), IB MYP (Grades 6\u201310) and IB Diploma (Grades 11\u201312). Founded in 1996 with a strong reputation for academic excellence and a vibrant multicultural community. Outstanding arts, sports and CCA programmes. Annual fees approximately S$35,000\u2013S$52,000 depending on grade level.'},
  {id:'dimensions',section:'international',name:'Dimensions International College',type:'international',area:'northeast',curriculum:'cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'6\u201318 (Primary\u2013A-Level)',address:'Main/Kovan Campus: 58 Lowland Road, S547453 \u00b7 Also: City, Orchard \u0026 Bukit Timah campuses',phone:null,est:1980,rating:4.0,website:'https://dimensions.edu.sg',websiteLabel:'dimensions.edu.sg',mapsQuery:'Dimensions+International+College+58+Lowland+Road+Singapore+547453',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Kovan NE (5 min walk)',color:'#9900aa'},{label:'Hougang NE (0.8km)',color:'#9900aa'}],about:'<strong>About:</strong> One of Singapore\u2019s longest-running private education colleges, established 1980. Very popular with Indian, Filipino, Vietnamese and Indonesian international student communities. 5 campuses: Kovan (main school campus, 5 mins from Kovan MRT), City, Orchard, Bukit Timah and Lowland campuses. Curriculum: Cambridge Primary \u2192 Cambridge Lower Secondary \u2192 Cambridge IGCSE \u2192 Cambridge A-Levels. Affordable fees: IGCSE from ~S$13,600/yr, A-Levels from ~S$18,600/yr. Languages available: English, Hindi, Tamil, Bengali, Tagalog, French, Chinese, Malay \u2014 making it a rare school that actively supports Indian language learners. Also offers preparatory courses for MOE local school admissions.'},
  {id:'dulwich-college',section:'international',name:'Dulwich College (Singapore)',type:'international',area:'west',curriculum:'ib',fee:'$$$',feeRange:'S$30k+/yr',ages:'2\u201318 (Early Years\u2013Year 13)',address:'71 Bukit Batok West Avenue 8, S658966',phone:'Check dulwich.org/singapore for admissions',est:2014,rating:4.4,website:'https://singapore.dulwich.org',websiteLabel:'dulwich.org/singapore',mapsQuery:'Dulwich+College+Singapore+71+Bukit+Batok+West+Avenue+8',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Bukit Batok EW (\u02dc1km)',color:'#009645'},{label:'Bukit Gombak NS (\u02dc1.5km)',color:'#d42e12'}],about:'<strong>About:</strong> Part of the global Dulwich College International group, with roots dating to London in 1619. The Singapore campus opened in 2014 on a spacious 8.7-hectare site in Bukit Batok. Full IB continuum: IB PYP (Ages 2\u201311), IB MYP (Ages 11\u201316) and IB Diploma (Ages 16\u201318). Renowned for strong performing arts \u2014 drama, music and dance \u2014 alongside top academic results. Annual fees approximately S$35,000\u2013S$52,000. Well-regarded by Indian expat families for its balanced approach to academics and co-curricular development.'},
  {id:'gess',section:'international',name:'German European School Singapore (GESS)',type:'international',area:'central',curriculum:'ib',fee:'$$$',feeRange:'S$30k+/yr',ages:'3\u201319 (Kindergarten\u2013Grade 13)',address:'72 Bukit Tinggi Road, S289760',phone:'Check gess.sg for admissions',est:1971,rating:4.3,website:'https://www.gess.sg',websiteLabel:'gess.sg',mapsQuery:'German+European+School+Singapore+72+Bukit+Tinggi+Road',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Clementi EW (\u02dc2km \u00b7 bus needed)',color:'#009645'},{label:'Dover EW (\u02dc1.5km)',color:'#009645'}],about:'<strong>About:</strong> One of Singapore\u2019s oldest and most established international schools, founded in 1971. Serves a diverse multilingual community across a 6-hectare campus. Unique in Singapore for offering both the IB Diploma and German Abitur pathways \u2014 ideal for families seeking a German or European curriculum. Three language sections: German, French and English streams. Over 1,200 students from 60+ nationalities. Annual fees approximately S$30,000\u2013S$50,000. Popular with European expat families and those valuing a multilingual, European educational philosophy.'},
  {id:'ofs',section:'international',name:'Overseas Family School (OFS)',type:'international',area:'east',curriculum:'ib cambridge',fee:'$$$',feeRange:'S$30k+/yr',ages:'2\u201318 (Pre-K1\u2013Grade 12)',address:'81 Pasir Ris Heights, S519292',phone:'Check ofs.edu.sg for admissions',est:1991,rating:4.4,website:'https://www.ofs.edu.sg',websiteLabel:'ofs.edu.sg',mapsQuery:'Overseas+Family+School+81+Pasir+Ris+Heights+S519292',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Pasir Ris MRT EW (\u02dc2km \u00b7 bus needed)',color:'#009645'}],about:'<strong>About:</strong> One of Singapore\u2019s most established international schools, serving overseas families since 1991. Massive 100,000 sqm Pasir Ris campus \u2014 Olympic 50m 10-lane pool, junior pool, 3 sports halls, full rugby/football field, 4 libraries (200,000+ collections), auditorium and black box theatre. Curriculum: IEYC (Pre-K1 to K2) \u2192 IPC (Grades 1\u20135) \u2192 IB MYP + IGCSE (Grades 6\u201310) \u2192 IB Diploma (Grades 11\u201312). Open entry \u2014 no entrance exams, no English required. Mother Tongue Program in 15 languages including Hindi. 98% IB pass rate. Annual fees: S$28,400\u2013S$44,800 (2025/26). 70+ nationalities on campus.'},
  {id:'owis-digital',section:'international',name:'OWIS Digital Campus (Punggol)',type:'international',area:'northeast',curriculum:'ib',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201316 (expanding to Grade 12)',address:'#01-02 Global Campus Village, 27 Punggol Field Walk, S828649',phone:'Check owis.org for contact',est:2024,rating:4.3,website:'https://owis.org/sg',websiteLabel:'owis.org',mapsQuery:'OWIS+Digital+Campus+27+Punggol+Field+Walk+S828649',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Coral Edge LRT PE3 (\u02dc400m nearest)',color:'#748477'},{label:'Punggol MRT (1.2km via LRT)',color:'#9900aa'}],about:'<strong>About:</strong> OWIS\u2019s newest state-of-the-art campus in the Punggol Digital District \u2014 purpose-built for 1,500 students. 20+ skills studios, 1,000-seat auditorium, cricket field, archery range, climbing walls, urban farm and robotics/VR facilities. Tech-forward campus next door to GIIS Smart Campus in Singapore\u2019s digital hub. Currently EC\u2013Grade 10, expanding to Grade 12. Kindness-led education philosophy. Same affordable fees as Nanyang campus.'},
  {id:'owis-nanyang',section:'international',name:'OWIS Nanyang Campus',type:'international',area:'west',curriculum:'ib',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201318 (EC1\u2013Grade 12)',address:'21 Jurong West Street 81, S649075',phone:'Check owis.org for contact',est:2018,rating:4.3,website:'https://owis.org/sg',websiteLabel:'owis.org',mapsQuery:'OWIS+Nanyang+21+Jurong+West+Street+81+S649075',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Pioneer MRT EW (1km)',color:'#009645'},{label:'Jurong East EW (\u02dc3km)',color:'#009645'}],about:'<strong>About:</strong> One of Singapore\u2019s most affordable IB schools. Annual fees from ~S$21,034 for primary \u2014 significantly less than most international schools charging S$40,000+. 3.2-hectare campus with nature kindergarten, large classrooms and specialist areas. 30% nationality cap ensures true diversity \u2014 70+ nationalities on campus. Optional bilingual programme (English + Mandarin) for Grades 3\u20135. IB 2025 average: 32, 100% pass rate. Very popular with the Indian expat community in Jurong/Clementi/Buona Vista area.'},
  {id:'owis-newton',section:'international',name:'OWIS Newton Campus',type:'international',area:'central',curriculum:'ib',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'3\u201311 (KG\u2013Grade 5)',address:'99 Bukit Timah Road, Alfa Centre, S229835',phone:'Check owis.org for contact',est:null,rating:null,website:'https://owis.org/sg',websiteLabel:'owis.org',mapsQuery:'99+Bukit+Timah+Road+Alfa+Centre+Singapore+229835',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Little India NE+DT (4 min walk)',color:'#9900aa'},{label:'Rochor DT (750m)',color:'#005ec4'}],about:'<strong>About:</strong> OWIS\u2019s newest and most centrally located campus, designed specifically for early childhood and primary school learners. Intimate, child-centred environment with smaller class sizes. IB PYP curriculum (inquiry-based). Located near Newton, Orchard and Bukit Timah \u2014 ideal for families based in central Singapore, Tanglin, or the CBD. Feeds naturally into OWIS Nanyang or Digital Campus for secondary. \u26a0\ufe0f <strong>Verify current grades and availability \u2014 this is a new campus.</strong>'},
  {id:'sota',section:'international',name:'School of the Arts Singapore (SOTA)',type:'international',area:'central',curriculum:'cambridge',fee:'$$',feeRange:'S$12\u201330k/yr',ages:'13\u201318 (Secondary 1\u2013Pre-University 2)',address:'1 Zubir Said Drive, S227968',phone:'+65 6338 9663',est:2008,rating:4.5,website:'https://www.sota.edu.sg',websiteLabel:'sota.edu.sg',mapsQuery:'School+of+the+Arts+Singapore+1+Zubir+Said+Drive',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Bras Basah CC (5 min walk)',color:'#748477'},{label:'Dhoby Ghaut NS+NE (8 min walk)',color:'#d42e12'}],about:'<strong>About:</strong> Singapore\u2019s first pre-tertiary arts school \u2014 a government-aided institution offering an integrated 6-year programme (Secondary 1 to Pre-University 2). Develops students with exceptional artistic ability alongside strong academic foundations. Disciplines: Dance, Music, Theatre, Visual Arts, Literary Arts and Digital Film. Curriculum: O-Level subjects (Secondary) followed by IB Diploma or A-Levels (Pre-University). Entry by audition and academic criteria \u2014 competitive admissions. Fees heavily subsidised for Singapore Citizens and PRs; International Students pay approximately S$19,500\u2013S$24,000/yr. Highly regarded in Singapore\u2019s Indian community for children with strong artistic talent.'},
  {id:'sas',section:'international',name:'Singapore American School (SAS)',type:'international',area:'north',curriculum:'ib',fee:'$$$',feeRange:'S$30k+/yr',ages:'3\u201318 (Pre-K\u2013Grade 12)',address:'40 Woodlands Street 41, S738547',phone:'Check sas.edu.sg for admissions',est:1956,rating:4.5,website:'https://www.sas.edu.sg',websiteLabel:'sas.edu.sg',mapsQuery:'Singapore+American+School+40+Woodlands+Street+41+S738547',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Marsiling NS (\u02dc1km)',color:'#d42e12'},{label:'Woodlands NS (\u02dc2km)',color:'#d42e12'}],about:'<strong>About:</strong> Singapore\u2019s largest American curriculum school and one of its oldest international schools, founded in 1956. Over 4,000 students from 50+ nationalities on a sprawling 35-hectare campus in Woodlands. American curriculum with AP courses alongside the IB Diploma programme. World-class facilities: 50m Olympic pool, 13 tennis courts, performing arts centre, robotics labs. Consistently ranks among the top international schools in Asia. Annual fees approximately S$40,000\u2013S$58,000 \u2014 among the highest in Singapore. Graduates are regularly admitted to top global universities including Ivy League, Oxbridge and NUS/NTU.'},
  {id:'perse-school',section:'international',name:'The Perse School Singapore',type:'international',area:'central',curriculum:'cambridge',fee:'$$$',feeRange:'S$30k+/yr',ages:'3\u201318 (Early Years\u2013Sixth Form)',address:'58 Chestnut Drive, S679301',phone:'Check perse.sg for admissions',est:2021,rating:null,website:'https://www.perse.sg',websiteLabel:'perse.sg',mapsQuery:'Perse+School+Singapore+58+Chestnut+Drive',extraBtn:null,isChain:false,chainNote:null,mrt:[{label:'Choa Chu Kang NS/BP (\u02dc2km \u00b7 bus needed)',color:'#d42e12'},{label:'Bukit Panjang DT/BP (\u02dc2km)',color:'#005ec4'}],about:'<strong>About:</strong> The Singapore campus of The Perse School, one of the UK\u2019s leading independent schools founded in Cambridge in 1615. Located at 58 Chestnut Drive in the Bukit Panjang/Choa Chu Kang area. Offers a British-inspired curriculum with Cambridge IGCSE and A-Levels. Known for academic excellence, critical thinking and an intellectually stimulating environment. Co-educational international community. \u26a0\ufe0f <strong>This is a relatively new Singapore campus \u2014 verify current year groups offered and fee schedule directly at perse.sg.</strong>'},
  // ── LANGUAGE & CULTURAL SCHOOLS ─────────────────────────
  {id:'dav',section:'language',name:'DAV Hindi School Singapore',type:'language',area:'multiple',curriculum:'language',fee:'$',feeRange:'Under S$12k/yr',ages:'KG1 to A-Level (all ages)',address:'HQ: 113 Syed Alwi Road, S207681 (Little India) \u00b7 9 centres + 40+ partner schools',phone:'+65 6294 1358',est:1957,rating:4.6,website:'https://davschool.edu.sg',websiteLabel:'davschool.edu.sg',mapsQuery:'DAV+Hindi+School+113+Syed+Alwi+Road+Singapore',extraBtn:{label:'&#128205; Find Nearest Centre',url:'https://davschool.edu.sg/centres-schools/',cls:'btn-green'},isChain:true,chainNote:'Saturday Hindi classes at 9 dedicated centres + weekday ISPP at 40+ MOE schools island-wide \u00b7 Check website for your nearest centre',mrt:[{label:'Farrer Park NE (HQ \u00b7 0.4km)',color:'#9900aa'},{label:'Little India NE (HQ \u00b7 0.6km)',color:'#9900aa'}],about:'<strong>About:</strong> Singapore\u2019s largest and oldest Hindi language institution \u2014 established in 1957 and serving 3,600+ learners across 9 centres and 40+ partner schools. The go-to institution for Hindi as a Mother Tongue (Non-Tamil Indian Language / NTIL) recognised by Singapore MOE. Offers Hindi classes from Kindergarten 1 right through to GCE A-Level \u2014 including the PSLE, O-Level and A-Level Hindi examinations. Two programme tracks: <strong>NTIL (examinable)</strong> for students taking Hindi as their official Mother Tongue subject in MOE schools; and <strong>Non-NTIL (non-examinable)</strong> for those learning Hindi out of cultural interest. <strong>Essential for Indian families with children in local MOE schools who wish to offer Hindi as their Mother Tongue language.</strong>'}
];

var SECTIONS = [
  {id:'sec-preschool',     key:'preschool',     title:'Preschools \u0026 Kindergartens'},
  {id:'sec-k12',           key:'k12',           title:'Indian International Schools (K-12)'},
  {id:'sec-international', key:'international', title:'Other International Schools \u2014 Popular with Indian Families'},
  {id:'sec-language',      key:'language',      title:'Hindi Language \u0026 Cultural Schools'}
];
var TYPE_LABEL  = {preschool:'\uD83C\uDF93 Preschool',k12:'\uD83C\uDFEB Indian K-12',international:'\uD83C\uDF0D International',language:'\uD83D\uDCDA Hindi School'};
var TYPE_CHIP   = {preschool:'chip-preschool',k12:'chip-k12',international:'chip-international',language:'chip-language'};
var CURR_LABEL  = {cbse:'CBSE',icse:'ICSE/ISC',ib:'IB',cambridge:'Cambridge',moe:'MOE-aligned',montessori:'Montessori',canadian:'\uD83C\uDF41 Canadian',language:'Hindi',proprietary:'Proprietary'};
var FEE_MAP     = {'$':12000,'$$':30000,'$$$':55000};
var FEE_RANGE_LABEL = {'$':'Under S$12k/yr','$$':'S$12\u201330k/yr','$$$':'S$30k+/yr'};
var FEE_CLASS   = {'$':'fee-1','$$':'fee-2','$$$':'fee-3'};

function renderCard(s){
  var mrtHtml='';
  if(s.mrt&&s.mrt.length) mrtHtml='<div class="mrt-row">'+s.mrt.map(function(m){return '<span class="mrt-chip"><span class="mrt-dot" style="background:'+m.color+'"></span>'+m.label+'</span>';}).join('')+'</div>';
  var firstCurr=s.curriculum.split(' ')[0];
  var currLabel=CURR_LABEL[firstCurr]||firstCurr;
  var currChip=(firstCurr&&firstCurr!=='language')?'<span class="chip chip-curr">'+currLabel+'</span>':'';
  var chainHtml=s.chainNote?'<div class="chain-note">\uD83D\uDCCD <span>'+s.chainNote+'</span></div>':'';
  var phoneHtml=s.phone?'<div class="card-phone">\uD83D\uDCDE '+s.phone+'</div>':'';
  var ratingHtml=s.rating?'<span class="card-rating">\u2605 '+s.rating+'</span>':'';
  var estHtml=s.est?'<span class="chip chip-age">Est. '+s.est+'</span>':'';
  var extraBtnHtml=s.extraBtn?'<a href="'+s.extraBtn.url+'" target="_blank" class="'+s.extraBtn.cls+'" onclick="event.stopPropagation()">'+s.extraBtn.label+'</a>':'';
  return '<div class="school-card"'+
    ' data-type="'+s.type+'"'+
    ' data-area="'+s.area+'"'+
    ' data-curriculum="'+s.curriculum+'"'+
    ' data-fee="'+s.fee+'"'+
    '>'+
    '<div class="card-top">'+
      '<div class="name-row">'+
        '<span class="card-name">'+s.name+'</span>'+
        ratingHtml+
        '<span class="fee-badge '+FEE_CLASS[s.fee]+'">'+FEE_RANGE_LABEL[s.fee]+'</span>'+
      '</div>'+
      '<div class="card-address">\uD83D\uDCCD '+s.address+'</div>'+
      phoneHtml+
      mrtHtml+
      '<div class="chips-row">'+
        '<span class="chip '+TYPE_CHIP[s.type]+'">'+TYPE_LABEL[s.type]+'</span>'+
        currChip+
        '<span class="chip chip-age">\uD83D\uDC64 '+s.ages+'</span>'+
        estHtml+
      '</div>'+
      chainHtml+
    '</div>'+
    '<div class="about-bar"'+
      ' role="button" tabindex="0"'+
      ' aria-expanded="false"'+
      ' aria-controls="about-'+s.id+'"'+
      ' onclick="toggleAbout(\''+s.id+'\')"'+
      ' onkeydown="if(event.key===\'Enter\'||event.key===\' \')toggleAbout(\''+s.id+'\')">' +
      '<span class="about-bar-left"><span class="about-dot"></span><span id="label-'+s.id+'">About this school</span></span>'+
      '<span class="about-chevron"><svg viewBox="0 0 14 14" fill="none"><path d="M3 5L7 9L11 5" stroke="#C87030" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>'+
    '</div>'+
    '<div class="about-body" id="about-'+s.id+'">'+
      '<div class="about-body-inner">'+
        '<div class="about-text">'+s.about+'</div>'+
      '</div>'+
    '</div>'+
    '<div class="card-actions">'+
      '<a href="'+s.website+'" target="_blank" class="btn-primary" onclick="event.stopPropagation()">\uD83C\uDF10 Visit Website</a>'+
      '<a href="https://maps.google.com/?q='+s.mapsQuery+'" target="_blank" class="btn-secondary" onclick="event.stopPropagation()">\uD83D\uDDFA Find on Maps</a>'+
      extraBtnHtml+
    '</div>'+
  '</div>';
}

function renderAllCards(){
  var container=document.getElementById('schools-container');
  var html='';
  SECTIONS.forEach(function(sec){
    var cards=SCHOOLS.filter(function(s){return s.section===sec.key;});
    if(!cards.length) return;
    html+='<div class="school-section" id="'+sec.id+'"><div class="section-title">'+sec.title+'</div>';
    cards.forEach(function(s){html+=renderCard(s);});
    html+='</div>';
  });
  container.innerHTML=html;
  document.getElementById('totalCount').textContent=SCHOOLS.length;
  var curriculum=new Set();
  SCHOOLS.forEach(function(s){s.curriculum.split(' ').forEach(function(c){if(c&&c!=='proprietary') curriculum.add(c);});});
  document.getElementById('curriculumCount').textContent=curriculum.size;
  document.getElementById('visibleCount').textContent=SCHOOLS.length+' shown';
}

function toggleAbout(id){
  var aboutBody=document.getElementById('about-'+id);
  if(!aboutBody) return;
  var cardEl=aboutBody.closest('.school-card');
  var bar=cardEl.querySelector('.about-bar');
  var label=document.getElementById('label-'+id);
  var isOpen=cardEl.classList.contains('is-open');
  cardEl.classList.toggle('is-open',!isOpen);
  aboutBody.classList.toggle('open',!isOpen);
  bar.setAttribute('aria-expanded',String(!isOpen));
  label.textContent=isOpen?'About this school':'Hide details';
}

var activeType='all', activeArea='all', activeCurriculum='all', maxFee=55000;
function getCardMaxFee(card){return FEE_MAP[card.dataset.fee]||55000;}

function applyAllFilters(){
  var q=(document.getElementById('searchInput').value||'').toLowerCase().trim();
  var cards=document.querySelectorAll('.school-card');
  var shown=0;
  cards.forEach(function(card){
    var typeOk=activeType==='all'||card.dataset.type===activeType;
    var areaOk=activeArea==='all'||card.dataset.area===activeArea;
    var currOk=activeCurriculum==='all'||(card.dataset.curriculum||'').indexOf(activeCurriculum)!==-1;
    var feeOk=getCardMaxFee(card)<=maxFee;
    var srchOk=!q||card.innerText.toLowerCase().indexOf(q)!==-1;
    var vis=typeOk&&areaOk&&currOk&&feeOk&&srchOk;
    card.style.display=vis?'':'none';
    if(vis) shown++;
  });
  document.getElementById('visibleCount').textContent=shown+' shown';
  document.getElementById('noResults').style.display=shown===0?'flex':'none';
  document.querySelectorAll('.school-section').forEach(function(sec){
    var any=Array.from(sec.querySelectorAll('.school-card')).some(function(c){return c.style.display!=='none';});
    sec.style.display=any?'':'none';
  });
  renderActivePills();
}

var LABEL_MAP={
  type:{preschool:'Preschool & KG',k12:'Indian K-12',international:'Other International',language:'Hindi Language'},
  area:{north:'North',northeast:'North-East',east:'East',west:'West',central:'Central',multiple:'Multiple / Island-wide'},
  curriculum:{cbse:'CBSE',icse:'ICSE / ISC',ib:'IB',cambridge:'Cambridge',moe:'MOE-aligned',montessori:'Montessori',canadian:'Canadian'}
};

function renderActivePills(){
  var c=document.getElementById('activeFilters'); c.innerHTML='';
  function pill(lbl,fn){var p=document.createElement('span');p.className='active-pill';var x=document.createElement('span');x.className='pill-x';x.innerHTML='&#10005;';x.onclick=fn;p.appendChild(document.createTextNode(lbl+' '));p.appendChild(x);c.appendChild(p);}
  if(activeType!=='all') pill(LABEL_MAP.type[activeType]||activeType,function(){setType('all',document.querySelector('[data-type="all"]'));});
  if(activeArea!=='all') pill(LABEL_MAP.area[activeArea]||activeArea,function(){setArea('all',document.querySelector('[data-area="all"]'));});
  if(activeCurriculum!=='all') pill(LABEL_MAP.curriculum[activeCurriculum]||activeCurriculum,function(){setCurriculum('all',document.querySelector('[data-curriculum="all"]'));});
  if(maxFee<55000) pill('Under S$'+(maxFee/1000)+'k/yr',function(){applyFeeFilter(55000);document.getElementById('feeSlider').value=55000;});
}

function setType(val,btn){activeType=val;document.querySelectorAll('[data-type]').forEach(function(b){b.classList.remove('active');});if(btn) btn.classList.add('active');applyAllFilters();}
function setArea(val,btn){activeArea=val;document.querySelectorAll('[data-area]').forEach(function(b){b.classList.remove('active');});if(btn) btn.classList.add('active');applyAllFilters();}
function setCurriculum(val,btn){activeCurriculum=val;document.querySelectorAll('[data-curriculum]').forEach(function(b){b.classList.remove('active');});if(btn) btn.classList.add('active');applyAllFilters();}
function applyFeeFilter(val){maxFee=parseInt(val);document.getElementById('feeLabel').textContent=maxFee>=55000?'Any fee':'Under S$'+(maxFee/1000)+'k/yr';applyAllFilters();}
function resetAllFilters(){
  activeType='all';activeArea='all';activeCurriculum='all';maxFee=55000;
  document.querySelectorAll('[data-type],[data-area],[data-curriculum]').forEach(function(b){b.classList.remove('active');});
  document.querySelectorAll('[data-type="all"],[data-area="all"],[data-curriculum="all"]').forEach(function(b){b.classList.add('active');});
  document.getElementById('feeSlider').value=55000;
  document.getElementById('feeLabel').textContent='Any fee';
  document.getElementById('searchInput').value='';
  document.getElementById('searchClear').classList.remove('visible');
  applyAllFilters();
}
function applySearch(){document.getElementById('searchClear').classList.toggle('visible',document.getElementById('searchInput').value.length>0);applyAllFilters();}
function clearSearch(){document.getElementById('searchInput').value='';document.getElementById('searchClear').classList.remove('visible');applyAllFilters();}

window.addEventListener('scroll',function(){var b=document.getElementById('backToTop');if(b) b.classList.toggle('visible',window.scrollY>400);});

window.setType=setType; window.setArea=setArea; window.setCurriculum=setCurriculum;
window.applyFeeFilter=applyFeeFilter; window.applySearch=applySearch;
window.clearSearch=clearSearch; window.resetAllFilters=resetAllFilters;
window.toggleAbout=toggleAbout;

renderAllCards();
</script>
PAGE_SCRIPTS;

$siteRoot = dirname(__DIR__);
require $siteRoot . '/includes/header.php';
?>
<main id="main-content">

<div class="page-body">
  <aside class="filter-sidebar" aria-label="Filter schools">
    <h3>Filter <button class="filter-reset" onclick="resetAllFilters()" aria-label="Reset all filters">Reset all</button></h3>
    <div class="filter-group">
      <span class="filter-group-label">Level</span>
      <button class="filter-chip active" data-type="all"           onclick="setType('all',this)">All Schools</button>
      <button class="filter-chip"        data-type="preschool"     onclick="setType('preschool',this)">&#127793; Preschool &amp; KG</button>
      <button class="filter-chip"        data-type="k12"           onclick="setType('k12',this)">&#127979; Indian International K-12</button>
      <button class="filter-chip"        data-type="international" onclick="setType('international',this)">&#127758; Other International</button>
      <button class="filter-chip"        data-type="language"      onclick="setType('language',this)">&#127366; Hindi Language School</button>
    </div>
    <hr class="filter-divider">
    <div class="filter-group">
      <span class="filter-group-label">Curriculum</span>
      <button class="filter-chip active" data-curriculum="all"        onclick="setCurriculum('all',this)">All Curricula</button>
      <button class="filter-chip"        data-curriculum="cbse"       onclick="setCurriculum('cbse',this)">CBSE</button>
      <button class="filter-chip"        data-curriculum="icse"       onclick="setCurriculum('icse',this)">ICSE / ISC</button>
      <button class="filter-chip"        data-curriculum="ib"         onclick="setCurriculum('ib',this)">IB (PYP / DP)</button>
      <button class="filter-chip"        data-curriculum="cambridge"  onclick="setCurriculum('cambridge',this)">Cambridge / IGCSE</button>
      <button class="filter-chip"        data-curriculum="moe"        onclick="setCurriculum('moe',this)">MOE-aligned / Local</button>
      <button class="filter-chip"        data-curriculum="montessori" onclick="setCurriculum('montessori',this)">Montessori</button>
      <button class="filter-chip"        data-curriculum="canadian"   onclick="setCurriculum('canadian',this)">Canadian / Bilingual</button>
    </div>
    <hr class="filter-divider">
    <div class="filter-group">
      <span class="filter-group-label">Region</span>
      <button class="filter-chip active" data-area="all"       onclick="setArea('all',this)">All Areas</button>
      <button class="filter-chip"        data-area="north"     onclick="setArea('north',this)">&#128205; North</button>
      <button class="filter-chip"        data-area="northeast" onclick="setArea('northeast',this)">&#128205; North-East</button>
      <button class="filter-chip"        data-area="east"      onclick="setArea('east',this)">&#128205; East</button>
      <button class="filter-chip"        data-area="west"      onclick="setArea('west',this)">&#128205; West</button>
      <button class="filter-chip"        data-area="central"   onclick="setArea('central',this)">&#128205; Central</button>
      <button class="filter-chip"        data-area="multiple"  onclick="setArea('multiple',this)">&#128205; Multiple / Island-wide</button>
    </div>
    <hr class="filter-divider">
    <div class="filter-group">
      <span class="filter-group-label">Max Annual Fee</span>
      <div class="fee-slider-wrap">
        <div class="fee-slider-labels"><span>S$5k</span><span>S$55k</span></div>
        <input type="range" class="fee-slider" id="feeSlider" min="5000" max="55000" step="1000" value="55000" oninput="applyFeeFilter(this.value)">
        <div class="fee-slider-current" id="feeLabel">Any fee</div>
      </div>
    </div>
  </aside>

  <div class="main-content">
    <h2 style="font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:600;margin-bottom:12px;">
      Schools <span class="count-badge" id="visibleCount">19 shown</span>
    </h2>
    <div class="active-filters" id="activeFilters"></div>
    <div class="search-bar">
      <div class="search-wrap">
        <span class="search-icon">&#128269;</span>
        <input type="text" id="searchInput" placeholder="Search school name, curriculum, MRT…" oninput="applySearch()" autocomplete="off" aria-label="Search schools">
        <button class="search-clear" id="searchClear" onclick="clearSearch()" aria-label="Clear search">&#10005;</button>
      </div>
    </div>
    <div class="fee-key">
      <span class="fee-key-label">Annual fee guide:</span>
      <span><strong>$</strong> = Under S$12k/yr</span>
      <span><strong>$$</strong> = S$12k&#8211;S$30k/yr</span>
      <span><strong>$$$</strong> = S$30k+/yr</span>
    </div>
    <div class="how-to-use">
      <div class="how-to-use__title">&#128218; How to use this guide safely</div>
      <div class="how-to-use__body">
        <p>Use this as a <strong>high-level shortlist tool</strong> — school names, approximate locations, curricula types and broad affordability tiers are reliable enough to help you narrow your options.</p>
        <p>Before any application, fee payment or visa/immigration paperwork, always verify directly with the school:</p>
        <ul>
          <li>Latest <strong>address, phone and email</strong> — use the website link on each card</li>
          <li>Exact <strong>curricula and grade levels</strong> currently offered at that specific campus</li>
          <li>Current <strong>tuition, registration and miscellaneous fees</strong> for your child's year level</li>
        </ul>
        <p class="how-to-use__note">&#9888;&#65039; School details change without notice. This guide was last updated March 2026 and is for general guidance only. IndianInSingapore.com is not affiliated with any school listed.</p>
      </div>
    </div>
    <div class="no-results" id="noResults" role="status" aria-live="polite">
      <div class="emoji">&#128269;</div>
      <p>No schools match your filters. Try adjusting the type, area or curriculum.</p>
    </div>
    <div id="schools-container"></div>
  </div>
</div>

<!-- Curriculum Comparison -->
<div id="curriculum-comparison" style="max-width:1100px;margin:0 auto;padding:0 20px 32px;">
  <div style="background:#F5F0E8;border-radius:12px;padding:20px 24px;">
    <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;margin-bottom:12px;">&#128218; Quick Curriculum Comparison</div>
    <div style="font-size:13px;color:#5A5A5A;line-height:1.8;">
      <strong>CBSE</strong> — Best if you plan to return to India. Widely accepted across Indian universities and internationally. Available at GIIS, NPS and Yuvabharathi.<br>
      <strong>IB</strong> — Excellent for university admissions globally (UK, US, Europe, NUS/NTU). Inquiry-based, rigorous. Available at GIIS, NPS, OWIS, OFS.<br>
      <strong>Cambridge IGCSE / A-Level</strong> — British-system qualifications, widely recognised globally. Good transition to UK universities. Available at GIIS, NPS, DPS, OWIS, GIG, Dimensions.<br>
      <strong>ICSE / ISC</strong> — Indian board similar to CBSE, slightly more extensive syllabus. Good for return-to-India families. Only available at DPS in Singapore.<br>
      <strong>Canadian</strong> (Maple Bear) — Bilingual English-Mandarin, play-based, preschool level only. Strong school-readiness outcomes.<br>
      <strong>Hindi Language (DAV)</strong> — Not a full curriculum — a supplementary Hindi language programme for KG to A-Level. Essential for families in MOE local schools who want Hindi as Mother Tongue (NTIL).
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════
     JOIN COMMUNITY SECTION
════════════════════════════════════════════════════ -->
<?php require $siteRoot . '/includes/footer.php'; ?>