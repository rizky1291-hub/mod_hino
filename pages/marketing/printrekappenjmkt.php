<?
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
body,td,th {
	font-size: 12px;
}
</style>
</head>

<body>
<?
  $a = $_GET['a'];
	$b = $_GET['b'];
     $fil = $_GET['fil'];?>
     <img src="../../files/logothp.jpg" alt="" width="74" height="39" /><br />
  <table width="100%" border="0">
  <tr>
    <td align="center"> <h2> REKAP PENJUALAN MARKETING</h2></td>
  </tr>
</table>
<br />
    TANGGAL : <?php echo date('d F Y', strtotime($a)); ?> - <?php echo date('d F Y', strtotime($b)); ?>
<table width="100%" border="1" cellpadding="5" cellspacing="0" class="table table-striped table-bordered" >  <thead>
    <tr>
      <th rowspan="2" align="center" valign="middle">No</th>
      <th rowspan="2" align="center" valign="middle">Nama Marketing</th>
      <th width="13%" rowspan="2" align="center" valign="middle">Target Penjualan</th>
      <th colspan="2" align="center" valign="middle">DRUM</th>
      <th width="9%" rowspan="2" align="center" valign="middle">Jumlah</th>
      <th width="22%" rowspan="2" align="center" valign="middle">Nominal</th>
      <th width="10%" rowspan="2" align="center" valign="middle">% Pencapaian</th>
    </tr>
    <tr>
      <th width="10%" align="center" valign="middle">Target</th>
      <th width="10%" align="center" valign="middle">Non Target</th>
    </tr>
  </thead>
  <tbody>
    <?php
							$i=1;
                           
							foreach($db->tampilDataMarketing() as $dsn){
							$hari_ini = date("Y-m-d"); 
							$idkarywan=$dsn['id_karyawan'];
							foreach($db->tampilSum($idkarywan, $a, $b, $fil) as $ds){
								$totorder+=$ds['qty_order'];
								$totinvoice+=$ds['harga_invoice'];
							}
							foreach($db->tampilSumT($idkarywan, $a, $b, $fil) as $d){
								$qtank +=$d['qty_order']*5;
								$invoicetank +=$d['harga_invoice'];
							}
							foreach($db->tampilSumTarget($idkarywan, $a, $b, $fil) as $dn){ 
								$totordertarget+=$dn['qty_order'];
									} 
								foreach($db->tampilSumTTarget($idkarywan, $a, $b, $fil) as $dnn){
								$qtanktarget +=$dnn['qty_order']*5;
								
							}
							$jum=$ds['qty_order']+($d['qty_order']*5);
							$nontarget=$dn['qty_order']+($dnn['qty_order']*5);
							if($ds['qty_order']>0){
                            ?>
    <tr class="odd gradeX">
      <td width="3%"><?php echo $i++; ?></td>
      <td width="23%"><?php echo $dsn['fullname']; ?></td>
      <td align="center"><?php 
					foreach($db->jumTargetMrkt($idkarywan, $a, $b) as $jtm){ 
							$record=$jtm['record'];
						if($record==0){
									echo $jumlahTarget=0;
								}else{		
					
					foreach($db->tampilTargetMrkt($idkarywan, $a, $b) as $tm){ 
							
									echo $jumlahTarget=$tm['jumlah_target'];
								}
					}
									} 
									
								?> </td>
      <td align="center"><?php echo $jumnon=$jum-$nontarget; ?></td>
      <td align="center"><?php echo $nontarget; ?></td>
      <td align="center"><?php echo $jum; ?></td>
      <td align="right"><?php echo 'Rp. '.number_format($ds['harga_invoice']+$d['harga_invoice']);?></td>
      <td align="right"><?php if($jumlahTarget==0){ echo '0'; }else{ echo number_format((($jumnon/$jumlahTarget)*100),2); } ?></td>
    </tr>
  </tbody>
    <?php } } 
							$jumlahordernt=$totordertarget+$qtanktarget;
							$jumlah=$totorder+$qtank;
							?>
                            <tfoot>
    <tr class="odd gradeX">
      <td colspan="2" align="center">TOTAL</td>
      <td align="center">&nbsp;</td>
      <td align="center"><?php echo $jumlah-$jumlahordernt; ?></td>
      <td align="center"><?php echo $jumlahordernt; ?></td>
      <td align="center"><?php echo $jumlah; ?></td>
      <td align="right"><?php echo 'Rp. '.number_format($totinvoice+$invoicetank); ?></td>
      <td align="right">&nbsp;</td>
    </tr>
  </tfoot>
</table>
<br/>
<table width="100%" border="0">
  <tr>
    <td width="33%" align="center">DIBUAT</td>
    <td width="33%" align="center">DIPERIKSA</td>
    <td width="33%" align="center">DISAHKAN</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><p>&nbsp;</p>
    <p>&nbsp;</p></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td align="center">STAF ADMINISTRASI MARKETING</td>
    <td align="center">KEPALA BAGIAN MARKETING</td>
    <td align="center">GENERAL MANAGER</td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>