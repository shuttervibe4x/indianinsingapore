<?php
$pageTitle = 'Best Banks &amp; Send Money to India from Singapore | IndianInSingapore.com';
$metaDescription = 'Best banks for Indians in Singapore, how to open a bank account, and the cheapest ways to send money to India. DBS, OCBC, UOB, Wise, Instarem &amp; SingX compared. Verified March 2026.';
$pageHeadMeta = <<<'PAGE_HEAD_META'
<meta name="robots" content="index, follow">
<meta name="author" content="indianinsingapore.com">
<meta name="keywords" content="best bank Indians Singapore, open bank account Singapore expat, send money India Singapore, DBS OCBC UOB expat account, Wise Instarem SingX remittance Singapore, SGD INR transfer cheapest, DBS Remit India, Indian EP holder bank account Singapore">
<link rel="canonical" href="https://www.indianinsingapore.com/finance/">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.indianinsingapore.com/finance/">
<meta property="og:site_name" content="Indian in Singapore">
<meta property="og:title" content="Best Banks &amp; Send Money to India from Singapore">
<meta property="og:description" content="Best banks for Indian expats, how to open an account, and cheapest ways to send money home. DBS, OCBC, UOB, Wise, Instarem &amp; SingX compared. Verified March 2026.">
<meta property="og:image" content="https://www.indianinsingapore.com/assets/og-finance.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_SG">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Best Banks &amp; Send Money to India from Singapore">
<meta name="twitter:description" content="Best banks for Indians in Singapore + cheapest remittance to India. Verified March 2026.">
<meta name="twitter:image" content="https://www.indianinsingapore.com/assets/og-finance.png">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "@id": "https://www.indianinsingapore.com/finance/",
      "url": "https://www.indianinsingapore.com/finance/",
      "headline": "Best Banks & How to Send Money to India from Singapore",
      "description": "Guide to the best banks for Indian expats in Singapore, how to open a bank account, and the cheapest ways to send money to India via Wise, Instarem, SingX, and DBS Remit.",
      "inLanguage": "en-SG",
      "dateModified": "2026-03-28",
      "author": { "@type": "Organization", "name": "IndianInSingapore.com" },
      "isPartOf": { "@type": "WebSite", "@id": "https://www.indianinsingapore.com/", "name": "Indian in Singapore" },
      "breadcrumb": { "@type": "BreadcrumbList", "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.indianinsingapore.com/" },
        { "@type": "ListItem", "position": 2, "name": "Settle", "item": "https://www.indianinsingapore.com/relocation/" },
        { "@type": "ListItem", "position": 3, "name": "Finance & Banking", "item": "https://www.indianinsingapore.com/finance/" }
      ]}
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        { "@type": "Question", "name": "Which is the best bank for Indian expats in Singapore?", "acceptedAnswer": { "@type": "Answer", "text": "DBS is the most popular for daily banking with the Multiplier account earning up to 4.1% p.a. OCBC 360 is excellent for savings. UOB One offers up to 6% but requires a branch visit for foreigners. For global ties to India or UK, HSBC Premier links accounts across countries." } },
        { "@type": "Question", "name": "How do I open a bank account in Singapore as an Indian?", "acceptedAnswer": { "@type": "Answer", "text": "You need a valid passport, Employment Pass or S Pass, and proof of Singapore address. DBS and OCBC allow fully digital opening via Singpass. UOB requires foreigners to visit a branch in person. Accounts are activated within 1-3 business days." } },
        { "@type": "Question", "name": "What is the cheapest way to send money from Singapore to India?", "acceptedAnswer": { "@type": "Answer", "text": "Use a specialist remittance service. Banks charge S$15-50 in fixed fees plus 2-4% FX markup. Wise, Instarem, and SingX charge 0.25-0.6% with mid-market rates. Compare live rates at sgdtoinr.com before every transfer." } },
        { "@type": "Question", "name": "Can I send money to an NRE or NRO account from Singapore?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Wise, Instarem, SingX, Remitly, and DBS Remit all support transfers to both NRE and NRO accounts in India." } }
      ]
    }
  ]
}
</script>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
PAGE_HEAD_META;
$pageStyles = <<<'PAGE_STYLES'
<style>
/* ═══════════════════════════════════════════════
   1. RESET & ROOT VARIABLES (aligned with homepage)
═══════════════════════════════════════════════ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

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
  --shadow-sm:0 1px 4px rgba(0,0,0,0.06); --shadow-md:0 4px 18px rgba(0,0,0,0.08);
  --radius-sm:8px; --radius-md:14px; --radius-lg:20px;

  /* Category colours */
  --cat-settle:#2563EB; --cat-settle-light:#EFF6FF;
  --cat-flavours:#E8650A; --cat-flavours-light:#FFF3EA; --cat-flavours-border:#FFD4A8;
  --cat-family:#1E7E34; --cat-family-light:#E8F5EC; --cat-family-border:#BBE0C5;
  --cat-community:#9333EA; --cat-community-light:#F5F3FF; --cat-community-border:#DDD6FE;

  /* Page-specific (prefixed to avoid stomping homepage palette) */
  --finance-green:#2D7A3A; --finance-green-light:#EAF5EC;
  --finance-teal-light:rgba(0,124,124,0.08);
  --finance-amber:#F59E0B; --finance-amber-light:#FFFBEB;
  --finance-red:#C0392B; --finance-red-light:#FFF0EE;
  --finance-blue:#185FA5; --finance-blue-light:rgba(24,95,165,0.08);
  --card-radius:12px;
}

html{scroll-behavior:smooth; scroll-padding-top:110px;}
body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--text);line-height:1.6;-webkit-font-smoothing:antialiased;min-height:100vh;display:flex;flex-direction:column;}

/* ═══════════════════════════════════════════════
   2. TRICOLOR STRIPE
═══════════════════════════════════════════════ */
.top-stripe{height:4px;background:linear-gradient(90deg,#FF9933 0%,#FF9933 33.33%,#FFFFFF 33.33%,#FFFFFF 66.66%,#138808 66.66%,#138808 100%);}

/* ═══════════════════════════════════════════════
   3. NAV — FULL DROPDOWN (matches homepage)
═══════════════════════════════════════════════ */
.site-nav{position:sticky;top:0;z-index:200;background:rgba(253,250,246,0.95);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom:1px solid var(--border);}
.nav-inner{max-width:1140px;margin:0 auto;padding:0 24px;height:62px;display:flex;align-items:center;justify-content:space-between;gap:8px;position:relative;}
.nav-logo{text-decoration:none;display:flex;align-items:center;gap:9px;flex-shrink:0;}
.nav-logo-mark{font-size:20px;line-height:1;}
.nav-logo-text{font-family:'Outfit',sans-serif;font-size:14.5px;font-weight:600;color:var(--text);white-space:nowrap;}
.nav-logo-text em{font-style:normal;color:var(--saffron);}
.nav-links{display:flex;align-items:center;gap:4px;}
.nav-dropdown{position:relative;}
.nav-cat{display:inline-flex;align-items:center;gap:7px;font-size:15px;font-weight:700;color:var(--text-mid);background:none;border:none;padding:9px 16px;border-radius:var(--radius-sm);cursor:pointer;transition:background 0.18s,color 0.18s;white-space:nowrap;font-family:'Outfit',sans-serif;line-height:1;}
.nav-cat:hover,.nav-cat:focus-visible{background:var(--saffron-light);color:var(--saffron);outline:none;}
.nav-cat-arrow{font-size:11px;opacity:0.5;transition:transform 0.2s;display:inline-block;}
.nav-cat--active{background:var(--saffron-light);color:var(--saffron);}
.nav-dropdown.is-open .nav-cat,.nav-dropdown.is-hover .nav-cat{background:var(--saffron-light);color:var(--saffron);}
.nav-dropdown.is-open .nav-cat-arrow,.nav-dropdown.is-hover .nav-cat-arrow{transform:rotate(180deg);}
.nav-dropdown-menu{display:none;position:absolute;top:calc(100% + 8px);left:50%;transform:translateX(-50%);background:var(--white);border:1.5px solid var(--border);border-top:3px solid var(--saffron);border-radius:var(--radius-md);box-shadow:0 16px 48px rgba(0,0,0,0.14),0 2px 8px rgba(0,0,0,0.08);min-width:260px;padding:10px;z-index:300;flex-direction:column;gap:3px;}
.nav-dropdown-menu::before{content:'';position:absolute;top:-11px;left:0;right:0;height:11px;background:transparent;}
.nav-dropdown.is-open .nav-dropdown-menu,.nav-dropdown.is-hover .nav-dropdown-menu{display:flex;}
.nav-dropdown-menu a{display:flex;align-items:center;gap:11px;font-size:15px;font-weight:600;color:var(--text-mid);text-decoration:none;padding:12px 14px;border-radius:var(--radius-sm);transition:background 0.15s,color 0.15s;}
.nav-dropdown-menu a:hover{background:var(--saffron-light);color:var(--saffron);}
.nav-dropdown-menu a[aria-current="page"]{background:var(--saffron-light);color:var(--saffron);font-weight:700;}
.nav-dropdown-menu .menu-label{font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;color:var(--muted);padding:6px 14px 4px;display:block;border-bottom:1px solid var(--border-light);margin-bottom:4px;}
.nav-dropdown-menu .menu-soon{display:inline-block;font-size:8.5px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;background:var(--amber-light);color:var(--amber);border-radius:4px;padding:1px 6px;margin-left:auto;flex-shrink:0;}
.nav-cta{display:inline-flex;align-items:center;gap:7px;font-family:'Outfit',sans-serif;font-size:13.5px;font-weight:700;background:var(--saffron);color:var(--white);border:none;padding:9px 18px;border-radius:var(--radius-sm);text-decoration:none;white-space:nowrap;cursor:pointer;transition:background 0.18s,transform 0.18s,box-shadow 0.18s;box-shadow:0 3px 12px rgba(232,101,10,0.28);flex-shrink:0;margin-left:6px;}
.nav-cta:hover{background:var(--saffron-dark);transform:translateY(-1px);box-shadow:0 5px 18px rgba(232,101,10,0.38);}
.nav-cta:focus-visible{outline:3px solid var(--saffron);outline-offset:3px;}
.nav-hamburger{display:none;background:none;border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:7px 11px;cursor:pointer;font-size:17px;color:var(--text);line-height:1;transition:border-color 0.18s;}
.nav-hamburger:hover{border-color:var(--saffron);color:var(--saffron);}
@media(max-width:780px){
  .nav-links{display:none;}
  .nav-links.is-open{display:flex;flex-direction:column;align-items:stretch;position:absolute;top:63px;left:0;right:0;background:var(--white);border-bottom:1px solid var(--border);padding:10px 16px 20px;gap:4px;box-shadow:var(--shadow-md);max-height:calc(100vh - 107px);overflow-y:auto;z-index:300;}
  .nav-hamburger{display:block;}
  .nav-cta{display:none;}
  .nav-dropdown{width:100%;}
  .nav-cat{width:100%;justify-content:space-between;padding:12px 14px;font-size:14px;border-radius:var(--radius-sm);border:1.5px solid var(--border-light);}
  .nav-cat:hover,.nav-cat--active,.nav-dropdown.is-open .nav-cat{border-color:var(--saffron-mid);}
  .nav-dropdown-menu{display:none;position:static;transform:none;box-shadow:none;border:none;background:var(--bg);border-radius:var(--radius-sm);margin:4px 0 4px 16px;padding:4px;}
  .nav-dropdown.is-open .nav-dropdown-menu{display:flex;}
  .nav-dropdown-menu a{font-size:13px;padding:9px 12px;}
  .nav-dropdown-menu .menu-label{display:none;}
}

/* ═══════════════════════════════════════════════
   4. LIVE TICKER
═══════════════════════════════════════════════ */
.ticker-wrap{background:#0E0E18;height:44px;display:flex;align-items:stretch;overflow:hidden;border-bottom:1px solid rgba(255,255,255,0.07);z-index:199;position:relative;}
.ticker-label{display:flex;align-items:center;gap:8px;background:var(--saffron);color:#fff;font-size:9px;font-weight:800;letter-spacing:2.2px;text-transform:uppercase;padding:0 28px 0 20px;flex-shrink:0;white-space:nowrap;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 50%,calc(100% - 10px) 100%,0 100%);}
.ticker-label-dot{width:6px;height:6px;background:rgba(255,255,255,0.9);border-radius:50%;animation:pulseDot 2s ease-in-out infinite;flex-shrink:0;}
@keyframes pulseDot{0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.35;transform:scale(0.75);}}
.ticker-viewport{flex:1;overflow:hidden;-webkit-mask-image:linear-gradient(90deg,transparent 0%,black 3%,black 97%,transparent 100%);mask-image:linear-gradient(90deg,transparent 0%,black 3%,black 97%,transparent 100%);}
.ticker-track{display:inline-flex;align-items:center;height:44px;animation:tickerScroll 30s linear infinite;will-change:transform;}
.ticker-track:hover{animation-play-state:paused;}
@keyframes tickerScroll{from{transform:translateX(0);}to{transform:translateX(-50%);}}
.ticker-item{display:inline-flex;align-items:center;gap:10px;padding:0 24px;white-space:nowrap;height:100%;}
.ticker-item__tag{font-size:8.5px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:2px 7px;border-radius:4px;line-height:1.6;flex-shrink:0;}
.tag--fx{background:rgba(99,179,237,0.18);color:#90cdf4;}.tag--gold{background:rgba(246,173,85,0.18);color:#f6ad55;}.tag--index{background:rgba(104,211,145,0.18);color:#68d391;}.tag--sky{background:rgba(154,230,180,0.18);color:#9ae6b4;}.tag--psi{background:rgba(197,191,255,0.18);color:#c3b5fd;}
.ticker-item__label{font-size:11px;font-weight:500;color:rgba(255,255,255,0.55);}
.ticker-item__value{font-size:13px;font-weight:700;color:#fff;font-variant-numeric:tabular-nums;}
.ticker-item__change{font-size:11.5px;font-weight:700;font-variant-numeric:tabular-nums;}
.ticker-item__change--up{color:#68d391;}.ticker-item__change--down{color:#fc8181;}.ticker-item__change--flat{color:rgba(255,255,255,0.3);}
.ticker-sep{display:inline-block;width:3px;height:3px;border-radius:50%;background:rgba(255,255,255,0.18);flex-shrink:0;margin:0 4px;}
.ticker-loading{font-size:11px;color:rgba(255,255,255,0.28);padding:0 28px;animation:shimmer 1.5s ease-in-out infinite;}
@keyframes shimmer{0%,100%{opacity:0.28;}50%{opacity:0.6;}}

/* ═══════════════════════════════════════════════
   5. JOIN COMMUNITY SECTION (matches homepage)
═══════════════════════════════════════════════ */
.join-section{background:linear-gradient(135deg,#1A1A2E 0%,#2D2D42 50%,#1A1A2E 100%);padding:80px 0 88px;position:relative;overflow:hidden;}
.join-section::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='30' cy='30' r='1.8' fill='%23E8650A' fill-opacity='0.06'/%3E%3C/svg%3E");pointer-events:none;}
.join-section::after{content:'';position:absolute;top:-120px;right:-100px;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(232,101,10,0.12) 0%,transparent 65%);pointer-events:none;}
.join-container{max-width:1140px;margin:0 auto;padding:0 24px;}
.join-inner{display:grid;grid-template-columns:1fr;gap:48px;position:relative;z-index:1;}
@media(min-width:840px){.join-inner{grid-template-columns:1fr 1fr;align-items:center;gap:64px;}}
.join-eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--saffron);background:rgba(232,101,10,0.12);border:1px solid rgba(232,101,10,0.25);border-radius:30px;padding:5px 16px;margin-bottom:24px;}
.join-eyebrow-dot{width:6px;height:6px;background:var(--saffron);border-radius:50%;animation:pulseDot 2s ease-in-out infinite;}
.join-h2{font-family:'Cormorant Garamond',serif;font-size:clamp(32px,4.5vw,52px);font-weight:700;line-height:1.08;letter-spacing:-0.025em;color:var(--white);margin-bottom:18px;}
.join-h2 span{color:var(--saffron);}
.join-desc{font-size:15px;color:rgba(255,255,255,0.62);line-height:1.8;margin-bottom:28px;max-width:440px;}
.join-perks{display:flex;flex-direction:column;gap:12px;}
.join-perk{display:flex;align-items:flex-start;gap:12px;}
.join-perk-icon{font-size:18px;line-height:1;flex-shrink:0;margin-top:1px;}
.join-perk-text{font-size:13.5px;color:rgba(255,255,255,0.7);line-height:1.55;}
.join-perk-text strong{color:rgba(255,255,255,0.92);font-weight:600;}
.join-form-card{background:var(--white);border-radius:var(--radius-lg);padding:36px 32px 32px;box-shadow:0 24px 64px rgba(0,0,0,0.35),0 4px 12px rgba(0,0,0,0.15);}
.join-form-title{font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:var(--text);letter-spacing:-0.02em;margin-bottom:6px;}
.join-form-subtitle{font-size:13px;color:var(--text-light);line-height:1.55;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border-light);}
.join-form{display:flex;flex-direction:column;gap:14px;}
.join-field{display:flex;flex-direction:column;gap:5px;}
.join-field-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
@media(max-width:480px){.join-field-row{grid-template-columns:1fr;}}
.join-label{font-size:11.5px;font-weight:700;letter-spacing:0.5px;color:var(--text-mid);text-transform:uppercase;}
.join-label span{color:var(--saffron);margin-left:2px;}
.join-input,.join-select{width:100%;padding:12px 14px;font-family:'Outfit',sans-serif;font-size:14px;color:var(--text);background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-sm);outline:none;transition:border-color 0.18s,background 0.18s,box-shadow 0.18s;appearance:none;-webkit-appearance:none;}
.join-input::placeholder{color:var(--muted);}
.join-input:focus,.join-select:focus{border-color:var(--saffron);background:var(--white);box-shadow:0 0 0 3px rgba(232,101,10,0.1);}
.join-phone-wrap{position:relative;display:flex;}
.join-phone-code{padding:0 8px 0 10px;background:var(--border-light);border:1.5px solid var(--border);border-right:none;border-radius:var(--radius-sm) 0 0 var(--radius-sm);font-size:13px;font-weight:600;color:var(--text-mid);white-space:nowrap;flex-shrink:0;cursor:pointer;appearance:none;-webkit-appearance:none;font-family:'Outfit',sans-serif;outline:none;min-width:90px;transition:border-color 0.18s;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23909090'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 8px center;padding-right:22px;}
.join-phone-code:focus{border-color:var(--saffron);}
.join-phone-wrap .join-input{border-radius:0 var(--radius-sm) var(--radius-sm) 0;border-left:none;flex:1;min-width:0;}
.join-phone-wrap .join-input:focus{border-left:none;}
.join-select-wrap{position:relative;}
.join-select-wrap::after{content:'▾';position:absolute;right:13px;top:50%;transform:translateY(-50%);font-size:11px;color:var(--muted);pointer-events:none;}
.join-select{padding-right:32px;cursor:pointer;}
.join-submit{width:100%;padding:15px 24px;font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;background:var(--saffron);color:var(--white);border:none;border-radius:var(--radius-sm);cursor:pointer;transition:background 0.2s,transform 0.2s,box-shadow 0.2s;box-shadow:0 4px 18px rgba(232,101,10,0.32);margin-top:4px;display:flex;align-items:center;justify-content:center;gap:8px;}
.join-submit:hover{background:var(--saffron-dark);transform:translateY(-1px);box-shadow:0 7px 24px rgba(232,101,10,0.42);}
.join-submit:focus-visible{outline:3px solid var(--saffron);outline-offset:3px;}
.join-submit-icon{font-size:17px;}
.join-privacy{text-align:center;font-size:11.5px;color:var(--muted);line-height:1.5;margin-top:4px;}
.join-success{display:none;flex-direction:column;align-items:center;text-align:center;padding:20px 0 8px;gap:14px;}
.join-success.is-visible{display:flex;}
.join-success-icon{font-size:48px;line-height:1;}
.join-success-title{font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:var(--text);line-height:1.15;}
.join-success-text{font-size:14px;color:var(--text-light);line-height:1.7;max-width:320px;}
.join-form-inner.is-hidden{display:none;}

/* ═══════════════════════════════════════════════
   6. MODAL OVERLAY (matches homepage)
═══════════════════════════════════════════════ */
.modal-overlay{position:fixed;inset:0;z-index:1000;background:rgba(15,15,25,0.72);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;pointer-events:none;transition:opacity 0.35s cubic-bezier(0.22,1,0.36,1);}
.modal-overlay.is-visible{opacity:1;pointer-events:all;}
.modal-box{background:var(--white);border-radius:var(--radius-lg);width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 32px 80px rgba(0,0,0,0.45);transform:translateY(28px) scale(0.97);transition:transform 0.38s cubic-bezier(0.22,1,0.36,1);position:relative;}
.modal-overlay.is-visible .modal-box{transform:translateY(0) scale(1);}
.modal-box::before{content:'';display:block;height:5px;background:linear-gradient(90deg,#FF9933 0%,#E8650A 50%,#138808 100%);border-radius:var(--radius-lg) var(--radius-lg) 0 0;}
.modal-close{position:absolute;top:14px;right:16px;background:var(--border-light);border:none;border-radius:50%;width:34px;height:34px;display:flex;align-items:center;justify-content:center;font-size:16px;cursor:pointer;color:var(--text-light);line-height:1;transition:background 0.18s,color 0.18s;}
.modal-close:hover{background:var(--saffron-light);color:var(--saffron);}
.modal-close:focus-visible{outline:3px solid var(--saffron);outline-offset:2px;}
.modal-content{padding:28px 28px 24px;}
@media(max-width:480px){.modal-content{padding:20px 18px 18px;}}
.modal-eyebrow{display:inline-flex;align-items:center;gap:7px;font-size:9.5px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:var(--saffron);background:var(--saffron-light);border:1px solid var(--saffron-mid);border-radius:20px;padding:4px 13px;margin-bottom:14px;}
.modal-h2{font-family:'Cormorant Garamond',serif;font-size:clamp(24px,4vw,32px);font-weight:700;color:var(--text);line-height:1.12;letter-spacing:-0.02em;margin-bottom:8px;}
.modal-h2 span{color:var(--saffron);}
.modal-desc{font-size:13.5px;color:var(--text-light);line-height:1.65;margin-bottom:20px;}
.modal-dismiss{display:block;width:100%;text-align:center;font-size:12px;color:var(--muted);margin-top:10px;cursor:pointer;background:none;border:none;font-family:'Outfit',sans-serif;padding:4px;transition:color 0.18s;}
.modal-dismiss:hover{color:var(--text-light);}

/* ═══════════════════════════════════════════════
   7. FOOTER — 5-COLUMN (matches homepage)
═══════════════════════════════════════════════ */
.site-footer{background:#111118;color:rgba(255,255,255,0.65);padding:56px 0 32px;margin-top:auto;}
.footer-container{max-width:1140px;margin:0 auto;padding:0 24px;}
.footer-grid{display:grid;grid-template-columns:1fr;gap:40px;padding-bottom:44px;border-bottom:1px solid rgba(255,255,255,0.09);margin-bottom:28px;}
@media(min-width:640px){.footer-grid{grid-template-columns:repeat(2,1fr);}}
@media(min-width:960px){.footer-grid{grid-template-columns:1.5fr 1fr 1fr 1fr 1fr;}}
.footer-logo{display:flex;align-items:center;gap:9px;text-decoration:none;margin-bottom:14px;}
.footer-logo-flag{font-size:20px;}
.footer-logo-text{font-family:'Outfit',sans-serif;font-size:15px;font-weight:700;color:var(--white);}
.footer-logo-text em{font-style:normal;color:var(--saffron);}
.footer-brand-desc{font-size:13px;color:rgba(255,255,255,0.45);line-height:1.7;max-width:260px;}
.footer-col-header{display:flex;align-items:center;gap:7px;font-size:10.5px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;margin-bottom:18px;}
.footer-col-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.footer-col-dot--settle{background:var(--cat-settle);}
.footer-col-dot--flavours{background:var(--cat-flavours);}
.footer-col-dot--family{background:var(--cat-family);}
.footer-col-dot--community{background:var(--cat-community);}
.footer-col-header span{color:rgba(255,255,255,0.35);}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:11px;}
.footer-col a{font-size:13.5px;color:rgba(255,255,255,0.58);text-decoration:none;transition:color 0.18s;display:inline-flex;align-items:center;gap:7px;}
.footer-col a:hover{color:var(--saffron);}
.footer-col a .soon-pill{font-size:8.5px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;background:rgba(217,119,6,0.2);color:#F6AD55;border-radius:4px;padding:1px 6px;}
.footer-bottom{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:12px;color:rgba(255,255,255,0.28);}
.footer-bottom a{color:rgba(255,255,255,0.35);text-decoration:none;transition:color 0.18s;}
.footer-bottom a:hover{color:var(--saffron);}
.footer-made{font-size:12px;color:rgba(255,255,255,0.28);}

/* ═══════════════════════════════════════════════
   8. PAGE-SPECIFIC: FINANCE HERO
═══════════════════════════════════════════════ */
.hero{position:relative;min-height:520px;background:#0C0F1A;overflow:hidden;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:72px 24px 0;}
.hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 65% 50% at 20% 30%,rgba(0,124,124,0.22) 0%,transparent 60%),radial-gradient(ellipse 50% 40% at 80% 20%,rgba(183,121,31,0.18) 0%,transparent 55%),radial-gradient(ellipse 55% 45% at 50% 80%,rgba(45,122,58,0.16) 0%,transparent 55%);pointer-events:none;}
.hero-stars{position:absolute;inset:0;pointer-events:none;overflow:hidden;}
.hero-star{position:absolute;border-radius:50%;background:rgba(255,255,255,0.55);animation:twinkle var(--dur,3s) ease-in-out infinite;animation-delay:var(--delay,0s);}
@keyframes twinkle{0%,100%{opacity:0.15;transform:scale(1);}50%{opacity:0.9;transform:scale(1.4);}}
.hero-inner{position:relative;z-index:2;text-align:center;max-width:700px;margin:0 auto;}
.hero-kicker{display:inline-block;font-family:'Outfit',sans-serif;font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--saffron);background:rgba(232,101,10,0.12);border:1px solid rgba(232,101,10,0.3);border-radius:20px;padding:4px 14px;margin-bottom:22px;animation:fadeUp 0.6s cubic-bezier(0.22,1,0.36,1) 0.15s both;}
.hero-h1{font-family:'Cormorant Garamond',serif;font-size:clamp(36px,6.5vw,68px);font-weight:700;line-height:1.06;letter-spacing:-0.025em;color:#fff;margin-bottom:4px;animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.22s both;}
.hero-h1 .c-saffron{color:var(--saffron);} .hero-h1 .c-teal{color:#4DD6D6;}
.hero-sub{font-size:clamp(14px,2vw,16px);color:rgba(255,255,255,0.52);line-height:1.75;max-width:500px;margin:16px auto 28px;animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.3s both;}
.hero-stats-row{display:inline-flex;gap:0;border:1px solid rgba(255,255,255,0.12);border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.04);backdrop-filter:blur(8px);margin-bottom:28px;animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.38s both;}
.hero-stat{display:flex;flex-direction:column;align-items:center;padding:14px 22px;border-right:1px solid rgba(255,255,255,0.1);}
.hero-stat:last-child{border-right:none;}
.hero-stat__num{font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:var(--saffron);line-height:1;margin-bottom:4px;}
.hero-stat__lbl{font-size:9.5px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:rgba(255,255,255,0.35);white-space:nowrap;}
@media(max-width:480px){.hero-stats-row{flex-wrap:wrap;border-radius:10px;}.hero-stat{flex:1 0 50%;border-right:1px solid rgba(255,255,255,0.1);border-bottom:1px solid rgba(255,255,255,0.1);}.hero-stat:nth-child(2n){border-right:none;}.hero-stat:nth-last-child(-n+2){border-bottom:none;}}
.hero-ctas{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.46s both;margin-bottom:20px;}
.hero-btn-primary{display:inline-flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;padding:13px 28px;background:var(--saffron);color:#fff;border:1.5px solid var(--saffron);border-radius:8px;text-decoration:none;transition:background 0.2s,transform 0.2s,box-shadow 0.2s;box-shadow:0 4px 20px rgba(232,101,10,0.4);}
.hero-btn-primary:hover{background:#C4530A;transform:translateY(-1px);box-shadow:0 8px 28px rgba(232,101,10,0.5);}
.hero-btn-secondary{display:inline-flex;align-items:center;gap:8px;font-family:'Outfit',sans-serif;font-size:13.5px;font-weight:500;padding:12px 22px;background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.75);border:1.5px solid rgba(255,255,255,0.15);border-radius:8px;text-decoration:none;transition:background 0.2s,border-color 0.2s;}
.hero-btn-secondary:hover{background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.28);}
.hero-proof{display:flex;gap:20px;justify-content:center;flex-wrap:wrap;animation:fadeUp 0.65s cubic-bezier(0.22,1,0.36,1) 0.52s both;}
.hero-proof-item{display:flex;align-items:center;gap:6px;font-size:11px;color:rgba(255,255,255,0.35);}
.hero-proof-dot{width:4px;height:4px;border-radius:50%;background:var(--finance-green);flex-shrink:0;}
.hero-skyline{position:relative;z-index:1;width:100%;margin-top:36px;opacity:0.14;animation:fadeUp 0.8s cubic-bezier(0.22,1,0.36,1) 0.6s both;overflow:hidden;line-height:0;-webkit-mask-image:linear-gradient(to bottom,rgba(0,0,0,1) 0%,rgba(0,0,0,0) 85%);mask-image:linear-gradient(to bottom,rgba(0,0,0,1) 0%,rgba(0,0,0,0) 85%);}
.hero-skyline svg{width:100%;display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(22px);}to{opacity:1;transform:translateY(0);}}

.hero-bridge{height:220px;background:linear-gradient(to bottom,#0C0F1A 0%,rgba(12,15,26,0.85) 30%,rgba(12,15,26,0.5) 55%,rgba(12,15,26,0.15) 75%,rgba(12,15,26,0) 100%);margin-bottom:-80px;position:relative;z-index:2;pointer-events:none;}

/* ═══════════════════════════════════════════════
   9. SUMMARY STRIP + SECTION NAV
═══════════════════════════════════════════════ */
.summary-strip{background:var(--white);border-bottom:1px solid var(--border);padding:16px 20px;}
.summary-inner{max-width:960px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;}
.summary-card{background:var(--bg);border:1px solid var(--border);border-radius:var(--card-radius);padding:14px 16px;}
.summary-icon{font-size:20px;margin-bottom:6px;}
.summary-title{font-size:11px;text-transform:uppercase;letter-spacing:0.8px;color:var(--muted);margin-bottom:4px;font-weight:600;}
.summary-value{font-size:18px;font-weight:600;font-family:'Cormorant Garamond',serif;color:var(--text);}
.summary-sub{font-size:11px;color:var(--muted);margin-top:2px;line-height:1.5;}
.summary-sub a{color:var(--saffron);text-decoration:none;}
.section-nav{background:var(--white);border-bottom:2px solid var(--border);padding:16px 20px;}
.section-nav-inner{max-width:960px;margin:0 auto;}
.section-nav h2{font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:600;margin-bottom:12px;color:var(--text-light);}
.nav-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:8px;}
.nav-chip{display:flex;align-items:center;gap:8px;padding:8px 12px;background:var(--bg);border:1px solid var(--border);border-radius:8px;text-decoration:none;font-size:12px;color:var(--text-light);transition:all 0.18s;}
.nav-chip:hover{border-color:var(--saffron);color:var(--saffron);background:var(--saffron-light);}
.nav-chip-icon{font-size:15px;flex-shrink:0;}

/* ═══════════════════════════════════════════════
   10. MAIN LAYOUT — content + sidebar
═══════════════════════════════════════════════ */
.main-layout{max-width:960px;margin:0 auto;padding:0 20px 60px;display:grid;grid-template-columns:1fr 260px;gap:36px;align-items:start;}
@media(max-width:760px){.main-layout{grid-template-columns:1fr;}.sidebar{display:none;}}
.content-area{min-width:0;}
.verify-banner{background:#FFF8E1;border:1px solid #FFE082;border-radius:8px;padding:10px 14px;font-size:12px;color:#5D4037;margin:24px 0 4px;line-height:1.6;}
.verify-banner strong{color:#3E2723;}
.guide-section{margin-bottom:44px;padding-top:28px;border-top:1px solid var(--border);}
.guide-section:first-of-type{border-top:none;}
.section-heading{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:600;color:var(--text);margin-bottom:14px;display:flex;align-items:center;gap:10px;}
.section-icon{font-size:22px;}
.section-body{font-size:14px;color:var(--text-light);line-height:1.8;margin-bottom:14px;}
.section-body p{margin-bottom:10px;} .section-body p:last-child{margin-bottom:0;} .section-body strong{color:var(--text);}
.section-body a{color:var(--saffron);text-decoration:none;} .section-body a:hover{text-decoration:underline;}

/* BANK CARDS */
.bank-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:14px 0;}
@media(max-width:540px){.bank-grid{grid-template-columns:1fr;}}
.bank-card{background:var(--white);border:1px solid var(--border);border-left:4px solid var(--bc,var(--teal));border-radius:8px;padding:14px 16px;}
.bank-name{font-weight:600;font-size:14px;color:var(--text);margin-bottom:4px;}
.bank-tag{font-size:10px;font-weight:600;padding:2px 8px;border-radius:10px;display:inline-block;margin-bottom:8px;background:var(--bt,var(--finance-teal-light));color:var(--bc,var(--teal));border:1px solid var(--bb,rgba(0,124,124,0.2));}
.bank-detail{font-size:12.5px;color:var(--muted);line-height:1.65;}
.bank-detail strong{color:var(--text-light);}
.bank-detail a{color:var(--saffron);text-decoration:none;} .bank-detail a:hover{text-decoration:underline;}

/* CALLOUTS */
.callout{border-radius:8px;padding:12px 16px;margin:14px 0;font-size:13px;line-height:1.65;}
.callout-label{font-weight:600;font-size:12px;display:flex;align-items:center;gap:6px;margin-bottom:5px;}
.callout-tip{background:var(--finance-amber-light);border-left:3px solid var(--finance-amber);}
.callout-tip .callout-label{color:#92400E;} .callout-tip .callout-body{color:#78350F;}
.callout-mistake{background:var(--finance-red-light);border-left:3px solid var(--finance-red);}
.callout-mistake .callout-label{color:#C0392B;} .callout-mistake .callout-body{color:#7B241C;}
.callout-info{background:var(--saffron-light);border-left:3px solid var(--saffron);}
.callout-info .callout-label{color:#92400E;} .callout-info .callout-body{color:#78350F;}
.callout-info .callout-body a{color:var(--saffron);}
.callout-teal{background:var(--finance-teal-light);border-left:3px solid var(--teal);}
.callout-teal .callout-label{color:var(--teal);} .callout-teal .callout-body{color:#004D4D;}
.callout-teal .callout-body a{color:var(--teal);}

/* FACT TABLE */
.fact-table{width:100%;border-collapse:collapse;font-size:13px;margin:12px 0;}
.fact-table th{text-align:left;padding:9px 12px;background:var(--bg);border:1px solid var(--border);font-weight:600;color:var(--text-light);font-size:11px;text-transform:uppercase;letter-spacing:0.5px;}
.fact-table td{padding:9px 12px;border:1px solid var(--border);color:var(--text-light);vertical-align:top;line-height:1.55;}
.fact-table tr:hover td{background:#FDFAF6;}
.fact-table .highlight td{background:var(--finance-green-light);color:var(--finance-green);font-weight:600;}
.fact-table .dim td{color:var(--muted);font-size:12px;}

/* STEPS */
.steps{margin:14px 0;}
.step{display:flex;gap:14px;margin-bottom:14px;align-items:flex-start;}
.step-num{width:28px;height:28px;border-radius:50%;background:var(--saffron);color:#fff;font-size:13px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;}
.step-body{flex:1;}
.step-title{font-size:13.5px;font-weight:600;color:var(--text);margin-bottom:3px;}
.step-detail{font-size:12.5px;color:var(--muted);line-height:1.6;}
.step-detail a{color:var(--saffron);text-decoration:none;} .step-detail strong{color:var(--text-light);}

/* REMITTANCE CARDS */
.remit-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:14px 0;}
@media(max-width:540px){.remit-grid{grid-template-columns:1fr;}}
.remit-card{background:var(--white);border:1px solid var(--border);border-left:4px solid var(--rc,var(--finance-green));border-radius:8px;padding:13px 15px;}
.remit-name{font-weight:600;font-size:13.5px;color:var(--text);margin-bottom:4px;display:flex;align-items:center;gap:7px;flex-wrap:wrap;}
.remit-badge{font-size:9.5px;font-weight:700;padding:2px 7px;border-radius:10px;background:var(--finance-green-light);color:var(--finance-green);border:1px solid #B8DFC0;white-space:nowrap;}
.remit-badge-blue{background:var(--finance-blue-light);color:var(--finance-blue);border-color:rgba(24,95,165,0.2);}
.remit-badge-saffron{background:var(--saffron-light);color:var(--saffron);border-color:#F5C8A0;}
.remit-badge-teal{background:var(--finance-teal-light);color:var(--teal);border-color:rgba(0,124,124,0.2);}
.remit-fee{font-size:13px;font-weight:600;color:var(--finance-green);margin:5px 0 6px;}
.remit-detail{font-size:12px;color:var(--muted);line-height:1.65;}
.remit-detail strong{color:var(--text-light);}
.remit-detail a{color:var(--saffron);text-decoration:none;} .remit-detail a:hover{text-decoration:underline;}

/* FAQ */
.faq-section{margin-top:8px;}
.faq-item{border:1px solid var(--border);border-radius:8px;margin-bottom:8px;overflow:hidden;}
.faq-q{width:100%;text-align:left;background:var(--white);border:none;padding:14px 16px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:500;color:var(--text);cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:12px;transition:background 0.18s;}
.faq-q:hover{background:var(--bg);} .faq-q.open{background:var(--saffron-light);color:var(--saffron);}
.faq-chevron{font-size:12px;flex-shrink:0;transition:transform 0.25s;} .faq-q.open .faq-chevron{transform:rotate(180deg);}
.faq-a{display:none;padding:12px 16px;background:var(--bg);font-size:13px;color:var(--text-light);line-height:1.75;border-top:1px solid var(--border);}
.faq-a.open{display:block;} .faq-a a{color:var(--saffron);text-decoration:none;}

/* SIDEBAR */
.sidebar{position:sticky;top:110px;}
.sidebar-card{background:var(--white);border:1px solid var(--border);border-radius:var(--card-radius);padding:16px;margin-bottom:16px;}
.sidebar-title{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:var(--muted);margin-bottom:12px;}
.sidebar-link{display:block;font-size:13px;color:var(--saffron);text-decoration:none;padding:6px 0;border-bottom:1px solid var(--border);line-height:1.45;transition:color 0.18s;}
.sidebar-link:last-child{border-bottom:none;padding-bottom:0;}
.sidebar-link:hover{color:var(--saffron-dark);text-decoration:underline;}
.sidebar-link.ext{color:var(--text-light);} .sidebar-link.ext:hover{color:var(--saffron);}
.live-dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--finance-green);margin-right:5px;vertical-align:middle;}
.sidebar-cta{background:var(--saffron);color:#fff;border:none;border-radius:8px;padding:10px 14px;font-family:'Outfit',sans-serif;font-size:13px;font-weight:500;cursor:pointer;width:100%;text-align:center;transition:background 0.2s;display:block;text-decoration:none;}
.sidebar-cta:hover{background:#c9540a;}
.sidebar-rate-box{background:var(--finance-teal-light);border:1px solid rgba(0,124,124,0.2);border-radius:8px;padding:12px 14px;margin-bottom:14px;}
.sidebar-rate-label{font-size:10px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--teal);margin-bottom:4px;}
.sidebar-rate-value{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:var(--teal);line-height:1;}
.sidebar-rate-sub{font-size:11px;color:var(--muted);margin-top:4px;line-height:1.5;}
.sidebar-rate-sub a{color:var(--teal);text-decoration:none;}
.disclaimer-box{font-size:11px;color:var(--muted);background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:10px 12px;line-height:1.6;}

/* BACK TO TOP */
.back-to-top{position:fixed;bottom:28px;right:24px;width:44px;height:44px;background:var(--saffron);color:#fff;border:none;border-radius:50%;font-size:20px;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,0,0.2);opacity:0;transform:translateY(12px);transition:opacity 0.3s,transform 0.3s;z-index:999;display:flex;align-items:center;justify-content:center;}
.back-to-top.visible{opacity:1;transform:translateY(0);}
</style>
PAGE_STYLES;
$navActiveGroup = 'settle';
$navCurrentItem = 'banking';
$navShowFamilySoon = true;
$joinHeadingHtml = <<<'JOIN_HEADING'
Your Indian Community<br>
          <span>in Singapore Starts Here</span>
JOIN_HEADING;
$joinDescriptionHtml = <<<'JOIN_DESCRIPTION'
350,000 Indians. One community. Don't navigate Singapore's financial maze alone — join Indians who share remittance tips, bank referrals and real-world money advice.
JOIN_DESCRIPTION;
$joinIntroHtml = <<<'JOIN_INTRO'
<p style="font-size:13.5px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:28px;font-style:italic;">Think of us as that well-connected friend who already knows which remittance service has the best rate this week, and which bank relationship manager actually answers WhatsApp messages.</p>
JOIN_INTRO;
$joinSuccessTextHtml = <<<'JOIN_SUCCESS'
Welcome to the Indian in Singapore community. Check your inbox — and expect your WhatsApp group invite shortly.
JOIN_SUCCESS;
$joinFormSource = 'banking-page-inline';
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
                'current' => true,
            ],
            [
                'href' => '#',
                'html' => '💰 Suggest a correction',
                'id' => 'footerTip',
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
    'footerTip' => '?subject=Finance%20Guide%20Correction',
    'sidebarEmail' => '?subject=Finance%20Guide%20Feedback',
];
$modalDescriptionHtml = <<<'MODAL_DESCRIPTION'
Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.
MODAL_DESCRIPTION;
$modalSuccessTextHtml = '';
$modalFormSource = 'banking-page-modal';
$modalErrorHtml = '⚠️ Network error — please try again';
$pageScripts = <<<'PAGE_SCRIPTS'
<script>
function toggleFaq(btn){
  var answer=btn.nextElementSibling,isOpen=btn.classList.contains('open');
  document.querySelectorAll('.faq-q.open').forEach(function(q){ q.classList.remove('open'); q.nextElementSibling.classList.remove('open'); });
  if(!isOpen){ btn.classList.add('open'); answer.classList.add('open'); }
}
window.toggleFaq=toggleFaq;
document.querySelectorAll('.nav-chip').forEach(function(chip){
  chip.addEventListener('click',function(e){ var href=chip.getAttribute('href'); if(href&&href.startsWith('#')){ e.preventDefault(); var t=document.querySelector(href); if(t) t.scrollIntoView({behavior:'smooth',block:'start'}); } });
});
window.addEventListener('scroll',function(){ var b=document.getElementById('backToTop'); if(b) b.classList.toggle('visible',window.scrollY>400); });
</script>

<script defer>
(function(){
  var FINNHUB_KEY='d6rrithr01qrri5594t0d6rrithr01qrri5594tg';
  function fmt(n,dec){ if(n==null||isNaN(n)) return '--'; return Number(n).toLocaleString('en-SG',{minimumFractionDigits:dec,maximumFractionDigits:dec}); }
  function changeBadge(pct){ if(pct==null||isNaN(pct)) return ''; var cls=pct>0?'up':pct<0?'down':'flat',sign=pct>0?'▲':pct<0?'▼':'-'; return '<span class="ticker-item__change ticker-item__change--'+cls+'">'+sign+' '+Math.abs(pct).toFixed(2)+'%</span>'; }
  function sep(){ return '<span class="ticker-sep" aria-hidden="true"></span>'; }
  function makeItem(tagClass,tagText,label,valueHtml){ return '<span class="ticker-item" role="listitem"><span class="ticker-item__tag '+tagClass+'">'+tagText+'</span><span class="ticker-item__label">'+label+'</span><span class="ticker-item__value">'+valueHtml+'</span></span>'+sep(); }
  function safeFetch(url,ms){ ms=ms||8000; return new Promise(function(resolve){ var t=setTimeout(function(){resolve(null);},ms); fetch(url).then(function(r){return r.ok?r.json():null;}).then(function(d){clearTimeout(t);resolve(d);}).catch(function(){clearTimeout(t);resolve(null);}); }); }

  Promise.all([
    safeFetch('https://open.er-api.com/v6/latest/SGD'),
    safeFetch('https://api.gold-api.com/price/XAU'),
    safeFetch('https://finnhub.io/api/v1/quote?symbol=%5EBSESN&token='+FINNHUB_KEY),
    safeFetch('https://finnhub.io/api/v1/quote?symbol=%5ESTI&token='+FINNHUB_KEY),
    safeFetch('https://api.data.gov.sg/v1/environment/psi')
  ]).then(function(res){
    var fx=res[0],gold=res[1],sensex=res[2],sti=res[3],psi=res[4];
    var items=[];

    if(fx&&fx.rates&&fx.rates.INR){
      var rate=fx.rates.INR;
      var rateStr='\u20b9'+fmt(rate,2);
      items.push(makeItem('tag--fx','FX','SGD / INR',rateStr));
      /* Inject live FX into hero stat, summary card, sidebar rate box */
      ['heroFxRate','summaryFxRate','sidebarFxRate'].forEach(function(id){
        var el=document.getElementById(id); if(el) el.textContent=rateStr;
      });
      /* Update remittance section callout */
      var now=new Date(),months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],ds=now.getDate()+' '+months[now.getMonth()]+' '+now.getFullYear();
      var rt=document.getElementById('remitRateText');
      if(rt) rt.textContent='As of '+ds+': 1 SGD \u2248 \u20b9'+fmt(rate,2)+' (live mid-market rate)';
    }
    if(fx&&fx.rates&&fx.rates.USD) items.push(makeItem('tag--fx','FX','SGD / USD','US$'+fmt(fx.rates.USD,4)));
    if(gold&&gold.price) items.push(makeItem('tag--gold','GOLD','Gold (USD/oz)','US$'+fmt(gold.price,0)));
    if(sensex&&sensex.c&&sensex.c>0) items.push(makeItem('tag--index','INDEX','Sensex',fmt(sensex.c,0)+changeBadge(sensex.dp)));
    if(sti&&sti.c&&sti.c>0) items.push(makeItem('tag--index','INDEX','STI',fmt(sti.c,0)+changeBadge(sti.dp)));
    if(psi&&psi.items&&psi.items[0]){
      var r=psi.items[0].readings,pv=r&&r.psi_twenty_four_hourly?r.psi_twenty_four_hourly.national:null;
      if(pv!=null){ var pl=pv<=50?'Good':pv<=100?'Moderate':pv<=200?'Unhealthy':'Hazardous'; items.push(makeItem('tag--psi','AIR','PSI 24hr',pv+' \u00b7 '+pl)); }
    }
    var html=items.filter(Boolean).join('');
    if(!html) html=makeItem('tag--fx','DATA','Market','Unavailable');
    var track=document.getElementById('tickerTrack'); if(!track) return;
    track.innerHTML='<span role="list" style="display:inline-flex;align-items:center;height:44px;">'+html+html+'</span>';
  }).catch(function(e){ console.warn('Ticker error:',e); });
}());
</script>
PAGE_SCRIPTS;

$siteRoot = dirname(__DIR__);
require $siteRoot . '/includes/header.php';
?>
<main id="main-content">
<div class="main-layout">
<div class="content-area">

  <div class="verify-banner">
    <strong>⚠️ A note on accuracy:</strong> Bank interest rates, account terms and remittance fees change frequently. We always link to official sources — verify before making decisions. Last reviewed March 2026.
  </div>

  <!-- SECTION 1: BEST BANKS -->
  <div class="guide-section" id="banks">
    <div class="section-heading"><span class="section-icon">🏦</span>Best Banks for Indian Expats</div>
    <div class="section-body">
      <p>Singapore has three dominant local banks — DBS, OCBC, and UOB — plus international options like HSBC and Standard Chartered. For most Indians arriving on an Employment Pass, the choice comes down to <strong>DBS for digital convenience</strong>, <strong>OCBC for savings interest</strong>, or <strong>UOB for the highest interest rate</strong> if you are willing to visit a branch.</p>
      <p>You do not need to pick just one. Many Indians keep a <strong>DBS or OCBC account</strong> for daily use and salary crediting, and a <strong>Wise multi-currency account</strong> as a companion for foreign currency spending and India transfers.</p>
    </div>

    <div class="bank-grid">
      <div class="bank-card" style="--bc:#007C7C;--bt:rgba(0,124,124,0.08);--bb:rgba(0,124,124,0.22);">
        <div class="bank-name">DBS Bank</div>
        <span class="bank-tag">Best Overall</span>
        <div class="bank-detail">
          <strong>Best for:</strong> Digital-first Indians who want convenient everyday banking, a competitive savings rate, and direct India remittance — all from one app.<br><br>
          <strong>Top account:</strong> DBS Multiplier — earns up to 4.1% p.a. when you credit salary and transact across DBS. Hold and transact in 13 currencies. DBS Remit transfers directly to Indian banks via the digibank app.<br><br>
          <a href="https://www.dbs.com.sg/personal/deposits/for-foreigners/new-to-singapore" target="_blank" rel="noopener noreferrer">Open DBS account →</a>
        </div>
      </div>
      <div class="bank-card" style="--bc:#007C7C;--bt:rgba(0,124,124,0.08);--bb:rgba(0,124,124,0.22);">
        <div class="bank-name">OCBC Bank</div>
        <span class="bank-tag">Best for Savings</span>
        <div class="bank-detail">
          <strong>Best for:</strong> Indians focused on maximising savings interest and long-term wealth building. SRS accounts for tax relief also available here.<br><br>
          <strong>Top account:</strong> OCBC 360 — earns bonus interest for salary crediting, OCBC card spending, and insurance. Wealth banking entry via Bank of Singapore at S$200,000.<br><br>
          <a href="https://www.ocbc.com/personal-banking/accounts/360-account.html" target="_blank" rel="noopener noreferrer">Open OCBC account →</a>
        </div>
      </div>
      <div class="bank-card" style="--bc:#185FA5;--bt:rgba(24,95,165,0.08);--bb:rgba(24,95,165,0.22);">
        <div class="bank-name">UOB</div>
        <span class="bank-tag">Highest Interest Rate</span>
        <div class="bank-detail">
          <strong>Best for:</strong> Indians who want the highest possible savings interest and are comfortable visiting a branch.<br><br>
          <strong>Top account:</strong> UOB One — up to 6% p.a. with salary credit + S$500/month card spend. Strong for ASEAN family/business ties.<br><br>
          <strong>Note:</strong> Foreigners must visit a UOB branch in person — cannot open digitally.<br><br>
          <a href="https://www.uob.com.sg/personal/save/chequeing/one-account.page" target="_blank" rel="noopener noreferrer">UOB One Account →</a>
        </div>
      </div>
      <div class="bank-card" style="--bc:#C0392B;--bt:#FFF0EE;--bb:rgba(192,57,43,0.2);">
        <div class="bank-name">HSBC Singapore</div>
        <span class="bank-tag">Best for Global Ties</span>
        <div class="bank-detail">
          <strong>Best for:</strong> Families with accounts in India, the UK, or UAE who want one bank linked across all markets.<br><br>
          <strong>Top account:</strong> HSBC Everyday Global — holds 11 currencies, no FX fees between held currencies. Premier status recognised in 30+ countries.<br><br>
          <a href="https://www.hsbc.com.sg/accounts/products/everyday-global/" target="_blank" rel="noopener noreferrer">HSBC accounts →</a>
        </div>
      </div>
      <div class="bank-card" style="--bc:#2D7A3A;--bt:#EAF5EC;--bb:#B8DFC0;">
        <div class="bank-name">Standard Chartered</div>
        <span class="bank-tag">Good for Professionals</span>
        <div class="bank-detail">
          <strong>Best for:</strong> Indians with an existing StanChart relationship in India, Dubai, or London who want continuity in Singapore.<br><br>
          Priority Banking recognised globally. JumpStart account for young professionals under 26.<br><br>
          <a href="https://www.sc.com/sg/save/" target="_blank" rel="noopener noreferrer">Standard Chartered SG →</a>
        </div>
      </div>
      <div class="bank-card" style="--bc:#7B3F9E;--bt:rgba(123,63,158,0.08);--bb:rgba(123,63,158,0.2);">
        <div class="bank-name">Digital Banks — GXS, Mari &amp; ANEXT</div>
        <span class="bank-tag">Newcomers to Watch</span>
        <div class="bank-detail">
          <strong>Best for:</strong> A mobile-first secondary account. Mari Credit Card has zero FX fees + 1.5% cashback — excellent for spending in India or online.<br><br>
          <strong>Note:</strong> Keep one of the Big 3 as your primary account for salary crediting and financial history.<br><br>
          <a href="https://www.mas.gov.sg/regulation/digital-banks" target="_blank" rel="noopener noreferrer">MAS digital banks →</a>
        </div>
      </div>
    </div>

    <div class="section-body" style="margin-top:18px;"><p><strong>Quick comparison — the Big 3 accounts most used by Indians:</strong></p></div>
    <table class="fact-table">
      <thead><tr><th>Bank</th><th>Best Account</th><th>Max Interest</th><th>Digital Opening?</th><th>Multi-currency?</th></tr></thead>
      <tbody>
        <tr><td><strong>DBS</strong></td><td>DBS Multiplier</td><td>Up to 4.1% p.a.</td><td>✅ Singpass app</td><td>✅ 13 currencies</td></tr>
        <tr><td><strong>OCBC</strong></td><td>OCBC 360</td><td>Tiered bonus rates</td><td>✅ Singpass app</td><td>✅ 10 currencies</td></tr>
        <tr><td><strong>UOB</strong></td><td>UOB One</td><td>Up to 6% p.a.</td><td>❌ Branch visit required</td><td>Partial</td></tr>
        <tr class="dim"><td colspan="5">⚠️ Interest rates change. Verify current rates directly with each bank before opening an account.</td></tr>
      </tbody>
    </table>

    <div class="callout callout-tip">
      <div class="callout-label">💡 Quick Tip</div>
      <div class="callout-body">Set up <strong>PayNow</strong> as soon as your account is active. Linked to your mobile number or FIN, it enables instant transfers to any Singapore bank — the UPI of Singapore. Used universally for rent, hawker payments, and splitting bills.</div>
    </div>
    <div class="callout callout-mistake">
      <div class="callout-label">⚠️ Common Mistake</div>
      <div class="callout-body"><strong>Using your Indian debit or credit card for daily spending in Singapore.</strong> Foreign transaction fees of 3–3.5% apply on every transaction. On S$3,000/month of spending, that is S$90–105 quietly disappearing every month. Get a local card in your first week.</div>
    </div>
  </div>

  <!-- SECTION 2: OPEN AN ACCOUNT -->
  <div class="guide-section" id="open-account">
    <div class="section-heading"><span class="section-icon">🔓</span>How to Open a Bank Account</div>
    <div class="section-body">
      <p>Opening a bank account in Singapore is one of the first things you should do after collecting your Employment Pass card. DBS and OCBC offer <strong>fully digital account opening via Singpass</strong> — you can have a live account within the same day. UOB requires foreigners to visit a branch in person.</p>
      <p>If your EP card has not yet arrived, some banks — particularly DBS — will accept your <strong>In-Principle Approval (IPA) letter</strong> as proof of legal status. Check with the bank directly before visiting.</p>
    </div>

    <div class="section-body"><p><strong>Documents required for all banks:</strong></p></div>
    <table class="fact-table">
      <thead><tr><th>Document</th><th>Notes</th></tr></thead>
      <tbody>
        <tr><td>Valid Passport</td><td>Physical copy. Some banks accept a digital scan via app for online applications.</td></tr>
        <tr><td>Employment Pass card</td><td>Physical card preferred. If not yet issued, IPA letter may be accepted — verify with bank first.</td></tr>
        <tr><td>Proof of Singapore address</td><td>Tenancy agreement, utility bill, or employer letter. Must show your name and Singapore address.</td></tr>
        <tr><td>Singapore mobile number</td><td>Required for OTP verification and PayNow registration.</td></tr>
      </tbody>
    </table>

    <div class="section-body" style="margin-top:16px;"><p><strong>Step-by-step for DBS or OCBC (digital, recommended):</strong></p></div>
    <div class="steps">
      <div class="step">
        <div class="step-num">1</div>
        <div class="step-body">
          <div class="step-title">Set up Singpass first</div>
          <div class="step-detail">Download the Singpass app → verify identity online or at a SingPost counter. Singpass is Singapore's national digital identity — the master key for all government and banking services. Register at <a href="https://www.singpass.gov.sg" target="_blank" rel="noopener noreferrer">singpass.gov.sg</a>.</div>
        </div>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <div class="step-body">
          <div class="step-title">Download the bank app</div>
          <div class="step-detail">DBS digibank or OCBC Digital — both available on iOS and Android. For UOB, visit any UOB branch with your documents.</div>
        </div>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <div class="step-body">
          <div class="step-title">Apply with Singpass login</div>
          <div class="step-detail">In the app, select "Open Account" → "Login with Singpass". Your personal details are pre-filled from your Singpass profile. Choose your account type: Multiplier for DBS, 360 for OCBC.</div>
        </div>
      </div>
      <div class="step">
        <div class="step-num">4</div>
        <div class="step-body">
          <div class="step-title">Complete identity verification</div>
          <div class="step-detail">A face scan or brief video KYC confirms your identity. DBS may require a short video call with a banker for new EP holders — typically completed within 30 minutes during business hours.</div>
        </div>
      </div>
      <div class="step">
        <div class="step-num">5</div>
        <div class="step-body">
          <div class="step-title">Activate and set up PayNow + salary credit</div>
          <div class="step-detail">Accounts are activated within 1–3 business days. Activate your debit card, link your mobile number to PayNow via the app, and inform your HR to credit your salary to this account — salary crediting is what unlocks the bonus interest rates.</div>
        </div>
      </div>
    </div>

    <div class="callout callout-info">
      <div class="callout-label">ℹ️ Can I open an account before my EP card arrives?</div>
      <div class="callout-body">Some banks — particularly DBS — will open an account with the In-Principle Approval (IPA) letter as proof of legal status. Policies vary and change, so always call ahead before visiting. Once your EP card is issued, update your details with the bank promptly.</div>
    </div>
    <div class="callout callout-mistake">
      <div class="callout-label">⚠️ Common Mistake</div>
      <div class="callout-body"><strong>Delaying salary crediting setup.</strong> The bonus interest rates on DBS Multiplier, OCBC 360, and UOB One are only unlocked when your salary is credited to that account. Even one month of delay means a month of missed interest. Set this up in your first week — it takes five minutes with your HR team.</div>
    </div>
  </div>

  <!-- SECTION 3: REMITTANCE -->
  <div class="guide-section" id="remittance">
    <div class="section-heading"><span class="section-icon">💸</span>Sending Money to India</div>
    <div class="section-body">
      <p>Sending money from Singapore to India is something most Indians here do every month. The method you choose matters significantly — <strong>the difference between a bank transfer and a specialist service can be S$60–90 on a single S$2,000 transfer.</strong></p>
      <p>Banks charge in two ways: a fixed telegraphic transfer fee (typically S$15–50) and a hidden margin built into the exchange rate (typically 2–4% above the mid-market rate you see on Google). Specialist remittance services operate differently — they use the mid-market rate and charge only a transparent, low percentage fee.</p>
    </div>

    <div class="callout callout-teal">
      <div class="callout-label">₹ Live SGD / INR Rate</div>
      <div class="callout-body">
        <strong id="remitRateText">As of March 2026: 1 SGD ≈ ₹72 (live mid-market rate)</strong><br>
        Rates move daily. Banks apply a 2–4% markup on top of this — meaning your family receives noticeably fewer rupees per dollar than the mid-market rate shows.<br>
        <span style="font-size:11.5px;display:block;margin-top:5px;">Compare live rates before every transfer at <a href="https://www.sgdtoinr.com" target="_blank" rel="noopener noreferrer">sgdtoinr.com</a> or <a href="https://www.monito.com" target="_blank" rel="noopener noreferrer">monito.com</a>.</span>
      </div>
    </div>

    <div class="section-body" style="margin-top:16px;"><p><strong>The real cost of sending S$2,000 to India — bank vs specialist (illustrative):</strong></p></div>
    <table class="fact-table">
      <thead><tr><th>Method</th><th>Fixed Fee</th><th>FX Markup</th><th>Total Cost</th><th>Rupees Received (est.)</th></tr></thead>
      <tbody>
        <tr class="dim"><td>DBS / OCBC Bank TT</td><td>~S$20–30</td><td>~2–3%</td><td>~S$60–90</td><td>~₹139,000</td></tr>
        <tr class="highlight"><td><strong>Wise</strong></td><td>Nil</td><td>~0.5–0.6%</td><td>~S$10–12</td><td><strong>~₹141,500</strong></td></tr>
        <tr class="highlight"><td><strong>Instarem</strong></td><td>Nil</td><td>~0.25–1%</td><td>~S$5–20</td><td><strong>~₹141,000–142,000</strong></td></tr>
        <tr class="highlight"><td><strong>SingX</strong></td><td>Nil</td><td>~0.5%</td><td>~S$10</td><td><strong>~₹141,500</strong></td></tr>
        <tr class="dim"><td colspan="5">⚠️ Illustrative figures based on ~₹72/SGD. Actual rates vary daily. Always compare before transferring.</td></tr>
      </tbody>
    </table>

    <div class="section-body" style="margin-top:20px;"><p><strong>The five services Indians in Singapore rely on most:</strong></p></div>

    <div class="remit-grid">
      <div class="remit-card" style="--rc:#2D7A3A;">
        <div class="remit-name">Wise <span class="remit-badge">Best Transparency</span></div>
        <div class="remit-fee">~0.5–0.6% · Mid-market rate</div>
        <div class="remit-detail">
          <strong>Speed:</strong> Minutes to 1 business day<br>
          <strong>UPI delivery:</strong> ✅ Supported<br>
          <strong>NRE / NRO:</strong> ✅ Both supported<br>
          <strong>MAS Licensed:</strong> ✅ Major Payment Institution<br><br>
          Best for large or regular transfers. The fee is shown fully upfront before you confirm — no surprises.<br><br>
          <a href="https://wise.com/sg/" target="_blank" rel="noopener noreferrer">wise.com/sg →</a>
        </div>
      </div>
      <div class="remit-card" style="--rc:#185FA5;">
        <div class="remit-name">Instarem <span class="remit-badge remit-badge-blue">SGD-INR Specialist</span></div>
        <div class="remit-fee">~0.25–1% · Near mid-market</div>
        <div class="remit-detail">
          <strong>Speed:</strong> 1–2 business days<br>
          <strong>UPI delivery:</strong> ✅ Supported<br>
          <strong>NRE / NRO:</strong> ✅ Both supported<br>
          <strong>MAS Licensed:</strong> ✅ Singapore headquartered<br><br>
          Often competitive on the SGD→INR corridor specifically. Instarem amaze cardholders get additional discounts on transfers.<br><br>
          <a href="https://www.instarem.com/en-sg/" target="_blank" rel="noopener noreferrer">instarem.com →</a>
        </div>
      </div>
      <div class="remit-card" style="--rc:#2D7A3A;">
        <div class="remit-name">SingX <span class="remit-badge">Zero Recipient Fees</span></div>
        <div class="remit-fee">~0.5% · Zero charges to recipient</div>
        <div class="remit-detail">
          <strong>Speed:</strong> 1–3 business days<br>
          <strong>Transfer limit:</strong> Up to S$1,000,000<br>
          <strong>MAS Licensed:</strong> ✅ Singapore-based<br><br>
          SingX processes as a local Indian payment — so the recipient&rsquo;s bank charges zero receiving fees. Ideal for sending to parents whose bank deducts inward wire charges.<br><br>
          <a href="https://www.singx.co/" target="_blank" rel="noopener noreferrer">singx.co →</a>
        </div>
      </div>
      <div class="remit-card" style="--rc:#E8650A;">
        <div class="remit-name">Remitly <span class="remit-badge remit-badge-saffron">Fastest Option</span></div>
        <div class="remit-fee">Express: higher fee · Economy: lower fee</div>
        <div class="remit-detail">
          <strong>Express:</strong> Minutes to a few hours<br>
          <strong>Economy:</strong> 3–5 business days<br>
          <strong>UPI delivery:</strong> ✅ Supported<br>
          <strong>MAS Licensed:</strong> ✅<br><br>
          Use Express for urgent transfers. Use Economy for routine monthly remittances to save on fees.<br><br>
          <a href="https://www.remitly.com/sg/en/" target="_blank" rel="noopener noreferrer">remitly.com →</a>
        </div>
      </div>
      <div class="remit-card" style="--rc:#007C7C;">
        <div class="remit-name">DBS Remit <span class="remit-badge remit-badge-teal">Best for DBS Users</span></div>
        <div class="remit-fee">Competitive rates · No extra app</div>
        <div class="remit-detail">
          <strong>Speed:</strong> Same-day available<br>
          <strong>NRE / NRO:</strong> ✅ Both supported<br>
          <strong>Supports:</strong> HDFC, SBI, ICICI, Axis, Kotak<br><br>
          If you already bank with DBS, the most convenient option — no separate registration. Rates are competitive and occasionally promotional, though generally not as low as Wise or Instarem.<br><br>
          <a href="https://www.dbs.com.sg/personal/support/bank-send-remittance-dbsremit.html" target="_blank" rel="noopener noreferrer">DBS Remit →</a>
        </div>
      </div>
    </div>

    <div class="callout callout-tip">
      <div class="callout-label">💡 The Smart Approach</div>
      <div class="callout-body">Register accounts with <strong>both Wise and Instarem</strong> — takes 10 minutes each. Before every transfer above S$500, check both for the live rate. The rate difference between them shifts daily. Keeping two options ready costs nothing and consistently saves money over time.</div>
    </div>
    <div class="callout callout-mistake">
      <div class="callout-label">⚠️ Common Mistake</div>
      <div class="callout-body"><strong>Sending via bank online banking because it feels familiar.</strong> On a monthly S$2,000 remittance, choosing a bank over Wise costs approximately <strong>S$600–900 per year</strong> in avoidable fees. Small habit, significant difference over time.</div>
    </div>

    <div class="section-body" style="margin-top:14px;">
      <p><strong>All five services listed here are licensed by the Monetary Authority of Singapore (MAS)</strong> as Major Payment Institutions. Your funds are protected under Singapore financial regulation. Verify any provider at <a href="https://eservices.mas.gov.sg/fid" target="_blank" rel="noopener noreferrer">eservices.mas.gov.sg/fid</a>.</p>
    </div>
  </div>

  <!-- FAQ -->
  <div class="guide-section" id="faq">
    <div class="section-heading">❓ Frequently Asked Questions</div>
    <div class="faq-section">
      <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Which bank should I open first — DBS, OCBC, or UOB? <span class="faq-chevron">▼</span></button><div class="faq-a">Start with DBS or OCBC. Both open digitally via Singpass within the same day and have excellent apps, widespread ATMs, and competitive interest rates. DBS Multiplier and OCBC 360 are the accounts most used by Indian expats. UOB One offers the highest interest rate but requires a branch visit — add it later once you are settled in.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Can I open an account with my IPA letter before the EP card arrives? <span class="faq-chevron">▼</span></button><div class="faq-a">Some banks — particularly DBS — will open an account with the In-Principle Approval (IPA) letter as proof of legal status. Policies vary and change periodically. Always call the bank before visiting. Once your EP card is issued, update your details with the bank immediately.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Is Wise safe to use for sending money to India? <span class="faq-chevron">▼</span></button><div class="faq-a">Yes. Wise is licensed by the Monetary Authority of Singapore as a Major Payment Institution, and is also regulated by the FCA in the UK. Your funds are held in safeguarded accounts. Wise has processed billions in transfers for millions of NRIs globally and is widely trusted. You can verify their MAS licence at eservices.mas.gov.sg/fid.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Can I transfer to an NRE account from Singapore? <span class="faq-chevron">▼</span></button><div class="faq-a">Yes. Wise, Instarem, SingX, Remitly, and DBS Remit all support transfers to NRE and NRO accounts. When setting up the transfer, enter the account number and IFSC code — both account types are accepted the same way. Incorrect IFSC codes are the most common cause of failed transfers, so double-check before confirming.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">How much does it really cost to send S$2,000 to India? <span class="faq-chevron">▼</span></button><div class="faq-a">Via bank telegraphic transfer: S$20–50 fixed fee plus 2–4% FX markup — on S$2,000 you lose approximately S$60–130. Via Wise or Instarem: approximately 0.25–0.6% — on S$2,000 you pay roughly S$5–12. The difference over a year of monthly transfers is S$600–1,400. Always use a specialist remittance service for regular India transfers.</div></div>
      <div class="faq-item"><button class="faq-q" onclick="toggleFaq(this)">Where can I compare live SGD to INR rates? <span class="faq-chevron">▼</span></button><div class="faq-a">The best real-time comparison tools are sgdtoinr.com (shows live rates from DBS Remit, Instarem, SingX, HDFC, SBI, and Wise side by side) and monito.com (global comparison engine). Always check both before any transfer above S$500 — the best provider changes day to day.</div></div>
    </div>
  </div>

</div><!-- end content-area -->

<!-- Sidebar — preserved exactly including sidebar-rate-box -->
<aside class="sidebar" aria-label="Finance resources">

  <div class="sidebar-rate-box">
    <div class="sidebar-rate-label">Live SGD / INR</div>
    <div class="sidebar-rate-value" id="sidebarFxRate">₹—</div>
  </div>

  <div class="sidebar-card">
    <div class="sidebar-title">Quick Links</div>
    <a class="sidebar-link" href="#banks">🏦 Best Banks</a>
    <a class="sidebar-link" href="#open-account">🔓 Open an Account</a>
    <a class="sidebar-link" href="#remittance">💸 Send Money to India</a>
    <a class="sidebar-link" href="#faq">❓ FAQ</a>
  </div>

  <div class="sidebar-card">
    <div class="sidebar-title">Official Sources</div>
    <a class="sidebar-link ext" href="https://www.mas.gov.sg" target="_blank" rel="noopener noreferrer">🔗 MAS — Singapore Regulator</a>
    <a class="sidebar-link ext" href="https://eservices.mas.gov.sg/fid" target="_blank" rel="noopener noreferrer">🔗 Verify MAS Licence</a>
    <a class="sidebar-link ext" href="https://www.dbs.com.sg/personal/deposits/for-foreigners/new-to-singapore" target="_blank" rel="noopener noreferrer">🔗 DBS — Open Account</a>
    <a class="sidebar-link ext" href="https://www.ocbc.com/personal-banking/accounts/360-account.html" target="_blank" rel="noopener noreferrer">🔗 OCBC 360 Account</a>
    <a class="sidebar-link ext" href="https://wise.com/sg/" target="_blank" rel="noopener noreferrer">🔗 Wise Singapore</a>
    <a class="sidebar-link ext" href="https://www.instarem.com/en-sg/" target="_blank" rel="noopener noreferrer">🔗 Instarem Singapore</a>
    <a class="sidebar-link ext" href="https://www.sgdtoinr.com" target="_blank" rel="noopener noreferrer">🔗 sgdtoinr.com — Live Rates</a>
  </div>

  <div class="sidebar-card">
    <div class="sidebar-title">Explore More Guides</div>
    <a class="sidebar-link" href="/relocation/"><span class="live-dot"></span>✈️ Relocation Guide</a>
    <a class="sidebar-link" href="/housing/"><span class="live-dot"></span>🏡 Housing Guide</a>
    <a class="sidebar-link" href="/restaurants/pure-veg-jain/"><span class="live-dot"></span>🥗 Pure Veg Restaurants</a>
    <a class="sidebar-link" href="/groceries/"><span class="live-dot"></span>🛒 Indian Groceries</a>
    <a class="sidebar-link" href="/schools/"><span class="live-dot"></span>🏫 Schools Guide</a>
    <a class="sidebar-link" href="/community/"><span class="live-dot"></span>🤝 Community Groups</a>
  </div>

  <div class="sidebar-card">
    <div class="sidebar-title">Something wrong or outdated?</div>
    <p style="font-size:12px;color:var(--muted);margin-bottom:12px;line-height:1.6;">Rates and policies change. Help us keep this guide accurate for the community.</p>
    <a class="sidebar-cta" id="sidebarEmail" href="#">✉️ Email Us</a>
  </div>

  <div class="disclaimer-box">⚠️ General information only. Verify all figures — especially exchange rates, bank interest rates and fees — at official sources before making financial decisions.</div>

</aside>
</div><!-- end main-layout -->

<!-- ═══════════════════════════════════════════════════
     JOIN COMMUNITY SECTION
════════════════════════════════════════════════════ -->
<?php require $siteRoot . '/includes/footer.php'; ?>