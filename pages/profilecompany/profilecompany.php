<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == '') {
		
foreach($db->profileCompany() as $pc){
	
	}		
		
    ?>
   <form id="formtipekamar" action="index.php?f=profilecompany&p=profilecompany" method="POST" class="form-horizontal" enctype="multipart/form-data" >
<div class="card">
        <div class="card-body row">
          <div class="col-5 text-center d-flex align-items-center justify-content-center">
            <div class="">
				 <img src="<? echo $pc['profile_url']; ?>" width="150px" height="150px" />
              <h2><? echo $pc['profile_nama']; ?></h2>
				<p class="lead mb-5"><? echo $pc['profile_alamat']; ?></br><? echo $pc['profile_notelp']; ?></br><? echo $pc['profile_email']; ?>
              </p>
              
            </div>
          </div>

          <div class="col-7">
            <div class="form-group">
              <label for="inputName">Nama Company</label>
              <input type="text" id="namacompany" name="namacompany" class="form-control" value="<? echo $pc['profile_nama']; ?>" />
            </div>
            <div class="form-group">
              <label for="inputEmail">E-Mail</label>
              <input type="email" id="email" name="email" class="form-control" value="<? echo $pc['profile_email']; ?>" />
            </div>
            <div class="form-group">
              <label for="inputSubject">No Telp.</label>
              <input type="text" id="telp" name="telp" class="form-control" value="<? echo $pc['profile_notelp']; ?>" />
            </div>
            <div class="form-group">
              <label for="inputMessage">Alamat</label>
              <textarea id="alamat" name="alamat" class="form-control" rows="4"><? echo $pc['profile_alamat']; ?></textarea>
            </div>
			  <div class="form-group">
              <label for="inputMessage">Logo</label>
              <input type="file" name="logo" id="logo" class="form-control" />
            </div>
            <div class="form-group">
				<input type="submit" class="btn btn-primary" name="UPDATE" value="Update">
            </div>
          </div>
        </div>
      </div>
</form>
	<?php
        //============================ ELSE IF ============================
        }

        ?>

				
			
	<!-- /.LOGIC -->		
<? if(isset($_POST['UPDATE'])) {
			
			$namacompany = $_POST['namacompany'];
			$email = $_POST['email'];
			$telp = $_POST['telp'];
			$alamat = $_POST['alamat'];
			$namafile=$_FILES['logo']['name'];
			$ukuran = $_FILES['logo']['size'];
			$tmp_file = $_FILES['logo']['tmp_name'];
			$uploadDir = "files/profile/";
			$url = "$uploadDir$namafile";
			move_uploaded_file($tmp_file,$url);
				$data = array(
				
					':namacompany'=>$namacompany , 
					':email'=>$email,
					':telp'=>$telp,
					':alamat'=>$alamat,
					':namafile'=>$namafile,
					':url'=>$url
					);
			if($namafile==NULL){ 
			$save = $db->updateProfile2($data);
			}else{
                     $save = $db->updateProfile($data);
			}
				?>        
                                   
	
	<script>document.location.href='index.php?f=profilecompany&p=profilecompany';</script><?php 
			
                

		
		}	
   ?>
	 
 
	