<?php
include("proses.php");
$db=new proses();
$dbb=new proses();
$dbbb=new proses();

$idbayar = $_POST['id'];
 foreach($dbb->tampilPembayaran($id) as $dsn){
	$bayar= $dsn['bayar'];
	 $idinv= $dsn['idorder_mrkt'];
	 $view = $dbbb->viewDataOrderP($idinv);
		   foreach($view as $d => $vals){
		               		
								}
 }
$jadi= $vals['saldo_piutang'] + $bayar;

$db->delete($idbayar, $jadi, $idinv);