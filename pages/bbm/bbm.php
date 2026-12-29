<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == '') {
		
foreach($db->bbm() as $pc){
	
	}		
		
    ?>
   <form id="formtipekamar" action="index.php?f=bbm&p=bbm" method="POST" class="form-horizontal" enctype="multipart/form-data" >
<div class="card">

          <div class="col-7">
            <div class="form-group">
              <label for="inputName">HARGA BBM</label>
              <input type="text" id="bbm" name="bbm" class="form-control" value="<? echo $pc['harga_bbm']; ?>" />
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
			
			$bbm = $_POST['bbm'];
			
				$data = array(
				
					':bbm'=>$bbm
					
					);
			
			
                     $save = $db->updateBBM($data);
		
				?>        
                                   
	
	<script>document.location.href='index.php?f=bbm&p=bbm';</script><?php 
			
                

		
		}	
   ?>
	 
 
	