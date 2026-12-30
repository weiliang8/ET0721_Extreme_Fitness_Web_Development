<!doctype html>
<?php  include 'secondNavbar.php';?> 
<iframe src="announcement.php" frameBorder = "0" scrolling="no" style="width: 100%; height:30px;"></iframe>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <!-- Custom CSS -->
    <link href="Main.css" rel="stylesheet" />

    <title>Healthy Recipes</title>
  </head>
  <body>
      
    <div class="main">
      <div class="container">
          <h1 style="text-align: center">Cuisine</h1>
          <br>

        <!--Row 1-->
        <div class="row">
          <!-- Col 1 of Row 1-->
          <div class="col-3">
            <div class="card">
                <img src="/MiniProject/recipes/image_recipe/sotopic.jpg" class="card-img-top" style="max-height: 170px;" alt="...">
                <div class="card-body">
                  <h5 class="card-title">Malay cuisine</h5>
                  <p class="card-text">Find your favourite Malay cuisine here!</p>
                  <a href="Recipe1.php" class="btn btn-primary">Soto Ayam Madura Recipe</a>
                </div> 
            </div>
          </div>
          <!-- Col 2 of Row 1-->
          <div class="col-3">
            <div class="card">
                <img src="/MiniProject/recipes/image_recipe/brownchickenrice.png" class="card-img-top" style="max-height: 200px;"alt="...">
              <div class="card-body">
                <h5 class="card-title">Chinese cuisine</h5>
                <p class="card-text">Find your favourite Chinese cuisine here!</p>
                <a href="Recipe2.php" class="btn btn-primary">Chicken Brown Rice</a>
              </div>
            </div>
          </div>
          
          <!-- Col 3 of Row 1-->
          <div class="col-3">
            <div class="card">
                <img src="/MiniProject/recipes/image_recipe/muttoncurry.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Indian cuisine</h5>
                <p class="card-text">Find your favourite Indian cuisine here!</p>
                <a href="Recipe3.php" class="btn btn-primary">Mutton Curry</a>
              </div>
            </div>
        </div>
        
        <!-- Col 4 of Row 1-->
          <div class="col-3">
            <div class="card">
                <img src="/MiniProject/recipes/image_recipe/pastaallaputtanesca.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Western cuisine</h5>
                <p class="card-text">Find your favourite Western cuisine here!</p>
                <a href="Recipe4.php" class="btn btn-primary">Pasta Alla Puttanesca</a>
              </div>
            </div>
          </div>
      </div>
    </div>
  </body>
</html>
<?php include 'footer.php'?>