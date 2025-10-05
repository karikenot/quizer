<?php
    session_start();
    include 'service/database.php';
    $msg = null;

    if(isset($_SESSION['is_login'])){
        header('location: dashboard.php');
    }

    if(isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = hash('sha256', $_POST['password']);
        $sql1 = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($conn, $sql1);

        if(mysqli_num_rows($result) > 0){
            $data = $result->fetch_assoc();
            $_SESSION["username"] = $data["username"];
            $_SESSION["is_login"] = true;
            $_SESSION["user_id"] =  $data["user_id"];
            $_SESSION["role"] =  $data["role"];
            header('location: dashboard.php');

            $msg = 'Berhasil Login';
        } else {
            $msg = 'Gagal Login';
        }



    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Login</title>
</head>
<body>
    <?php include 'components/header.php'; ?>
    <div class="form-cont">
        <div class="formc">
            <h2>Login</h2><br>
            <form action="login.php" method="post" class="form">
                <label for="email">Email</label>
                <input type="email" name="email" ><br>
                <label for="password">Password</label>
                <input type="password" name="password"><br>
                <input type="submit" name="submit" value="Login" class="btn-pri"><br>
            </form>
            <?php
            
            if($msg == 'Gagal Login') {
                echo "<p class='failed'>" . $msg . "</p>";
            } else {
                echo "<p class='success'>" . $msg . "</p>";
            }
            
            ?>
            <a class="btn-sec" href="register.php">Daftar Akun</a>
        </div>
    </div>
</body>
</html>