<?php include 'database/connection.php'; ?>
<!DOCTYPE html>
<html lang="en">

<?php include 'partials/head.php' ?>

<body>
  <div class="admin-shell">
    <!-- sidebar -->
    <?php include 'components/sidebar.php' ?>

    <div class="admin-main">
      <!-- header -->
      <?php include 'components/header.php' ?>

      <main class="dashboard-content">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
        switch ($page) {
          case 'dashboard':
            include 'pages/dashboard.php';
            break;

          case 'hero':
            include 'pages/hero/hero.php';
            break;

          case 'hero-tambah':
            include 'pages/hero/tambah.php';
            break;

          case 'about':
            include 'pages/about/about.php';
            break;

          case 'about-tambah':
            include 'pages/about/tambah.php';
            break;

          case 'portfolio':
            include 'pages/portfolio/portfolio.php';
            break;

          case 'portfolio-tambah':
            include 'pages/portfolio/tambah.php';
            break;

          case 'contact':
            include 'pages/contact/contact.php';
            break;

        } ?>
      </main>

      <!-- footer -->
      <?php include 'components/footer.php' ?>

    </div>
  </div>

  <?php include 'partials/script.php' ?>
</body>

</html>