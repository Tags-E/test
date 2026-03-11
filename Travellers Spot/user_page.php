<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Page</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">

            <div class="logohome">
         <img src="Abfeeccda00a84f1d8faf869e9dd153d5Y.png" alt="Logo">
            <h2 class="Home">My System</h2>
         <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="main-content">
            <div class="card">
                <h1>Welcome to the System 🎉</h1>
                <p>You are successfully logged in.</p>

                <button class="dashboard-btn">Go to Dashboard</button>
            </div>
        </div>
    </div>

</body>
</html>