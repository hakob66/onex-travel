<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
SELECT * FROM trips
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Trips</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="index.php" class="navbar-brand">🌍 ONEX Travel Diary</a>

    <div>
        <a href="create_trip.php" class="btn btn-success btn-sm">Add Trip</a>
        <a href="index.php" class="btn btn-info btn-sm">All Trips</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card-custom p-4 mb-4">
        <h2>My Travel Stories</h2>
        <p class="text-muted mb-0">Here you can see your published trips.</p>
    </div>

    <div class="row">

        <?php while($trip = mysqli_fetch_assoc($result)) { ?>

            <div class="col-md-4">
                <div class="card-custom mb-4">

                    <?php if($trip['image']) { ?>
                        <img src="<?php echo $trip['image']; ?>" class="w-100 trip-img">
                    <?php } ?>

                    <div class="p-3">
                        <h5><?php echo $trip['title']; ?></h5>
                        <p>📍 <?php echo $trip['location']; ?></p>
                        <p>💰 $<?php echo $trip['cost']; ?></p>

                        <a href="trip.php?id=<?php echo $trip['id']; ?>" class="btn btn-primary btn-sm btn-rounded">
                            View
                        </a>
                    </div>

                </div>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>