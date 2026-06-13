<?php
session_start();
include '../includes/config.php';
if(!isCustomerLoggedIn()) redirect('../login.php');
$cid    = $_SESSION['customer_id'];
$orders = mysqli_query($conn,"SELECT * FROM T_SHIRT_PRINTING_TABLE WHERE c_id=$cid ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My T-Shirt Orders – Dhruvi Sports</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    :root{--brand:#7b1fa2;--brand-light:#f3e5f5;}

    /* Mini T-shirt preview card */
    .mini-tshirt-wrap{position:relative;display:inline-block;width:90px;}
    .mini-tshirt-wrap svg{width:100%;height:auto;}
    .mini-print-overlay{
      position:absolute;left:50%;transform:translateX(-50%);
      top:26%;width:44%;height:40%;
      display:flex;flex-direction:column;align-items:center;justify-content:center;
      overflow:hidden;gap:2px;padding:2px;pointer-events:none;
    }
    .mini-print-overlay img{max-width:100%;max-height:55%;object-fit:contain;border-radius:2px;}
    .mini-print-overlay .mptxt{font-size:7px;font-weight:700;text-align:center;word-break:break-word;line-height:1.1;width:100%;}

    .order-card{border-radius:14px;overflow:hidden;transition:.2s;}
    .order-card:hover{box-shadow:0 6px 24px rgba(123,31,162,.13)!important;}
    .side-badge{display:inline-block;font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;}
    .img-thumb{width:50px;height:50px;object-fit:contain;border:1px solid #eee;border-radius:6px;cursor:pointer;transition:.2s;}
    .img-thumb:hover{transform:scale(1.1);box-shadow:0 2px 8px rgba(0,0,0,.15);}
    .modal-img{max-width:100%;max-height:420px;object-fit:contain;}
  </style>
</head>
<body style="background:#f8f9fa;">
<?php include 'dashboard_nav.php'; ?>

<div class="cust-content" style="margin-top:60px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-tshirt" style="color:var(--brand)"></i> My T-Shirt Orders</h4>
    <a href="../tshirt_printing.php" class="btn btn-sm" style="background:var(--brand);color:#fff;">
      <i class="bi bi-plus-circle me-1"></i> New Order
    </a>
  </div>

  <?php if(mysqli_num_rows($orders)==0): ?>
  <div class="text-center py-5">
    <div class="fs-1 mb-2">👕</div>
    <h5>No T-shirt orders yet</h5>
    <p class="text-muted">Design your custom T-shirt and place your first order!</p>
    <a href="../tshirt_printing.php" class="btn" style="background:var(--brand);color:#fff;">Order Now</a>
  </div>

  <?php else: ?>
  <div class="row g-4">
    <?php while($o = mysqli_fetch_assoc($orders)):
      $colorHex = [
        'White'=>'#fff','Black'=>'#222','Red'=>'#e53935','Blue'=>'#1565c0',
        'Green'=>'#2e7d32','Yellow'=>'#f9a825','Navy Blue'=>'#0d1b4b',
        'Orange'=>'#e65100','Purple'=>'#7b1fa2','Maroon'=>'#7b0000'
      ];
      $hex    = $colorHex[$o['color']] ?? '#f0f0f0';
      $isDark = in_array($o['color'],['Black','Navy Blue','Maroon','Purple']);
      $txCol  = $isDark?'#fff':'#222';
      $side   = $o['print_side'] ?? 'Front Only';
      $sideClass = $side==='Front & Back'?'bg-info text-dark':($side==='Back Only'?'bg-warning text-dark':'bg-secondary text-white');
      $stClass = $o['status']=='Completed'?'bg-success':
                 ($o['status']=='Pending'?'bg-warning text-dark':
                 ($o['status']=='Delivered'?'bg-primary':
                 ($o['status']=='Printing'?'bg-info text-dark':'bg-secondary')));
    ?>
    <div class="col-md-6 col-lg-6">
      <div class="card border-0 shadow-sm order-card h-100">
        <div class="card-body p-4">

          <!-- Header row: ID + status -->
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <span class="fw-bold fs-6">#T<?php echo $o['tshirt_id']; ?></span>
              <div class="text-muted small"><?php echo date('d M Y, h:i A', strtotime($o['created_at'])); ?></div>
            </div>
            <span class="badge <?php echo $stClass; ?>"><?php echo htmlspecialchars($o['status']); ?></span>
          </div>

          <div class="row align-items-center g-3">
            <!-- Mini T-shirt preview -->
            <div class="col-auto text-center">
              <div style="font-size:10px;color:#999;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Preview</div>
              <div class="mini-tshirt-wrap">
                <svg viewBox="0 0 200 220" xmlns="http://www.w3.org/2000/svg">
                  <path d="M60,30 Q80,10 100,10 Q120,10 140,30
                           L185,60 L165,80 L155,70 L155,200 L45,200 L45,70 L35,80 L15,60 Z"
                        stroke="#aaa" stroke-width="2"
                        fill="<?php echo htmlspecialchars($hex); ?>"/>
                  <path d="M80,30 Q100,50 120,30" fill="none" stroke="#bbb" stroke-width="2.5"/>
                  <path d="M60,30 L35,80 L45,70 L55,55 Z" fill="rgba(0,0,0,0.07)"/>
                  <path d="M140,30 L165,80 L155,70 L145,55 Z" fill="rgba(0,0,0,0.07)"/>
                </svg>
                <div class="mini-print-overlay">
                  <?php if(!empty($o['front_image'])&&$side!=='Back Only'): ?>
                    <img src="../uploads/tshirts/<?php echo htmlspecialchars($o['front_image']); ?>" alt="Front">
                  <?php endif; ?>
                  <?php if(!empty($o['print_text'])&&$side!=='Back Only'): ?>
                    <div class="mptxt" style="color:<?php echo $txCol; ?>"><?php echo htmlspecialchars(mb_strimwidth($o['print_text'],0,18,'…')); ?></div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Details -->
            <div class="col">
              <div class="row g-1 small">
                <div class="col-6">
                  <span class="text-muted">Color:</span>
                  <span class="fw-semibold ms-1">
                    <span style="display:inline-block;width:12px;height:12px;background:<?php echo $hex;?>;border:1px solid #ccc;border-radius:2px;vertical-align:middle;"></span>
                    <?php echo htmlspecialchars($o['color']); ?>
                  </span>
                </div>
                <div class="col-6">
                  <span class="text-muted">Size:</span>
                  <strong class="ms-1"><?php echo htmlspecialchars($o['size']); ?></strong>
                </div>
                <div class="col-6">
                  <span class="text-muted">Qty:</span>
                  <strong class="ms-1"><?php echo $o['quantity']; ?></strong>
                </div>
                <div class="col-6">
                  <span class="text-muted">Price/pc:</span>
                  <strong class="ms-1">₹<?php echo number_format($o['price'],0); ?></strong>
                </div>
                <div class="col-12 mt-1">
                  <span class="text-muted">Print Side:</span>
                  <span class="badge <?php echo $sideClass; ?> ms-1 side-badge"><?php echo htmlspecialchars($side); ?></span>
                </div>
                <?php if(!empty($o['print_text'])): ?>
                <div class="col-12">
                  <span class="text-muted">Text:</span>
                  <span class="fw-semibold ms-1">"<?php echo htmlspecialchars($o['print_text']); ?>"</span>
                </div>
                <?php endif; ?>
              </div>

              <!-- Uploaded images -->
              <?php if(!empty($o['front_image'])||!empty($o['back_image'])): ?>
              <div class="d-flex gap-2 mt-2">
                <?php if(!empty($o['front_image'])): ?>
                <div class="text-center">
                  <div style="font-size:8px;color:#999;">Front</div>
                  <img src="../uploads/tshirts/<?php echo htmlspecialchars($o['front_image']); ?>"
                       class="img-thumb" alt="Front"
                       onclick="showImg('../uploads/tshirts/<?php echo htmlspecialchars($o['front_image']); ?>','Your Front Print Image')">
                </div>
                <?php endif; ?>
                <?php if(!empty($o['back_image'])): ?>
                <div class="text-center">
                  <div style="font-size:8px;color:#999;">Back</div>
                  <img src="../uploads/tshirts/<?php echo htmlspecialchars($o['back_image']); ?>"
                       class="img-thumb" alt="Back"
                       onclick="showImg('../uploads/tshirts/<?php echo htmlspecialchars($o['back_image']); ?>','Your Back Print Image')">
                </div>
                <?php endif; ?>
              </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Total Footer -->
          <hr class="my-3">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted small">Total Amount</span>
            <span class="fw-bold fs-5" style="color:var(--brand);">
              ₹<?php echo number_format($o['price']*$o['quantity'],2); ?>
            </span>
          </div>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  <?php endif; ?>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imgModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header py-2">
        <h6 class="modal-title fw-bold" id="imgModalLabel">Image Preview</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-3">
        <img id="modalImgSrc" src="" class="modal-img rounded" alt="Your Print Image">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showImg(src,title){
  document.getElementById('modalImgSrc').src=src;
  document.getElementById('imgModalLabel').textContent=title;
  new bootstrap.Modal(document.getElementById('imgModal')).show();
}
</script>
</body>
</html>
