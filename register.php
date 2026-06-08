<?php
include("config.php");

$pesan = "";

if(isset($_POST['simpan'])){

    $nama = mysqli_real_escape_string($db,$_POST['nama']);
    $username = mysqli_real_escape_string($db,$_POST['username']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $cek = mysqli_query(
        $db,
        "SELECT * FROM users WHERE username='$username'"
    );

    if(mysqli_num_rows($cek) > 0){

        $pesan = "Username sudah digunakan!";

    }else{

        mysqli_query(
            $db,
            "INSERT INTO users(nama_lengkap,username,password)
             VALUES('$nama','$username','$password')"
        );

        $pesan = "User berhasil dibuat!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>

<h2>Tambah User</h2>

<?php echo $pesan; ?>

<form method="POST">

    <p>
        Nama Lengkap<br>
        <input type="text" name="nama" required>
    </p>

    <p>
        Username<br>
        <input type="text" name="username" required>
    </p>

    <p>
        Password<br>
        <input type="password" name="password" required>
    </p>

    <button name="simpan">
        Simpan
    </button>

</form>

<p>
    <a href="index.php">Kembali Login</a>
</p>

</body>
</html>