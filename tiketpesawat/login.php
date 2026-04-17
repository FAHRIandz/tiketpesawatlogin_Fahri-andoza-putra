<?php
session_start();
require_once 'koneksi.php';

$error = '';
$success = '';
$activeTab = isset($_POST['register']) ? 'register' : 'login';

// LOGIN
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: tiket.php");
        exit();
    }
    $error = "Username atau password salah!";
}

// REGISTER
if (isset($_POST['register'])) {
    if ($_POST['reg_password'] != $_POST['confirm_password']) {
        $error = "Password tidak cocok!";
    } elseif (strlen($_POST['reg_password']) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $username = mysqli_real_escape_string($conn, $_POST['reg_username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

        if (!mysqli_query($conn, "INSERT INTO users (username, password, email) VALUES ('$username','$password','$email')")) {
            $error = "Username sudah digunakan!";
        } else {
            $success = "Registrasi berhasil!";
            $activeTab = 'login';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: url('background1.jpg.jpeg') no-repeat center center fixed;
    background-size: cover;
}

.box {
    width: 380px;
    background: rgba(255,255,255,0.9);
    padding: 20px;
    margin: 50px auto;
    border-radius: 10px;
}

button {
    padding: 8px;
    background: #4facfe;
    border: none;
    color: white;
    cursor: pointer;
}

.error { color: red; }
.success { color: green; }
</style>
</head>

<body>

<!-- PILIH BACKGROUND -->
<div style="text-align:center;">
    <select onchange="gantiBg(this.value)">
        <option value="background1.jpg">Background 1</option>
        <option value="bg2.jpg">Background 2</option>
        <option value="bg3.jpg">Background 3</option>
    </select>
</div>

<div class="box">
<h3>LOGIN / DAFTAR</h3>

<?php if($error) echo "<div class='error'>$error</div>"; ?>
<?php if($success) echo "<div class='success'>$success</div>"; ?>

<button onclick="showTab('login')">LOGIN</button>
<button onclick="showTab('register')">DAFTAR</button>

<div id="login">
<form method="post">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button name="login">LOGIN</button>
</form>
</div>

<div id="register" style="display:none;">
<form method="post">
<input type="text" name="reg_username" placeholder="Username" required><br><br>
<input type="email" name="email" placeholder="Email"><br><br>
<input type="password" name="reg_password" placeholder="Password" required><br><br>
<input type="password" name="confirm_password" placeholder="Konfirmasi" required><br><br>
<button name="register">DAFTAR</button>
</form>
</div>

</div>

<script>
function showTab(tab) {
    document.getElementById('login').style.display = 'none';
    document.getElementById('register').style.display = 'none';
    document.getElementById(tab).style.display = 'block';
}

function gantiBg(bg) {
    document.body.style.background = "url('" + bg + "') no-repeat center center fixed";
    document.body.style.backgroundSize = "cover";
}
</script>

</body>
</html>