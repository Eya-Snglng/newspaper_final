<?php
if (session_status() == PHP_SESSION_NONE) {
	session_start();
}
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
	header("Location: login.php");
}

if (!$userObj->isAdmin()) {
	header("Location: ../writer/index.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Manage Categories - Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-4">
    <h2>Manage Categories</h2>

    <?php
    if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
      $class = $_SESSION['status'] == '200' ? 'alert-success' : 'alert-danger';
      echo '<div class="alert ' . $class . '">' . $_SESSION['message'] . '</div>';
      unset($_SESSION['message']);
      unset($_SESSION['status']);
    }
    ?>

    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">Add Category</h5>
        <form action="core/handleForms.php" method="POST">
          <div class="form-row">
            <div class="form-group col-md-4">
              <input type="text" name="name" class="form-control" placeholder="Category name" required>
            </div>
            <div class="form-group col-md-6">
              <input type="text" name="description" class="form-control" placeholder="Description (optional)">
            </div>
            <div class="form-group col-md-2">
              <button type="submit" name="createCategoryBtn" class="btn btn-primary btn-block"><i class="fas fa-plus mr-1"></i>Add</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Existing Categories</h5>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $categories = $categoryObj->getCategories(); if (empty($categories)) { ?>
                <tr><td colspan="3" class="text-center text-muted">No categories yet</td></tr>
              <?php } else { foreach ($categories as $category) { ?>
                <tr>
                  <td><?php echo htmlspecialchars($category['name']); ?></td>
                  <td><?php echo htmlspecialchars($category['description']); ?></td>
                  <td>
                    <form action="core/handleForms.php" method="POST" class="form-inline">
                      <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
                      <input type="text" name="name" class="form-control mr-2" value="<?php echo htmlspecialchars($category['name']); ?>">
                      <input type="text" name="description" class="form-control mr-2" value="<?php echo htmlspecialchars($category['description']); ?>">
                      <button type="submit" name="updateCategoryBtn" class="btn btn-sm btn-outline-primary mr-2"><i class="fas fa-save"></i></button>
                      <button type="button" data-id="<?php echo $category['category_id']; ?>" class="btn btn-sm btn-outline-danger delete-category-btn"><i class="fas fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php } } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script>
    $(function(){
      $('.delete-category-btn').on('click', function(){
        if(!confirm('Delete this category? Articles will keep their content but lose this category.')) return;
        var id = $(this).data('id');
        $.post('core/handleForms.php', { deleteCategoryBtn: 1, category_id: id }, function(resp){
          location.reload();
        });
      });
    });
  </script>
</body>

</html>
