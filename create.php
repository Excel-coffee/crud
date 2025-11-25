    <?php

class Database {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "myanime");
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }
}   


class Anime {
    private $id, $title, $episode, $release_year, $image_path;

    public function __construct($id, $title, $episode, $release_year, $image_path) {
        $this->id = $id; 
        $this->title = $title; 
        $this->episode = $episode;
        $this->release_year = $release_year; 
        $this->image_path = $image_path;
    }

   
    public function displayCard() {
        echo '
    
            <div class="card bg-transparent text-white border-0">
                <img src="'.$this->image_path.'" class="card-img-top" alt="'.$this->title.'">
                <div class="card-overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center gap-2">
                    <a href="edit.php?id='.$this->id.'" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                    <a href="delete.php?id='.$this->id.'" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this anime?\');"><i class="bi bi-trash3"></i></a>
                </div>
            </div>
            <div class="card-body text-white">
                <h6>Anime ID: '.$this->id.'</h6>
                <h6>Title: '.$this->title.'</h6>
                <h6>'.$this->episode.' Episodes</h6>
                <small>Released: '.$this->release_year.'</small>
            </div>
        </div>';
    }
}


$db = new Database();
$result = $db->query("SELECT * FROM animes");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>AnimeCel</title>
    <style>
        * { background-color: black;
         }

        h2 { color: yellow;
         margin-right: 8px;
          margin-bottom: 15px;
         }
        .btn-outline-primary {
            color:yellow;
            background-color: rgb(7,7,3);
            border-color: yellow;
            }
        .btn-outline-primary:hover {
            color: rgb(11,11,10);
              background-color: yellow; 
              border-color: yellow; 
            }
        #sign-in { 
           color: yellow !important;
           background-color: rgb(7,7,3);
           border: 1px solid yellow;
              }
        .card-img {
           width:100%; 
           height:250px; 
           object-fit:cover;
            border-radius:10px;
           }
        .add-movie { 
              font-size:18px;
              font-weight:bold;
              background-color:yellow;
              color:rgb(12,3,3);
              border-color:black;
              border-radius:8px;
               padding:5px; }
        .add-movie:hover { 
            background-color:black;
            color:yellow;
            border-color:black; }
        .card {
           position:relative;
            transition: transform 0.3s ease;
           }
        .card:hover {
           transform:scale(1.05);
           cursor:pointer; }
        .card-overlay {
             position:absolute;
             opacity:0;
             transition: opacity 0.3s ease;
             }
        .card:hover .card-overlay {
           opacity:1;
           }
    </style>
</head>
<body>

<div class="header container-fluid my-4">
    <div class="row justify-content-around align-items-center">
        <div class="col-sm-12 col-lg-4 d-flex align-items-center mb-3">
            <h2 class="fw-bold">AnimeCel</h2>
            <form class="input-group w-100 mb-3" method="GET" action="">
                <span class="input-group-text text-white"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" name="search" placeholder="Search anime...">
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
        </div>
        <div class="mid col-sm-12 col-lg-4 d-flex justify-content-center mb-3">
            <nav class="d-flex align-items-center gap-4 mb-3">
                <a href="#" class="text-white text-decoration-none d-flex align-items-center"><i class="bi bi-house-door me-2"></i> Home</a>
                <a href="#" class="text-white text-decoration-none d-flex align-items-center"><i class="bi bi-tv me-2"></i> Live TV</a>
                <a href="#" class="text-white text-decoration-none d-flex align-items-center"><i class="bi bi-display me-2"></i> On Demand</a>
                <a href="#" class="text-white text-decoration-none d-flex align-items-center px-3 py-1 rounded-pill border border-secondary"><i class="bi bi-compass me-2"></i> Discover</a>
            </nav>
        </div>
        <div class="col-sm-12 col-lg-4 d-flex justify-content-end align-items-center mb-4">
            <a href="#" class="text-white text-decoration-none d-flex align-items-center px-3 py-1 rounded-pill border border-secondary fs-5" id="sign-in"><i class="bi bi-sign me-2"></i> Sign in</a>
        </div>
    </div>

    <div class="container-fluid col-sm-12 my-4">
        <a href="/myanime/add.php" class="add-movie text-decoration-none">Add Anime</a>
    </div>

    <div class="container my-5">
        <div class="row gy-4">
            <?php
        
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $anime = new Anime($row['id'], $row['title'], $row['episode'], $row['release_year'], $row['image_path']);
                    $anime->displayCard(); 
                }
            } else {
                echo '<p>No anime found</p>';
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
