<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
} 

// Fetch categories + subcategories
$categories = $categoryObj->getCategoriesWithSubcategories(); 

// Handle filter
$filterCategoryId = $_GET['category_id'] ?? '';
$filterSubcategoryId = $_GET['subcategory_id'] ?? '';

if (!empty($filterSubcategoryId)) {
  $getProposals = $proposalObj->getProposalsBySubcategory($filterSubcategoryId);
} elseif (!empty($filterCategoryId)) {
  $getProposals = $proposalObj->getProposalsByCategory($filterCategoryId);
} else {
  $getProposals = $proposalObj->getProposals();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { font-family: "Arial"; }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center">
      Hello there and welcome! 
      <span class="text-success"><?php echo $_SESSION['username']; ?>.</span> 
      Double click to edit your offers and then press enter to save!
    </div>

    <!-- Filter Form -->
    <form method="GET" class="my-4">
      <div class="form-row justify-content-center">
        <div class="col-md-3">
          <select name="category_id" id="category_id" class="form-control">
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo $cat['category_id']; ?>" <?php if ($filterCategoryId == $cat['category_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($cat['category_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select name="subcategory_id" id="subcategory_id" class="form-control">
            <option value="">-- Select Subcategory --</option>
            <?php 
              if (!empty($filterCategoryId)) {
                foreach ($categories as $cat) {
                  if ($cat['category_id'] == $filterCategoryId) {
                    foreach ($cat['subcategories'] as $sub) {
                      echo "<option value='{$sub['subcategory_id']}' " . 
                           ($filterSubcategoryId == $sub['subcategory_id'] ? 'selected' : '') . 
                           ">{$sub['subcategory_name']}</option>";
                    }
                  }
                }
              }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary btn-block">Filter</button>
        </div>
        <div class="col-md-2">
          <a href="index.php" class="btn btn-secondary btn-block">Reset</a>
        </div>
      </div>
    </form>

    <!-- Session messages -->
    <div class="text-center">
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          if ($_SESSION['status'] == "200") {
            echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
          } else {
            echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
          }
        }
        unset($_SESSION['message']);
        unset($_SESSION['status']);
      ?>
    </div>

    <!-- Proposals -->
    <div class="row justify-content-center">
      <div class="col-md-12">
        <?php if (empty($getProposals)): ?>
          <div class="alert alert-warning text-center">No proposals found.</div>
        <?php else: ?>
          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <h2>
                    <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id'] ?>">
                      <?php echo $proposal['username']; ?>
                    </a>
                  </h2>
                  <img src="<?php echo '../images/'.$proposal['image']; ?>" class="img-fluid" alt="">
                  <p class="mt-4 mb-4"><?php echo $proposal['description']; ?></p>
                  <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?> PHP</i></h4>
                </div>
                <div class="col-md-6">
                  <div class="card" style="height: 600px;">
                    <div class="card-header"><h2>All Offers</h2></div>
                    <div class="card-body overflow-auto">
                      <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                      <?php foreach ($getOffersByProposalID as $offer) { ?>
                        <div class="offer">
                          <h4><?php echo $offer['username']; ?> 
                            <span class="text-primary">( <?php echo $offer['contact_number']; ?> )</span>
                          </h4>
                          <small><i><?php echo $offer['offer_date_added']; ?></i></small>
                          <p><?php echo $offer['description']; ?></p>

                          <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                            <form action="core/handleForms.php" method="POST">
                              <div class="form-group">
                                <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                                <input type="submit" class="btn btn-danger" value="Delete" name="deleteOfferBtn">
                              </div>
                            </form>

                            <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none">
                              <div class="form-group">
                                <label>Description</label>
                                <input type="text" class="form-control" value="<?php echo $offer['description']; ?>" name="description">
                                <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                                <input type="submit" class="btn btn-primary form-control" name="updateOfferBtn">
                              </div>
                            </form>
                          <?php } ?>
                          <hr>
                        </div>
                      <?php } ?>
                    </div>
                    <div class="card-footer">
                      <?php 
                        $existingOffer = $offerObj->getOfferByUserAndProposal($_SESSION['user_id'], $proposal['proposal_id']);
                        if ($existingOffer) {
                            echo "<h5 class='text-danger'>You have already submitted an offer for this proposal.</h5>";
                        } else {
                      ?>
                        <form action="core/handleForms.php" method="POST">
                          <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="description" required>
                            <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                            <input type="submit" class="btn btn-primary float-right mt-4" name="insertOfferBtn"> 
                          </div>
                        </form>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script>
    $('.offer').on('dblclick', function () {
      $(this).find('.updateOfferForm').toggleClass('d-none');
    });

    // Subcategory reload
    $('#category_id').on('change', function () {
      const catId = $(this).val();
      window.location.href = "index.php?category_id=" + catId;
    });
  </script>
</body>
</html>
