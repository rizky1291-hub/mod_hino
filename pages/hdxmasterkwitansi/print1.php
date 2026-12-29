<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();
 	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];
	 $periode=$_GET['periode'];
	foreach($db->cekPeriodekerja($periode) as $p) { }
 $sitb=$p['no_sitb'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $kendaraan; ?> | <? echo $periode; ?></title>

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
		<b>	LAPORAN MASTER KWITANSI </b>
<table width="100%" class="table table-striped table-bordered table-hover" id="example5">
    <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="">
                                <thead>
                                    <tr>
                                       
                   <th >No</th>
			<th >SITB</th>
                  	<th >Periode Kerja</th>
                  <th>Pendapatan Kotor</th>
                  <th >Total BBM</th>
        
                  <th >BBM Tunai</th>
                  <th >Pribadi</th>
                  <th>Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;

                            foreach($db->tampilMasterKwitansiSitbFilter($aa, $bb, $periode) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        
                                        <td><?php echo $i; ?></td>
	                        <td><a href="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&num=Semua&periode=<? echo $dsn['idsitb']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['no_sitb']; ?></a></td>
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo number_format($dsn['totalpendapatankotor']); ?></td>
					          <td ><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td><?php echo number_format($dsn['totalbbmtunai']); ?></td>
                                      <td><?php echo number_format($dsn['totalpribadi']); ?></td>

                                      <td align="right"><?php echo number_format($dsn['totalpendapatanbersih']); $total +=$dsn['totalpendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
                                <tfoot>
                                    <tr class="odd gradeX">
                                     
                                     <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>


</div>
</section>
</div>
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