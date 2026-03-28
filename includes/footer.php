<?php
$joinHeadingHtml = $joinHeadingHtml ?: 'Your Indian Community<br><span>in Singapore Starts Here</span>';
$joinDescriptionHtml = $joinDescriptionHtml ?? '';
$joinIntroHtml = $joinIntroHtml ?? '';
$joinSuccessTextHtml = $joinSuccessTextHtml ?: 'Welcome to the Indian in Singapore community. Check your inbox — and expect your WhatsApp group invite shortly.';
$joinFormSource = $joinFormSource ?: 'site-inline';
$joinErrorHtml = $joinErrorHtml ?: '⚠️ Network error - please try again';

$footerContainerClass = $footerContainerClass ?: 'footer-container';
$footerBrandDescriptionHtml = $footerBrandDescriptionHtml ?? '';
$footerBrandEmailHtml = $footerBrandEmailHtml ?: '<p style="margin-top:14px;"><a id="footerEmail" href="#" style="font-size:13px;color:rgba(255,255,255,0.55);text-decoration:none;">✉️ hey&#64;indianinsingapore.com</a></p>';
$footerColumns = $footerColumns ?: [];
$footerBottomTextHtml = $footerBottomTextHtml ?? '';
$footerBottomCalloutHtml = $footerBottomCalloutHtml ?? '';
$mailLinkMap = $mailLinkMap ?? [];

$modalDescriptionHtml = $modalDescriptionHtml ?: 'Join a growing community of Indians in Singapore. WhatsApp access, weekly guides and real tips — free, in 30 seconds.';
$modalSuccessTextHtml = $modalSuccessTextHtml ?: 'Welcome to the community. Check your inbox — and expect your WhatsApp group invite shortly.';
$modalFormSource = $modalFormSource ?: 'site-modal';
$modalErrorHtml = $modalErrorHtml ?: '⚠️ Network error - please try again';

$pageScripts = $pageScripts ?? '';

if (!function_exists('iis_escape_attr')) {
    function iis_escape_attr(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('iis_render_footer_items')) {
    function iis_render_footer_items(array $items): void
    {
        foreach ($items as $item) {
            $href = iis_escape_attr($item['href'] ?? '#');
            $id = empty($item['id']) ? '' : ' id="' . iis_escape_attr($item['id']) . '"';
            $ariaLabel = empty($item['ariaLabel']) ? '' : ' aria-label="' . iis_escape_attr($item['ariaLabel']) . '"';
            $current = !empty($item['current']) ? ' aria-current="page"' : '';
            echo '<li><a href="' . $href . '"' . $id . $ariaLabel . $current . '>' . ($item['html'] ?? '') . '</a></li>';
        }
    }
}
?>
<section class="join-section" id="join-community" aria-labelledby="join-h2">
  <div class="container">
    <div class="join-inner">
      <div class="join-copy">
        <div class="join-eyebrow">
          <span class="join-eyebrow-dot" aria-hidden="true"></span>
          Join the Community
        </div>
        <h2 class="join-h2" id="join-h2"><?php echo $joinHeadingHtml; ?></h2>
        <p class="join-desc"><?php echo $joinDescriptionHtml; ?></p>
        <?php echo $joinIntroHtml; ?>
        <div class="join-perks" role="list">
          <div class="join-perk" role="listitem"><span class="join-perk-icon" aria-hidden="true">💬</span><p class="join-perk-text"><strong>WhatsApp community access</strong> — connect with Indians across Singapore instantly</p></div>
          <div class="join-perk" role="listitem"><span class="join-perk-icon" aria-hidden="true">📬</span><p class="join-perk-text"><strong>Weekly guide alerts</strong> — be first to know when a new resource goes live</p></div>
          <div class="join-perk" role="listitem"><span class="join-perk-icon" aria-hidden="true">💡</span><p class="join-perk-text"><strong>Community tips</strong> — practical, real advice from Indians who've been there</p></div>
          <div class="join-perk" role="listitem"><span class="join-perk-icon" aria-hidden="true">🔒</span><p class="join-perk-text"><strong>Zero spam, always</strong> — your details are only ever used for community updates</p></div>
        </div>
      </div>
      <div class="join-form-card" role="complementary" aria-label="Sign up form">
        <div class="join-form-inner" id="joinFormInner">
          <h3 class="join-form-title">Join the Community — No Charges</h3>
          <p class="join-form-subtitle">One form. Guides, tips &amp; community access delivered to you.</p>
          <form class="join-form" id="joinForm" data-form-url="YOUR_GOOGLE_FORM_ACTION_URL" novalidate aria-label="Community sign-up form">
            <div class="join-field-row">
              <div class="join-field">
                <label class="join-label" for="join-name">Full Name <span aria-hidden="true">*</span></label>
                <input class="join-input" type="text" id="join-name" name="name" placeholder="Priya Sharma" autocomplete="name" required aria-required="true">
              </div>
              <div class="join-field">
                <label class="join-label" for="join-whatsapp">WhatsApp Number</label>
                <div class="join-phone-wrap">
                  <select class="join-phone-code" id="join-whatsapp-cc" name="whatsapp_cc" aria-label="Country code">
                    <option value="+65">🇸🇬 +65</option>
                    <option value="+91">🇮🇳 +91</option>
                    <option value="+1">🇺🇸 +1</option>
                    <option value="+44">🇬🇧 +44</option>
                    <option value="+61">🇦🇺 +61</option>
                    <option value="+971">🇦🇪 +971</option>
                    <option value="+60">🇲🇾 +60</option>
                    <option value="+other">🌍 Other</option>
                  </select>
                  <input class="join-input" type="tel" id="join-whatsapp" name="whatsapp" placeholder="9123 4567" autocomplete="tel" inputmode="numeric">
                </div>
              </div>
            </div>
            <div class="join-field">
              <label class="join-label" for="join-email">Email Address <span aria-hidden="true">*</span></label>
              <input class="join-input" type="email" id="join-email" name="email" placeholder="priya@example.com" autocomplete="email" required aria-required="true">
            </div>
            <div class="join-field">
              <label class="join-label" for="join-based">Where Are You Based? <span aria-hidden="true">*</span></label>
              <div class="join-select-wrap">
                <select class="join-select" id="join-based" name="based_in" required aria-required="true">
                  <option value="" disabled selected>Select your situation…</option>
                  <option value="sg-expat">🇸🇬 Living in Singapore (Expat / EP / S Pass)</option>
                  <option value="sg-pr">🇸🇬 Living in Singapore (PR)</option>
                  <option value="sg-citizen">🇸🇬 Singapore Citizen of Indian Origin</option>
                  <option value="moving-soon">✈️ Moving to Singapore soon</option>
                  <option value="india-planning">🇮🇳 Based in India — planning to move</option>
                  <option value="other">🌍 Other</option>
                </select>
              </div>
            </div>
            <input type="text" name="_honeypot" style="display:none" tabindex="-1" aria-hidden="true">
            <button class="join-submit" type="submit" aria-label="Join the Indian in Singapore community">
              <span class="join-submit-icon" aria-hidden="true">🚀</span>Join the Community
            </button>
            <p class="join-privacy" role="note">🔒 Your details are used only for community updates and your WhatsApp invite. Unsubscribe anytime.</p>
          </form>
        </div>
        <div class="join-success" id="joinSuccess" aria-live="polite" aria-atomic="true" role="status">
          <span class="join-success-icon" aria-hidden="true">🎉</span>
          <h3 class="join-success-title">You're In!</h3>
          <p class="join-success-text"><?php echo $joinSuccessTextHtml; ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

</main>

<footer class="site-footer" role="contentinfo">
  <div class="<?php echo iis_escape_attr($footerContainerClass); ?>">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="footer-logo" href="/" aria-label="Indian in Singapore - Home">
          <span class="footer-logo-flag" aria-hidden="true">🇮🇳</span>
          <span class="footer-logo-text">Indian in <em>Singapore</em></span>
        </a>
        <p class="footer-brand-desc"><?php echo $footerBrandDescriptionHtml; ?></p>
        <?php echo $footerBrandEmailHtml; ?>
      </div>

      <?php foreach ($footerColumns as $column): ?>
      <div class="footer-col">
        <div class="footer-col-header">
          <span class="footer-col-dot footer-col-dot--<?php echo strtolower(iis_escape_attr($column['title'] ?? '')); ?>" aria-hidden="true"></span>
          <span><?php echo $column['title'] ?? ''; ?></span>
        </div>
        <ul><?php iis_render_footer_items($column['items'] ?? []); ?></ul>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="footer-bottom">
      <span><?php echo $footerBottomTextHtml; ?></span>
      <span><?php echo $footerBottomCalloutHtml; ?></span>
      <span class="footer-made">Made in 🇸🇬</span>
    </div>
  </div>
</footer>

<div class="modal-overlay" id="joinModal" role="dialog" aria-modal="true" aria-labelledby="modal-h2" aria-describedby="modal-desc">
  <div class="modal-box" id="joinModalBox">
    <button class="modal-close" id="modalClose" aria-label="Close sign-up dialog">✕</button>
    <div class="modal-content">
      <div class="modal-form-inner" id="modalFormInner">
        <div class="modal-eyebrow">🇮🇳 Free Community Access</div>
        <h2 class="modal-h2" id="modal-h2">Don't Navigate<br><span>Singapore Alone</span></h2>
        <p class="modal-desc" id="modal-desc"><?php echo $modalDescriptionHtml; ?></p>

        <form class="join-form" id="modalForm" data-form-url="YOUR_GOOGLE_FORM_ACTION_URL" novalidate aria-label="Modal community sign-up form">
          <div class="join-field-row">
            <div class="join-field">
              <label class="join-label" for="modal-name">Full Name <span aria-hidden="true">*</span></label>
              <input class="join-input" type="text" id="modal-name" name="name" placeholder="Priya Sharma" autocomplete="name" required aria-required="true">
            </div>
            <div class="join-field">
              <label class="join-label" for="modal-whatsapp">WhatsApp Number</label>
              <div class="join-phone-wrap">
                <select class="join-phone-code" id="modal-whatsapp-cc" name="whatsapp_cc" aria-label="Country code">
                  <option value="+65">🇸🇬 +65</option>
                  <option value="+91">🇮🇳 +91</option>
                  <option value="+1">🇺🇸 +1</option>
                  <option value="+44">🇬🇧 +44</option>
                  <option value="+61">🇦🇺 +61</option>
                  <option value="+971">🇦🇪 +971</option>
                  <option value="+60">🇲🇾 +60</option>
                  <option value="+64">🇳🇿 +64</option>
                  <option value="+other">🌍 Other</option>
                </select>
                <input class="join-input" type="tel" id="modal-whatsapp" name="whatsapp" placeholder="9123 4567" inputmode="numeric" autocomplete="tel">
              </div>
            </div>
          </div>
          <div class="join-field">
            <label class="join-label" for="modal-email">Email Address <span aria-hidden="true">*</span></label>
            <input class="join-input" type="email" id="modal-email" name="email" placeholder="priya@example.com" autocomplete="email" required aria-required="true">
          </div>
          <div class="join-field">
            <label class="join-label" for="modal-based">Where Are You Based? <span aria-hidden="true">*</span></label>
            <div class="join-select-wrap">
              <select class="join-select" id="modal-based" name="based_in" required aria-required="true">
                <option value="" disabled selected>Select your situation…</option>
                <option value="sg-expat">🇸🇬 Living in Singapore (Expat / EP / S Pass)</option>
                <option value="sg-pr">🇸🇬 Living in Singapore (PR)</option>
                <option value="sg-citizen">🇸🇬 Singapore Citizen of Indian Origin</option>
                <option value="moving-soon">✈️ Moving to Singapore soon</option>
                <option value="india-planning">🇮🇳 Based in India - planning to move</option>
                <option value="other">🌍 Other</option>
              </select>
            </div>
          </div>
          <input type="text" name="_honeypot" style="display:none" tabindex="-1" aria-hidden="true">
          <button class="join-submit" type="submit" aria-label="Join the Indian in Singapore community">
            <span class="join-submit-icon" aria-hidden="true">🚀</span>
            Join the Community
          </button>
          <p class="join-privacy" style="font-size:10.5px;" role="note">
            🔒 Your details are used only for community updates and your WhatsApp invite. Unsubscribe anytime.
          </p>
        </form>

        <button class="modal-dismiss" id="modalDismiss" aria-label="No thanks, close this dialog">No thanks, maybe later</button>
      </div>

      <div class="join-success" id="modalSuccess" aria-live="polite" aria-atomic="true" role="status">
        <span class="join-success-icon" aria-hidden="true">🎉</span>
        <h3 class="join-success-title">You're In!</h3>
        <p class="join-success-text"><?php echo $modalSuccessTextHtml; ?></p>
      </div>
    </div>
  </div>
</div>

<script defer>
(function(){
  var toggle = document.getElementById('navToggle');
  var navLinks = document.getElementById('navLinks');
  if (!toggle || !navLinks) return;

  toggle.addEventListener('click', function(){
    var open = navLinks.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    toggle.textContent = open ? '✕' : '☰';
  });

  navLinks.querySelectorAll('a').forEach(function(a){
    a.addEventListener('click', function(){
      navLinks.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open navigation menu');
      toggle.textContent = '☰';
    });
  });

  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && navLinks.classList.contains('is-open')){
      navLinks.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.textContent = '☰';
      toggle.focus();
    }
  });

  navLinks.querySelectorAll('.nav-dropdown').forEach(function(dd){
    var btn = dd.querySelector('.nav-cat');
    if (!btn) return;
    btn.addEventListener('click', function(e){
      if (window.getComputedStyle(toggle).display !== 'none'){
        e.stopPropagation();
        var isOpen = dd.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
      }
    });
  });

  var allDropdowns = Array.from(document.querySelectorAll('.nav-dropdown'));
  var leaveTimers = new WeakMap();

  allDropdowns.forEach(function(dd){
    dd.addEventListener('mouseenter', function(){
      allDropdowns.forEach(function(other){
        if (other === dd) return;
        clearTimeout(leaveTimers.get(other));
        other.classList.remove('is-hover');
      });
      clearTimeout(leaveTimers.get(dd));
      dd.classList.add('is-hover');
    });
    dd.addEventListener('mouseleave', function(){
      var t = setTimeout(function(){ dd.classList.remove('is-hover'); }, 180);
      leaveTimers.set(dd, t);
    });
  });
}());
</script>

<script defer>
(function(){
  var addr = 'hey' + '\u0040' + 'indianinsingapore.com';
  var footerEmail = document.getElementById('footerEmail');
  if (footerEmail) {
    footerEmail.href = 'mailto:' + addr;
  }

  var mailLinkMap = <?php echo json_encode($mailLinkMap, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
  Object.keys(mailLinkMap).forEach(function(id){
    var el = document.getElementById(id);
    if (el) {
      el.href = 'mailto:' + addr + mailLinkMap[id];
    }
  });
}());
</script>

<?php echo $pageScripts; ?>

<script defer>
(function(){
  var form = document.getElementById('joinForm');
  var inner = document.getElementById('joinFormInner');
  var success = document.getElementById('joinSuccess');
  if (!form || !inner || !success) return;

  var FORM_URL = form.getAttribute('data-form-url');
  var source = <?php echo json_encode($joinFormSource, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
  var errorHtml = <?php echo json_encode($joinErrorHtml, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;

  form.addEventListener('submit', function(e){
    e.preventDefault();
    if (form.querySelector('[name="_honeypot"]').value) return;

    var nameField = document.getElementById('join-name');
    var emailField = document.getElementById('join-email');
    var basedField = document.getElementById('join-based');
    var valid = true;

    [nameField, emailField, basedField].forEach(function(field){
      if (!field) return;
      if (!field.value.trim()) {
        field.style.borderColor = '#EF4444';
        if (valid) field.focus();
        valid = false;
      } else {
        field.style.borderColor = '';
      }
    });
    if (!valid) return;

    var btn = form.querySelector('.join-submit');
    btn.disabled = true;
    btn.innerHTML = '<span style="animation:spin 0.8s linear infinite;display:inline-block">⏳</span> Sending...';

    var waCC = form.querySelector('[name="whatsapp_cc"]');
    var waNum = (document.getElementById('join-whatsapp').value || '').trim();
    var waFull = waCC && waNum ? waCC.value + ' ' + waNum : waNum;

    fetch(FORM_URL, {
      method: 'POST',
      mode: 'no-cors',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        name: nameField.value.trim(),
        email: emailField.value.trim(),
        whatsapp: waFull,
        based_in: basedField.options[basedField.selectedIndex].text,
        source: source
      })
    })
    .then(function(){
      inner.classList.add('is-hidden');
      success.classList.add('is-visible');
      success.focus();
    })
    .catch(function(){
      btn.disabled = false;
      btn.innerHTML = errorHtml;
    });
  });

  form.querySelectorAll('.join-input, .join-select').forEach(function(field){
    field.addEventListener('input', function(){ field.style.borderColor = ''; });
  });

  var style = document.createElement('style');
  style.textContent = '@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}';
  document.head.appendChild(style);
}());
</script>

<script defer>
(function(){
  var overlay = document.getElementById('joinModal');
  var closeBtn = document.getElementById('modalClose');
  var dismissBtn = document.getElementById('modalDismiss');
  var modalForm = document.getElementById('modalForm');
  var modalInner = document.getElementById('modalFormInner');
  var modalSuccess = document.getElementById('modalSuccess');
  if (!overlay) return;

  var SESSION_KEY = 'iis_modal_seen';
  var source = <?php echo json_encode($modalFormSource, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
  var errorHtml = <?php echo json_encode($modalErrorHtml, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;

  function openModal(){
    overlay.classList.add('is-visible');
    document.body.style.overflow = 'hidden';
    var first = overlay.querySelector('input:not([type=hidden])');
    if (first) setTimeout(function(){ first.focus(); }, 380);
  }

  function closeModal(){
    overlay.classList.remove('is-visible');
    document.body.style.overflow = '';
    sessionStorage.setItem(SESSION_KEY, '1');
  }

  if (!sessionStorage.getItem(SESSION_KEY)) {
    setTimeout(openModal, 10000);
  }

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (dismissBtn) dismissBtn.addEventListener('click', closeModal);

  overlay.addEventListener('click', function(e){
    if (e.target === overlay) closeModal();
  });

  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && overlay.classList.contains('is-visible')) closeModal();
  });

  overlay.addEventListener('keydown', function(e){
    if (e.key !== 'Tab' || !overlay.classList.contains('is-visible')) return;
    var focusable = Array.from(overlay.querySelectorAll('button:not([disabled]), input:not([type=hidden]), select, [tabindex]:not([tabindex="-1"])'));
    if (!focusable.length) return;
    var first = focusable[0];
    var last = focusable[focusable.length - 1];
    if (e.shiftKey) {
      if (document.activeElement === first) {
        e.preventDefault();
        last.focus();
      }
    } else if (document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  });

  if (modalForm) {
    var FORM_URL = modalForm.getAttribute('data-form-url');

    modalForm.addEventListener('submit', function(e){
      e.preventDefault();
      if (modalForm.querySelector('[name="_honeypot"]').value) return;

      var nameField = document.getElementById('modal-name');
      var emailField = document.getElementById('modal-email');
      var basedField = document.getElementById('modal-based');
      var valid = true;

      [nameField, emailField, basedField].forEach(function(field){
        if (!field) return;
        if (!field.value.trim()) {
          field.style.borderColor = '#EF4444';
          if (valid) field.focus();
          valid = false;
        } else {
          field.style.borderColor = '';
        }
      });
      if (!valid) return;

      var btn = modalForm.querySelector('.join-submit');
      btn.disabled = true;
      btn.innerHTML = '<span style="animation:spin 0.8s linear infinite;display:inline-block">⏳</span> Sending...';

      var waCC = document.getElementById('modal-whatsapp-cc');
      var waNum = (document.getElementById('modal-whatsapp').value || '').trim();
      var waFull = waCC && waNum ? waCC.value + ' ' + waNum : waNum;

      fetch(FORM_URL, {
        method: 'POST',
        mode: 'no-cors',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: nameField.value.trim(),
          email: emailField.value.trim(),
          whatsapp: waFull,
          based_in: basedField.options[basedField.selectedIndex].text,
          source: source
        })
      })
      .then(function(){
        modalInner.classList.add('is-hidden');
        modalSuccess.classList.add('is-visible');
        sessionStorage.setItem(SESSION_KEY, '1');
      })
      .catch(function(){
        btn.disabled = false;
        btn.innerHTML = errorHtml;
      });
    });

    modalForm.querySelectorAll('.join-input, .join-select').forEach(function(field){
      field.addEventListener('input', function(){ field.style.borderColor = ''; });
    });
  }
}());
</script>

</body>
</html>