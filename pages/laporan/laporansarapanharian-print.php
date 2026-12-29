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
		  Laporan Sarapan Tanggal : <? echo $a; ?>
		  <hr>
<table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="4%">No</th>
                      <th width="60%">No kamar</th>
                      <th width="36%">Jumlah</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
					foreach($db->estimasiSarapan($aa) as $d){ 
								$no++;
                            ?> 
                    <tr>
                      <td><? echo $no; ?></td>
                      <td><? echo $d['reservasibiaya_nokamar']; ?></td>
                      <td><? echo $qty=$d['reservasibiaya_qty']; ?></td>
                      </tr>

                    <? $qtysarapan +=$qty; }  ?>
						                    <tr>
                      <td>&nbsp;</td>
                      <td align="right"><strong>Estimasi Sarapan</strong></td>
                      <td><strong><? echo $qtysarapan; ?></strong></td>
                    </tr>
                    </tbody>
                  </table>
<script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>