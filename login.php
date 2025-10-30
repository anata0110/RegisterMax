<?php
session_start();
require "connection.php";

$err = '';

if (isset($_POST['submit'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $err = "Email dan password harus diisi.";
    } else {
        // prepared statement
        $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                // login sukses
                $_SESSION['logged_in'] = true;
                $_SESSION['email'] = $row['email'];
                $_SESSION['user_id'] = $row['id'];

                header("Location: index.php");
                exit();
            } else {
                $err = "Password kamu salah.";
            }
        } else {
            $err = "Akun kamu tidak terdaftar.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="main">
    <div class="div-content">
      <h1>Login</h1>
      <div class="div-box">
        <?php if ($err): ?>
          <div class="error"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" autocomplete="off">
          <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
          </div>

          <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
          </div>

          <div>
            <input type="submit" name="submit" value="Login">
          </div>
        </form>

        <p>Belum punya akun? <a href="register.php">Register</a></p>
      </div>
    </div>
  </div>
</body>
</html>
