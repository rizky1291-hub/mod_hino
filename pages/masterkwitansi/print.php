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
			LAPORAN MASTER KWITANSI <? echo $aa; ?> s/d <? echo $bb; ?>
					  
   <? if($periode=='semua'){
      ?>  <!-- Periode semua, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ ?>
<table class="table table-striped table-bordered table-hover" width="100%" id="">
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2semua($aa,$bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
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
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart2($aa,$bb) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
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
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>
   
           
      <? }else{?>
          <!-- Periode semua, Kendaraan Pilihan -->
     
         
       <?    ?>
     <table class="table table-striped table-bordered table-hover" width="100%" id="">
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                          <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailPilihan($aa,$bb, $kendaraan) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>

                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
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
                                      <td align="right"><strong>TOTAL</strong></td>
                                  
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                   
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart($aa,$bb, $kendaraan) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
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
                                      <td align="right"><strong>POT. TPA</strong></td>
                                     
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                   
                                      <td align="right"><strong><?php
                              echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                  
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										
		 
		 
		 </tfoot>
                              
              </table>           
           
    <?   }
       
   }else{
        ?>  <!-- Periode pilihan, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ ?>
<table class="table table-striped table-bordered table-hover" width="100%" id="">
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2($periode) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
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
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart22($periode) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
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
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>
   


     <?  }else{ ?>
         <!-- Periode Pilihan, Kendaraan Pilihan -->
      
   <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                          
                                foreach($db->tampilMasterKwitansiDetail($periode, $kendaraan) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['ritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pks']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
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
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong>     <?php
                            foreach($db->tampilSparepart11($periode, $kendaraan) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?><strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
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
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                              echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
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
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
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