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




<?php 
    //================================= Halaman Utama Karyawan =================================
    if($_GET['action'] == '') { 
    ?>
    <section class="content-header">
      <h1>Message Send message with user<small></small> </h1>
     
    </section>

    <!-- Main content -->
<section class="content">
  

<!-- Main row --><!-- /.row (main row) -->
<div class="row">


<div class="col-md-3">
          <a href="index.php?f=message&p=datamessage&action=create" class="btn btn-primary btn-block margin-bottom">Compose</a>

          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Folders</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="index.php?f=message&p=datamessage&action=inbox"><i class="fa fa-inbox"></i> Inbox
                  <span class="label label-primary pull-right">12</span></a></li>
                <li class="active"><a href="index.php?f=message&p=datamessage&action="><i class="fa fa-envelope-o"></i> Sent</a></li>
                <li><a href="#"><i class="fa fa-file-text-o"></i> Drafts</a></li>
                <li><a href="#"><i class="fa fa-filter"></i> Junk <span class="label label-warning pull-right">65</span></a>
                </li>
                <li><a href="#"><i class="fa fa-trash-o"></i> Trash</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /. box -->
          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Labels</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="#"><i class="fa fa-circle-o text-red"></i> Important</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-yellow"></i> Promotions</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-light-blue"></i> Social</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
    </div>

<div class="col-md-9">
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Sent</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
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
                                            <a href="index.php?f=message&p=datamessage&num=<?php echo $dsn['id_message']; ?>&action=viewMessage" style='cursor:pointer; text-decoration:none;' class="viewAsd" title="View"><i class="glyphicon glyphicon-eye-open"></i></a>
                                           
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
    //================================= Halaman Utama Karyawan =================================
	}elseif($_GET['action'] == 'inbox') { 
    ?>
    <section class="content-header">
      <h1>Message Send message with user<small></small> </h1>
     
    </section>

    <!-- Main content -->
<section class="content">
  

<!-- Main row --><!-- /.row (main row) -->
<div class="row">


<div class="col-md-3">
          <a href="index.php?f=message&p=datamessage&action=create" class="btn btn-primary btn-block margin-bottom">Compose</a>

          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Folders</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li class="active"><a href="index.php?f=message&p=datamessage&action=inbox"><i class="fa fa-inbox"></i> Inbox
                  <span class="label label-primary pull-right">12</span></a></li>
                <li ><a href="index.php?f=message&p=datamessage&action="><i class="fa fa-envelope-o"></i> Sent</a></li>
                <li><a href="#"><i class="fa fa-file-text-o"></i> Drafts</a></li>
                <li><a href="#"><i class="fa fa-filter"></i> Junk <span class="label label-warning pull-right">65</span></a>
                </li>
                <li><a href="#"><i class="fa fa-trash-o"></i> Trash</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /. box -->
          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Labels</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="#"><i class="fa fa-circle-o text-red"></i> Important</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-yellow"></i> Promotions</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-light-blue"></i> Social</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
    </div>

<div class="col-md-9">
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Inbox</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
            <div class="table-responsive mailbox-messages">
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
                                            <a href="index.php?f=message&p=datamessage&num=<?php echo $dsn['id_message']; ?>&action=viewMessage" style='cursor:pointer; text-decoration:none;' class="viewAsd" title="View"><i class="glyphicon glyphicon-eye-open"></i></a>
                                           
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>
             </div>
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
	   
    }elseif($_GET['action'] == 'create') { 
    ?>
	
    <section class="content-header">
      <h1>Message Send message with user<small></small> </h1>
     
    </section>

    <!-- Main content -->
<section class="content">
  

<!-- Main row --><!-- /.row (main row) -->
<div class="row">


<div class="col-md-3">
          <a href="index.php?f=message&p=datamessage&action=create" class="btn btn-primary btn-block margin-bottom">Compose</a>

          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Folders</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="index.php?f=message&p=datamessage&action=inbox"><i class="fa fa-inbox"></i> Inbox
                  <span class="label label-primary pull-right">12</span></a></li>
                <li><a href="index.php?f=message&p=datamessage&action="><i class="fa fa-envelope-o"></i> Sent</a></li>
                <li><a href="#"><i class="fa fa-file-text-o"></i> Drafts</a></li>
                <li><a href="#"><i class="fa fa-filter"></i> Junk <span class="label label-warning pull-right">65</span></a>
                </li>
                <li><a href="#"><i class="fa fa-trash-o"></i> Trash</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /. box -->
          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Labels</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="#"><i class="fa fa-circle-o text-red"></i> Important</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-yellow"></i> Promotions</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-light-blue"></i> Social</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
    </div>

<div class="col-md-9">
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Compose</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=message&p=datamessage&action=" method="POST">
	                	
	                	 
		                        <div class="form-group">
		                          
                                            <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:50%" readonly="true" value="<?php echo $ido;?>" hidden=""  />
		                        </div>
                                  <div class="form-group">
                <input name="sent_to_name" type="text" class="form-control validate[required]" id="sent_to_name" placeholder="To:">
                <input name="sent_to" type="text" class="input-block-level validate[required]" id="sent_to" style="width:50%" readonly="readonly" value=""  hidden=""/>
              </div>
              <div class="form-group">
                <input type="text" id="subject" class="form-control validate[required]" name="subject" placeholder="Subject:">
              </div>
		                        <div class="form-group">
		                            
                                    <input name="namapengirim" type="text" class="input-block-level validate[required]" id="namapengirim" style="width:50%" value="<?php echo $session_nama; ?>" readonly="readonly" hidden=""/>
		                        	<input type="text" id="idpengirim" class="input-block-level validate[required]" name="idpengirim" style="width:50%" value="<?php echo $session_id; ?>" hidden=""  />
		                        </div>
	                       
		                      
		                       
                                 <div class="form-group">
	                             
			                        	<input name="date" type="text" class="input-block-level validate[required]" id="date" style="width:50%" value="<?php echo date('Y-m-d H:i'); ?>" readonly="readonly" hidden="" />
		                        	</div>
                                 
	                        <div class="form-group">
                            <textarea id="editor" name="editor"  class="form-control" style="height: 300px">
                            </textarea>
                            </div>
                            
                            
                            </br>
                      
                          
                           
                 <div class="form-group">
                 <div class="upload_field">
                 <div class="upload_img">
                 <span class="add_more custom_span btn btn-primary">+</span><div class="btn btn-default btn-file">
                  <i class="fa fa-paperclip"></i> Attachment <input class="uploadall" name="img_files[]" type="file" multiple="multiple">
                </div> 
                </div>
            </div>
          <p class="help-block">*Max. 32MB</p>
           <p class="help-block">*Hanya untuk upload Foto &amp; PDF, Click (+) untuk menambah file dan (x) untuk menghapus file</p>
                         
                               
                          
                        <div class="box-footer">
                        	
                             <div class="pull-right">
                <button type="button" class="btn btn-default"><i class="fa fa-pencil"></i> Draft</button>
                <button type="submit" class="btn btn-primary" name="SAVE_MESSAGE"><i class="fa fa-envelope-o"></i> Send</button>
              </div>
              <button type="submit" class="btn btn-default"><i class="fa fa-times"></i> Discard</button>
                        </div>
				    </form>
                           
             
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

    <section class="content-header">
      <h1>Message Send message with user<small></small> </h1>
     
    </section>

    <!-- Main content -->
<section class="content">
  

<!-- Main row --><!-- /.row (main row) -->
<div class="row">


<div class="col-md-3">
          <a href="index.php?f=message&p=datamessage&action=create" class="btn btn-primary btn-block margin-bottom">Compose</a>

          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Folders</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="index.php?f=message&p=datamessage&action=inbox"><i class="fa fa-inbox"></i> Inbox
                  <span class="label label-primary pull-right">12</span></a></li>
                <li><a href="index.php?f=message&p=datamessage&action="><i class="fa fa-envelope-o"></i> Sent</a></li>
                <li><a href="#"><i class="fa fa-file-text-o"></i> Drafts</a></li>
                <li><a href="#"><i class="fa fa-filter"></i> Junk <span class="label label-warning pull-right">65</span></a>
                </li>
                <li><a href="#"><i class="fa fa-trash-o"></i> Trash</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /. box -->
          <div class="box box-solid">
            <div class="box-header with-border">
              <h3 class="box-title">Labels</h3>

              <div class="box-tools">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body no-padding">
              <ul class="nav nav-pills nav-stacked">
                <li><a href="#"><i class="fa fa-circle-o text-red"></i> Important</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-yellow"></i> Promotions</a></li>
                <li><a href="#"><i class="fa fa-circle-o text-light-blue"></i> Social</a></li>
              </ul>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
    </div>

<div class="col-md-9">
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Read Message</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=message&p=datamessage&action=" method="POST">
                    
                    <div class="mailbox-read-info">
                <h3><?php echo $vals['subject']; ?></h3>
                <h5>From: <?php echo $vals['fullname']; ?>
                  <span class="pull-right"><?php echo date('d-M-Y H:i', strtotime($vals['date_sent'])); ?></span></h5>
              </div>
                    
                	  <div class="row">
	                	  <div class="col-xs-6">
		                        <div class="form-group">
		                            
                                  <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:50%" readonly="true" value="<?php echo $num;?>"  hidden="" />
		                        </div>
		                        <div class="form-group">
		                     
                                    <input name="namapengirim" type="text" class="input-block-level validate[required]" id="namapengirim" style="width:50%" value="<?php echo $vals['fullname']; ?>" readonly="readonly" hidden="" />
		                        	<input type="text" id="idpengirim" class="input-block-level validate[required]" name="idpengirim" style="width:50%" value="<?php echo $vals['id_karyawan']; ?>" hidden="" />
		                        </div>
	                        <div class="form-group">
                              
	                        	<input name="sent_to_name" type="text" class="input-block-level validate[required]" id="sent_to_name" style="width:50%" readonly="readonly" value="<?php echo $val['fullname']; ?>" hidden="" /><input name="sent_to" type="text" class="input-block-level validate[required]" id="sent_to" style="width:50%" readonly="readonly" value="<?php echo $vals['sent_to']; ?>" hidden=""  />
                            </div>
	                        <div class="form-group">
                              
		                        	<input name="subject" type="text" class="input-block-level validate[required]" id="subject" style="width:50%" readonly="readonly" value="<?php echo $vals['subject']; ?>" hidden="" />
                        	</div>
                              
                        </div>
                                 <div class="col-xs-6">
                                 <div class="form-group">
	                             
                                   <input type="text" id="datefirst" class="input-block-level validate[required]" name="datefirst" style="width:50%" value="<?php echo $vals['date_sent']; ?>" readonly="readonly"  hidden=""/> 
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
                        
                <div class="box-footer">
              <ul class="mailbox-attachments clearfix">
              
                <?php  $viewss = $db->viewMessagePhoto($num);
			foreach($viewss as $ds => $va){ 
							$filename=$va['filename'];
							$ext = end(explode('.', $filename));	
						if($ext=='jpeg' or $ext=='jpg' or $ext=='png'){ ?>
               <li>
                  <span class="mailbox-attachment-icon has-img"><img src="<?php echo $va['url']; ?>" alt="Attachment" ></span>

                  <div class="mailbox-attachment-info">
                    <a href="<?php echo $va['url']; ?>" onclick="window.open('<?php echo $va['url']; ?>', 'newwindow', 'width=800, height=500'); return false;" class="mailbox-attachment-name"><i class="fa fa-camera"></i> <?php echo $filename; ?></a>
                        <span class="mailbox-attachment-size">
                          1.9 MB
                          <a href="<?php echo $va['url']; ?>" class="btn btn-default btn-xs pull-right"><i class="fa fa-cloud-download"></i></a>
                        </span>
                  </div>
                </li>          

						<?php	}elseif($ext=='pdf' or $ext=='doc' or $ext=='docx'){ ?>
                <li>
                  <span class="mailbox-attachment-icon"><i class="fa fa-file-pdf-o"></i></span>

                  <div class="mailbox-attachment-info">
                    <a href="<?php echo $va['url']; ?>" class="mailbox-attachment-name"><i class="fa fa-paperclip"></i> <?php echo $filename; ?></a>
                        <span class="mailbox-attachment-size">
                          1,245 KB
                          <a href="<?php echo $va['url']; ?>" class="btn btn-default btn-xs pull-right"><i class="fa fa-cloud-download"></i></a>
                        </span>
                  </div>
                </li>         
                        
                        
					<?php	}
							}?>
              
                
                
               
              </ul>
            </div>
            <!-- /.box-footer -->
           
                
                            

					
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
        <div class="box-footer">
              <ul class="mailbox-attachments clearfix">
      
       
           <?php  $vie = $db->viewMessagePhotoReply($num, $idreply);
							foreach($vie as $a => $v){ 
                       	$filename2=$v['filename'];
							$ext2 = end(explode('.', $filename2));	
						if($ext2=='jpg' or $ext2=='jpeg' or $ext2=='png'){ ?>
  <li>
                  <span class="mailbox-attachment-icon has-img"><img src="<?php echo $v['url']; ?>" alt="Attachment" ></span>

                  <div class="mailbox-attachment-info">
                    <a href="<?php echo $v['url']; ?>" onclick="window.open('<?php echo $v['url']; ?>', 'newwindow', 'width=800, height=500'); return false;" class="mailbox-attachment-name"><i class="fa fa-camera"></i> <?php echo $filename2; ?></a>
                        <span class="mailbox-attachment-size">
                          1.9 MB
                          <a href="<?php echo $v['url']; ?>" class="btn btn-default btn-xs pull-right"><i class="fa fa-cloud-download"></i></a>
                        </span>
                  </div>
                </li>         
						<?php	}elseif($ext2=='pdf' or $ext2=='doc' or $ext2=='docx' or $ext2=='PDF'){ ?>
 <li>
                  <span class="mailbox-attachment-icon"><i class="fa fa-file-pdf-o"></i></span>

                  <div class="mailbox-attachment-info">
                    <a href="<?php echo $v['url']; ?>" class="mailbox-attachment-name"><i class="fa fa-paperclip"></i> <?php echo $filename2; ?></a>
                        <span class="mailbox-attachment-size">
                          1,245 KB
                          <a href="<?php echo $v['url']; ?>" class="btn btn-default btn-xs pull-right"><i class="fa fa-cloud-download"></i></a>
                        </span>
                  </div>
                </li>         		
					<?php	} }
                    ?>
               
              </ul>
            </div>
                   
           
           
           
            <?php if($vals['sent_to']==$dsn['id_karyawan']){ ?>
            </div>
           <?php }else{ } ?>
		<?php   }?>   
                      
                      
                         <hr />
                          <strong>REPLY MESSAGE</strong> </br>
<input type="text" id="idreply" class="input-block-level validate[required]" name="idreply" style="width:50%" readonly="true" value="<?php echo $idoe;?>" hidden=""  />

                      <textarea class="form-control validate[required]"  id="editor" name="editor"  style="height: 300px"></textarea>
                            
                            </br>
                     <div class="form-group">
                 <div class="upload_field">
                 <div class="upload_img">
                 <span class="add_more custom_span btn btn-primary">+</span><div class="btn btn-default btn-file">
                  <i class="fa fa-paperclip"></i> Attachment <input class="uploadall" name="img_files[]" type="file" multiple="multiple">
                </div> 
                </div>
            </div>
          <p class="help-block">*Max. 32MB</p>
           <p class="help-block">*Hanya untuk upload Foto &amp; PDF, Click (+) untuk menambah file dan (x) untuk menghapus file</p>
                          
                          
                        <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" name="REPLY_MESSAGE" value="Reply" />
                        </div>
				    </form>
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
	   
    }?>
    

 <div id="dialog" title="Employee">
   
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
			<script>document.location.href='index.php?f=message&p=datamessage&num=<? echo $id; ?>&action=viewMessage';</script><?php 
			
                
                //========================= Proses Edit Supplier ================================
		} 
     if(isset($_POST['REPLY_MESSAGE'])) {
			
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
			<script>document.location.href='index.php?f=message&p=datamessage&num=<? echo $id; ?>&action=viewMessage';</script><?php 
			
	}
                //========================= Proses Edit Supplier ================================
       ?>

<script>
jQuery(document).ready(function() {
        jQuery('#dataTables-dsn').dataTable({
        	"iDisplayLength": 10,
			"order": [[ 0, "desc" ]],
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
	
	
$(document).ready(function() {
$(".add_more").click(function() {
$('.upload_field').append('<div class="upload_img"><span class="remove custom_span btn btn-danger" >X</span><div class="btn btn-default btn-file"><i class="fa fa-paperclip"></i> Attachment<input class="upload" name="img_files[]" type="file" multiple="multiple" ></div></div>');
});
$('.row').on('click', '.remove', function() {
$(this).parent("div.upload_img,div.btn btn-default btn-file").remove();
});
});	


  $(function () {
    //Add text editor
    $("#editor").wysihtml5();
  });
  

</script>
