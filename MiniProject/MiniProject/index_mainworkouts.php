<!doctype html>
<?php  include 'secondNavbar.php';?> 

<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <title>Workout Plans</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <!-- Custom CSS -->
    <link href="workoutstyles.css" rel="stylesheet" />

    <title>Workout Plans</title>
  </head>
  
  <body>
      <iframe src="shopping/announcement.php" frameBorder = "0" scrolling="no" style="width: 100%; height:30px;"></iframe>
 

    <div class="main">
      <div class="container">
        <h2>Workout Plans</h2>
        <p>Find a suited workout plan based on difficulty and is catered to your needs!</p>
        <br>

        <!--Row 1-->
        <div class="row">
          <!-- Col 1 of Row 1-->
          <div class="col-3">
            <div class="card">
                <img src="Beginner.jpg" class="card-img-top" style="max-height: 170px;" alt="...">
              <div class="card-body">
                <h5 class="card-title">(10 Mins) Beginner Workout Plan</h5>
                <p class="card-text">This is a short 10 minute beginner workout plan for people who are just starting out!<br><br><b>Difficulty:★★☆☆☆</b></p>
                <a href="index_workoutbeg.php" class="btn btn-primary">Go easy on me!</a>
              </div>
            </div>
          </div>
          <!-- Col 2 of Row 1-->
          <div class="col-3">
            <div class="card">
              <img src="Intermediate.jpg" class="card-img-top" style="max-height: 200px;"alt="...">
              <div class="card-body">
                <h5 class="card-title">(15 Mins) Intermediate Workout Plan</h5>
                <p class="card-text">This is a 15 minute intermediate workout plan for people who are getting the hang of exercising!<br><br><b>Difficulty:★★★☆☆</b></p>
                <a href="index_workoutint.php" class="btn btn-primary">I'm getting the hang of this!</a>
              </div>
            </div>
          </div>
          
          <!-- Col 3 of Row 1-->
          <div class="col-3">
            <div class="card">
              <img src="Advanced.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">(20 Mins) Advanced Workout Plan</h5>
                <p class="card-text">This is a challenging 20 minute advanced workout plan for people who are very fit!<br><br><b>Difficulty:★★★★☆</b></p>
                <a href="index_workoutadv.php" class="btn btn-primary">I want a challenge!</a>
              </div>
            </div>
        </div>
        
        <!-- Col 4 of Row 1-->
          <div class="col-3">
            <div class="card">
              <img src="Expert.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">(30 Mins) Expert Workout Plan</h5>
                <p class="card-text">This is an <b>INSANE</b> 30 minute expert workout plan for people who want a challenge!<br><br><b>Difficulty:★★★★★</b></p>
                <a href="index_workoutexp.php" class="btn btn-primary">I'm ready to meet my maker.</a>
              </div>
            </div>
          </div>
      </div>
    </div>
  </body>
</html>

<?php include 'footer.php'?>