<?php
    session_start();
    include 'service/database.php';
    $msg = null;

    if(isset($_POST['submit'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = hash('sha256', $_POST['password']);
        
        try {
            $sql1 = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
            if(mysqli_query($conn, $sql1)){
                $msg = 'Berhasil Daftar';
            } else {
                $msg = 'Gagal Daftar';
            }
        } catch (mysqli_sql_exception) {
            $msg = 'Email telah digunakan';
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
    <title>Daftar</title>
</head>
<body>
    <?php include 'components/header.php'; ?>
    <div class="form-cont">
        <div class="formc">
            <h2>Daftar</h2><br>
            <form action="register.php" method="post" class="form">
                <label for="username">Username</label>
                <input type="text" name="username" ><br>
                <label for="email">Email</label>
                <input type="email" name="email" ><br>
                <label for="password">Password</label>
                <input type="password" name="password"><br>
                <input type="submit" name="submit" value="Daftar" class="btn-pri"><br>
            </form>
            <?php
            
            if($msg == 'Berhasil Daftar') {
                echo "<p class='success'>" . $msg . "</p>";
            } else {
                echo "<p class='failed'>" . $msg . "</p>";
            }
            
            ?>
        </div>
    </div>
</body>
</html>