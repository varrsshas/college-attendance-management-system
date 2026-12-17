
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

include "../includes/header.php";
?>

<div class="container">
    <div class="card">
        <h2>Welcome, Admin!</h2>

        <p>You are now in the Admin Dashboard.</p>

        <h3>Manage College Records</h3>

        <br>

        <a href="#" class="btn">Manage Students</a>
        <a href="#" class="btn">Manage Faculty</a>
        <a href="#" class="btn">Manage Subjects</a>
        <a href="#" class="btn">Manage Classes</a>
        <a href="#" class="btn">View Attendance</a>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
