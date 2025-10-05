<?php

    session_start();
    include 'service/database.php';

    $msg = null;
    $quizer_id = $_GET['id'];

    if(isset($_POST['submit'])){
        $user_id = $_SESSION['user_id'];
        $q1a = $_POST['q1'];
        $q2a = $_POST['q2'];
        $q3a = $_POST['q3'];
        $q4a = $_POST['q4'];
        $q5a = $_POST['q5'];
        $quizer_id = $quizer_id;
        

        $sql2 = "INSERT INTO responds (quizer_id, user_id, q1a, q2a, q3a, q4a, q5a) VALUES ('$quizer_id', '$user_id', '$q1a', '$q2a', '$q3a', '$q4a', '$q5a')";
        if(mysqli_query($conn, $sql2)) {
            $msg = "Jawaban anda telah dikirim";
        } else {
            $msg = "Jawaban anda gagal dikirim";
        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter ID</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
    <body>
    <?php include 'components/header.php'; ?>
    <div class="form-cont">
        <?php
            $sql1 = "SELECT * FROM quizers WHERE quizer_id = '$quizer_id'";
            $result = mysqli_query($conn, $sql1);

            if($row = mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="formc">';
                    echo '<h3>' . $row['title'] . "</h3> <form action='quizer.php?id=$quizer_id' method='post'>";
                    echo '<label for="q1">' . $row['q1'] . '</label> <br> <textarea name="q1"></textarea> <br><br>';
                    echo '<label for="q2">' . $row['q2'] . '</label> <br> <textarea name="q2"></textarea> <br><br>';
                    echo '<label for="q3">' . $row['q3'] . '</label> <br> <textarea name="q3"></textarea> <br><br>';
                    echo '<label for="q4">' . $row['q4'] . '</label> <br> <textarea name="q4"></textarea> <br><br>';
                    echo '<label for="q5">' . $row['q5'] . '</label> <br> <textarea name="q5"></textarea> <br><br>';
                    echo '<input type="submit" name="submit" value="Submit" class="btn-pri">';
                    echo '</form> </div>';
                }
            } else {
                echo 'ID TIDAK VALID';
            }    
        ?>
    </div>
    <?php
    
        if($msg == "Jawaban anda telah dikirim"){
            echo "<p class='success'>" . $msg . "</p>";
        } else {
            echo "<p class='failed'>" . $msg . "</p>";
        }

    ?>
    </body>
</html>