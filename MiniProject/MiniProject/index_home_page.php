<!DOCTYPE html>
<?php include 'secondNavbar.php'; ?> 
<?php include 'announcement.php'; ?> 
<html>
    <head>
        <style>
            html{
                scroll-behavior: smooth;
            }
        </style>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="style_for_index_home_page.css">
    </head>
    <body>



        <!--<div id="navbar">
          <img style="float:left; height: 50px; width: 50px;" src="LOGO2.png">
          <a href="javascript:void(0)">Recipes</a>
          <a href="javascript:void(0)">Fitness Video</a>
          <a href="javascript:void(0)">Fitness Shop</a>
        <!--<a style="float:right" href="login.php">Login</a>-->
        <!--</div>-->



        <!--PLACE include secondNavbar php file here-->


        <header>

            <div class="hero-text-box">
                <h1 style="margin:0; color: white; text-align: center">Want to Stay fit?</h1>
                <a class="btn_home btn-full_home" href="#sec_home">Lets Get Fit!</a>
                <a class="btn_home btn-full_home" href="#content-area_home">Show me more!</a>
            </div>
        </header>
        <div class="stuff">
            <div id="content-area_home" style="padding-left: 100px; padding-right: 100px;">
                <div class="content">

                    <center>
                        <br>
                        <br>
                        <h3>WELCOME TO EXTREME FITNESS</h3>
                    </center>

                    <center>
                        <p>When it comes to fitness nothing is impossible as long as you put your heart and soul in it.</p>
                    </center>
                    <br>
                    <div id="quotes" style="height: 100vh;">
                        <div style="text-align: center">
                            <p>Our team felt that there was a lack of reliable health and fitness information on the web. We believe fitness should be accessible to everyone,
                                everywhere, regardless of income level or accessibility to a gym. That's why we offer hundreds of free, full-length workout videos, the most effective
                                workout programs across the web and healthy food recipes all in the touch of our user's fingertips.</p>
                        </div>
                        <div class="row" id="sec_home" style="width: 100%;">
                            <br><br><h3>What we offer</h3>
                            <p>We seek to offer multiple services to meet your fitness needs and goals through tutorials, guides on the<br>
                                best exercises possible as well as a platform for you to purchase the necessary gear and items!</p>
                            <br><br><br><br>
                            <div class="column_home" style= "text-align: center">
                                <div class="card_home">
                                    <img src="Fitness.jfif" alt="fitness" style="width:100%; height: 200px;">
                                    <div class="container_home">
                                        <h2>Workout Videos</h2><br>
                                        <p class="title_home">For Your Muscle</p>
                                        <br><br>
                                        <a href="\MiniProject\index_mainworkouts.php" style='background-color:red;
                                           border:0;
                                           padding:3px 10px;
                                           color:#FFF;
                                           margin-left:1px;
                                           border-radius: 5px;
                                           text-decoration: none;
                                           '>Let's Go!</a>
                                    </div>
                                </div>
                            </div>

                            <div class="column_home" style= "text-align: center">
                                <div class="card_home">
                                    <img src="recipe.jfif" alt="recipe" style="width:100%; height: 200px;">
                                    <div class="container_home">
                                        <h2>Recipe List</h2><br>
                                        <p class="title_home">For your Healthy Body</p>
<br><br>
                                        <a href="\MiniProject\recipes\MainRecipe.php" style='background-color:red;
                                           border:0;
                                           padding:3px 10px;
                                           color:#FFF;
                                           margin-left:1px;
                                           border-radius: 5px;
                                           text-decoration: none;'>Let's Go!</a>
                                    </div>
                                </div>
                            </div>

                            <div class="column_home" style= "text-align: center">
                                <div class="card_home">
                                    <img src="shop.jpg" alt="shop" style="width:100%; height:200px;">
                                    <div class="container_home">
                                        <h2>Shop</h2><br>
                                        <p class="title_home">For Your Fitness Needs</p>
<br><br>
                                        <a href="\MiniProject\shopping\shop.php" style='background-color:red;
                                           border:0;
                                           padding:3px 10px;
                                           color:#FFF;
                                           margin-left:1px;
                                           border-radius: 5px;
                                           text-decoration: none;'>Let's Go!</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>


                        <br>
                        <br>



                    </div>










                </div>

            </div>
        </div>
    </body>
</html>

<?php include 'footer.php'; ?> 