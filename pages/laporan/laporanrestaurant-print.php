<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

$a=$_GET['a'];
$aa=date('Y-m-d', strtotime('-1 days', strtotime($a)));
foreach($db->viewProfile() as $pr){
			 } 


	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;


    ?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $pr['profile_nama']; ?> | Laporan Restaurant</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body>

<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-12">
        

<table width="100%" border="0">
  <tbody>
    <tr>
		<td width="12%" rowspan="4"><img src="../../<? echo $pr['profile_url']; ?>" width="100px" height="100px" /></td>
      <td colspan="2"><h2 class="page-header"> <? echo $pr['profile_nama']; ?></h2></td>
      </tr>
    <tr>
      <td width="9%">Alamat</td>
      <td width="79%">: <? echo $pr['profile_alamat']; ?></td>
    </tr>
    <tr>
      <td>No Telp.</td>
      <td>: <? echo $pr['profile_notelp']; ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td>: <? echo $pr['profile_email']; ?></td>
    </tr>
  </tbody>
</table>

<hr>		
		  Laporan Restaurant Tanggal : <? echo $aa; ?> s/d <? echo $bb; ?>
		  <hr>
			<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                      <th width="15%">Invoice</th>
                   <th width="13%">Tanggal Transaksi</th>
				<th width="17%">Nama Customer</th>
				<th width="12%">Nama</th>
				<th width="11%">Qty</th>
				<th width="16%">Harga</th>
                  	<th width="16%">Total</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDatarestaurant($aa,$bb) as $dsn){
								$id=$dsn['transresto_id'];
								foreach($db->tampilRestoCount($id, $aa, $bb) as $d){
								}
								$count =$d['count'];
                            ?>               
                    <tr class="odd gradeX">
                    <td rowspan="<?php echo $count; ?>"><?php echo $dsn['transresto_id'];  ?> </td>
                    <td rowspan="<?php echo $count; ?>" align="left" ><? echo date('Y-m-d', strtotime($dsn['transresto_tanggal'])); ?></td>                  
					<td rowspan="<?php echo $count; ?>" align="left" ><?php echo $dsn['transresto_nama']; ?></td>
<? foreach($db->tampilDatarestaurantdetail($id) as $dd){
							 ?>
					  <td ><? echo $dd['menuresto_nama']; ?></td>
						<td><? echo $dd['transrestodetail_qty']; ?></td>
						<td>Rp. <? echo number_format($dd['transrestodetail_harga']); ?></td>
						<td>Rp. <? echo  number_format($dd['transrestodetail_qty']*$dd['transrestodetail_harga']); ?></td>
					 </tr>
                    <? $total +=$dd['transrestodetail_qty']*$dd['transrestodetail_harga']; ?>
                  
                            <?php }?><tr class="odd gradeX">
                      <td colspan="5">&nbsp;</td>
                      <td><strong>Total</strong></td>
                      <td><strong>Rp. <? echo number_format($dsn['transresto_total']); ?></strong></td>
                    </tr>
                          
                            <? } ?>
									  <tr class="odd gradeX">
                              <td colspan="5">&nbsp;</td>
                              <td><strong>Grand Total</strong></td>
                              <td><strong>Rp. <? echo number_format($total); ?></strong></td>
                            </tr> 
                                </tbody>
              </table>


<script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>