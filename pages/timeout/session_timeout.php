<?php

$_SESSION['start'] = time(); // taking now logged in time
//$time = $_SESSION['TIME'];
$timeout = 1000 * 60;
$timeoutlock = 1 * 60; // Ubah menit ke detik
    if(!isset($_SESSION['expire'])){
        $_SESSION['expire'] = $_SESSION['start'] + ($timeout) ;
		 $_SESSION['lock'] = $_SESSION['start'] + ($timeoutlock) ; // ending a session 
    }
    $now = time(); // checking the time now when home page starts

    if($now > $_SESSION['expire'])
    {
		
        session_destroy(); ?>
        <script>
	        alert("Your login is time out!!"); 
	        window.open('login.html', '_self');
        </script>
<?php } 

?>
