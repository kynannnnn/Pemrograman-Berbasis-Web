<?php
// memulai session atau melanjutkan session yang sudah ada
session_start();

// menyertakan code dari file koneksi
include "koneksi.php";

// check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location: admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = trim($_POST['user'] ?? '');
    $passInput = $_POST['pass'] ?? '';

    if ($userInput === "") {
        echo "Username tidak boleh kosong!";
        exit;
    }

    if ($passInput === "") {
        echo "Password tidak boleh kosong!";
        exit;
    }

    $username = $userInput;
    $password = md5($passInput);

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $hasil = $stmt->get_result();
    $row = $hasil->fetch_assoc();

    // check apakah ada baris hasil data user yang cocok
    if (!empty($row)) {
        $_SESSION['username'] = $row['username'];
        header("location: admin.php");
        exit;
    } else {
        header("location: login.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="bg-danger-subtle"> 
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-6 m-auto">
                <div class="card border-0 shadow rounded-5">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle h1 display-4"></i>
                                 <p>My Daily Journal</p>
                    <hr />
              </div>
              <form action="" method="post" id= "login-form">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />
                
                    <input
                    type="password"
                    name="pass"
                    id="pass"
                    class="form-control my-4 py-2 rounded-4"
                    placeholder="Password"
                />
                
                    <div class="text-center my-3 d-grid">
                      <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("login-form").addEventListener("submit", function(event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();  

      // Cek username kosong
            if (user === "") {
            alert("Username tidak boleh kosong!");
            event.preventDefault(); // stop submit (stop kirim data dari form ke server)
            return;
      }

      // Cek password kosong
            if (pass === "") {
            alert("Password tidak boleh kosong!");
            event.preventDefault(); // stop submit (stop kirim data dari form ke server)
            return;
        }

      // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
  });
</script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script> 
  </body>
</html>