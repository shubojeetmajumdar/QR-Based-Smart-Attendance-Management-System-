<?php
// (Later we will add login validation here)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Smart Attendance</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background: #f4f6f9;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #111827;
            color: #fff;
            padding: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            text-decoration: none;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #2563eb;
            color: #fff;
        }

        /* Main Content */
        .main {
            flex: 1;
            padding: 20px;
        }

        .header {
            font-size: 22px;
            margin-bottom: 20px;
        }

        .cards {
            display: flex;
            gap: 20px;
        }

        .card {
            flex: 1;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background: #2563eb;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn:hover {
            background: #1e40af;
        }

    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Attendance</h2>
    <a href="#">Dashboard</a>
    <a href="generate_qr.php">Generate QR</a>
    <a href="view.php">View Attendance</a>
    <a href="index.php">Logout</a>
</div>

<!-- Main -->
<div class="main">
    <div class="header">Welcome, Teacher 👋</div>

    <div class="cards">
        <div class="card">
            <h3>Generate QR</h3>
            <p>Create QR for attendance</p>
            <a href="generate_qr.php" class="btn">Open</a>
        </div>

        <div class="card">
            <h3>View Attendance</h3>
            <p>Check student records</p>
            <a href="view.php" class="btn">View</a>
        </div>

        <div class="card">
            <h3>Scan QR</h3>
            <p>Student scan page</p>
            <a href="scan.html" class="btn">Scan</a>
        </div>
    </div>
</div>

</body>
</html>