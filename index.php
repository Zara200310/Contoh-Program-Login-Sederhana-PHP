<?php
include("config.php");

if(isset($_SESSION['user_id'])){
    header("Location: list-siswa.php");
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($db,$_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $query = mysqli_query($db,$sql);

    if(mysqli_num_rows($query) == 1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama_lengkap'];

            header("Location: list-siswa.php");
            exit();

        }else{
            $error = "Password salah!";
        }

    }else{
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Pendaftaran Siswa</title>

    <style>
        body{
            font-family: Arial;
            background:#f5f5f5;
        }

        .login-box{
            width:350px;
            margin:100px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        input{
            width:100%;
            padding:10px;
            margin-bottom:10px;
        }

        button{
            width:100%;
            padding:10px;
            background:#28a745;
            color:white;
            border:none;
        }

        .error{
            color:red;
        }
    </style>

</head>
<body>

<div class="login-box">

    <h2 align="center">Login Admin</h2>

    <?php if($error != ""){ ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="login">
            Login
        </button>

<p align="center">
    <a href="register.php">Tambah User</a>
    |
    <a href="lupa-password.php">Lupa Password?</a>
</p>

    </form>

</div>

</body>
</html>