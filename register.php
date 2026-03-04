<?php
session_start();
include("connection.php"); // Includes PDO $conn

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if($username != ''){
        // Check if username exists using PDO prepared statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if($stmt->rowCount() > 0){
            $error = "Username already exists!";
        } else {
            // Insert new user
            $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if($insert->execute([$username, $password, 'normal'])){
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    } else {
        $error = "Username cannot be empty.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - ISP TICKETS</title>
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
        <span class="material-icons" style="font-size: 48px; margin-bottom: 10px;">person_add</span>
        <h2>Create Account</h2>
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
        
        <button type="submit" name="register" class="md-btn-primary" style="margin-top: 20px;">
            Register
        </button>
    </form>

    <a href="login.php" class="redirect-link">Already have an account? Login here</a>
</div>

</body>
</html>