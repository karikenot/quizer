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
    $user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Dashboard</title>
</head>
<body class="dashboard-body">
    <?php include 'components/header.php'; ?>

    <h2 class="h22">Quizer Anda</h2>
    <div class="quizer-cont">
        <?php
            $sql1 = "SELECT * FROM quizers WHERE user_id = '$user_id'";
            $result = mysqli_query($conn, $sql1);

            if($row = mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
            echo "<div class='quizer-card'>";
            echo "<h3>" . $row['title'] . "</h3> <br>";
            echo "<p>" . $row['q1'] . "</p><br>";
            echo "<p> Visibility :" . $row['visibility'] . "</p><br>";
            echo "<p> ID :" . $row['quizer_id'] . "</p><br>";
            echo "<p class='date'>" . $row['created_at'] . "</p><br>";
            echo "<a class='btn-pri' href='responds.php?id=$row[quizer_id]'> Lihat Responden </a>";
            echo "<a class='btn-sec edi' href='edit.php?id=$row[quizer_id]'> Edit </a>";
            echo "</div>";
            }
        }
        ?>
   </div><br>
   <a class="btn-pri cre" href="create.php">Buat Quizer</a>
</body>
</html>