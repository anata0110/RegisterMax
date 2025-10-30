<?php
require "connection.php";

$err = '';
$success = false;

if (isset($_POST['submit'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $err = "Email dan password harus diisi.";
    } else {
        // cek email exist
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $err = "Email sudah terdaftar!";
        } else {
            $encryptedPassword = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $ins->bind_param("ss", $email, $encryptedPassword);
            if ($ins->execute()) {
                $success = true;
                // redirect ke login (opsional)
                header("Location: login.php?registered=1");
                exit();
            } else {
                $err = "Gagal registrasi!";
            }
            $ins->close();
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
  <title>Register</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="main">
    <div class="div-content">
      <h1>Register</h1>
      <div class="div-box">
        <?php if ($err): ?>
          <div class="error"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
          <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
          </div>
          <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
          </div>
          <div>
            <input type="submit" name="submit" value="Register">
          </div>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
      </div>
    </div>
  </div>
</body>
</html>
