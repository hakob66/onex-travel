<?php
include 'config.php';

$message = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Email already exists";
    } else {
        mysqli_query($conn, "
        INSERT INTO users(username,email,password)
        VALUES('$username','$email','$password')
        ");

        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="auth-card">
                <h2 class="text-center mb-4">🌍 Create Account</h2>

                <?php if($message){ ?>
                    <div class="alert alert-info"><?php echo $message; ?></div>
                <?php } ?>

                <form method="POST">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button name="register" class="btn btn-success w-100 btn-rounded">
                        Register
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="login.php">Already have account?</a>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>