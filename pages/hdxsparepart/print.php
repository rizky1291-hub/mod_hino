<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();
		$today=date('Y-m-d');
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];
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
		<strong>	LAPORAN PEMBELIAN SPAREPART <? echo $aa; ?> s/d <? echo $bb; ?> </strong>
		
 <? if($_GET['action'] == '') { ?>

				<? if($kendaraan=="Semua"){ ?>
				</br>
				<strong>KENDARAAN : <? echo $kendaraan; ?></strong>
				</br>
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
                  <th >Grand Total</th>
                  

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataPengeluaransparepart($aa, $bb) as $dsn){
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                      <td><? echo $dsn['id_hdxkendaraan']; ?></td>
                                        <td><?  $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $dsn['namatoko']; ?></td>
                                            
					<td align="left"><?php echo $dsn['hdxpengeluaransparepart_keterangan']; ?></td>
    
                                 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_grandtotal']); ?></td>
                                 
                                 </td>

                           	     

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                           <?
                            }else{ ?>
                            </br>
                            	<strong>KENDARAAN : <? echo $kendaraan; ?></strong>
                            	</br>
                                  <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
                  <th >Grand Total</th>
                  

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                          foreach($db->dataPengeluaransparepart2($aa, $bb, $kendaraan) as $dsn){

                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                      <td><? echo $dsn['id_hdxkendaraan']; ?></td>
                                        <td><?  $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $dsn['namatoko']; ?></td>
                                            
					<td align="left"><?php echo $dsn['hdxpengeluaransparepart_keterangan']; ?></td>
    
                                 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_grandtotal']); ?></td>
                                 

                           	   

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
         <? }?>
<? } elseif($_GET['action'] == 'detailsparepart') { ?>
	<? if($kendaraan=="Semua"){ ?>
				
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
					<th>Nama Produk</th>
					<th>Qty</th>
					<th>Harga</th>
                  <th >Grand Total</th>
                  

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataPengeluaransparepart($aa, $bb) as $dsn){
                               $idpengeluaran=$dsn['hdxpengeluaransparepart_id'];
                           $no++; 
                           
                           
								foreach($db->tampilpengeluaranCountGroup($idpengeluaran, $a, $b) as $d){
									$count=$d['count'];
								}
			echo	$count; ?> 

                                 
                                    <tr class="odd gradeX">
                                <td   ><?php echo $no; ?></td>
                                 <td ><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                 <td ><? echo $dsn['id_hdxkendaraan']; ?></td>
                                        <td ><?  $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $dsn['namatoko']; ?></td>
                                          <td   align="left"><?php echo $dsn['hdxpengeluaransparepart_keterangan']; ?></td>  
					

                                
							
					<td align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['namasparepart']; echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_harga']; echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){  echo number_format($c['hdxpengeluaransparepart_total']); echo "</br>"; }
								
								?> </td>
					
					
					 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_grandtotal']); ?></td>
                    
					
   </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
             
             
  
	          
             
             
                      
                           <?
                            }else{ ?>
                                  <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
					<th>Nama Produk</th>
					<th>Qty</th>
					<th>Harga</th>
                  <th >Grand Total</th>
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                          foreach($db->dataPengeluaransparepart2($aa, $bb, $kendaraan) as $dsn){
 $idpengeluaran=$dsn['hdxpengeluaransparepart_id'];
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                      <td><? echo $dsn['id_hdxkendaraan']; ?></td>
                                        <td><?  $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $dsn['namatoko']; ?></td>
                                            
					<td align="left"><?php echo $dsn['hdxpengeluaransparepart_keterangan']; ?></td>
						<td align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['namasparepart']; echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_harga']; echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){  echo number_format($c['hdxpengeluaransparepart_total']); echo "</br>"; }
								
								?> </td>
    
                                 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_grandtotal']); ?></td>
                               

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                       <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
         <? }?>
<?} ?>
</div>
</section>
</div>
</div>

	
<!-- ./wrapper -->
<!-- Page specific script -->
		<?php 
 

 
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