<?php

if (version_compare(phpversion(), '5.3.0', '>=') == 1) {
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    error_reporting(E_ALL & ~E_NOTICE);
}
$hari_ini = date("Y-m-d"); 
session_start();
include('pages/login/Login.php');
$user = new Login();
/**if ($user->get_session()) { ?>
	 <script>
	 	alert("Username and Password are wrong or your account has been blocked!!"); 
	 	window.open('login.html', '_self');
	 </script>
<?php }**/

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$login = $user->loginProcess($_POST['username'], $_POST['password']);
	if ($login)
	{ ?>
<script>alert('Login Success.');</script>
	<script>document.location.href='index.php?f=dashboard&p=dashboard&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>&y=<? echo date('Y'); ?>'</script>
		<?php 
	}else{ 
		$user->loginFailed($_POST['username'], $_POST['password']);
	}
}