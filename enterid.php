<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizer</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
<body>
    <?php session_start(); include 'components/header.php'; ?>
    <div class="form-cont">
        <div class="formc">
            <h2>Ikuti sebuah Quiz</h2>
            <form action="quizer.php" class="form" method="get">
                <label for="id">Quizer ID</label>
                <input type="number" name="id">
                <input type="submit" value="Submit" class="btn-pri">
            </form>
            <p>Tidak memiliki ID? Tanyakan kepada guru anda.</p>
        </div>
    </div>
    </body>
</html>