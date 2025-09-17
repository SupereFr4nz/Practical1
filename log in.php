<?php
$conn = mysqli_connect("localhost","root","","barrido");
if(!$conn){
    ("connection failed");
}
$email = $_POST ['email'];
$password = $_POST ['password'];

$sql = "SELECT * FROM staff WHERE email= '$email' AND password= '$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows ($result) > 0 ){
Header("Location: welcome.html");
exit();
}else{
   echo ("Log in failed");
}
  
mysli_close()

?>