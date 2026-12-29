<?php

include("proses.php");
$db=new proses();


?>


    <?php 
   
    if($_GET['action'] == '') { 	
    ?>

<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data PKS</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                  <a href="index.php?i=hdx&di=dhdx&f=hdxpks&p=pks&action=formAddPks" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th width="14%">Id PKS</th>
<th width="16%">Nama PKS</th>
                  					<th width="20%">Contact</th>
                  <th>Alamat PKS</th>
                  <th width="13%">Email</th>
                  <th width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilPks() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['nama_hdxpks']; ?></td>
					
					<td><?php echo $dsn['hdxcontact']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['alamat_hdxpks']; ?></td>

                                      <td align="center"><?php echo $dsn['hdxemail']; ?></td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hdx&di=dhdx&f=hdxpks&p=pks&action=formAddPks&num=<?php echo $dsn['id_hdxpks']; ?>" class="btn btn-primary">Edit</a>
                
                                     
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_hdxpks']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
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
    }elseif($_GET['action'] == 'formAddPks') {
$num=$_GET['num'];
$u=$_GET['u'];

                            foreach($db->tampilPksDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA PKS</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatamu" action="index.php?i=hdx&di=dhdx&f=hdxpks&p=pks&num=<? echo $num; ?>" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Id PKS</label>
                                  <div class="col-sm-6">
                                    <input type="text" id="idpks" class="form-control input-sm  validate[required]" name="idpks" value="<?php echo $num;  ?>"  />
                                </div>
                </div>

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama PKS</label>
									<div class="col-sm-6">
		                          <input type="text" id="nama_pks" class="form-control" name="nama_pks"  value="<? echo $dsn['nama_hdxpks']; ?><? echo $u; ?>" />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Telepon</label>
									<div class="col-sm-6">
		                        	<input type="number" id="contact" class="form-control" name="contact" value="<? echo $dsn['hdxcontact']; ?>" />
		                        </div>
								</div>
				   
			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Alamat</label>
									<div class="col-sm-6">
			                        	<textarea id="address" class="form-control validate[required]" name="address" rows="6"><? echo $dsn['alamat_hdxpks']; ?></textarea>
                        	  </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">email</label>
									<div class="col-sm-6">
		                        	<input type="text" id="email" class="form-control" name="email" value="<? echo $dsn['hdxemail']; ?>" />
		                        </div>
								</div>
              
				   
               
				  

				   
				  
				  
				  
				  
              </div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<?php if($num==NULL){ ?>
<? if($u==""){ ?>
<input type="submit" class="btn btn-primary" name="SAVE_PKS" value="Simpan" />
<? }else{ ?> <input type="submit" class="btn btn-primary" name="SAVE_PKS2" value="Simpan" /><? } ?>
<? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_PKS" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
			
			
			

							
		                	


    <?php 
  
		
//========================= Proses Add Bahan ================================
		}if(isset($_POST['SAVE_PKS'])) {
			
			$nama_pks = addslashes($_POST['nama_pks']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $email = $_POST['email'];
				$dataPks = array(
					':nama_pks'=>$nama_pks, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->savePks($dataPks);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxpks&p=pks';</script><?php 
			
		}if(isset($_POST['SAVE_PKS2'])) {
			
			$nama_pks = addslashes($_POST['nama_pks']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $email = $_POST['email'];
				$dataPks = array(
					':nama_pks'=>$nama_pks, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->savePks($dataPks);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdximportmasterkwitansi&p=import&action=';</script><?php 
                //========================= Proses Edit customer ================================
		}elseif(isset($_POST['UPDATE_PKS'])) {
			
			$idpks = $_POST['idpks'];
			$nama_pks = $_POST['nama_pks'];
			$contact = $_POST['contact'];
			$address = $_POST['address'];
		$email = $_POST['email'];

				$dataPks = array(
				
					':idpks'=>$idpks , 
					':nama_pks'=>$nama_pks, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->updatePks($dataPks);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=pks&p=pks';</script>
<?php 
		}elseif(isset($_POST['PROSESFILTER'])) {
	$id_kar=$_POST['id_kar']; ?>
<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxcustomer&p=customer&action=filter&kar=<? echo $id_kar; ?>';</script><?php 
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxpks&p=delete',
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