<?php
/**
 * Plugin Name: Driver Onboarding – Page Mode (Ultralite + Dark BG)
 * Description: Opens the driver application on a dedicated /driver/ page (no overlay). Adds dark gradient background on /driver/, rewrites “Be a driver” links to /driver/. On submit, emails admin + user, then redirects home with success/fail popup.
 * Author: You
 */

/* ===== Config (edit if needed) ===== */
if (!defined('LSDOO_DRIVER_PATH'))  define('LSDOO_DRIVER_PATH', '/driver/'); // public driver page URL path
if (!defined('LSDOO_DEBUG'))        define('LSDOO_DEBUG', true);

/* Admin recipients (both Gmails + site Gmail) */
if (!defined('LSDOO_ADMIN_TO'))     define('LSDOO_ADMIN_TO', 'accounts@logisticsspecialist.co.uk,haseebsdata@gmail.com,logisticsspecialists.co.uk@gmail.com');
if (!defined('LSDOO_FORWARD_TO'))   define('LSDOO_FORWARD_TO', ''); // optional extra comma-separated

/* SMTP sender (Gmail app password). Outlook/Yahoo recipients: no extra setup needed */
if (!defined('LSDOO_EMAIL_FROM'))   define('LSDOO_EMAIL_FROM', 'logisticsspecialists.co.uk@gmail.com');
if (!defined('LSDOO_FROM_NAME'))    define('LSDOO_FROM_NAME', 'Logistics Specialist');
if (!defined('LSDOO_SMTP_USER'))    define('LSDOO_SMTP_USER', 'logisticsspecialists.co.uk@gmail.com');
if (!defined('LSDOO_SMTP_PASS'))    define('LSDOO_SMTP_PASS', 'ewpl cqpv pqng rkqi'); // Gmail App Password

/* Upload limits */
if (!defined('LSDOO_MAX_SIZE_MB'))  define('LSDOO_MAX_SIZE_MB', 20);
if (!defined('LSDOO_ALLOWED_EXT'))  define('LSDOO_ALLOWED_EXT', 'pdf,jpg,jpeg,png');

/* Optional secrets override file */
$__secrets = WP_CONTENT_DIR . '/mu-plugins/driver-onboarding-secrets.php';
if (file_exists($__secrets)) { include_once $__secrets; }

/** Utility: detect driver page (by slug/path) */
function lsdoo_is_driver_page(){
  if (!is_page()) return false;
  $driver_path = trim(LSDOO_DRIVER_PATH, '/');        // e.g. "driver"
  $id   = get_queried_object_id();
  $slug = $id ? get_post_field('post_name', $id) : '';
  if ($slug && trim($slug,'/') === $driver_path) return true;

  // Fallback match by request path
  $req = trailingslashit(parse_url(add_query_arg([]), PHP_URL_PATH));
  return $req === trailingslashit('/'.$driver_path.'/');
}

/* Add dark gradient background on /driver/ via body class + head CSS */
add_filter('body_class', function($classes){
  if (lsdoo_is_driver_page()) $classes[] = 'lsdoo-driver-bg';
  return $classes;
});
add_action('wp_head', function(){
  if (!lsdoo_is_driver_page()) return; ?>
  <style id="lsdoo-driver-bg-css">
    html, body.lsdoo-driver-bg{
      background: linear-gradient(180deg,#0b0f19,#0b0f19 40%,#0a0e17) fixed !important;
      min-height: 100vh;
    }
  </style>
<?php });

/* ==============================
   POST: process submission
   ============================== */
add_action('init', function () {
  if (is_admin()) return;
  if (!empty($_POST['lsdoo_nonce']) && wp_verify_nonce($_POST['lsdoo_nonce'], 'lsdoo_submit')) {
    [$ok, $errs] = lsdoo_handle_submission_ul();
    $dest = add_query_arg('applied', $ok ? 'success' : 'failed', home_url('/'));
    if (!$ok && $errs) error_log('[LSDOO-PAGE] submission errors: '.json_encode($errs));
    wp_safe_redirect($dest);
    exit;
  }
});

/* ==============================
   Homepage success/fail popup
   ============================== */
add_action('wp_footer', function () {
  if (!is_front_page() && !is_home()) return;
  $param = isset($_GET['applied']) ? strtolower(sanitize_text_field($_GET['applied'])) : '';
  if (!in_array($param, ['success', 'failed'], true)) return; ?>
  <style>
    .lsdoo-pop{position:fixed;top:26%;left:50%;transform:translateX(-50%);z-index:2147483646;background:#fff;padding:18px 22px;border-radius:14px;box-shadow:0 10px 40px rgba(0,0,0,.35);font:700 18px/1.5 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;text-align:center;max-width:90%;opacity:0;animation:lsdooIn .2s ease-out forwards}
    .lsdoo-pop.success{border:3px solid #22c55e;color:#14532d}
    .lsdoo-pop.error{border:3px solid #ef4444;color:#7f1d1d}
    .lsdoo-pop .x{position:absolute;top:8px;right:12px;font-size:20px;cursor:pointer;opacity:.7}
    .lsdoo-pop .x:hover{opacity:1}
    @keyframes lsdooIn{from{opacity:0;transform:translate(-50%,-6px)}to{opacity:1;transform:translate(-50%,0)}}
    @keyframes lsdooOut{from{opacity:1;transform:translate(-50%,0)}to{opacity:0;transform:translate(-50%,6px)}}
  </style>
  <script>
    (function(){
      const kind = <?php echo json_encode($param); ?>;
      const box = document.createElement('div');
      box.className = 'lsdoo-pop ' + (kind==='success'?'success':'error');
      box.innerHTML = (kind==='success' ? '✅ Application sent successfully' : '❌ Application failed') + '<span class="x" aria-label="Close">×</span>';
      document.body.appendChild(box);
      const close = () => { box.style.animation='lsdooOut .2s ease-in forwards'; setTimeout(()=>box.remove(), 220); };
      box.querySelector('.x').addEventListener('click', close);
      setTimeout(close, 3000);
      try{ const url = new URL(location.href); url.searchParams.delete('applied'); history.replaceState({}, '', url.toString()); }catch(_){}
    })();
  </script>
<?php });

/* =========================================================
   PAGE MODE: render the form inline on /driver/ (no overlay)
   ========================================================= */

/** Helper that builds the full form HTML */
function lsdoo_build_form_html(){
  $nonce = wp_create_nonce('lsdoo_submit');
  $max   = (int) LSDOO_MAX_SIZE_MB;
  $accept = esc_attr(implode(',', array_map(fn($e)=>'.'.$e, explode(',', LSDOO_ALLOWED_EXT))));

  ob_start(); ?>
  <style>
    /* Dark themed form to match the background */
    .lsdoo-wrap{max-width:1100px;margin:24px auto 48px;padding:0 clamp(10px,2vw,22px);font:14px/1.6 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#e5e7eb}
    .lsdoo-hdr{display:flex;gap:14px;align-items:center;justify-content:space-between;margin-bottom:14px}
    .lsdoo-title{margin:0;font-weight:800;font-size:28px}
    .lsdoo-badge{font-size:12px;background:linear-gradient(180deg,#86efac,#22c55e);color:#052e16;padding:6px 12px;border-radius:999px;font-weight:800}
    .lsdoo-card{background:linear-gradient(180deg,rgba(255,255,255,.03),rgba(255,255,255,.02));border:1px solid #1f2a44;border-radius:16px;box-shadow:0 12px 30px rgba(0,0,0,.35);overflow:hidden}
    .lsdoo-card-head{padding:22px;border-bottom:1px solid #1f2a44;background:transparent}
    .lsdoo-card-body{padding:22px}
    .lsdoo-section{font-weight:800;margin:8px 0 10px;color:#c7d2fe;letter-spacing:.2px}
    .lsdoo-grid{display:grid;gap:16px}
    @media (min-width:768px){.lsdoo-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}.lsdoo-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}}
    .lsdoo-input,.lsdoo-select,.lsdoo-textarea{width:100%;background:#0b1424;border:1px solid #1f2a44;color:#e5e7eb;padding:12px;border-radius:12px;outline:none}
    .lsdoo-textarea{min-height:100px;resize:vertical}
    .lsdoo-divider{height:1px;background:#1f2a44;margin:22px 0}
    .lsdoo-chip{display:inline-flex;align-items:center;gap:8px;background:#0b1424;border:1px solid #1f2a44;padding:10px 12px;border-radius:999px;margin:4px 6px 0 0}
    .lsdoo-btn{appearance:none;border:none;background:#22c55e;color:#052e16;font-weight:900;padding:12px 16px;border-radius:12px;cursor:pointer}
    .lsdoo-btn[disabled]{opacity:.6;cursor:not-allowed}
    .lsdoo-foot{display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;align-items:center;margin-top:22px;color:#94a3b8}
    .lsdoo-close{appearance:none;border:0;background:#0b1424;border:1px solid #1f2a44;color:#cbd5e1;padding:10px 14px;border-radius:12px;cursor:pointer;text-decoration:none}
    .lsdoo-closerow{display:flex;justify-content:flex-end;margin:8px 0 16px}
  </style>

  <div class="lsdoo-wrap">
    <div class="lsdoo-hdr">
      <div>
        <h1 class="lsdoo-title">Become a driver</h1>
        <div style="color:#94a3b8">Upload your documents to register with <strong>Logistics Specialist</strong>.</div>
      </div>
      <div style="display:flex;gap:10px;align-items:center">
        <span class="lsdoo-badge">Secure Upload</span>
      </div>
    </div>

    <div class="lsdoo-closerow">
      <a class="lsdoo-close" href="<?php echo esc_url(home_url('/')); ?>">Close & return home</a>
    </div>

    <form id="lsdoo-form" class="lsdoo-card" method="post" enctype="multipart/form-data" novalidate>
      <div class="lsdoo-card-head">
        <div class="lsdoo-section">Start your application</div>
        <div style="color:#94a3b8">Fields marked with <strong>*</strong> are required. Max <?php echo (int)$max; ?>MB per file (PDF, JPG/PNG).</div>
      </div>
      <div class="lsdoo-card-body">
        <div class="lsdoo-section">1) Personal details</div>
        <div class="lsdoo-grid lsdoo-cols-2">
          <div><label>Full name *</label><input class="lsdoo-input" name="fullName" type="text" required></div>
          <div><label>Date of birth *</label><input class="lsdoo-input" name="dob" type="date" required></div>
          <div><label>Email *</label><input class="lsdoo-input" name="email" type="email" required></div>
          <div><label>Mobile number *</label><input class="lsdoo-input" name="phone" type="tel" required></div>
        </div>
        <div class="lsdoo-grid lsdoo-cols-3" style="margin-top:12px">
          <div><label>Address line 1 *</label><input class="lsdoo-input" name="addr1" type="text" required></div>
          <div><label>Town/City *</label><input class="lsdoo-input" name="city" type="text" required></div>
          <div><label>Postcode *</label><input class="lsdoo-input" name="postcode" type="text" required></div>
        </div>

        <div class="lsdoo-divider"></div>

        <div class="lsdoo-section">2) Proof of right to work in the UK *</div>
        <div class="lsdoo-grid lsdoo-cols-2">
          <div>
            <label>Document type *</label>
            <select class="lsdoo-select" name="rtwType" required>
              <option value="">Select...</option>
              <option>UK Passport</option><option>BRP (Biometric Residence Permit)</option><option>Share Code</option><option>Other</option>
            </select>
            <span style="display:block;color:#94a3b8;font-size:12px;margin-top:4px">If using a share code, include it below.</span>
          </div>
          <div><label>Share code (optional)</label><input class="lsdoo-input" name="shareCode" type="text" placeholder="ABC-123-XYZ"></div>
        </div>
        <div class="lsdoo-grid lsdoo-cols-2" style="margin-top:8px">
          <div><label>Upload right-to-work document *</label><input class="lsdoo-input" type="file" name="rtw" accept="<?php echo esc_attr($accept); ?>" required></div>
        </div>

        <div class="lsdoo-divider"></div>

        <div class="lsdoo-section">3) Driving licence *</div>
        <div class="lsdoo-grid lsdoo-cols-3">
          <div><label>Licence number *</label><input class="lsdoo-input" name="licenceNo" type="text" required></div>
          <div><label>Licence expiry *</label><input class="lsdoo-input" name="licenceExp" type="date" required></div>
          <div><label>Entitlements</label><input class="lsdoo-input" name="entitlements" type="text" placeholder="e.g. B, C1, C"></div>
        </div>
        <div class="lsdoo-grid lsdoo-cols-2" style="margin-top:8px">
          <div><label>Licence front *</label><input class="lsdoo-input" type="file" name="licFront" accept="<?php echo esc_attr($accept); ?>" required></div>
          <div><label>Licence back *</label><input class="lsdoo-input" type="file" name="licBack" accept="<?php echo esc_attr($accept); ?>" required></div>
        </div>

        <div class="lsdoo-divider"></div>

        <div class="lsdoo-section">4) Insurance documents</div>
        <div class="lsdoo-grid lsdoo-cols-3">
          <div><label>Goods-in-Transit (GIT) insurance *</label><input class="lsdoo-input" type="file" name="gitPolicy" accept="<?php echo esc_attr($accept); ?>" required></div>
          <div><label>Public Liability (optional)</label><input class="lsdoo-input" type="file" name="plPolicy" accept="<?php echo esc_attr($accept); ?>"></div>
          <div><label>Hire &amp; Reward / Motor (optional)</label><input class="lsdoo-input" type="file" name="hireReward" accept="<?php echo esc_attr($accept); ?>"></div>
        </div>

        <div class="lsdoo-divider"></div>

        <div class="lsdoo-section">5) Vehicle details</div>
        <div class="lsdoo-grid lsdoo-cols-3">
          <div>
            <label>Vehicle type *</label>
            <select class="lsdoo-select" name="vehicleType" required>
              <option value="">Select...</option>
              <option>Small Van</option><option>SWB Van</option><option>MWB Van</option><option>LWB Van</option>
              <option>XLWB Van</option><option>Luton Van</option><option>7.5t Lorry</option><option>18t Rigid</option>
              <option>26t Rigid</option><option>44t Artic</option>
            </select>
          </div>
          <div><label>Registration *</label><input class="lsdoo-input" name="reg" type="text" required></div>
          <div><label>Year</label><input class="lsdoo-input" name="year" type="text"></div>
        </div>
        <div style="margin-top:10px">
          <label class="lsdoo-chip"><input type="checkbox" name="features[]" value="Tail lift"> Tail lift</label>
          <label class="lsdoo-chip"><input type="checkbox" name="features[]" value="Curtainside"> Curtainside</label>
          <label class="lsdoo-chip"><input type="checkbox" name="features[]" value="Box body"> Box body</label>
          <label class="lsdoo-chip"><input type="checkbox" name="features[]" value="Refrigerated"> Refrigerated</label>
          <label class="lsdoo-chip"><input type="checkbox" name="features[]" value="ADR equipped"> ADR equipped</label>
          <label class="lsdoo-chip"><input type="checkbox" name="features[]" value="ULEZ compliant"> ULEZ compliant</label>
        </div>
        <div class="lsdoo-grid lsdoo-cols-2" style="margin-top:8px">
          <div><label>Vehicle images (up to 5)</label><input class="lsdoo-input" type="file" name="vehicleImgs[]" accept=".jpg,.jpeg,.png" multiple></div>
        </div>

        <div class="lsdoo-divider"></div>

        <div class="lsdoo-section">6) Qualifications &amp; extras</div>
        <div>
          <label class="lsdoo-chip"><input type="checkbox" name="quals[]" value="ADR/Hazardous"> ADR / Hazardous</label>
          <label class="lsdoo-chip"><input type="checkbox" name="quals[]" value="HIAB"> HIAB</label>
          <label class="lsdoo-chip"><input type="checkbox" name="quals[]" value="DBS"> DBS</label>
          <label class="lsdoo-chip"><input type="checkbox" name="quals[]" value="First Aid"> First Aid</label>
          <label class="lsdoo-chip"><input type="checkbox" name="quals[]" value="Forklift"> Forklift</label>
        </div>
        <div class="lsdoo-grid lsdoo-cols-2" style="margin-top:8px">
          <div><label>Qualification certificates (optional)</label><input class="lsdoo-input" type="file" name="qualFiles[]" accept="<?php echo esc_attr($accept); ?>" multiple></div>
          <div><label>Notes (optional)</label><textarea class="lsdoo-textarea" name="notes"></textarea></div>
        </div>

        <div class="lsdoo-divider"></div>

        <div class="lsdoo-section">7) Declarations &amp; consent</div>
        <label class="lsdoo-chip"><input type="checkbox" name="confirmTrue" required> I confirm the information and documents provided are true and accurate. *</label><br>
        <label class="lsdoo-chip"><input type="checkbox" name="consentGDPR" required> I consent to processing my data for onboarding and compliance. *</label><br>
        <label class="lsdoo-chip"><input type="checkbox" name="agreeTerms" required> I agree to the Terms &amp; Privacy. *</label>

        <input type="hidden" name="lsdoo_nonce" value="<?php echo esc_attr($nonce); ?>">
        <div class="lsdoo-foot">
          <div>Your data is transmitted securely. We will verify documents before activating your account.</div>
          <button id="lsdoo-submit" class="lsdoo-btn" type="submit">Submit application</button>
        </div>
      </div>
    </form>
  </div>

  <script>
    // lock submit to avoid duplicate clicks
    (function(){
      var form = document.getElementById('lsdoo-form');
      if(!form) return;
      var locked = false, btn = document.getElementById('lsdoo-submit');
      form.addEventListener('submit', function(e){
        if(locked){ e.preventDefault(); return false; }
        locked = true;
        if(btn){ btn.disabled = true; btn.textContent = 'Submitting…'; }
      }, {passive:false});
    })();
  </script>
  <?php
  return ob_get_clean();
}

/**
 * Append/replace content on the driver page with the inline form.
 * Works even if the page is built with Elementor — we’ll prepend the form on top.
 */
add_filter('the_content', function($content){
  if (!lsdoo_is_driver_page()) return $content;
  $form = lsdoo_build_form_html();
  return $form . $content; // header/footer remain; we just add our form on top
}, 20);

/**
 * Rewrite any “Be a driver” anchor OR legacy links to the old slug to point at /driver/.
 * This keeps your existing menus/buttons working without editing them.
 */
add_action('wp_footer', function () {
  $driver = esc_js( trailingslashit( home_url( LSDOO_DRIVER_PATH ) ) );
  ?>
  <script>
    (function(){
      var TARGET = <?php echo json_encode($driver); ?>;
      var a = document.getElementsByTagName('a');
      for (var i=0;i<a.length;i++){
        var t = (a[i].textContent||'').trim().toLowerCase();
        var href = a[i].getAttribute('href')||'';
        // If anchor says "be a driver" OR contains an old /11873-2/ kind of URL, normalize it:
        if (t.includes('be a driver') || /\/\d{3,}-\d\/?$/i.test(href)){
          a[i].setAttribute('href', TARGET);
        }
      }
    })();
  </script>
  <?php
});

/* ==============================
   Email + Uploads (server side)
   ============================== */
function lsdoo_handle_submission_ul() {
  $errors = [];

  // SMTP only when sending
  add_action('phpmailer_init', function($phpmailer){
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'smtp.gmail.com';
    $phpmailer->Port       = 587;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->SMTPSecure = 'tls';
    $phpmailer->Username   = LSDOO_SMTP_USER;
    $phpmailer->Password   = LSDOO_SMTP_PASS;
    $phpmailer->setFrom(LSDOO_EMAIL_FROM, LSDOO_FROM_NAME, false);
  }, 9999);

  $allowed = array_fill_keys(array_map('trim', explode(',', strtolower(LSDOO_ALLOWED_EXT))), true);
  $limit   = (int)LSDOO_MAX_SIZE_MB * 1024 * 1024;

  $upload_dir = wp_upload_dir();
  $bucket     = trailingslashit($upload_dir['basedir']) . 'driver-apps/' . gmdate('Ymd') . '-' . wp_generate_password(8, false);
  if (!wp_mkdir_p($bucket)) $errors[] = 'Server could not create upload folder.';

  $fields = ['fullName','dob','email','phone','addr1','city','postcode','rtwType','shareCode','licenceNo','licenceExp','entitlements','vehicleType','reg','year','notes'];
  $data = [];
  foreach ($fields as $f) { $data[$f] = sanitize_text_field(wp_unslash($_POST[$f] ?? '')); }
  $features = array_map('sanitize_text_field', (array)($_POST['features'] ?? []));
  $qualsSel = array_map('sanitize_text_field', (array)($_POST['quals'] ?? []));

  $must = ['fullName','dob','email','phone','addr1','city','postcode','rtwType','licenceNo','licenceExp','vehicleType','reg'];
  foreach ($must as $m){ if (empty($data[$m])) $errors[] = 'Missing: '.$m; }
  if (!is_email($data['email'])) $errors[] = 'Invalid email';

  // Save uploads
  $attachments = [];
  $save = function($origName, $tmpPath) use ($bucket, $allowed, $limit){
    if (!is_uploaded_file($tmpPath)) return [null, 'Invalid upload'];
    if (filesize($tmpPath) > $limit) return [null, 'File exceeds '.LSDOO_MAX_SIZE_MB.'MB'];
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!$ext || !isset($allowed[$ext])) return [null, 'Unsupported file type'];
    $dest = lsdoo_ul_unique_path(trailingslashit($bucket) . sanitize_file_name($origName));
    if (!@move_uploaded_file($tmpPath, $dest)) return [null, 'Failed to save file'];
    @chmod($dest, 0644);
    return [$dest, null];
  };
  $single = ['rtw','licFront','licBack','gitPolicy','plPolicy','hireReward'];
  $multi  = ['vehicleImgs','qualFiles'];
  foreach ($single as $k){
    if (!isset($_FILES[$k]) || empty($_FILES[$k]['name'])) continue;
    $err = lsdoo_ul_files_error($_FILES[$k]['error'] ?? UPLOAD_ERR_OK);
    if ($err){ $errors[] = strtoupper($k).": $err"; continue; }
    [$p,$w] = $save($_FILES[$k]['name'], $_FILES[$k]['tmp_name']);
    if ($p) $attachments[] = $p; else $errors[] = strtoupper($k).": $w";
  }
  foreach ($multi as $k){
    if (!isset($_FILES[$k])) continue;
    $names = (array)($_FILES[$k]['name'] ?? []);
    for ($i=0; $i<count($names); $i++){
      if (empty($names[$i])) continue;
      $err = lsdoo_ul_files_error($_FILES[$k]['error'][$i] ?? UPLOAD_ERR_OK);
      if ($err){ $errors[] = strtoupper($k)."[$i]: $err"; continue; }
      [$p,$w] = $save($names[$i], $_FILES[$k]['tmp_name'][$i]);
      if ($p) $attachments[] = $p; else $errors[] = strtoupper($k)."[$i]: $w";
    }
  }

  // Admin email (HTML)
  $summary = lsdoo_ul_build_summary_table($data, $features, $qualsSel);
  $admin_subject = 'Driver Application – '.$data['fullName'].' – '.wp_parse_url(site_url(), PHP_URL_HOST);
  $admin_body = lsdoo_ul_wrap_email_html('New Driver Application', [
    'A new application was submitted on '.wp_date('Y-m-d H:i:s').'.',
    'All uploaded files are attached.'
  ], $summary, ['Logistics Specialist']);

  $headers_html = ['Content-Type: text/html; charset=UTF-8'];
  if (is_email($data['email'])) $headers_html[] = 'Reply-To: '.$data['fullName'].' <'.$data['email'].'>';
  $to = array_merge(
    array_filter(array_map('trim', explode(',', LSDOO_ADMIN_TO))),
    array_filter(array_map('trim', explode(',', LSDOO_FORWARD_TO)))
  );
  $sent_admin = false;
  if (!empty($to)) $sent_admin = wp_mail($to, $admin_subject, $admin_body, $headers_html, $attachments);

  // User confirmation (no attachments)
  if (is_email($data['email'])) {
    $user_body = lsdoo_ul_wrap_email_html('Thanks for your application', [
      'Thanks for submitting your driver application.',
      'Our team will review your details and get back to you shortly.'
    ], '', ['Best regards,','Logistics Specialist']);
    wp_mail($data['email'], 'We received your application', $user_body, ['Content-Type: text/html; charset=UTF-8']);
  }

  return [ (bool)$sent_admin, $errors ];
}

function lsdoo_ul_files_error($code) {
  switch ((int)$code) {
    case UPLOAD_ERR_OK: return null;
    case UPLOAD_ERR_INI_SIZE:
    case UPLOAD_ERR_FORM_SIZE: return 'File too large';
    case UPLOAD_ERR_PARTIAL:   return 'Upload incomplete';
    case UPLOAD_ERR_NO_FILE:   return 'No file';
    case UPLOAD_ERR_NO_TMP_DIR:return 'Server temp dir missing';
    case UPLOAD_ERR_CANT_WRITE:return 'Server cannot write file';
    case UPLOAD_ERR_EXTENSION: return 'Blocked by extension';
    default: return 'Unknown error';
  }
}
function lsdoo_ul_unique_path($path){
  if (!file_exists($path)) return $path;
  $dir = dirname($path); $name = pathinfo($path, PATHINFO_FILENAME); $ext = pathinfo($path, PATHINFO_EXTENSION);
  $i=1; do { $try = trailingslashit($dir).$name.'-'.$i.($ext?'.'.$ext:''); $i++; } while(file_exists($try));
  return $try;
}
function lsdoo_ul_wrap_email_html($title, array $introLines=[], $centerHTML='', array $outroLines=[]){
  $intro = ''; foreach ($introLines as $l){ $intro .= '<p style="margin:0 0 10px 0">'.esc_html($l).'</p>'; }
  $outro = ''; foreach ($outroLines as $l){ $outro .= '<p style="margin:10px 0 0 0">'.esc_html($l).'</p>'; }
  return '<!doctype html><html><head><meta charset="utf-8"></head><body style="font:14px/1.5 -apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#0b1220;background:#f6f7fb;padding:20px">
  <div style="max-width:680px;margin:0 auto;background:#ffffff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden">
    <div style="background:#0b0f19;color:#e5e7eb;padding:16px 18px"><h1 style="margin:0;font:600 18px/1.3 -apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif">'.esc_html($title).'</h1></div>
    <div style="padding:18px 18px 6px">'.$intro.'</div>
    '.($centerHTML?'<div style="padding:0 18px 12px">'.$centerHTML.'</div>':'').'
    <div style="padding:8px 18px 18px">'.$outro.'</div>
  </div>
  <p style="max-width:680px;margin:10px auto 0;color:#64748b">This is an automated message from '.esc_html( wp_parse_url(site_url(), PHP_URL_HOST) ).'.</p>
  </body></html>';
}
function lsdoo_ul_build_summary_table($data, $features, $qualsSel){
  $esc = function($x){ return esc_html($x ?? ''); };
  $row = function($k,$v){ return '<tr><th style="text-align:left;padding:6px 8px;background:#f3f4f6;border:1px solid #e5e7eb;width:30%">'.$k.'</th><td style="padding:6px 8px;border:1px solid #e5e7eb">'.$v.'</td></tr>'; };
  $html = '<table style="border-collapse:collapse;width:100%;font-size:13px;margin:6px 0">';
  $html .= $row('Full name', $esc($data['fullName']));
  $html .= $row('Date of birth', $esc($data['dob']));
  $html .= $row('Email', $esc($data['email']));
  $html .= $row('Mobile', $esc($data['phone']));
  $html .= $row('Address', $esc($data['addr1']));
  $html .= $row('City', $esc($data['city']));
  $html .= $row('Postcode', $esc($data['postcode']));
  $html .= $row('RTW Type', $esc($data['rtwType']));
  $html .= $row('Share Code', $esc($data['shareCode']));
  $html .= $row('Licence No', $esc($data['licenceNo']));
  $html .= $row('Licence Expiry', $esc($data['licenceExp']));
  $html .= $row('Entitlements', $esc($data['entitlements']));
  $html .= $row('Vehicle Type', $esc($data['vehicleType']));
  $html .= $row('Registration', $esc($data['reg']));
  $html .= $row('Year', $esc($data['year']));
  if (!empty($features)) $html .= $row('Vehicle Features', $esc(implode(', ', $features)));
  if (!empty($qualsSel)) $html .= $row('Qualifications', $esc(implode(', ', $qualsSel)));
  if (!empty($data['notes'])) $html .= $row('Notes', nl2br($esc($data['notes'])));
  $html .= '</table>';
  return $html;
}
