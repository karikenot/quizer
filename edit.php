<?php
    session_start();
    include 'service/database.php';
    $role = $_SESSION["role"];
    if(!$role == "operator" or !$role == "admin") {
        header ('location: index.php');
    }
    $msg = null;

    if(isset($_POST['submit'])) {

        $title = $_POST['title'];
        $q1 = $_POST['q1'];
        $q2 = $_POST['q2'];
        $q3 = $_POST['q3'];
        $q4 = $_POST['q4'];
        $q5 = $_POST['q5'];
        $quizer_id = $_GET['id'];
        
        $sql1 = "UPDATE quizers SET title = '$title', q1 = '$q1', q2 = '$q2', q3 = '$q3', q4 = '$q4', q5 = '$q5' WHERE quizer_id = '$quizer_id'";
        if(mysqli_query($conn, $sql1)){
            $msg = 'Quizer berhasil diedit';
        } else {
            $msg = 'Quizer gagal diedit';
        }

        
    }
    
    if(isset($_POST['delete'])){
        $quizer_id = $_GET['id'];

        $sql2 = "DELETE FROM quizers WHERE quizer_id = '$quizer_id'";
        if(mysqli_query($conn, $sql2)){
            header ("location:quizer_main.php");
        } else {
            $msg = 'Quizer gagal dihapus';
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
    <title>Edit</title>
</head>
<body class="dashboard-body">
    <?php include 'components/header.php'; ?>

    <?php
            $quizer_id = $_GET['id'];
            $sql1 = "SELECT * FROM quizers WHERE quizer_id = '$quizer_id'";
            $result = mysqli_query($conn, $sql1);
            

            if($row = mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $title = $row['title'];
                    echo '<div class="formc">';
                    echo '<h3>' . $row['title'] . "</h3> <form action='edit.php?id=$quizer_id' method='post'>";
                    echo "<input type='text' name='title' value='$title'>";
                    echo '<textarea name="q1">' . $row['q1'] . '</textarea> <br><br>';
                    echo '<textarea name="q2">' . $row['q2'] . '</textarea> <br><br>';
                    echo '<textarea name="q3">' . $row['q3'] . '</textarea> <br><br>';
                    echo '<textarea name="q4">' . $row['q4'] . '</textarea> <br><br>';
                    echo '<textarea name="q5">' . $row['q5'] . '</textarea> <br><br>';
                    echo '<input type="submit" name="submit" value="Submit" class="btn-pri">';
                    echo '</form> </div>';
                }
            } else {
                echo 'ID TIDAK VALID';
            }    
        ?>

    <?php
            if ($msg == 'Quizer berhasil diedit') {
                echo "<p class='success'>" . $msg . "</p>";
            } else {
                echo "<p class='failed'>" . $msg . "</p>";
            }
    ?>
        <?php
            if(isset($_POST['delete_confirm'])){
                echo "<form action='edit.php?id=$quizer_id' method='post'>";
                echo "<input type='submit' name='delete' value='APA ANDA YAKIN?' class='btn-pri'>";
                echo "</form>";
                
            } else {
                echo "<form action='edit.php?id=$quizer_id' method='post'>";
                echo "<input type='submit' name='delete_confirm' value='HAPUS QUIZER' class='btn-pri'>";
                echo "</form>";
            }
        ?>
</body>
</html>