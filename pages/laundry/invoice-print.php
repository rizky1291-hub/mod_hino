<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

$id=$_GET['num'];
foreach($db->viewProfile() as $pr){
			 } 
?>
 <style>
    body {
      -webkit-print-color-adjust: exact;
    }
  </style>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $pr['profile_nama']; ?> | <? echo $_GET['num']; ?></title>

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
        
	<? include('../topinvoice.php'); ?>	
	<hr>
      </div>
      <!-- /.col -->
    </div>
	  <? foreach($db->tampilLaundry($id) as $ds){
			 } ?>
	  <table width="100%" border="0">
  <tbody>
    <tr>
      <td width="13%" valign="top">Tanggal</td>
      <td width="3%" valign="top">:</td>
      <td width="34%" valign="top"><? echo $ds['translaundry_tanggal']; ?></td>
      <td width="11%" valign="top">No Kamar</td>
      <td width="3%" valign="top">:</td>
      <td width="36%" valign="top"><? echo $ds['translaundry_kamar']; ?></td>
      </tr>
    <tr>
      <td valign="top">No. Invoice</td>
      <td valign="top">:</td>
      <td valign="top"><? echo $ds['translaundry_id']; ?></td>
      <td valign="top">No Telp.</td>
      <td valign="top">:</td>
      <td  valign="top"><? echo $ds['translaundry_telp']; ?></td>
      </tr>
    <tr>
      <td valign="top">Nama</td>
      <td valign="top">:</td>
      <td valign="top"><? echo $ds['translaundry_nama']; ?></td>
      <td valign="top">Email</td>
      <td valign="top">:</td>
		<td valign="top"><? echo $ds['translaundry_email']; ?></td>
      </tr>
  </tbody>
</table>

    <!-- info row -->
    <div class="row invoice-info"><!-- /.col --><!-- /.col --><!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Table row -->
    <div class="row">
      <div class="col-12 table-responsive">
        <table class="table">
          <thead>
          <tr>
            <th style="background-color: #B0C4DE !important;" width="10%"><strong>No</strong></th>
            <th style="background-color: #B0C4DE !important;" width="35%"><strong>Menu</strong></th>
            <th style="background-color: #B0C4DE !important;" width="15%"><strong>Qty</strong></th>
            <th style="background-color: #B0C4DE !important;" width="21%"><strong>Harga</strong></th>
            <th style="background-color: #B0C4DE !important;" width="19%"><strong>Subtotal</strong></th>
          </tr>
          </thead>
          <tbody>
			  <?php
                            foreach($db->tampilLaundrydetail($id) as $dsn){ 
								$no++;
                            ?>
          <tr>
            <td style="background-color: #B0C4DE !important;"><? echo $no; ?></td>
            <td style="background-color: #B0C4DE !important;"><? echo $dsn['menulaundry_nama']; ?> (Selesai Tanggal <? echo date('Y-m-d', strtotime($j.' '.$format, strtotime($ds['translaundry_tanggal'])));
								
								 ?>)</td>
            <td style="background-color: #B0C4DE !important;"><? echo $dsn['translaundrydetail_qty']; ?></td>
            <td style="background-color: #B0C4DE !important;">Rp. <? echo number_format($dpp=((100/($ds['translaundry_ppn']+100))*$dsn['translaundrydetail_harga'])); ?></td>
            <td style="background-color: #B0C4DE !important;">Rp. <? echo number_format($subtotal =$dsn['translaundrydetail_qty']*$dpp);  ?></td>
          </tr style="background-color: #B0C4DE !important;">
			   <? $totalbiaya +=$subtotal; } ?>
		
			  
          </tbody>
        </table>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <div class="row">
      <!-- accepted payments column -->
      <div class="col-6">
        <p class="lead">Terbilang: <? 
			$totalkamar=$totalbiaya+$total;
			$terbilang=$totalkamar-$dsn['deposit'];
			echo terbilang($terbilang); ?></p>
        <table width="100%" border="0">
          <tbody>
            <tr>
              <td width="36%" align="center">Front Officer</td>
              <td width="60%">&nbsp;</td>
              <td width="4%">&nbsp;</td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td height="35" align="center">&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td height="35" align="center">(______________________)</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
          </tbody>
        </table>
        <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">&nbsp;</p>
      </div>
      <!-- /.col -->
      <div class="col-6">
        <p class="lead">&nbsp;</p>

        <div class="table-responsive">
          <table class="table" >
            <tr>
              <th style="background-color: #B0C4DE !important;" width="50%">Subtotal:</th>
              <td style="background-color: #B0C4DE !important;"><strong>Rp. <? echo number_format($totalkamar=$totalbiaya+$total); ?></strong></td>
            </tr>
            <tr>
              <th style="background-color: #B0C4DE !important;"><strong>Diskon
                  <? $ds['translaundry_diskon'];?>
%</strong></th>
              <td style="background-color: #B0C4DE !important;"><strong>Rp. <? echo number_format($disc=(($ds['translaundry_diskon']/100)*$totalbiaya)); ?></strong></td>
            </tr>
            <tr>
              <th style="background-color: #B0C4DE !important;">PPN <? echo $ds['translaundry_ppn']; ?>%:</th>
              <td style="background-color: #B0C4DE !important;"><strong>Rp. <? echo number_format($pp=($ds['translaundry_ppn']/100)*($totalbiaya-$disc)); ?></strong></td>
            </tr>
            <tr>
              <th style="background-color: #B0C4DE !important;">Total:</th>
              <td style="background-color: #B0C4DE !important;"><strong>Rp. <? echo number_format(($totalbiaya-$disc)+$pp); ?></strong></td>
            </tr>
          </table>
        </div>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>
<!-- ./wrapper -->
<!-- Page specific script -->
		<?php 
 
	// FUNGSI TERBILANG OLEH : MALASNGODING.COM
	// WEBSITE : WWW.MALASNGODING.COM
	// AUTHOR : https://www.malasngoding.com/author/admin
 
 
	function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = penyebut($nilai - 10). " Belas";
		} else if ($nilai < 100) {
			$temp = penyebut($nilai/10)." Puluh". penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " Seratus" . penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = penyebut($nilai/100) . " Ratus" . penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " Seribu" . penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = penyebut($nilai/1000) . " Ribu" . penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = penyebut($nilai/1000000) . " Juta" . penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = penyebut($nilai/1000000000) . " Milyar" . penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = penyebut($nilai/1000000000000) . " Trilyun" . penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim(penyebut($nilai));
		} else {
			$hasil = trim(penyebut($nilai));
		}     		
		return $hasil;
	}
 

	?>
<script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>
