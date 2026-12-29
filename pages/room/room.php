<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == 'typeroom') {
    ?>
   

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA TIPE KAMAR</h3>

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
                                        <th width="11%">Tipe Kamar</th>
<th width="19%">Harga</th>
                  					<th width="20%">Kapasitas</th>
                  <th>Keterangan</th>
                  <th width="11%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->dataTipekamar() as $dsn){
								
								$no++;
                            ?>               
                                    <tr class="odd gradeX">
                                      <td><?php echo $no; ?></td>
                                        <td><?php echo $dsn['tipekamar_nama']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['tipekamar_harga']; ?></td>
					
					<td><?php echo $dsn['tipekamar_kapasitas']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['tipekamar_keterangan']; ?></td>

                                   	  <td align="center">
                                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-tipekamar-<? echo $dsn['tipekamar_id']; ?>">
                  Edit
                </button>
										 
										  
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['tipekamar_id']; ?>' class="delete" title="Delete" onClick='hapustipe(this.id)'><button type="button" class="btn btn-danger" >Hapus</button></a>
                                      </td>
                                    </tr>
									
									
			<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-tipekamar-<? echo $dsn['tipekamar_id']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Update Data Tipe kamar </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=room&p=room&action=typeroom" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tipe Kamar</label>
                          <div class="col-sm-8">
                           <input type="text" id="tipekamar_nama" class="form-control" name="tipekamar_nama" value="<? echo $dsn['tipekamar_nama']; ?>"  /><input type="text" id="tipekamar_id" class="form-control" name="tipekamar_id" value="<? echo $dsn['tipekamar_id']; ?>" id="tipekamar_id" hidden="" />
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Harga</label>
                          <div class="col-sm-8">
                           <input type="text" id="tipekamar_harga" class="form-control" name="tipekamar_harga" value="<? echo $dsn['tipekamar_harga']; ?>"  />
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Kapasitas</label>
                          <div class="col-sm-8">
                           <input type="text" id="tipekamar_kapasitas" class="form-control" name="tipekamar_kapasitas" value="<? echo $dsn['tipekamar_kapasitas']; ?>"  />
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="tipekamar_keterangan" class="form-control" name="tipekamar_keterangan" rows="6"><? echo $dsn['tipekamar_keterangan']; ?></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="UPDATETIPEKAMAR">Update</button>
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
              <h4 class="modal-title">Isi Data Tipe kamar</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=room&p=room&action=typeroom" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tipe Kamar</label>
                          <div class="col-sm-8">
                           <input type="text" id="tipekamar_nama" class="form-control" name="tipekamar_nama" value=""  />
						
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Harga</label>
                          <div class="col-sm-8">
                           <input type="text" id="tipekamar_harga" class="form-control" name="tipekamar_harga" value=""  />
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Kapasitas</label>
                          <div class="col-sm-8">
                           <input type="text" id="tipekamar_kapasitas" class="form-control" name="tipekamar_kapasitas" value=""  />
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="tipekamar_keterangan" class="form-control" name="tipekamar_keterangan" rows="6"></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="SAVETIPEKAMAR">Save changes</button>
            </div>
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
			

	<?php
        //============================ ELSE IF ============================
        }elseif($_GET['action'] == 'room') {
	
        ?>

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA KAMAR</h3>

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
	 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-kamar">
                  Tambah
       </button>
				
	 <table class="table table-striped table-bordered table-hover" id="example1">
                         <thead>
                             <tr>
                               <th width="11%">No</th>
                                 <th width="11%">No Kamar</th>
<th width="19%">Tipe Kamar</th>
<th width="11%">Keterangan</th>
           					   <th width="11%">Action</th>
                             </tr>
                         </thead>
                         <tbody>
                           <?php
                            foreach($db->dataKamar() as $dsn){
								
								$no++;
                            ?>               
                             <tr class="odd gradeX">
                               <td><?php echo $no; ?></td>
                                 <td><?php echo $dsn['kamar_nama']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['tipekamar_nama']; ?></td>
					<td align="left"><?php echo $dsn['kamar_keterangan']; ?></td>
					
				  <td align="center">
                                       <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-kamar-<? echo $dsn['kamar_id']; ?>">
                  Edit
                </button>
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['kamar_id']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger">Hapus</button></a>
                                      </td>
                             </tr>
							 
							
									<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-kamar-<? echo $dsn['kamar_id']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data kamar</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formkamar" action="index.php?f=room&p=room&action=room" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Kamar</label>
                          <div class="col-sm-8">
                           <input type="text" id="kamar_nama" class="form-control" name="kamar_nama" value="<? echo $dsn['kamar_nama']; ?>"  />
							  <input type="text" id="kamar_id" class="form-control" name="kamar_id" value="<? echo $dsn['kamar_id']; ?>" hidden=""  />
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tipe Kamar</label>
                          <div class="col-sm-8">
                           <select id="kamar_tipekamar" class="form-control input-sm  validate[required]" name="kamar_tipekamar" >
                                                <?php foreach($db->dataTipekamar() as $ds){ ?>
                                                <option value="<?php echo $ds['tipekamar_id']; ?>" <? if($ds['tipekamar_id']==$dsn['kamar_tipekamar']) { ?> selected <? }else{ } ?> >
											<?php echo $ds['tipekamar_nama']; ?> </option>
                                               <? }?>
                                            </select>
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="kamar_keterangan" class="form-control" name="kamar_keterangan" rows="6"><? echo $dsn['kamar_keterangan']; ?></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="UPDATEKAMAR">Update</button>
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
 <div class="modal fade" id="modal-lg-kamar">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Isi Data kamar</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formkamar" action="index.php?f=room&p=room&action=room" method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Kamar</label>
                          <div class="col-sm-8">
                           <input type="text" id="kamar_nama" class="form-control" name="kamar_nama" value=""  />
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tipe Kamar</label>
                          <div class="col-sm-8">
                           <select id="kamar_tipekamar" class="form-control input-sm  validate[required]" name="kamar_tipekamar" >
                                                <?php foreach($db->dataTipekamar() as $dsn){ ?>
                                                <option value="<?php echo $dsn['tipekamar_id']; ?>">
											<?php echo $dsn['tipekamar_nama']; ?> </option>
                                               <? }?>
                                            </select>
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="kamar_keterangan" class="form-control" name="kamar_keterangan" rows="6"></textarea>
                          </div>
                </div>
				</div>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="SAVEKAMAR">Save changes</button>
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
<? if(isset($_POST['SAVETIPEKAMAR'])) {
			
			$tipekamar_nama = $_POST['tipekamar_nama'];
			$tipekamar_harga = $_POST['tipekamar_harga'];
			$tipekamar_kapasitas = $_POST['tipekamar_kapasitas'];
			$tipekamar_keterangan = $_POST['tipekamar_keterangan'];
			
			
				$dataTipekamar = array(
				
					':tipekamar_nama'=>$tipekamar_nama , 
					':tipekamar_harga'=>$tipekamar_harga, 
					':tipekamar_kapasitas'=>$tipekamar_kapasitas,
					':tipekamar_keterangan'=>$tipekamar_keterangan
					
					);
                     $save = $db->saveTipekamar($dataTipekamar);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=room&p=room&num=&action=typeroom';</script>
	 
	 <? }
	 
	 if(isset($_POST['UPDATETIPEKAMAR'])) {
			$tipekamar_id = $_POST['tipekamar_id'];
			$tipekamar_nama = $_POST['tipekamar_nama'];
			$tipekamar_harga = $_POST['tipekamar_harga'];
			$tipekamar_kapasitas = $_POST['tipekamar_kapasitas'];
			$tipekamar_keterangan = $_POST['tipekamar_keterangan'];
			
			
				$dataTipekamar = array(
				':tipekamar_id'=>$tipekamar_id , 
					':tipekamar_nama'=>$tipekamar_nama , 
					':tipekamar_harga'=>$tipekamar_harga, 
					':tipekamar_kapasitas'=>$tipekamar_kapasitas,
					':tipekamar_keterangan'=>$tipekamar_keterangan
					
					);
                     $save = $db->updateTipekamar($dataTipekamar);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=room&p=room&num=&action=typeroom';</script>
	 <?php 
			
                

		}elseif(isset($_POST['SAVEKAMAR'])) {
			
			$kamar_nama = $_POST['kamar_nama'];
			$kamar_tipekamar = $_POST['kamar_tipekamar'];
			$kamar_keterangan = $_POST['kamar_keterangan'];
			
			
				$dataKamar = array(
				
					':kamar_nama'=>$kamar_nama , 
					':kamar_tipekamar'=>$kamar_tipekamar, 
					':kamar_keterangan'=>$kamar_keterangan
					);
                     $save = $db->saveKamar($dataKamar);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=room&p=room&num=&action=room';</script>
	<?  }elseif(isset($_POST['UPDATEKAMAR'])) {
			$kamar_id = $_POST['kamar_id'];
			$kamar_nama = $_POST['kamar_nama'];
			$kamar_tipekamar = $_POST['kamar_tipekamar'];
			$kamar_keterangan = $_POST['kamar_keterangan'];
			
			
				$dataKamar = array(
				':kamar_id'=>$kamar_id ,
					':kamar_nama'=>$kamar_nama , 
					':kamar_tipekamar'=>$kamar_tipekamar, 
					':kamar_keterangan'=>$kamar_keterangan
					);
                     $save = $db->updateKamar($dataKamar);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=room&p=room&num=&action=room';</script>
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
	                url : 'index.php?f=room&p=deletekamar',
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
   function hapustipe(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=room&p=deletetipekamar',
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

    $('#modal-lg-tipekamar').on('modal-lg-tipekamar', function (event) {
        // event.relatedtarget menampilkan elemen mana yang digunakan saat diklik.
        var button              = $(event.relatedTarget)

        // data-data yang disimpan pada tombol edit dimasukkan ke dalam variabelnya masing-masing 
		var tipekamar_id     = button.data('tipekamar_id')
        var tipekamar_nama     = button.data('tipekamar_nama')
        var tipekamar_harga    = button.data('tipekamar_harga')
        var tipekamar_kapasitas = button.data('tipekamar_kapasitas')
        var tipekamar_keterangan = button.data('tipekamar_keterangan')
        var modal = $(this)

        //variabel di atas dimasukkan ke dalam element yang sesuai dengan idnya masing-masing
		modal.find('#tipekamar_id').val(tipekamar_id)
        modal.find('#tipekamar_nama').val(tipekamar_nama)
        modal.find('#deskripsi_barang').val(tipekamar_harga)
        modal.find('#jenis_barang').val(tipekamar_harga)
        modal.find('#harga_barang').val(tipekamar_harga)
    })
</script>
