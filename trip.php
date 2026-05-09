<?php
include 'config.php';

$id = $_GET['id'];

$trip = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT trips.*, users.username
FROM trips
JOIN users ON trips.user_id = users.id
WHERE trips.id='$id'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $trip['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="index.php" class="navbar-brand">🌍 ONEX Travel Diary</a>

    <div>
        <a href="index.php" class="btn btn-info btn-sm">All Trips</a>

        <?php if(isset($_SESSION['user_id'])) { ?>
            <a href="my_trips.php" class="btn btn-secondary btn-sm">My Trips</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php } else { ?>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
        <?php } ?>
    </div>
</nav>

<div class="container mt-5">

    <div class="card-custom">

        <?php if($trip['image']) { ?>
            <img src="<?php echo $trip['image']; ?>" class="w-100" style="height:420px; object-fit:cover;">
        <?php } ?>

        <div class="p-4">

            <h2><?php echo $trip['title']; ?></h2>

            <p class="text-muted">
                By <?php echo $trip['username']; ?>
            </p>

            <hr>

            <p><b>📍 Location:</b> <?php echo $trip['location']; ?></p>
            <p><b>💰 Cost:</b> $<?php echo $trip['cost']; ?></p>
            <p><b>🚗 Transport rating:</b> <?php echo $trip['transport_rating']; ?>/5</p>
            <p><b>🛡 Safety rating:</b> <?php echo $trip['safety_rating']; ?>/5</p>

            <hr>

            <p><?php echo nl2br($trip['description']); ?></p>

        </div>

    </div>

</div>

</body>
</html>