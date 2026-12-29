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
$reg=$_GET['reg'];

foreach($db->tampilMarketplacePrint($reg) as $mrk){  } 
    ?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $pr['profile_nama']; ?> | Laporan Hotel</title>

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
		  Laporan Hotel <? echo $mrk['marketplace_nama']; ?> (Extra): <? echo $aa; ?> s/d <? echo $bb ?>
		  <hr>
				  <table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="2%">Tanggal</th>
					
			
                      <th width="">Extrabed</th>
                      <th width="">Sarapan</th>
                      <th width="">Early Checkin</th>
                      <th width="">Late Checkout</th>
						  
						<th> Total (Rp)</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
					while (strtotime($aa) <= strtotime($bb)) {
						$date=$aa;
								
                            ?> 
                    <tr>
                      <td><? echo date('M-d', strtotime($aa)); ?></td>
						
                    
                      <td style="text-align:right"> <? foreach($db->tampilExtrabed($date, $reg) as $eb){ echo number_format($eb['extrabed']); } $extrabed+=$eb['extrabed'];?></td>
                     <td style="text-align:right"><? foreach($db->tampilSarapan($date, $reg) as $sr){ echo number_format($sr['sarapan']); } $sarapan+=$sr['sarapan']; ?></td> 
                    <td style="text-align:right"><? foreach($db->tampilEarly($date, $reg) as $er){ echo number_format($er['early']); } $early+=$er['early']; ?></td>
                    <td style="text-align:right"><? foreach($db->tampilLate($date, $reg) as $lt){ echo number_format($lt['late']); } $late+=$lt['late']; ?></td>
						  
                      <td style="text-align:right"><? foreach($db->tampilextrabydate($date, $reg) as $ed){ echo number_format($ed['extrabydate']); } ?></td>
                      </tr>

                    <? $aa = date ("Y-m-d", strtotime("+1 day", strtotime($aa)));  } ?>
				  
                    </tbody>
				<tfoot>
					<tr>
      <td><strong>Total</strong></td>
</td>

      <td style="text-align:right"><? echo number_format($extrabed); ?></td>
      <td style="text-align:right"><? echo number_format($sarapan); ?></td>
      <td style="text-align:right"><? echo number_format($early); ?></td>
      <td style="text-align:right"><? echo number_format($late); ?></td>
      <td style="text-align:right"><? echo number_format($total=$extrabed+$sarapan+$early+$late); ?></td>
    </tr>
				</tfoot>
                  </table>
		  <script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>
		