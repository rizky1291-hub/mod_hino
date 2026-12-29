<?php

include("proses.php");
$db=new proses();


?>

    <?php 
    //================================= Halaman Utama  =================================
    if($_GET['action'] == '') { 
	
	$num = $_GET['num'];
	$u = $_GET['u'];
	$ed = $_GET['ed'];
	
	
    ?>
   <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6">
            <div class="card">
              <div class="card-body">
                
                          <span class="form-group">
            
                  
                  
                 
                         <a href="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&num=<?php echo $dsn['id_hdxkendaraan']; ?>&action=formKendaraan" title="Update" class="btn btn-primary">Tambah</a> 
                     
                </span>
                  <div class="table-responsive">
                          <hr />
                          <table class="table table-striped table-bordered table-hover" id="example2" >
                                <thead>
                                    <tr>
                                        <th>No </th>
                  					<th>No Polisi</th>
		<th>Kategori</th>
                  <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
							$i='1';
                            foreach($db->tampilDataKendaraan() as $dsn){
								
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i++; ?></td>
                                        <td>
                                            <?php echo $dsn['hdxnama_kendaraan']; ?>

                                      </td>
								<td>
                                            <?php echo $dsn['kategori_hdx']; ?>

                                      </td>
                                      <td align="center">
                                        
                                          <a href="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&num=<?php echo $dsn['id_hdxkendaraan']; ?>&action=formKendaraan" title="Update" class="btn btn-primary">Edit</a> 
<a href="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&num=<?php echo $dsn['id_hdxkendaraan']; ?>&action=sparepart&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" title="Update" class="btn btn-success">Sparepart</a> 
                <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_hdxkendaraan']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a>
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>            </div>
              </div>
            </div>

          
          </div>
          <!-- /.col-md-6 -->
       

           
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
 

   <?php 
    //=================================== Form Add Karyawan ==================================
    }elseif($_GET['action'] == 'formKendaraan') {
$num=$_GET['num'];


                           
 foreach($db->cekid() as $d){ $id=$d['id_hdxkendaraan']+1; }
                            foreach($db->tampilKendaraanDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">DATA KENDARAAN</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdata" action="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&num=<? echo $num; ?>&action=formKendaraan" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Id Kendaraan</label>
                                  <div class="col-sm-6">
                                    <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" readonly value="<?php if($num==NULL){ echo $id; }else{ echo $num; } ?>"  />
                                </div>
                </div>

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">No Plat (A.0000.AAA)</label>
									<div class="col-sm-6">
		                          <input type="text" id="nama" class="form-control" name="nama"  value="<?php echo $dsn['hdxnama_kendaraan'];  ?>" />
		                          <input type="text" id="namalama" class="form-control" hidden="true" name="namalama"  value="<?php echo $dsn['hdxnama_kendaraan'];  ?>" />
									</div>
		                        </div>
			                        <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Kategori</label>
									<div class="col-sm-6">
									   
<select name="kategori" id="kategori"  class="form-control">
  <option value="SM" <? if($dsn['kategori_hdx']=='SM'){ ?> selected <? }else{ } ?>>SM</option>
  <option value="SM U6" <? if($dsn['kategori_hdx']=='SM U6'){ ?> selected <? }else{ } ?>>SM U6</option>
  
</select>
		                        	
		                        </div>
								</div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tahun Kendaraan</label>
									<div class="col-sm-6">
		                        	<input type="number" id="tahun" class="form-control" name="tahun" value="<? echo $dsn['tahun_hdx']; ?>" />
		                        </div>
								</div>
		                    <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Rangka</label>
									<div class="col-sm-6">
		                        	<input type="text" id="norangka" class="form-control" name="norangka" value="<? echo $dsn['norangka_hdx']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Mesin</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nomesin" class="form-control" name="nomesin" value="<? echo $dsn['nomesin_hdx']; ?>" />
		                        </div>
								</div>
              
              </div>

              <div class="col-md-6">
				 
                
				                          <table class="table table-striped table-bordered table-hover" id="example2" >
                                <thead>
                                    <tr>
                                        <th>No </th>
                  					<th>No Polisi</th>
                  <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
							$iii='1';
                            foreach($db->tampilDataKendaraanHistory($num) as $ds){
								
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $iii++; ?></td>
                                        <td>
                                            <?php echo $ds['namakendaraan_historyhdx']; ?>

                                      </td>
                                      <td align="center">
                            <?php if($ds['stat_hdx']==1){ echo "Active"; }else{ echo "Non Active";} ?>
                                      </td>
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
<? if($u==""){ ?>
<input type="submit" class="btn btn-primary" name="SAVE_KENDARAAN" value="Simpan" />
<? }else{ ?> <input type="submit" class="btn btn-primary" name="SAVE_KENDARAAN2" value="Simpan" /><? } ?>
<? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_KENDARAAN" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
			
			
			


 	<?php
        //====================== Form Edit Bahan =============================================

        }elseif($_GET['action'] == 'sparepart') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
		$namakendaraan=$_GET['num'];
            
        ?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">History Pembelian Sparepart</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&action=sparepart&num=<? echo $namakendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
 </div>
 	<div class="col-sm-3">
  <select id="kendaraan" class="form-control input-sm  validate[required]" name="kendaraan" style="width:50%">
                                                <?php foreach($db->tampilDataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['hdxnama_kendaraan']; ?>" <? if($namakendaraan==$kt['hdxnama_kendaraan']){ ?> selected <? }else{} ?>><?php echo $kt['hdxnama_kendaraan']; ?></option>
                                                <?php } ?>
        </select>
                                            
	  </div>
	  
						  <div class="col-sm-2">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER2" id="PROSESFILTER2">Cek</button>
							 
						  </div>

    </form>
					  </div>	  
				
           <table class="table table-striped table-bordered table-hover" width="100%" id="">
                           <thead>
                               <tr>
                    <th >No</th>
                    <th>Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>Jenis Sparepart</th>
					<th >keterangan</th>
                  <th >Qty</th>
                  <th>Harga</th>
                  <th >Total</th>
                  </tr>
                           </thead>
                           <tbody>
                            <?php
                            foreach($db->dataPengeluaransparepart($aa, $bb, $namakendaraan) as $dsn){
								
								$no++;
                            ?>               
                               <tr class="odd gradeX">
                                 <td><?php echo $no; ?></td>
                                 <td><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                      <td><? echo $dsn['id_hdxkendaraan']; ?></td>
                                   <td><?php echo $dsn['namasparepart']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['hdxengeluaransparepart_keterangan']; ?></td>
					
					<td><?php echo $dsn['hdxpengeluaransparepart_harga']; ?></td>

                                      
                                 <td width="10%">Rp. <?php echo number_format($dsn['hdxpengeluaransparepart_qty']); ?></td>
                                 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_harga']*$dsn['hdxpengeluaransparepart_qty']); ?></td>
                               </tr>

							     <?php $total +=$tot;
							
							} 
									
									?>
	     <tfoot>
                               <tr class="odd gradeX">
                                 <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td><strong>Total</strong></td>
                                 <td align="center"><strong>Rp. <?php echo number_format($total); ?></strong></td>
                               </tr>
	     </tfoot>
                          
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



 


</section>



    <?php 
  
		
                //========================= Proses Add  ================================
		}if(isset($_POST['SAVE_KENDARAAN'])) {
			$id = $_POST['id'];
			$nama = $_POST['nama'];
			$namalama = $_POST['namalama'];
			$kategori = $_POST['kategori'];
		    $tahun = $_POST['tahun'];
			$norangka = $_POST['norangka'];
				$nomesin = $_POST['nomesin'];
				$dataKendaraan = array(
						':id'=>$id,
					    ':nama'=>$nama,
					':kategori'=>$kategori,	
						':tahun'=>$tahun,
						':norangka'=>$norangka,
						':nomesin'=>$nomesin
	
					);
                     $save = $db->saveKendaraan($dataKendaraan);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&action=';</script><?php 
		
		}elseif(isset($_POST['UPDATE_KENDARAAN'])) {
			$id = $_POST['id'];
			$nama = $_POST['nama'];
			$kategori = $_POST['kategori'];
			$namalama = $_POST['namalama'];
		    $tahun = $_POST['tahun'];
			$norangka = $_POST['norangka'];
				$nomesin = $_POST['nomesin'];
        
				$editKendaraan = array(
						':id'=>$id,
					    ':nama'=>$nama,
					':kategori'=>$kategori,
						':tahun'=>$tahun,
						':norangka'=>$norangka,
						':nomesin'=>$nomesin
	
					);
                if($nama==$namalama){
				$save = $db->editKendaraan($editKendaraan);
                }else{
                $save = $db->editKendaraanPlus($editKendaraan);
                }
								?>
								<script>alert('Your data has been update.');</script>
				<script>document.location.href='	index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&num=<? echo $id; ?>&action=formKendaraan';</script><?php



}elseif(isset($_POST['PROSESFILTER2'])) {
			$sortir = $_POST['sortir2'];
			$namakendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&action=sparepart&num=<? echo $namakendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=deleteKendaraan',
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
       