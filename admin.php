<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$page = $_GET['page'] ?? "dashboard";
if ($page != "article") {
    $page = "dashboard";
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - Dinata Store PS</title>
    <link rel="icon" href="img/logo.png" />
    <script
      src="https://code.jquery.com/jquery-3.7.1.min.js"
      integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
      crossorigin="anonymous"
    ></script>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      @media (min-width: 992px) {
        .navbar {
          background-color: rgba(248, 249, 250, 0.65) !important;
          -webkit-backdrop-filter: blur(12px);
          backdrop-filter: blur(12px);
          box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }
      }

      .navbar .nav-link:hover {
        color: var(--bs-primary);
        text-decoration: underline;
        text-underline-offset: 0.4rem;
      }

      #search::placeholder {
        font-size: 0.875rem;
      }

      #search:focus {
        border-color: #86b7fe;
        border-width: 1.5px;
        box-shadow: none;
      }

      .table thead.table-primary {
        --bs-table-color: #fff;
        --bs-table-bg: #0d6efd;
        --bs-table-border-color: #0a58ca;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="admin.php">Dinata Store PS</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarAdmin"
          aria-controls="navbarAdmin"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarAdmin">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link <?= $page == "dashboard" ? "active" : "" ?>" href="admin.php?page=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $page == "article" ? "active" : "" ?>" href="admin.php?page=article">Article</a>
            </li>
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <?= htmlspecialchars(ucfirst($_SESSION['username'])) ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-4">
      <?php
      if ($page == "article") {
          include "article.php";
      } else {
          echo "<h4>Selamat Datang " . htmlspecialchars($_SESSION['username']) . "</h4>";
      }
      ?>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>