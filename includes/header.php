<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- main css -->
    <link rel="stylesheet" href="<?= ASSETS ?>css/style.css?v=<?= time() ?>">
    <!-- special font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+RO:wght@100..400&family=Tagesschrift&display=swap" rel="stylesheet">
    <!-- bootstrap -->
    <link rel="stylesheet" href="<?=ASSETS?>css/bootstrap.min.css">
    <!-- for internal style -->
    <?php if (isset($page_css_file)): ?>
      <link href="<?= ASSETS ?>css/<?= $page_css_file ?>?v=<?= time() ?>" rel="stylesheet">
    <?php endif; ?>
    <!-- media query -->
     <link rel="stylesheet" href="<?=ASSETS?>css/media-query.css">
    <title><?php echo $pageTitle ?? 'Coffee Shop'; ?></title>
</head>
<body>
      <!-- Start Navbar -->
      <nav class="navbar navbar-expand-lg bg-black-transparent  fixed-top">
        <div class="container d-flex justify-content-between  align-items-center ">
          <a class="navbar-brand text-white" href="<?= BURL ?>"><h3>Cozy</h3></a>
          
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          
          <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
            <ul class="navbar-nav mb-2 mb-lg-0 d-flex gap-3">
              <li>
                <a class="nav-link active text-white" aria-current="page" <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
 href="<?= BURL ?>index.php">Home</a>
              </li>
              <li class="nav-item ">
                <a class="nav-link text-white" <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
 href="<?= PAGES ?>menu.php">Our Menu</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white" <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
 href="<?= PAGES ?>gallary.php">Gallery</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white" <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
 href="<?= PAGES ?>members.php">Members</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white" <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
 href="<?= PAGES ?>help.php">Help</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white" <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
 href="<?= PAGES ?>contact.php">Contact</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      
       <!-- End Navbar -->