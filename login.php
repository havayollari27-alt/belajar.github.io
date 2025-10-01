<?php
session_start();

// Username & password admin (bisa disimpan di database juga)
$admin_user = "admin";
$admin_pass = "Admin#16";

// Jika form login disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === $admin_user && $pass === $admin_pass) {
        $_SESSION["admin"] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Supaya responsive -->
    <title>Login Admin</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #6fb1fc, #a0c4ff);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 10px;
        }
        .welcome-text {
            font-size: 22px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
            text-align: center;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
        }
        .login-box {
            background: #fff;
            padding: 25px 20px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 340px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
            color: #1b3b6f;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        .input-group {
            position: relative;
            margin-bottom: 15px;
        }
        .input-group input {
            width: 100%;
            padding: 10px 38px 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .input-group input:focus {
            border-color: #1b3b6f;
            outline: none;
            box-shadow: 0 0 5px rgba(27,59,111,0.4);
        }
        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            cursor: pointer;
            width: 20px;
            height: 20px;
            fill: #1b3b6f;
        }
        button {
            width: 100%;
            padding: 11px;
            background: #1b3b6f;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #142c52;
        }
        .error {
            color: red;
            margin-top: 12px;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Tulisan sambutan -->
    <div class="welcome-text">Selamat Datang dihalaman Login Admin</div>

    <div class="login-box">
        <h2>Silakan Masuk</h2>

        <form method="POST">
            <label for="username">Username</label>
            <div class="input-group">
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>

            <label for="password">Password</label>
            <div class="input-group">
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                <svg class="toggle-password" id="togglePassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                    <path d="M572.52 241.4C518.2 135.3 407.5 64 288 64S57.8 135.3 3.48 
                    241.4a48.07 48.07 0 0 0 0 45.2C57.8 376.7 168.5 448 288 
                    448s230.2-71.3 284.52-161.4a48.07 48.07 0 0 0 0-45.2zM288 
                    400c-88.4 0-160-71.6-160-160s71.6-160 
                    160-160 160 71.6 160 160-71.6 160-160 
                    160zm0-272a112 112 0 1 0 112 112A112.12 
                    112.12 0 0 0 288 128z"/>
                </svg>
            </div>

            <button type="submit">Login</button>
        </form>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>

    <script>
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");
        let isVisible = false;

        togglePassword.addEventListener("click", () => {
            if (isVisible) {
                password.type = "password";
                togglePassword.innerHTML = `<path d="M572.52 241.4C518.2 135.3 407.5 
                64 288 64S57.8 135.3 3.48 241.4a48.07 48.07 0 0 0 0 
                45.2C57.8 376.7 168.5 448 288 
                448s230.2-71.3 284.52-161.4a48.07 48.07 0 0 0 0-45.2zM288 
                400c-88.4 0-160-71.6-160-160s71.6-160 
                160-160 160 71.6 160 160-71.6 160-160 
                160zm0-272a112 112 0 1 0 112 112A112.12 
                112.12 0 0 0 288 128z"/>`;
            } else {
                password.type = "text";
                togglePassword.innerHTML = `<path d="M320 145a111.3 111.3 0 0 0-31-5c-61.9 
                0-112 50.1-112 112a111.3 111.3 0 0 0 5 
                31l-75.7 75.7C95.4 324.1 80 292.9 80 
                256c0-88.4 71.6-160 160-160 36.9 0 68.1 
                15.4 102.7 26.3L320 145zM573.3 
                241.9C518.8 135.8 407.5 64 288 
                64c-49.7 0-96 14.1-135.2 
                38.3L44.7 210.5c-5.4 4.1-8.7 
                10.6-8.7 17.5s3.3 13.4 
                8.7 17.5l108.1 108.1c39.2 
                24.2 85.5 38.3 135.2 
                38.3 119.5 0 230.8-71.8 
                285.3-177.9 4.8-9.6 
                4.8-20.8 0-30.6z"/>`;
            }
            isVisible = !isVisible;
        });
    </script>
</body>
</html>
