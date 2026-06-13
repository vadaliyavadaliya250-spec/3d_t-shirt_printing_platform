<?php
session_start();
include 'includes/config.php';

$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isCustomerLoggedIn()) { redirect('login.php'); }

    $cid        = $_SESSION['customer_id'];
    $color      = sanitize($conn, $_POST['color']);
    $size       = sanitize($conn, $_POST['size']);
    $text       = sanitize($conn, $_POST['print_text']);
    $qty        = (int)$_POST['quantity'];
    $print_side = sanitize($conn, $_POST['print_side']);
    $price      = ($print_side === 'Front & Back') ? 999.00 : 799.00;

    // Layout JSON (positions/sizes saved from canvas)
    $front_layout = sanitize($conn, $_POST['front_layout'] ?? '{}');
    $back_layout  = sanitize($conn, $_POST['back_layout']  ?? '{}');

    $front_image = '';
    $back_image  = '';

    // Upload front image
    if (!empty($_FILES['front_image']['name'])) {
        $upload_dir = 'uploads/tshirts/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        $ext     = strtolower(pathinfo($_FILES['front_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            if ($_FILES['front_image']['size'] <= 5 * 1024 * 1024) {
                $fname = 'front_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                if (move_uploaded_file($_FILES['front_image']['tmp_name'], $upload_dir . $fname)) {
                    $front_image = $fname;
                }
            } else { $error = "Front image exceeds 5MB limit."; }
        } else { $error = "Invalid front image format. Allowed: JPG, PNG, GIF, WEBP."; }
    }

    // Upload back image
    if (!$error && !empty($_FILES['back_image']['name'])) {
        $upload_dir = 'uploads/tshirts/';
        if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
        $ext     = strtolower(pathinfo($_FILES['back_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            if ($_FILES['back_image']['size'] <= 5 * 1024 * 1024) {
                $bname = 'back_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                if (move_uploaded_file($_FILES['back_image']['tmp_name'], $upload_dir . $bname)) {
                    $back_image = $bname;
                }
            } else { $error = "Back image exceeds 5MB limit."; }
        } else { $error = "Invalid back image format. Allowed: JPG, PNG, GIF, WEBP."; }
    }

    if (!$error) {
        $fi = sanitize($conn, $front_image);
        $bi = sanitize($conn, $back_image);
        $fl = sanitize($conn, $front_layout);
        $bl = sanitize($conn, $back_layout);

        // Check if columns exist (graceful fallback)
        $cols = mysqli_query($conn, "SHOW COLUMNS FROM T_SHIRT_PRINTING_TABLE LIKE 'print_side'");
        if (mysqli_num_rows($cols) > 0) {
            $ins = mysqli_query($conn,
                "INSERT INTO T_SHIRT_PRINTING_TABLE
                 (c_id, color, size, print_text, quantity, price, print_side, front_image, back_image)
                 VALUES ($cid,'$color','$size','$text',$qty,$price,'$print_side','$fi','$bi')");
        } else {
            $ins = mysqli_query($conn,
                "INSERT INTO T_SHIRT_PRINTING_TABLE
                 (c_id, color, size, print_text, quantity, price)
                 VALUES ($cid,'$color','$size','$text',$qty,$price)");
        }
        if ($ins) {
            $success = "T-Shirt printing order placed successfully! We will contact you shortly.";
        } else {
            $error = "Something went wrong! " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>T-Shirt Printing – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* ══════════════════════════════════════════════════════
       ROOT VARIABLES
    ══════════════════════════════════════════════════════ */
    :root {
      --brand: #7b1fa2;
      --brand-dark: #6a1b9a;
      --brand-light: #f3e5f5;
      --brand-mid: #ce93d8;
    }

    /* ══════════════════════════════════════════════════════
       GLOBAL
    ══════════════════════════════════════════════════════ */
    body { background: #f4f1f8; }
    .btn-brand { background: var(--brand); color: #fff; border: none; }
    .btn-brand:hover { background: var(--brand-dark); color: #fff; }
    .section-title { color: var(--brand); font-weight: 800; }

    /* ══════════════════════════════════════════════════════
       FORM CARD
    ══════════════════════════════════════════════════════ */
    .form-card {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(123,31,162,.10);
      padding: 28px;
    }
    .form-section {
      border-left: 4px solid var(--brand);
      padding-left: 14px;
      margin-bottom: 8px;
    }
    .form-section-title {
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .8px;
      color: var(--brand);
      margin-bottom: 12px;
    }

    /* ══════════════════════════════════════════════════════
       PRINT SIDE RADIO CARDS
    ══════════════════════════════════════════════════════ */
    .side-option { cursor: pointer; display: block; }
    .side-option input[type=radio] { display: none; }
    .side-card {
      border: 2px solid #e0d0eb;
      border-radius: 14px;
      padding: 14px 8px 10px;
      text-align: center;
      transition: all .2s;
      background: #fafafa;
    }
    .side-option input[type=radio]:checked + .side-card {
      border-color: var(--brand);
      background: var(--brand-light);
      box-shadow: 0 0 0 3px rgba(123,31,162,.18);
    }
    .side-card .s-icon { font-size: 24px; margin-bottom: 5px; }
    .side-card .s-lbl  { font-size: 12px; font-weight: 700; color: #333; }
    .side-card .s-price { font-size: 10px; color: #888; margin-top: 2px; }

    /* ══════════════════════════════════════════════════════
       UPLOAD ZONE
    ══════════════════════════════════════════════════════ */
    .upload-zone {
      border: 2px dashed var(--brand-mid);
      border-radius: 14px;
      padding: 16px 12px;
      text-align: center;
      cursor: pointer;
      background: var(--brand-light);
      transition: all .2s;
      position: relative;
      min-height: 90px;
    }
    .upload-zone:hover { border-color: var(--brand); background: #ede0f5; }
    .upload-zone input[type=file] {
      position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; z-index: 2;
    }
    .upload-thumb {
      max-width: 80px; max-height: 80px; object-fit: contain;
      border-radius: 8px; display: none; margin: 6px auto 0;
    }
    .upload-clear {
      position: absolute; top: 6px; right: 8px;
      background: #e53935; color: #fff; border: none;
      border-radius: 50%; width: 22px; height: 22px;
      font-size: 12px; line-height: 22px; text-align: center;
      cursor: pointer; display: none; z-index: 5; padding: 0;
    }

    /* ══════════════════════════════════════════════════════
       TEXT STYLE CONTROLS
    ══════════════════════════════════════════════════════ */
    .color-dot {
      width: 24px; height: 24px; border-radius: 50%;
      border: 2px solid #ddd; cursor: pointer;
      display: inline-block; transition: transform .15s;
    }
    .color-dot:hover { transform: scale(1.2); }
    .color-dot.selected { border-color: var(--brand); transform: scale(1.25); box-shadow: 0 0 0 2px var(--brand); }
    .font-btn {
      padding: 4px 10px; border: 1px solid #ddd; border-radius: 6px;
      cursor: pointer; font-size: 12px; background: #fff;
      transition: all .15s;
    }
    .font-btn:hover, .font-btn.active { background: var(--brand); color: #fff; border-color: var(--brand); }

    /* ══════════════════════════════════════════════════════
       PREVIEW PANEL (sticky right column)
    ══════════════════════════════════════════════════════ */
    #preview-panel {
      background: linear-gradient(145deg, #f0e6fa, #e8d5f5);
      border-radius: 20px;
      padding: 22px 18px 18px;
      position: sticky;
      top: 76px;
      box-shadow: 0 8px 32px rgba(123,31,162,.13);
    }
    .preview-tabs .nav-link {
      color: var(--brand); font-weight: 700; border-radius: 10px 10px 0 0;
      font-size: 13px; padding: 7px 18px;
    }
    .preview-tabs .nav-link.active {
      background: var(--brand); color: #fff; border-color: var(--brand);
    }
    .side-badge {
      display: inline-block; background: var(--brand); color: #fff;
      font-size: 9px; font-weight: 700; padding: 2px 10px;
      border-radius: 20px; letter-spacing: .6px; margin-bottom: 4px;
      text-transform: uppercase;
    }

    /* ══════════════════════════════════════════════════════
       CANVAS-BASED T-SHIRT EDITOR
    ══════════════════════════════════════════════════════ */
    .canvas-editor-wrap {
      position: relative;
      display: inline-block;
      user-select: none;
    }
    /* The actual HTML5 canvas */
    canvas.tshirt-canvas {
      display: block;
      border-radius: 6px;
      cursor: default;
      touch-action: none;
    }
    canvas.tshirt-canvas.drag-mode   { cursor: move; }
    canvas.tshirt-canvas.resize-mode { cursor: nwse-resize; }
    canvas.tshirt-canvas.rotate-mode { cursor: crosshair; }

    /* Toolbar above canvas */
    .canvas-toolbar {
      display: flex; flex-wrap: wrap; gap: 5px;
      background: rgba(255,255,255,.85);
      border-radius: 10px; padding: 7px 10px; margin-bottom: 8px;
      align-items: center;
    }
    .canvas-toolbar .tb-btn {
      border: 1px solid #ddd; background: #fff; border-radius: 7px;
      padding: 4px 9px; font-size: 11px; font-weight: 600;
      cursor: pointer; transition: all .15s; white-space: nowrap;
      display: flex; align-items: center; gap: 4px;
    }
    .canvas-toolbar .tb-btn:hover { background: var(--brand); color: #fff; border-color: var(--brand); }
    .canvas-toolbar .tb-btn.active { background: var(--brand); color: #fff; border-color: var(--brand); }
    .canvas-toolbar .tb-sep { width: 1px; height: 20px; background: #ddd; margin: 0 2px; }

    /* Position quick-buttons */
    .pos-grid {
      display: grid; grid-template-columns: repeat(3,1fr); gap: 3px;
      margin-top: 6px;
    }
    .pos-btn {
      border: 1px solid #ddd; background: #fff; border-radius: 6px;
      padding: 4px 2px; font-size: 10px; cursor: pointer;
      text-align: center; font-weight: 600; transition: all .15s;
    }
    .pos-btn:hover { background: var(--brand); color: #fff; border-color: var(--brand); }
    .pos-section-lbl {
      font-size: 10px; font-weight: 700; color: #888;
      text-transform: uppercase; letter-spacing: .5px;
      margin-bottom: 4px; margin-top: 8px;
    }

    /* Hint text below canvas */
    .canvas-hint {
      font-size: 10px; color: #999; text-align: center;
      margin-top: 4px; line-height: 1.4;
    }
    .canvas-hint i { color: var(--brand); }

    /* ══════════════════════════════════════════════════════
       SUMMARY STRIP
    ══════════════════════════════════════════════════════ */
    .sum-strip {
      background: rgba(255,255,255,.75);
      border-radius: 12px; padding: 12px 14px; margin-top: 10px;
    }
    .plabel { font-size: 10px; text-transform: uppercase; letter-spacing: .8px; color: #999; font-weight: 700; }
    .pval   { font-size: 14px; font-weight: 800; color: #333; }
    .total-big { font-size: 26px; font-weight: 900; color: var(--brand); }

    /* ══════════════════════════════════════════════════════
       STEPS & PRICING
    ══════════════════════════════════════════════════════ */
    .step-num {
      width: 32px; height: 32px; min-width: 32px;
      background: var(--brand); color: #fff; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-weight: 800; font-size: 13px;
    }
    .pricing-table td:last-child { font-weight: 800; color: var(--brand); }
    .pricing-table td:first-child { font-size: 12px; }

    /* ══════════════════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════════════════ */
    @media (max-width: 991px) {
      #preview-panel { position: static; margin-top: 0; }
    }
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<!-- ═══════════════ BANNER ═══════════════ -->
<section class="py-5 text-white text-center" style="background:linear-gradient(135deg,#4a148c,#7b1fa2,#ab47bc);">
  <div class="container">
    <div style="font-size:3rem; margin-bottom:8px;">👕</div>
    <h1 class="fw-bold mb-1">Custom T-Shirt Printing</h1>
    <p class="opacity-75 mb-0">Add logo, image &amp; text — drag to place exactly where you want!</p>
  </div>
</section>

<div class="container py-4">

  <!-- Alerts -->
  <?php if($success): ?>
    <div class="alert alert-success alert-dismissible fade show fw-semibold" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  <?php if($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4">

    <!-- ═══════════════════════════════════════
         LEFT COLUMN — ORDER FORM
    ═══════════════════════════════════════ -->
    <div class="col-lg-6 col-xl-6">
      <h4 class="fw-bold mb-3 section-title">
        <i class="bi bi-sliders2 me-2"></i>Customise Your T-Shirt
      </h4>

      <form method="POST" enctype="multipart/form-data" id="tshirtForm">
        <!-- Hidden fields for layout JSON -->
        <input type="hidden" name="front_layout" id="frontLayoutJson" value="{}">
        <input type="hidden" name="back_layout"  id="backLayoutJson"  value="{}">

        <div class="form-card">

          <!-- ── SECTION 1: Basic Options ── -->
          <div class="form-section mb-4">
            <div class="form-section-title"><i class="bi bi-palette2 me-1"></i> Basic Options</div>
            <div class="row g-3">
              <div class="col-6">
                <label class="form-label fw-semibold small">T-Shirt Color</label>
                <select name="color" id="colorSelect" class="form-select form-select-sm" required>
                  <option value="White">⬜ White</option>
                  <option value="Black">⬛ Black</option>
                  <option value="Red">🔴 Red</option>
                  <option value="Blue">🔵 Blue</option>
                  <option value="Green">🟢 Green</option>
                  <option value="Yellow">🟡 Yellow</option>
                  <option value="Navy Blue">🟦 Navy Blue</option>
                  <option value="Orange">🟠 Orange</option>
                  <option value="Purple">🟣 Purple</option>
                  <option value="Maroon">🔴 Maroon</option>
                  <option value="Grey">⬜ Grey</option>
                  <option value="Pink">🩷 Pink</option>
                </select>
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small">Size</label>
                <select name="size" id="sizeSelect" class="form-select form-select-sm" required>
                  <option value="XS">XS – Extra Small</option>
                  <option value="S">S – Small</option>
                  <option value="M" selected>M – Medium</option>
                  <option value="L">L – Large</option>
                  <option value="XL">XL – Extra Large</option>
                  <option value="XXL">XXL – Double Extra Large</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold small">Quantity</label>
                <div class="input-group input-group-sm">
                  <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)">−</button>
                  <input type="number" name="quantity" id="qtyInput" class="form-control text-center fw-bold"
                         value="1" min="1" max="500" required style="max-width:80px;">
                  <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                  <span class="input-group-text text-muted" style="font-size:11px;">Bulk 50+: ₹699/pc</span>
                </div>
              </div>
            </div>
          </div>

          <!-- ── SECTION 2: Print Side ── -->
          <div class="form-section mb-4">
            <div class="form-section-title"><i class="bi bi-front me-1"></i> Print Side</div>
            <div class="row g-2">
              <div class="col-4">
                <label class="side-option">
                  <input type="radio" name="print_side" value="Front Only" id="sideFront" checked>
                  <div class="side-card">
                    <div class="s-icon">🔵</div>
                    <div class="s-lbl">Front Only</div>
                    <div class="s-price">₹799/pc</div>
                  </div>
                </label>
              </div>
              <div class="col-4">
                <label class="side-option">
                  <input type="radio" name="print_side" value="Back Only" id="sideBack">
                  <div class="side-card">
                    <div class="s-icon">🔵</div>
                    <div class="s-lbl">Back Only</div>
                    <div class="s-price">₹799/pc</div>
                  </div>
                </label>
              </div>
              <div class="col-4">
                <label class="side-option">
                  <input type="radio" name="print_side" value="Front & Back" id="sideBoth">
                  <div class="side-card">
                    <div class="s-icon">🔵🔵</div>
                    <div class="s-lbl">Front &amp; Back</div>
                    <div class="s-price">₹999/pc</div>
                  </div>
                </label>
              </div>
            </div>
          </div>

          <!-- ── SECTION 3: Text ── -->
          <div class="form-section mb-4">
            <div class="form-section-title"><i class="bi bi-type me-1"></i> Print Text</div>
            <div class="mb-2">
              <input type="text" name="print_text" id="printText" class="form-control form-control-sm"
                     placeholder="e.g. Team Dhruvi, Sports Club 2026" maxlength="100">
              <div class="form-text">Max 100 chars. Leave blank for image-only print.</div>
            </div>
            <!-- Text Style Row -->
            <div class="row g-2 align-items-center">
              <div class="col-auto">
                <label class="form-label fw-semibold small mb-0">Font Size</label>
                <input type="range" id="txtSize" min="8" max="52" value="20" class="form-range" style="width:90px;">
                <span id="txtSizeVal" class="small fw-bold" style="color:var(--brand);">20</span>px
              </div>
              <div class="col-auto">
                <label class="form-label fw-semibold small mb-0">Style</label><br>
                <button type="button" class="font-btn" id="btnBold" onclick="toggleStyle('bold')"><b>B</b></button>
                <button type="button" class="font-btn" id="btnItalic" onclick="toggleStyle('italic')"><i>I</i></button>
              </div>
              <div class="col-auto">
                <label class="form-label fw-semibold small mb-0">Font</label><br>
                <select id="fontFamily" class="form-select form-select-sm" style="width:120px;">
                  <option value="Arial">Arial</option>
                  <option value="Georgia">Georgia</option>
                  <option value="'Courier New'">Courier New</option>
                  <option value="Impact">Impact</option>
                  <option value="Verdana">Verdana</option>
                  <option value="Tahoma">Tahoma</option>
                  <option value="'Times New Roman'">Times New Roman</option>
                </select>
              </div>
            </div>
            <!-- Text Color -->
            <div class="mt-2">
              <label class="form-label fw-semibold small mb-1">Text Color</label><br>
              <div class="d-flex gap-2 flex-wrap align-items-center">
                <?php
                $tcolors = ['#ffffff','#000000','#e53935','#1565c0','#2e7d32','#f9a825','#7b1fa2','#ff6f00','#0d47a1','#880e4f'];
                foreach($tcolors as $i=>$tc):
                ?>
                <span class="color-dot<?php echo $i===0?' selected':''; ?>"
                      style="background:<?php echo $tc; ?>;" data-color="<?php echo $tc; ?>"
                      onclick="selectTextColor(this,'<?php echo $tc; ?>')"></span>
                <?php endforeach; ?>
                <input type="color" id="customTextColor" value="#ffffff" title="Custom color"
                       style="width:30px;height:24px;border-radius:50%;border:2px solid #ddd;cursor:pointer;padding:0;"
                       onchange="selectTextColor(null,this.value)">
              </div>
            </div>
          </div>

          <!-- ── SECTION 4: Images ── -->
          <div class="form-section mb-4" id="frontUploadSection">
            <div class="form-section-title"><i class="bi bi-image me-1"></i> Front Logo / Image
              <span class="text-muted fw-normal" style="font-size:10px;">(JPG, PNG, WEBP – max 5MB)</span>
            </div>
            <div class="upload-zone" id="frontZone">
              <input type="file" name="front_image" id="frontFileInput" accept="image/*">
              <button type="button" class="upload-clear" id="frontClearBtn" onclick="clearImage('front')">×</button>
              <div id="frontPH">
                <i class="bi bi-cloud-arrow-up" style="font-size:2rem;color:var(--brand);"></i>
                <div class="small text-muted mt-1">Click to upload Front Logo / Image</div>
              </div>
              <img id="frontThumb" class="upload-thumb" alt="Front">
            </div>
            <div class="mt-2" id="frontImgControls" style="display:none;">
              <label class="form-label fw-semibold small mb-1">Image Size on T-shirt</label>
              <input type="range" id="frontImgScale" min="20" max="180" value="80" class="form-range">
              <div class="d-flex justify-content-between" style="font-size:10px;color:#888;">
                <span>Small</span><span id="frontImgScaleVal" class="fw-bold" style="color:var(--brand);">80%</span><span>Large</span>
              </div>
            </div>
          </div>

          <div class="form-section mb-4 d-none" id="backUploadSection">
            <div class="form-section-title"><i class="bi bi-image me-1"></i> Back Logo / Image
              <span class="text-muted fw-normal" style="font-size:10px;">(JPG, PNG, WEBP – max 5MB)</span>
            </div>
            <div class="upload-zone" id="backZone">
              <input type="file" name="back_image" id="backFileInput" accept="image/*">
              <button type="button" class="upload-clear" id="backClearBtn" onclick="clearImage('back')">×</button>
              <div id="backPH">
                <i class="bi bi-cloud-arrow-up" style="font-size:2rem;color:var(--brand);"></i>
                <div class="small text-muted mt-1">Click to upload Back Logo / Image</div>
              </div>
              <img id="backThumb" class="upload-thumb" alt="Back">
            </div>
            <div class="mt-2" id="backImgControls" style="display:none;">
              <label class="form-label fw-semibold small mb-1">Image Size on T-shirt</label>
              <input type="range" id="backImgScale" min="20" max="180" value="80" class="form-range">
              <div class="d-flex justify-content-between" style="font-size:10px;color:#888;">
                <span>Small</span><span id="backImgScaleVal" class="fw-bold" style="color:var(--brand);">80%</span><span>Large</span>
              </div>
            </div>
          </div>

          <!-- Alert -->
          <div class="alert alert-info py-2 small mb-3" style="font-size:12px;">
            <i class="bi bi-info-circle me-1"></i>
            Front/Back Only: <strong>₹799/pc</strong> &nbsp;·&nbsp; Front &amp; Back: <strong>₹999/pc</strong>
            &nbsp;·&nbsp; Bulk 50+: <strong>₹699/pc</strong>
          </div>

          <!-- Submit -->
          <?php if(isCustomerLoggedIn()): ?>
          <button type="submit" class="btn btn-brand btn-lg w-100 fw-bold">
            <i class="bi bi-bag-check me-2"></i>Place Printing Order
          </button>
          <?php else: ?>
          <a href="login.php" class="btn btn-primary btn-lg w-100 fw-bold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login to Place Order
          </a>
          <?php endif; ?>
        </div><!-- /form-card -->
      </form>
    </div><!-- /left col -->

    <!-- ═══════════════════════════════════════
         RIGHT COLUMN — LIVE CANVAS PREVIEW
    ═══════════════════════════════════════ -->
    <div class="col-lg-6 col-xl-6">
      <div id="preview-panel">
        <h5 class="fw-bold mb-2 text-center" style="color:var(--brand);">
          <i class="bi bi-eye me-1"></i> Live Designer Preview
        </h5>

        <!-- Front/Back Tab -->
        <ul class="nav nav-tabs preview-tabs mb-2 justify-content-center">
          <li class="nav-item">
            <button class="nav-link active" id="tabFront" onclick="switchPreviewTab('front')">
              <i class="bi bi-front me-1"></i>Front
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link" id="tabBack" onclick="switchPreviewTab('back')">
              <i class="bi bi-back me-1"></i>Back
            </button>
          </li>
        </ul>

        <!-- Canvas Toolbar -->
        <div class="canvas-toolbar">
          <!-- Mode buttons -->
          <button type="button" class="tb-btn active" id="modeMove" onclick="setMode('move')" title="Move element">
            <i class="bi bi-arrows-move"></i> Move
          </button>
          <button type="button" class="tb-btn" id="modeResize" onclick="setMode('resize')" title="Resize element">
            <i class="bi bi-arrows-angle-expand"></i> Resize
          </button>
          <button type="button" class="tb-btn" id="modeRotate" onclick="setMode('rotate')" title="Rotate element">
            <i class="bi bi-arrow-clockwise"></i> Rotate
          </button>
          <div class="tb-sep"></div>
          <!-- Quick position buttons -->
          <button type="button" class="tb-btn" onclick="snapPosition('top-center')" title="Snap to top-center">
            <i class="bi bi-align-top"></i>
          </button>
          <button type="button" class="tb-btn" onclick="snapPosition('center')" title="Center on T-shirt">
            <i class="bi bi-align-center"></i>
          </button>
          <button type="button" class="tb-btn" onclick="snapPosition('bottom-center')" title="Snap to bottom-center">
            <i class="bi bi-align-bottom"></i>
          </button>
          <div class="tb-sep"></div>
          <button type="button" class="tb-btn" onclick="snapPosition('left-center')" title="Left align">
            <i class="bi bi-align-start"></i>
          </button>
          <button type="button" class="tb-btn" onclick="snapPosition('right-center')" title="Right align">
            <i class="bi bi-align-end"></i>
          </button>
          <div class="tb-sep"></div>
          <button type="button" class="tb-btn" onclick="resetCanvas()" title="Reset all positions">
            <i class="bi bi-arrow-counterclockwise"></i> Reset
          </button>
        </div>

        <!-- Selected element indicator -->
        <div id="selectedIndicator" class="text-center mb-1" style="font-size:11px;color:var(--brand);font-weight:700;min-height:16px;"></div>

        <!-- Front Canvas -->
        <div id="pvFront" class="text-center">
          <div class="side-badge">FRONT VIEW</div>
          <div class="canvas-editor-wrap" id="frontEditorWrap">
            <canvas id="canvasFront" class="tshirt-canvas"></canvas>
          </div>
        </div>

        <!-- Back Canvas -->
        <div id="pvBack" class="text-center d-none">
          <div class="side-badge">BACK VIEW</div>
          <div class="canvas-editor-wrap" id="backEditorWrap">
            <canvas id="canvasBack" class="tshirt-canvas"></canvas>
          </div>
        </div>

        <!-- Canvas Hint -->
        <div class="canvas-hint">
          <i class="bi bi-hand-index-thumb"></i>
          <strong>Click</strong> image or text to select &nbsp;·&nbsp;
          <strong>Drag</strong> to move &nbsp;·&nbsp; Use toolbar to resize/rotate
          &nbsp;·&nbsp; <strong>Double-click</strong> to deselect
        </div>

        <!-- Summary -->
        <div class="sum-strip mt-3">
          <div class="row g-2 text-center mb-2">
            <div class="col-3"><div class="plabel">Color</div><div class="pval" id="sumColor">White</div></div>
            <div class="col-3"><div class="plabel">Size</div><div class="pval" id="sumSize">M</div></div>
            <div class="col-3"><div class="plabel">Side</div><div class="pval" id="sumSide" style="font-size:11px;">Front Only</div></div>
            <div class="col-3"><div class="plabel">Qty</div><div class="pval" id="sumQty">1</div></div>
          </div>
          <hr class="my-2">
          <div class="d-flex justify-content-between align-items-center">
            <div><div class="plabel">Unit Price</div><div class="pval" id="sumUnit">₹799</div></div>
            <div class="text-end"><div class="plabel">Total</div><div class="total-big" id="sumTotal">₹799</div></div>
          </div>
        </div>

        <!-- How it Works -->
        <div class="mt-3">
          <div class="fw-bold small mb-2" style="color:var(--brand);">How It Works</div>
          <div class="d-flex gap-2 mb-1 align-items-start">
            <div class="step-num">1</div>
            <div class="small"><strong>Design</strong> – Pick color, upload image, type text, drag to position on canvas</div>
          </div>
          <div class="d-flex gap-2 mb-1 align-items-start">
            <div class="step-num">2</div>
            <div class="small"><strong>Order</strong> – Submit. Our team will call to confirm details</div>
          </div>
          <div class="d-flex gap-2 align-items-start">
            <div class="step-num">3</div>
            <div class="small"><strong>Print &amp; Deliver</strong> – High-quality print in 3–5 days. Free delivery in Ahmedabad</div>
          </div>
        </div>

        <!-- Pricing -->
        <div class="card border-0 mt-3" style="background:rgba(255,255,255,.8);border-radius:12px;">
          <div class="card-body py-2 px-3">
            <div class="fw-bold small mb-1" style="color:var(--brand);">Pricing</div>
            <table class="table table-sm mb-0 pricing-table" style="font-size:12px;">
              <tr><td>Front or Back Print</td><td>₹799/pc</td></tr>
              <tr><td>Front &amp; Back Print</td><td>₹999/pc</td></tr>
              <tr><td>Bulk 50+ pcs</td><td>₹699/pc</td></tr>
              <tr><td>Delivery</td><td class="text-success fw-bold">Free</td></tr>
            </table>
          </div>
        </div>
      </div><!-- /preview-panel -->
    </div><!-- /right col -->

  </div><!-- /row -->
</div><!-- /container -->

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* =====================================================================
   DHRUVI SPORTS — T-SHIRT CANVAS DESIGNER
   Full drag / resize / rotate for image + text on HTML5 Canvas
   ===================================================================== */

/* ── Color maps ── */
const SHIRT_COLORS = {
  'White':'#f8f8f8','Black':'#1a1a1a','Red':'#c62828','Blue':'#1565c0',
  'Green':'#2e7d32','Yellow':'#f9a825','Navy Blue':'#0d1b4b','Orange':'#e65100',
  'Purple':'#6a1b9a','Maroon':'#7b0000','Grey':'#78909c','Pink':'#e91e8c'
};
const DARK_SHIRTS = ['Black','Navy Blue','Maroon','Purple'];

/* ── Canvas setup ── */
const CANVAS_W = 300;
const CANVAS_H = 340;

// T-shirt body polygon (scale from 200×220 to 300×340)
const SX = CANVAS_W / 200;
const SY = CANVAS_H / 220;

// Print zone: the chest area where design lives
// In SVG coords: x≈67–133, y≈60–143 → canvas coords:
const ZONE = {
  x: Math.round(67  * SX),
  y: Math.round(60  * SY),
  w: Math.round(66  * SX),
  h: Math.round(83  * SY)
};

/* ── State ── */
let currentTab = 'front';  // 'front' | 'back'
let mode = 'move';         // 'move' | 'resize' | 'rotate'
let selectedEl = null;     // 'image' | 'text' | null

// Per-side state
const state = {
  front: {
    imgSrc: null, imgObj: null,
    imgEl: { x: ZONE.x + ZONE.w/2, y: ZONE.y + ZONE.h*0.3, w: ZONE.w * 0.7, h: ZONE.w * 0.7, rot: 0 },
    txtEl: { x: ZONE.x + ZONE.w/2, y: ZONE.y + ZONE.h*0.75, rot: 0 },
    imgVisible: false, txtVisible: false
  },
  back: {
    imgSrc: null, imgObj: null,
    imgEl: { x: ZONE.x + ZONE.w/2, y: ZONE.y + ZONE.h*0.3, w: ZONE.w * 0.7, h: ZONE.w * 0.7, rot: 0 },
    txtEl: { x: ZONE.x + ZONE.w/2, y: ZONE.y + ZONE.h*0.75, rot: 0 },
    imgVisible: false, txtVisible: false
  }
};

// Text styling
let textConfig = {
  text: '', size: 20, color: '#ffffff',
  bold: false, italic: false, font: 'Arial'
};
let imgScales = { front: 80, back: 80 };

/* ── Canvas & Context references ── */
const cvsFront = document.getElementById('canvasFront');
const cvsBack  = document.getElementById('canvasBack');
cvsFront.width  = cvsBack.width  = CANVAS_W;
cvsFront.height = cvsBack.height = CANVAS_H;
const ctxF = cvsFront.getContext('2d');
const ctxB = cvsBack.getContext('2d');

function getCtx() { return currentTab === 'front' ? ctxF : ctxB; }
function getCvs() { return currentTab === 'front' ? cvsFront : cvsBack; }
function getSt()  { return state[currentTab]; }

/* ── T-Shirt silhouette path ── */
function buildShirtPath(ctx) {
  // Scale SVG path: M60,30 Q80,10 100,10 Q120,10 140,30 L185,60 L165,80 L155,70 L155,200 L45,200 L45,70 L35,80 L15,60 Z
  ctx.beginPath();
  ctx.moveTo(60*SX, 30*SY);
  ctx.quadraticCurveTo(80*SX,10*SY, 100*SX,10*SY);
  ctx.quadraticCurveTo(120*SX,10*SY, 140*SX,30*SY);
  ctx.lineTo(185*SX, 60*SY);
  ctx.lineTo(165*SX, 80*SY);
  ctx.lineTo(155*SX, 70*SY);
  ctx.lineTo(155*SX, 200*SY);
  ctx.lineTo(45*SX,  200*SY);
  ctx.lineTo(45*SX,  70*SY);
  ctx.lineTo(35*SX,  80*SY);
  ctx.lineTo(15*SX,  60*SY);
  ctx.closePath();
}

/* ── Main render function ── */
function render(side) {
  const ctx = side === 'front' ? ctxF : ctxB;
  const cvs = side === 'front' ? cvsFront : cvsBack;
  const st  = state[side];
  const colorVal = document.getElementById('colorSelect').value;
  const shirtFill = SHIRT_COLORS[colorVal] || '#f8f8f8';
  const isDark = DARK_SHIRTS.includes(colorVal);

  ctx.clearRect(0, 0, CANVAS_W, CANVAS_H);

  // ── Draw shirt body ──
  buildShirtPath(ctx);
  ctx.fillStyle = shirtFill;
  ctx.fill();
  ctx.strokeStyle = '#bbb';
  ctx.lineWidth = 1.5;
  ctx.stroke();

  // Sleeve shading
  ctx.save();
  ctx.globalAlpha = 0.06;
  ctx.fillStyle = '#000';
  ctx.beginPath();
  ctx.moveTo(60*SX,30*SY); ctx.lineTo(35*SX,80*SY); ctx.lineTo(45*SX,70*SY); ctx.lineTo(55*SX,55*SY);
  ctx.closePath(); ctx.fill();
  ctx.beginPath();
  ctx.moveTo(140*SX,30*SY); ctx.lineTo(165*SX,80*SY); ctx.lineTo(155*SX,70*SY); ctx.lineTo(145*SX,55*SY);
  ctx.closePath(); ctx.fill();
  ctx.globalAlpha = 1; ctx.restore();

  // Collar
  ctx.beginPath();
  if (side === 'front') {
    ctx.moveTo(80*SX,30*SY); ctx.quadraticCurveTo(100*SX,50*SY, 120*SX,30*SY);
  } else {
    ctx.moveTo(80*SX,30*SY); ctx.quadraticCurveTo(100*SX,20*SY, 120*SX,30*SY);
  }
  ctx.strokeStyle = '#aaa'; ctx.lineWidth = 2; ctx.stroke();

  // Bottom shadow
  ctx.fillStyle = 'rgba(0,0,0,0.03)';
  ctx.fillRect(45*SX, 195*SY, 110*SX, 10*SY);

  // ── Clip to shirt body for design elements ──
  ctx.save();
  buildShirtPath(ctx);
  ctx.clip();

  // ── Draw Image ──
  if (st.imgVisible && st.imgObj) {
    const el = st.imgEl;
    ctx.save();
    ctx.translate(el.x, el.y);
    ctx.rotate(el.rot);
    ctx.drawImage(st.imgObj, -el.w/2, -el.h/2, el.w, el.h);
    ctx.restore();
  }

  // ── Draw Text ──
  if (st.txtVisible && textConfig.text.trim()) {
    const el = st.txtEl;
    ctx.save();
    ctx.translate(el.x, el.y);
    ctx.rotate(el.rot);
    const weight = textConfig.bold ? 'bold ' : '';
    const style  = textConfig.italic ? 'italic ' : '';
    ctx.font = `${style}${weight}${textConfig.size}px ${textConfig.font}`;
    ctx.fillStyle   = textConfig.color;
    ctx.textAlign   = 'center';
    ctx.textBaseline = 'middle';

    // Shadow for readability
    ctx.shadowColor   = isDark ? 'rgba(255,255,255,0.15)' : 'rgba(0,0,0,0.25)';
    ctx.shadowBlur    = 4;
    ctx.shadowOffsetX = 1; ctx.shadowOffsetY = 1;
    ctx.fillText(textConfig.text, 0, 0);
    ctx.restore();
  }

  ctx.restore(); // end clip

  // ── Draw selection handles ──
  if (side === currentTab) {
    drawHandles(ctx, st);
  }

  // ── Print zone dashed guide ── (subtle, only when nothing selected)
  if (!selectedEl) {
    ctx.save();
    ctx.setLineDash([4,4]);
    ctx.strokeStyle = 'rgba(123,31,162,0.2)';
    ctx.lineWidth = 1;
    ctx.strokeRect(ZONE.x, ZONE.y, ZONE.w, ZONE.h);
    ctx.setLineDash([]);
    ctx.restore();
  }
}

function renderAll() {
  render('front');
  render('back');
  updateSummary();
  saveLayoutJSON();
}

/* ── Draw selection handles ── */
const HANDLE_R = 6;
function drawHandles(ctx, st) {
  if (!selectedEl) return;
  const el = selectedEl === 'image' ? st.imgEl : st.txtEl;
  const isImg = selectedEl === 'image';

  ctx.save();
  ctx.translate(el.x, el.y);
  ctx.rotate(el.rot);

  if (isImg) {
    const hw = el.w/2, hh = el.h/2;
    // Bounding box
    ctx.setLineDash([4,3]);
    ctx.strokeStyle = '#7b1fa2';
    ctx.lineWidth = 1.5;
    ctx.strokeRect(-hw, -hh, el.w, el.h);
    ctx.setLineDash([]);

    // Corner handles (resize)
    const corners = [[-hw,-hh],[hw,-hh],[hw,hh],[-hw,hh]];
    corners.forEach(([cx,cy]) => {
      ctx.beginPath(); ctx.arc(cx,cy,HANDLE_R,0,Math.PI*2);
      ctx.fillStyle='#7b1fa2'; ctx.fill();
      ctx.strokeStyle='#fff'; ctx.lineWidth=1.5; ctx.stroke();
    });

    // Top-center rotate handle
    ctx.beginPath(); ctx.arc(0,-hh-18,HANDLE_R,0,Math.PI*2);
    ctx.fillStyle='#e91e63'; ctx.fill();
    ctx.strokeStyle='#fff'; ctx.lineWidth=1.5; ctx.stroke();

    // Rotation line
    ctx.beginPath(); ctx.moveTo(0,-hh); ctx.lineTo(0,-hh-12);
    ctx.strokeStyle='#e91e63'; ctx.lineWidth=1.5; ctx.stroke();

  } else {
    // Text selection indicator
    const tw = ctx.measureText ? Math.min(Math.max(ctx.measureText(textConfig.text).width + 16, 40), ZONE.w) : 80;
    const th = textConfig.size + 8;
    ctx.setLineDash([3,3]);
    ctx.strokeStyle='#7b1fa2'; ctx.lineWidth=1.5;
    ctx.strokeRect(-tw/2,-th/2,tw,th);
    ctx.setLineDash([]);

    // Move handle (center dot)
    ctx.beginPath(); ctx.arc(0,0,5,0,Math.PI*2);
    ctx.fillStyle='#7b1fa2'; ctx.fill();

    // Rotate handle
    ctx.beginPath(); ctx.arc(0,-th/2-16,HANDLE_R,0,Math.PI*2);
    ctx.fillStyle='#e91e63'; ctx.fill();
    ctx.strokeStyle='#fff'; ctx.lineWidth=1.5; ctx.stroke();
    ctx.beginPath(); ctx.moveTo(0,-th/2); ctx.lineTo(0,-th/2-10);
    ctx.strokeStyle='#e91e63'; ctx.lineWidth=1.5; ctx.stroke();
  }

  ctx.restore();
}

/* ── Hit testing ── */
function hitTestElement(x, y, el, isImg, ctx) {
  // Transform point to element's local space
  const dx = x - el.x, dy = y - el.y;
  const cos = Math.cos(-el.rot), sin = Math.sin(-el.rot);
  const lx = dx*cos - dy*sin, ly = dx*sin + dy*cos;

  if (isImg) {
    const hw = el.w/2, hh = el.h/2;
    // Resize corner handles?
    const corners = [[-hw,-hh],[hw,-hh],[hw,hh],[-hw,hh]];
    for (const [cx,cy] of corners) {
      if (Math.hypot(lx-cx,ly-cy) <= HANDLE_R+3) return 'resize';
    }
    // Rotate handle?
    if (Math.hypot(lx,ly+hh+18) <= HANDLE_R+4) return 'rotate';
    // Body?
    if (lx>=-hw && lx<=hw && ly>=-hh && ly<=hh) return 'move';
  } else {
    // Text element
    const tw = 80, th = textConfig.size + 8;
    // Rotate handle?
    if (Math.hypot(lx, ly + th/2 + 16) <= HANDLE_R+4) return 'rotate';
    // Body?
    if (lx>=-tw/2 && lx<=tw/2 && ly>=-th/2 && ly<=th/2) return 'move';
  }
  return null;
}

/* ── Drag state ── */
let drag = {
  active: false,
  type: null,      // 'move'|'resize'|'rotate'
  which: null,     // 'image'|'text'
  startX: 0, startY: 0,
  origEl: null,
  startAngle: 0
};

function getCanvasPos(e, cvs) {
  const rect = cvs.getBoundingClientRect();
  const scaleX = cvs.width  / rect.width;
  const scaleY = cvs.height / rect.height;
  const clientX = e.touches ? e.touches[0].clientX : e.clientX;
  const clientY = e.touches ? e.touches[0].clientY : e.clientY;
  return {
    x: (clientX - rect.left) * scaleX,
    y: (clientY - rect.top)  * scaleY
  };
}

function onPointerDown(e) {
  e.preventDefault();
  const cvs = getCvs();
  const st  = getSt();
  const pos = getCanvasPos(e, cvs);
  const x = pos.x, y = pos.y;

  // Try hitting image first, then text
  let hit = null, which = null;

  if (st.imgVisible && st.imgObj) {
    hit = hitTestElement(x, y, st.imgEl, true, getCtx());
    if (hit) which = 'image';
  }
  if (!hit && st.txtVisible && textConfig.text.trim()) {
    hit = hitTestElement(x, y, st.txtEl, false, getCtx());
    if (hit) which = 'text';
  }

  // If clicking empty space: deselect
  if (!hit) {
    selectedEl = null;
    document.getElementById('selectedIndicator').textContent = '';
    render(currentTab);
    return;
  }

  // Select element
  selectedEl = which;
  updateSelectedIndicator();

  const el = which === 'image' ? st.imgEl : st.txtEl;

  // Override mode if directly hitting resize/rotate handle
  let actionType = hit === 'move' ? mode : hit;

  drag.active = true;
  drag.type   = actionType;
  drag.which  = which;
  drag.startX = x;
  drag.startY = y;
  drag.origEl = { ...el };
  drag.startAngle = Math.atan2(y - el.y, x - el.x) - el.rot;

  render(currentTab);
}

function onPointerMove(e) {
  if (!drag.active) return;
  e.preventDefault();
  const cvs = getCvs();
  const st  = getSt();
  const pos = getCanvasPos(e, cvs);
  const x = pos.x, y = pos.y;
  const el = drag.which === 'image' ? st.imgEl : st.txtEl;

  if (drag.type === 'move') {
    el.x = drag.origEl.x + (x - drag.startX);
    el.y = drag.origEl.y + (y - drag.startY);
    // Clamp within shirt body roughly
    el.x = Math.max(20, Math.min(CANVAS_W - 20, el.x));
    el.y = Math.max(20, Math.min(CANVAS_H - 20, el.y));

  } else if (drag.type === 'resize' && drag.which === 'image') {
    const dx = x - el.x, dy = y - el.y;
    const dist = Math.hypot(dx, dy);
    const minS = 20, maxS = ZONE.w * 2;
    const newSize = Math.max(minS, Math.min(maxS, dist * 1.4));
    el.w = newSize;
    el.h = newSize;

  } else if (drag.type === 'rotate') {
    const angle = Math.atan2(y - el.y, x - el.x);
    el.rot = angle - drag.startAngle;
  }

  render(currentTab);
}

function onPointerUp(e) {
  if (!drag.active) return;
  drag.active = false;
  saveLayoutJSON();
}

function onDblClick(e) {
  selectedEl = null;
  document.getElementById('selectedIndicator').textContent = '';
  render(currentTab);
}

// Bind events to both canvases
[cvsFront, cvsBack].forEach(cvs => {
  cvs.addEventListener('mousedown',  onPointerDown, { passive:false });
  cvs.addEventListener('mousemove',  onPointerMove, { passive:false });
  cvs.addEventListener('mouseup',    onPointerUp);
  cvs.addEventListener('touchstart', onPointerDown, { passive:false });
  cvs.addEventListener('touchmove',  onPointerMove, { passive:false });
  cvs.addEventListener('touchend',   onPointerUp);
  cvs.addEventListener('dblclick',   onDblClick);
});

/* ── Cursor update on hover ── */
[cvsFront, cvsBack].forEach(cvs => {
  cvs.addEventListener('mousemove', function(e) {
    if (drag.active) return;
    const st  = state[currentTab];
    const pos = getCanvasPos(e, cvs);
    let cursor = 'default';
    if (selectedEl) {
      const el = selectedEl==='image' ? st.imgEl : st.txtEl;
      const hit = hitTestElement(pos.x, pos.y, el, selectedEl==='image', getCtx());
      if (hit === 'resize') cursor = 'nwse-resize';
      else if (hit === 'rotate') cursor = 'crosshair';
      else if (hit === 'move') cursor = mode === 'move' ? 'move' : (mode==='resize'?'nwse-resize':'crosshair');
    } else {
      // Hover check
      if (st.imgVisible && st.imgObj && hitTestElement(pos.x,pos.y,st.imgEl,true,getCtx())) cursor='pointer';
      else if (st.txtVisible && hitTestElement(pos.x,pos.y,st.txtEl,false,getCtx())) cursor='pointer';
    }
    cvs.style.cursor = cursor;
  });
});

/* ── Mode switching ── */
function setMode(m) {
  mode = m;
  ['modeMove','modeResize','modeRotate'].forEach(id => document.getElementById(id).classList.remove('active'));
  document.getElementById('mode'+m.charAt(0).toUpperCase()+m.slice(1)).classList.add('active');
}

/* ── Snap positions ── */
function snapPosition(pos) {
  const st = getSt();
  const el = selectedEl ? (selectedEl==='image' ? st.imgEl : st.txtEl) : null;

  // If nothing selected, snap both
  const targets = el ? [el] : [st.imgEl, st.txtEl];
  const zCx = ZONE.x + ZONE.w/2;
  const zCy = ZONE.y + ZONE.h/2;

  targets.forEach(t => {
    if (pos === 'center')        { t.x = zCx; t.y = zCy; }
    else if (pos === 'top-center')    { t.x = zCx; t.y = ZONE.y + 20; }
    else if (pos === 'bottom-center') { t.x = zCx; t.y = ZONE.y + ZONE.h - 20; }
    else if (pos === 'left-center')   { t.x = ZONE.x + 20; t.y = zCy; }
    else if (pos === 'right-center')  { t.x = ZONE.x + ZONE.w - 20; t.y = zCy; }
  });
  renderAll();
}

function resetCanvas() {
  const st = getSt();
  st.imgEl = { x: ZONE.x + ZONE.w/2, y: ZONE.y + ZONE.h*0.3, w: ZONE.w*0.7, h: ZONE.w*0.7, rot:0 };
  st.txtEl = { x: ZONE.x + ZONE.w/2, y: ZONE.y + ZONE.h*0.75, rot:0 };
  selectedEl = null;
  document.getElementById('selectedIndicator').textContent = '';
  renderAll();
}

/* ── Tab switching ── */
function switchPreviewTab(side) {
  currentTab = side;
  selectedEl = null;
  document.getElementById('selectedIndicator').textContent = '';
  const isFront = side === 'front';
  document.getElementById('pvFront').classList.toggle('d-none', !isFront);
  document.getElementById('pvBack').classList.toggle('d-none', isFront);
  document.getElementById('tabFront').classList.toggle('active', isFront);
  document.getElementById('tabBack').classList.toggle('active', !isFront);
  render(side);
}

/* ── Form control handlers ── */
document.getElementById('colorSelect').addEventListener('change', () => renderAll());
document.getElementById('sizeSelect').addEventListener('change', () => updateSummary());
document.getElementById('qtyInput').addEventListener('input', () => updateSummary());

document.getElementById('printText').addEventListener('input', function() {
  textConfig.text = this.value;
  const hasTxt = this.value.trim().length > 0;
  state.front.txtVisible = hasTxt;
  state.back.txtVisible  = hasTxt;
  renderAll();
});

document.getElementById('txtSize').addEventListener('input', function() {
  textConfig.size = parseInt(this.value);
  document.getElementById('txtSizeVal').textContent = this.value;
  renderAll();
});

document.getElementById('fontFamily').addEventListener('change', function() {
  textConfig.font = this.value;
  renderAll();
});

document.getElementById('frontImgScale').addEventListener('input', function() {
  imgScales.front = parseInt(this.value);
  document.getElementById('frontImgScaleVal').textContent = this.value + '%';
  if (state.front.imgObj) {
    const base = ZONE.w * 0.7;
    const scale = imgScales.front / 80;
    state.front.imgEl.w = base * scale;
    state.front.imgEl.h = base * scale;
  }
  renderAll();
});

document.getElementById('backImgScale').addEventListener('input', function() {
  imgScales.back = parseInt(this.value);
  document.getElementById('backImgScaleVal').textContent = this.value + '%';
  if (state.back.imgObj) {
    const base = ZONE.w * 0.7;
    const scale = imgScales.back / 80;
    state.back.imgEl.w = base * scale;
    state.back.imgEl.h = base * scale;
  }
  renderAll();
});

// Print side
document.querySelectorAll('input[name=print_side]').forEach(r => {
  r.addEventListener('change', function() {
    updateSideUI();
    updateSummary();
  });
});

/* ── Text style toggles ── */
function toggleStyle(style) {
  if (style === 'bold') {
    textConfig.bold = !textConfig.bold;
    document.getElementById('btnBold').classList.toggle('active', textConfig.bold);
  } else {
    textConfig.italic = !textConfig.italic;
    document.getElementById('btnItalic').classList.toggle('active', textConfig.italic);
  }
  renderAll();
}

function selectTextColor(el, color) {
  textConfig.color = color;
  document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('selected'));
  if (el) el.classList.add('selected');
  renderAll();
}

/* ── Image upload ── */
document.getElementById('frontFileInput').addEventListener('change', function() {
  loadImage(this, 'front');
});
document.getElementById('backFileInput').addEventListener('change', function() {
  loadImage(this, 'back');
});

function loadImage(input, side) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) { alert('Image must be under 5MB.'); return; }

  const reader = new FileReader();
  reader.onload = function(e) {
    const src = e.target.result;
    const img = new Image();
    img.onload = function() {
      state[side].imgSrc = src;
      state[side].imgObj = img;
      state[side].imgVisible = true;

      // Reset to default size+position for this side
      const base = ZONE.w * 0.7;
      const scale = imgScales[side] / 80;
      state[side].imgEl = {
        x: ZONE.x + ZONE.w/2,
        y: ZONE.y + ZONE.h * 0.3,
        w: base * scale,
        h: base * scale,
        rot: 0
      };

      // Show thumb + controls
      const thumbEl = document.getElementById(side+'Thumb');
      thumbEl.src = src;
      thumbEl.style.display = 'block';
      document.getElementById(side+'PH').style.display = 'none';
      document.getElementById(side+'ClearBtn').style.display = 'block';
      document.getElementById(side+'ImgControls').style.display = 'block';

      // Auto-select this element
      selectedEl = 'image';
      updateSelectedIndicator();

      renderAll();
    };
    img.src = src;
  };
  reader.readAsDataURL(file);
}

function clearImage(side) {
  state[side].imgSrc = null;
  state[side].imgObj = null;
  state[side].imgVisible = false;

  document.getElementById(side+'Thumb').style.display = 'none';
  document.getElementById(side+'Thumb').src = '';
  document.getElementById(side+'PH').style.display = 'block';
  document.getElementById(side+'ClearBtn').style.display = 'none';
  document.getElementById(side+'ImgControls').style.display = 'none';
  document.getElementById(side+'FileInput').value = '';

  if (selectedEl === 'image') { selectedEl = null; document.getElementById('selectedIndicator').textContent=''; }
  renderAll();
}

/* ── Side UI toggles ── */
function updateSideUI() {
  const side = document.querySelector('input[name=print_side]:checked').value;
  const showBack  = (side === 'Back Only' || side === 'Front & Back');
  const showFront = (side !== 'Back Only');
  document.getElementById('frontUploadSection').classList.toggle('d-none', !showFront);
  document.getElementById('backUploadSection').classList.toggle('d-none', !showBack);

  // Update visibility of design on hidden sides
  state.front.imgVisible = showFront && !!state.front.imgObj;
  state.back.imgVisible  = showBack  && !!state.back.imgObj;
  const hasTxt = textConfig.text.trim().length > 0;
  state.front.txtVisible = showFront && hasTxt;
  state.back.txtVisible  = showBack  && hasTxt;
}

/* ── Summary bar ── */
function updateSummary() {
  const color = document.getElementById('colorSelect').value;
  const size  = document.getElementById('sizeSelect').value;
  const qty   = parseInt(document.getElementById('qtyInput').value) || 1;
  const side  = document.querySelector('input[name=print_side]:checked').value;
  const unit  = (side === 'Front & Back') ? 999 : 799;
  const total = unit * qty;

  document.getElementById('sumColor').textContent = color;
  document.getElementById('sumSize').textContent  = size;
  document.getElementById('sumSide').textContent  = side;
  document.getElementById('sumQty').textContent   = qty;
  document.getElementById('sumUnit').textContent  = '₹'+unit;
  document.getElementById('sumTotal').textContent = '₹'+total.toLocaleString('en-IN');
}

function changeQty(delta) {
  const inp = document.getElementById('qtyInput');
  let v = (parseInt(inp.value) || 1) + delta;
  v = Math.max(1, Math.min(500, v));
  inp.value = v;
  updateSummary();
}

/* ── Selected indicator ── */
function updateSelectedIndicator() {
  const el = document.getElementById('selectedIndicator');
  if (!selectedEl) { el.textContent = ''; return; }
  el.textContent = selectedEl === 'image'
    ? '🖼 Image selected — drag to move, use toolbar for resize/rotate'
    : '✏️ Text selected — drag to move, use toolbar for resize/rotate';
}

/* ── Save layout JSON to hidden inputs ── */
function saveLayoutJSON() {
  const fl = {
    img: { ...state.front.imgEl },
    txt: { ...state.front.txtEl },
    textConfig: { ...textConfig }
  };
  const bl = {
    img: { ...state.back.imgEl },
    txt: { ...state.back.txtEl },
    textConfig: { ...textConfig }
  };
  document.getElementById('frontLayoutJson').value = JSON.stringify(fl);
  document.getElementById('backLayoutJson').value  = JSON.stringify(bl);
}

/* ── Form submit: capture canvas snapshot ── */
document.getElementById('tshirtForm').addEventListener('submit', function(e) {
  saveLayoutJSON();
  // Render once more to get clean snapshot
  renderAll();
});

/* ── Keyboard shortcuts ── */
document.addEventListener('keydown', function(e) {
  if (!selectedEl) return;
  const st = getSt();
  const el = selectedEl === 'image' ? st.imgEl : st.txtEl;
  const step = e.shiftKey ? 10 : 2;

  let moved = false;
  if (e.key === 'ArrowLeft')  { el.x -= step; moved = true; }
  if (e.key === 'ArrowRight') { el.x += step; moved = true; }
  if (e.key === 'ArrowUp')    { el.y -= step; moved = true; }
  if (e.key === 'ArrowDown')  { el.y += step; moved = true; }
  if (e.key === 'r' || e.key === 'R') {
    el.rot += (e.shiftKey ? -0.1 : 0.1); moved = true;
  }
  if (e.key === 'Escape') {
    selectedEl = null;
    document.getElementById('selectedIndicator').textContent = '';
    render(currentTab); return;
  }
  if (moved) { e.preventDefault(); render(currentTab); saveLayoutJSON(); }
});

/* ── Responsive canvas scaling ── */
function resizeCanvas() {
  // Make canvas responsive while keeping internal resolution
  const wrap = document.getElementById('frontEditorWrap');
  if (!wrap) return;
  const availW = Math.min(wrap.parentElement.clientWidth - 20, 340);
  const scale  = availW / CANVAS_W;
  [cvsFront, cvsBack].forEach(c => {
    c.style.width  = (CANVAS_W * scale) + 'px';
    c.style.height = (CANVAS_H * scale) + 'px';
  });
}
window.addEventListener('resize', resizeCanvas);

/* ── INIT ── */
resizeCanvas();
updateSideUI();
updateSummary();
renderAll();

// Set initial text color dot
document.querySelectorAll('.color-dot')[0].classList.add('selected');

console.log('Dhruvi Sports T-Shirt Designer ready. Canvas zone:', ZONE);
</script>
</body>
</html>