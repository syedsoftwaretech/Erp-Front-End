<html>
<head>
<title>Php Page!!</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="coustomcss/style.css">
<style>
table ,td{
border: 1px solid black;
}
</style>
</head>
<body>

<div class="container">
<h1 class="text-primary=">
<?php
  echo"I'm Almost Starting Php After Four Year Wow!!!.......";
?></h1>
</div>
<marquee><center><h2 class="text-muted">
   <?php 
   echo"This is MY First Php Page!!"
   ?>
</h2></center></marquee>
<?php
 echo"word" , " work";
 echo "The sum is ";
 echo 55.01;
 echo "<br>"; 
 print 44.05;
 print " <br><b>only one string value  not othwr </b><br>";
  $x = 5;
  $y = 30;
  $z =$x*$y;
  echo "<h1>THE MULTIPLICATION VALU IS </h1>".$z;
?>
<?php
    $variables = "<marquee><h2>syed amjad ali shah</marquee></h1><br> ";
    echo" <h1>this actullay we using line brake</h1> <br>";
	echo $variables;
	echo $variables;
	echo "<br>";
	$examples = "Amjad";
	echo "Hello, How Are You !". $examples;
?>
<?php
	echo "<center><h1>THIS IS PHP DATA TYPES CLASS</center></h1><br>";
	$a = "THIS STRING VARIABLES DATA TYPES";
	$b = 55;
	$c = 60.66;
	$d = array("syed", "amjad", "ali","shah");
	$e = true;
	var_dump($a);
	echo $a ."<br>";
	var_dump($b);
	echo $b ."<br>";
	var_dump($c);
	echo $c. "<br>";
	var_dump($d);
	echo $d[1]."<br>";
	var_dump($e);
	echo $e. "<br>";
	echo"<center><h1>THIS IS ALL ABOUT DATA TYPES CLASS</center></h1>";
?>
<?php
    echo "THIS PROGRAME IS WRITTEN FOR SWAPPING VARIABLE VALUES<br>";
	$A = 50;
	$B = 100;
	echo "THIS IS VARIABLES A VALUE:" . $A."<br>";
	echo "THIS IS VARIABLE B VALUE:" .$B."<br>";
	$C = $A;
	$A = $B;
	$B = $C;
	echo "Now You Will See Magic Acutally Variables Swaping Mathods",  " <br>";
	echo " THIS IS VARIABLES A VALUE:" . $A."<br>";
	echo "THIS IS VARIABLE B VALUE:" .$B."<br>";
?>
<?php
   echo  " <br>";
   echo "This is Php  Comment Class"."<br>";
   echo "This is single line comments <br>"; // sing line comments 
   echo "this is multi line comments <br>"; /* multi line comments */
?>
<h1>
<?php
    echo"<br>";
	echo"in today class we will study php aritematic operation<br>";
	
    $n = 8;
	$m = 2;
	$z = $n + $m;
	echo $z."<br>";
	$z = $n - $m;
	echo $z."<br>";
	$z = $n * $m;
	echo $z."<br>";
	$z = $n / $m;
	echo $z."<br>";
	$z = $n % $m;
	echo $z."<br>";
	$z = $n ** $m;
	echo $z."<br>";
?>
</h1>
<h1 class="text-danger">
    <center>
	    <?php
		    echo "<br> Tody we learn Php assignment operator <br> ie +=, -=, *=, /=, %=, **= <br>";
			echo "so i'm  Trying To using php learning assignment";
			$tt = 10;
			$uu = 3;
			echo"<br>";
			echo $tt. " =This is variable tt value"."<br>";
			echo $uu. " =This is variable uu value"."<br>";
			$tt  += $uu;
			echo "REUSLT OF +=".$tt. "<br>";
			$tt  -= $uu;
			echo "REUSLT OF -=".$tt. "<br>";
			$tt  *= $uu;
			echo "REUSLT OF *=".$tt. "<br>";
			$tt  /= $uu;
			echo "REUSLT OF /=".$tt. "<br>";
			$tt  %= $uu;
			echo "REUSLT OF %=".$tt. "<br>";
			$tt  **= $uu;
			echo "REUSLT OF +=".$tt. "<br>";	
		?>
    </center>
</h1>

            <h3 class ="text-muted">
			<center>
			                <?php
							    
								echo "This is Assignment Operators ie  ==, >, <, >=, <=, !=. & We are Now impleminting <br>";
								$xx = 10;
								$yy = 20; 
							    $zz = $xx < $yy;
                                echo "The resut is:".$zz."<br>";
								$xn = 10;
								$yn = 20; 
							    $zn = $xn > $yn;
                                echo "The resut is:".$zn."<br>";
								$xm = 20;
								$ym = 20; 
							    $zm = $xm == $ym;
                                echo "The resut is:".$zm."<br>";
								$xb = 200;
								$yb = 20; 
							    $zb = $xb >= $yb;
                                echo "The resut is:".$zb."<br>";
								$xv = 200;
								$yv = 20; 
							    $zv = $xv <= $yv;
                                echo "The resut is is:".$zv."<br>";
								$xd = 20;
								$yd = 20; 
							    $zd = $xd != $yd;
                                echo "The resut is not equal:".$zd."<br>";
							?>
			</center>
			</h3>
</center>

<div class ="container">
<hr>
<marquee><h1 class="text-primary">Now we study php if and else statement </marquee></h1>
<hr>
<table style="width:100%;">

           
		       <tr>
			   <td><h3>name</h3></td>
			   <td><h3>city</h3></td>
			   <td><h3>phone</h3></td>
			   </tr> 
			   <tr>
			   <td><h3>Syed</h3></td>
			   <td><h3>islamabad</h3></td>
			   <td><h3>03327373161</h3></td>
			   </tr> 
			   <tr>
			   <td><h3>
			   <?php
			        $gh = 55;
					if($gh >=68){
					echo "Syed amjad ali shah";
					}
					else{
					echo"Amjad Ali Shah";
					}
			     
			   ?>
			   </h3></td>
			   <td><h3>
			    <?php
				$gn = "peshawar";
				if($gn === "Peshawars"){
				echo $gn;
				}
				else{
				echo"Multan";
				}
				?>
			   </h3></td>
			   <td><h3>
			    <?php
				    $gy = 12346786;
					if($gy <= 12346788 ){
					 echo $gy;
					}
					else {
					 echo "falsy";
					}
				?>
			   </h3></td>
			   </tr> 
</table>
</div>
<h1>
<center>
            <?php
			    echo "today we  will study php logical operations ie, AND ,OR ,ORNOT, XOR.<br>";
				echo "This is And Logical Operation using if condition<br>";
				$age = 50;
				if($age   >= 49 &&  $age<=51  )
				{
				echo "<h1>This is And gate statement is true</h1>";
				}
				else{
				  echo "<h1> statement is not true</h1>";
				}
				
			?>
</center>
</h1>
<br><br>
<h1>
<center>
                <?php
				echo "This is OR Logical Operation using if condition<br>";
				$aged = 90;
				if($aged >=80 || $aged <=89){
				echo"This is or gate statement is true";
				}
				else{
				echo"statement is fals";
				}
				?>
</center>
</h1>
<h2>
<center>
                <?php
				echo "This is XOR Logical Operation using if condition<br>"."<br>";
				$agy = 40;
				if($agy >= 39 xor $agy <=44){
				echo "This is xor gate"."<br>";
				}
				else{
				echo"statement is fals";
				
				}
				?>
				<?php
				echo "<br>";
				
				$agee = 40;
				if(!($agee >= 41)){
				echo "This is OrNot gate !!"."<br>";
				}
				else{
				echo "This is OrNot Gate statement is True but make false"."<br>";
				}		
				?>
</center>
</h2>
<br>
<div class="container">
<h3 class="text-info">
                <?php
				echo "THSI IS IF ELSIF CONDITION<br>";
				$testyy = "syed amjad ali shah";
				echo "This is variable Testyy Value :)=".$testyy. "<br>";
				if ($testyy == "syed"){
				   echo "Your Name is = ".$testyy;
				}
				elseif($testyy < 40){
				echo "First ifelse ok";
				}
				elseif($testyy === "syed amjad ali "){
				echo "Second ifelse ok";
				}
				elseif($testyy ==="syed amjad ali shah"){
				echo "Third ifelse ok";
				}
				else{
				echo"All elseif statement is Fasle";
				}
				?>
</h3>
</div>
<div class="container">
<h1 class="text-muted">

 <?php		
                    $days = 1;
	                switch($days)
{
	                case  5:
		            echo"TODAY IS MONDAY ";
		            break;
		            case  2:
		            echo "Today is Tuesday";
		            break;
		            case 3:
		            echo "Today is wednesday";
		            break;
		            case 4: 
		            echo "Today is Thuresday ";
		            break;
					case 1:
					echo "Today is Friday";
					break;
		            default :
		            echo "Enter valid Day.!!";
}	
?>
</h4>
</div>
<div class="container"><h1>
<?php
    $country ="PAKISTAN";
	switch(true){
	case ($country == "PAKISTAn"):
	echo "THIS COUNTRY NAME IS :".$country;
	break;
	case ($country == "PAKISTAN"):
	echo "Tis is country name is :".$country;
	break;
	default :
	echo"ENTER VALID COUNTRY!!....";
	}
?>
</h1></div>
<h2>
	<?php
	echo "this is php define variables right now!!";
	define("khan" ,500 ,true);
	echo Khan;

	?>
</h2>
</body>
</html>


