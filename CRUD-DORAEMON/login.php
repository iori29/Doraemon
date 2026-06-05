<?php
session_start();

// Already logged in? Go straight to dashboard
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = "Account created successfully. You can now log in.";
}

if (isset($_POST['login'])) {
    require_once "conn.php";

    $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $password = hash('sha256', trim($_POST['password'] ?? ''));

    $sql    = "SELECT * FROM $tablelogin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password. Please try again.";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Doraemon Fan Site</title>
    <link href="https://fonts.googleapis.com/css2?family=Chewy&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #1ca9e6 0%, #007dc4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .logo-area img {
            height: 70px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 40px 36px;
            width: 100%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .card h2 {
            font-family: 'Chewy', cursive;
            color: #007dc4;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 6px;
            letter-spacing: 1px;
        }

        .card .subtitle {
            text-align: center;
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            color: #454545;
            font-size: 0.85rem;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Roboto', sans-serif;
            transition: border-color 0.2s;
            outline: none;
        }

        .form-group input:focus {
            border-color: #007dc4;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #007dc4;
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'Chewy', cursive;
            font-size: 1.2rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #005a91;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,125,196,0.4);
        }

        .register-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.9rem;
            color: #888;
        }

        .register-link a {
            color: #007dc4;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }

        .alert-error {
            background: #fff0f0;
            border: 1.5px solid #f44336;
            color: #c62828;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.88rem;
            margin-bottom: 18px;
            text-align: center;
        }

        .alert-success {
            background: #f0fff4;
            border: 1.5px solid #4caf50;
            color: #2e7d32;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.88rem;
            margin-bottom: 18px;
            text-align: center;
        }

        .doraemon-deco {
            position: fixed;
            bottom: 20px;
            right: 30px;
            width: 120px;
            opacity: 0.3;
            pointer-events: none;
            animation: bounce 4s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="logo-area">
        <img src="../img/doraemon-logo-banner.png" alt="Doraemon">
    </div>

    <div class="card">
        <h2>WELCOME BACK!</h2>
        <p class="subtitle">Login to access the Doraemon Fan Site</p>

        <?php if (!empty($success)): ?>
            <div class="alert-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert-error">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login" class="btn-login">LOGIN</button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</div>

<img src="../img/doraemon-flying.png" class="doraemon-deco" alt="">

</body>
</html>