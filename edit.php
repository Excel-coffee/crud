<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "myanime";

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("No anime ID provided.");
}

$id = intval($_GET['id']);

// Fetch existing anime data
$sql = "SELECT * FROM FinalAnimee WHERE id = $id";
$result = $connection->query($sql);

if ($result->num_rows == 0) {
    die("Anime not found.");
}

$row = $result->fetch_assoc();

// Handle form submission
if (isset($_POST['update'])) {
    $title = $connection->real_escape_string($_POST['title']);
    $episode = intval($_POST['episode']);
    $release_year = intval($_POST['release_year']);
    $image_path = $connection->real_escape_string($_POST['image_path']);

    $update_sql = "UPDATE FinalAnimee SET 
                    title='$title', 
                    episode=$episode, 
                    release_year=$release_year, 
                    image_path='$image_path' 
                   WHERE id=$id";

    if ($connection->query($update_sql) === TRUE) {
        header("Location: create.php"); // redirect back to main page
        exit;
    } else {
        echo "Error updating record: " . $connection->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Anime</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container my-5">
    <h2>Edit Anime</h2>
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Episodes</label>
            <input type="number" name="episode" class="form-control" value="<?= $row['episode'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Release Year</label>
            <input type="number" name="release_year" class="form-control" value="<?= $row['release_year'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Image Path</label>
            <input type="text" name="image_path" class="form-control" value="<?= htmlspecialchars($row['image_path']) ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update Anime</button>
        <a href="create.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

</body>
</html>
