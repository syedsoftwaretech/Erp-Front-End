<?php
    session_start();
    $_SESSION["amjad"] = "red green blue";
    echo "session is start"."<br>";
                        
?>
<html>
<head>
<title>php.learning</title>
<link rel="stylesheet" href="css/bootstrap.min.css" >
<style>
</style>
</head>
<body>
<div class ="container">
    <h3 class="text-primary">
	    <?php
		   
			/*$x = 10;
			($x<= 8)? $z ="True" : $z ="False";
			echo "Z Value is =" . $z. "<br>";
			
			define("Test", 80, true);
			(test>70)? $y= "True" : $y="False";
			echo"y value is =".$y."<br>";
            
            $n = "Value is ".(test >70? "Greater " : "False");
            echo $n;
		?>
		<?php
			echo "<br><br><br>";
			$mazy ="letter";
			($mazy=="letter")? $khan="this is my letter": $khan ="this is your letter";
			echo $khan;
			*/
		?>
	</h3>
<br>
</div>
<div class="container">
    <h2 class="text-danger">
	    <center>
		    <?php
			    echo "Php String Operator"."<br>";
				$Control = "Syed ";
				$Controls = $Control . "Amjad Ali Shah". " Syed Akbar Shah";
				echo "<br>".$Controls;
				echo "<br>";
				$Assigns = "Hello,";
				$Assigns .= "This is ";
				$Assigns .= "My No";
				$Assigns .= 1;
				$Assigns .= " Country Pakistan";
				echo"<br>";
				echo "ALL MY STRING AND INTEGER VALUE STORE IN ASSIGNS VARIABL<br><br>".$Assigns."<br>";
			?>
		</center>
    </h2>
</div>
<div>
	<center>
		<h2>
			
				<?php
					echo "<br>"."We are Testing php string Operators";
					$variableone = "Hello,!";
					$variabletwo = $variableone. "This is Who". "I am ??";
					echo "<br>".$variabletwo."<br>";
					$one ="this folloing country name ";
					$one .="india ";
					$one .="pakistan ";
					$one .="kashmir ";
					$one .="usa connecticut";
					echo $one;
					
				?>
			
		</h2>
	</center>
</div>
<div class="jumbotron jumbotron-fluid">
    <div class="container">
	    <h4 class="text-info">
		    <center>
			    <?php
				    $variables = 10;
					while($variables >=0){
				    echo $variables.")Value of variable "."<br>";
                    $variables--;	
					}
				?>
				<?php
			        $count =5;
					while ($count <=50){
					echo $count.")Count will start from 1 to 50."."<br>";
					$count = $count+5;
					}	
				?>
			</center>
		</h4>
	</div>
</div>
<div class="container">
    <h4 class ="text-muted">
	    <ol class="jumbotron">
		    <?php
			    $couted = 1;
				while($couted<=10){
				echo "<li>This is No:- ".$couted."</li>";
				$couted++;
				}
			?>
		</ol>
	</h2>
</div>
<br>
<div>
	<div class="container">
		<h5 class="text-muted">
			<ul class="jumbotron">
				<?php
				$start = 1;
				while($start <=10){
				echo "<li>This is NO  ".$start."</li>";
				$start ++;
				}
				?>
			</ul>
		</h5>
	</div>
</div>
<div class="container-fluid">
    <div class="jumbotron-fluid">
        <h4 class="text-danger">
		    <?php
			    echo "This Do-While Loop!!<br>";
			    $go = 0;
				do{
				    echo $go.")HELLO.!<br>";
					$go++;
				}while($go<=10);
				
				echo "<br>";
			?>
			<?php
			    echo "This is For-loop.!!<br>";
			    for($forgo =10; $forgo>=1; $forgo--){
				    echo $forgo." )HEllo THIS IS FORLOOP.!!<br>";
				}
				echo "<br>";
				
			?>
			<?php
			    echo"This is Nested For-loop<br>";
				for($outer =1; $outer <=100; $outer = $outer+10){    
				    //echo $inner."";
					for($inner = $outer; $inner < $outer+10; $inner++){
					    echo $inner." ";
					}
					echo "<br>";
				}
			?>
			<?php
				echo "This is for nested loop.!!  syed amjad ali shah <br>";
				for ($my =1; $my <=100 ; $my = $my +10){
					for ($you = $my ; $you < $my +10; $you++){
					 echo $you." ";
					 
					}
					echo "<br>";
				}
			?>
		    <?php
			    echo "<br>";
			    echo "This is Php Continue & Break.!! <br>";
				for($a =1; $a<=10; $a++){
				    if($a ==  3){
					    echo "This is Missing By Continue No:)".$a."<br>";
						continue;
					}
				    echo "No is:-" .$a. "<br>";
				}
			?>
			<?php
			    echo "<br>";
			    echo "This is Php Continue & Break.!! <br>";
				for($b =1; $b<=10; $b++){
				    if($b ==  3){
					    echo "This is Missing By Continue No:)".$b."<br>";
						break;
					}
				    echo "No is:-" .$b. "<br>";
				}
			?>
		</h4>
	</div>
</div>
<div class="container">
    <h5 class="text-danger">
	    
		    <ul>
			    <?php
				    echo "<br>This is php GoTo Function<br>";
					for($GoTo =1; $GoTo<=5; $GoTo++){
					    if($GoTo == 4){
						    echo $GoTo." HI<br>";
							goto abc;
						} 
                        echo "<li>".$GoTo."</li><br>";	
					}
					echo "Bellow will call goto function. <br>";
					abc:
					echo "This is Goto function. <br>";
					echo "This is Goto function. <br>";
					echo "This is Goto function. <br>";
					echo "This is Goto function khan. <br>";
				?>
			</ul>
			

	</h5>
</div>
<div class="container">
    <h4 class="text-danger">
	    <ol>
		    <?php
			    echo "<li>Hello This is Goto Function</li><br>";
				echo "<li>Hello This is Goto Function</li><br>";
				echo "<li>Hello This is Goto Function</li><br>";
				echo "<li>Hello This is Goto Function</li><br>";
				goto zxy;
				echo "Before Goto Function Execution!!";
				echo "Before Goto Function Execution!!";
				zxy :
				echo "<li>This is Jump To Goto Function Execution!!</li><br>";
				echo "<li>This is Jump To Goto Function Execution!!</li><br>";
			?>
		</ol>
	</h4>
</div>
<div class= "container-fluid">
    <h3  class="text-danger">
	    <?php
		    echo "This is Php function Calling !!. <br><br>";
			function xyz(){
				echo "This is Php Function Without Parameters, Arguement <br><br> ";
			}
			xyz();
		?>
		<?php
		    echo"Hello This is Function with Parameters and Arguement<br><br>";
			function abc($op,$io){
			    echo $op*$io;
			}
			abc(4,5);
			echo "<br>";
			function jkl($gh="pakistan", $gk="india"){
			    echo "This is country: " .$gh , $gk ."<br>";
			}
			jkl("india", "pakistan");
			echo "<br>";
			jkl("--------------","my");
			echo "<br>";
		?>			
	</h3>
</div>
<div class="container-fluid">
    <h3 class="text-danger">
		<?php
			echo"This is Php Return Functiuon <br>";
			function returnn($s1, $s2, $s){
				$sum = $s1+$s2+$s;
				return $sum;
			}
			$total = returnn(33,67,80);
			echo "This is Sum :- ". $total."<br>";
			echo "<br><br>";
			function fun($t){
				$tage = $t/3 ;
				return $tage;
			}
			$result = fun($total);
			echo "This is percentage: ".$result."% <br>";
			echo "<br><br>";
			echo "THIS IS PHP PASSING ARGAUMENT BY REFERANCE &  AS WELL AS  BY VALUE <br><br> ";
			function passing(&$pass){
				$pass ="khan";	
			}
			$p ="syed amjad ali shah";
			passing($p);
			echo $p."This is Pass value::<br>";
		?>
	</h3>
</div>
<div class="container">
	<h3 class="text-danger">
		<div class="row">
			<div class="col-sm-6" style="background-color:lavenderblush;">
				<?php
					echo "This is php Recursive Functuion<br>";
					function display($number){
					if($number < 5){
					echo  $number . "<br>";
					display($number +1);
					}
					}
					display(1);
				?>
				
			</div>
			<div class="col-sm-6" style="background-color:lavender;">
				<?php
					echo "This is php Recursive Functuion<br>";
					function factorial($numbers){
					if($numbers == 0){
					return 1;
					}
					else {
					return ($numbers * factorial($numbers-1));
					}
					}
					echo factorial(6);
				?>
			</div>
		</div>
	</h2>
</div>
<h2>
<ul>
				<?php
					echo "Hellow This is php goto function"."<br>";
				    for ($int =1; $int<=10; $int++){
						 if($int == 5){
							echo "/////////hi pakistan////////////////<br>";
							goto xyz;
						 }
						 echo "<li>".$int."</li><br>";
						
					}
					echo "<br><br>";
					echo "before goto function";
					xyz:
					echo "after  goto function1"; 
					echo "<br>";
					echo "after  goto function2"; 
					
					
				?>
			</ul>
</h2>
<h1 class="text-muted">
<?php
				echo "<br><br><br><br>";
				function mymyrecursive($passy){
					if($passy < 11){
					echo $passy. "<br>";
					mymyrecursive($passy + 2);
					}
				}
				mymyrecursive(2);
				echo "syed amjad ali shah";
				
				function mypassfactorial($nn){
				 if($nn ==0){
						return 1;
						
				 }
				 else{
				  return ($nn * mypassfactorial($nn-1));
				 }
				}
				echo mypassfactorial(5);
?>
</h1>
</body>
</html>