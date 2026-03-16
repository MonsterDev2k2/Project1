<?php
if (isset($_POST["sbm"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $sql = "SELECT * FROM tbl_user WHERE `username` = '$username' AND `userpass` = '$password'";
    $query = mysqli_query($connect, $sql);
    $check = mysqli_num_rows($query);
    if ($check == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        header("location:index.php");
    }
    else {
        $error = '<div class="error-login">Tài khoản không hợp lệ!</div>';
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      align-items: center;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .error-login {
        color: rgba(235, 42, 20, 0.937);
        border-radius: 3px;
        background-color: rgba(236, 190, 185, 0.937);
        width: 100%;
        text-align: center;
        height: 50px;
        line-height: 50px;
        margin-bottom: 20px;
    }
    .login-container {
      background: white;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      width: 320px;
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 25px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      box-sizing: border-box;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #4285f4;
      border: none;
      color: white;
      font-size: 15px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background-color: #3367d6;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Đăng nhập</h2>
      <?php
      if (isset($error)) {
          echo $error;
      }
      ?>
    <form method="post">
      <div class="form-group">
        <input class="form-control" name="username"  type="text" placeholder="Tên đăng nhập" required>
      </div>
      <div class="form-group">
        <input class="form-control" name="password" type="password" placeholder="Mật khẩu" required>
      </div>
      <button name="sbm" type="submit">Đăng nhập</button>
    </form>

  </div>
</body>
</html>
