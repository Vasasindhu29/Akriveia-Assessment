<?php

if($_SERVER["REQUEST_METHOD"]=="POST")

if (isset($_POST['esend'])) {
    
$userName = $_POST['ename'];
$userEmail = $_POST['eemail'];
$userPhone = $_POST['ephone'];
$to = "vasasindhu211@gmail.com";


$message = "Lead - New Landing Page  || Enquire Now ";
$mailHeaders = 
    "\r\n Name: " . $userName .
	"\r\n Email: " . $userEmail .
	"\r\n Phone: " . $userPhone . "\r\n";

	

if(mail($to, $userName, $mailHeaders, $message)) {
	header('Location: thankyou.html');

}
    
}

?>