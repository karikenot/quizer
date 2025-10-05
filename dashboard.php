<?php
    session_start();
    include 'service/database.php';
    
    if(isset($_POST['logout'])) {
        session_unset();
        session_destroy();
        header('location: index.php');
    }

    if($_SESSION['is_login'] == false) {
        header ('location: index.php');
    }

    $role = $_SESSION['role'];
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
<body class="dashboard-body">
    <?php include 'components/header.php'; ?>

    <table>
        <?php
        $username = $_SESSION['username'];
        $sql1 = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql1);
        
        if($row = mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>User ID</td>";
                echo "<td> : " . $row['user_id'] . "</td>";
                echo "<tr>";
                echo "<tr>";
                echo "<td>Username</td>";
                echo "<td> : $username</td>";
                echo "<tr>";
                echo "<tr>";
                echo "<td>Email</td>";
                echo "<td> : " . $row['email'] . "</td>";
                echo "<tr>";
                echo "<tr>";
                echo "<td>Role</td>";
                echo "<td> : " . $row['role'] . "</td>";
                echo "<tr>";
                echo "<tr>";
                echo "<td>Created At</td>";
                echo "<td> : " . $row['created_at'] . "</td>";
                echo "<tr>";
            }
        }
        ?>
    </table>

    <form action="dashboard.php" method="post">
        <button type="submit" class="btn-pri" name="logout" method='post'>Logout</button>
    </form>
<br><br>
    
    <?php 
    if($role == "operator" or $role == "admin") {
        echo "<a class='btn-pri' href='quizer_main.php'>Kelola Quizer</a>";
    } else {
        echo "halo vro";
    }
    ?>
</body>
</html>