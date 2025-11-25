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

// Delete the record
$sql = "DELETE FROM animes WHERE id = $id";
if ($connection->query($sql) === TRUE) {
    header("Location: create.php"); // redirect back to main page
    exit;
} else {
    echo "Error deleting record: " . $connection->error;



}
?>