<?php
session_start();
include("connection.php"); // Includes PDO $conn

// If form is submitted
if(isset($_POST['login'])){
    
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    // Use users table utilizing prepared statements
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$user]);

    if($stmt->rowCount() == 1){
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Check password against the stored hash
        if(password_verify($pass, $userData['password'])){
            $_SESSION['username'] = $user;
            $_SESSION['role'] = $userData['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid Username or Password";
        }
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISP TICKETS - Login</title>
    <!-- Material UI Roboto Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1976d2;
            --primary-dark: #115293;
            --background: #f5f5f5;
            --surface: #ffffff;
            --error: #d32f2f;
            --text-primary: rgba(0, 0, 0, 0.87);
            --text-secondary: rgba(0, 0, 0, 0.60);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--background);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-card {
            background-color: var(--surface);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0px 3px 1px -2px rgba(0,0,0,0.2), 0px 2px 2px 0px rgba(0,0,0,0.14), 0px 1px 5px 0px rgba(0,0,0,0.12);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            margin: 0;
            color: var(--primary);
            font-weight: 500;
        }

        .md-input-group {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .md-input-group label {
            width: 100px;
            flex-shrink: 0;
            display: block;
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0px;
            padding-right: 12px;
            box-sizing: border-box;
            font-weight: 500;
        }

        .md-input {
            width: 100%;
            padding: 12px;
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            border: 1px solid rgba(0, 0, 0, 0.23);
            border-radius: 4px;
            box-sizing: border-box;
            background: transparent;
            transition: border-color 0.2s;
        }

        .md-input:focus {
            outline: none;
            border-color: var(--primary);
            border-width: 2px;
            padding: 11px;
        }

        .md-btn-primary {
            background-color: var(--primary);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0px 3px 1px -2px rgba(0,0,0,0.2), 0px 2px 2px 0px rgba(0,0,0,0.14), 0px 1px 5px 0px rgba(0,0,0,0.12);
            transition: background-color 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
        }

        .md-btn-primary:hover {
            background-color: var(--primary-dark);
            box-shadow: 0px 2px 4px -1px rgba(0,0,0,0.2), 0px 4px 5px 0px rgba(0,0,0,0.14), 0px 1px 10px 0px rgba(0,0,0,0.12);
        }

        .alert-error {
            background-color: rgba(211, 47, 47, 0.1);
            color: var(--error);
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
        }

        .redirect-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            color: var(--primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .redirect-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <span class="material-icons" style="font-size: 48px; margin-bottom: 10px;">lock_person</span>
        <h2>ISP Tickets Login</h2>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert-error">
            <span class="material-icons">error_outline</span>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="md-input-group">
            <label>Username</label>
            <input type="text" name="username" class="md-input" required>
        </div>
        
        <div class="md-input-group">
            <label>Password</label>
            <input type="password" name="password" class="md-input" required>
        </div>
        
        <button type="submit" name="login" class="md-btn-primary" style="margin-top: 20px;">
            <span class="material-icons">login</span> Login
        </button>
    </form>

    <a href="register.php" class="redirect-link">Don't have an account? Register here</a>
</div>

</body>
</html>