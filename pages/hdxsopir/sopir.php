<?php

include("proses.php");
$db=new proses();

?>


    <?php 
   
    if($_GET['action'] == '') { 	
    ?>

<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Sopir</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                  <a href="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=formAddSopir" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example3" width="100%">
                                <thead>
                                    <tr>
                                        <th width="14%">Id Sopir</th>
<th width="16%">Nama Sopir</th>
                  					<th width="20%">Contact</th>
                  <th>Alamat Sopir</th>
                  <th width="13%">Kendaraan</th>
                  <th width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilSopirdata() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['hdxnama_sopir']; ?></td>
					
					<td><?php echo $dsn['hdxcontact_sopir']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['hdxalamat_sopir']; ?></td>

                                      <td align="center"><?php $kendaraan=$dsn['hdxkendaraan_sopir']; foreach($db->dataKendaraan2($kendaraan) as $d){ echo $d['hdxnama_kendaraan']; }  ?></td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=formAddSopir&num=<?php echo $dsn['id_hdxsopir']; ?>" class="btn btn-primary">Edit</a>
                <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_hdxsopir']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a>
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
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
    //=================================== Form Add Karyawan ==================================
    }elseif($_GET['action'] == 'formAddSopir') {
$num=$_GET['num'];
$u=$_GET['u'];
$m=$_GET['m'];

                            foreach($db->tampilSopirDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA SOPIR</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatamu" action="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=formAddSopir&num=<? echo $num; ?>" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama Sopir</label>
									<div class="col-sm-6">
		                          <input type="text" id="nama_sopir" class="form-control" name="nama_sopir"  value="<? echo $dsn['hdxnama_sopir']; ?><? echo $u; ?>" />
		                          <input type="text" id="idsopir" class="form-control input-sm  validate[required]" name="idsopir" value="<?php echo $num; ?>" readonly  hidden="true" />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Telepon</label>
									<div class="col-sm-6">
		                        	<input type="number" id="contact" class="form-control" name="contact" value="<? echo $dsn['hdxcontact_sopir']; ?>" />
		                        </div>
								</div>
				   
			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Alamat</label>
									<div class="col-sm-6">
			                        	<textarea id="address" class="form-control validate[required]" name="address" rows="6"><? echo $dsn['hdxalamat_sopir']; ?></textarea>
                        	  </div>
								</div>
							
								<div class="form-group row">
		                            <label class="col-sm-4 control-label">Kendaraan</label>
		                            	<div class="col-sm-6">
                                            <select id="kendaraan" class="form-control input-sm  validate[required]" name="kendaraan" style="width:50%">
                                                <option value="">--Select--</option>
                                                <?php foreach($db->dataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['id_hdxkendaraan']; ?>" <? if($kt['id_hdxkendaraan']==$dsn['hdxkendaraan_sopir'] or $kt['hdxnama_kendaraan']==$m){ ?>selected <? }else{ }?>><?php echo $kt['hdxnama_kendaraan']; ?></option>
                                                <?php } ?>
                                            </select>
                                            </div>
		                        </div>
              
				   
               
				  

				   
				  
				  
				  
				  
              </div>

              <div class="col-md-6">
				 
                
			 
                 Nama Alias <input type="text" value="" id="namaalias" class="input-block-level validate[required]" name="namaalias" style="width:50%" placeholder="Nama Alias" />
                  <input type="text" value="<? echo $num; ?>" id="idsopir" class="input-block-level validate[required]" name="idsopir" hidden="" />
                
     <input type="submit" class="btn btn-primary" name="SAVE_NAMAALIAS" value="Save" />
                       
                 
					  	  
				
                <table class="table table-striped table-bordered table-hover" id="" width="100%">
                                <thead>
                                    <tr>
                                        <th width="4%">No</th>
                                    <th width="9%">Nama Alias</th>
                                    <th width="14%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
		$ii=1;
                            foreach($db->tampilNamaalias($num) as $n){
								
                            ?>               
                                    <tr class="odd gradeX">
                    <td><?php echo $ii; $ii++; ?></td>
					<td align="left"><?php echo $n['hdxnama_alias']; ?></td>
                    <td align="right"></td>
                                    </tr>
                                    
                            <?php } ?>
                                </tbody>
				
              </table>             	 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<?php if($num==NULL){ ?>
<? if($u==""){ ?><input type="submit" class="btn btn-primary" name="SAVE_SOPIR" value="Simpan" /> 
 <? }else{ ?> <input type="submit" class="btn btn-primary" name="SAVE_SOPIR2" value="Simpan" /> 
<? } ?>
<? }else{ ?>
<input type="submit" class="btn btn-primary" name="UPDATE_SOPIR" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
		
		
		
  
			
</section>			
	<?php
        //====================== Form Edit Bahan =============================================

        }elseif($_GET['action'] == 'gajiSopir') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
           
          
        ?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Sopir</h3>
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
<form id="prosesfilter" action="index.php?i=hdx&f=hdxsopir&p=sopir&action=gajiSopir&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
	  </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							 
						  </div>
    </form>
					  </div>	  
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th >NO</th>
                                    <th >Nama Sopir</th>
                  					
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
                            foreach($db->tampilGajiSopir($aa,$bb) as $dsn){
                              
                           $i++;
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td align="left"><? echo $namasopir=$dsn['hdxnamasopir']; ?></td>
					<td align="center"><?php echo $ritase=$dsn['hdxritase']; $totritase +=$ritase; ?></td>
					
					<td align="right">Rp. <?php echo number_format($total =$dsn['gajihdx']); $grandtotal +=$total; ?> </td>
					<td align="right">Rp. <?php echo number_format($totalpinjaman =$dsn['pinjaman']); $grandtotalpinjaman +=$totalpinjaman; ?> </td>
						<td align="right"> <? foreach($db->tampilBulanSopir($aa,$bb, $namasopir) as $bs){   }  ?>
						Rp. <?php echo number_format($selisih=$bs['jumlah_baris']*1000000); $grandtotalselisih +=$selisih; ?> </td>
						<td align="right">Rp. <?php echo number_format($dsn['gajihdx']-$dsn['pinjaman']+$selisih); ?> </td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=gajiSopirdetail&num=<?php echo $dsn['hdxnamasopir']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Detail</a>
                 
               
                                     
                                    
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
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
        //====================== Form Edit Bahan =============================================

        }elseif($_GET['action'] == 'gajiSopirdetail') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
		$namasopir=$_GET['num'];
            
        ?>
         <?php
// Tanggal awal
$tanggalAwal = new DateTime($_GET['a']);

// Tanggal akhir
$tanggalAkhir = new DateTime($_GET['b']);

// Hitung selisih tahun dan bulan
$selisihBu = $tanggalAwal->diff($tanggalAkhir)->m;
$selisihBulan= $selisihBu+1;
?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Detail Gaji Sopir</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=gajiSopirdetail&num=<? echo $namasopir; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
 </div>
 	<div class="col-sm-3">
  <select id="sopir" class="form-control input-sm  validate[required]" name="sopir" style="width:50%">
                                                <?php foreach($db->tampilSopir($aa,$bb) as $kt) { ?>
                                                        <option value="<?php echo $kt['hdxnama_sopir']; ?>" <? if($namasopir==$kt['hdxnama_sopir']){ ?> selected <? }else{} ?>><?php echo $kt['hdxnama_sopir']; ?></option>
                                                <?php } ?>
        </select>
                                            
	  </div>
	  
						  <div class="col-sm-2">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER2" id="PROSESFILTER2">Cek</button>
							 
						  </div>

    </form>
					  </div>	  
				
                <table class="table table-striped table-bordered table-hover" id="" width="100%">
                                <thead>
                                    <tr>
                                        <th >No</th>
                                        <th >Nama Sopir</th>
                                        <th >No Polisi</th>
                                         <th >SITB</th>
<th >Periode Kerja</th>
                  					<th >Pks Asal</th>
                  					<th >Tujuan</th>
                  					<th>Nama Tongkang</th>
                  					
                  					
                  					<th >Ritasi</th>
                  					<th>Harga Satuan</th>
                  				
                  <th >Gaji</th>
                  <th >Pinjaman</th>
                  <th >Sisa Gaji</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
		$i=1;
                            foreach($db->tampilSopirGajiDetail($aa, $bb, $namasopir) as $dsn){
								
                            ?>               
                                    <tr class="odd gradeX">
                    <td><?php echo $i; $i++; ?></td>
                    <td align="left"><?php echo $namasopir; ?></td>
                    <td align="center"><?php echo $dsn['hdxnopolisi']; ?></td>
                    <td><?php echo $dsn['hdxno_sitb']; ?></td>
					<td align="left"><?php echo $dsn['hdxperiodekerja']; ?></td>
					<td align="left"><?php echo $dsn['hdxpksasal']; ?></td>
					<td align="left"><?php echo $dsn['hdxtujuan']; ?></td>
					<td align="left"><?php echo $dsn['hdxnamatongkang']; ?></td>
					
					
					<td align="center"><?php echo $dsn['ritase']; ?></td>
					<td align="center"><?php echo $dsn['hdxhargasatuan']; 
					$gaji=(($dsn['ritase']*$dsn['hdxhargasatuan'])*1000)
					
					?></td>
					<td align="right"><?php echo number_format($total=$gaji); $grandtotal +=$total; ?></td>
				<td align="right"><?php echo number_format($totalpribadi=$dsn['pribadi']); $grandtotalpribadi +=$totalpribadi; ?></td>
                    
                    <td align="right"><?php echo number_format($total-$totalpribadi); ?></td>
                                    </tr>
                                    
                            <?php } ?>
                                </tbody>
					<tfoot>
												<tr class="odd gradeX">
												    
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                        
                                      <td align="center"><strong>TOTAL</strong></td>
                                      <td ><strong><? echo number_format($grandtotal); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandtotalpribadi); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($total=$grandtotal-$grandtotalpribadi); ?></strong></td>
                      </tr>
                      	<tr class="odd gradeX">
												    
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                        
                                      <td align="center"></td>
                                      <td ></td>
                                      <td align="right"><strong>Gaji Tambahan</strong></td>
                                      <td align="right"><strong><? echo number_format($selisih=$selisihBulan*1000000); ?></strong></td>
                      </tr>
                      	<tr class="odd gradeX">
												    
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                        
                                      <td align="center"></td>
                                      <td ></td>
                                      <td align="right"><strong>Total Gaji</strong></td>
                                      <td align="right"><strong><? echo number_format($selisih+$total); ?></strong></td>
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
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&num=';</script><?php 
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
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&num=';</script>
	
	<?php 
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
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdximportmasterkwitansi&p=hdximport&action=';</script><?php 
			
                
                //========================= Proses Edit customer ================================
		}if(isset($_POST['UPDATE_SOPIR'])) {
			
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
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=';</script>
<?php 
}if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hdx&f=hdxsopir&p=sopir&action=gajiSopir&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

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

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=gajiSopirdetail&num=<? echo $sopir; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxsopir&p=delete',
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