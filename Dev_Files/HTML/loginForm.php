<?php
    session_start();
    $action = $_GET['action'] ?? '';
    $error = $_GET['error'] ?? '';

    function logIn($role, $action) {
        switch ($role) {
            case 'Admin':
                header("Location: ../PHP/AdminIndex.php");
                echo "<script>alert('Login successful.');</script>";
                exit();
                break;
            case 'Volunteer':
                echo "<script>alert('Login successful.');</script>";
                exit();
                break;
            case 'Veterinarian':
                echo "<script>alert('Login successful.');</script>";
                exit();
                break;
            case 'Client':
                header("Location: index (logged in).php");
                // For flow of events:
                switch ($action) {
                    case 'a':
                        // Adopt
                        break;
                    case 'd':
                        // Donate
                        header("Location: FundRaising.php");
                        break;
                    default:
                        // Log in to dash board
                        header("Location: index (logged in).php");
                        break;
                }
                // echo "<script>alert('Login successful.');</script>";
                // For testing purposes only
                // header("Location: Fundraising.php");
                exit();
                break;
        }
    }

    if (isset($_SESSION['username'])) {
        logIn($_SESSION['role'], $action);
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
    <section class="background"></section>
    <section id="Login">
        <div class="content">
            <h1 class="welcome">WELCOME</h1>
            <pre class="welcome-text">
            </pre>
            <hr>
          
            <ul id="icons">
                <li><a href="#"><img src="../icons/FB.png" alt="Facebook"></a></li>
                <li><a href="#"><img src="../icons/IG.jpg" alt="Instagram"></a></li>
                <li><a href="#"><img src="../icons/GOOGLE.png" alt="Google"></a></li>
            </ul>
        </div>
        
        <form method="post" action="../PHP/login.php?action=<?php echo htmlspecialchars($action); ?>" class="Login-form">
            <h2>Login</h2>
            <!-- When logging in returns an error -->
            <?php if ($error): ?>
                <div style="color: red; margin-bottom: 10px;"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <input type="text" id="username" name="username" placeholder="Username" required>
    
            <input type="password" id="password" name="password" placeholder="Password" required>
        
            <div class="form-footer">
                <label for="remember">
                    <input type="checkbox" id="remember" name="remember"> Remember me
                </label>
                <label for="signup"><a href="signUpForm.html">Sign up</a></label>
            </div>
        
            <button type="submit" href="#">Login</button>
        </form>
    </section>
    <section class="background"></section>
</body>
</html>
