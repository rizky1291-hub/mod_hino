<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == '') {
		
foreach($db->ppn() as $pc){
	
	}		
		
    ?>
   <form id="formtipekamar" action="index.php?f=ppn&p=ppn" method="POST" class="form-horizontal" enctype="multipart/form-data" >
<div class="card">

          <div class="col-7">
            <div class="form-group">
              <label for="inputName">PPN %</label>
              <input type="text" id="ppn" name="ppn" class="form-control" value="<? echo $pc['persentase_ppn']; ?>" />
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
			
			$ppn = $_POST['ppn'];
			
				$data = array(
				
					':ppn'=>$ppn
					
					);
			
			
                     $save = $db->updatePPN($data);
		
				?>        
                                   
	
	<script>document.location.href='index.php?f=ppn&p=ppn';</script><?php 
			
                

		
		}	
   ?>
	 
 
	