<?php
abstract class AbstractAnime {
    protected $conn;

    public function __construct() {
        
        $this->conn = new mysqli("localhost", "root", "", "myanime");
        if ($this->conn->connect_error) {
            die("Error connecting to database: " . $this->conn->connect_error);
        }
    }

  
    abstract public function addAnime($title, $episode, $release_year, $image_path);
    
    public function query($sql) {
        return $this->conn->query($sql);
    }
}

class Anime extends AbstractAnime {
    public function addAnime($title, $episode, $release_year, $image_path) {
        $sql = "INSERT INTO animes (title, episode, release_year, image_path)
                VALUES ('$title', '$episode', '$release_year', '$image_path')";
        return $this->query($sql);
    }
}


$anime = new Anime();


$message = "";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $episode = $_POST['episode'];
    $release_year = $_POST['release_year'];
    $image_path = $_POST['image_path'];

    if($anime->addAnime($title, $episode, $release_year, $image_path)) {
        $message = "Anime successfully added!";
    } else {
        $message = "Error adding anime: " . $anime->conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Add Anime</title>
  <style>
    body { height: 100vh;
       display: flex;
       justify-content: center;
       align-items: center;
       background-color: #ece80bff;
         }
    .main { background-color: #111;
       color: yellow; 
       padding: 30px; 
       border-radius: 10px;
        box-shadow: 0 0 10px rgba(255, 255, 0, 0.3);
         width: 500px;
         }
         
      h3 { 
        text-align: center; 
        margin-bottom: 20px;
      }
  </style>
</head>
<body>
  <div class="main">
   <div class="container">
    <h3 class="fw-bold">Add Anime</h3>
      <form method="post">
        <div class="row mb-3">
          <label class="col-sm-4 col-form-label">Anime Title:</label>
          <div class="col-sm-8">
            <input type="text" name="title" class="form-control" required>
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-4 col-form-label">Episodes:</label>
          <div class="col-sm-8">
            <input type="text" name="episode" class="form-control" required>
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-4 col-form-label">Release Date:</label>
          <div class="col-sm-8">
            <input type="text" name="release_year" class="form-control" required>
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-4 col-form-label">Image Path:</label>
          <div class="col-sm-8">
            <input type="text" name="image_path" class="form-control" required>
          </div>
        </div>
        <div class="d-flex justify-content-center gap-2 mt-3">
          <button type="submit" class="btn btn-warning fw-bold px-3">Add Anime</button>
          <a class="btn btn-danger fw-bold px-3" href="/myanime/create.php">Back to Home</a>
        </div>

        <?php if($message) 
          echo "<p class='mt-3 text-center'>$message</p>"; ?>
      </form>
    </div>
  </div>
</body>
</html>
