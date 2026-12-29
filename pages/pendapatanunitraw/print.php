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
  
			$shift=$_GET['shift'];
        ?>
        <?php
// Tanggal awal
$tanggalAwal = new DateTime($_GET['a']);

// Tanggal akhir
$tanggalAkhir = new DateTime($_GET['b']);

// Hitung selisih tahun dan bulan
$selisihBu = $tanggalAwal->diff($tanggalAkhir)->days;
if($selisihBu<=30){ $selisihBu2='1'; }elseif($selisihBu<=61 && $selisihBu>=31){ $selisihBu2='2'; }elseif($selisihBu<=91 && $selisihBu>=62){ $selisihBu2='3'; }elseif($selisihBu<=120 && $selisihBu>=92){ $selisihBu2='4'; }
elseif($selisihBu<=152 && $selisihBu>=121){ $selisihBu2='5'; }elseif($selisihBu<=180 && $selisihBu>=153){ $selisihBu2='6'; }elseif($selisihBu<=210 && $selisihBu>=181){ $selisihBu2='7'; }
elseif($selisihBu<=240 && $selisihBu>=211){ $selisihBu2='8'; }elseif($selisihBu<=270 && $selisihBu>=241){ $selisihBu2='9'; }elseif($selisihBu<=300 && $selisihBu>=271){ echo '10'; }
elseif($selisihBu<=330 && $selisihBu>=301){ $selisihBu2='11'; }elseif($selisihBu<=365 && $selisihBu>=331){ $selisihBu2='12'; }else{ $selisihBu2='0'; }
$selisihBulan= ($selisihBu2)*1000000;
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
<? if($shift=="SM"){ ?>
	
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-12">
		<strong>	LAPORAN PENDAPATAN UNIT <? echo $aa; ?> s/d <? echo $bb; ?> </strong>
					  
  					  
             <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th >NO</th>
                                    <th >No Unit</th>
                  					
                  					<th >Ritase</th>
                  					<th>Pendapatan</th>
                  					<th>Gaji Sopir</th>
                  					<th>Sparepart</th>
                  					<th >Pendapatan Bersih</th>
                 
                                    </tr>
                                </thead>
       <tbody>
                            <?php
                            $i=0;
                            foreach($db->tampilDataKendaraanHdx() as $dsn){
                              
                           $i++;
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td align="left"><? echo $dsn['hdxnama_kendaraan'];  $kendaraan=$dsn['id_hdxkendaraan']; ?></td>
					<td align="center"><?php foreach($db->tampilPendapatanUnit($aa,$bb,$kendaraan, $shift) as $d){ echo number_format($d['hdxritase']); $grandritase +=$d['hdxritase']; } ?></td>
					
					<td align="right">Rp. <?php foreach($db->tampilPendapatanUnit($aa,$bb,$kendaraan, $shift) as $d){ echo number_format($totalbersih =$d['hdxpendapatanbersih']); $grandtotalbersih +=$totalbersih; } ?> </td>
						<td align="right">Rp. <?php foreach($db->tampilPendapatanUnit($aa,$bb,$kendaraan, $shift) as $d){  echo number_format($totalgaji=$d['hdxgaji']-$d['pinjaman']); $grandtotalgaji +=$totalgaji; }  ?> </td>
						<td align="right">Rp. <?   foreach($db->tampilSparepart($aa,$bb, $kendaraan) as $ds){ echo number_format($sparepart=$ds['sparepart']); $grandsparepart +=$sparepart; } ?> </td>
							<td align="right">Rp. <?php foreach($db->tampilPendapatanUnit($aa,$bb,$kendaraan, $shift) as $d){ echo number_format($total =$d['hdxpendapatanbersih']-($d['hdxgaji']-$d['pinjaman'])-$sparepart); $grandtotal +=$total; } ?> </td>
                                        
                                    </tr>
                            <?php } ?>
                                </tbody>
                                <tfoot>
                                    
                                   <tr>
                                       <td></td>
                                       <td><b>TOTAL</b></td>
                                       <td><b> <? echo number_format($grandritase); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotalbersih); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotalgaji); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandsparepart); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotal); ?></b></td>
                                       
                                   </tr> 
                                    <tr>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td align="right"></td>
                                       <td align="right"></td>
                                       <td align="right"><b>BIAYA OPERASIONAL SUPIR</b></td>
                                       <td align="right"><b><? foreach($db->tampilBulanSopir($aa,$bb, $shift) as $bs){   }  ?>
                                           Rp. <?php echo number_format($operasional=$bs['jumlah_baris']*1000000);  ?>
                                           </b></td>
                                      
                                   </tr> 
                                   <tr>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td align="right"></td>
                                       <td align="right"></td>
                                       <td align="right"><b>TOTAL PENDAPATAN UNIT</b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotal-$operasional); ?></b></td>
                                     
                                   </tr> 
                                    
                                </tfoot>
              </table>             


</div>
</section>

<? }elseif($shift=="H"){ ?>
 <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-12">
		<strong>	LAPORAN PENDAPATAN UNIT <? echo $aa; ?> s/d <? echo $bb; ?> </strong>
					  
  	<table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th >NO</th>
                                     
                                    <th >No Unit</th>
                  					
                  					<th >Ritase</th>
                  					<th>Pendapatan</th>
                  					<th>Gaji Sopir</th>
                  					<th>Sparepart</th>
                  					<th >Pendapatan Bersih</th>
                 
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=0;
                            foreach($db->tampilDataKendaraanH() as $dsn){
                              
                           $i++;
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                    
					<td align="left"><? echo $kendaraan=$dsn['nama_kendaraan']; $kendaraan=$dsn['id_kendaraan']; ?></td>
					<td align="center"><?php foreach($db->tampilPendapatanUnitH($aa,$bb,$kendaraan, $shift) as $d){ echo number_format($d['ritase']); $grandritase +=$d['ritase']; } ?></td>
					
					<td align="right">Rp. <?php foreach($db->tampilPendapatanUnitH($aa,$bb,$kendaraan, $shift) as $d){ echo number_format($totalbersih =$d['pendapatanbersih']); $grandtotalbersih +=$totalbersih; } ?> </td> 
						<td align="right">Rp. <?php foreach($db->tampilPendapatanUnitH($aa,$bb,$kendaraan , $shift) as $d){ echo number_format($totalgaji=$d['gaji']); $grandtotalgaji +=$totalgaji; } ?> </td>
						<td align="right">Rp. <?   foreach($db->tampilSparepartH($aa,$bb, $kendaraan) as $ds){ echo number_format($sparepart=$ds['sparepart']); $grandsparepart +=$sparepart; } ?> </td>
							<td align="right">Rp. <?php foreach($db->tampilPendapatanUnitH($aa,$bb,$kendaraan, $shift) as $d){ echo number_format($total =$d['pendapatanbersih']-($d['gaji']-$d['pinjaman'])-$sparepart); $grandtotal +=$total; } ?> </td>
                                  
                
                                     
                                    
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                    
                                       <td><b>TOTAL</b></td>
                                       <td></td>
                                       <td><b> <? echo number_format($grandritase); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotalbersih); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotalgaji); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandsparepart); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotal); ?></b></td>
                                       
                                   </tr> 
                                    
                                </tfoot>
              </table>          

</div>
</section>

		<? } ?>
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