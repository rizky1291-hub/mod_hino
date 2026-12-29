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
foreach($db->viewProfile() as $pr){
			 }
foreach($db->tampilMarketplacePrint($reg) as $mrk){  } 
    ?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $pr['profile_nama']; ?> | Sarapan Harian</title>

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
		  Laporan Hotel <? echo $mrk['marketplace_nama']; ?> (Lama Hari): <? echo $aa; ?> s/d <? echo $bb ?>
		  <hr>
				  <table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="2%">Tanggal</th>
						<? foreach($db->tampilTipekamar() as $tp){ ?>
			
                      <th width=""><? echo $tp['tipekamar_nama']; ?> </th>
						   <? } ?>
						<th> Total</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
					while (strtotime($aa) <= strtotime($bb)) {
						$date=$aa;
								
                            ?> 
                    <tr>
                      <td><? echo date('M-d', strtotime($aa)); ?></td>
						<? foreach($db->tampilTipekamar() as $tp){ ?>
                    
                      <td>  <? $idtipekamar=$tp['tipekamar_id']; ?> <? foreach($db->tampilDetailkamar($idtipekamar, $date, $reg) as $dt){ 
							echo number_format($lamahari=$dt['reservasikamar_lamahari']);
						
							
							} 
									$totlamahari +=$lamahari			  
						 
						  ?>
					  
					  </d>
                
<? } ?>
						  
                      <td><? foreach($db->tampilDetailkamarbydate($date, $reg) as $dd){ }
						 echo number_format($dd['reservasikamar_lamahari']);
							
						  ?></td>
                      </tr>

                    <? $aa = date ("Y-m-d", strtotime("+1 day", strtotime($aa))); }  ?>
				  
                    </tbody>
				<tfoot>
					<tr>
      <td><strong>Total</strong></td>
	<? foreach($db->tampilTipekamar() as $tp){ ?>
      <td><strong>
        <?$idtipekamar=$tp['tipekamar_id']; foreach($db->tampilTotTipekamar($idtipekamar,  $aaa, $bbb, $reg) as $tot){ echo number_format($tot['reservasikamar_lamahari']);  } ?> 
        </strong></td>
	<? } ?>
      <td><strong><? echo number_format($totlamahari); ?></strong></td>
    </tr>
				</tfoot>
                  </table>
	  <script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>
		