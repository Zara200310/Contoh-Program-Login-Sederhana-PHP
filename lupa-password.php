<?php
include("config.php");

$pesan = "";

if(isset($_POST['reset'])){

    $username = $_POST['username'];
    
    $sql = mysqli_query(
        $db,
        "SELECT * FROM users
         WHERE username='$username'"
    );

    if(mysqli_num_rows($sql)==1){

        $passwordBaru = password_hash(
            "123456",
            PASSWORD_DEFAULT
        );

        mysqli_query(
            $db,
            "UPDATE users
             SET password='$passwordBaru'
             WHERE username='$username'"
        );

        $pesan =
        "Password berhasil direset menjadi: 123456";

    }else{

        $pesan = "Data tidak cocok!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lupa Password</title>
</head>
<body>

<h2>Lupa Password</h2>

<?php echo $pesan; ?>

<form method="POST">

    <p>
        Username<br>
        <input type="text"
               name="username"
               required>
    </p>

    <button name="reset">
        Reset Password
    </button>

</form>

<p>
    <a href="index.php">Kembali Login</a>
</p>

</body>
</html>