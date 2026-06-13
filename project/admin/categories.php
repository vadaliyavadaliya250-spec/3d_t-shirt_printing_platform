<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');
$success = '';

// Category CRUD
if(isset($_GET['delcat'])) { mysqli_query($conn,"DELETE FROM CATEGORY_TABLE WHERE category_id=".(int)$_GET['delcat']); redirect('categories.php'); }
if(isset($_GET['delsub'])) { mysqli_query($conn,"DELETE FROM SUBCATEGORY_TABLE WHERE subcategory_id=".(int)$_GET['delsub']); redirect('categories.php'); }

if($_SERVER['REQUEST_METHOD']==='POST') {
    if(isset($_POST['add_category'])) {
        $name = sanitize($conn,$_POST['category_name']);
        mysqli_query($conn,"INSERT INTO CATEGORY_TABLE (category_name) VALUES ('$name')");
        $success = 'Category added!';
    } elseif(isset($_POST['add_subcategory'])) {
        $name = sanitize($conn,$_POST['subcategory_name']);
        $cid  = (int)$_POST['category_id'];
        mysqli_query($conn,"INSERT INTO SUBCATEGORY_TABLE (subcategory_name,category_id) VALUES ('$name',$cid)");
        $success = 'Subcategory added!';
    }
}

$cats = mysqli_query($conn,"SELECT * FROM CATEGORY_TABLE");
$subcats = mysqli_query($conn,"SELECT sc.*,c.category_name FROM SUBCATEGORY_TABLE sc JOIN CATEGORY_TABLE c ON sc.category_id=c.category_id ORDER BY c.category_name,sc.subcategory_name");
$cats2 = mysqli_query($conn,"SELECT * FROM CATEGORY_TABLE");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Categories – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <h4 class="fw-bold mb-4">Category Management</h4>
  <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
  <div class="row g-4">
    <!-- Categories -->
    <div class="col-md-6">
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 fw-bold">Main Categories</div>
        <div class="card-body">
          <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="category_name" class="form-control" placeholder="New category name" required>
            <button name="add_category" class="btn btn-primary px-3">Add</button>
          </form>
          <table class="table table-sm">
            <thead class="table-light"><tr><th>ID</th><th>Category</th><th>Action</th></tr></thead>
            <tbody>
              <?php while($c = mysqli_fetch_assoc($cats)): ?>
              <tr>
                <td><?php echo $c['category_id']; ?></td>
                <td><?php echo htmlspecialchars($c['category_name']); ?></td>
                <td><a href="categories.php?delcat=<?php echo $c['category_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!-- Subcategories -->
    <div class="col-md-6">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 fw-bold">Subcategories</div>
        <div class="card-body">
          <form method="POST" class="row g-2 mb-3">
            <div class="col-5">
              <select name="category_id" class="form-select form-select-sm" required>
                <option value="">-- Category --</option>
                <?php while($c = mysqli_fetch_assoc($cats2)): ?>
                <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="col-5">
              <input type="text" name="subcategory_name" class="form-control form-control-sm" placeholder="Subcategory name" required>
            </div>
            <div class="col-2">
              <button name="add_subcategory" class="btn btn-primary btn-sm w-100">Add</button>
            </div>
          </form>
          <table class="table table-sm">
            <thead class="table-light"><tr><th>Category</th><th>Subcategory</th><th>Action</th></tr></thead>
            <tbody>
              <?php while($sc = mysqli_fetch_assoc($subcats)): ?>
              <tr>
                <td><small class="text-muted"><?php echo htmlspecialchars($sc['category_name']); ?></small></td>
                <td><?php echo htmlspecialchars($sc['subcategory_name']); ?></td>
                <td><a href="categories.php?delsub=<?php echo $sc['subcategory_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
