<?php
session_start();
include '../includes/config.php';
if(!isAdminLoggedIn()) redirect('login.php');

$success = '';

// Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM EMPLOYEE_TABLE WHERE emp_id=$id");
    redirect('employees.php?msg=deleted');
}

// Add / Edit
if($_SERVER['REQUEST_METHOD']==='POST') {
    $name   = sanitize($conn,$_POST['name']);
    $user   = sanitize($conn,$_POST['username']);
    $pass   = sanitize($conn,$_POST['password']);
    $email  = sanitize($conn,$_POST['email']);
    $mobile = sanitize($conn,$_POST['mobile']);
    $city   = (int)$_POST['city_id'];

    if(isset($_POST['emp_id']) && $_POST['emp_id']!='') {
        $eid = (int)$_POST['emp_id'];
        $pclause = $pass ? ", password='$pass'" : '';
        mysqli_query($conn,"UPDATE EMPLOYEE_TABLE SET name='$name',username='$user',email='$email',mobile='$mobile',city_id=$city $pclause WHERE emp_id=$eid");
        $success = 'Employee updated!';
    } else {
        mysqli_query($conn,"INSERT INTO EMPLOYEE_TABLE (username,password,name,email,mobile,city_id) VALUES ('$user','$pass','$name','$email','$mobile',$city)");
        $success = 'Employee added!';
    }
}

$edit = null;
if(isset($_GET['edit'])) {
    $edit = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM EMPLOYEE_TABLE WHERE emp_id=".(int)$_GET['edit']));
}

$emps  = mysqli_query($conn,"SELECT e.*,c.city_name FROM EMPLOYEE_TABLE e LEFT JOIN CITY_TABLE c ON e.city_id=c.city_id ORDER BY e.emp_id");
$cities = mysqli_query($conn,"SELECT * FROM CITY_TABLE");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><title>Employees – Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#f1f3f9;">
<?php include 'admin_nav.php'; ?>
<div class="admin-content" style="margin-top:60px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Employee Management</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#empModal">+ Add Employee</button>
  </div>
  <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
  <?php if(isset($_GET['msg'])): ?><div class="alert alert-info">Employee deleted.</div><?php endif; ?>

  <div class="row g-3">
    <?php while($e = mysqli_fetch_assoc($emps)):
      $order_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM ORDER_TABLE WHERE emp_id={$e['emp_id']}"))['c'];
    ?>
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold fs-4" style="width:52px;height:52px;min-width:52px;background:#00695c;">
            <?php echo strtoupper(substr($e['name'],0,1)); ?>
          </div>
          <div>
            <div class="fw-bold"><?php echo htmlspecialchars($e['name']); ?></div>
            <div class="text-muted small">@<?php echo htmlspecialchars($e['username']); ?></div>
          </div>
          <div class="ms-auto d-flex gap-1">
            <a href="employees.php?edit=<?php echo $e['emp_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="employees.php?delete=<?php echo $e['emp_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</a>
          </div>
        </div>
        <div class="row g-2 small">
          <div class="col-6 text-muted"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($e['email']); ?></div>
          <div class="col-6 text-muted"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($e['mobile']??'N/A'); ?></div>
          <div class="col-6 text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($e['city_name']??'N/A'); ?></div>
          <div class="col-6"><span class="badge bg-success"><?php echo $order_count; ?> COD Orders</span></div>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="empModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content border-0">
      <div class="modal-header">
        <h5 class="modal-title fw-bold"><?php echo $edit?'Edit Employee':'Add Employee'; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
        <div class="modal-body">
          <?php if($edit): ?><input type="hidden" name="emp_id" value="<?php echo $edit['emp_id']; ?>"><?php endif; ?>
          <div class="row g-3">
            <div class="col-6">
              <label class="form-label fw-semibold">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($edit['name']??''); ?>" required>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($edit['username']??''); ?>" required>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Password <?php echo $edit?'(leave blank to keep)':''; ?></label>
              <input type="text" name="password" class="form-control" placeholder="Enter password" <?php echo $edit?'':'required'; ?>>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Mobile</label>
              <input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($edit['mobile']??''); ?>">
            </div>
            <div class="col-8">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($edit['email']??''); ?>" required>
            </div>
            <div class="col-4">
              <label class="form-label fw-semibold">City</label>
              <select name="city_id" class="form-select">
                <?php while($c = mysqli_fetch_assoc($cities)): ?>
                <option value="<?php echo $c['city_id']; ?>" <?php echo ($edit && $edit['city_id']==$c['city_id'])?'selected':''; ?>>
                  <?php echo htmlspecialchars($c['city_name']); ?>
                </option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><?php echo $edit?'Update':'Add Employee'; ?></button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if($edit||$success): ?>
<script>new bootstrap.Modal(document.getElementById('empModal')).show();</script>
<?php endif; ?>
</body>
</html>
