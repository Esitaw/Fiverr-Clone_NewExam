<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if ($userObj->isAdmin()) {
    header("Location: ../client/index.php");
    exit;
} 

$categoryObj = new Category();

// Get all categories
$categories = $categoryObj->getCategories();

// Preload all subcategories grouped by category
$allSubcategories = [];
foreach ($categories as $cat) {
    $subs = $categoryObj->getSubcategories($cat['category_id']);
    // Make sure array keys match exactly what JS expects
    $allSubcategories[$cat['category_id']] = array_map(function($sub) {
        return [
            'id' => $sub['subcategory_id'],
            'name' => $sub['subcategory_name']
        ];
    }, $subs);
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
    img { max-width: 100%; height: auto; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid">
    <div class="display-4 text-center mt-3 mb-3">
      Hello there and welcome! <span class="text-success"><?= $_SESSION['username']; ?></span>. Add Proposal Here!
    </div>

    <div class="row">
      <!-- Proposal Form -->
      <div class="col-md-5">
        <div class="card mt-4 mb-4">
          <div class="card-body">
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
              <?php  
              if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                  $color = $_SESSION['status'] === "200" ? "green" : "red";
                  echo "<h5 style='color: {$color};'>{$_SESSION['message']}</h5>";
              }
              unset($_SESSION['message'], $_SESSION['status']);
              ?>

              <h1 class="mb-4 mt-4">Add Proposal Here!</h1>

              <!-- Category -->
              <div class="form-group">
                  <label for="category_id">Category</label>
                  <select name="category_id" id="category_id" class="form-control" required>
                      <option value="">-- Select Category --</option>
                      <?php foreach ($categories as $cat): ?>
                          <option value="<?= $cat['category_id']; ?>">
                              <?= htmlspecialchars($cat['category_name']); ?>
                          </option>
                      <?php endforeach; ?>
                  </select>
              </div>

              <!-- Subcategory -->
              <div class="form-group">
                  <label for="subcategory_id">Subcategory</label>
                  <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                      <option value="">-- Select Subcategory --</option>
                  </select>
              </div>

              <!-- Proposal Fields -->
              <div class="form-group">
                <label>Description</label>
                <input type="text" class="form-control" name="description" required>
              </div>
              <div class="form-group">
                <label>Minimum Price</label>
                <input type="number" class="form-control" name="min_price" required>
              </div>
              <div class="form-group">
                <label>Max Price</label>
                <input type="number" class="form-control" name="max_price" required>
              </div>
              <div class="form-group">
                <label>Image</label>
                <input type="file" class="form-control" name="image" required>
              </div>

              <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewProposalBtn" value="Submit Proposal">
            </form>
          </div>
        </div>
      </div>

      <!-- List of Proposals -->
      <div class="col-md-7">
        <?php $getProposals = $proposalObj->getProposals(); ?>
        <?php foreach ($getProposals as $proposal): ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <h2>
                <a href="other_profile_view.php?user_id=<?= $proposal['user_id']; ?>">
                  <?= htmlspecialchars($proposal['username']); ?>
                </a>
              </h2>
              <img src="<?php echo '../images/' . $proposal['image']; ?>" alt="Proposal Image">
              <p class="mt-4"><i><?= $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?= htmlspecialchars($proposal['description']); ?></p>
              <h4>
                <i><?= number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i>
              </h4>
              <p>
                <b>Category:</b> <?= htmlspecialchars($proposal['category_name'] ?? 'N/A'); ?><br>
                <b>Subcategory:</b> <?= htmlspecialchars($proposal['subcategory_name'] ?? 'N/A'); ?>
              </p>
              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <script>
    const allSubcategories = <?= json_encode($allSubcategories); ?>;

    document.getElementById('category_id').addEventListener('change', function() {
        const catId = this.value;
        const subSelect = document.getElementById('subcategory_id');
        subSelect.innerHTML = '<option value="">-- Select Subcategory --</option>';

        if (catId && allSubcategories[catId]) {
            allSubcategories[catId].forEach(sub => {
                subSelect.innerHTML += `<option value="${sub.id}">${sub.name}</option>`;
            });
        }
    });
  </script>
</body>
</html>
