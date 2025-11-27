<?php
    if (isset($_GET['error'])) {
        echo "<script>alert('" . $_GET['error'] . "');</script>";
    }
    $error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>R4P | Sign Up Form</title>
         <link rel="stylesheet" href="../CSS/Signup.css"> 
         <link rel="icon" href="../Images/White Logo.PNG" type="image/x-icon">
    </head>
    <body>
        <section class="login-section">
            <div class="login-container">
                <img href="../Images/Logo No Background.png">
                <form action="../BE/signUp.php" method="post" class="login-form">
                    <h2>Sign Up</h2>
                    <?php
                        if (!empty($error)) {
                            echo "<div style=\"color: red; margin-bottom: 10px;\">" . htmlspecialchars($error) . "</div>";
                        }
                    ?>
                    <br> <input class="elements" type="text" name="name" placeholder="First Name" required><br>
                    <br> <input class="elements" type="text" name="surname" placeholder="Last Name" required><br>
                    <br> <input class="elements" type="tel" pattern="^0[0-9]{9}$" name="number" placeholder="Contact Number" minlength=10 maxlength=10 required><br>
                    <br> <input class="elements" type="email" name="email" placeholder="Email" required><br>
                    <br> <input class="elements" type="password" name="password" placeholder="Password" required><br>
                    <br> <input class="elements" type="password" name="confirm_password" placeholder="Confirm Password" required><br>
                    <br>
                    <input type="submit" value="Sign Up" class="login-btn">
                    <input type="reset" value="Reset" class="login-btn">
                    <br>
                    <br><a href="../FE/loginForm.php">Already have an account? Login here</a>
                </form>
            </div>
        </section>
    </body>
</html>     