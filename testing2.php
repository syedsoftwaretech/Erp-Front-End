<html>
<body>
<pre>`	
<head>
<title>Web-Testing.!!</title>
<link rel="stylesheet" href="css/bootstrap.min.css" >
</head>
<div class="container">
	<h3 class="text-info">
		<div class="row">
			<div class="col-sm-6" style="background-color:lavenderblush;">
				<?php
					echo "Php Recursive Factorail Programe <br>";
					function factorial ($n){
						if($n==0){
							return 1;
						}
						else{
							return ($n * factorial($n-1));
						}
					}
					echo factorial(5);
				?>
												<?php
													echo "<h1>Hello This is Php recursive function onnce Again!!</h1>"."<br>";
													function factoriall($numbari){
													if($numbari==0){
														return 1;
													}
													else{
														return ($numbari *factoriall($numbari-1));
													}
													}
													 echo factoriall(8);
										
												?>


			</div>
			<div class="col-sm-6" style="background-color:lavender;">
				<?php
					echo"<marquee>This is Php Local & Gblobal variable</marquee><br>";
					$x =55.78;
					$z = 8;
					function globaltest(){
						global $x, $z;
						$x = $x+$z;
					}
					globaltest();
					echo $x;
					echo "<br>";
					function localtest(){
					$y =5;
					echo $y;
					}
					localtest();

				?>
			</div>
		</div>
	</h3>
</div>
<div class="container">
<div class="col-sm-6 ">
	<h3 class=="text-danger">
		<?php
			echo "This is Php Array Function"."<br>";
			$colors = array("green","yellow","red");
		    echo $colors[2].")This is index 2 value<br>";
			echo $colors[1].")This is index 1 value<br>";
			echo $colors[0].")This is index 0 value<br>";
		?>
			<?php
					echo "This is car Array Function withi multiple indexes.<br>";
					$cars = array("Honda", "ToyoTa", "Suzuki", "kia","Faw", "Bravo", "lexus", "nissan");
					echo $cars[3]."-------)is good car.<br>";
					echo $cars[2]."-------)is good car.<br>";
					echo $cars[6]."-------)is good car.<br>";
					echo $cars[0]."-------)is good car.<br>";
					echo $cars[4]."-------)is good car.<br>";
					echo $cars[7]."-------)is good car.<br>";
					echo $cars[5]."-------)is good car.<br>";
					echo $cars[1]."-------)is good car.<br>";
			?>
	</h3>
</div>
	<div>
		<h3 class="text-primary">
			<?php
				echo "once Aagin php Array!!! with indexes values<br>";
				$arraay = array("shool1", "school2", "school3" ,"school4", "school5", "school6");
				echo $arraay[0].":-)<br>";
				echo $arraay[1].":-)<br>";
				echo $arraay[2].":-)<br>";
				echo $arraay[3].":-)<br>";
				echo $arraay[4].":-)<br>";
				echo $arraay[5].":-)<br>";
				echo "printing with pre html tag";
				$actors [0] = "shahrukh khan";
				$actors [1] = "salman khan";
				$actors [2] = "amer khan";
				$actors [3] = "akshay kumar";
				$actors [4] = "sunil shetty";
				echo "<pre>";
				echo print_r($actors);
				echo "</pre>";
				echo "array with for loops............<br>";
				var_dump($actors);
				echo "echo today we study php associative array.!<br>";
			    $ynn =  array("pak" =>3,
							  "india"=>4,
							  "kabul"=>5
				);
				echo "<pre>";
					print_r($ynn);
				echo "</pre>";
				
				$vary =[
				 "ali" => 3,
				 "amjad"=> 5,
				 "taimoor" => 4
				];
				
				echo $vary["taimoor"]."<br>";
				echo $vary["amjad"]."<br>";
				echo $vary["ali"]."<br>";
				
				echo "</br>";
				
				$arey = ["amjad" => 32 , "khan" => 33 , "love" => 34];
				
				foreach ($arey as $valuee => $aray){
					echo "$valuee =  $aray <br>";
				}	
			?>
		</h3>
	</div>
			<center>
					<h3>
						<?php

							$goarray = [
								"Amjad" =>["english"=> 20, "urdu"=> 27,"islameyat"=> 72],
								"ali" =>  ["english"=> 43, "urdu"=> 42,"islameyat"=> 29],
								"khan" => ["english"=> 21, "urdu"=> 20,"islameyat"=> 82],
								"shah" => ["english"=> 27, "urdu"=> 22,"islameyat"=> 28]
							];
							echo "<table class='table table-bordered'> <tr>
								<th>student Name   </th>
								<th>English        </th>
								<th>urdu           </th>
								<th>islameyat</th>
							</tr>";
							foreach($goarray as $keyss => $valuetwo){
								echo "<tr><td>$keyss</td>";
								foreach($valuetwo as $valuethree){
								echo "<td>$valuethree</td>";
								}
								echo "</tr>";
							}
							echo "</table>";
							
						?>
					</h3>
			</center>
</div>
<div>
	<div class="container">
		<div class="jumbotron">
			<h3 class="text-primary">
				<?php
					echo "<br><br>";
					$arriy  = [
									[1, "Amjad","software Engineer", "Rs/-3000"],
									[2, "Numan","civil Engineer", "Rs/-1000"],
									[3, "Yawar","petrolium Engineer", "Rs/-8000"],
									[4, "Ali","Machanical Engineer", "Rs/-4000"],
									[5, "Tasawar","Archetectre Engineer", "Rs/-2000"]
					];
					echo "<table class='table table-bordered'> 
					            <tr>
								<th>id</th>
								<th>Name</th>
								<th>Desegnation</th>
								<th>salary</th>
								</tr>";
					foreach($arriy as  list($id,$name,$position,$salary)){
						echo "<tr> <td>$id</td> <td>$name</td> <td>$position</td> <td>$salary</td> </tr>";
				    }
					echo"</table>";
					$food = array("apple","orange", "banana", "mangoo", "juice","apple");
					echo sizeof($food);
					echo "<br>This is php  with multiple array with count and sizeof function<br>";
					$sparepart  = array(
									"fruit"      => array ("apple","orange","banana","mango"),
									"vegetable"  => array ("tomoto","potato","onion","shalgam")
					);
					
					echo count($sparepart,1);// write one inside in  fucntion for just showing all array values 
					echo "<br>"; 
					/*$friends  = array (
								'classone' => array ("ahamad","yawar","numana"),
								'classtwo' => array ("ali","khan","amjad")

					);
					$lengthy = count($friends,1);
					for ($iii = 0; $iii < $lengthy; $iii++){
						echo $friends[$iii] . "<br>";

					}*/
					$books  = array("Arabic","urdu","english","Hindi");
					$size = sizeof($books);
					for($u =0; $u <$size; $u++){
						echo $books[$u]."<br>";
					}
				?>
				<h4> php tutorial 40 php array replace $ array recursive 
				<?php
					  
					 $fruite = array("apple", "mango ", "banana",  "grapes","orange");
					 $vagee = array("pea", "carrot");
                     $colors = array ("yellow", "blue", "red");
					 $newarray =array_replace($fruite,$vagee,$colors);
					 echo "<pre>";
					 print_r($newarray);
					 echo "THIS IS PHP ARRAY REPLACE RECURSIVE"."<br>";
					 $array1 = array(
						 "a" => array("red"),
						 "b" => array("yellow", "pink")
					 );
					 $array2 = array(
						"a" => array("gold"),
						"b" => array("silver")
					);
					$newarray1 =array_replace_recursive($array1,$array2);
					echo "<pre>";
					print_r($newarray1);
					echo "<br>";

					 echo"</pre>";
					 for ($i =0; $i<=4;$i++){
						 echo $fruite[$i]."<br>";

					 }

				?>
				</h4>
				<?php
				echo "<center><h1 class='text-danger'>THIS IS PHP POP AND PUSH</h1></center>";
				$pop = array("one","two","three");
				array_pop($pop);
				echo "<pre>";
				print_r($pop);
				echo "</pre>";
					 	echo "<br>";
				$push = array("one","two","three");
				array_push($push,"four","five");
				echo "<pre>";
				print_r($push);
				echo "</pre>";

				echo "<br>";

				$shift = array("one","two","three");
				array_shift($shift);
				echo "<pre>";
				print_r($shift);
				echo "</pre>";
						 echo "<br>";
						 
				$unshifty = array("one","two","three");
				array_unshift($unshifty,"four");
				echo "<pre>";
				print_r($unshifty);
				echo "</pre>";
						 echo "<br>"."This is php array merge , recursive, combine";
				$arraymergy = ['a'=>"one", 'b'=>"two","three","four",];
				$arraymerzy = ["five", "six","seven","eight",44,89,'b'=>"five"];
				$newarrray =array_merge($arraymergy,$arraymerzy);
				echo "<pre>";
				print_r($newarrray);
				echo "</pre>";
							 echo "<br>"."this is php array merge recursive";
				$recursiceee = ['a'=>"one ",'b'=>"two ",'c'=>"three ",'d'=>"four ",'e'=>"five "];
				$recursiceeed = ['a'=>"one ",'h'=>"six ",'b'=>"seven ",'c'=>"eight ",'e'=>"nine "];
				$newrrar =array_merge_recursive($recursiceee,$recursiceeed);
				echo "<pre>";
				print_r($newrrar);
				echo "</pre>";
							 echo "<br>"."tis is php slice function";
				$colors = ["red","green","blue","yellow","brown","orange","purple"];
				$ned=array_slice($colors,-4,4);
				echo "<pre>";
				print_r($ned);
				echo"</pre>";
							 echo "this is php array map funcion...!";
				
				function testi($checking){
					return $checking * $checking;
				}
				$maps 	 = [1, 2, 3, 4, ];
				$newdyarray = array_map("testi",$maps);
				echo "<pre>";
				print_r($newdyarray);
				echo "</pre>";
				echo "this is php array map funcion...!";
				
				function testi1($checking1,$checking2){
					return "$checking1 = $checking2";
				}
				$maps1 	 = [1, 2, 3, 4, ];
				$maps2   = ["orange","banana","mango","apple"];
				$newdyarray1 = array_map("testi1",$maps1,$maps2,);
				echo "<pre>";
				print_r($newdyarray1);
				echo "</pre>";
				echo "this is php array map funcion...! with null no function fuction call but in case call";
				
				function testi4($checking3,$checking4){
					return [$checking3 => $checking4];
				}
				$maps3 	 = [1, 2, 3, 4, ];
				$maps4   = ["orange","banana","mango","apple"];
				$newdyarray4 = array_map(null,$maps3,$maps4);
				echo "<pre>";
				print_r($newdyarray4);
				echo "</pre>";
					echo "arry map fuction with upper case fuction <br>";
				
				function uppery($uppari){
					return strtoupper($uppari);
				}
				$upperaray = ['syed','amjad','ali','shah'];
				$newupper = array_map("uppery", $upperaray);
				echo "<pre>";
				print_r($newupper);
				echo "</pre>";
					echo "Today we study php array reduce functionn <br>";

				function reduced($nnd,$mmd){
					return $nnd ."-".$mmd;
				}
				$reduc = ["syed", "amjad","shah"];
				$aarryrdu = array_reduce($reduc,'reduced');
				echo "<pre>";
				print_r($aarryrdu);
				echo "</pre>";
				echo "hello im new keyboard !!";
                ?>
				<?php
					echo "this is php new version";
					$go = 55;
					$gooli =55;
					echo $go+$gooli;
					echo "this is php implode fution "."<br>";
					$implody = "syed? amjed? ali? shah ";
					$neward = explode("e", $implody);
					echo "<pre>";
						print_r($neward);
					echo "</pre>";
					echo "this is php implode fution "."<br>";
					$implodyi = ["syed", "amjad", "ali", "shah" ];
					$newardi = implode("  ", $implodyi);
					echo "<pre>";
						print_r($newardi);
					echo "</pre>";
								echo "PHP string function addslaches and stripslaches <br>";
								$str = "Hello Im 'Yahoo baba' ";
								echo $str."</br>";
								$newsstr =  addslashes($str);
								echo stripslashes($newsstr);
								echo "<br>ok now we will study php addcsplashes<br>";
								$str_addcsplaches_stripcsplashes = "Hello This is Im Amjad Baba";
								echo $str_addcsplaches_stripcsplashes.	"<br>";
							    $str1 = addcslashes($str_addcsplaches_stripcsplashes, "A..Z");		
								echo $str1."<br>";
								echo stripcslashes($str1);
								echo "<br> ok today we will studyy php trim, rtrim, ltrim, chop function<br>";
								$trim_trim = "   Hello This I'm Amjad Baba  ";
								echo $trim_trim."<br>";
								//echo  ltrim($trim_trim);
								echo  trim($trim_trim);
								//echo rtrim($trim_trim);
								$trimy = "Yahoo Baba";
								echo $trimy."<br>";
								echo rtrim($trimy, "ed");
								echo "<br>this is php php string str_pad and str_repeat funtion<br>";
								$str_2 = "Hello mister Yahoo Baba<br>";
								$str_3 = "Hello mister Yahoo Baba<br>";
								$str_4 = "Hello mister Yahoo Baba<br>";
								$str_5 = "Hello ";
								echo str_pad($str_2, 30, "#" ,STR_PAD_RIGHT);
								//echo str_pad($str_3, 30, "@" ,STR_PAD_LEFT);
								//echo str_pad($str_4, 30, "!" ,STR_PAD_BOTH);
								//echo str_repeat($str_5, 7);
								echo "php string strrev and php strshuffle<br>";
								echo strrev("syed")."<br>";
								echo str_shuffle("pakistan")."<br>";
								echo "<center>This is strcasecmp function</center><br>";
								echo strcasecmp("syed amjad ali","syed amjad ali")."<br>";
								echo strcasecmp("syed amjad ali","syed amjad ali shah")."<br>";
								echo strcasecmp("Syed amjad ali shah","syed amjad ali")."<br>";

								echo "<center>This is strncasecmp function</center><br>";
								echo strncasecmp("syed amjad ali","syed amjad ali",3)."<br>";
								echo strncasecmp("syed amjad ali","Syed amjad ali shah",8)."<br>";
								echo strncasecmp("Syed amjad ali shah","syed amjad ali",100)."<br>";
								
								echo "<center>This is strncasecmp function</center><br>";
							    echo strcmp("syed amjad ali","syed amjad ali")."<br>";
								echo strcmp("syed amjad ali","Syed amjad ali")."<br>";
								echo strcmp("syeD amjad ali","syed amjad ali")."<br>";

								echo "<center>This is strncmp function</center><br>";
							    echo strncmp("syed amjad ali","syed amjad ali", 4)."<br>";
								echo strncmp("syed amjad ali","Syed amjad ali", 4 )."<br>";
								echo strncmp("syeD amjad ali","syed amjad ali", 4)."<br>";

					echo "php string replace functoin str_replace str_ireplac and substr_replace";
					
					$strinz = "Hello This is im Syed Baba";
					echo "<br>";
				   	echo str_replace("Hello","Hi", $strinz)."<br>";
					echo str_ireplace("baba","shah", $strinz)."<br>";
					$mg = "hello mister yawar khan and basit";
					echo "<br>";
					echo substr_replace($mg,"shah & shaji", 17,15);

				?>
			</h3>
<?php
	echo "today we will study php entitiescodes and html special code<br>";
	echo "<br>";
	$str112 = "hello this is im amjad<b>shah</b> ";
	echo htmlentities($str112);
	echo "<br>";
	$str113 = '<a heref="https://wwww.google.com">hello this is im amjad<b>shah</b></a>';
	$str114 = htmlentities($str113, ENT_QUOTES);
	echo htmlentities($str114, ENT_NOQUOTES)."<br>";
	$strspecial = '<a heref="https://wwww.google.com">hello this is im amjad<b>shah</b></a>';
	$showedy = htmlentities($strspecial)."<br>";
	echo html_entity_decode($showedy)."<br>";
	echo htmlspecialchars($str113);

?>			
		</div>
	</div>
</div>
 <div class="container">
 <h4 class="text-primary">	
		<?php
			echo "this is php md5 and sha1 encripting and decoding codeing<br> ";
			$mddfive  = "Welcome to Abasyn university";
			//echo md5($mddfive)."<br>";
			$mddfivey  = "<br>Welcome to Abasyn university";
			echo md5($mddfivey, true)."<br>";
			if(md5($mddfive) == "58ee489ea0f5a340cde86791629fbacd"){
				echo "Password is match";
			}
			else{
				"password is not matched";
			}
		?>
		<?php
			echo "<br><br>This is php conver uuencode and uudecode<br>";
			$doda = "Pakistan is very nice country you know me i know you<br><br>";
			$stringendoce = convert_uuencode($doda);
			//echo $stringendoce;
			$stringdecode = convert_uudecode($stringendoce)."<br>";
			echo "back text is decoded".    $stringdecode;
			echo "<br><br>";
			$convertyyy = "syed amjad ali shah<br>";
			$bin = bin2hex($convertyyy);
			echo $bin."<br>";
			$hex = hex2bin($bin);
			echo  $hex."<br>";
			$chary = chr(78);
			echo $chary."<br>";
			$charyy = ord("A");
			echo $charyy;
			echo "<br>this is php striptags and word wrop funtion<br>";
			$stkhan = "hello this <b>world</b> hello this <i>earth</i>";
			echo strip_tags($stkhan);
			$wordwarp = "hello iam syed amjad ali shah and i like you so much thanks";
			echo wordwrap($wordwarp,4,"<br>",true);
			$val = max(array(3,4,7),array(3,3,7));
			echo "<pre>";
			echo print_r($val);
			echo "</pre>"."<br>";
			$val1= min(3,22,12,7,1);
			echo $val1;
			echo "<br>";
			echo intdiv(8,4)."<br>";
			echo intdiv(12,4)."<br>";
			echo intdiv(20,4)."<br>";
			echo sqrt(9)."<br>";
			echo pow(2,7)."<br>";
			echo (mt_rand(10,20))."<br>";
			echo (rand(10,20))."<br>";
			echo (lcg_value()."<br>");
			echo "Full date is ". date("d/m/Y h:i:sp");
			date_default_timezone_set("Asia/karachi");
				echo "<br><br>";
				echo "<pre>";
				print_r($_POST);
				echo "</pre>";
				echo $_REQUEST['lname']."<br>";
				echo $_REQUEST['fname'];
				echo "<br>";
				echo "<pre>";
				echo print_r($_SERVER);
			    echo "</pre>";
				echo "cookie value is :". $_COOKIE["user"];
				setcookie("user","", time() - (86400 * 30),"/");
				echo "<br><br>";
				
		?>
		<?php
			 $TEST_VARIBLE = pa
		?>

 </h4>
 </div>
</body>
</html>
