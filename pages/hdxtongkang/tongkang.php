<?php

include("proses.php");
$db=new proses();


?>


    <?php 
   
    if($_GET['action'] == '') { 	
    ?>

<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Tongkang</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                  <a href="index.php?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang&action=formAddtongkang" class="btn btn-primary btn-sm">Add</a>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th width="14%">Id tongkang</th>
<th width="16%">Nama tongkang</th>
                  					<th width="20%">Contact</th>
                  <th>Alamat tongkang</th>
                  <th width="13%">Email</th>
                  <th width="20%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampiltongkang() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; $i++; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['hdxnama_tongkang']; ?></td>
					
					<td><?php echo $dsn['hdxcontact_tongkang']; ?></td>

                                      
                                      <td width="11%"><?php echo $dsn['hdxalamat_tongkang']; ?></td>

                                      <td align="center"><?php echo $dsn['hdxemail_tongkang']; ?></td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang&action=formAddtongkang&num=<?php echo $dsn['id_hdxtongkang']; ?>" class="btn btn-primary">Edit</a>
                
                                     
                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_hdxtongkang']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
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
    }elseif($_GET['action'] == 'formAddtongkang') {
$num=$_GET['num'];
$u=$_GET['u'];

                            foreach($db->tampiltongkangDetail($num) as $dsn){ }
                           
    ?>
   

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA tongkang</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatamu" action="index.php?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang&num=<? echo $num; ?>" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Id tongkang</label>
                                  <div class="col-sm-6">
                                    <input type="text" id="idtongkang" class="form-control input-sm  validate[required]" name="idtongkang" value="<?php echo $num;  ?>"  />
                                </div>
                </div>

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Nama tongkang</label>
									<div class="col-sm-6">
		                          <input type="text" id="nama_tongkang" class="form-control" name="nama_tongkang"  value="<? echo $dsn['hdxnama_tongkang']; ?><? echo $u; ?>" />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Telepon</label>
									<div class="col-sm-6">
		                        	<input type="number" id="contact" class="form-control" name="contact" value="<? echo $dsn['hdxcontact_tongkang']; ?>" />
		                        </div>
								</div>
				   
			<div class="form-group row">
			                            <label class="col-sm-4 col-form-label">Alamat</label>
									<div class="col-sm-6">
			                        	<textarea id="address" class="form-control validate[required]" name="address" rows="6"><? echo $dsn['hdxalamat_tongkang']; ?></textarea>
                        	  </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">email</label>
									<div class="col-sm-6">
		                        	<input type="text" id="email" class="form-control" name="email" value="<? echo $dsn['hdxemail_tongkang']; ?>" />
		                        </div>
								</div>
              
				   
               
				  

				   
				  
				  
				  
				  
              </div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<?php 

if($num==NULL){ ?>
<? if($u==""){ ?>
<input type="submit" class="btn btn-primary" name="SAVE_tongkang" value="Simpan" /> 
<? }else{ ?>
<input type="submit" class="btn btn-primary" name="SAVE_tongkang2" value="Simpan" /> 
<? }?>
<? }else{ ?><input type="submit" class="btn btn-primary" name="UPDATE_tongkang" value="Update" /> <? } ?>
			 
			  </form>
            <!-- /.row -->
</div>
			
			
			

							
		                	


    <?php 
  
		
//========================= Proses Add Bahan ================================
		}if(isset($_POST['SAVE_tongkang'])) {
			
			$nama_tongkang = addslashes($_POST['nama_tongkang']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $email = $_POST['email'];
				$datatongkang = array(
					':nama_tongkang'=>$nama_tongkang, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->savetongkang($datatongkang);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang';</script><?php 
			
		}if(isset($_POST['SAVE_tongkang2'])) {
			
			$nama_tongkang = addslashes($_POST['nama_tongkang']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $email = $_POST['email'];
				$datatongkang = array(
					':nama_tongkang'=>$nama_tongkang, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->savetongkang($datatongkang);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdximportmasterkwitansi&p=import&action=';</script><?php
                
                //========================= Proses Edit customer ================================
		}elseif(isset($_POST['UPDATE_tongkang'])) {
			
			$idtongkang = $_POST['idtongkang'];
			$nama_tongkang = $_POST['nama_tongkang'];
			$contact = $_POST['contact'];
			$address = $_POST['address'];
		$email = $_POST['email'];

				$datatongkang = array(
				
					':idtongkang'=>$idtongkang , 
					':nama_tongkang'=>$nama_tongkang, 
					':contact'=>$contact,
					':address'=>$address, 
					':email'=>$email
					);
                     $save = $db->updatetongkang($datatongkang);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang';</script>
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxtongkang&p=delete',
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