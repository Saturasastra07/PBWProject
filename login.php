<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$userInput = "";
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $userInput = $_POST['user'] ?? "";
    $passInput = $_POST['pass'] ?? "";

    $username = $userInput;
    $password = md5($passInput);

    $stmt = $conn->prepare("SELECT * FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    if (!empty($row)) {
        $_SESSION['username'] = $username;
        header("location:admin.php");
        exit;
    } else {
        $pesan = "Username dan Password Salah";
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Dinata Store PS</title>
    <link rel="icon" href="img/logo.png" />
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
      .glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.3);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
      }

      .form-control.glass-input {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
      }

      .form-control.glass-input::placeholder {
        color: rgba(255, 255, 255, 0.75);
      }

      .form-control.glass-input:focus {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.7);
        box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.15);
        color: #fff;
      }
    </style>
  </head>
  <body
    class="bg-dark"
    style="
      background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.3)),
        url('img/banner2.jpg');
      background-size: cover;
      background-position: top center;
      background-repeat: no-repeat;
    "
  >
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
      <div class="col-12 col-sm-9 col-md-6 col-lg-4">
        <div class="card glass shadow-lg rounded-5 p-2 text-white">
          <div class="card-body">
            <div class="text-center">
              <img src="img/logo2.png" alt="Logo Dinata Store PS" width="70" class="mb-1 rounded-circle" />
              <p class="mb-2">Dinata Store PS</p>
            </div>
            <hr />

            <?php if ($pesan != "") { ?>
              <div class="alert alert-danger rounded-4 py-2" role="alert">
                <?= $pesan ?>
              </div>
            <?php } ?>

            <form method="post">
              <div class="mb-3">
                <input
                  type="text"
                  name="user"
                  class="form-control glass-input rounded-pill"
                  placeholder="Username"
                  value="<?= htmlspecialchars($userInput) ?>"
                  required
                />
              </div>
              <div class="mb-3">
                <input
                  type="password"
                  name="pass"
                  class="form-control glass-input rounded-pill"
                  placeholder="Password"
                  required
                />
              </div>
              <button type="submit" class="btn btn-danger rounded-pill w-100">
                Login
              </button>
            </form>
            <div class="text-center mt-3">
              <a href="index.html" class="link-light small">Kembali ke Home</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>