<?php

include("proses.php");
$db=new proses();


?>


    <?php 
   
    if($_GET['action'] == '') { 	
    ?>

<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data tujuan</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                  <a href="index.php?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan&action=formAddtujuan" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th width="14%">Id tujuan</th>
<th width="16%">Nama tujuan</th>
                  					<th width="20%">Contact</th>
                  <th>Alamat tujuan</th>
                  <th width="13%">Email</th>
                  <th width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampiltujuan() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['hdxnama_tujuan']; ?></td>
					
					<td><?php echo $dsn['hdxcontact_tujuan']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['hdxalamat_tujuan']; ?></td>

                                      <td align="center"><?php echo $dsn['hdxemail_tujuan']; ?></td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan&action=formAddtujuan&num=<?php echo $dsn['id_hdxtujuan']; ?>" class="btn btn-primary">Edit</a>
                
                                     
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_hdxtujuan']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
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
    }elseif($_GET['action'] == 'formAddtujuan') {
$num=$_GET['num'];
$u=$_GET['u'];

                            foreach($db->tampiltujuanDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA TUJUAN</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatamu" action="index.php?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan&num=<? echo $num; ?>" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Id tujuan</label>
                                  <div class="col-sm-6">
                                    <input type="text" id="idtujuan" class="form-control input-sm  validate[required]" name="idtujuan" value="<?php echo $num;  ?>"  />
                                </div>
                </div>

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama tujuan</label>
									<div class="col-sm-6">
		                          <input type="text" id="nama_tujuan" class="form-control" name="nama_tujuan"  value="<? echo $dsn['hdxnama_tujuan']; ?><? echo $u; ?>" />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Telepon</label>
									<div class="col-sm-6">
		                        	<input type="number" id="contact" class="form-control" name="contact" value="<? echo $dsn['hdxcontact_tujuaan']; ?>" />
		                        </div>
								</div>
				   
			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Alamat</label>
									<div class="col-sm-6">
			                        	<textarea id="address" class="form-control validate[required]" name="address" rows="6"><? echo $dsn['hdxalamat_tujuan']; ?></textarea>
                        	  </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">email</label>
									<div class="col-sm-6">
		                        	<input type="text" id="email" class="form-control" name="email" value="<? echo $dsn['hdxemail_tujuan']; ?>" />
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
<input type="submit" class="btn btn-primary" name="SAVE_tujuan" value="Simpan" />
<? }else{ ?><input type="submit" class="btn btn-primary" name="SAVE_tujuan2" value="Simpan" /> <? } ?>
<? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_tujuan" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
			
			
			

							
		                	


    <?php 
  
		
//========================= Proses Add Bahan ================================
		}if(isset($_POST['SAVE_tujuan'])) {
			
			$nama_tujuan = addslashes($_POST['nama_tujuan']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $email = $_POST['email'];
				$datatujuan = array(
					':nama_tujuan'=>$nama_tujuan, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->savetujuan($datatujuan);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan';</script><?php 
		}if(isset($_POST['SAVE_tujuan2'])) {
			
			$nama_tujuan = addslashes($_POST['nama_tujuan']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $email = $_POST['email'];
				$datatujuan = array(
					':nama_tujuan'=>$nama_tujuan, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->savetujuan($datatujuan);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdximportmasterkwitansi&p=import&action=';</script><?php 
                
                //========================= Proses Edit customer ================================
		}elseif(isset($_POST['UPDATE_tujuan'])) {
			
			$idtujuan = $_POST['idtujuan'];
			$nama_tujuan = $_POST['nama_tujuan'];
			$contact = $_POST['contact'];
			$address = $_POST['address'];
		$email = $_POST['email'];

				$datatujuan = array(
				
					':idtujuan'=>$idtujuan , 
					':nama_tujuan'=>$nama_tujuan, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->updatetujuan($datatujuan);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan';</script>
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxtujuan&p=delete',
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