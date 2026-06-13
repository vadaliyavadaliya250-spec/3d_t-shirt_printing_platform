<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

/* ── Update status ── */
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $tid   = (int)$_POST['tshirt_id'];
    $stat  = sanitize($conn, $_POST['status']);
    mysqli_query($conn,
        "UPDATE T_SHIRT_PRINTING_TABLE
         SET status='$stat'
         WHERE tshirt_id=$tid");
    $_SESSION['ts_msg'] = "Order #T$tid updated successfully.";
    header("Location: tshirt.php"); exit;
}

/* ── Delete order ── */
if(isset($_GET['delete'])) {
    $tid = (int)$_GET['delete'];
    // Remove images from disk
    $r = mysqli_query($conn,"SELECT front_image,back_image FROM T_SHIRT_PRINTING_TABLE WHERE tshirt_id=$tid");
    if($row = mysqli_fetch_assoc($r)) {
        foreach(['front_image','back_image'] as $col) {
            if(!empty($row[$col])) {
                $f = '../uploads/tshirts/'.$row[$col];
                if(file_exists($f)) unlink($f);
            }
        }
    }
    mysqli_query($conn,"DELETE FROM T_SHIRT_PRINTING_TABLE WHERE tshirt_id=$tid");
    $_SESSION['ts_msg'] = "Order #T$tid deleted.";
    header("Location: tshirt.php"); exit;
}

/* ── Filters ── */
$where  = "WHERE 1=1";
$fStatus = $_GET['fstatus'] ?? '';
$fSide   = $_GET['fside']   ?? '';
$fSearch = $_GET['fsearch'] ?? '';

if($fStatus) $where .= " AND t.status='" . sanitize($conn,$fStatus) . "'";
if($fSide)   $where .= " AND t.print_side='" . sanitize($conn,$fSide) . "'";
if($fSearch) {
    $fs = sanitize($conn,$fSearch);
    $where .= " AND (cu.name LIKE '%$fs%' OR cu.mobile_no LIKE '%$fs%' OR t.print_text LIKE '%$fs%' OR t.tshirt_id LIKE '%$fs%')";
}

/* ── Stats ── */
$stats = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total,
            SUM(price*quantity) AS revenue,
            SUM(CASE WHEN status='Pending'   THEN 1 ELSE 0 END) AS pending,
            SUM(CASE WHEN status='Delivered' THEN 1 ELSE 0 END) AS delivered,
            SUM(CASE WHEN status='Printing'  THEN 1 ELSE 0 END) AS printing,
            SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed
     FROM T_SHIRT_PRINTING_TABLE"));

/* ── Orders query ── */
$orders = mysqli_query($conn,
    "SELECT t.*, cu.name AS cname, cu.email, cu.mobile_no
     FROM T_SHIRT_PRINTING_TABLE t
     JOIN CUSTOMER_TABLE cu ON t.c_id=cu.c_id
     $where
     ORDER BY t.created_at DESC");

/* ── Color map ── */
$colorHex = [
    'White'=>'#f8f8f8','Black'=>'#222','Red'=>'#e53935','Blue'=>'#1565c0',
    'Green'=>'#2e7d32','Yellow'=>'#f9a825','Navy Blue'=>'#0d1b4b',
    'Orange'=>'#e65100','Purple'=>'#7b1fa2','Maroon'=>'#7b0000',
    'Grey'=>'#78909c','Pink'=>'#e91e8c'
];
$darkShirts = ['Black','Navy Blue','Maroon','Purple'];
$statuses = ['Pending','Processing','Printing','Quality Check','Completed','Delivered','Cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>T-Shirt Orders – Admin | Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    :root { --brand:#7b1fa2; --brand-dark:#6a1b9a; --brand-light:#f3e5f5; }

    /* Stat cards */
    .stat-card {
      border-radius:14px; border:none;
      box-shadow:0 2px 12px rgba(0,0,0,.08);
    }
    .stat-card .si { font-size:2rem; }

    /* Table */
    .orders-table th { background:#f8f0ff; color:#6a1b9a; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; white-space:nowrap; }
    .orders-table td { vertical-align:middle; font-size:13px; }
    .orders-table tbody tr:hover { background:#fdf5ff; }

    /* Thumbnails */
    .tshirt-thumb {
      width:52px; height:52px; object-fit:contain;
      border:1px solid #e0d0eb; border-radius:8px;
      cursor:pointer; transition:.2s;
    }
    .tshirt-thumb:hover { transform:scale(1.12); box-shadow:0 3px 10px rgba(123,31,162,.25); }

    /* Status badges */
    .sb-Pending       { background:#fff3cd; color:#856404; }
    .sb-Processing    { background:#cfe2ff; color:#0a58ca; }
    .sb-Printing      { background:#d1ecf1; color:#0c5460; }
    .sb-Quality.Check { background:#d4edda; color:#155724; }
    .sb-Completed     { background:#d4edda; color:#155724; }
    .sb-Delivered     { background:#d1ecf1; color:#0c5460; }
    .sb-Cancelled     { background:#f8d7da; color:#842029; }

    /* Canvas mini preview */
    .mini-canvas { border-radius:8px; display:block; }

    /* Filter bar */
    .filter-bar { background:#fff; border-radius:14px; padding:14px 18px; box-shadow:0 2px 8px rgba(0,0,0,.06); margin-bottom:18px; }

    /* Modal image */
    .modal-img { max-width:100%; max-height:450px; object-fit:contain; border-radius:10px; }

    /* Detail modal layout preview */
    #layoutCanvas { border-radius:10px; }

    /* Responsive */
    @media(max-width:767px){ .stat-card{ margin-bottom:10px; } }
  </style>
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>

<div class="admin-content" style="margin-top:65px; padding:0 16px 40px;">

  <!-- Flash message -->
  <?php if(isset($_SESSION['ts_msg'])): ?>
  <div class="alert alert-success alert-dismissible fade show mt-3 fw-semibold" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i><?php echo $_SESSION['ts_msg']; unset($_SESSION['ts_msg']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <!-- Page Title -->
  <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <div>
      <h4 class="fw-bold mb-0" style="color:var(--brand);">
        <i class="bi bi-tshirt me-2"></i>T-Shirt Printing Orders
      </h4>
      <small class="text-muted">Manage, update status &amp; view customer designs</small>
    </div>
    <a href="tshirt.php" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-counterclockwise me-1"></i>Refresh
    </a>
  </div>

  <!-- ── STATS ROW ── -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
      <div class="stat-card card h-100 text-center p-3">
        <div class="si">📋</div>
        <div class="fw-bold fs-4"><?php echo $stats['total']; ?></div>
        <div class="text-muted small">Total Orders</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="stat-card card h-100 text-center p-3" style="border-left:4px solid #ffc107;">
        <div class="si">⏳</div>
        <div class="fw-bold fs-4 text-warning"><?php echo $stats['pending']; ?></div>
        <div class="text-muted small">Pending</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="stat-card card h-100 text-center p-3" style="border-left:4px solid #0dcaf0;">
        <div class="si">🖨️</div>
        <div class="fw-bold fs-4 text-info"><?php echo $stats['printing']; ?></div>
        <div class="text-muted small">Printing</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="stat-card card h-100 text-center p-3" style="border-left:4px solid #198754;">
        <div class="si">✅</div>
        <div class="fw-bold fs-4 text-success"><?php echo $stats['completed']; ?></div>
        <div class="text-muted small">Completed</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="stat-card card h-100 text-center p-3" style="border-left:4px solid #0d6efd;">
        <div class="si">🚚</div>
        <div class="fw-bold fs-4 text-primary"><?php echo $stats['delivered']; ?></div>
        <div class="text-muted small">Delivered</div>
      </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
      <div class="stat-card card h-100 text-center p-3" style="border-left:4px solid var(--brand);">
        <div class="si">💰</div>
        <div class="fw-bold fs-5" style="color:var(--brand);">₹<?php echo number_format($stats['revenue'],0); ?></div>
        <div class="text-muted small">Total Revenue</div>
      </div>
    </div>
  </div>

  <!-- ── FILTER BAR ── -->
  <form method="GET" class="filter-bar">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-4">
        <label class="form-label small fw-semibold mb-1">Search</label>
        <div class="input-group input-group-sm">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="text" name="fsearch" class="form-control"
                 placeholder="Order ID, Name, Mobile, Print Text..."
                 value="<?php echo htmlspecialchars($fSearch); ?>">
        </div>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label small fw-semibold mb-1">Status</label>
        <select name="fstatus" class="form-select form-select-sm">
          <option value="">All Statuses</option>
          <?php foreach($statuses as $s): ?>
          <option <?php echo $fStatus===$s?'selected':''; ?>><?php echo $s; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label small fw-semibold mb-1">Print Side</label>
        <select name="fside" class="form-select form-select-sm">
          <option value="">All Sides</option>
          <option <?php echo $fSide==='Front Only'?'selected':''; ?>>Front Only</option>
          <option <?php echo $fSide==='Back Only'?'selected':''; ?>>Back Only</option>
          <option <?php echo $fSide==='Front & Back'?'selected':''; ?>>Front &amp; Back</option>
        </select>
      </div>
      <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary w-100">
          <i class="bi bi-funnel me-1"></i>Filter
        </button>
        <a href="tshirt.php" class="btn btn-sm btn-outline-secondary w-100">Clear</a>
      </div>
    </div>
  </form>

  <!-- ── ORDERS TABLE ── -->
  <div class="card border-0 shadow-sm" style="border-radius:14px; overflow:hidden;">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table orders-table mb-0 align-middle">
          <thead>
            <tr>
              <th class="ps-3">ID</th>
              <th>Customer</th>
              <th>Color</th>
              <th>Size</th>
              <th>Print Side</th>
              <th>Print Text</th>
              <th>Images</th>
              <th>Qty</th>
              <th>Amount</th>
              <th>Date</th>
              <th>Status</th>
              <th>Update</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if(mysqli_num_rows($orders)==0): ?>
            <tr>
              <td colspan="13" class="text-center py-5 text-muted">
                <i class="bi bi-tshirt fs-1 d-block mb-2"></i>
                No T-shirt orders found.
              </td>
            </tr>
            <?php endif; ?>

            <?php while($o = mysqli_fetch_assoc($orders)):
              $hex    = $colorHex[$o['color']] ?? '#888';
              $isDark = in_array($o['color'], $darkShirts);
              $txCol  = $isDark ? '#fff' : '#222';
              $side   = $o['print_side'] ?? 'Front Only';
              $sideCl = $side==='Front & Back' ? 'bg-info text-dark'
                      : ($side==='Back Only'   ? 'bg-warning text-dark'
                                               : 'bg-secondary');
              $stCl   = 'sb-' . str_replace(' ','.',$o['status']);
              $total  = $o['price'] * $o['quantity'];
            ?>
            <tr>
              <!-- ID -->
              <td class="ps-3">
                <span class="fw-bold" style="color:var(--brand);">#T<?php echo $o['tshirt_id']; ?></span>
              </td>

              <!-- Customer -->
              <td>
                <div class="fw-semibold"><?php echo htmlspecialchars($o['cname']); ?></div>
                <small class="text-muted"><?php echo htmlspecialchars($o['mobile_no']); ?></small><br>
                <small class="text-muted" style="font-size:10px;"><?php echo htmlspecialchars($o['email']); ?></small>
              </td>

              <!-- Color -->
              <td>
                <span class="badge" style="background:<?php echo $hex;?>;color:<?php echo $txCol;?>;border:1px solid #ccc;font-size:11px;">
                  <?php echo htmlspecialchars($o['color']); ?>
                </span>
              </td>

              <!-- Size -->
              <td><span class="fw-bold fs-6"><?php echo htmlspecialchars($o['size']); ?></span></td>

              <!-- Print Side -->
              <td><span class="badge <?php echo $sideCl; ?>" style="font-size:10px;"><?php echo htmlspecialchars($side); ?></span></td>

              <!-- Print Text -->
              <td style="max-width:130px;">
                <?php if(!empty($o['print_text'])): ?>
                  <span class="badge bg-light text-dark border" style="white-space:normal;font-size:10px;"
                        title="<?php echo htmlspecialchars($o['print_text']); ?>">
                    "<?php echo htmlspecialchars(mb_strimwidth($o['print_text'],0,25,'…')); ?>"
                  </span>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>

              <!-- Images -->
              <td>
                <div class="d-flex gap-1 align-items-center flex-wrap">
                  <?php if(!empty($o['front_image'])): ?>
                  <div class="text-center">
                    <div style="font-size:8px;color:#999;text-transform:uppercase;letter-spacing:.4px;">Front</div>
                    <img src="../uploads/tshirts/<?php echo htmlspecialchars($o['front_image']); ?>"
                         class="tshirt-thumb"
                         onclick="showImg('../uploads/tshirts/<?php echo htmlspecialchars($o['front_image']); ?>','Front Image – #T<?php echo $o['tshirt_id']; ?>')"
                         alt="Front">
                  </div>
                  <?php endif; ?>
                  <?php if(!empty($o['back_image'])): ?>
                  <div class="text-center">
                    <div style="font-size:8px;color:#999;text-transform:uppercase;letter-spacing:.4px;">Back</div>
                    <img src="../uploads/tshirts/<?php echo htmlspecialchars($o['back_image']); ?>"
                         class="tshirt-thumb"
                         onclick="showImg('../uploads/tshirts/<?php echo htmlspecialchars($o['back_image']); ?>','Back Image – #T<?php echo $o['tshirt_id']; ?>')"
                         alt="Back">
                  </div>
                  <?php endif; ?>
                  <?php if(empty($o['front_image']) && empty($o['back_image'])): ?>
                    <span class="text-muted small">No image</span>
                  <?php endif; ?>
                </div>
              </td>

              <!-- Qty -->
              <td class="text-center fw-bold"><?php echo $o['quantity']; ?></td>

              <!-- Amount -->
              <td class="fw-bold" style="color:var(--brand);">₹<?php echo number_format($total,0); ?></td>

              <!-- Date -->
              <td>
                <div style="font-size:12px;"><?php echo date('d M Y', strtotime($o['created_at'])); ?></div>
                <div style="font-size:10px;color:#aaa;"><?php echo date('h:i A', strtotime($o['created_at'])); ?></div>
              </td>

              <!-- Status badge -->
              <td>
                <span class="badge <?php echo $stCl; ?>" style="font-size:11px;padding:5px 10px;">
                  <?php echo htmlspecialchars($o['status']); ?>
                </span>

              </td>

              <!-- Quick update form -->
              <td style="min-width:180px;">
                <form method="POST">
                  <input type="hidden" name="tshirt_id" value="<?php echo $o['tshirt_id']; ?>">
                  <select name="status" class="form-select form-select-sm mb-1">
                    <?php foreach($statuses as $s): ?>
                    <option <?php echo $o['status']===$s?'selected':''; ?>><?php echo $s; ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button name="update_status" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-check2 me-1"></i>Update
                  </button>
                </form>
              </td>

              <!-- Actions -->
              <td>
                <div class="d-flex flex-column gap-1">
                  <button class="btn btn-sm btn-outline-primary"
                          onclick="showDetail(<?php echo htmlspecialchars(json_encode($o)); ?>)">
                    <i class="bi bi-eye me-1"></i>Detail
                  </button>
                  <a href="tshirt.php?delete=<?php echo $o['tshirt_id']; ?>"
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Delete order #T<?php echo $o['tshirt_id']; ?>? This cannot be undone.')">
                    <i class="bi bi-trash me-1"></i>Delete
                  </a>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer bg-white border-top-0 py-2 px-3" style="font-size:12px;color:#888;">
      Showing <strong><?php echo mysqli_num_rows($orders); ?></strong> orders
      <?php if($fStatus||$fSide||$fSearch): ?>
        (filtered — <a href="tshirt.php">clear filters</a>)
      <?php endif; ?>
    </div>
  </div>

</div><!-- /admin-content -->

<!-- ── Image Preview Modal ── -->
<div class="modal fade" id="imgModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <div class="modal-header py-2 border-0">
        <h6 class="modal-title fw-bold" id="imgModalLabel">Image Preview</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-3">
        <img id="modalImgSrc" src="" class="modal-img" alt="Preview">
      </div>
    </div>
  </div>
</div>

<!-- ── Order Detail Modal ── -->
<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <div class="modal-header border-0 py-3 px-4"
           style="background:linear-gradient(135deg,#4a148c,#7b1fa2);color:#fff;">
        <h5 class="modal-title fw-bold" id="detailTitle">Order Detail</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4" id="detailBody">
        <!-- Filled by JS -->
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── Image modal ── */
function showImg(src, title) {
  document.getElementById('modalImgSrc').src = src;
  document.getElementById('imgModalLabel').textContent = title;
  new bootstrap.Modal(document.getElementById('imgModal')).show();
}

/* ── Detail modal with mini canvas preview ── */
const colorHex = {
  'White':'#f8f8f8','Black':'#1a1a1a','Red':'#c62828','Blue':'#1565c0',
  'Green':'#2e7d32','Yellow':'#f9a825','Navy Blue':'#0d1b4b','Orange':'#e65100',
  'Purple':'#6a1b9a','Maroon':'#7b0000','Grey':'#78909c','Pink':'#e91e8c'
};
const darkShirts = ['Black','Navy Blue','Maroon','Purple'];

function showDetail(o) {
  document.getElementById('detailTitle').textContent = `Order #T${o.tshirt_id} — ${o.cname}`;

  const isDark = darkShirts.includes(o.color);
  const shirtFill = colorHex[o.color] || '#f8f8f8';
  const totalAmt = (parseFloat(o.price) * parseInt(o.quantity)).toLocaleString('en-IN');

  let imagesHtml = '';
  if(o.front_image) {
    imagesHtml += `<div class="text-center me-3">
      <div class="small text-muted fw-bold mb-1">FRONT IMAGE</div>
      <img src="../uploads/tshirts/${o.front_image}" style="max-width:160px;max-height:160px;object-fit:contain;border:1px solid #eee;border-radius:10px;cursor:pointer;"
           onclick="showImg('../uploads/tshirts/${o.front_image}','Front Image')">
    </div>`;
  }
  if(o.back_image) {
    imagesHtml += `<div class="text-center">
      <div class="small text-muted fw-bold mb-1">BACK IMAGE</div>
      <img src="../uploads/tshirts/${o.back_image}" style="max-width:160px;max-height:160px;object-fit:contain;border:1px solid #eee;border-radius:10px;cursor:pointer;"
           onclick="showImg('../uploads/tshirts/${o.back_image}','Back Image')">
    </div>`;
  }
  if(!imagesHtml) imagesHtml = '<span class="text-muted">No images uploaded</span>';

  // Parse layout JSON
  let layoutInfo = '';
  try {
    const fl = JSON.parse(o.front_layout || '{}');
    if(fl.textConfig) {
      layoutInfo = `
        <div class="small">
          <strong>Font:</strong> ${fl.textConfig.font || 'Arial'} &nbsp;
          <strong>Size:</strong> ${fl.textConfig.size || 20}px &nbsp;
          <strong>Bold:</strong> ${fl.textConfig.bold ? 'Yes':'No'} &nbsp;
          <strong>Color:</strong>
          <span style="display:inline-block;width:14px;height:14px;background:${fl.textConfig.color || '#fff'};border:1px solid #ccc;border-radius:3px;vertical-align:middle;"></span>
          ${fl.textConfig.color || '#fff'}
        </div>`;
    }
  } catch(e) {}

  document.getElementById('detailBody').innerHTML = `
    <div class="row g-4">
      <!-- Left: Info -->
      <div class="col-md-6">
        <h6 class="fw-bold mb-3" style="color:#7b1fa2;border-bottom:2px solid #f3e5f5;padding-bottom:8px;">
          <i class="bi bi-person-circle me-2"></i>Customer Info
        </h6>
        <table class="table table-sm" style="font-size:13px;">
          <tr><th width="40%">Name</th><td><strong>${o.cname}</strong></td></tr>
          <tr><th>Email</th><td>${o.email}</td></tr>
          <tr><th>Mobile</th><td>${o.mobile_no}</td></tr>
          <tr><th>Order Date</th><td>${new Date(o.created_at).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'})}</td></tr>
          <tr><th>Status</th><td><span class="badge bg-primary">${o.status}</span></td></tr>
        </table>

        <h6 class="fw-bold mb-3 mt-3" style="color:#7b1fa2;border-bottom:2px solid #f3e5f5;padding-bottom:8px;">
          <i class="bi bi-tshirt me-2"></i>Order Details
        </h6>
        <table class="table table-sm" style="font-size:13px;">
          <tr><th width="40%">Color</th>
              <td><span style="display:inline-block;width:16px;height:16px;background:${shirtFill};border:1px solid #ccc;border-radius:3px;vertical-align:middle;"></span> ${o.color}</td></tr>
          <tr><th>Size</th><td><strong>${o.size}</strong></td></tr>
          <tr><th>Print Side</th><td>${o.print_side || 'Front Only'}</td></tr>
          <tr><th>Print Text</th><td>${o.print_text ? `"${o.print_text}"` : '<em class="text-muted">None</em>'}</td></tr>
          <tr><th>Quantity</th><td>${o.quantity} pcs</td></tr>
          <tr><th>Unit Price</th><td>₹${parseFloat(o.price).toFixed(0)}</td></tr>
          <tr><th>Total Amount</th><td><strong style="color:#7b1fa2;font-size:16px;">₹${totalAmt}</strong></td></tr>
        </table>
        ${layoutInfo ? `<div class="alert alert-light py-2 px-3 mt-2" style="font-size:12px;"><strong>Text Style:</strong><br>${layoutInfo}</div>` : ''}
      </div>

      <!-- Right: Images + Canvas preview -->
      <div class="col-md-6">
        <h6 class="fw-bold mb-3" style="color:#7b1fa2;border-bottom:2px solid #f3e5f5;padding-bottom:8px;">
          <i class="bi bi-image me-2"></i>Uploaded Images
        </h6>
        <div class="d-flex flex-wrap gap-3 mb-4">
          ${imagesHtml}
        </div>

        <h6 class="fw-bold mb-2" style="color:#7b1fa2;border-bottom:2px solid #f3e5f5;padding-bottom:8px;">
          <i class="bi bi-eye me-2"></i>T-Shirt Preview
        </h6>
        <div class="text-center">
          <canvas id="detailCanvas" width="240" height="272"
                  style="border-radius:10px;display:block;margin:0 auto;"></canvas>
          <div class="text-muted small mt-1">Live preview based on customer's design</div>
        </div>
      </div>
    </div>
  `;

  // Draw mini canvas preview
  setTimeout(() => drawDetailCanvas(o, shirtFill), 100);

  new bootstrap.Modal(document.getElementById('detailModal')).show();
}

function drawDetailCanvas(o, shirtFill) {
  const cvs = document.getElementById('detailCanvas');
  if(!cvs) return;
  const ctx = cvs.getContext('2d');
  const W = 240, H = 272;
  const SX = W/200, SY = H/220;
  const isDark = darkShirts.includes(o.color);

  // Shirt path helper
  function shirtPath() {
    ctx.beginPath();
    ctx.moveTo(60*SX,30*SY);
    ctx.quadraticCurveTo(80*SX,10*SY,100*SX,10*SY);
    ctx.quadraticCurveTo(120*SX,10*SY,140*SX,30*SY);
    ctx.lineTo(185*SX,60*SY); ctx.lineTo(165*SX,80*SY);
    ctx.lineTo(155*SX,70*SY); ctx.lineTo(155*SX,200*SY);
    ctx.lineTo(45*SX,200*SY); ctx.lineTo(45*SX,70*SY);
    ctx.lineTo(35*SX,80*SY);  ctx.lineTo(15*SX,60*SY);
    ctx.closePath();
  }

  ctx.clearRect(0,0,W,H);
  shirtPath();
  ctx.fillStyle = shirtFill; ctx.fill();
  ctx.strokeStyle = '#bbb'; ctx.lineWidth = 1.5; ctx.stroke();

  // Collar
  ctx.beginPath();
  ctx.moveTo(80*SX,30*SY);
  ctx.quadraticCurveTo(100*SX,50*SY,120*SX,30*SY);
  ctx.strokeStyle = '#aaa'; ctx.lineWidth = 2; ctx.stroke();

  ctx.save();
  shirtPath(); ctx.clip();

  // Print text
  const txt = o.print_text;
  if(txt && txt.trim()) {
    let fl = {};
    try { fl = JSON.parse(o.front_layout || '{}'); } catch(e){}
    const tc = fl.textConfig || {};
    const fontSize = Math.min((tc.size || 20) * (W/300), 18);
    const weight   = tc.bold ? 'bold ' : '';
    const style    = tc.italic ? 'italic ' : '';
    const font     = tc.font || 'Arial';
    ctx.font = `${style}${weight}${fontSize}px ${font}`;
    ctx.fillStyle = tc.color || (isDark ? '#fff' : '#222');
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.shadowColor = isDark ? 'rgba(255,255,255,.2)' : 'rgba(0,0,0,.2)';
    ctx.shadowBlur = 3;
    ctx.fillText(txt, W/2, H*0.68);
    ctx.shadowBlur = 0;
  }

  // Front image
  if(o.front_image) {
    const img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = function() {
      ctx.save();
      shirtPath(); ctx.clip();
      const s = Math.min(W*0.38, H*0.3);
      ctx.drawImage(img, W/2 - s/2, H*0.28, s, s);
      ctx.restore();
    };
    img.src = `../uploads/tshirts/${o.front_image}`;
  }

  ctx.restore();
}
</script>
</body>
</html>