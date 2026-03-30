<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Attendance System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            background: url('https://i.pinimg.com/1200x/64/31/55/643155cd8caec4c2779194a5da75e707.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Dark overlay */
        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .login-box {
            width: 350px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            text-align: center;
            color: #fff;
        }

        .login-box h2 {
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 14px;
            margin-bottom: 30px;
            color: #ddd;
        }

        .input-box {
            position: relative;
            margin-bottom: 25px;
        }

        .input-box input {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: none;
            border-bottom: 2px solid #fff;
            outline: none;
            color: #fff;
            font-size: 16px;
        }

        .input-box label {
            position: absolute;
            top: 10px;
            left: 0;
            color: #ccc;
            pointer-events: none;
            transition: 0.3s;
        }

        .input-box input:focus ~ label,
        .input-box input:valid ~ label {
            top: -12px;
            font-size: 12px;
            color: #00c6ff;
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: #fff;
            font-size: 16px;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
        }
    </style>

</head>
<body>

<div class="container">
    <div class="login-box">
        <h2>Smart Attendance</h2>
        <p class="subtitle">Login to continue</p>

        <form action="dashboard.php" method="POST">
            <div class="input-box">
                <input type="text" name="username" required>
                <label>Username</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit">Login</button>
        </form>
    </div>
</div>

</body>
</html>