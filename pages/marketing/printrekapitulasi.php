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
<br />
                 <?php foreach($db->tampilMaxoilRacing($a, $b) as $mr){
								$qty_ordermr=$mr['qty_order'];
								$harga_invoicemr=$mr['harga_invoice'];
							}
							foreach($db->tampilGrease($a, $b) as $gr){
								$qty_ordergr=$gr['qty_order'];
								$harga_invoicegr=$gr['harga_invoice'];
							}
							foreach($db->tampilF3($a, $b) as $f3){
								$qty_orderf3=$f3['qty_order'];
								$harga_invoicef3=$f3['harga_invoice'];
							}
							foreach($db->tampilMat($a, $b) as $mt){
								$qty_ordermt=$mt['qty_order'];
								$harga_invoicemt=$mt['harga_invoice'];
							}
				foreach($db->tampilIndMinDrum($a, $b) as $drm){
								$qty_orderdrm=$drm['qty_order'];
								$harga_invoicedrm=$drm['harga_invoice'];
							}	
							foreach($db->tampilIndMinDus($a, $b) as $dus){
								$qty_orderdus=$dus['qty_order'];
								$harga_invoicedus=$dus['harga_invoice'];
							}	
							foreach($db->tampilIndMinTank($a, $b) as $tk){
								$qty_ordertk=$tk['qty_order'];
								$harga_invoicetk=$tk['harga_invoice'];
							}		
								foreach($db->tampilIndMinJer($a, $b) as $jer){
								$qty_orderjer=$jer['qty_order'];
								$harga_invoicejer=$jer['harga_invoice'];
							}			
							?>
  <table width="80%" border="0">
  <tr>
    <td align="center"> <h2> REKAP PENJUALAN INDUSTRI &amp; AUTOMOTIVE</h2></td>
  </tr>
  <tr>
    <td align="left">Bulan : <?php $aa=date('F Y',strtotime($a)); $bb=date('F Y',strtotime($b)); 
	if($aa==$bb){
		echo $aa;
	}else{
		echo $aa; echo " - "; echo $bb;
	}
	
	?></td>
  </tr>
</table>
<br />
<table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
  <thead>
    <tr>
      <th rowspan="2" align="center" valign="middle">No</th>
      <th rowspan="2" align="center" valign="middle">JENIS BARANG</th>
      <th colspan="4" align="center" valign="middle">UNIT JUAL</th>
      <th width="10%" rowspan="2" align="center" valign="middle">JUMLAH (RP)</th>
    </tr>
    <tr>
      <th width="8%" align="center" valign="middle">DRUM</th>
      <th width="8%" align="center" valign="middle">DUS</th>
      <th width="8%" align="center" valign="middle">LITER</th>
      <th width="10%" align="center" valign="middle">JERIGEN</th>
    </tr>
  </thead>
  <tbody>
    <tr class="odd gradeX">
      <td align="center">1</td>
      <td>Industri &amp; Mineral</td>
      <td align="center"><?php echo $qty_orderdrm; ?>&nbsp;</td>
      <td align="center"><?php echo $qty=$qty_orderdus-$qty_ordermt-$qty_orderf3-$qty_ordermr; ?></td>
      <td align="center"><?php echo $qty_ordertk*1000; ?>&nbsp;</td>
      <td align="right"><?php echo $qty_orderjer; ?></td>
      <td align="right"><?php echo number_format($totind=($harga_invoicedrm+$harga_invoicedus+$harga_invoicetk+$harga_invoicejer)-$harga_invoicemt-$harga_invoicef3); ?>&nbsp;</td>
    </tr>
    <tr class="odd gradeX">
      <td align="center">2</td>
      <td>Grease</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="right"><?php echo $qty_ordergr; ?></td>
      <td align="right"><?php echo number_format($harga_invoicegr); ?>&nbsp;</td>
    </tr>
    <tr class="odd gradeX">
      <td align="center">3</td>
      <td>Automotive (Dus)</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="right">&nbsp;</td>
      <td align="right">&nbsp;</td>
    </tr>
    <tr class="odd gradeX">
      <td align="center">&nbsp;</td>
      <td>a) 4T Matrix 0.8 Ltr &amp; 4T Matrix 1L</td>
      <td align="center">&nbsp;</td>
      <td align="center"><?php echo $qty_ordermt; ?>&nbsp;</td>
      <td align="center">&nbsp;</td>
      <td align="right">&nbsp;</td>
      <td align="right"><? echo number_format($harga_invoicemt); ?></td>
    </tr>
    <tr class="odd gradeX">
      <td align="center">&nbsp;</td>
      <td>b) F3000 Motor Oil &amp; Maxol F3000 Geo</td>
      <td align="center">&nbsp;</td>
      <td align="center"><?php echo $qty_orderf3; ?></td>
      <td align="center">&nbsp;</td>
      <td align="right">&nbsp;</td>
      <td align="right"><? echo number_format($harga_invoicef3); ?></td>
    </tr>
    <tr class="odd gradeX">
      <td width="5%" align="center">&nbsp;</td>
      <td width="29%">c) 4T Maxoil Racing 0.8 &amp; Maxoil Racing 1 Ltr</td>
      <td align="center">&nbsp;</td>
      <td align="center"><?php echo $qty_ordermr; ?></td>
      <td align="center">&nbsp;</td>
      <td align="right">&nbsp;</td>
      <td align="right">&nbsp;</td>
    </tr>
    <tr class="odd gradeX">
      <td colspan="2" align="center">TOTAL</td>
      <td align="center"><?php echo $qty_orderdrm; ?></td>
      <td align="center"><?php echo $qty+$qty_ordermt+$qty_orderf3+$qty_ordermr; ?></td>
      <td align="center"><?php echo $qty_ordertk*1000; ?></td>
      <td align="right"><?php echo $qty_orderjer+$qty_ordergr; ?></td>
      <td align="right"><?php echo number_format($totind+$harga_invoicegr+$harga_invoicemt+$harga_invoicef3);?>&nbsp;</td>
    </tr>
  </tbody>
</table>
<br/>
<p>&nbsp;</p>
</body>
</html>