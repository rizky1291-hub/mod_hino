<?php

include("proses.php");
$db=new proses();
$query = $db->tampilData();
$auto = $db->autoComplete();
 
?>
   <?php 

    if($_GET['action'] == '') { 
    ?>


<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data User</h3>
              </div>
            
            <div class="card-body"><!-- /.box-body -->
            <a href="index.php?f=user&p=user&action=formAddUser" class="btn btn-primary btn-sm">Add</a><hr>
              <table class="table table-bordered table-striped" id="example1">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Privileges</th>
                                    <th>Action</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                        <?php
                        while($data = $query->fetch()){
                        ?>               
                                <tr class="odd gradeX">
                                    <td><?php echo $data['username']; ?></td>
                                    <td><?php echo $data['fullname']; ?></td>
                                    <td><?php echo $data['email']; ?></td>
                                    <td><?php echo $data['no_telp']; ?></td>
                                    <td><?php echo $data['nama_job_title']; ?></td>
                                    <td>
						  <a href="index.php?f=user&p=user&action=formAddUser&num=<?php echo $data['id_user']; ?>" class="btn btn-primary" >EDIT</a>				
									  <a style='cursor:pointer; text-decoration:none;' id='<?php echo $data['id_user']; ?>'  title="Delete" onClick='hapus(this.id)' class="btn btn-danger">Hapus</a>
                                    </td>
                                </tr>
                        <?php }
                                $query->closeCursor();
                         ?>
                            </tbody>
              </table>
            </div><!-- /.card-body -->
      </div> 
<!-- /.card -->
         
	


           
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Karyawan</h3>
              </div>
            
            <div class="card-body"><!-- /.box-body -->
              <a href="index.php?f=user&p=user&action=formAddAsd" class="btn btn-primary btn-sm">Add</a><hr>
              <table class="table table-bordered table-striped" id="example3">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Birth Date</th>
                                        <th>Address</th>
                                        <th>Job</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDataKaryawan() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $dsn['fullname']; ?></td>
                                        <td>
                                            <?php 
                                                    $time = strtotime($dsn['tgl_lahir']);
                                                    $date = date('d-M-Y', $time);
                                                    if($dsn['kota_lahir'] != "") {
                                                            echo $db->cityName($dsn['kota_lahir']).", ".$date; 
                                                    }
                                            ?>
                                      </td>
                                        <td width="30%"><?php echo $dsn['alamat']; ?></td>
                                        <td><?php echo $dsn['nama_job_title']; ?></td>
                                        <td><?php 
                                            if($dsn['status'] == 1) {
                                                    echo "<span class='label label-success'>Active</span>";
                                            }else{
                                                    echo "<span class='label label-danger'>Non-Active</span>";
                                            }
                                        ?></td>
                                        <td align="center">
										  <a href="index.php?f=user&p=user&action=formEditAsd&num=<?php echo $dsn['id_karyawan']; ?>" class="btn btn-primary" >EDIT</a>
											<a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_karyawan']; ?>' class="btn btn-danger" title="Delete" onClick='hapus2(this.id)' >Hapus</a>
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
              </table>
            </div><!-- /.box-body -->
            
      </div> <!-- /.box -->
         
	

    <?php 

    }elseif($_GET['action'] == 'formAddUser') { 
$num=$_GET['num'];
foreach($db->tampilDataUser($num) as $dsn){ }
    ?>
   
 

   <!-- Main content -->
<section class="content">
  
       <!-- HEADER -->
        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">Create User</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
<!-- form start -->
         
   <!-- /.content -->  
			<form id="quickForm" action="index.php?f=user&p=user&action=proAddUser" method="POST" class="form-horizontal">
			<div class="card-body">
            
              <div class="col-md-6">
				  
				   <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Full Name</label>
                                  <div class="col-sm-10">
	                            <input type="hidden" id="asdos" class="form-control input-sm  validate[required]" name="ID_KARYAWAN" value="<? echo $dsn['id_karyawan'];?>" readonly /> <input type="hidden" id="id" class="form-control input-sm  validate[required]" name="ID" value="<? echo $num;?>" readonly />
                                    <input type="text" id="nama" data-toggle="modal" data-target="#modal-lg" class="form-control input-sm  validate[required]" name="NAMA" value="<? echo $dsn['fullname'];?>" readonly />
                                </div>
                </div>
	                        <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Username</label>
                                <div class="col-sm-10">
	                        	<input type="text" id="username" class="form-control input-sm  validate[required]" name="USERNAME" value="<? echo $dsn['username'];?>" />
	                        	<span class="help-block" id="ok-user"style="display:none"><i class="glyphicon glyphicon-ok form-control input-sm -feedback" style="color:green"></i></span>
	                        	<span class="help-block" id="warning-user" style="display:none"><i class="glyphicon glyphicon-remove form-control input-sm -feedback" style="color:red"></i></span>
	                        	<span id="loading" style="display:none"><img src="images/loading.gif"></span>
	                        	<span id="msg"></span>
                                </div>
	                        </div>

	                        <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
<input type="password" name="PASSWORD" class="form-control" id="exampleInputPassword1" placeholder="Password">
	                        	
	                        </div>
                            </div>
	                        <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Confirm Password</label>
                                <div class="col-sm-10">
	                     <input type="password" id="confirm_password" class="form-control error" name="confirm_password"  />
	                    <span id="ok2"style="display:none"><i class="glyphicon glyphicon-ok form-control input-sm -feedback" style="color:green"></i></span>
	                    <span id="warning2" style="display:none"><i class="glyphicon glyphicon-remove form-control input-sm -feedback" style="color:red"></i></span>
	                        </div>
                            </div>
                        
	                        <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Phone</label>
                                 <div class="col-sm-10">
	                        	<input type="text" id="telepon" class="form-control input-sm  validate[required,custom[phone],maxSize[12]]" name="TELEPON"  value="<? echo $dsn['no_telp'];?>"  />
                                </div>
	                        </div>
	                        <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    <input type="text" id="email" class="form-control input-sm  validate[required,custom[email]]" name="EMAIL" readonly="true" value="<? echo $dsn['email'];?>"  />
	                        </div>
                            </div>
			  </div>
				<div class="col-md-6">
				  
				  
				</div>
				
				
	
    <div class="box-footer"><? if($num==''){ ?>
	                        	<button type="submit" class="btn btn-primary" name="SAVE" value="Save" />Save</button> <? }else{ ?>
<button type="submit" class="btn btn-primary" name="UPDATE" value="Update" />Update</button>
              </div> <? } ?>
         <!-- /.box --><!-- /.box-footer -->
  </form>
		  <!-- /.container-fluid -->
</div>
</section>

    <!-- /.content -->

	<?php }elseif($_GET['action'] == 'formAddAsd') { ?>
   <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Add </h4>
              </div>
              <div class="card-body">
				          <form enctype="multipart/form-data" id="form" action="index.php?f=user&p=user&action=proAddUser" method="POST">
	                	<div class="row">
		                	<div class="col-md-6">
		                        <div class="form-group row">
		                            <label class="col-sm-4 col-form-label" for="npm">Code Number</label>
                                            <input type="text" id="npm" class="form-control input-sm  validate[required]" name="NPM" style="width:50%" value="<?php echo $db->randomCode(); ?>" readonly="true" />
		                        </div>
		                        <div class="form-group row">
		                            <label class="col-sm-4 control-label">Firstname</label>
		                        	<input type="text" id="firstname" class="form-control input-sm  validate[required]" name="FIRSTNAME" style="width:50%" />
		                        </div>
		                        <div class="form-group row">
		                            <label class="col-sm-4 control-label">Lastname</label>
		                        	<input type="text" id="lastname" class="form-control input-sm  validate[required]" name="LASTNAME" style="width:50%" />
		                        </div>
		                        <div class="form-group row">
		                            <label class="col-sm-4 control-label">Job Title</label>
		                        	<select id="job-title" class="form-control input-sm  validate[required]" name="JOB_TITLE" style="width:50%">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->jobTitle() as $zxc) { ?>
                                                            <option value="<?php echo $zxc['id_job_title']; ?>"
                                                            <? if($session_jobT==$zxc['id_job_title']){ echo "selected";}?> >
                                                            <?php echo $zxc['nama_job_title']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        </div>
		                        <div class="form-group row">
		                            <label class="col-sm-4 control-label">Birth Place</label>
<!--		                            <span class="ui-widget">
		                        	<input type="text" id="kota" class="form-control input-sm  validate[required]" name="KOTA_LAHIR" style="width:50%" />
                                            </span>-->
                                            <select id="kota" class="form-control input-sm  validate[required]" name="KOTA_LAHIR" style="width:50%">
                                                <option value="">--Select--</option>
                                                <?php foreach($db->autoComplete() as $kt) { ?>
                                                        <option value="<?php echo $kt['kode_kota']; ?>"><?php echo $kt['nama_kota']; ?></option>
                                                <?php } ?>
                                            </select>
		                        </div>
		                        <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Tgl Lahir</label>
									<div class="col-sm-6">
										 <div class="input-group date" id="tanggal" data-target-input="nearest">
		                          <input name="TGL_LAHIR" id="TGL_LAHIR" type="text" class="form-control datetimepicker-input" data-target="#tanggal" data-toggle="datetimepicker"/>
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
										   </div></div>
									</div>
		                        </div>
		                        <div class="form-group  row">
		                            <label class="col-sm-4 control-label">Gender</label>
		                        	<label class="radio-inline">
									  	<input type="radio" name="JNS_KL" id="inlineRadio1" class="validate[required]" value="L"> Laki-laki
									</label>
									<label class="radio-inline">
									  	<input type="radio" name="JNS_KL" id="inlineRadio2" class="validate[required]" value="P"> Perempuan
									</label>
		                        </div>
								<div class="form-group  row">
		                            <label class="col-sm-4 control-label">Laporan</label>
		                        	<label class="checkbox-inline">
									  	<input type="checkbox" name="slipgaji" id="slipgaji" value="1">Slip Gaji
										
									</label>
									&nbsp;
									<label class="checkbox-inline">
									  	<input type="checkbox" name="jadwal" id="jadwal" value="1">Jadwal Karyawan
									</label>
									
		                        </div>
		                        <div class="form-group row">
		                            <label class="col-sm-4 control-label">Phone Number</label>
		                        	<input type="text" id="phone" class="form-control input-sm  validate[required,custom[phone]]" name="PHONE" style="width:50%" />
		                        </div>
                          </div>
		                        <div class="col-xs-6">
		                        	<div class="form-group row">
			                            <label class="col-sm-4 control-label">Email</label>
			                        	<input type="text" id="email" class="form-control input-sm  validate[required,custom[email]]" name="EMAIL" style="width:50%" />
		                        	</div>
		                        	<div class="form-group row">
			                            <label class="col-sm-4 control-label">Address</label>
			                        	<textarea id="address" class="form-control input-sm  validate[required]" name="ADDRESS" rows="6" style="width:60%"></textarea>
		                        	</div>
		                        	<div class="form-group row">
			                            <label class="col-sm-4 control-label">Join Date</label>
			                        	<input type="text" id="join" class="form-control input-sm  validate[required]" name="JOIN" style="width:50%" placeholder="Click here" readonly value="<?php echo date('Y-m-d'); ?>" />
		                        	</div>
		                        	<div class="form-group row">
			                            <label class="col-sm-4 control-label">Upload Photo (3x4)</label>
			                        	<input type="file" name="upload" id="upload" class="validate[required] upload" />
		                        	</div>
		                        </div>
	                        </div>
                        <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" name="SAVE_KARYAWAN" value="Save" />
                        </div>
				    </form>

              </div>
            </div>
          </div>
        </div>
     </div><!-- /.container-fluid -->
   </section>

<?php }elseif($_GET['action'] == 'formEditAsd') { ?>

   <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Edit Karyawan</h4>
              </div>
              <div class="card-body">
				<?php 
		                	$npm = $_GET['num'];
		                	// echo "aaaaaaaaaa".$_GET['num']; 
		                	$view = $db->viewProfile($npm);
		                	//print "<pre>".print_r($view, 1)."</pre>";
		                	foreach($view as $d => $vals){
		                		if($vals['tgl_lahir'] != "0000-00-00") {
									$str = strtotime($vals['tgl_lahir']); 
									$birthDate = date('Y-m-d',$str);
								}else{
									$birthDate = "";
								}

								if($vals['join_date'] != "0000-00-00") {
									$jo = strtotime($vals['join_date']);
									$join = date('Y-m-d', $jo);
								}else{
									$join = "";
								}
								if($vals['out_date'] != "0000-00-00") {
									$od = strtotime($vals['out_date']);
									$out = date('Y-m-d',$od);
								}else{
									$out = "";
								}
                                                                if(!empty($vals['id_code'])) {
                                                                    $id_code = $vals['id_code'];
                                                                }else{
                                                                    $id_code = $db->randomCode();
                                                                }
		                ?>
	                	<form enctype="multipart/form-data" id="form" action="index.php?f=user&p=user&action=proAddUser" method="POST">
	                	
							<div class="row">
		                	<div class="col-md-6">
								
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label" for="npm">ID Number</label>
		                            <input type="text" id="npm" class="form-control input-sm  validate[required]" name="ID_CODE" value="<?php echo $id_code;?>" style="width:50%" readonly />
		                        	<input type="hidden" id="id" name="ID_KARYAWAN" value="<?php echo $vals['id_karyawan']; ?>">
	                          </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Firstname</label>
		                        	<input type="text" id="firstname" class="form-control input-sm  validate[required]" name="FIRSTNAME" value="<?php echo $vals['firstname']; ?>" style="width:50%" />
	                          </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Lastname</label>
		                        	<input type="text" id="lastname" class="form-control input-sm  validate[required]" name="LASTNAME" value="<?php echo $vals['lastname']; ?>" style="width:50%" />
	                          </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Job Title</label>
		                        	<select id="job-title" class="form-control input-sm  validate[required]" name="JOB_TITLE" style="width:50%" >
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->jobTitle() as $jt) { ?>
                                                            <option value="<?php echo $jt['id_job_title']; ?>"
                                                            <?php if($jt['id_job_title'] == $vals['id_job_title']) {
                                                                            echo "selected";
                                                                    }?>
                                                            ><?php echo $jt['nama_job_title']; ?></option>
                                                    <?php } ?>
		                        	</select>
	                          </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Birth Place</label>
		                           
		                        	<select id="kota" class="form-control input-sm  validate[required]" name="KOTA_LAHIR" style="width:50%">
                                                <option value="">--Select--</option>
                                                    <?php foreach($db->autoComplete() as $kt) { ?>
                                                            <option value="<?php echo $kt['kode_kota']; ?>"
                                                            <?php 
                                                                if($kt['kode_kota'] == $vals['kota_lahir']) {
                                                                    echo "selected";
                                                                }
                                                            ?>        
                                                            ><?php echo $kt['nama_kota']; ?></option>
                                                    <?php } ?>
                                </select>
		                        	
	                          </div>
	                          
		                         <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Tgl Lahir</label>
									<div class="col-sm-6">
										 <div class="input-group date" id="tanggal" data-target-input="nearest">
		                          <input value="<?php echo $birthDate; ?>" name="TGL_LAHIR" id="TGL_LAHIR" type="text" class="form-control datetimepicker-input" data-target="#tanggal" data-toggle="datetimepicker"/>
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
										   </div></div>
									</div>
		                        </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Gender</label>
		                        	<label class="radio-inline">
									  	<input type="radio" name="JNS_KL" id="inlineRadio1" class="validate[required]" value="L" 
									  	<?php if($vals['gender'] == 'L'){ ?>
												checked 
										<?php } ?> /> Laki-laki
									</label>
									<label class="radio-inline">
									  	<input type="radio" name="JNS_KL" id="inlineRadio2" class="validate[required]" value="P" 
									  	<?php if($vals['gender'] == 'P'){ ?>
												checked 
										<?php } ?> /> Perempuan
									</label>
	                          </div>
								<div class="form-group  row">
		                            <label class="col-sm-4 control-label">Laporan</label>
		                        	<label class="checkbox-inline">
									  	<input type="checkbox" name="slipgaji" id="slipgaji" value="1" <? if($vals['stat_gaji']==1){ echo 'checked'; }else{ }?>>Slip Gaji
										
									</label>
									&nbsp;
									<label class="checkbox-inline">
									  	<input type="checkbox" name="jadwal" id="jadwal" value="1" <? if($vals['stat_jadwal']==1){ echo 'checked'; }else{ }?>>Jadwal Karyawan
									</label>
									
		                        </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Phone Number</label>
		                        	<input type="text" id="phone" class="form-control input-sm  validate[required,custom[phone]]" name="PHONE" value="<?php echo $vals['no_telp']; ?>" style="width:50%" />
	                          </div>
                          </div>
		                        <div class="col-md-6">
	                        	  <div class="form-group row">
			                            <label class="col-sm-4 control-label">Email</label>
			                        	<input type="text" id="email" class="form-control input-sm  validate[required,custom[email]]" name="EMAIL" value="<?php echo $vals['email']; ?>" style="width:50%" />
	                        	  </div>
	                        	  <div class="form-group row">
			                            <label class="col-sm-4 control-label">Address</label>
			                        	<textarea id="address" class="form-control validate[required]" name="ADDRESS" rows="6" style="width:60%"><?php echo $vals['alamat']; ?></textarea>
	                        	  </div>
	                        	  <div class="form-group row">
			                            <label class="col-sm-4 control-label">Join Date</label>
			                        	<input type="text" id="join" class="form-control input-sm  validate[required]" name="JOIN" style="width:50%" placeholder="Click here" value="<?php echo $join; ?>" readonly />
	                        	  </div>
	                        	  <div class="form-group row">
			                            <label class="col-sm-4 control-label">Out Date</label>
			                        	<input type="text" id="out" class="form-control input-sm " name="OUT" style="width:50%" placeholder="Click here" value="<?php echo $out; ?>" readonly />
	                        	  </div>
	                        	  <div class="form-group row">
                        		    <label class="col-sm-4 control-label">Upload Photo (3x4)</label>
			                            <?php if(!empty($vals['url'])) { ?>
		                					<img src='<?php echo $vals['url']; ?>' alt="User Avatar" width="100" height="100" class="img-thumbnail img-edit"/>
											<input type="hidden" name="URL" value="<?php echo $vals['url']; ?>" />
	                				  <?php }else{ ?>
										  <img src='files/no-photo.jpg' alt="User Avatar" width="100" height="100" class="img-thumbnail img-edit"/>
	                				  <?php } ?>
	                        	  </div>
	                        	  <div class="form-group row">
			                            <label class="col-sm-4 control-label"></label>
			                        	<input type="file" name="UPLOAD" id="upload" class="upload" />
	                        	  </div>
		                        </div>
                          </div>
                        <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" name="EDIT_ASDOS" value="Save" />
                        </div>
				    </form>
				    <?php } ?>            

              </div>
            </div>
          </div>
        </div>
     </div><!-- /.container-fluid -->
	   
	         <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">History Gaji Karyawan <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal-lg-gaji"> Tambah
                </button></h4> 
                 
              </div>
              <div class="card-body">
				
               <table class="table table-bordered table-striped" id="example">
                            <thead>
                                <tr>
                                    <th>Date Update</th>
                                    <th>Gaji Pokok</th>
                                    <th>Uang Makan</th>
                                    <th>BPJS Ketenagakerjaan</th>
                                    <th>Longshift</th>
									<th>Active</th>
                                </tr>
                            </thead>
                            <tbody>
                        <?php
                       
							foreach($db->viewGaji($npm) as $g){ 
                        ?>               
                                <tr class="odd gradeX">
									<td><?php echo $g['date_gaji']; ?></td>
                                    <td><?php echo number_format($g['gaji_pokok']); ?></td>
                                    <td><?php echo number_format($g['uang_makan']); ?></td>
                                    <td><?php echo number_format($g['bpjs_ketenagakerjaan']); ?></td>
                                    <td><?php echo number_format($g['longshift']); ?></td>
									<td><?php if($g['gaji_active']==0){ echo "Active"; } ?></td>
                                </tr>
                        <?php }
                               
                         ?>
                            </tbody>
              </table>
              </div>
				  
				
            </div>
          </div>
        </div>
     </div><!-- /.container-fluid -->
   </section>
	   
	<div class="modal fade" id="modal-lg-gaji">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Gaji Karyawan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <?php 
		                	
		                	$viewgaji = $db->viewGaji($npm);
		                	//print "<pre>".print_r($view, 1)."</pre>";
		                	foreach($viewgaji as $g => $gaji){
							}
		                ?>
	                	<form enctype="multipart/form-data" id="form" action="index.php?f=user&p=user&action=proAddUser" method="POST">
	                	
							<div class="row">
		                	<div class="col-md-6">
		                	 <div class="form-group row">
		                            <label class="col-sm-4 control-label">Gaji Pokok</label>
                        	   <input type="text" id="phone" class="form-control input-sm  validate[required,custom[phone]]" name="gajipokok" value="<?php echo $g['gaji_pokok']; ?>" style="width:50%" /><input type="text" id="num" class="" name="num" value="<?php echo $npm; ?>" style="width:50%" hidden="" />
								 <input type="text" id="idgaji" class="" name="idgaji" value="<?php echo $g['id_gaji']; ?>" style="width:50%" hidden="" />
								 
	                          </div>
	                          <div class="form-group row">
		                            <label class="col-sm-4 control-label">Uang Makan</label>
	                        	<input type="text" id="lastname" class="form-control input-sm  validate[required]" name="uangmakan" value="<?php echo $g['uang_makan']; ?>" style="width:50%" />
	                          </div>
								 <div class="form-group row">
		                            <label class="col-sm-4 control-label">BPJS Ketenagakerjaan</label>
	                        	<input type="text" id="bpjsketenagakerjaan" class="form-control input-sm  validate[required]" name="bpjsketenagakerjaan" value="<?php echo $g['bpjs_ketenagakerjaan']; ?>" style="width:50%" />
	                          </div>
	                         
		                       
	                          
	                          
								  <div class="form-group row">
			                            <label class="col-sm-4 control-label">Longshift</label>
			                        	<input type="text" id="email" class="form-control input-sm  validate[required,custom[email]]" name="longshift" value="<?php echo $g['longshift']; ?>" style="width:50%" />
	                        	  </div>
                          </div>
       
                 
							
            </div>
                   <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" name="SAVE_GAJI" value="Save" />
                        </div>
				    </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->   
	
    <?php
        //============================ View Karyawan ============================
        }elseif($_GET['action'] == 'viewAsd') {
        ?>

    <!-- Main content -->
<section class="content">
  
<!-- Main row --><!-- /.row (main row) -->
<div class="row">
<div class="col-xs-12">
          
<!-- /.box-header with-border -->
<div class="box box-primary">
            <div class="box-header with-border with-border">
              <h3 class="box-title">View Data Employee</h3>
            </div>
   <!-- /.content -->  
            <div class="box-body">
 <div class="row">
			<div class="col-lg-12">
	            <div class="panel panel-default">
	                <div class="panel-heading">
	                    View Staff Profile
	                </div>
	                <!-- /.panel-heading -->
	                <div class="panel-body">
	                	<?php 
		                	$id = $_GET['num'];
		                	// echo "aaaaaaaaaa".$_GET['num']; 
		                	$view = $db->viewProfile($id);
		                	//print "<pre>".print_r($view, 1)."</pre>";
		                	foreach($view as $d => $vals){
		                		if($vals['tgl_lhr'] != "0000-00-00") {
									$str = strtotime($vals['tgl_lahir']); 
									$birthDate = $db->cityName($vals['kota_lahir']).", ".date('d-M-Y',$str);
								}else{
									$birthDate = "-";
								}

								if($vals['join_date'] != "0000-00-00") {
									$jo = strtotime($vals['join_date']);
									$join = date('d-M-Y', $jo);
								}else{
									$join = "-";
								}
								if($vals['out_date'] != "0000-00-00") {
									$od = strtotime($vals['out_date']);
									$out = date('d-M-Y',$od);
								}else{
									$out = "-";
								}

								if($vals['jk'] == 'L') {
									$gen = "Male";
								}else{
									$gen = "Female";
								}

								if($vals['status'] == 1) {
									$stat = "<span class='label label-success'>Active</span>";
								}else{
									$stat = "<span class='label label-danger'>Non-Active</span>";
								}
		                ?>
		                	<a href="index.php?f=user&p=user&action=" class="btn btn-primary btn-sm">Back</a>
		                	<a href="index.php?f=user&p=user&num=<?php echo $id; ?>&action=formEditAsd" class="btn btn-success btn-sm">Edit</a><hr>
		                	<div class="col-xs-3">
			                		<div class="form-group">
			                			<?php if(!empty($vals['url'])) { ?>
		                					<img src='<?php echo $vals['url']; ?>' alt="User Avatar" class="img-thumbnail img-change"/>
		                				<?php }else{ ?>
											<img src='files/no-photo.jpg' alt="User Avatar" class="img-thumbnail img-change"/>
		                				<?php } ?>
	                				</div>
	                		</div>
	                		<div class="col-xs-9">
                                            <table class="table table-striped">
                                                    <tr>
                                                            <td width="20%">Full Name</td><td width="1%">:</td><td><?php echo $vals['fullname']; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td width="20%">Job Title</td><td width="1%">:</td><td><?php echo $db->jobTitleName($vals['id_job_title']); ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Birth Date</td><td>:</td><td><?php echo $birthDate ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Gender</td><td>:</td><td><?php echo $gen; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Phone</td><td>:</td><td><?php echo $vals['no_telp']; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Email</td><td>:</td><td><?php echo $vals['email']; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Address</td><td>:</td><td><?php echo $vals['alamat']; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Status</td><td>:</td><td><?php echo $stat; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Join Date</td><td>:</td><td><?php echo $join; ?></td>
                                                    </tr>
                                                    <tr>
                                                            <td>Resign</td><td>:</td><td><?php echo $out; ?></td>
                                                    </tr>
                                            </table>
                      </div>
		                <?php } ?>
	                </div>
	            </div>
	        </div>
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
    //=============================== Change Photo ===============================
    }elseif($_GET['action'] == 'changePhoto') {
    ?>
    <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
          
        </div>
    </div>
    <div class="row">
	<div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Change Photo
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="row">
                        <form enctype="multipart/form-data" id="form-upload" action="index.php?f=user&p=user&action=proAddUser" method="POST">
                            <div class="col-xs-6">
                                <div class="form-group">
                                    <?php if(!empty($photo)) { ?>
                                            <img src='<?php echo $photo; ?>' alt="User Avatar" class="img-thumbnail img-change"/>
                                    <?php }else{ ?>
                                            <img src='files/no-photo.jpg' alt="User Avatar" class="img-thumbnail img-change"/>
                                    <?php } ?>
                                </div>
                                <div class="form-group">
                                    <span style="float:left;width:40%">
                                        <input type="file" name="IMAGE" id="image" class="validate[required] upload file" />
                                        <input type="hidden" name="CODE" id="url" class="validate[required]" value="<?php echo $session_code; ?>" />
                                    </span>
                                    <span style="float:left">
                                        <input type="submit" class="btn btn-primary btn-xs" name="SAVE_PHOTO" value="Upload" />
                                    </span>
                                </div>
                            </div>
                        </form>
                    </div>
	        </div>
	    </div>
      </div>
    </div>

    <?php 
    }elseif($_GET['action'] == 'proAddUser') {
                //========================= Proses Add User ================================
		if(isset($_POST['SAVE'])){
			$pass = md5($_POST['PASSWORD']);
			$username = $_POST['USERNAME'];
			$id_karyawan = $_POST['ID_KARYAWAN'];
			$nama = $_POST['NAMA'];
			$email = $_POST['EMAIL'];
			$telpon = $_POST['TELEPON'];
			//$akses = $_POST['HAK_AKSES'];
			$active = '1';
			$create_date = date('Y-m-d H:i:s');

			if(!empty($pass) && !empty($username) && !empty($id_karyawan) && !empty($nama) && !empty($email) && !empty($telpon)) {
				$dataUser = array(
					':username'=>$username,
					':password'=>$pass,
					':id_karyawan'=>$id_karyawan,
					':email'=>$email,
					':telpon'=>$telpon,
					':active'=>$active,
					':create_id'=>$session_id,
					':create_date'=>$create_date,
				);
				$db->saveUser($dataUser);
	?>
    
   <script>alert('Your data has been save.');</script>
   <script>document.location.href='index.php?f=user&p=user&action=';</script>
<? }
}elseif(isset($_POST['UPDATE'])){
			$pass = md5($_POST['PASSWORD']);
			$username = $_POST['USERNAME'];
			$id_karyawan = $_POST['ID_KARYAWAN'];
			$id = $_POST['ID'];
			$nama = $_POST['NAMA'];
			$email = $_POST['EMAIL'];
			$telpon = $_POST['TELEPON'];
			
			
			$create_date = date('Y-m-d H:i:s');

			if(!empty($pass)) {
				$dataUser = array(
					':username'=>$username,
					':password'=>$pass,
					':id'=>$id,
					':create_date'=>$create_date
				);
				$db->updateUser($dataUser);
	?>
    
   <script>alert('Your data has been save.');</script>
   <script>document.location.href='index.php?f=user&p=user&action=';</script>
    <?php 
			}else{ ?>
				<div class="row">
                                    <div class="col-lg-6">
                                        <div class="alert alert-danger">
                                            Your request is failed, field can not be empty! Please try again.
                                        </div>
                                    </div>
   </div>
	 

<?php } ?>
</section>
<? } } ?>


<?php 

 if(isset($_POST['SAVE_GAJI'])) {
			$id_karyawan = $_POST['num'];
			$gajipokok = $_POST['gajipokok'];
			$uangmakan = $_POST['uangmakan'];
	 $bpjsketenagakerjaan = $_POST['bpjsketenagakerjaan'];
			$longshift = $_POST['longshift'];
			$create_date = date('Y-m-d H:i:s');
			
				$dataGaji = array(
				
					':id_karyawan'=>$id_karyawan , 
					':gajipokok'=>$gajipokok, 
					':uangmakan'=>$uangmakan,
					':bpjsketenagakerjaan'=>$bpjsketenagakerjaan,
					':longshift'=>$longshift,
					':create_date'=>$create_date
					
					);
                     $save = $db->saveGaji($dataGaji);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=user&p=user&action=formEditAsd&num=<? echo $id_karyawan; ?>';</script>
	 
	 <? }
if(isset($_POST['SAVE_KARYAWAN'])) {
			$npm = $_POST['NPM'];
			$firstname = $_POST['FIRSTNAME'];
			$lastname = $_POST['LASTNAME'];
			$name = $_POST['FIRSTNAME']." ".$_POST['LASTNAME'];
			$jobTitle = $_POST['JOB_TITLE'];
			$kota_lahir = $_POST['KOTA_LAHIR'];
			$tgl_lhr = $_POST['TGL_LAHIR'];
			$gender = $_POST['JNS_KL'];
			$phone = $_POST['PHONE'];
			$email = $_POST['EMAIL'];
			$address = $_POST['ADDRESS'];
			$join = $_POST['JOIN'];
	
	
	if($_POST['slipgaji']==1){
		$slipgaji = 1;
	}else{
		$slipgaji = 0;
	}
	if($_POST['jadwal']==1){
		$jadwal = 1;
	}else{
		$jadwal = 0;
	}
	
			$create_date = date('Y-m-d H:i:s');
	
			$nama_file = $_FILES['upload']['name'];
			$ukuran = $_FILES['upload']['size'];
			$tmp_file = $_FILES['upload']['tmp_name'];


			$uploadDir = "files/fp-asdos/$npm/";
			$url = $uploadDir.$nama_file;

			if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

			if(!empty($nama_file) && $ukuran <= 2048000) {
				$dataKaryawan = array(
					':no_id'=>$npm,
					':firstname'=>$firstname,
					':lastname'=>$lastname,
					':name'=>$name,
					':jobTitle'=>$jobTitle,
					':ttl'=>$kota_lahir,
					':tgl_lhr'=>$tgl_lhr,
					':jk'=>$gender,
					':no_telp'=>$phone,
					':email'=>$email,
					':alamat'=>$address,
					':status'=>'1',
					':join_date'=>$join,
					':create_id'=>$session_id,
					':create_date'=>$create_date,
					':slipgaji'=>$slipgaji,
					':jadwal'=>$jadwal
					
					);
                      $save = $db->saveKaryawan($dataKaryawan);
                        if($save){
                         move_uploaded_file($tmp_file,$url);
                                $dataUpload = array(
                                                                ':id_karyawan'=>$save,
                                                                ':filename'=>$nama_file,
                                                                ':url'=>$url,
                                                                ':tgl_upload'=>$create_date,
                                                            );
                                        $db->saveUpload($dataUpload);
                                        
                                    }
				?><script>alert('Your data has been save.');</script>
				<script>document.location.href='index.php?f=user&p=user&action=';</script><?php
			}else{ ?>
				<script>alert('File is failed or file is too large!!');</script>
				<script>document.location.href='index.php?f=user&p=user&action=formAddAsd';</script>
		<?php  
		
			}
		
			}elseif(isset($_POST['SAVE_PHOTO'])) {
			$nama_file = $_FILES['IMAGE']['name'];
			$tmp_file = $_FILES['IMAGE']['tmp_name'];
			$ukuran = $_FILES['IMAGE']['size'];
			$code = $_POST['CODE'];

			$uploadDir = "files/fp-asdos/$code/";
			$url = $uploadDir.$nama_file;

			if(!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }

			if(!empty($nama_file) && $ukuran <= 2048000){ 
                                unlink($photo);
				move_uploaded_file($tmp_file,$url);
				$db->editPhoto($session_id, $nama_file, $tmp_file, $url);
			?>
				<script>alert('Your image has been change.');</script>
				<script>document.location.href='index.php?f=user&p=user&action=changePhoto';</script>
		<?php }else{ ?>
			<script>alert('Please select image to upload!!');</script>
			<script>document.location.href='index.php?f=user&p=user&action=changePhoto';</script>
            <? }
	
}elseif(isset($_POST['EDIT_ASDOS'])) {
			$id_karyawan = $_POST['ID_KARYAWAN'];
			$id_code = $_POST['ID_CODE'];
			$firstname = $_POST['FIRSTNAME'];
			$lastname = $_POST['LASTNAME'];
			$name = $_POST['FIRSTNAME']." ".$_POST['LASTNAME'];
			$jobTitle = $_POST['JOB_TITLE'];
			$kota_lahir = $_POST['KOTA_LAHIR'];
			$tgl_lhr = $_POST['TGL_LAHIR'];
			$gender = $_POST['JNS_KL'];
			$phone = $_POST['PHONE'];
			$email = $_POST['EMAIL'];
			$address = $_POST['ADDRESS'];
			$join = $_POST['JOIN'];
			$out = $_POST['OUT'];
			$update_date = date('Y-m-d H:i:s');
			$url_old = $_POST['URL'];
			$nama_file = $_FILES['UPLOAD']['name'];
			$ukuran = $_FILES['UPLOAD']['size'];
			$tmp_file = $_FILES['UPLOAD']['tmp_name'];

		if($_POST['slipgaji']==1){
		$slipgaji = 1;
	}else{
		$slipgaji = 0;
	}
	if($_POST['jadwal']==1){
		$jadwal = 1;
	}else{
		$jadwal = 0;
	}
	
	
			if(empty($nama_file)) {
				$dataEdit = array(
								':id_karyawan'=>$id_karyawan,
								':id_code'=>$id_code,
								':firstname'=>$firstname,
								':lastname'=>$lastname,
								':fullname'=>$name,
								':jobTitle'=>$jobTitle,
								':kota_lahir'=>$kota_lahir,
								':tgl_lhr'=>$tgl_lhr,
								':gender'=>$gender,
								':phone'=>$phone,
								':email'=>$email,
								':address'=>$address,
								':join'=>$join,
								':out'=>$out,
								':update_id'=>$session_id,
								':update_date'=>$update_date,
								':slipgaji'=>$slipgaji,
								':jadwal'=>$jadwal
							);
				$db->editKaryawan($dataEdit); ?>
				<script>alert('Your data is updated.');</script>
				<script>document.location.href='index.php?f=user&p=user';</script>
			<?php }else{
				$data = array(
								':id_karyawan'=>$id_karyawan,
								':id_code'=>$id_code,
								':firstname'=>$firstname,
								':lastname'=>$lastname,
								':fullname'=>$name,
								':jobTitle'=>$jobTitle,
								':kota_lahir'=>$kota_lahir,
								':tgl_lhr'=>$tgl_lhr,
								':gender'=>$gender,
								':phone'=>$phone,
								':email'=>$email,
								':address'=>$address,
								':join'=>$join,
								':out'=>$out,
								':update_id'=>$session_id,
								':update_date'=>$update_date
							);
				if($db->editKaryawan($data)) {

                                    $uploadDir = "files/fp-asdos/$id_code/";
                                    $url = $uploadDir.$nama_file;

                                    if(!is_dir($uploadDir)) {
                                        mkdir($uploadDir, 0777, true);
                                    }

                                    if($ukuran <= 2048000){ 
											unlink($url_old);
                                            move_uploaded_file($tmp_file,$url);
                                            $db->editPhoto($id_karyawan, $nama_file, $tmp_file, $url);
                                    ?>
                                            <script>alert('Your data is updated.');</script>
                                            <script>document.location.href='index.php?f=user&p=user&num=<?php echo $id_karyawan; ?>&action=viewAsd';</script>
                    <?php 
                                }
                        }
		}
	}
 ?>


  <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Large Modal</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <table class="table table-bordered table-striped" id="example2">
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
				            	<a id="<?php echo $abc['id_karyawan']; ?>" class="btn btn-primary btn-sm" onClick="select(this.id,'<?php echo $abc['fullname']; ?>', '<?php echo $abc['no_telp']; ?>', '<?php echo $abc['email']; ?>')">select</a>
				           	</td>
				        </tr>
				<?php } ?>
		    </tbody>
				</table>
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->





<script>
      function hapus(id) {
    	// alert(blok);
        $( "#dialog-confirm" ).dialog({
			resizable: false,
			width:380,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=user&p=deleteUser',
	                data: {ID:id},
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
	    function hapus2(id) {
    	// alert(blok);
        $( "#dialog-confirm" ).dialog({
			resizable: false,
			width:380,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=user&p=deleteKaryawan',
	                data: {ID:id},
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

    function blokir(id,blok) {
    	// alert(blok);
        $( "#dialog-conf" ).dialog({
			resizable: false,
			width:380,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=user&p=blokirUser',
	                data: {ID:id, BLOK:blok},
	                type: 'POST',
	                success : function(data){
	                    $( "#dialog-conf" ).dialog( "close" );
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

    function blokirAsd(id,blok) {
    	// alert(blok);
        $( "#dialog-conf" ).dialog({
			resizable: false,
			width:380,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=user&p=blokirAsd',
	                data: {ID:id, BLOK:blok},
	                type: 'POST',
	                success : function(data){
	                    $( "#dialog-conf" ).dialog( "close" );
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

function select(id,nama, telp, email) {
            // alert(val);
            $("#modal-lg" ).modal('hide');
            $('#asdos').val(id);
            $('#nama').val(nama);
            $('#telepon').val(telp);
            $('#email').val(email);
	 }
	
	
	
	 
		 $('#tgl-lahir').datepicker({
        showAnim: 'fold',
        showOn: 'focus', 
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        yearRange: '-71:+1',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
        // onClose: function( selectedDate ){
        //     jQuery( '#dateTo' ).datepicker( "option", "minDate", selectedDate );
        // }
    });
 
	 



</script>
	

