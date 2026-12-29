<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();
foreach($db->viewProfile() as $pr){
			 } 
	   $shift=$_GET['shift'];
	   $id=$_GET['id'];
	  
	   
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	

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

  foreach($db->datagaji($shift, $id) as $dsn){
							$nopolisi=	$dsn['nopolisi_gaji'];
							$kode=$dsn['kode_kendaraan_gaji'];
							
							
      	foreach($db->tampildatagajinopol($kode, $aa, $bb, $shift) as $tdgn){ 
      }
       foreach($db->tampilperiode($id) as $tp){ 
      }
      $periodegaji=$tp['periode_gaji'];
       foreach($db->tampilgajidetail($id, $kode) as $tgd){ 
      }
   ?>
   
<table width="100%" border="0">
  <tbody>
    <tr>
      <td colspan="2" align="right"><span style="text-align: center; vertical-align: middle;"><img src="LogoSM.png" width="150" height="100"></span></td>
      <td colspan="3" align="center"><span style="text-align: center; vertical-align: middle;">
        <h3 class="page-header"><a style="color: GREEN;"><strong>PT. <? echo $pr['profile_nama']; ?></strong></a></h3>
        <? echo $pr['profile_alamat']; ?> </br>
        <? echo $pr['profile_notelp']; ?> </br>
      <? echo $pr['profile_email']; ?> </span></td>
      <td width="19%">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="6" align="center"><strong><u>KWITANSI PEMBAYARAN ANGKUTAN CPO</u></strong></td>
    </tr>
    <tr>
      <td width="16%" style="font-size: 13px"><strong>PENANGGUNG JAWAB</strong></td>
      <td colspan="3" style="font-size: 13px"><strong>:</strong></td>
      <td width="15%" style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
    </tr>
    <tr>
      <td style="font-size: 13px"><strong>NOMOR POLISI</strong></td>
      <td colspan="3" style="font-size: 13px"><strong>: <? echo $tdgn['nopolisi_raw']; ?></strong></td>
      <td style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
    </tr>
    <tr>
      <td style="font-size: 13px"><strong>NAMA SOPIR</strong></td>
      <td colspan="3" style="font-size: 13px"><strong>: <? echo $tdgn['namasopir_raw']; ?></strong></td>
      <td style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
    </tr>
    <tr>
      <td style="font-size: 13px"><strong>PERIODE GAJI</strong></td>
      <td colspan="3" style="font-size: 13px"><strong>: <? echo $tp['periode_gaji']; ?></strong></td>
      <td style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
    </tr>
  </tbody>
</table>
	     

	
    </div>
      <!-- /.col -->
    </div>

  <table width="100%" border="1" cellpadding="5" cellspacing="">
                    <thead>
                    <tr style="border-style: solid">
                     
                      <th  style="font-size: 13px" width="5%">No</th>
                      <th  style="font-size: 13px" width="17%">PERIODE KERJA</th>
                      <th  style="font-size: 13px" width="17%">PKS ASAL</th>
                      <th  style="font-size: 13px" width="16%">SITB</th>
                      <th  style="font-size: 13px" width="16%">NAMA TONGKANG</th>
                      <th  style="font-size: 13px" width="16%">JUMLAH RITASE</th>
                      <th  style="font-size: 13px" width="16%">TOTAL TIMBANGAN NETTO</th>
                      <th  style="font-size: 13px" width="16%">HARGA SATUAN</th>
                      <th  style="font-size: 13px" width="16%">PENDAPATAN KOTOR</th>
                      <th  style="font-size: 13px" width="16%">PKS (Liter)</th>
                      <th  style="font-size: 13px" width="16%">TOTAL BBM (RP)</th>
                      <th  style="font-size: 13px" width="16%">PINJAMAN PRIBADI</th>
                      <th  style="font-size: 13px" width="16%">PENDAPATAN BERSIH</th>

                    </tr>
                    </thead>
                    <tbody>

      	<?  $i=1; foreach($db->slipgaji($kode, $aa, $bb, $shift) as $dsn){ ?>
                                                      <tr class="odd gradeX">
                                        <td style="font-size: 13px"><?php echo $i; ?></td>
                                        <td style="font-size: 13px"><?php if($parsial==0){ echo $dsn['periodekerja_raw']; }else{ echo $dsn['periodekerja_raw_parsial']; } ?></td>
								<td style="font-size: 13px"><?php echo $dsn['pksasal_raw']; ?></td>
								<td style="font-size: 13px"><?php if($parsial==0){ echo $dsn['no_sitb_raw']; }else{ echo $dsn['no_sitb_raw_parsial']; } ?></td>
								<td style="font-size: 13px"><?php echo $dsn['namatongkang_raw']; ?></td>
								
							
								<td style="font-size: 13px"><?php echo $dsn['jumlah_ritase']; $totalritase +=$dsn['jumlah_ritase']; ?></td>
								<td style="font-size: 13px"><?php echo number_format($dsn['timbangannetto_raw']); $totaltimbangannetto +=$dsn['timbangannetto_raw']; ?></td>
								<td style="font-size: 13px"><?php echo $dsn['hargasatuan_raw']; ?></td>
								<td style="font-size: 13px"><?php echo number_format($dsn['pendapatankotor_raw']); $totalpendapatankotor +=$dsn['pendapatankotor_raw']; ?></td>
								<td style="font-size: 13px"><?php echo $jumlahpks=$dsn['pks_raw']*$dsn['jumlah_ritase']; $totalpksliter +=$jumlahpks; ?></td>
								<td style="font-size: 13px"><?php echo number_format($totalbbm=$dsn['hargapks_raw']*$jumlahpks); $totaljumlahbbm +=$totalbbm; ?></td>
								<td style="font-size: 13px"><?php echo number_format($dsn['pribadi_raw']); $totalpinjaman +=$dsn['pribadi_raw'];  ?></td>
									<td style="font-size: 13px"><?php echo number_format($totalpendapanbersih=$dsn['pendapatankotor_raw']-$totalbbm-$dsn['pribadi_raw']); $grandtotalpendapanbersih +=$totalpendapanbersih;?></td>
								
						
			
                      </tr>
									
                            <?php 	$i++; ?>
	    	<? } ?>
			
					 
                    </tbody>
                    <tfoot>
                        <?  foreach($db->sumGaji($kode, $aa, $bb, $shift) as $x){ ?>
                     <tr class="odd gradeX">
                                        <td style="font-size: 13px"></td>
                                        <td style="font-size: 13px"></td>
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><strong>TOTAL</strong></td>
								
							
								<td style="font-size: 13px"><strong><?php echo $x['jumlah_ritase']; ?></strong></td>
								<td style="font-size: 13px"><strong><?php echo number_format($x['timbangannetto_raw']); ?></strong></td>
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><strong><?php echo number_format($x['pendapatankotor_raw']); ?></strong></td>
								<td style="font-size: 13px"><strong><?php echo $x['pks_raw']; ?></strong></td>
								<td style="font-size: 13px"><strong><?php echo number_format($tam=$x['hargapks_raw']*$x['pks_raw']); ?></strong></td>
								<td style="font-size: 13px"><strong><?php echo number_format($x['pribadi_raw']); ?></strong></td>
								<td style="font-size: 13px"><strong><?php echo number_format($x['pendapatanbersih_raw']); ?></strong></td>
								
						
			
                      </tr>
                                   <? } ?> <tr class="odd gradeX">
                                        <td colspan="7" rowspan="12" style="font-size: 13px"></td>
                                      <td colspan="2" rowspan="6" style="font-size: 13px"><strong>POTONGAN NOTA S.PART :</strong></td>
							
								<td colspan="2" style="font-size: 13px"><strong>DWI KARYA</strong></td>
								<td style="font-size: 13px"><strong><? echo $tgd['dwikarya']; ?></strong></td>
								<td style="font-size: 13px"><strong>
							    <input type="text" class="form-control"  name="grandtotalpendapanbersih" id="grandtotalpendapanbersih" value="<? echo $grandtotalpendapanbersih; ?>" hidden  >
								</strong></td>
								
                                    </tr> 
                                <tr class="odd gradeX">
                                  <td colspan="2" style="font-size: 13px"><strong>SINAR BERKAH</strong></td>
								<td style="font-size: 13px"><strong><? echo $tgd['sinarberkah']; ?></strong></td>
								<td style="font-size: 13px"></td>
								
                      </tr>     
                                   
                                    <tr class="odd gradeX">
                                      <td colspan="2" style="font-size: 13px"><strong>SINAR PAREWA</strong></td>
								<td style="font-size: 13px"><strong><? echo $tgd['sinarparewa']; ?></strong></td>
								<td style="font-size: 13px"></td>
								
                      </tr>  
                                    <tr class="odd gradeX">
                                      <td colspan="2" style="font-size: 13px"><strong>UD KEMBAR</strong></td>
								<td style="font-size: 13px"><strong><? echo $tgd['udkembar']; ?></strong></td>
								<td style="font-size: 13px"></td>
								
                      </tr>  
                                    <tr class="odd gradeX">
                                      <td colspan="2" style="font-size: 13px"><strong>BERKAT CEMPAGA</strong></td>
								<td style="font-size: 13px"><strong><? echo $tgd['berkatcempaga']; ?></strong></td>
								<td style="font-size: 13px"></td>
								
                      </tr> 
                                    <tr class="odd gradeX">
                                      <td colspan="2" style="font-size: 13px"><strong>TOKO LAIN</strong></td>
								<td style="font-size: 13px"><strong><? echo $tgd['tokolain']; ?></strong></td>
								<td style="font-size: 13px"></td>
								
                      </tr>    
                                    <tr class="odd gradeX">
                                      <td colspan="4" style="font-size: 13px"><strong>TOTAL POTONGAN SPARE PART</strong></td>
							
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><strong><? echo $tgd['tot_potsparepart']; ?></strong></td>
								
                      </tr> 
                          <tr class="odd gradeX">
                                <td colspan="4" style="font-size: 13px"><strong>POT. TPA (KEGIATAN LOADING AKTIF *Rp 10.000)</strong></td>
							
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><strong>
							   <? 
	$grouptpa=0;
	foreach($db->groupTpa($kode, $aa, $bb, $shift) as $gt){
		
		$grouptpa++;
	} 
	if($shift==3){
		$tpa=30000;
	}elseif($shift=='1, 2, NS'){
		$tpa=$grouptpa*10000;
	} echo number_format($tpa); ?> 
								</strong></td>
								
                      </tr> 
						
                         <tr class="odd gradeX">
                                <td colspan="2" style="font-size: 13px"><strong>PINJAMAN DIKANTOR</strong></td>
						    	<td colspan="2" style="font-size: 13px"><strong>(Angsuran ke <? echo (int)$tgd['pinj_angsuran']; ?>)</strong></td>
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><? echo (int)$tgd['pinjaman_dikantor']; ?></td>
								
                      </tr> 
                                    <tr class="odd gradeX">
                                      <td colspan="2" style="font-size: 13px"><strong>CLAIM CPO</strong></td>
						    	<td colspan="2" style="font-size: 13px"><strong>(Angsuran ke <? echo (int)$tgd['claim_angsuran']; ?>)</strong></td>
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><? echo (int)$tgd['claim_cpo']; ?></td>
								
                                    </tr> 
                <tr class="odd gradeX">
                                <td colspan="4" style="font-size: 13px"><strong>SEWA TANKI </strong></td>
							
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><? echo (int)$tgd['sewa_tanki']; ?></td>
								
                      </tr> 
                <tr class="odd gradeX">
                                <td colspan="4" style="font-size: 13px"><strong> PENDAPATAN BERSIH</strong></td>
							
								<td style="font-size: 13px"></td>
								<td style="font-size: 13px"><strong><? echo number_format($grandtotal=$tgd['grandtotal_pendapatanbersih']); ?></strong></td>
								
                      </tr>
                <tr class="odd gradeX">
                  <td colspan="13" style="font-size: 13px"><b>Terbilang : </b><? echo penyebut(ceil($grandtotal)); ?></td>
                  </tr> 
                   
                   
                    </tfoot>
  </table>
  <hr>
<table width="100%%" border="0">
  <tbody>
    <tr>
      <td width="31%" style="font-size: 13px">&nbsp;</td>
      <td width="37%" style="font-size: 13px">&nbsp;</td>
      <td width="32%" style="font-size: 13px">PT. SURYA MENTAYA JAYA</td>
    </tr>
    <tr>
      <td height="66" style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
    </tr>
    <tr>
      <td style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">&nbsp;</td>
      <td style="font-size: 13px">Bag. Keuangan</td>
    </tr>
  </tbody>
</table>


<p style="page-break-before: always">

<? }?>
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
