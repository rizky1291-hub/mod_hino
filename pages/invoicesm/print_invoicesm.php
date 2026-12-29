<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

$id=$_GET['id'];
foreach($db->viewProfile() as $pr){
			 } 
?>
 <style>
    body {
      -webkit-print-color-adjust: exact;
    }
  </style>
 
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
     <?
 foreach($db->transaksiInvoice($id) as $dsn){ 
      }
      ?>
	     
<table width="100%" border="0">
  <tbody>
    <tr>
      <td width="16%" rowspan="6" style="text-align: center; vertical-align: middle;"><img src="LogoSM.png" width="150" height="100"></td>
      <td width="47%" rowspan="6" style="text-align: center; vertical-align: middle;"><h1 class="page-header"><a style="color: GREEN;"><strong>PT. <? echo $pr['profile_nama']; ?></strong></a></h1>
   
      <? echo $pr['profile_alamat']; ?>
      </br>
      <? echo $pr['profile_notelp']; ?>
      </br>
      <? echo $pr['profile_email']; ?>
      </td>
       <td width="4%" rowspan="6">&nbsp;</td>
      <td width="33%">Sampit, <?  echo date('d F Y', strtotime($dsn['tgl_inv']));   ?></td>
    </tr>
    <tr>
      <td>Kepada Yth.</td>
    </tr>
    <tr>
      <td><?  echo $dsn['pttujuan_inv'];   ?></td>
    </tr>
    <tr>
      <td>UP. <?  echo $dsn['penerima_inv'];   ?></td>
    </tr>
    <tr>
      <td>Di</td>
    </tr>
    <tr>
      <td><?  echo $dsn['lokasitujuan_inv'];   ?></td>
    </tr>
    <tr>
      <td  colspan="5"></td>
    </tr>
    <tr>
      <td style="text-align: center; vertical-align: middle;" colspan="5"><h3><strong><u>INVOICE</u></strong></h3></td>
    </tr>
    <tr>
      <td style="text-align: center; vertical-align: middle;" colspan="5">Nomor : <?  echo $dsn['no_inv'];   ?></td>
    </tr>
  </tbody>
</table>	     
	     

	
      </div>
      <!-- /.col -->
    </div>

  <table border="1" width="100%">
                    <thead>
                    <tr style="border-style: solid">
                     
                      <th  style=" vertical-align: middle; padding: 10px;" width="5%">No</th>
                      <th  style=" vertical-align: middle; padding: 10px;" width="17%">Uraian</th>
                      <th  style=" vertical-align: middle; padding: 10px;" width="17%">Volume</th>
                      <th  style=" vertical-align: middle; padding: 10px;" width="16%">Harga</th>
                      <th  style=" vertical-align: middle; padding: 10px;" width="16%">Jumlah</th>
                    </tr>
                    </thead>
                    <tbody>

      	<?  foreach($db->dataInvDetail($id) as $invDetail){ ?>
                    <tr >
                      <td style="text-align: center; vertical-align: middle; padding: 10px;" ><?  $ng++; echo $ng;  ?></td>
                       <td style="vertical-align: middle; padding: 10px;">Ongkos Angkut CPO : <? echo $invDetail['periodeawal_inv']; ?> s/d <? echo $invDetail['periodeakhir_inv']; ?>
                       </br>
                       Dari PKS : <? echo $invDetail['pks_inv']; ?> ke <? echo $invDetail['tujuan_inv']; ?>
                       </br>
                       No Kontrak :   <? echo $invDetail['nokontrak_inv']; ?>
                       </br>
                       No SIPB : <? echo $invDetail['nosipb_inv']; ?>
                       </td>
                       <td style=" text-align: center; padding: 10px;" ><? echo number_format($invDetail['volume_inv']);  $totalvolume +=$invDetail['volume_inv']; ?> </td>
                      <td style=" text-align: center; padding: 10px;" ><? echo number_format($invDetail['harga_inv']);  ?></td>
                      <td style=" text-align: center; padding: 10px;" ><? echo number_format($invDetail['jumlah_inv']); $totaljumlah +=$invDetail['jumlah_inv']; ?></td>
                    </tr>
	    	<? } ?>
			
					 <tr >
                       <td height="500"></td>
                      <td style=" vertical-align: middle; padding: 10px;" ></td>
                       <td style=" vertical-align: middle; padding: 10px;" ></td>
                       <td ></td>
                       <td ></td>
                    </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                       <td ></td>
                      <td style=" vertical-align: middle; padding: 10px;" ><strong>Total</strong></td>
                       <td style=" vertical-align: middle; padding: 10px;" ><strong><? echo number_format($totalvolume); ?></strong></td>
                       <td ></td>
                       <td ></td>
                    </tr>
                     <tr>
                         <td colspan="3" rowspan="3" style=" vertical-align: middle; padding: 10px;" >Ket : Rekening : <b>PT SURYA MENTAYA JAYA</b>
                         </br>
                         <b>Bank BNI </b>Cab. Sampit 6064641970</td>
                     
                     
                       <td style=" vertical-align: middle; padding: 10px;" ><strong>Jumlah</strong></td>
                      <td style=" vertical-align: middle; padding: 10px;" ><strong>Rp. <? echo number_format($totaljumlah); ?></strong></td>
                    </tr>
                    <tr>
                      
                       <td style=" vertical-align: middle; padding: 10px;" ><strong>PPN <? echo $dsn['ppn_inv'];?>%</strong></td>
                      <td style=" vertical-align: middle; padding: 10px;" ><strong>Rp. <? echo number_format($ppn=($dsn['ppn_inv']/100)*$totaljumlah); ?></strong>
                      	
                      </td>
                    </tr>
                     <tr>
                      
                       <td style=" vertical-align: middle; padding: 10px;" ><strong>Grand Total</strong></td>
                      <td style=" vertical-align: middle; padding: 10px;" ><strong>Rp. <? echo number_format($grandtotal=$totaljumlah+$ppn); ?></strong>
                      	
                      </td>
                    </tr>
                   
                    </tfoot>
                  </table>
    <b>Terbilang : </b><? echo penyebut(ceil($grandtotal)); ?>
<hr>
<table width="100%%" border="0">
  <tbody>
    <tr>
      <td width="31%">&nbsp;</td>
      <td width="37%">&nbsp;</td>
      <td width="32%">PT. SURYA MENTAYA JAYA</td>
    </tr>
    <tr>
      <td height="66">&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Catatan : Pemakaian BBM/Solar Armada<br>
       <b><? echo number_format($dsn['pemakaianbbm_inv']); ?></b> Liter</td>
      <td>&nbsp;</td>
      <td>Direktur</td>
    </tr>
  </tbody>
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
