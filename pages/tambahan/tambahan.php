<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == 'tambahan') {
    ?>
   

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA BIAYA TAMBAHAN</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
			
			<div class="card-body">
				 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg">
                  Tambah
                </button>
				
			<table class="table table-striped table-bordered table-hover" id="example1">
                                <thead>
                                    <tr>
                                      <th width="11%">No</th>
                                        <th width="11%">Biaya Tambahan</th>
<th width="19%">Harga</th>
                  					<th>Keterangan</th>
                  <th width="11%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->dataBiayatambahan() as $dsn){
								
								$no++;
                            ?>               
                                    <tr class="odd gradeX">
                                      <td><?php echo $no; ?></td>
                                        <td><?php echo $dsn['tblbiayatambahan_nama']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['tblbiayatambahan_harga']; ?></td>
					
					<td width="11%"><?php echo $dsn['tblbiayatambahan_keterangan']; ?></td>

                                   <td align="center">
									       <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-<? echo $dsn['tblbiayatambahan_id']; ?>">
                  Edit
                </button>
                                     
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['tblbiayatambahan_id']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a>
                                      </td>
                                    </tr>
									
						<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-<?php echo $dsn['tblbiayatambahan_id']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Biaya Tambahan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=tambahan&p=tambahan&action=tambahan" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Biaya Tambahan</label>
                          <div class="col-sm-8">
                           <input type="text" id="biayatambahan" class="form-control" name="biayatambahan" value="<?php echo $dsn['tblbiayatambahan_nama']; ?>"  />
							  <input type="text" id="biayatambahan_id" class="form-control" name="biayatambahan_id" value="<?php echo $dsn['tblbiayatambahan_id']; ?>"  hidden="" />
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Harga</label>
                          <div class="col-sm-8">
                           <input type="text" id="harga" class="form-control" name="harga" value="<?php echo $dsn['tblbiayatambahan_harga']; ?>"  />
                          </div>
                </div>
				</div>
				
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="6"><?php echo $dsn['tblbiayatambahan_keterangan']; ?></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="UPDATEBIAYATAMBAHAN">Update</button>
            </div>
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
			
						
									
									
                            <?php } ?>
                                </tbody>
              </table>      
			</div>
			
				<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Isi Data Biaya Tambahan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=tambahan&p=tambahan&action=tambahan" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Biaya Tambahan</label>
                          <div class="col-sm-8">
                           <input type="text" id="biayatambahan" class="form-control" name="biayatambahan" value=""  />
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Harga</label>
                          <div class="col-sm-8">
                           <input type="text" id="harga" class="form-control" name="harga" value=""  />
                          </div>
                </div>
				</div>
				
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="6"></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="SAVEBIAYATAMBAHAN">Save changes</button>
            </div>
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
			

	<?php
        //============================ ELSE IF ============================
        }

        ?>

				
			
	<!-- /.LOGIC -->		
<? if(isset($_POST['SAVEBIAYATAMBAHAN'])) {
			
			$biayatambahan = $_POST['biayatambahan'];
			$harga = $_POST['harga'];
			$keterangan = $_POST['keterangan'];
			
				$dataBiayatambahan = array(
				
					':biayatambahan'=>$biayatambahan , 
					':harga'=>$harga,
					':keterangan'=>$keterangan
					);
                     $save = $db->saveBiayatambahan($dataBiayatambahan);
				?>        
                                   
	
	<script>document.location.href='index.php?f=tambahan&p=tambahan&action=tambahan';</script><?php 


		}	if(isset($_POST['UPDATEBIAYATAMBAHAN'])) {
			$biayatambahan_id = $_POST['biayatambahan_id'];
			$biayatambahan = $_POST['biayatambahan'];
			$harga = $_POST['harga'];
			$keterangan = $_POST['keterangan'];
			
				$dataBiayatambahan = array(
				':biayatambahan_id'=>$biayatambahan_id , 
					':biayatambahan'=>$biayatambahan , 
					':harga'=>$harga,
					':keterangan'=>$keterangan
					);
                     $save = $db->updateBiayatambahan($dataBiayatambahan);
				?>        
                                   
	
	<script>document.location.href='index.php?f=tambahan&p=tambahan&action=tambahan';</script><?php 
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
	                url : 'index.php?f=tambahan&p=deletetambahan',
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

