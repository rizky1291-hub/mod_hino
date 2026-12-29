<?php

include("proses.php");
$db=new proses();


?>
	<?php
        //====================== Form Edit Bahan =============================================

        if($_GET['action'] == 'SM') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
            	$kendaraan=$_GET['num'];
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
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Pendapatan Unit SM</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?f=pendapatanunitraw&p=pendapatanunit&action=SM&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
			<input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>" hidden>
	  </div>
	  
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
						  </div>
    </form>
					  </div>	
					  
                <table width="100%" class="table table-striped table-bordered table-hover" id="example5">
                                <thead>
                                    <tr>
                                        <th >NO</th>
                                    <th >No Unit</th>
                  					
                  					<th >Ritase</th>
                  					<th>Pendapatan</th>
                  					<th>Gaji Sopir</th>
                  					<th>Sparepart</th>
                  					<th >Pendapatan Bersih</th>
                  <th >Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=0;
                            foreach($db->tampilDataKendaraanHdx($shift) as $dsn){
                              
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
                                        <td align="center">
                                           
								 
               <a href="index.php?f=detailraw&p=kwitansiraw&action=cpo&periode=semua&shift=<? echo $shift; ?>&n=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Detail</a>
                                      </td>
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
                                       <td></td>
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
                                       <td></td>
                                   </tr> 
                                   <tr>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td align="right"></td>
                                       <td align="right"></td>
                                       <td align="right"><b>TOTAL PENDAPATAN UNIT</b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotal-$operasional); ?></b></td>
                                       <td></td>
                                   </tr> 
                                    
                                </tfoot>
              </table>             
            </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>

<!-- Main row --><!-- /.row (main row) -->

		<?php
        //====================== Form Edit Bahan =============================================

		}  if($_GET['action'] == 'H') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
            	$kendaraan=$_GET['num'];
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
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Pendapatan Unit HINO</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?f=pendapatanunitraw&p=pendapatanunit&action=H&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
			<input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>" hidden>
	  </div>
	  
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERH" id="PROSESFILTERH">Cek</button>
							 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
						  </div>
    </form>
					  </div>	
					  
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
                  <th >Action</th>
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
                                        <td align="center">
                                           
								 
               <a href="index.php?f=detailraw&p=kwitansiraw&action=cpo&periode=semua&shift=<? echo $shift; ?>&n=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb;?>" class="btn btn-primary">Detail</a>
                
                                     
                                    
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
            <!-- /.box-body -->
      </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>

<!-- Main row --><!-- /.row (main row) -->

<?  
}if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
				$kendaraan = $_POST['kendaraan'];
			$shift = $_POST['shift'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=pendapatanunitraw&p=pendapatanunit&action=SM&shift=<? echo $shift; ?>&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>


			<?  
}if(isset($_POST['PROSESFILTERH'])) {
			$sortir = $_POST['sortir2'];
				$kendaraan = $_POST['kendaraan'];
			$shift = $_POST['shift'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=pendapatanunitraw&p=pendapatanunit&action=H&shift=<? echo $shift; ?>&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

<?php 
} ?>


<script type="text/javascript">




        $(document).ready(function() {
            $('.kendaraan').select2();
        });
        </script>
<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/pendapatanunitraw/print.php?shift=<? echo $shift; ?>&num=&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>