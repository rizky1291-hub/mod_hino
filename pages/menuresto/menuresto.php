<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == '') {
    ?>
   

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA MENU RESTAURANT</h3>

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
				 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-tipekamar">
                  Tambah
                </button>
				
			<table class="table table-striped table-bordered table-hover" id="example1">
                                <thead>
                                    <tr>
                                      <th width="11%">No</th>
                                        <th width="11%">Nama Menu</th>
<th width="19%">Harga</th>
                  					<th>Keterangan</th>
                  <th width="11%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->dataMenu() as $dsn){
								
								$no++;
                            ?>               
                                    <tr class="odd gradeX">
                                      <td><?php echo $no; ?></td>
                                        <td><?php echo $dsn['menuresto_nama']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['menuresto_harga']; ?></td>
					
					<td width="11%"><?php echo $dsn['menuresto_keterangan']; ?></td>

                                     <td align="center">
                                     <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-<? echo $dsn['menuresto_id']; ?>">
                  Edit
                </button>
                                     
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['menuresto_id']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a>
                                      </td>
                                    </tr>
																				<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-<? echo $dsn['menuresto_id']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data Menu Restaurant</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=menuresto&p=menuresto&action=" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Menu</label>
                          <div class="col-sm-8">
                           <input type="text" id="nama" class="form-control" name="nama" value="<? echo $dsn['menuresto_nama']; ?>"  />
							  <input type="text" id="id" class="form-control" name="id" value="<? echo $dsn['menuresto_id']; ?>"  hidden="" />
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Harga</label>
                          <div class="col-sm-8">
                           <input type="text" id="harga" class="form-control" name="harga" value="<? echo $dsn['menuresto_harga']; ?>"  />
                          </div>
                </div>
				</div>
				
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="6"><?php echo $dsn['menuresto_keterangan']; ?></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="UPDATE">Update</button>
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
 <div class="modal fade" id="modal-lg-tipekamar">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Isi Data Menu Restaurant</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=menuresto&p=menuresto&action=" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Menu</label>
                          <div class="col-sm-8">
                           <input type="text" id="nama" class="form-control" name="nama" value=""  />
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
              <button type="submit" class="btn btn-primary" name="SAVE">Save changes</button>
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
<? if(isset($_POST['SAVE'])) {
			
			$nama = $_POST['nama'];
			$harga = $_POST['harga'];
			$keterangan = $_POST['keterangan'];
			
				$dataMenu = array(
				
					':nama'=>$nama , 
					':harga'=>$harga,
					':keterangan'=>$keterangan
					);
                     $save = $db->saveMenu($dataMenu);
				?>        
                                   
	
	<script>document.location.href='index.php?f=menuresto&p=menuresto&action=';</script><?php 
			
                

		}if(isset($_POST['UPDATE'])) {
			$id = $_POST['id'];
			$nama = $_POST['nama'];
			$harga = $_POST['harga'];
			$keterangan = $_POST['keterangan'];
			
				$dataMenu = array(
				':id'=>$id , 
					':nama'=>$nama , 
					':harga'=>$harga,
					':keterangan'=>$keterangan
					);
                     $save = $db->updateMenu($dataMenu);
				?>        
                                   
	
	<script>document.location.href='index.php?f=menuresto&p=menuresto&action=';</script>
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
	                url : 'index.php?f=menuresto&p=deleteresto',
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