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
    $periode=preg_replace("/semua,/","", $_GET['periode']);
   
	foreach($db->cekPeriodekerja($periode) as $p) { }
 $sitb=$p['no_sitb'];

 
    
 // Tanggal awal
$tanggalAwal = new DateTime($_GET['a']);

// Tanggal akhir
$tanggalAkhir = new DateTime($_GET['b']);

// Hitung selisih tahun dan bulan
$selisihBu = $tanggalAwal->diff($tanggalAkhir)->days;
if($selisihBu<=30){ $selisihBu2='1'; }elseif($selisihBu<=61 && $selisihBu>=31){ $selisihBu2='2'; }elseif($selisihBu<=91 && $selisihBu>=62){ $selisihBu2='3'; }elseif($selisihBu<=120 && $selisihBu>=92){ $selisihBu2='4'; }
elseif($selisihBu<=152 && $selisihBu>=121){ $selisihBu2='5'; }elseif($selisihBu<=181 && $selisihBu>=153){ $selisihBu2='6'; }elseif($selisihBu<=210 && $selisihBu>=182){ $selisihBu2='7'; }
elseif($selisihBu<=240 && $selisihBu>=211){ $selisihBu2='8'; }elseif($selisihBu<=270 && $selisihBu>=241){ $selisihBu2='9'; }elseif($selisihBu<=300 && $selisihBu>=271){ echo '10'; }
elseif($selisihBu<=330 && $selisihBu>=301){ $selisihBu2='11'; }elseif($selisihBu<=365 && $selisihBu>=331){ $selisihBu2='12'; }else{ $selisihBu2='0'; }
$selisihBulan= $selisihBu2;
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
		<strong>	LAPORAN MASTER KWITANSI <? echo $aa; ?> s/d <? echo $bb; ?> </strong>
					  
  					  
   <? if($periode=='semua'){
      ?>  <!-- Periode semua, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ ?>
       <?
       $jml=0;
       foreach($db->tampilJumlahSupir($aa,$bb) as $js){
           $jml++;
       } 
       ?>
       
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pendapatan</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2semua($aa,$bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                     <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['jumlahritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?   foreach($db->tampilSparepart2($aa,$bb) as $ds){ echo number_format($sparepart=$ds['sparepart']); } ?></strong></td>
                                    </tr>
                                     <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>TOTAL PINJAMAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($grandpribadi); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI TAMBAHAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($tambahan=($selisihBulan*1000000)*$jml); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>SISA GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($grandgaji=($gaji-$grandpribadi)+$tambahan); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      
                                       <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   
           
      <? }else{?>
          <!-- Periode semua, Kendaraan Pilihan -->
     
         
       <?    ?> </br>
       <strong>KENDARAAN : <? echo $kendaraan; ?></strong>
       </br>
     <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                    <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                          <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailPilihan($aa,$bb, $kendaraan) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo $dsn['hdxhargasatuan']; 
                                      $gaji +=($dsn['hdxhargasatuan']*$dsn['jumlahritase'])*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
            </tbody>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
            </tr>
                                     <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?   foreach($db->tampilSparepart($aa,$bb, $kendaraan) as $ds){ echo number_format($sparepart=$ds['sparepart']); } ?></strong></td>
                                    </tr>
                                   
                                     <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji); ?> </strong></td>
                                    </tr>
                                    
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>TOTAL PINJAMAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($grandpribadi); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI TAMBAHAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($tambahan=$selisihBulan*1000000); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       <td align="right">&nbsp;</td>
                                      <td align="right"><strong>SISA GAJI SOPIR</strong></td>
                                      
                                      <td align="right"><strong><?php
                               echo number_format($grandgaji=($gaji-$grandpribadi)+$tambahan);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                       <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>           
           
    <?   }
       
   }else{
        ?>  <!-- Periode pilihan, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ 

       ?>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                  <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2($periode) as $dsn){
								
                            
                            ?>               
                                     <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['jumlahritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                     <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right"></td>
                                      <td align="right"><?php $perawal=$dsn['periodekerja_awal'];  $perakhir=$dsn['periodekerja_akhir']; ?></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart22($periode) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                          echo number_format($grandgaji=$gaji-$grandpribadi);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   


     <?  }else{ ?>
         <!-- Periode Pilihan, Kendaraan Pilihan -->
      
   <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                          
                                foreach($db->tampilMasterKwitansiDetail($periode, $kendaraan) as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            <td><?php echo $dsn['hdxno_sitb']; ?></td>
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['hdxritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxtimbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['hdxritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpendapatankotor']);$grandpendapatankotor +=$dsn['hdxpendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpks']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxgrandtotalbbm']); $grandtotalbbm +=$dsn['hdxgrandtotalbbm'];  ?></td>
                                       <td align="center"><?php echo number_format($dsn['hdxpribadi']); $grandpribadi +=$dsn['hdxpribadi']; ?></td>
                                      <td align="right"><?php echo number_format($dsn['hdxpendapatanbersih']); $total +=$dsn['hdxpendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php $perawal=$dsn['periodekerja_awal']; $perakhir=$dsn['periodekerja_akhir']; ?><?php
                            foreach($db->tampilSparepart11($periode, $kendaraan) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                   
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                               echo number_format($grandgaji=$gaji-$grandpribadi);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>     
        
  <?      
       }
   }
   
  ?>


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