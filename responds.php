<?php

    session_start();
    include 'service/database.php';
    $quizer_id = $_GET['id'];


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responds</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
    <body>
    <?php include 'components/header.php'; ?>
    <?php        
        $sql1 = "SELECT * FROM responds WHERE quizer_id = '$quizer_id' ORDER BY created_at DESC";
        $result = mysqli_query($conn, $sql1);

        if($row = mysqli_num_rows($result) > 0) {
            echo "<table><thead><td>ID</td><td>Responden</td><td>Q1 Answer</td><td>Q2 Answer</td><td>Q3 Answer</td><td>Q4 Answer</td><td>Q5 Answer</td></thead>";
            while($row = mysqli_fetch_assoc($result)) {
                $sql2 = "SELECT * FROM users WHERE user_id = $row[user_id]";
                $result1 = mysqli_query($conn, $sql2);
                
                echo "<tr>";
                echo "<td>" . $row['respond_id'] . "</td>";
                if($row2 = mysqli_num_rows($result1) > 0) {
                    while($row2 = mysqli_fetch_assoc($result1)) {
                        echo "<td>" . $row2['username'] . "</td>";
                    }
                }
                echo "<td>" . $row['q1a'] . "</td>";
                echo "<td>" . $row['q2a'] . "</td>";
                echo "<td>" . $row['q3a'] . "</td>";
                echo "<td>" . $row['q4a'] . "</td>";
                echo "<td>" . $row['q5a'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    ?>
    </body>
</html>