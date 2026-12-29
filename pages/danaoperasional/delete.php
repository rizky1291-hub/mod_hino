<?php
include("proses.php");
$db=new proses();

$id = $_POST['id'];


foreach($db->danaoperasional() as $dsn){ }
foreach($db->pilihoperasional($id) as $ds){ }
if($ds['nominalpengeluaran_operasional_aktual']==0){

$update=$dsn['nominal_danaoperasional']+$ds['nominalpengeluaran_operasional'];
}else{
 $update=$dsn['nominal_danaoperasional']+$ds['nominalpengeluaran_operasional_aktual'];   
}
$db->updateOperasionalDel($update);
$db->deleteOperasional($id);