<?php
session_start();

$error   = '';
$success = '';

if (isset($_POST['register'])) {
    require_once "conn.php";

    $fname    = mysqli_real_escape_string($conn, trim($_POST['fname'] ?? ''));
    $mname    = mysqli_real_escape_string($conn, trim($_POST['mname'] ?? ''));
    $lname    = mysqli_real_escape_string($conn, trim($_POST['lname'] ?? ''));
    $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    if (empty($fname) || empty($lname) || empty($username) || empty($password) || empty($confirm)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check  = "SELECT id FROM $tablelogin WHERE username='$username'";
        $result = mysqli_query($conn, $check);

        if ($result && mysqli_num_rows($result) > 0) {
            $error = "Username already taken. Please choose another.";
        } else {
            $hashed = hash('sha256', $password);
            $sql    = "INSERT INTO $tablelogin (username, password, fname, mname, lname)
                       VALUES ('$username', '$hashed', '$fname', '$mname', '$lname')";

            if (mysqli_query($conn, $sql)) {
                $success = "Account created! Redirecting to login...";
                header("refresh:2;url=login.php?registered=1");
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – Doraemon Fan Site</title>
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
            padding: 40px 20px;
        }

        .register-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            width: 100%;
            max-width: 480px;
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

        .form-row {
            display: flex;
            gap: 12px;
        }

        .form-group {
            margin-bottom: 16px;
            flex: 1;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            color: #454545;
            font-size: 0.82rem;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group label .optional {
            font-weight: 400;
            color: #aaa;
            text-transform: none;
            font-size: 0.78rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Roboto', sans-serif;
            transition: border-color 0.2s;
            outline: none;
        }

        .form-group input:focus { border-color: #007dc4; }

        .divider {
            border: none;
            border-top: 1px solid #f0f0f0;
            margin: 8px 0 16px 0;
        }

        .section-label {
            font-family: 'Chewy', cursive;
            color: #1ca9e6;
            font-size: 1rem;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: #ffde00;
            color: #007dc4;
            border: none;
            border-radius: 10px;
            font-family: 'Chewy', cursive;
            font-size: 1.2rem;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        .btn-register:hover {
            background: #f0cf00;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255,222,0,0.5);
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.9rem;
            color: #888;
        }

        .login-link a {
            color: #007dc4;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover { text-decoration: underline; }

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
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="logo-area">
        <img src="../img/doraemon-logo-banner.png" alt="Doraemon">
    </div>

    <div class="card">
        <h2>CREATE ACCOUNT</h2>
        <p class="subtitle">Join the Doraemon Fan Site community!</p>

        <?php if (!empty($error)): ?>
            <div class="alert-error">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert-success">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">

            <p class="section-label">Account Details</p>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Choose a username" required
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Repeat password" required>
                </div>
            </div>

            <hr class="divider">
            <p class="section-label">Personal Info</p>

            <div class="form-row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="fname" placeholder="Juan" required
                           value="<?php echo isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="lname" placeholder="Dela Cruz" required
                           value="<?php echo isset($_POST['lname']) ? htmlspecialchars($_POST['lname']) : ''; ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Middle Name <span class="optional">(optional)</span></label>
                <input type="text" name="mname" placeholder="Santos"
                       value="<?php echo isset($_POST['mname']) ? htmlspecialchars($_POST['mname']) : ''; ?>">
            </div>

            <button type="submit" name="register" class="btn-register">CREATE ACCOUNT</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>

</body>
</html>