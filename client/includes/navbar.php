<?php
// client/includes/navbar.php

require_once __DIR__ . '/../classloader.php';

// Get all categories with their subcategories
$categories = $categoryObj->getCategoriesWithSubcategories();
?>
<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>

      <!-- Categories & Subcategories Dropdowns -->
      <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $category): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown<?= (int)$category['category_id'] ?>"
               role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown<?= (int)$category['category_id'] ?>">
              <?php if (!empty($category['subcategories'])): ?>
                <?php foreach ($category['subcategories'] as $subcat): ?>
                  <a class="dropdown-item"
                     href="index.php?subcategory=<?= (int)$subcat['subcategory_id'] ?>">
                    <?= htmlspecialchars($subcat['subcategory_name'], ENT_QUOTES, 'UTF-8'); ?>
                  </a>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="dropdown-item text-muted">No subcategories</span>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>
