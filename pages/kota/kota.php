<?php

include("proses.php");
$db=new proses();


?>

    <?php 
    //================================= Halaman Utama  =================================
    if($_GET['action'] == '') { 
	
	$num = $_GET['num'];
	
	 foreach($db->tampilDataKotaEdit($num) as $ds){
		 $namakota=$ds['namakota'];
		 $kodekota=$ds['kodekota'];

	 
	 }
    ?>
   <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6">
            <div class="card">
              <div class="card-body">
                
                          <span class="form-group">
                 <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=kota&p=kota&action=" method="POST">
                  <input type="text" value="<?php echo $ds['nama_kota']; ?>" id="namakota" class="input-block-level validate[required]" name="namakota" style="width:50%" placeholder="Nama Kota" />
                  <input type="text" value="<?php echo $ds['kode_kota']; ?>" id="kodekota" class="input-block-level validate[required]" name="kodekota" style="width:50%" hidden="" />
                  
                  
                  <?php if($num==""){ ?>
                        <input type="submit" class="btn btn-primary" name="SAVE_KOTA" value="Save" />
                        <?php }else{ ?>
                        <input type="submit" class="btn btn-primary" name="UPDATE_KOTA" value="Update" />
                        <?php } ?>
                  </form></span>
                  <div class="table-responsive">
                          <hr />
                          <table class="table table-striped table-bordered table-hover" id="example2">
                                <thead>
                                    <tr>
                                        <th>No </th>
                  					<th>Kota</th>
                  <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
							$i='1';
                            foreach($db->tampilDataKota() as $dsn){
								
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i++; ?></td>
                                        <td>
                                            <?php echo $dsn['nama_kota']; ?>

                                      </td>
                                      <td align="center">
                                        
                                          <a href="index.php?f=kota&p=kota&num=<?php echo $dsn['kode_kota']; ?>&action=" title="Update" class="btn btn-primary">Edit</a> 

                                           <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['kode_kota']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a>
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>            </div>
              </div>
            </div>

          
          </div>
          <!-- /.col-md-6 -->
       

           
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
 

</section>

 

    <?php 
  
		
                //========================= Proses Add  ================================
		}if(isset($_POST['SAVE_KOTA'])) {
			
			$namakota = $_POST['namakota'];
			
				$dataKota= array(
					':namakota'=>$namakota		
					);
                     $save = $db->saveKota($dataKota);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=kota&p=kota&action=';</script><?php 
			
                
                //========================= Proses Edit Supplier ================================
		}elseif(isset($_POST['UPDATE_KOTA'])) {
			$kodekota = $_POST['kodekota'];
			$namakota = $_POST['namakota'];
	

				$editKota = array(
					
					':kodekota'=>$kodekota , 
					':namakota'=>$namakota
	
					);

				$save = $db->editKota($editKota);
								?>
								<script>alert('Your data has been update.');</script>
				<script>document.location.href='index.php?f=kota&p=kota';</script><?php
		}

?>


<script>
	// var $j = jQuery.noConflict();
    $(document).ready(function() {

        var table = $('#dataTables-user').dataTable({
        	"iDisplayLength": 5,
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });

    function hapus(id) {
        $( "#dialog-confirm" ).dialog({
			resizable: false,
			width:350,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=kota&p=deleteKota',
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
	                url : 'index.php?f=supplier&p=blokirSupplier',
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

    jQuery(document).ready(function() {
        jQuery('#dataTables-dsn').dataTable({
        	"iDisplayLength": 10,
			"order": [[ 1, 'desc' ]],
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });

    jQuery(document).ready(function() {
        jQuery('#dataTables-pop').dataTable({
        	"iDisplayLength": 5,
			"order": [[ 1, 'desc' ]],
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });

    var arrNama = <?php echo json_encode($auto); ?>;
	  $(document).ready(function() { 
	        $("#kota").autocomplete({
	          source: arrNama
	        });
	  });

	$(function() {
		$( "#dialog" ).dialog({
			autoOpen: false,
			modal:true,
			width:800,
			show: {
				effect: "blind",
				duration: 1000
			},
			hide: {
				effect: "explode",
				duration: 1000
			}
		});

		$( "#opener" ).click(function() {
	         $( "#dialog" ).dialog( "open" );
		});
	});

	$( "#delete" ).click(function() {
        $('#asdos').val('');
    	$('#nama').val('');
	});

	$( "#con-password" ).keyup(function() {
        var pass1 = $('#password').val();
        var pass2 = $('#con-password').val();
    	if(pass1 != pass2){
    		$('#warning1').show('500');
    		$('#warning2').show('500');
    		$('#ok1').hide();
    		$('#ok2').hide();
    	}else{
    		$('#warning1').hide();
    		$('#warning2').hide();
    		$('#ok1').show('500');
    		$('#ok2').show('500');
    	}
	});

	function select(id,nama, telp, email) {
            // alert(val);
            $( "#dialog" ).dialog( "close" );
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
        yearRange: '-35:+1',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
        // onClose: function( selectedDate ){
        //     jQuery( '#dateTo' ).datepicker( "option", "minDate", selectedDate );
        // }
    });

	 $('#join').datepicker({
        showAnim: 'fold',
        showOn: 'focus', 
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        yearRange: '-5:+3',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
    });

	 $('#out').datepicker({
        showAnim: 'fold',
        showOn: 'focus', 
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        yearRange: '-5:+3',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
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
        
        $(document).ready(function(){
            $("#form-upload").validationEngine();
    });
</script>