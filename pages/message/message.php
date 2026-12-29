<?php

include("proses.php");
$db=new proses();
$jenis="M";
$jenise="R";
$view = $db->viewId();			
foreach($view as $d => $kode){
		}			
$viewe = $db->viewIdReply();			
foreach($viewe as $de => $kodee){
		}	
$kdMaxe = $kodee['id_reply'];
$noUrute = (int) substr($kdMaxe,5, 5);
$noUrute++;
$idoe = $jenise . sprintf("%07s", $noUrute);

$kdMax = $kode['id_message'];
$noUrut= (int) substr($kdMax,5, 5);
$noUrut++;
$ido = $jenis . sprintf("%07s", $noUrut);
 
?>
<div id="page-wrapper">
 <?php 
    //================================= Halaman Utama Karyawan =================================
    if($_GET['action'] == '') { 
    ?>
	
 
	<br />
        <!-- /.col-lg-12 -->
            <div class="row">
            <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Menu Message 
              </div>
                    <div class="panel-body">
                     <a href="index.php?f=message&p=message&action=create" class="btn btn-primary btn-sm">Create Message</a><br />
                     <a href="index.php?f=message&p=message&action=inbox" class="btn btn-primary btn-sm">Inbox</a><br />
                     <a href="index.php?f=message&p=message&action=" class="btn btn-primary btn-sm">Sent</a>
              </div>
              </div>
                    </div>
            
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Message Sent</div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                   
                    <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover" id="dataTables-dsn">
                                <thead>
                                    <tr>
                                        <th width="23%">Tanggal</th>
                                        <th>Kirim Ke</th>
                                        <th width="31%">Subject</th>
                                        <th width="10%">Status</th>
                                        <th width="11%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDataMessage($session_id) as $dsn){
								$sent_to=$dsn['sent_to'];
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $dsn['date_sent'];?></td>
                                      <td width="25%"><?php foreach($db->tampilDataPenerima($sent_to) as $ds){ echo $ds['fullname']; } ?></td>
                                        <td><?php echo $dsn['subject']; ?></td>
                                        <td><?php 
                                            if($dsn['status_read'] == 1) {
                                                    echo "<span class='label label-success'>Read</span>";
                                            }else{
                                                    echo "<span class='label label-danger'>Unread</span>";
                                            }
                                        ?></td>
                                        <td align="center">
                                            <a href="index.php?f=message&p=message&num=<?php echo $dsn['id_message']; ?>&action=viewMessage" style='cursor:pointer; text-decoration:none;' class="viewAsd" title="View"><i class="glyphicon glyphicon-eye-open"></i></a>
                                           
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
       <?php
	   
	   
    //================================= Halaman Utama Karyawan =================================
	}elseif($_GET['action'] == 'inbox') { 
    ?>
	
 
	 <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
           
        </div>
        <!-- /.col-lg-12 -->
            <div class="row">
            
          <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Menu Message 
              </div>
                    <div class="panel-body">
                     <a href="index.php?f=message&p=message&action=create" class="btn btn-primary btn-sm">Create Message</a><br />
                     <a href="index.php?f=message&p=message&action=inbox" class="btn btn-primary btn-sm">Inbox</a><br />
                     <a href="index.php?f=message&p=message&action=" class="btn btn-primary btn-sm">Sent</a>
              </div>
            </div>
                    </div>   
            
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Message Inbox</div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                   
                    <div class="table-responsive">
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-dsn">
                                <thead>
                                    <tr>
                                        <th width="304">Tanggal</th>
                                        <th width="327">Dari</th>
                                        <th width="412">Subject</th>
                                        <th width="128">Status</th>
                                        <th width="135">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDataMessageInbox($session_id) as $dsn){
								$sent_to=$dsn['sent_to'];
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $dsn['date_sent'];?></td>
                                      <td><?php echo $dsn['fullname']; ?>
                                            
                                      </td>
                                        <td><?php echo $dsn['subject']; ?></td>
                                        <td><?php 
                                            if($dsn['status_read'] == 1) {
                                                    echo "<span class='label label-success'>Read</span>";
                                            }else{
                                                    echo "<span class='label label-danger'>Unread</span>";
                                            }
                                        ?></td>
                                        <td align="center">
                                            <a href="index.php?f=message&p=message&num=<?php echo $dsn['id_message']; ?>&action=viewMessage" style='cursor:pointer; text-decoration:none;' class="viewAsd" title="View"><i class="glyphicon glyphicon-eye-open"></i></a>
                                           
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>
                    </div>
                </div>
                <!-- /.panel-body -->
                
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
       <?php  
	   
    }elseif($_GET['action'] == 'create') { 
    ?>
	
 
	 <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
           
        </div>
        <!-- /.col-lg-12 -->
  <div class="row">
  
  <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Menu Message 
              </div>
                    <div class="panel-body">
                     <a href="index.php?f=message&p=message&action=create" class="btn btn-primary btn-sm">Create Message</a><br />
                     <a href="index.php?f=message&p=datamessage&action=inbox" class="btn btn-primary btn-sm">Inbox</a><br />
                     <a href="index.php?f=message&p=datamessage&action=" class="btn btn-primary btn-sm">Sent</a>
              </div>
              
           
                                          
    </div>
                    </div>   
  
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Create Message</div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=message&p=message&action=" method="POST">
	                	<div class="row">
	                	  <div class="col-xs-6">
		                        <div class="form-group">
		                            <label class="col-sm-4 control-label" for="npm">Id Message</label>
                                            <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:50%" readonly="true" value="<?php echo $ido;?>" />
		                        </div>
		                        <div class="form-group">
		                            <label class="col-sm-4 control-label">Sender</label>
                                    <input name="namapengirim" type="text" class="input-block-level validate[required]" id="namapengirim" style="width:50%" value="<?php echo $session_nama; ?>" readonly="readonly" />
		                        	<input type="text" id="idpengirim" class="input-block-level validate[required]" name="idpengirim" style="width:50%" value="<?php echo $session_id; ?>" hidden=""  />
		                        </div>
	                        <div class="form-group">
                              <label class="col-sm-4 control-label">Sent To</label>
	                        	<input name="sent_to_name" type="text" class="input-block-level validate[required]" id="sent_to_name" style="width:50%" readonly="readonly" />
                                <input name="sent_to" type="text" class="input-block-level validate[required]" id="sent_to" style="width:50%" readonly="readonly" hidden=""  />
	                          </div>
		                        <div class="form-group">
	                              <label class="col-sm-4 control-label">Subject</label>
			                        	<input type="text" id="subject" class="input-block-level validate[required]" name="subject" style="width:50%" />
		                        	</div>
	                        	  
		                        </div>
                                 <div class="col-xs-6">
                                 <div class="form-group">
	                              <label class="col-sm-4 control-label">Date</label>
			                        	<input name="date" type="text" class="input-block-level validate[required]" id="date" style="width:50%" value="<?php echo date('Y-m-d H:i'); ?>" readonly="readonly" />
		                        	</div>
                                 </div>
	                        </div>
                            
                            <textarea class="ckeditor form-control validate[required]" cols="80" id="editor" name="editor" rows="10" style="width:70%"></textarea>
                            
                            </br>
                      
                           <font color="#FF0000">*Hanya untuk upload Foto &amp; PDF, Click (+) untuk menambah file dan (x) untuk menghapus file</font>
                           
                            <div class="upload_field">
							<div class="upload_img">
 <span class="add_more custom_span btn btn-primary">+</span> 
    <input class="uploadall" name="img_files[]" type="file" multiple="multiple">

                                    </div>
                                    </div>
                               
                          
                        <div class="form-actions">
                        	<input type="submit" class="btn btn-primary" name="SAVE_MESSAGE" value="Sent" />
                        </div>
				    </form>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
 
              <?php 
	   
    }elseif($_GET['action'] == 'viewMessage') { 
	$num=$_GET['num'];
	if($_GET['action'] == 'viewMessage'){
	$dataStatus= array(
					':num'=>$num,
				 ':session_id'=>$session_id
					);
	  $db->updateStatus($dataStatus); 
	}
		                	$view = $db->viewMessage($num);
							foreach($view as $d => $vals){
		                		
								}
								$view = $db->viewMessagePenerima($num);
							foreach($view as $d => $val){
		                		
								}

		                ?>

 
<br />
  <div class="row">
  
  <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Menu Message 
              </div>
                    <div class="panel-body">
                     <a href="index.php?f=message&p=message&action=create" class="btn btn-primary btn-sm">Create Message</a><br />
                     <a href="index.php?f=message&p=datamessage&action=inbox" class="btn btn-primary btn-sm">Inbox</a><br />
                     <a href="index.php?f=message&p=datamessage&action=" class="btn btn-primary btn-sm">Sent</a>
              </div>
              
            
               
    </div>
    * Arti tanda icon (<i class='glyphicon glyphicon-ok' style='color: red;' ></i>) adalah sudah terkirim dan belum dibaca oleh penerima  
    <br />
    * Arti tanda icon (<i class='glyphicon glyphicon-ok' style='color: blue;' ></i>) adalah sudah dibaca oleh penerima pesan
    
                                         
                                                   
                    </div>
                    
  
        <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    View Message </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=message&p=message&action=" method="POST">
                	  <div class="row">
	                	  <div class="col-xs-6">
		                        <div class="form-group">
		                            <label class="col-sm-4 control-label" for="npm">Id Message</label>
                                  <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:50%" readonly="true" value="<?php echo $num;?>"  hidden="" />: <?php echo $num;?>
		                        </div>
		                        <div class="form-group">
		                            <label class="col-sm-4 control-label">Sender</label>
                                    <input name="namapengirim" type="text" class="input-block-level validate[required]" id="namapengirim" style="width:50%" value="<?php echo $vals['fullname']; ?>" readonly="readonly" hidden="" />: <?php echo $vals['fullname']; ?>
		                        	<input type="text" id="idpengirim" class="input-block-level validate[required]" name="idpengirim" style="width:50%" value="<?php echo $vals['id_karyawan']; ?>" hidden="" />
		                        </div>
	                        <div class="form-group">
                              <label class="col-sm-4 control-label">Sent To</label>
	                        	<input name="sent_to_name" type="text" class="input-block-level validate[required]" id="sent_to_name" style="width:50%" readonly="readonly" value="<?php echo $val['fullname']; ?>" hidden="" />: <?php echo $val['fullname']; ?><input name="sent_to" type="text" class="input-block-level validate[required]" id="sent_to" style="width:50%" readonly="readonly" value="<?php echo $vals['sent_to']; ?>" hidden=""  />
                            </div>
	                        <div class="form-group">
                              <label class="col-sm-4 control-label">Subject</label>
		                        	<input name="subject" type="text" class="input-block-level validate[required]" id="subject" style="width:50%" readonly="readonly" value="<?php echo $vals['subject']; ?>" hidden="" />: <?php echo $vals['subject']; ?>
                        	</div>
                                <div class="form-group">
                              <label class="col-sm-4 control-label">Message</label>
                             
		                        	
	                        	</div>
	                        	  
                        </div>
                                 <div class="col-xs-6">
                                 <div class="form-group">
	                              <label class="col-sm-4 control-label">Date</label>
                                   <input type="text" id="datefirst" class="input-block-level validate[required]" name="datefirst" style="width:50%" value="<?php echo $vals['date_sent']; ?>" readonly="readonly"  hidden=""/>: <?php echo date('d-M-Y H:i', strtotime($vals['date_sent'])); ?>
	                        	   </div>  
                                 </div>
                               
                      </div>
                       
                      <div style="border:2px solid #06F; border-radius: 10px; padding:5px 5px 5px 5px; width: 500px; height: auto; text-align:left; " >
                       <?php echo $vals['text']; ?> <?php  if($vals['status_read'] == 1) {
                                                    echo "<i class='glyphicon glyphicon-ok' style='color: blue;' ></i>";
                                            }else{
                                                    echo "<i class='glyphicon glyphicon-ok' style='color: red;' ></i>";
                                            } ?>
                       </div>
                        </br>
                        <b>Attachment : </b><br />
                    <?php  $viewss = $db->viewMessagePhoto($num);
							foreach($viewss as $ds => $va){ 
							$filename=$va['filename'];
							$ext = end(explode('.', $filename));	
						if($ext=='jpeg' or $ext=='jpg' or $ext=='png'){ ?>
<a href="<?php echo $va['url']; ?>" onclick="window.open('<?php echo $va['url']; ?>', 'newwindow', 'width=800, height=500'); return false;"><img src='<?php echo $va['url']; ?>' alt="User Avatar" height="100" width="100"/></a>
						<?php	}else{ ?>
						
					<?php	}?>
                    
                    <br /><br />
                            

							<?php	}
							
							  $viewss = $db->viewMessagePhoto($num);
							foreach($viewss as $ds => $va){ 
							$filename=$va['filename'];
							$ext = end(explode('.', $filename));	
						if($ext=='pdf' or $ext=='doc' or $ext=='docx'){ ?>File 
<a href="<?php echo $va['url']; ?>" ><?php echo $filename; ?> </a> <br />
						<?php	}else{ ?>
						
					<?php	}?>
                    
                    
                            

							<?php	}
                      
                      ?>
                      </br>

           <?php foreach($db->tampilDataMessageReply($num) as $dsn){   
		   $idreply=$dsn['id_reply'];
		   ?>  
           <hr />
           <?php if($vals['sent_to']==$dsn['id_karyawan']){ ?>
         <div align="right">
         <?php }else{ } ?>
          <strong> Reply From : <?php echo $dsn['fullname']; ?> </br> <?php echo date('d-M-Y H:i', strtotime($dsn['date_sent'])); ?>  </strong>
           <?php if($vals['sent_to']==$dsn['id_karyawan']){ ?>
          <div style="border:2px solid #3FF; border-radius: 10px; padding:5px 5px 5px 5px; width:500px; height: auto; text-align:left;" >
         <?php }else{ ?>
		 <div style="border:2px solid #06F;  border-radius: 10px; padding:5px 5px 5px 5px; width:500px; height: auto; text-align:left;" >
		 <?php } ?>
       
       <?php echo $dsn['text']; ?> <?php  if($dsn['status_read'] == 1) {
                                                    echo "<i class='glyphicon glyphicon-ok' style='color: blue;' ></i>";
                                            }else{
                                                    echo "<i class='glyphicon glyphicon-ok' style='color: red;' ></i>";
                                            } ?>
      </div>
       </br>
       <b>Attachment : </b> </br>
       
           <?php  $vie = $db->viewMessagePhotoReply($num, $idreply);
							foreach($vie as $a => $v){ 
                       	$filename2=$v['filename'];
							$ext2 = end(explode('.', $filename2));	
						if($ext2=='jpg' or $ext2=='jpeg' or $ext2=='png'){ ?>
<a href="<?php echo $v['url']; ?>" onclick="window.open('<?php echo $v['url']; ?>', 'newwindow', 'width=800, height=500'); return false;"><img src='<?php echo $v['url']; ?>' alt="User Avatar" height="100" width="100"/></a>
						<?php	}else{ ?>
						
					<?php	} }
                    ?>
                    <br /><br />
                    <?php
                      $vie = $db->viewMessagePhotoReply($num, $idreply);
					foreach($vie as $a => $v){ 
                       	$filename2=$v['filename'];
							$ext2 = end(explode('.', $filename2));	
						if($ext2=='pdf' or $ext2=='PDF'){ ?>
						File <a href="<?php echo $url=$v['url']; ?>"><?php echo $filename2; ?> </a><br />
						<?php	}elseif($ext2=='docx' or $ext2=='doc' or $ext2=='xls'){ ?>
						File <a href="<?php echo $url=$v['url']; ?>"><?php echo $filename2; ?> </a><br />
					<?php	}
					 }?>
                      
                      
                      <?php if($vals['sent_to']==$dsn['id_karyawan']){ ?>
           </div>
           <?php }else{ } ?>
		<?php   }?>   
                      
                      
                         <hr />
                          <strong>REPLY MESSAGE</strong> </br>
<input type="text" id="idreply" class="input-block-level validate[required]" name="idreply" style="width:50%" readonly="true" value="<?php echo $idoe;?>" hidden=""  />

                      <textarea class="ckeditor form-control validate[required]" cols="80" id="editor" name="editor" rows="10" style="width:70%"></textarea>
                            
                            </br>
                      <font color="#FF0000">*Hanya untuk Foto &amp; PDF, Click (+) untuk menambah file dan (x) untuk menghapus file</font>
                           
                            <div class="upload_field">
							<div class="upload_img">
 <span class="add_more custom_span btn btn-primary">+</span><input class="uploadall" name="img_files[]" type="file" multiple="multiple">

                              </div>
                      </div>
                               
                          
                        <div class="form-actions">
                        	<input type="submit" class="btn btn-primary" name="REPLY_MESSAGE" value="Reply" />
                        </div>
				    </form>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
        

    </div>

    <!-- /.row -->
       <?php } ?>
    <?php   if(isset($_POST['SAVE_MESSAGE'])) {
			
			$id = $_POST['id'];
			$idpengirim = $_POST['idpengirim'];
			$sent_to = $_POST['sent_to'];
			$subject = $_POST['subject'];
			$editor=$_POST['editor'];
			$date=date('Y-m-d H:i');
			
			
			for ($i=0; $i<count($_FILES['img_files']['name']); $i++) {
       		$nama_file[$i] = $_FILES['img_files']['name'][$i];
	   		$uploadDir = "files/message/$id/";
			$url = $uploadDir.$nama_file[$i];
			if($nama_file[$i]==''){
			}else{
			if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
       	move_uploaded_file($_FILES['img_files']['tmp_name'][$i],$url);
		$dataUpload = array(
                                                                ':id'=>$id,
                                                                ':filename'=>$nama_file[$i],
                                                                ':url'=>$url,
                                                                ':tgl_upload'=>$date,
                                                            );
                                        $db->saveUpload($dataUpload);}
                                        
                                    
    }
			
				$dataMessage= array(
				
					':id'=>$id , 
					':idpengirim'=>$idpengirim, 
					':sent_to'=>$sent_to,
					':date'=>$date,
					':subject'=>$subject,
					':editor'=>$editor
					
					
					);
                     $save = $db->sentMessage($dataMessage);
				?>        
                                   
				<script>alert('Your data has been sent.');</script>
			<script>document.location.href='index.php?f=message&p=message&num=<? echo $id; ?>&action=viewMessage';</script><?php 
			
                
                //========================= Proses Edit Supplier ================================
		} ?>
    <?php   if(isset($_POST['REPLY_MESSAGE'])) {
			
			$id = $_POST['id'];
			$idreply = $_POST['idreply'];
			
			if($_POST['idpengirim']==$session_id){
			$idpengirim =$_POST['idpengirim'];
			$sent_to=$_POST['sent_to'];
			}else{
			$idpengirim =$session_id;;
			$sent_to=$_POST['idpengirim'];
			}
			$editor=$_POST['editor'];
			$date=date('Y-m-d H:i');
			$subject = $_POST['subject'];

			
			for ($i=0; $i<count($_FILES['img_files']['name']); $i++) {
       		$nama_file[$i] = $_FILES['img_files']['name'][$i];
	   		$uploadDir = "files/message/$id/";
			$url = $uploadDir.$nama_file[$i];
			
			if($nama_file[$i]==''){
			}else{
			if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
       	move_uploaded_file($_FILES['img_files']['tmp_name'][$i],$url);
		$dataUpload = array(									':idreply'=>$idreply,
                                                                ':id'=>$id,
                                                                ':filename'=>$nama_file[$i],
                                                                ':url'=>$url,
                                                                ':tgl_upload'=>$date,
                                                            );
                                        $db->saveUpload($dataUpload);  }
                                        
                                    
    }
			$dataMessage= array(
					':id'=>$id , 
					':idreply'=>$idreply,
					':idpengirim'=>$idpengirim, 
					':sent_to'=>$sent_to,
					':date'=>$date,
					':subject'=>$subject,
					':editor'=>$editor
					
					
					);
                     $save = $db->sentMessageReply($dataMessage);
				?>        
                                   
				<script>alert('Your data has been sent.');</script>
			<script>document.location.href='index.php?f=message&p=message&num=<? echo $id; ?>&action=viewMessage';</script><?php 
			
	}
                //========================= Proses Edit Supplier ================================
       ?>
<div id="dialog" title="Employee">
    <div class="table-responsive">
		<table class="table table-striped table-bordered table-hover" id="dataTables-pop">
		    <thead>
		        <tr>
		            <th>Fullname</th>
		            <th>Phone</th>
		            <th>Email</th>
		            <th>Job Title</th>
		            <th>Action</th>
		        </tr>
		    </thead>
		    <tbody>
				<?php
				foreach($db->tampilDataKaryawan() as $abc){
				?>               
				        <tr class="odd gradeX">
				            <td><?php echo $abc['fullname']; ?></td>
				            <td><?php echo $abc['no_telp']; ?></td>
				            <td><?php echo $abc['email']; ?></td>
				            <td><?php echo $db->jobTitleName($abc['id_job_title']); ?></td>
				            <td align="center">
				            	<a id="<?php echo $abc['id_karyawan']; ?>" class="btn btn-primary btn-xs" onClick="select(this.id,'<?php echo $abc['fullname']; ?>', '<?php echo $abc['no_telp']; ?>', '<?php echo $abc['email']; ?>')">select</a>
				           	</td>
				        </tr>
				<?php } ?>
		    </tbody>
		</table>
 </div>
</div>       
       
       <!-- ------------------------------------------- --><script>
	   
 CKEDITOR.replace( 'editor', {
	removePlugins: 'bidi,font,forms,flash,horizontalrule,iframe,justify,table,tabletools,smiley',
	removeButtons: 'Anchor,Underline,Strike,Subscript,Superscript,Image',
	format_tags: 'p;h1;h2;h3;pre;address'
} );
	   
jQuery(document).ready(function() {
        jQuery('#dataTables-dsn').dataTable({
        	"iDisplayLength": 10,
			"order": [[ 0, "asc" ]],
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });
	
	
	 jQuery(document).ready(function() {
        jQuery('#dataTables-pop').dataTable({
        	"iDisplayLength": 5,
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });
	
	
	
	
		$(function() {
		$( "#dialog" ).dialog({
			autoOpen: false,
			modal:true,
			width:800,
			show: {
				effect: "slide",
				duration: 900
			},
			hide: {
				effect: "slide",
				duration: 900
			}
		});

		$( "#sent_to_name" ).click(function() {
	         $( "#dialog" ).dialog( "open" );
		});
	});

	$( "#delete" ).click(function() {
        $('#asdos').val('');
    	$('#nama').val('');
	});
	function select(id,nama, telp, email) {
            // alert(val);
            $( "#dialog" ).dialog( "close" );
            $('#sent_to').val(id);
            $('#sent_to_name').val(nama);
            $('#telepon').val(telp);
            $('#email').val(email);
	 }
	</script>
    
    
    <script>
$(document).ready(function() {
$(".add_more").click(function() {
$('.upload_field').append('<div class="upload_img"><span class="remove custom_span btn btn-danger" >X</span><input class="upload" name="img_files[]" type="file" multiple="multiple" ></div>');
});
$('.row').on('click', '.remove', function() {
$(this).parent("div.upload_img,div.form-group").remove();
});
 

 
});
	 window.history.forward(); 
     function noBack(){
            window.history.forward();
        }
        
        $(document).ready(function(){
            $("#form-user").validationEngine({
                promptPosition : "bottomLeft"
            });
    });

    function noBack(){
            window.history.forward();
        }
        
        $(document).ready(function(){
            $("#form-asdos").validationEngine();
    });

    function noBack(){
            window.history.forward();
        }
        
function popup_printpajak(){
window.open('pages/message/viewpdf.php?url=<? echo $url; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
     
</script>