<?php

include("proses.php");
$db=new proses();

    if($_GET['action'] == 'toko') { 	
    ?>

<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Toko Sparepart</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                  <a href="index.php?f=tokosparepart&p=tokosparepart&action=formAddToko" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example3" width="100%">
                                <thead>
                                    <tr>
                                        <th width="14%">No</th>
<th width="16%">Nama Toko</th>
                  					<th width="20%">Kontak</th>
                  <th>Alamat Toko</th>
                  <th width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilToko() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['namatoko']; ?></td>
					
					<td><?php echo $dsn['kontaktoko']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['alamattoko']; ?></td>

                                      <td align="center">
                                           
								 
               <a href="index.php?f=tokosparepart&p=tokosparepart&action=formAddToko&num=<?php echo $dsn['tokosparepart_id']; ?>" class="btn btn-primary">Edit</a>
                
                                     
                                         <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['tokosparepart_id']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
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
    }elseif($_GET['action'] == 'formAddToko') {
$num=$_GET['num'];

                            foreach($db->tampilTokoDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA TOKO</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatoko" action="index.php?f=tokosparepart&p=tokosparepart&action=toko" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                
              
                <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama Toko</label>
		                          <div class="col-sm-6">
		                          <input type="text" id="nama_toko" class="form-control" name="nama_toko"  value="<? echo $dsn['namatoko']; ?>" />
		                          <input type="text" id="id" class="form-control" name="id"  value="<? echo $num; ?>" hidden='' />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Telepon</label>
									<div class="col-sm-6">
		                        	<input type="number" id="contact" class="form-control" name="contact" value="<? echo $dsn['kontaktoko']; ?>" />
		                        </div>
								</div>
				   
			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Alamat</label>
									<div class="col-sm-6">
			                        	<textarea id="address" class="form-control validate[required]" name="address" rows="6"><? echo $dsn['alamattoko']; ?></textarea>
                        	  </div>
								</div>
								
                <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Diskon Toko</label>
									<div class="col-sm-6">
		                        	<input type="number" id="diskon_toko" class="form-control" name="diskon_toko" value="<? echo $dsn['diskon_toko']; ?>" />
		                        </div>
								</div>
				   
               
				  

				   
				  
				  
				  
				  
              </div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<?php if($num==NULL){ ?><input type="submit" class="btn btn-primary" name="SAVE_TOKO" value="Simpan" /> <? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_TOKO" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
			
			
			

							
		                	
	<?php
        //====================== Form Edit Bahan =============================================

        }elseif($_GET['action'] == 'sparepart') { 
        ?>
    

    <!-- Main content -->
<section class="content">
  
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Sparepart</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                  <a href="index.php?f=tokosparepart&p=tokosparepart&action=formAddSparepart" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example3" width="100%">
                                <thead>
                                    <tr>
                                        <th width="14%">No</th>
<th width="16%">Nama Sparepart</th>
<th width="16%">Harga Sparepart</th>
                  <th>Keterangan</th>
                  <th width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilSparepart() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                
					<td align="left"><?php echo $dsn['namasparepart']; ?></td>
					<td align="left">Rp. <?php echo number_format($dsn['hargasparepart']); ?></td>

                                      <td width="11%"><?php echo $dsn['keterangansparepart']; ?></td>

                                      <td align="center">
                                           
								 
               <a href="index.php?f=tokosparepart&p=tokosparepart&action=formAddSparepart&num=<?php echo $dsn['sparepart_id']; ?>" class="btn btn-primary">Edit</a>
                
                                     
                                         <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['sparepart_id']; ?>' class="delete" title="Delete" onClick='hapuspart(this.id)'><button type="button" class="btn btn-danger" >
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

</section>
  <?php 
    //=================================== Form Add Karyawan ==================================
    }elseif($_GET['action'] == 'formAddSparepart') {
$num=$_GET['num'];

                            foreach($db->tampilSparepartDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA SPAREPART</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatoko" action="index.php?f=tokosparepart&p=tokosparepart&action=sparepart" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                
              
                <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama Sparepart</label>
		                          <div class="col-sm-6">
		                          <input type="text" id="nama_sparepart" class="form-control" name="nama_sparepart"  value="<? echo $dsn['namasparepart']; ?>" />
		                          <input type="text" id="id" class="form-control" name="id"  value="<? echo $num; ?>" hidden='' />
									</div>
		                        </div>
		                        <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Harga Sparepart</label>
		                          <div class="col-sm-6">
		                          <input type="number" id="harga_sparepart" class="form-control" name="harga_sparepart"  value="<? echo $dsn['hargasparepart']; ?>" />
		                      
									</div>
		                        </div>

			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Keterangan</label>
									<div class="col-sm-6">
			                        	<textarea id="keterangan" class="form-control validate[required]" name="keterangan" rows="6"><? echo $dsn['keterangansparepart']; ?></textarea>
                        	  </div>
								</div>
								

				  
              </div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<?php if($num==NULL){ ?><input type="submit" class="btn btn-primary" name="SAVE_SPAREPART" value="Simpan" /> <? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_SPAREPART" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
			
			

    <?php 
  
		
//========================= Proses Add Bahan ================================
		}if(isset($_POST['SAVE_TOKO'])) {
			
		
			$nama_toko = addslashes($_POST['nama_toko']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
			$diskon_toko=$_POST['diskon_toko'];
           
				$dataToko = array(
					':nama_toko'=>$nama_toko,
					':address'=>$address,
					':contact'=>$contact,
					':diskon_toko'=>$diskon_toko
					
				
					);
                     $save = $db->saveToko($dataToko);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=tokosparepart&p=tokosparepart&action=toko';</script><?php 
			
		}elseif(isset($_POST['SAVE_SPAREPART'])) {
			
		
			$nama_sparepart = addslashes($_POST['nama_sparepart']);
			$harga_sparepart = $_POST['harga_sparepart'];
			$keterangan = $_POST['keterangan'];
           
				$dataSparepart = array(
					':nama_sparepart'=>$nama_sparepart,
					':harga_sparepart'=>$harga_sparepart,
					':keterangan'=>$keterangan
					
					
				
					);
                     $save = $db->saveSparepart($dataSparepart);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=tokosparepart&p=tokosparepart&action=sparepart';</script><?php 
			
                
                //========================= Proses Edit customer ================================
		}elseif(isset($_POST['UPDATE_TOKO'])) {
			
			$id = $_POST['id'];
			$nama_toko = addslashes($_POST['nama_toko']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
			$diskon_toko=$_POST['diskon_toko'];
				$dataToko = array(
				    ':id'=>$id,
					':nama_toko'=>$nama_toko,
					':address'=>$address,
					':contact'=>$contact,
					':diskon_toko'=>$diskon_toko
					);
                     $save = $db->updateToko($dataToko);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=tokosparepart&p=tokosparepart&&action=toko';</script>
		<?	}elseif(isset($_POST['UPDATE_SPAREPART'])) {
			
			$id = $_POST['id'];
			$nama_sparepart = addslashes($_POST['nama_sparepart']);
			$harga_sparepart = $_POST['harga_sparepart'];
			$keterangan = $_POST['keterangan'];
				$dataSparepart = array(
				    ':id'=>$id,
					':nama_sparepart'=>$nama_sparepart,
						':harga_sparepart'=>$harga_sparepart,
					':keterangan'=>$keterangan
				
					);
                     $save = $db->updateSparepart($dataSparepart);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=tokosparepart&p=tokosparepart&&action=sparepart';</script>

<?php 
}
?>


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
	                url : 'index.php?f=tokosparepart&p=deletetoko',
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
	 	 <script>
   function hapuspart(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=tokosparepart&p=deletepart',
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