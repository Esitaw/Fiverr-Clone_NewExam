<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { font-family: "Arial"; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <?php $userInfo = $userObj->getUsers($_SESSION['user_id']); ?>
  <div class="container-fluid">
    <div class="display-4 text-center">Hello there and welcome! </div>
    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="card shadow mt-4 mb-4">
          <div class="card-body">
            <div class="row">
              <!-- Profile Info -->
              <div class="col-md-6">
                <h1>Your Profile</h1>
                <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" 
                     class="img-fluid mt-4 mb-4" alt="">
                <h3>Username: <?php echo $userInfo['username']; ?></h3>
                <h3>Email: <?php echo $userInfo['email']; ?></h3>
                <h3>Phone Number: <?php echo $userInfo['contact_number']; ?></h3>
              </div>

              <!-- Profile Update Form -->
              <div class="col-md-6">
                <form action="core/handleForms.php" method="POST">
                  <div class="card-body">
                    <div class="form-group">
                      <label>Username</label>
                      <input type="text" class="form-control" value="<?php echo $userInfo['username']; ?>" disabled>
                    </div>
                    <div class="form-group">
                      <label>Email</label>
                      <input type="email" class="form-control" value="<?php echo $userInfo['email']; ?>" disabled>
                    </div>
                    <div class="form-group">
                      <label>Contact Number</label>
                      <input type="text" class="form-control" name="contact_number" 
                             value="<?php echo $userInfo['contact_number']; ?>" required>
                    </div>
                    <div class="form-group">
                      <label>Bio</label>
                      <textarea name="bio_description" class="form-control"><?php echo $userInfo['bio_description']; ?></textarea>
                    </div>
                    <div class="form-group">
                      <label>Display Picture</label>
                      <input type="file" class="form-control" name="display_picture">
                    </div>
                    <input type="submit" class="mt-4 btn btn-primary float-right" name="updateUserBtn" value="Update Profile">
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Category Management Section (only for Fiverr Admins) -->
        <?php if ($userObj->isAdmin()): ?>
        <div class="card shadow mb-4">
          <div class="card-header bg-dark text-white">Category Management</div>
          <div class="card-body">
            <!-- Add Category -->
            <form action="core/handleForms.php" method="POST" class="mb-3">
              <div class="form-group">
                <label>New Category</label>
                <input type="text" name="category_name" class="form-control" required>
              </div>
              <button type="submit" name="addCategoryBtn" class="btn btn-success">Add Category</button>
            </form>

            <!-- Add Subcategory -->
            <form action="core/handleForms.php" method="POST" class="mb-3">
              <div class="form-group">
                <label>Select Category</label>
                <select name="category_id" class="form-control" required>
                  <?php 
                  $categories = $categoryObj->getCategories();
                  foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['category_id']; ?>"><?php echo $cat['category_name']; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label>New Subcategory</label>
                <input type="text" name="subcategory_name" class="form-control" required>
              </div>
              <button type="submit" name="addSubcategoryBtn" class="btn btn-success">Add Subcategory</button>
            </form>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
