<html>
    <head>
        <title>
            This is php.!
        </title>
        <link rel="stylesheet" href="css/bootstrap.min.css">
    </head>
<body>
<div class="container">
    <div class="jumbotron">
        <div class="row">
            <div class="col-sm-6">
            <h4 class="text-primary">
                <?php
                    echo "This is php Two Function include vs Header work like master page.!! and so on<br>";
                    echo "The syntax is include 'exmaple.php', and require 'example.php' <br>";
                    echo "in require function if mistakenly file spell wrong all conde will not run but in case include will run ";
                ?>
                    <ol>
                        <?php
                            echo "This is PHP super Global Variables.!!<br>";
                            echo "<li>_GET</li>";
                            echo "<li>_POST</li>";
                            echo "<li>_SESSION</li>";
                            echo "<li>_FILE</li>";
                            echo "<li>_SERVER</li>";
                            echo "<li>_COOKIE</li>";
                            echo "<li>_REQUEST</li>";
                        ?>
                    </ol>
                    <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
                        <label>First Name :</label><input type="text" name="first"><br>
                        <label>Age        :</label><input type="text" name="age"><br>
                        <input type="submit" name="safe">
                    </form>
                    <?php
                        if(isset($_POST['safe'])){
                            echo $_POST['first']."<br>";
                            echo $_POST['age'];

                        }
                        else{
                            echo "Varibale isset is not set...!!";
                        }
                    ?>
                        <?php
                            if(isset($_FILES['image'])){
                                echo "<pre>";
                                    print_r($_FILES);
                                echo "<pre>";
                            }
                            else{
                                echo "statement not executed else part is run!!";

                            }
                            $file_name = $_FILES['image']['name'];
                            $file_size = $_FILES['image']['size'];
                            $file_tmp = $_FILES['image']['tmp_name'];
                            $file_type = $_FILES['image']['type'];

                            if(move_uploaded_file($file_tmp,"images/". $file_name)){
                                echo "successfully uploaded";
                            }
                            else{
                                echo "not uploaded";
                            }
                            
                        ?>
                        
                        
                    <form action="" method="post" enctype="multipart/form-data">
                        <input type="file" name="image"/><br><br>
                        <input type="submit"/>
                    </form>
            </h4>
            </div>
            <div class="col-sm-6">
            <h4 class="text-primary">
                <?php
                    echo "This is php Two Function include_once vs require_once work like master page.!! and so on<br>";
                    echo "The syntax is include_once 'exmaple.php', and require_once 'example.php' also repeation remove <br>";
                    echo "in require_once function if mistakenly file spell wrong all conde will not run but in case include_once will run ";
                ?>
                <form action="testing2.php" method="post">
                    <label>First Name</label><input type="text" name ="fname"><br>
                    <label>Last Name</label><input type="text" name="lname"><br>
                    <input type="submit" name ="save">
                </form>
                <?php
                   echo "<center>This is php Cocokie Variable...!</center>";
                   $cokie_name ="user";
                   $cokie_value ="Amjad Baba";
                   setcookie($cokie_name,$cokie_value, time()+ (86400 *30),"/");
                   if(!isset($_COOKIE[$cokie_name])){
                       echo "cookie is not set";
                   }
                   else{
                       echo "<h2 class='text-success'>COOKIE IS SET YAHOO...!</h2>";
                   }
                   session_start();
	               echo "<h2 class='text-danger'>The session Value is:".$_SESSION["amjad"]."</h2>";
                   //session_unset();
                  // session_destroy();

                ?>
            </h4>
            </div>
        </div>
    </div>
</div>
</body>
</html>
031                                          62243930