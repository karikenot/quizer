<?php
    session_start();
    include "service/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Quizer</title>
</head>
<body>
   <?php include 'components/header.php'; ?>
   <div class="section-cont">
        <div>
            <h2>Quizer telah dipercayai dan membantu <span class="em-t">0</span> pelajar!</h2> <br> 
            <p>Sebuah alat untuk membantu meningkatkan kemampuan, kecerdasan, dan kepintaran anda.</p>
            <br><br>
            <a href="enterid.php" class="btn-pri">Ikuti Quizer</a> <a href="login.php" class="btn-sec">Buat Quizer</a>
        </div>
   </div>
   <h2 class="h22">Quizer Public</h2>
   <div class="quizer-cont">
        <?php


            $sql1 = "SELECT * FROM quizers WHERE visibility = 'public' ORDER BY created_at DESC";
            $result = mysqli_query($conn, $sql1);

            if($row = mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
            $user_id = $row['user_id'];
            $sql2 = "SELECT * FROM users WHERE user_id = $user_id";
            $result1 = mysqli_query($conn, $sql2);
            echo "<div class='quizer-card'>";
            echo "<h3>" . $row['title'] . "</h3> <br>";
            echo "<p>" . $row['q1'] . "</p><br>";
            if($row2 = mysqli_num_rows($result1) > 0) {
                while($row2 = mysqli_fetch_assoc($result1)) {
                    echo "<p>Created By: " . $row2['username'] . "</p><br>";
                }
            }
            echo "<p class='date'>" . $row['created_at'] . "</p><br>";
            echo "<a class='btn-pri' href='quizer.php?id=$row[quizer_id]'> Ikuti Quizer </a>";
            echo "</div>";
            }
        }
        ?>
   </div>
</body>
</html>