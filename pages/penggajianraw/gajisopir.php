<?php

include("prosesgaji.php");
$db=new proses();

?>
		
	<?php
        //====================== Form Edit Bahan =============================================

        if($_GET['action'] == 'H') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
$shift=$_GET['action'];
            
        ?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Gaji Sopir Hino</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?f=penggajianraw&p=gajisopir&action=H&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
			<input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>" hidden >
	  </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							 
						  </div>
    </form>
					  </div>	  
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th >No</th>
				<th >Nama Sopir</th>
			<th >No Plat</th>
                  					
                  					<th>Ritase</th>
                  					<th >Gaji</th>
                  					<th >Perawatan Truk</th>
                  					<th >Operasional</th>
                  					<th >Total Gaji</th>
                  					
                  <th >Action</th>
                                    </tr>
                                </thead>
                  
                                     <tbody>
                            <?php
                            $i=0;

                            foreach($db->tampilSopirGajiH($aa,$bb, $shift) as $dsn){
                              
                           $i++;
                            ?>       
                                
                                 
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td align="left"><?php echo $namasopir=$dsn['namasopir_raw']; ?></td>
								<td align="left"><?php echo $dsn['nopolisi_raw']; ?></td>
					<td align="center"><?php echo $ritase=$dsn['ritase']; ?></td>
					<td align="center"><?php echo number_format($dsn['gaji']); ?>  </td>
					<td align="center"><?php echo number_format($perawatan=500000); ?>  </td>
					<td align="center"><?php echo number_format($operasional=500000); ?>  </td>
					<td align="center"><?php echo number_format($total=$dsn['gaji']+$perawatan+$operasional); $grandtotal +=$total; ?>  </td>
                                        <td align="center">
                                           
								 
               <a href="index.php?f=detailraw&p=kwitansiraw&action=cposopir&periode=semua&shift=<? echo $shift; ?>&num=<?php echo $namasopir; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Detail</a>
                
                                     
                                    
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                                <tr>
                                <td></td>
			<td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td><strong>TOTAL</strong></td>
                                <td><strong><? echo number_format($grandtotal); ?></strong></td>
                                <td></td>
                                </tr>
                                <tfoot>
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



 


</section>



   <?   }elseif($_GET['action'] == 'SM') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
           $shift=$_GET['action'];
          
        ?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Gaji Sopir SM</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
   <?php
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
<form id="prosesfilter" action="index.php?f=penggajianraw&p=gajisopir&action=<? echo $shift ; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
			 <input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>" hidden>
	  </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERSM" id="PROSESFILTERSM">Cek</button>
							 
						  </div>
    </form>
					  </div>	  
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th >NO</th>
                                    <th >Nama Sopir</th>
                  					<th >Plat No</th>
                  					<th>Ritase</th>
                  					
                  					<th>Gaji</th>
                  					<th >Pinjaman</th>
                  					<th >Gaji Tambahan</th>
                  					<th>Gaji Akhir</th>
                  <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=0;
			$pengali=1000;
                            foreach($db->tampilGajiSopirSM($aa,$bb, $shift) as $dsn){
                              
                           $i++;
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td align="left"><? echo $namasopir=$dsn['namasopir_raw']; ?></td>
								<td align="left"><? echo $dsn['nopolisi_raw']; ?></td>
					<td align="center"><?php echo $ritase=$dsn['hdxritase']; $totritase +=$ritase; ?></td>
					
					<td align="right">Rp. <?php echo number_format($total =$dsn['gajihdx']); $grandtotal +=$total; ?> </td>
					<td align="right">Rp. <?php echo number_format($totalpinjaman =$dsn['pinjaman']); $grandtotalpinjaman +=$totalpinjaman; ?> </td>
						<td align="right"> <? foreach($db->tampilBulanSopir($aa,$bb, $namasopir, $shift) as $bs){    } if($ritase>=5){ $tambahan=1000000; }else{ $tambahan=1000000;}  ?>
						Rp. <?php echo number_format($selisih=$bs['jumlah_baris']*$tambahan); $grandtotalselisih +=$selisih; ?> </td>
						<td align="right">Rp. <?php echo number_format($dsn['gajihdx']-$dsn['pinjaman']+$selisih); ?> </td>
                                        <td align="center">
                                           
								 
               <a href="index.php?f=detailraw&p=kwitansiraw&action=cposopir&periode=semua&shift=<? echo $shift;?>&num=<?php echo $namasopir; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Detail</a>
                 
               
                                     
                                    
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                       <td></td>
			<td></td>
                                       <td><b>TOTAL</b></td>
                                       <td><b><? echo number_format($totritase); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotal); ?></b></td>
                                        <td align="right"><b>Rp. <? echo number_format($grandtotalpinjaman); ?></b></td>
                                         <td align="right"><b>Rp. <? echo number_format($grandtotalselisih); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format(($grandtotal-$grandtotalpinjaman)+$grandtotalselisih); ?></b></td>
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



 


</section>
			
	<?php
 

        }elseif($_GET['action'] == 'gajiSopirdetailH') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
		$namasopir=$_GET['num'];
            
        ?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Detail Gaji Sopir</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?f=penggajianraw&p=gajisopir&action=gajiSopirdetailH&num=<? echo $namasopir; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
 </div>
 	
	  
						  <div class="col-sm-2">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER2H" id="PROSESFILTER2H">Cek</button>
							 
						  </div>

    </form>
					  </div>	  
				
                <table class="table table-striped table-bordered table-hover" id="" width="100%">
                                <thead>
                                    <tr>
                                        <th width="4%">No</th>
<th width="9%">Periode Kerja</th>
                  					<th width="6%">Pks Asal</th>
                  					<th width="9%">Tujuan</th>
                  					<th width="9%">Nama Tongkang</th>
                  					<th width="9%">Nama Sopir</th>
                  					<th width="9%">No Polisi</th>
                  					<th width="9%">Ritasi</th>
                  					<th width="9%">Harga Satuan</th>
                  					<th width="13%">Potongan Pinjaman</th>
                  <th width="14%">Pendapatan Bersih</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
		$i=1;
                            foreach($db->tampilSopirGajiDetail($aa, $bb, $namasopir) as $dsn){
								
                            ?>               
                                    <tr class="odd gradeX">
                    <td><?php echo $i; $i++; ?></td>
					<td align="left"><?php echo $dsn['periodekerja']; ?></td>
					<td align="left"><?php echo $dsn['pksasal']; ?></td>
					<td align="left"><?php echo $dsn['tujuan']; ?></td>
					<td align="left"><?php echo $dsn['namatongkang']; ?></td>
					<td align="left"><?php echo $namasopir; ?></td>
					<td align="center"><?php echo $dsn['nopolisi']; ?></td>
					<td align="center"><?php echo $dsn['ritase']; ?></td>
					<td align="right"><?php echo $dsn['timbangannetto']; ?></td>
					<td align="right"><?php echo number_format($dsn['pribadi']); ?></td>
                    <td align="right"><?php echo number_format($total=($dsn['ritase']*270000)-$dsn['pribadi']); $grandtotal +=$total; ?></td>
                                    </tr>
                                    
                            <?php } ?>
                                </tbody>
					<tfoot>
												<tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td colspan="2" align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandtotal); ?></strong></td>
                      </tr>
						<tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                          <td colspan="2" align="right"><strong>BIAYA PERAWATAN TRUK</strong></td>
                                      <td align="right"><strong><? if($grandtotal==0){ echo $perawatan='0'; }else{ echo number_format($perawatan='500000'); } ?></strong></td>
                      </tr>
					<tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td colspan="2" align="right"><strong>TAMBAHAN OPERASIONAL</strong></td>
                                      <td align="right"><strong><? if($grandtotal==0){ echo $operasional='0'; }else{ echo number_format($operasional='500000'); }  ?></strong></td>
                      </tr>
					<tr class="odd gradeX">
					  <td>&nbsp;</td>
					  <td align="left">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td align="center">&nbsp;</td>
					  <td colspan="2" align="right"><strong>SISA PENDAPATAN</strong></td>
					  <td align="right"><strong><? echo number_format($grandtotal+$perawatan+$operasional); ?></strong></td>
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



 


</section>


    <?php 
  
		
//========================= Proses Add Bahan ================================
		}if(isset($_POST['SAVE_SOPIR'])) {
			
	
			$nama_sopir = addslashes($_POST['nama_sopir']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $kendaraan = $_POST['kendaraan'];
			$createdate = date('Y-m-d H:i:s');
				$dataSopir = array(
				
					':nama_sopir'=>$nama_sopir, 
					':contact'=>$contact,
					':address'=>$address, 
					':kendaraan'=>$kendaraan,
					':createdate'=>$createdate
					);
                     $save = $db->saveSopir($dataSopir);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hino&di=dhino&f=sopir&p=sopir&num=';</script><?php 
		}if(isset($_POST['SAVE_NAMAALIAS'])) {
			
	
			$namaalias = addslashes($_POST['namaalias']);
			$idsopir = $_POST['idsopir'];
			
				$dataAlias = array(
				
					':namaalias'=>$namaalias, 
					':idsopir'=>$idsopir
					
					);
                     $save = $db->saveAlias($dataAlias);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hino&di=dhino&f=sopir&p=sopir&num=';</script><?php 
		}elseif(isset($_POST['SAVE_SOPIR2'])) {
			
			$idsopir = $_POST['idsopir'];
			$nama_sopir = addslashes($_POST['nama_sopir']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $kendaraan = $_POST['kendaraan'];
			$createdate = date('Y-m-d H:i:s');
				$dataSopir = array(
					':idsopir'=>$idsopir , 
					':nama_sopir'=>$nama_sopir, 
					':contact'=>$contact,
					':address'=>$address, 
					':kendaraan'=>$kendaraan,
					':createdate'=>$createdate
					);
                     $save = $db->saveSopir($dataSopir);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&action=';</script><?php 
			
                
                //========================= Proses Edit customer ================================
		}elseif(isset($_POST['UPDATE_SOPIR'])) {
			
			$idsopir = $_POST['idsopir'];
			$nama_sopir = $_POST['nama_sopir'];
			$contact = $_POST['contact'];
			$address = $_POST['address'];
	    	$kendaraan = $_POST['kendaraan'];

				$dataSopirr = array(
				
					':idsopir'=>$idsopir , 
					':nama_sopir'=>$nama_sopir, 
					':contact'=>$contact,
					':address'=>$address, 
					':kendaraan'=>$kendaraan

					);
                     $save = $db->updateSopir($dataSopirr);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hino&di=dhino&f=sopir&p=sopir'</script>
<?php 
}if(isset($_POST['PROSESFILTER'])) {
			$shift=$_POST['shift'];
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

<script>document.location.href='index.php?f=penggajianraw&p=gajisopir&action=<? echo $shift; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
	<?		}if(isset($_POST['PROSESFILTERSM'])) {
			$shift=$_POST['shift'];
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

<script>document.location.href='index.php?f=penggajianraw&p=gajisopir&action=<? echo $shift; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

<?php 
}if(isset($_POST['PROSESFILTER2'])) {
			$sortir = $_POST['sortir2'];
			$sopir = $_POST['sopir'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=sopir&p=sopir&action=gajiSopirdetail&num=<? echo $sopir; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? } ?>



	 <script>
   function hapus(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?i=hino&di=dhino&f=sopir&p=delete',
	                data: {id : id},
	                type: 'POST',
	                success : function(data){
	                    $( "#dialog-confirm" ).dialog( "close" );
	                    location.reload();                 
	                }
	            });
			},
			No: function() {
				$( this ).dialog( "close" );
				}
			}
		});
    }
	 </script>

        <!-- wajib jquery  -->
       <script src="plugins/jQuery/jquery-3.5.1.slim.min.js"></script>
       
        <script>
            $(document).ready(function () {
                $("#tempat_lahir").select2({
                    theme: 'bootstrap4',
                    placeholder: "Please Select"
                });

            });
        </script>