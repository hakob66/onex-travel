<?php
include 'config.php';

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit;
        } else {
            $message = "Wrong password";
        }
    } else {
        $message = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="auth-card">
                <h2 class="text-center mb-4">✈️ Travel Login</h2>

                <?php if($message){ ?>
                    <div class="alert alert-danger"><?php echo $message; ?></div>
                <?php } ?>

                <form method="POST">
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button name="login" class="btn btn-dark w-100 btn-rounded">
                        Login
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="register.php">Create account</a>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>