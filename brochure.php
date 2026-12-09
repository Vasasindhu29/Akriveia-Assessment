<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST["bsend"])) {

        // Collect form data
        $userName = $_POST["bname"];
	    $userPhone = $_POST["bphone"];
	    $userEmail = $_POST["bemail"];
	    $toEmail = "vasasindhu211@gmail.com";


        $message = "Lead - New Landing Page  || Download Brochure ";
$mailHeaders = 
    "\r\n Name: " . $userName .
	"\r\n Email: " . $userEmail .
	"\r\n Phone: " . $userPhone . "\r\n";

	

if(mail($to, $userName, $mailHeaders, $message)) {
	header('Location: welcome.html');

}
    
}
    }

?>
