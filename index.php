<?php
include 'config.php';

$result = mysqli_query($conn, "
SELECT trips.*, users.username
FROM trips
JOIN users ON trips.user_id = users.id
ORDER BY trips.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>ONEX Travel Diary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="index.php" class="navbar-brand">🌍 ONEX Travel Diary</a>

    <div>
        <?php if(isset($_SESSION['user_id'])) { ?>
            <a href="create_trip.php" class="btn btn-success btn-sm">Add Trip</a>
            <a href="my_trips.php" class="btn btn-info btn-sm">My Trips</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php } else { ?>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
            <a href="register.php" class="btn btn-warning btn-sm">Register</a>
        <?php } ?>
    </div>
</nav>

<div class="container mt-5">

    <div class="card-custom p-4 mb-4">
        <h2>Travel stories from users</h2>
        <p class="text-muted mb-0">
            Explore trips, costs, locations and personal impressions.
        </p>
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

                        <p class="text-muted mb-1">
                            By <?php echo $trip['username']; ?>
                        </p>

                        <p>📍 <?php echo $trip['location']; ?></p>
                        <p>💰 Cost: $<?php echo $trip['cost']; ?></p>

                        <p>
                            <?php echo mb_substr($trip['description'], 0, 100); ?>...
                        </p>

                        <a href="trip.php?id=<?php echo $trip['id']; ?>" class="btn btn-primary btn-sm btn-rounded">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>