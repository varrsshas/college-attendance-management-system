
<?php include "includes/header.php"; ?>

<div class="container">

    <div class="card" style="text-align:center; padding:45px 25px;">

        <h2 style="font-size:32px;">
            Welcome to College Attendance Management System
        </h2>

        <p style="font-size:17px; color:#475569;">
            Manage attendance easily, securely and efficiently.
        </p>

        <h3 style="margin-top:35px; color:#12345a;">
            Choose Your Login Portal
        </h3>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <h3>Admin Portal</h3>
                <p>Manage students, faculty, subjects and attendance records.</p>
                <a href="admin/login.php" class="btn">Admin Login</a>
            </div>

            <div class="dashboard-card">
                <h3>Faculty Portal</h3>
                <p>View subjects and mark student attendance.</p>
                <a href="faculty/login.php" class="btn">Faculty Login</a>
            </div>

            <div class="dashboard-card">
                <h3>Student Portal</h3>
                <p>View your attendance records and attendance percentage.</p>
                <a href="student/login.php" class="btn">Student Login</a>
            </div>

        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>
