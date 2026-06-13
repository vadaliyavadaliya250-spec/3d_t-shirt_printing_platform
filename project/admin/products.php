<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$success = ''; $error = '';

// Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM PRODUCT_TABLE WHERE product_id=$id");
    redirect('products.php?msg=deleted');
}

// Add/Edit
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name  = sanitize($conn,$_POST['product_name']);
    $desc  = sanitize($conn,$_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $subid = (int)$_POST['subcategory_id'];
    $supid = (int)$_POST['supplier_id'];

    if(isset($_POST['product_id']) && $_POST['product_id']!='') {
        $pid = (int)$_POST['product_id'];
        mysqli_query($conn,"UPDATE PRODUCT_TABLE SET product_name='$name',description='$desc',price=$price,stock=$stock,subcategory_id=$subid,supplier_id=$supid WHERE product_id=$pid");
        $success = 'Product updated!';
    } else {
        mysqli_query($conn,"INSERT INTO PRODUCT_TABLE (product_name,description,price,stock,subcategory_id,supplier_id) VALUES ('$name','$desc',$price,$stock,$subid,$supid)");
        $success = 'Product added!';
    }
}

// Edit fetch
$edit = null;
if(isset($_GET['edit'])) {
    $edit = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM PRODUCT_TABLE WHERE product_id=".(int)$_GET['edit']));
}

$prods = mysqli_query($conn,"SELECT p.*,s.subcategory_name,c.category_name FROM PRODUCT_TABLE p
  JOIN SUBCATEGORY_TABLE s ON p.subcategory_id=s.subcategory_id
  JOIN CATEGORY_TABLE c ON s.category_id=c.category_id ORDER BY p.product_id DESC");
$subcats = mysqli_query($conn,"SELECT sc.*,c.category_name FROM SUBCATEGORY_TABLE sc JOIN CATEGORY_TABLE c ON sc.category_id=c.category_id");
$suppliers = mysqli_query($conn,"SELECT * FROM SUPPLIER_TABLE");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Product Management</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">+ Add Product</button>
  </div>

  <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
  <?php if(isset($_GET['msg'])): ?><div class="alert alert-info">Product deleted.</div><?php endif; ?>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Product Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php while($p = mysqli_fetch_assoc($prods)): ?>
          <tr>
            <td><?php echo $p['product_id']; ?></td>
            <td><strong><?php echo htmlspecialchars($p['product_name']); ?></strong></td>
            <td><span class="badge bg-primary-subtle text-primary"><?php echo htmlspecialchars($p['category_name']); ?> / <?php echo htmlspecialchars($p['subcategory_name']); ?></span></td>
            <td>₹<?php echo number_format($p['price'],2); ?></td>
            <td>
              <span class="badge <?php echo $p['stock']<10?'bg-danger':($p['stock']<30?'bg-warning text-dark':'bg-success'); ?>">
                <?php echo $p['stock']; ?>
              </span>
            </td>
            <td>
              <a href="products.php?edit=<?php echo $p['product_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="products.php?delete=<?php echo $p['product_id']; ?>" class="btn btn-sm btn-outline-danger"
                 onclick="return confirm('Delete this product?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><?php echo $edit?'Edit Product':'Add New Product'; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <?php if($edit): ?><input type="hidden" name="product_id" value="<?php echo $edit['product_id']; ?>"><?php endif; ?>
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold">Product Name</label>
              <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($edit['product_name'] ?? ''); ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Price (₹)</label>
              <input type="number" name="price" class="form-control" step="0.01" value="<?php echo $edit['price'] ?? ''; ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Description</label>
              <textarea name="description" class="form-control" rows="2"><?php echo htmlspecialchars($edit['description'] ?? ''); ?></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Stock Qty</label>
              <input type="number" name="stock" class="form-control" value="<?php echo $edit['stock'] ?? 0; ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Subcategory</label>
              <select name="subcategory_id" class="form-select" required>
                <?php
                while($sc = mysqli_fetch_assoc($subcats)):
                $sel = ($edit && $edit['subcategory_id']==$sc['subcategory_id']) ? 'selected' : '';
                ?>
                <option value="<?php echo $sc['subcategory_id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($sc['category_name']); ?> → <?php echo htmlspecialchars($sc['subcategory_name']); ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Supplier</label>
              <select name="supplier_id" class="form-select" required>
                <?php while($sup = mysqli_fetch_assoc($suppliers)):
                $sel = ($edit && $edit['supplier_id']==$sup['supplier_id']) ? 'selected' : '';
                ?>
                <option value="<?php echo $sup['supplier_id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($sup['supplier_name']); ?></option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><?php echo $edit?'Update Product':'Add Product'; ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if($edit || $success): ?>
<script>
  var modal = new bootstrap.Modal(document.getElementById('productModal'));
  modal.show();
</script>
<?php endif; ?>
</body>
</html>
