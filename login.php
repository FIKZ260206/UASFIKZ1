<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) { 
	header("location:admin.php"); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['user'];
  
  //menggunakan fungsi enkripsi md5 supaya sama dengan password  yang tersimpan di database
  $password = md5($_POST['pass']);

	//prepared statement
  $stmt = $conn->prepare("SELECT username 
                          FROM user 
                          WHERE username=? AND password=?");

	//parameter binding 
  $stmt->bind_param("ss", $username, $password);//username string dan password string
  
  //database executes the statement
  $stmt->execute();
  
  //menampung hasil eksekusi
  $hasil = $stmt->get_result();
  
  //mengambil baris dari hasil sebagai array asosiatif
  $row = $hasil->fetch_array(MYSQLI_ASSOC);

  //check apakah ada baris hasil data user yang cocok
  if (!empty($row)) {
    //jika ada, simpan variable username pada session
    $_SESSION['username'] = $row['username'];

    //mengalihkan ke halaman admin
    header("location:admin.php");
  } else {
	  //jika tidak ada (gagal), alihkan kembali ke halaman login
    header("location:login.php");
  }

	//menutup koneksi database
  $stmt->close();
  $conn->close();
} else {
  
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FIKZ YOWW - My Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      html {
        scroll-behavior: smooth;
      }
      body.dark-mode {
        background-color: #121212 !important;
        color: #f1f1f1;
      }
      body.dark-mode .card {
        background-color: #1e1e1e;
        color: #f1f1f1;
      }
      body.dark-mode header,
      body.dark-mode footer {
        background-color: #0a5c31 !important;
      }
      body.dark-mode .card.bg-primary,
      body.dark-mode .card.bg-success,
      body.dark-mode .card.bg-danger,
      body.dark-mode .card.bg-warning,
      body.dark-mode .card.bg-info,
      body.dark-mode .card.bg-secondary,
      body.dark-mode .card.bg-light {
        background-color: #1e1e1e !important;
        color: #f1f1f1 !important;
      }

      body.dark-mode #identitas table {
        background-color: #121212 !important;
        color: #f1f1f1 !important;
        border-radius: 10px;
        border: 1px solid #333;
      }
      body.dark-mode #identitas th,
      body.dark-mode #identitas td {
        background-color: #121212 !important;
      }
      body.dark-mode #identitas th {
        color: #9ee6b4 !important;
      }
      body.dark-mode #identitas td {
        color: #f1f1f1 !important;
      }

      body.dark-mode .list-group-item {
      background-color: #121212 !important;
      color: #f1f1f1 !important;
      border-color: #333 !important;
    }

      .theme-btn {
        border: none;
        border-radius: 5px;
        padding: 6px 10px;
        margin-left: 5px;
        cursor: pointer;
      }
      .theme-btn i {
        font-size: 18px;
      }
      .theme-btn.dark {
        background-color: #343a40;
        color: white;
      }
      .theme-btn.light {
        background-color: #ffc107;
        color: black;
      }
      #identitas img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #198754;
      }
      @media (max-width: 768px) {
        #identitas img {
          margin-bottom: 15px;
        }
      }
    </style>
  </head>
  <body style="background-color: #f6fff7;">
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
          <form action="" method="post">
            <input
              type="text"
              name="user"
              class="form-control my-4 py-2 rounded-4"
              placeholder="Username"
            />
            <input
              type="password"
              name="pass"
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

<?php
//set variable username dan password dummy
$username = "FIKZ";
$password = "2626";

//check apakah ada request dengan method POST yang dilakukan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //tampilkan isi dari variable array POST menggunakan perulangan
    foreach($_POST as $key => $val){
        echo $key . " : " . $val ."<br>";
    } 

    //check apakah username dan password yang di POST sama dengan data dummy
    if($_POST['user'] == $username AND $_POST['pass'] == $password){
        echo "Username dan Password Benar";
    }else{
        echo "Username dan Password Salah";
    }
};
?>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

<?php
}
?>