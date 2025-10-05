<?php
    if(isset($_SESSION['is_login'])){
        $username = $_SESSION['username'];
    }
?>

<header>
    <div class="header">
        <a href="/quizer/index.php">
        <h3>Quizer</h3>
        </a>
        <div class="header-sec2">
            <a href="/quizer/support.php">Support</a>
            <a href="/quizer/login.php">
            <?php 
    
            if(isset($_SESSION["username"])) {
                echo "<a href='login.php'>" . $username . "</a>";
            } else {
                echo "<a href='login.php'>Login</a>";
            }
            
            ?></a>
        </div>
    </div>
</header>