<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
        
        $action = $_GET['action'] ?? '';
        $error = $_GET['error'] ?? '';
        $errorClass = $_GET['errorClass'] ?? '';
        $success = $_GET['signup'] ?? '';

        if (isset($_SESSION['username'])) {
            logIn($_SESSION['role'], $action); 
        } 
    }

    function logIn($role, $action) {
        switch ($role) {
            case 'Admin':
                header("Location: Admin/AdminIndex.php");
                exit();
                break;
            case 'Volunteer':
                header("Location: Volunteer/VolunteerLanding.php");
                exit();
                break;
            case 'Veterinarian':
                header("Location: medicalRecords.php"); //Kyle: added for vets
                exit();
                break;
            case 'Client':
                // For flow of events:
                switch ($action) {
                    case 'a':
                        // Adopt
                        header("Location: Client/Adoptions.php");
                        break;
                    case 'd':
                        // Donate
                        header("Location: Client/Donations.php");
                        break;
                    default:
                        // Log in to dash board
                        header("Location: Client/Post-Login.php");
                        break;
                }
                // echo "<script>alert('Login successful.');</script>";
                // For testing purposes only
                // header("Location: Fundraising.php");
                exit();
                break;
           }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/loginOut.css">
    <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
</head>
<body>


    <div class="container" id="container">
        <div class="form-container sign-up-container">
            <form action="../BE/signup.php" method="post" class="sihnUp-form">
                <h1>Create Account</h1>
                <?php
                    if (!empty($error) && $errorClass === 'signUp') {
                        echo "<div style=\"color: red; margin-bottom: 10px;\">" . htmlspecialchars($error) . "</div>";
                    }
                ?>
                 <input class="elements" type="text" name="name" placeholder="First Name" required>
                    <input class="elements" type="text" name="surname" placeholder="Last Name" required>
                    <input class="elements" type="tel" name="number" placeholder="Contact Number" minlength=10 maxlength=10 pattern="^\+?[0-9]{1,3}?[- ]?[0-9]{6,12}$" required>
                    <input class="elements" type="email" name="email" placeholder="Email" required>
                    <input class="elements" type="password" name="password" placeholder="Password" required>
                    <input class="elements" type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button>Sign Up</button>
            </form>
        </div>
        <div class="form-container sign-in-container">
            <form method="post" action="../BE/login.php?action=<?php echo htmlspecialchars($action); ?>" class="Login-form">
                <h1>Sign in</h1>
                <?php if (!empty($success)): ?>
                    <div style="color: green; margin-bottom: 10px;"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; if (!empty($error) && $errorClass === 'signIn'): ?>
                    <div style="color: red; margin-bottom: 10px;"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <input type="text" id="username" name="username" placeholder="Username" required>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <a href="#">Forgot your password?</a>
                <button>Sign In</button>
            </form>
        </div>
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                    <p>To keep connected with us please login with your user credentials</p>
                    <button class="ghost" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Friend!</h1>
                    <p>Enter your details and start your journey with us!</p>
                    <button class="ghost" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script>

        var errorClass = "<?php echo $errorClass; ?>";

        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            container.classList.add("right-panel-active");
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove("right-panel-active");
        });

        if (errorClass === 'signUp') {
            container.classList.add("right-panel-active");
        } else if (errorClass === 'signIn') {
            container.classList.remove("right-panel-active");
        }

    </script>
    
</body>
</html>