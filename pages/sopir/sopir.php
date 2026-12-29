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

                  <a href="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=formAddSopir" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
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
                            foreach($db->tampilSopir() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['nama_sopir']; ?></td>
					
					<td><?php echo $dsn['contact_sopir']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['alamat_sopir']; ?></td>

                                      <td align="center"><?php $kendaraan=$dsn['kendaraan_sopir']; foreach($db->dataKendaraan2($kendaraan) as $d){ echo $d['nama_kendaraan']; }  ?></td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=formAddSopir&num=<?php echo $dsn['id_sopir']; ?>" class="btn btn-primary">Edit</a>
                <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_sopir']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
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
$num=$_GET['num'] ?? '';
$u=$_GET['u'] ?? '';
$m=$_GET['m'] ?? '';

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
          
			<form id="formdatatamu" action="index.php?i=hino&di=dhino&f=sopir&p=sopir" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama Sopir</label>
									<div class="col-sm-6">
		                          <input type="text" id="nama_sopir" class="form-control" name="nama_sopir"  value="<? echo $dsn['nama_sopir']; ?><? echo $u; ?>" />
		                          <input type="text" id="idsopir" class="form-control input-sm  validate[required]" name="idsopir" value="<?php echo $num; ?>" readonly  hidden="true" />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Telepon</label>
									<div class="col-sm-6">
		                        	<input type="number" id="contact" class="form-control" name="contact" value="<? echo $dsn['contact_sopir']; ?>" />
		                        </div>
								</div>
				   
			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Alamat</label>
									<div class="col-sm-6">
			                        	<textarea id="address" class="form-control validate[required]" name="address" rows="6"><? echo $dsn['alamat_sopir']; ?></textarea>
                        	  </div>
								</div>
							
								<div class="form-group row">
		                            <label class="col-sm-4 control-label">Kendaraan</label>
		                            	<div class="col-sm-6">
                                            <select id="kendaraan" class="form-control input-sm  validate[required]" name="kendaraan" style="width:50%">
                                                <option value="">--Select--</option>
                                                <?php foreach($db->dataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['id_kendaraan']; ?>" <? if($kt['id_kendaraan']==$dsn['kendaraan_sopir'] or $kt['nama_kendaraan']==$m){ ?>selected <? }else{ }?>><?php echo $kt['nama_kendaraan']; ?></option>
                                                <?php } ?>
                                            </select>
                                            </div>
		                        </div>
              
				   
               
				  

				   
				  
				  
				  
				  
              </div>

              <div class="col-md-6">
				 
                
			 <form enctype="multipart/form-data" id="form-asdos" action="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=" method="POST">
                 Nama Alias <input type="text" value="" id="namaalias" class="input-block-level validate[required]" name="namaalias" style="width:50%" placeholder="Nama Alias" />
                  <input type="text" value="<? echo $num; ?>" id="idsopir" class="input-block-level validate[required]" name="idsopir" hidden="" />
                
     <input type="submit" class="btn btn-primary" name="SAVE_NAMAALIAS" value="Save" />
                       
                  </form>
					  	  
				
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
					<td align="left"><?php echo $n['nama_alias']; ?></td>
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

<? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_SOPIR" value="Update" /> <? } ?>
			 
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
<form id="prosesfilter" action="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=gajiSopir&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
                                        <th >No</th>
<th >Nama Sopir</th>
                  					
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
                            foreach($db->tampilSopirGaji($aa,$bb) as $dsn){
                              
                           $i++;
                            ?>       
                                
                                 
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['namasopir']; ?></td>
					<td align="center"><?php echo $ritase=$dsn['ritase']; ?></td>
					<td align="center"><?php echo number_format($dsn['gaji']); ?>  </td>
					<td align="center"><?php echo number_format($perawatan=500000); ?>  </td>
					<td align="center"><?php echo number_format($operasional=500000); ?>  </td>
					<td align="center"><?php echo number_format($total=$dsn['gaji']+$perawatan+$operasional); $grandtotal +=$total; ?>  </td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=gajiSopirdetail&num=<?php echo $dsn['namasopir']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Detail</a>
                
                                     
                                    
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
	<?php
        //====================== Form Edit Bahan =============================================

        }elseif($_GET['action'] == 'gajiSopirdetail') { 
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
<form id="prosesfilter" action="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=gajiSopirdetail&num=<? echo $namasopir; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
 </div>
 	<div class="col-sm-3">
  <select id="sopir" class="form-control input-sm  validate[required]" name="sopir" style="width:50%">
                                                <?php foreach($db->tampilSopir() as $kt) { ?>
                                                        <option value="<?php echo $kt['nama_sopir']; ?>" <? if($namasopir==$kt['nama_sopir']){ ?> selected <? }else{} ?>><?php echo $kt['nama_sopir']; ?></option>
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
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

<script>document.location.href='index.php?i=hino&di=dhino&f=sopir&p=sopir&action=gajiSopir&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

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