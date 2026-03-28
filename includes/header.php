<?php
$pageTitle = $pageTitle ?? 'Default Site Title';
$metaDescription = $metaDescription ?? '';
$pageHeadMeta = $pageHeadMeta ?? '';
$pageStyles = $pageStyles ?? '';
$navActiveGroup = $navActiveGroup ?? '';
$navCurrentItem = $navCurrentItem ?? '';
$navShowFamilySoon = $navShowFamilySoon ?? false;

if (!function_exists('iis_escape_attr')) {
    function iis_escape_attr(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo iis_escape_attr($pageTitle); ?></title>
<meta name="description" content="<?php echo iis_escape_attr($metaDescription); ?>">
<?php echo $pageHeadMeta; ?>

<link rel="icon" type="image/x-icon" href="/assets/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/android-chrome-192x192.png">
<link rel="icon" type="image/png" sizes="512x512" href="/assets/android-chrome-512x512.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<?php echo $pageStyles; ?>
</head>
<body>

<div class="top-stripe" role="presentation"></div>

<nav class="site-nav" role="navigation" aria-label="Main navigation">
  <div class="nav-inner">
    <a class="nav-logo" href="/" aria-label="Indian in Singapore - Home">
      <span class="nav-logo-mark" aria-hidden="true">🇮🇳</span>
      <span class="nav-logo-text">Indian in <em>Singapore</em></span>
    </a>

    <button class="nav-hamburger" id="navToggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="navLinks">☰</button>

    <div class="nav-links" id="navLinks">
      <div class="nav-dropdown" id="dd-settle">
        <button class="<?php echo $navActiveGroup === 'settle' ? 'nav-cat nav-cat--active' : 'nav-cat'; ?>" aria-haspopup="true" aria-expanded="false" aria-controls="menu-settle">
          🏠 Settle <span class="nav-cat-arrow" aria-hidden="true">▾</span>
        </button>
        <div class="nav-dropdown-menu" id="menu-settle" role="menu">
          <span class="menu-label">Settle in Singapore</span>
          <a href="/relocation/" role="menuitem"<?php echo $navCurrentItem === 'relocation' ? ' aria-current="page"' : ''; ?>>✈️ Relocation Guide</a>
          <a href="/housing/" role="menuitem"<?php echo $navCurrentItem === 'housing' ? ' aria-current="page"' : ''; ?>>🏠 Housing Guide</a>
          <a href="/banking/" role="menuitem"<?php echo $navCurrentItem === 'banking' ? ' aria-current="page"' : ''; ?>>🏦 Banking Guide</a>
        </div>
      </div>

      <div class="nav-dropdown" id="dd-flavours">
        <button class="<?php echo $navActiveGroup === 'flavours' ? 'nav-cat nav-cat--active' : 'nav-cat'; ?>" aria-haspopup="true" aria-expanded="false" aria-controls="menu-flavours">
          🍛 Flavours <span class="nav-cat-arrow" aria-hidden="true">▾</span>
        </button>
        <div class="nav-dropdown-menu" id="menu-flavours" role="menu">
          <span class="menu-label">Food &amp; Shopping</span>
          <a href="/restaurants/pure-veg-jain/" role="menuitem"<?php echo $navCurrentItem === 'restaurants' ? ' aria-current="page"' : ''; ?>>🥗 Pure Veg &amp; Jain</a>
          <a href="/groceries/" role="menuitem"<?php echo $navCurrentItem === 'groceries' ? ' aria-current="page"' : ''; ?>>🛒 Grocery Stores</a>
        </div>
      </div>

      <div class="nav-dropdown" id="dd-family">
        <button class="<?php echo $navActiveGroup === 'family' ? 'nav-cat nav-cat--active' : 'nav-cat'; ?>" aria-haspopup="true" aria-expanded="false" aria-controls="menu-family">
          👨‍👩‍👧 Family <span class="nav-cat-arrow" aria-hidden="true">▾</span>
        </button>
        <div class="nav-dropdown-menu" id="menu-family" role="menu">
          <span class="menu-label">Family Life</span>
          <a href="/schools/" role="menuitem"<?php echo $navCurrentItem === 'schools' ? ' aria-current="page"' : ''; ?>>🏫 Schools Guide</a>
          <?php if ($navShowFamilySoon): ?>
          <a href="/childcare/" role="menuitem" class="is-soon">🧒 Childcare &amp; Activities <span class="menu-soon">Soon</span></a>
          <?php endif; ?>
        </div>
      </div>

      <div class="nav-dropdown" id="dd-community">
        <button class="<?php echo $navActiveGroup === 'community' ? 'nav-cat nav-cat--active' : 'nav-cat'; ?>" aria-haspopup="true" aria-expanded="false" aria-controls="menu-community">
          🤝 Community <span class="nav-cat-arrow" aria-hidden="true">▾</span>
        </button>
        <div class="nav-dropdown-menu" id="menu-community" role="menu">
          <span class="menu-label">Community</span>
          <a href="/community/" role="menuitem"<?php echo $navCurrentItem === 'community' ? ' aria-current="page"' : ''; ?>>🤝 Groups &amp; Associations</a>
        </div>
      </div>
    </div>

    <a class="nav-cta" href="#join-community" aria-label="Join the Indian in Singapore community - free">
      💬 Join Community
    </a>
  </div>
</nav>

<div class="ticker-wrap" role="complementary" aria-label="Live market data ticker">
  <div class="ticker-label" aria-hidden="true"><span class="ticker-label-dot"></span>Live</div>
  <div class="ticker-viewport">
    <div class="ticker-track" id="tickerTrack"><span class="ticker-loading">Loading market data…</span></div>
  </div>
</div>