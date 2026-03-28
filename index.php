<?php
$pageTitle = 'Indian in Singapore | Restaurants, Groceries, Housing &amp; Schools Guide';
$metaDescription = 'Your guide to Indian life in Singapore. Pure veg restaurants, Indian grocery stores, housing guide, schools, relocation tips and community resources  -  all free, community curated.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<link rel="canonical" href="https://www.indianinsingapore.com/">
<meta name="keywords" content="Indian restaurants Singapore, pure veg Singapore, Indian grocery Singapore, house hunting Singapore Indians, HDB rent Singapore, Indian community Singapore, Indians in Singapore, relocation guide Singapore">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Indian in Singapore – Settle, Flavours, Family &amp; Community Guides">
<meta property="og:description" content="Food, housing, schools, groceries and everything an Indian needs in Singapore. Curated by the community, for the community.">
<meta property="og:image" content="https://www.indianinsingapore.com/assets/og-dark-homepage.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="IndianInSingapore.com - Your Indian community guide to Singapore">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Indian in Singapore – Settle, Flavours, Family &amp; Community Guides">
<meta name="twitter:description" content="Food, housing, schools, groceries and everything an Indian needs in Singapore.">
<meta name="twitter:image" content="https://www.indianinsingapore.com/assets/og-dark-homepage.png">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "name": "Indian in Singapore",
      "url": "https://www.indianinsingapore.com/",
      "description": "Your complete guide to Indian life in Singapore  -  Settle, Flavours, Family and Community guides curated for the Indian community.",
      "inLanguage": "en-SG",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://www.indianinsingapore.com/restaurants/pure-veg-jain/?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@type": "Organization",
      "name": "Indian in Singapore",
      "url": "https://www.indianinsingapore.com/",
      "description": "Community-curated guides for the Indian community in Singapore.",
      "contactPoint": { "@type": "ContactPoint", "email": "hey@indianinsingapore.com", "contactType": "editorial" }
    },
    {
      "@type": "ItemList",
      "name": "Indian Community Guide Categories  -  Singapore",
      "url": "https://www.indianinsingapore.com/",
      "numberOfItems": 7,
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Settle  -  Relocation, Housing & Banking Guides for Indians in Singapore", "url": "https://www.indianinsingapore.com/relocation/" },
        { "@type": "ListItem", "position": 2, "name": "Flavours  -  Indian Restaurants & Grocery Stores in Singapore", "url": "https://www.indianinsingapore.com/restaurants/pure-veg-jain/" },
        { "@type": "ListItem", "position": 3, "name": "Family  -  Schools Guide for Indian Families in Singapore", "url": "https://www.indianinsingapore.com/schools/" },
        { "@type": "ListItem", "position": 4, "name": "Community  -  Indian Associations & Groups in Singapore", "url": "https://www.indianinsingapore.com/community/" }
      ]
    }
  ]
}
</script>
PAGE_HEAD_META;
$pageStyles = <<<'PAGE_STYLES'
<style>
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

  /* Category colours */
  --cat-settle:#2563EB; --cat-settle-light:#EFF6FF; --cat-settle-border:#BFDBFE;
  --cat-flavours:#E8650A; --cat-flavours-light:#FFF3EA; --cat-flavours-border:#FFD4A8;
  --cat-family:#1E7E34; --cat-family-light:#E8F5EC; --cat-family-border:#BBE0C5;
  --cat-community:#9333EA; --cat-community-light:#F5F3FF; --cat-community-border:#DDD6FE;
}

html { scroll-behavior: smooth; }
body { font-family:'Outfit',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; display:flex; flex-direction:column; line-height:1.6; -webkit-font-smoothing:antialiased; }
img { max-width:100%; display:block; }

/* ─── TRICOLOR STRIPE ─────────────────────────────── */
.top-stripe { height:4px; background:linear-gradient(90deg,#FF9933 0%,#FF9933 33.33%,#FFFFFF 33.33%,#FFFFFF 66.66%,#138808 66.66%,#138808 100%); flex-shrink:0; }

/* ─── NAV ─────────────────────────────────────────── */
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
  .nav-dropdown { width:100%; }
  .nav-cat { width:100%; justify-content:space-between; padding:12px 14px; font-size:14px; border-radius:var(--radius-sm); border:1.5px solid var(--border-light); }
  .nav-cat:hover, .nav-dropdown.is-open .nav-cat { border-color:var(--saffron-mid); }
  .nav-dropdown-menu {
    display:none; position:static; transform:none; box-shadow:none;
    border:none; background:var(--bg); border-radius:var(--radius-sm);
    margin:4px 0 4px 16px; padding:4px;
  }
  .nav-dropdown.is-open .nav-dropdown-menu { display:flex; }
  .nav-dropdown-menu a { font-size:13px; padding:9px 12px; }
  .nav-dropdown-menu .menu-label { display:none; }
}

/* ─── TICKER ──────────────────────────────────────── */
.ticker-wrap { background:#0E0E18; height:44px; display:flex; align-items:stretch; overflow:hidden; border-bottom:1px solid rgba(255,255,255,0.07); position:relative; z-index:199; }
.ticker-label { display:flex; align-items:center; gap:8px; background:var(--saffron); color:var(--white); font-size:9px; font-weight:800; letter-spacing:2.2px; text-transform:uppercase; padding:0 20px; flex-shrink:0; white-space:nowrap; clip-path:polygon(0 0,calc(100% - 10px) 0,100% 50%,calc(100% - 10px) 100%,0 100%); padding-right:28px; }
.ticker-label-dot { width:6px; height:6px; background:rgba(255,255,255,0.9); border-radius:50%; animation:pulseDot 2s ease-in-out infinite; flex-shrink:0; }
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

/* ─── LAYOUT ──────────────────────────────────────── */
.container { max-width:1140px; margin:0 auto; padding:0 24px; }
.section-eyebrow { display:block; font-size:10.5px; font-weight:700; letter-spacing:2.2px; text-transform:uppercase; color:var(--saffron); margin-bottom:10px; }
.section-title { font-family:'Cormorant Garamond',serif; font-size:clamp(30px,4vw,44px); font-weight:700; color:var(--text); line-height:1.12; letter-spacing:-0.02em; }
.section-sub { font-size:15px; color:var(--text-light); margin-top:10px; line-height:1.65; max-width:480px; }
.btn { display:inline-flex; align-items:center; gap:8px; font-family:'Outfit',sans-serif; font-size:14px; font-weight:600; padding:13px 28px; border-radius:var(--radius-sm); text-decoration:none; transition:background 0.2s,color 0.2s,transform 0.2s,box-shadow 0.2s,border-color 0.2s; cursor:pointer; border:1.5px solid transparent; white-space:nowrap; }
.btn:focus-visible { outline:3px solid var(--saffron); outline-offset:3px; }
.btn--primary { background:var(--saffron); color:var(--white); border-color:var(--saffron); box-shadow:0 4px 16px rgba(232,101,10,0.28); }
.btn--primary:hover { background:var(--saffron-dark); border-color:var(--saffron-dark); transform:translateY(-1px); box-shadow:0 7px 22px rgba(232,101,10,0.36); }
.btn--secondary { background:transparent; color:var(--text-mid); border-color:var(--border); }
.btn--secondary:hover { background:var(--saffron-light); color:var(--saffron); border-color:var(--saffron-mid); }

/* ─── HERO ────────────────────────────────────────── */
.hero { padding:68px 24px 60px; text-align:center; position:relative; overflow:hidden; }
.hero::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse 80% 55% at 50% -5%,rgba(232,101,10,0.11) 0%,transparent 60%),radial-gradient(ellipse 45% 35% at 85% 85%,rgba(0,124,124,0.08) 0%,transparent 55%),url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='22' cy='22' r='1.5' fill='%23E8650A' fill-opacity='0.055'/%3E%3C/svg%3E"); pointer-events:none; z-index:0; }
.hero-inner { position:relative; z-index:1; max-width:680px; margin:0 auto; }
.hero-inner > * { animation:fadeSlideUp 0.65s cubic-bezier(0.22,1,0.36,1) both; }
.hero-inner > *:nth-child(1){animation-delay:0.05s;} .hero-inner > *:nth-child(2){animation-delay:0.15s;} .hero-inner > *:nth-child(3){animation-delay:0.25s;} .hero-inner > *:nth-child(4){animation-delay:0.38s;} .hero-inner > *:nth-child(5){animation-delay:0.50s;}
@keyframes fadeSlideUp { from{opacity:0;transform:translateY(22px);}to{opacity:1;transform:translateY(0);} }
.live-badge { display:inline-flex; align-items:center; gap:8px; font-size:10.5px; font-weight:600; letter-spacing:1.8px; text-transform:uppercase; color:var(--green); background:var(--green-light); border:1px solid #BBE0C5; border-radius:30px; padding:5px 16px; margin-bottom:26px; }
.live-dot { width:7px; height:7px; background:var(--green); border-radius:50%; flex-shrink:0; animation:pulseDot 2s ease-in-out infinite; }
@keyframes pulseDot { 0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.35;transform:scale(0.75);} }
.hero-h1 { font-family:'Cormorant Garamond',serif; font-size:clamp(40px,7.5vw,70px); font-weight:700; line-height:1.07; letter-spacing:-0.025em; color:var(--text); margin-bottom:20px; }
.hero-h1 .c-saffron { color:var(--saffron); } .hero-h1 .c-teal { color:var(--teal); }
.hero-tagline { font-size:clamp(14.5px,2.4vw,17px); color:var(--text-light); line-height:1.75; max-width:510px; margin:0 auto 34px; }
.hero-stats { display:inline-flex; align-items:stretch; border:1.5px solid var(--border); border-radius:var(--radius-md); background:var(--white); overflow:hidden; margin-bottom:36px; box-shadow:var(--shadow-sm); }
.stat-pill { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:14px 24px; border-right:1.5px solid var(--border); }
.stat-pill:last-child { border-right:none; }
.stat-num { font-family:'Cormorant Garamond',serif; font-size:28px; font-weight:700; color:var(--saffron); line-height:1; margin-bottom:3px; }
.stat-lbl { font-size:10.5px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.7px; white-space:nowrap; }
@media(max-width:400px){ .hero-stats{flex-wrap:wrap;} .stat-pill{padding:10px 16px;border-right-color:transparent;border-bottom:1.5px solid var(--border);flex:1 0 33%;} .stat-pill:nth-child(3){border-right:none;border-bottom:none;} .stat-num{font-size:24px;} }
.hero-ctas { display:flex; align-items:center; justify-content:center; gap:12px; flex-wrap:wrap; }


/* ─── GUIDES SECTION ──────────────────────────────── */
.guides-section { background:var(--bg); padding:72px 0 80px; }
.guides-header { margin-bottom:44px; }

/* Category card grid  -  asymmetric layout */
.cat-grid {
  display:grid;
  grid-template-columns:1fr;
  gap:20px;
}
@media(min-width:640px){
  .cat-grid { grid-template-columns:repeat(2,1fr); }
}
@media(min-width:900px){
  .cat-grid { grid-template-columns:repeat(3,1fr); }
  /* Settle spans 2 cols in row 1, Community spans 2 cols in row 2 */
  .cat-card--settle    { grid-column:1 / 3; }
  .cat-card--community { grid-column:2 / 4; }
}

/* ─── CATEGORY CARD ───────────────────────────────── */
.cat-card {
  background:var(--bg-card); border:1.5px solid var(--border);
  border-radius:var(--radius-lg); overflow:hidden;
  display:flex; flex-direction:column;
  box-shadow:var(--shadow-sm);
  transition:transform 0.25s cubic-bezier(0.22,1,0.36,1), box-shadow 0.25s, border-color 0.25s;
}
.cat-card:hover { transform:translateY(-4px); }
.cat-card:focus-within { outline:3px solid var(--saffron); outline-offset:3px; }

/* Card header */
.cat-card-header {
  padding:26px 28px 22px;
  border-bottom:1px solid var(--border-light);
  display:flex; align-items:flex-start; justify-content:space-between; gap:16px;
}
.cat-card-header-left { flex:1; }
.cat-badge {
  display:inline-flex; align-items:center; gap:5px;
  font-size:9.5px; font-weight:700; letter-spacing:1.6px;
  text-transform:uppercase; padding:3px 10px; border-radius:20px;
  margin-bottom:12px; width:fit-content;
}
.cat-card-name {
  font-family:'Cormorant Garamond',serif;
  font-size:clamp(26px,3.2vw,36px); font-weight:700;
  line-height:1.08; letter-spacing:-0.025em; color:var(--text);
}
.cat-card-tagline {
  font-size:13.5px; color:var(--text-light); line-height:1.65;
  margin-top:8px;
}
.cat-card-icon { font-size:46px; line-height:1; flex-shrink:0; margin-top:2px; }

/* Card body  -  sub-pages list */
.cat-card-body { padding:20px 20px 22px; flex:1; display:flex; flex-direction:column; gap:10px; }

/* Sub-page link row */
.cat-subpage {
  display:flex; align-items:center; gap:14px;
  padding:14px 16px; border-radius:var(--radius-sm);
  background:var(--bg); border:1.5px solid var(--border-light);
  text-decoration:none; color:var(--text);
  transition:background 0.18s, border-color 0.18s, transform 0.2s;
  position:relative;
}
.cat-subpage:hover { background:var(--white); transform:translateX(4px); }
.cat-subpage-icon { font-size:22px; line-height:1; flex-shrink:0; }
.cat-subpage-body { flex:1; min-width:0; }
.cat-subpage-title { font-size:13.5px; font-weight:600; color:var(--text); line-height:1.3; }
.cat-subpage-desc { font-size:11.5px; color:var(--muted); line-height:1.4; margin-top:2px; }
.cat-subpage-arrow { font-size:12px; font-weight:700; flex-shrink:0; opacity:0; transition:opacity 0.18s, transform 0.18s; }
.cat-subpage:hover .cat-subpage-arrow { opacity:1; transform:translateX(3px); }

/* Coming-soon sub-page */
.cat-subpage--soon { opacity:0.5; cursor:default; pointer-events:none; }
.cat-soon-badge {
  font-size:8.5px; font-weight:700; letter-spacing:0.8px; text-transform:uppercase;
  padding:2px 7px; border-radius:4px; flex-shrink:0;
  background:var(--amber-light); color:var(--amber);
}

/* ── SETTLE (blue) ── */
.cat-card--settle { --cat-accent:var(--cat-settle); --cat-accent-light:var(--cat-settle-light); }
.cat-card--settle .cat-card-header { background:linear-gradient(135deg,#EFF6FF 0%,#FFFFFF 65%); }
.cat-card--settle .cat-badge { background:var(--cat-settle-light); color:var(--cat-settle); }
.cat-card--settle:hover { box-shadow:0 14px 48px rgba(37,99,235,0.13); border-color:rgba(37,99,235,0.15); }
.cat-card--settle .cat-subpage:hover { border-color:var(--cat-settle); }
.cat-card--settle .cat-subpage-arrow { color:var(--cat-settle); }

/* ── FLAVOURS (saffron) ── */
.cat-card--flavours { --cat-accent:var(--cat-flavours); --cat-accent-light:var(--cat-flavours-light); }
.cat-card--flavours .cat-card-header { background:linear-gradient(135deg,#FFF8F2 0%,#FFFFFF 65%); }
.cat-card--flavours .cat-badge { background:var(--cat-flavours-light); color:var(--cat-flavours); }
.cat-card--flavours:hover { box-shadow:0 14px 48px rgba(232,101,10,0.13); border-color:rgba(232,101,10,0.15); }
.cat-card--flavours .cat-subpage:hover { border-color:var(--cat-flavours); }
.cat-card--flavours .cat-subpage-arrow { color:var(--cat-flavours); }

/* ── FAMILY (green) ── */
.cat-card--family { --cat-accent:var(--cat-family); --cat-accent-light:var(--cat-family-light); }
.cat-card--family .cat-card-header { background:linear-gradient(135deg,#F0FAF2 0%,#FFFFFF 65%); }
.cat-card--family .cat-badge { background:var(--cat-family-light); color:var(--cat-family); }
.cat-card--family:hover { box-shadow:0 14px 48px rgba(30,126,52,0.13); border-color:rgba(30,126,52,0.15); }
.cat-card--family .cat-subpage:hover { border-color:var(--cat-family); }
.cat-card--family .cat-subpage-arrow { color:var(--cat-family); }

/* ── COMMUNITY (purple) ── */
.cat-card--community { --cat-accent:var(--cat-community); --cat-accent-light:var(--cat-community-light); }
.cat-card--community .cat-card-header { background:linear-gradient(135deg,#FAF8FF 0%,#FFFFFF 65%); }
.cat-card--community .cat-badge { background:var(--cat-community-light); color:var(--cat-community); }
.cat-card--community:hover { box-shadow:0 14px 48px rgba(147,51,234,0.13); border-color:rgba(147,51,234,0.15); }
.cat-card--community .cat-subpage:hover { border-color:var(--cat-community); }
.cat-card--community .cat-subpage-arrow { color:var(--cat-community); }

/* ─── TRUST STRIP ─────────────────────────────────── */
.trust-strip { background:var(--charcoal); padding:56px 0; }
.trust-grid { display:grid; grid-template-columns:1fr; gap:36px; }
@media(min-width:600px){ .trust-grid{grid-template-columns:repeat(3,1fr);} }
.trust-item { display:flex; align-items:flex-start; gap:18px; }
.trust-icon { font-size:30px; line-height:1; flex-shrink:0; margin-top:2px; }
.trust-body h3 { font-family:'Outfit',sans-serif; font-size:15px; font-weight:700; color:var(--white); margin-bottom:7px; line-height:1.3; }
.trust-body p { font-size:13px; color:rgba(255,255,255,0.55); line-height:1.65; }

/* ─── TESTIMONIALS ────────────────────────────────── */
.testimonials-section { background:var(--white); padding:72px 0 80px; border-top:1px solid var(--border-light); }
.testimonials-grid { display:grid; grid-template-columns:1fr; gap:18px; margin-top:36px; }
@media(min-width:640px){ .testimonials-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:900px){ .testimonials-grid { grid-template-columns:repeat(3,1fr); } }
.testi-card {
  background:var(--bg); border:1.5px solid var(--border);
  border-radius:var(--radius-md); padding:26px 24px 22px;
  display:flex; flex-direction:column; gap:16px;
  position:relative; overflow:hidden;
  transition:transform 0.22s, box-shadow 0.22s;
}
.testi-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); }
.testi-card::before {
  content:'\201C'; position:absolute; top:-4px; left:16px;
  font-family:'Cormorant Garamond',serif; font-size:80px; font-weight:700;
  color:var(--saffron); opacity:0.12; line-height:1; pointer-events:none;
}
.testi-quote { font-size:14.5px; color:var(--text-mid); line-height:1.75; flex:1; font-style:italic; }
.testi-footer { display:flex; align-items:center; gap:12px; padding-top:14px; border-top:1px solid var(--border-light); }
.testi-avatar {
  width:40px; height:40px; border-radius:50%; flex-shrink:0;
  background:linear-gradient(135deg, var(--saffron-light), var(--saffron-mid));
  display:flex; align-items:center; justify-content:center;
  font-size:16px; font-weight:700; color:var(--saffron);
  font-family:'Cormorant Garamond',serif;
}
.testi-name { font-size:13px; font-weight:700; color:var(--text); line-height:1.3; }
.testi-tag {
  margin-left:auto; font-size:9px; font-weight:700; letter-spacing:0.8px;
  text-transform:uppercase; padding:3px 9px; border-radius:12px; flex-shrink:0;
}
.testi-tag--food     { background:var(--saffron-light); color:var(--saffron); }
.testi-tag--housing  { background:var(--amber-light); color:var(--amber); }
.testi-tag--community{ background:var(--cat-community-light); color:var(--cat-community); }
.testi-tag--settle   { background:var(--cat-settle-light); color:var(--cat-settle); }

/* ─── COMING SOON ─────────────────────────────────── */
.coming-soon { background:var(--bg); padding:72px 0 80px; }

/* ─── JOIN COMMUNITY CTA ─────────────────────────── */
.join-section {
  background:linear-gradient(135deg, #1A1A2E 0%, #2D2D42 50%, #1A1A2E 100%);
  padding:80px 0 88px; position:relative; overflow:hidden;
}
/* Decorative background pattern */
.join-section::before {
  content:''; position:absolute; inset:0;
  background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.8' fill='%23E8650A' fill-opacity='0.06'/%3E%3C/svg%3E");
  pointer-events:none;
}
.join-section::after {
  content:''; position:absolute; top:-120px; right:-100px;
  width:500px; height:500px; border-radius:50%;
  background:radial-gradient(circle, rgba(232,101,10,0.12) 0%, transparent 65%);
  pointer-events:none;
}
.join-inner {
  display:grid; grid-template-columns:1fr; gap:48px;
  position:relative; z-index:1;
}
@media(min-width:840px){ .join-inner { grid-template-columns:1fr 1fr; align-items:center; gap:64px; } }

/* Left copy */
.join-copy {}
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
.join-desc {
  font-size:15px; color:rgba(255,255,255,0.62);
  line-height:1.8; margin-bottom:28px; max-width:440px;
}
.join-perks { display:flex; flex-direction:column; gap:12px; }
.join-perk {
  display:flex; align-items:flex-start; gap:12px;
}
.join-perk-icon { font-size:18px; line-height:1; flex-shrink:0; margin-top:1px; }
.join-perk-text { font-size:13.5px; color:rgba(255,255,255,0.7); line-height:1.55; }
.join-perk-text strong { color:rgba(255,255,255,0.92); font-weight:600; }

/* Right form card */
.join-form-card {
  background:var(--white); border-radius:var(--radius-lg);
  padding:36px 32px 32px;
  box-shadow:0 24px 64px rgba(0,0,0,0.35), 0 4px 12px rgba(0,0,0,0.15);
}
.join-form-title {
  font-family:'Cormorant Garamond',serif;
  font-size:26px; font-weight:700; color:var(--text);
  letter-spacing:-0.02em; margin-bottom:6px;
}
.join-form-subtitle {
  font-size:13px; color:var(--text-light); line-height:1.55; margin-bottom:24px;
  padding-bottom:20px; border-bottom:1px solid var(--border-light);
}

/* Form fields */
.join-form { display:flex; flex-direction:column; gap:14px; }
.join-field { display:flex; flex-direction:column; gap:5px; }
.join-field-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
@media(max-width:480px){ .join-field-row { grid-template-columns:1fr; } }
.join-label {
  font-size:11.5px; font-weight:700; letter-spacing:0.5px;
  color:var(--text-mid); text-transform:uppercase;
}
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
.join-input:focus, .join-select:focus {
  border-color:var(--saffron); background:var(--white);
  box-shadow:0 0 0 3px rgba(232,101,10,0.1);
}
/* Phone input with country code selector */
.join-phone-wrap { position:relative; display:flex; }
.join-phone-code {
  padding:0 8px 0 10px; background:var(--border-light);
  border:1.5px solid var(--border); border-right:none;
  border-radius:var(--radius-sm) 0 0 var(--radius-sm);
  font-size:13px; font-weight:600; color:var(--text-mid);
  white-space:nowrap; flex-shrink:0; cursor:pointer;
  appearance:none; -webkit-appearance:none;
  font-family:'Outfit',sans-serif;
  outline:none; min-width:90px;
  transition:border-color 0.18s, background 0.18s;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23909090'/%3E%3C/svg%3E");
  background-repeat:no-repeat; background-position:right 8px center;
  padding-right:22px;
}
.join-phone-code:focus { border-color:var(--saffron); background-color:var(--white); }
.join-phone-wrap .join-input {
  border-radius:0 var(--radius-sm) var(--radius-sm) 0;
  border-left:none; flex:1; min-width:0;
}
.join-phone-wrap .join-input:focus { border-left:none; }
/* Select arrow */
.join-select-wrap { position:relative; }
.join-select-wrap::after {
  content:'▾'; position:absolute; right:13px; top:50%; transform:translateY(-50%);
  font-size:11px; color:var(--muted); pointer-events:none;
}
.join-select { padding-right:32px; cursor:pointer; }

/* Submit button */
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

.join-privacy {
  text-align:center; font-size:11.5px; color:var(--muted);
  line-height:1.5; margin-top:4px;
}

/* Success state */
.join-success {
  display:none; flex-direction:column; align-items:center;
  text-align:center; padding:20px 0 8px; gap:14px;
}
.join-success.is-visible { display:flex; }
.join-success-icon { font-size:48px; line-height:1; }
.join-success-title {
  font-family:'Cormorant Garamond',serif;
  font-size:26px; font-weight:700; color:var(--text); line-height:1.15;
}
.join-success-text { font-size:14px; color:var(--text-light); line-height:1.7; max-width:320px; }
.join-form-inner.is-hidden { display:none; }

/* ─── FOOTER ──────────────────────────────────────── */
.site-footer { background:#111118; color:rgba(255,255,255,0.65); padding:56px 0 32px; margin-top:auto; }
.footer-grid {
  display:grid; grid-template-columns:1fr;
  gap:40px; padding-bottom:44px;
  border-bottom:1px solid rgba(255,255,255,0.09); margin-bottom:28px;
}
@media(min-width:640px){ .footer-grid { grid-template-columns:repeat(2,1fr); } }
@media(min-width:960px){ .footer-grid { grid-template-columns:1.5fr 1fr 1fr 1fr 1fr; } }

/* Footer brand column */
.footer-brand {}
.footer-logo { display:flex; align-items:center; gap:9px; text-decoration:none; margin-bottom:14px; }
.footer-logo-flag { font-size:20px; }
.footer-logo-text { font-family:'Outfit',sans-serif; font-size:15px; font-weight:700; color:var(--white); }
.footer-logo-text em { font-style:normal; color:var(--saffron); }
.footer-brand-desc { font-size:13px; color:rgba(255,255,255,0.45); line-height:1.7; max-width:260px; }

/* Footer category columns */
.footer-col {}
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
.footer-made { display:flex; align-items:center; gap:6px; font-size:12px; color:rgba(255,255,255,0.28); }
/* ─── MODAL OVERLAY ──────────────────────────────── */
.modal-overlay {
  position:fixed; inset:0; z-index:1000;
  background:rgba(15,15,25,0.72); backdrop-filter:blur(4px); -webkit-backdrop-filter:blur(4px);
  display:flex; align-items:center; justify-content:center;
  padding:16px;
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

/* Saffron top bar */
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
  color:var(--text); line-height:1.12; letter-spacing:-0.02em;
  margin-bottom:8px;
}
.modal-h2 span { color:var(--saffron); }
.modal-desc { font-size:13.5px; color:var(--text-light); line-height:1.65; margin-bottom:20px; }

/* Modal reuses all .join-* form styles  -  no duplication needed */
.modal-dismiss {
  display:block; width:100%; text-align:center;
  font-size:12px; color:var(--muted); margin-top:10px;
  cursor:pointer; background:none; border:none;
  font-family:'Outfit',sans-serif; padding:4px;
  transition:color 0.18s;
}
.modal-dismiss:hover { color:var(--text-light); }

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
@media(max-width:780px){
  .nav-cta { display:none; } /* hidden on mobile  -  accessible via hamburger menu */
}
</style>
PAGE_STYLES;
$navActiveGroup = '';
$navCurrentItem = '';
$navShowFamilySoon = false;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
            <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Don't navigate Singapore alone  -  join a growing group of Indians who share guides, tips, leads and a WhatsApp group that actually helps.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px; color:rgba(255,255,255,0.45); line-height:1.75; margin-bottom:28px; font-style:italic;">
            Think of us as that well-connected friend who knows where to find the best Gujarati thali on a Sunday, which agent to trust for your HDB rental, and which school has the strongest Indian parent community.
          </p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox for confirmation  -  and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'homepage-inline';
$joinErrorHtml = '';
$footerContainerClass = 'container';
$footerBrandDescriptionHtml = <<<'FOOTER_BRAND_DESCRIPTION'
Community-curated guides for the Indian community in Singapore. From food to finance - your trusted companion in the Lion City.
FOOTER_BRAND_DESCRIPTION;
$footerBrandEmailHtml = <<<'FOOTER_BRAND_EMAIL'
<p style="margin-top:14px;"><a id="footerEmail" href="#" class="footer-col" style="font-size:13px; color:rgba(255,255,255,0.55); text-decoration:none;">✉️ hey&#64;indianinsingapore.com</a></p>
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
                'ariaLabel' => 'Childcare and activities guide  -  coming soon',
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
                'ariaLabel' => 'Temples and worship guide - coming soon',
                'current' => false,
            ],
        ],
    ],
];
$footerBottomTextHtml = <<<'FOOTER_BOTTOM_TEXT'
&copy; 2026 indianinsingapore.com &nbsp;·&nbsp; Curated with ❤️ for the Indian community in Singapore
FOOTER_BOTTOM_TEXT;
$footerBottomCalloutHtml = <<<'FOOTER_BOTTOM_CALLOUT'
<a href="mailto:hey@indianinsingapore.com?subject=Suggestion%20for%20IndianInSingapore.com" style="display:inline-flex;align-items:center;gap:6px;background:rgba(232,101,10,0.15);color:#FFB27A;border:1px solid rgba(232,101,10,0.35);border-radius:20px;padding:5px 14px;font-size:12px;font-weight:600;text-decoration:none;letter-spacing:0.2px;transition:background 0.18s,color 0.18s;" onmouseover="this.style.background='rgba(232,101,10,0.28)';this.style.color='#FFCFA0'" onmouseout="this.style.background='rgba(232,101,10,0.15)';this.style.color='#FFB27A'">💡 Have a suggestion, guide or tip to share with the community?</a>
FOOTER_BOTTOM_CALLOUT;
$mailLinkMap = [];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips  -  free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'homepage-modal';
$modalErrorHtml = '';
$pageScripts = <<<'PAGE_SCRIPTS'
<script defer>
(function(){
  var FINNHUB_KEY = 'xx';
  function fmt(n,dec){ if(n==null||isNaN(n)) return '--'; return Number(n).toLocaleString('en-SG',{minimumFractionDigits:dec,maximumFractionDigits:dec}); }
  function changeBadge(pct){ if(pct==null||isNaN(pct)) return ''; var cls=pct>0?'up':pct<0?'down':'flat',sign=pct>0?'▲':pct<0?'▼':'-'; return ' <span class="ticker-item__change ticker-item__change--'+cls+'">'+sign+' '+Math.abs(pct).toFixed(2)+'%</span>'; }
  function sep(){ return '<span class="ticker-sep" aria-hidden="true"></span>'; }
  function makeItem(tc,tt,label,val){ return '<span class="ticker-item" role="listitem"><span class="ticker-item__tag '+tc+'">'+tt+'</span><span class="ticker-item__label">'+label+'</span><span class="ticker-item__value">'+val+'</span></span>'+sep(); }
  function sf(url,ms){ ms=ms||8000; return new Promise(function(r){ var t=setTimeout(function(){ r(null); },ms); fetch(url).then(function(x){ return x.ok?x.json():null; }).then(function(d){ clearTimeout(t); r(d); }).catch(function(){ clearTimeout(t); r(null); }); }); }
  function cf(raw){ if(!raw) return null; var m={'Thundery Showers':'Thunderstorms','Heavy Thundery Showers':'Heavy Thunder','Heavy Thundery Showers with Gusty Winds':'Gusty Thunder','Light Rain':'Light Rain','Moderate Rain':'Moderate Rain','Heavy Rain':'Heavy Rain','Showers':'Showers','Passing Showers':'Passing Showers','Light Showers':'Light Showers','Partly Cloudy (Day)':'Partly Cloudy','Partly Cloudy (Night)':'Partly Cloudy','Cloudy':'Cloudy','Overcast':'Overcast','Fair (Day)':'Sunny','Fair (Night)':'Clear','Fair & Warm':'Sunny & Warm','Windy':'Windy','Hazy':'Hazy'}; return m[raw]||raw; }
  Promise.all([
    sf('https://open.er-api.com/v6/latest/SGD'),sf('https://api.gold-api.com/price/XAU'),
    sf('https://finnhub.io/api/v1/quote?symbol=%5EBSESN&token='+FINNHUB_KEY),
    sf('https://finnhub.io/api/v1/quote?symbol=%5ESTI&token='+FINNHUB_KEY),
    sf('https://api.data.gov.sg/v1/environment/2-hour-weather-forecast'),
    sf('https://api.data.gov.sg/v1/environment/air-temperature'),
    sf('https://api.data.gov.sg/v1/environment/psi')
  ]).then(function(res){
    var fx=res[0],gold=res[1],sensex=res[2],sti=res[3],weather=res[4],temp=res[5],psi=res[6],items=[];
    if(fx&&fx.rates&&fx.rates.INR) items.push(makeItem('tag--fx','FX','SGD / INR','₹'+fmt(fx.rates.INR,2)));
    if(fx&&fx.rates&&fx.rates.USD) items.push(makeItem('tag--fx','FX','SGD / USD','US$'+fmt(fx.rates.USD,4)));
    if(gold&&gold.price&&fx&&fx.rates&&fx.rates.USD){ var s=(gold.price/fx.rates.USD)/31.1035; items.push(makeItem('tag--gold','GOLD','22K / 24K per gram','S$'+fmt(s*0.916*1.05,2)+'  ·  S$'+fmt(s*1.05,2))); }
    if(sensex&&sensex.c&&sensex.c>0) items.push(makeItem('tag--index','INDEX','Sensex',fmt(sensex.c,0)+changeBadge(sensex.dp)));
    if(sti&&sti.c&&sti.c>0) items.push(makeItem('tag--index','INDEX','STI',fmt(sti.c,0)+changeBadge(sti.dp)));
    if(weather&&weather.items&&weather.items[0]&&weather.items[0].forecasts){ var f=weather.items[0].forecasts,sg=f.find(function(x){return x.area&&x.area.toLowerCase().indexOf('city')>-1;})||f[0],avgT=null; if(temp&&temp.items&&temp.items[0]&&temp.items[0].readings){ var rd=temp.items[0].readings; if(rd.length){ var sm=rd.reduce(function(a,r){return a+r.value;},0); avgT=sm/rd.length; } } if(sg&&sg.forecast){ var ft=cf(sg.forecast),ts=avgT!==null?fmt(avgT,1)+'°C':''; items.push(makeItem('tag--sky','WEATHER','Singapore',ts?ts+'  '+ft:ft)); } }
    if(psi&&psi.items&&psi.items[0]){ var r2=psi.items[0].readings,pv=r2&&r2.psi_twenty_four_hourly?r2.psi_twenty_four_hourly.national:null; if(pv!=null){ var pl=pv<=50?'Good':pv<=100?'Moderate':pv<=200?'Unhealthy':'Hazardous'; items.push(makeItem('tag--psi','AIR','PSI 24hr',pv+' · '+pl)); } }
    var html=items.filter(Boolean).join('');
    if(!html) html=makeItem('tag--fx','DATA','Market','Unavailable');
    var track=document.getElementById('tickerTrack'); if(track) track.innerHTML='<span role="list" style="display:inline-flex;align-items:center;height:44px;">'+html+html+'</span>';
  }).catch(function(e){ console.warn('Ticker:',e); });
}());
</script>
PAGE_SCRIPTS;

$siteRoot = __DIR__;
require $siteRoot . '/includes/header.php';
?>
<main id="main-content">

  <!-- ═══════════════════════════════════════════════════
       HERO
  ════════════════════════════════════════════════════ -->
  <section class="hero" aria-labelledby="hero-h1">
    <div class="hero-inner">
      <div class="live-badge" role="status" aria-live="polite">
        <span class="live-dot" aria-hidden="true"></span>
        New Guide Every Week
      </div>
      <h1 class="hero-h1" id="hero-h1">
        Your Complete Guide to<br>
        <span class="c-saffron">Indian Life</span> in<br>
        <span class="c-teal">Singapore</span>
      </h1>
      <p class="hero-tagline">
        Over 350,000 Indians call Singapore home - and this is their go-to guide. Free, verified and built by the community, for the community.
      </p>
      <div class="hero-stats" role="list" aria-label="Site highlights">
        <div class="stat-pill" role="listitem"><span class="stat-num">37+</span><span class="stat-lbl">Veg Restaurants</span></div>
        <div class="stat-pill" role="listitem"><span class="stat-num">7</span><span class="stat-lbl">Guides Live</span></div>
        <div class="stat-pill" role="listitem"><span class="stat-num">100%</span><span class="stat-lbl">Free to Use</span></div>
      </div>
      <div class="hero-ctas">
        <a class="btn btn--primary" href="#all-guides" aria-label="Explore all community guides for Indians in Singapore">Explore All Guides →</a>
        <a class="btn btn--secondary" href="#join-community" aria-label="Join the Indian in Singapore community">💬 Join the Community</a>
      </div>
    </div>
  </section>

  <!-- TRUST STRIP  -  moved above guides so trust is earned before ask -->
  <aside class="trust-strip" aria-label="Why trust our guides">
    <div class="container">
      <div class="trust-grid">
        <div class="trust-item">
          <span class="trust-icon" aria-hidden="true">🗺️</span>
          <div class="trust-body">
            <h3>Google Maps Verified</h3>
            <p>Every restaurant and store listing is manually cross-checked on Google Maps  -  hours, phone numbers and addresses confirmed before publishing.</p>
          </div>
        </div>
        <div class="trust-item">
          <span class="trust-icon" aria-hidden="true">🇸🇬</span>
          <div class="trust-body">
            <h3>Built for Singapore Indians</h3>
            <p>No generic content. Every guide is written specifically for the Indian community living in or relocating to Singapore.</p>
          </div>
        </div>
        <div class="trust-item">
          <span class="trust-icon" aria-hidden="true">🔄</span>
          <div class="trust-body">
            <h3>A New Guide Every Week</h3>
            <p>Fresh guides and verified listings published weekly. This is a living resource that grows with the community it serves.</p>
          </div>
        </div>
      </div>
    </div>
  </aside>

  <!-- ═══════════════════════════════════════════════════
       GUIDES  -  4 CATEGORY CARDS
  ════════════════════════════════════════════════════ -->
  <section class="guides-section" id="all-guides" aria-labelledby="guides-h2">
    <div class="container">
      <div class="guides-header">
        <span class="section-eyebrow">Community Guides</span>
        <h2 class="section-title" id="guides-h2">Four Categories.<br>Seven Guides. Every Answer.</h2>
        <p class="section-sub">Verified, current and free  -  every resource an Indian in Singapore actually needs, organised into four clear categories.</p>
      </div>

      <div class="cat-grid">

        <!-- ── SETTLE ── -->
        <article class="cat-card cat-card--settle" id="cat-settle" aria-labelledby="cat-settle-name">
          <div class="cat-card-header">
            <div class="cat-card-header-left">
              <span class="cat-badge">🏠 Settle in Singapore</span>
              <h3 class="cat-card-name" id="cat-settle-name">Settle</h3>
              <p class="cat-card-tagline">Everything you need to land, register, find a home and sort your finances  -  your complete relocation toolkit.</p>
            </div>
            <span class="cat-card-icon" aria-hidden="true">🏠</span>
          </div>
          <div class="cat-card-body">
            <a class="cat-subpage" href="/relocation/" aria-label="Relocation guide for Indians moving to Singapore">
              <span class="cat-subpage-icon" aria-hidden="true">✈️</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Relocation Guide</div>
                <div class="cat-subpage-desc">Your first 30 days  -  SIM cards, bank accounts, MRT passes &amp; registrations</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
            <a class="cat-subpage" href="/housing/" aria-label="House hunting guide for Indians in Singapore">
              <span class="cat-subpage-icon" aria-hidden="true">🏡</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Housing Guide</div>
                <div class="cat-subpage-desc">HDB vs condo, Diplomatic Clause, 28 key lease terms &amp; red flags explained</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
            <a class="cat-subpage" href="/banking/" aria-label="Finance and Banking guide for Indians in Singapore">
              <span class="cat-subpage-icon" aria-hidden="true">🏦</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Banking Guide</div>
                <div class="cat-subpage-desc">Best banks, remittance services, CPF basics &amp; tax guide</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
          </div>
        </article>

        <!-- ── FLAVOURS ── -->
        <article class="cat-card cat-card--flavours" id="cat-flavours" aria-labelledby="cat-flavours-name">
          <div class="cat-card-header">
            <div class="cat-card-header-left">
              <span class="cat-badge">🍛 Food &amp; Shopping</span>
              <h3 class="cat-card-name" id="cat-flavours-name">Flavours</h3>
              <p class="cat-card-tagline">From Sunday thalis to weeknight groceries  -  find the taste of home, island-wide.</p>
            </div>
            <span class="cat-card-icon" aria-hidden="true">🍛</span>
          </div>
          <div class="cat-card-body">
            <a class="cat-subpage" href="/restaurants/pure-veg-jain/" aria-label="Pure veg and Jain restaurants guide  -  37 listings verified">
              <span class="cat-subpage-icon" aria-hidden="true">🥗</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Pure Veg &amp; Jain Restaurants</div>
                <div class="cat-subpage-desc">37 manually verified listings  -  thalis, Gujarati snacks, South Indian &amp; more</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
            <a class="cat-subpage" href="/groceries/" aria-label="Indian grocery stores across Singapore">
              <span class="cat-subpage-icon" aria-hidden="true">🛒</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Indian Grocery Stores</div>
                <div class="cat-subpage-desc">Spices, dals, fresh produce &amp; ready-to-eat  -  mapped island-wide</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
          </div>
        </article>

        <!-- ── FAMILY ── -->
        <article class="cat-card cat-card--family" id="cat-family" aria-labelledby="cat-family-name">
          <div class="cat-card-header">
            <div class="cat-card-header-left">
              <span class="cat-badge">👨‍👩‍👧 Family Life</span>
              <h3 class="cat-card-name" id="cat-family-name">Family</h3>
              <p class="cat-card-tagline">Raising your family in Singapore  -  the right schools, the right start.</p>
            </div>
            <span class="cat-card-icon" aria-hidden="true">👨‍👩‍👧</span>
          </div>
          <div class="cat-card-body">
            <a class="cat-subpage" href="/schools/" aria-label="Schools guide for Indian families in Singapore">
              <span class="cat-subpage-icon" aria-hidden="true">🏫</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Schools Guide</div>
                <div class="cat-subpage-desc">Preschool to secondary  -  government schools, international options &amp; enrichment</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
            <div class="cat-subpage cat-subpage--soon" aria-label="Childcare guide  -  coming soon">
              <span class="cat-subpage-icon" aria-hidden="true">🧒</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Childcare &amp; Activities</div>
                <div class="cat-subpage-desc">Infant care, playgroups, tuition &amp; enrichment programmes</div>
              </div>
              <span class="cat-soon-badge" aria-label="Coming soon">Soon</span>
            </div>
          </div>
        </article>

        <!-- ── COMMUNITY ── -->
        <article class="cat-card cat-card--community" id="cat-community" aria-labelledby="cat-community-name">
          <div class="cat-card-header">
            <div class="cat-card-header-left">
              <span class="cat-badge">🤝 Connect &amp; Belong</span>
              <h3 class="cat-card-name" id="cat-community-name">Community</h3>
              <p class="cat-card-tagline">Stay rooted  -  temples, festivals, associations and the people who make Singapore feel like home.</p>
            </div>
            <span class="cat-card-icon" aria-hidden="true">🤝</span>
          </div>
          <div class="cat-card-body">
            <a class="cat-subpage" href="/community/" aria-label="Indian community groups and associations in Singapore">
              <span class="cat-subpage-icon" aria-hidden="true">🏛️</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Groups &amp; Associations</div>
                <div class="cat-subpage-desc">15 verified groups  -  Professional, Cultural, Women's &amp; Sports categories</div>
              </div>
              <span class="cat-subpage-arrow" aria-hidden="true">→</span>
            </a>
            <div class="cat-subpage cat-subpage--soon" aria-label="Temples guide  -  coming soon">
              <span class="cat-subpage-icon" aria-hidden="true">🛕</span>
              <div class="cat-subpage-body">
                <div class="cat-subpage-title">Temples &amp; Worship</div>
                <div class="cat-subpage-desc">Hindu temples, religious centres &amp; festival schedules island-wide</div>
              </div>
              <span class="cat-soon-badge" aria-label="Coming soon">Soon</span>
            </div>
          </div>
        </article>

      </div><!-- /cat-grid -->
    </div>
  </section>

  <!-- ABOUT -->

  <!-- ═══════════════════════════════════════════════════
       TESTIMONIALS
  ════════════════════════════════════════════════════ -->
  <section class="testimonials-section" aria-labelledby="testi-h2">
    <div class="container">
      <span class="section-eyebrow">From the Community</span>
      <h2 class="section-title" id="testi-h2">Real People. Real Stories.</h2>
      <p class="section-sub">Indians across Singapore share how these guides made their life here a little easier.</p>

      <div class="testimonials-grid">

        <article class="testi-card" aria-label="Testimonial from Anita">
          <p class="testi-quote">"Finding Jain food hasn't been that easy before. Found Nalan in the CBD area within seconds."</p>
          <div class="testi-footer">
            <div class="testi-avatar" aria-hidden="true">R</div>
            <div>
              <div class="testi-name">Radhika J.</div>
            </div>
            <span class="testi-tag testi-tag--food">Flavours</span>
          </div>
        </article>

        <article class="testi-card" aria-label="Testimonial from Karthik">
          <p class="testi-quote">"The relocation guide has been of extreme help in understanding contract clauses and getting to favourable terms with the agent and owner."</p>
          <div class="testi-footer">
            <div class="testi-avatar" aria-hidden="true">K</div>
            <div>
              <div class="testi-name">Karthik M.</div>
            </div>
            <span class="testi-tag testi-tag--housing">Settle</span>
          </div>
        </article>

        <article class="testi-card" aria-label="Testimonial from Priya">
          <p class="testi-quote">"Found my flatmate through the community WhatsApp group within a week of joining."</p>
          <div class="testi-footer">
            <div class="testi-avatar" aria-hidden="true">P</div>
            <div>
              <div class="testi-name">Priya S.</div>
            </div>
            <span class="testi-tag testi-tag--community">Community</span>
          </div>
        </article>


      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════════════════
       JOIN THE COMMUNITY CTA
  ════════════════════════════════════════════════════ -->
  
<?php require $siteRoot . '/includes/footer.php'; ?>