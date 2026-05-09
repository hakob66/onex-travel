<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['create'])) {

    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $cost = mysqli_real_escape_string($conn, $_POST['cost']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $transport_rating = $_POST['transport_rating'];
    $safety_rating = $_POST['safety_rating'];

    $image_path = "";

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        $image_path = "uploads/" . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    mysqli_query($conn, "
    INSERT INTO trips
    (user_id, title, location, cost, image, description, transport_rating, safety_rating)
    VALUES
    ('$user_id', '$title', '$location', '$cost', '$image_path', '$description', '$transport_rating', '$safety_rating')
    ");

    header("Location: my_trips.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Trip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a href="index.php" class="navbar-brand">🌍 ONEX Travel Diary</a>

    <div>
        <a href="index.php" class="btn btn-info btn-sm">All Trips</a>
        <a href="my_trips.php" class="btn btn-secondary btn-sm">My Trips</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card-custom p-4">

                <h2 class="mb-4">Add New Travel Story</h2>

                <form method="POST" enctype="multipart/form-data">

                    <input type="text" name="title" class="form-control mb-3" placeholder="Trip title" required>

                    <input type="text" name="location" class="form-control mb-3" placeholder="Location, city or country" required>

                    <input type="number" step="0.01" name="cost" class="form-control mb-3" placeholder="Travel cost" required>

                    <input type="file" name="image" class="form-control mb-3" accept="image/*">

                    <textarea name="description" class="form-control mb-3" rows="5" placeholder="Describe your travel..." required></textarea>

                    <label>Transport convenience rating</label>
                    <select name="transport_rating" class="form-control mb-3">
                        <option value="1">1 - Bad</option>
                        <option value="2">2</option>
                        <option value="3">3 - Normal</option>
                        <option value="4">4</option>
                        <option value="5">5 - Excellent</option>
                    </select>

                    <label>Safety rating</label>
                    <select name="safety_rating" class="form-control mb-3">
                        <option value="1">1 - Unsafe</option>
                        <option value="2">2</option>
                        <option value="3">3 - Normal</option>
                        <option value="4">4</option>
                        <option value="5">5 - Very safe</option>
                    </select>

                    <button name="create" class="btn btn-success w-100 btn-rounded">
                        Publish Trip
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>