<?php

include("proses.php");
$db=new proses();

?>
 
    <?php 
    //=================================  =================================
if($_GET['action'] == 'jadwalkaryawan') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;
    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Jadwal Shift <? echo $aa; ?> - <? echo $bb; ?></h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=jadwal&p=karyawan&action=jadwalkaryawan&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" >
							 
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
						
							 
			      </div>
				  </div>
					
			  </form>
			    <hr>
				<table class="table table-bordered table-striped" id="example3">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Job</th>
                                        <th>08.00-16.00</th>
                                        <th>16.00-23.00</th>
                                        <th>23.00-08.00</th>
                                        <th>OFF</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilKaryawan() as $dsn){
								$idkaryawan=$dsn['id_karyawan'];
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $dsn['fullname']; ?></td>
                                        <td><?php echo $dsn['nama_job_title']; ?></td>
                                        <td align="center"><? foreach($db->tampilDetailShift1($idkaryawan, $aa, $bb) as $dt){ 
							echo $dt['shift1'];
						
							
							} ?></td>
                                        <td align="center"><? foreach($db->tampilDetailShift2($idkaryawan, $aa, $bb) as $dt){ 
							echo $dt['shift2'];
						
							
							} ?></td>
                                        <td align="center"><? foreach($db->tampilDetailShift3($idkaryawan, $aa, $bb) as $dt){ 
							echo $dt['shift3'];
						
							
							} ?></td>
                                        <td align="center"><? foreach($db->tampilDetailoff($idkaryawan, $aa, $bb) as $dt){ 
							echo $dt['off'];
						
							
							} ?></td>
                                        <td align="center">
										  <a href="index.php?f=jadwal&p=karyawan&action=inputjadwal&num=<?php echo $dsn['id_karyawan']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary" >EDIT</a>
											
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
              </table>
			  <a href="#" rel="noopener" onClick="popup_lamahari()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

 <? } if($_GET['action'] == 'inputjadwal') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$idkaryawan=$_GET['num'];
	$aaa=$aa;
	$bbb=$bb;
    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Jadwal Shift <? echo $aa; ?> - <? echo $bb; ?></h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=jadwal&p=karyawan&action=inputjadwal&num=<? echo $idkaryawan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" >
						<input type="text" class="form-control"  name="idkaryawan" id="idkaryawan" readonly="readonly" value="<? echo $idkaryawan; ?>" hidden="" >
							 
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
						
							 
			      </div>
				  </div>
					
			  </form>
				   <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-tipekamar">
                  Tambah
				</button>
			    <hr>
				<table class="table table-striped table-bordered table-hover" width="100%" id="">
                                <thead>
                                    <tr>
                    <th width="4%">No</th>
                    <th width="13%">Tanggal</th>
                    <th width="19%">Jadwal</th>
					<th width="30%">keterangan</th>
                  <th width="10%">Action</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilJadwalkaryawan($idkaryawan, $aa, $bb) as $dsn){ 
							
						
							
							
								
								$no++;
                            ?>        
									
                                    <tr class="odd gradeX">
										
                                      <td><?php echo $no; ?></td>
                                      <td><? echo $dsn['jadwal_tanggal']; ?></td>
                                        <td><?php echo $dsn['jadwal_jam']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['jadwal_keterangan']; ?></td>
					
					<td align="center">
                      <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_jadwal'];  ?>'  title="Delete" onClick='hapus(this.id)' class="btn btn-danger">Hapus</a>
                      </td>
                               	    </tr>
									  <?php 
							
							} 
									
									?>
			  
                          
                                </tbody>
              </table>
			  <a href="#" rel="noopener" onClick="popup_lamahari()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
              </div>
			  
			  				<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-tipekamar">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Isi Data Jadwal</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=jadwal&p=karyawan&action=inputjadwal&num=<? echo $idkaryawan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                           
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		               <input value="<? echo $today;?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly  />
		              
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                          <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
			   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Shift</label>
                          <div class="col-sm-8">
                           
							  <select id="jadwal_shift" class="form-control" name="jadwal_shift" >
								  	<? foreach($db->tampilShift() as $sf){ ?>
                           <option value="<?php echo $sf['shift_jam']; ?>" ><?php echo $sf['shift_keterangan']; ?> | <?php echo $sf['shift_jam']; ?></option>
				  <? } ?>
                                                
                  </select>
							  
							  
							   <input type="text" id="idkaryawan" class="form-control" name="idkaryawan" value="<? echo $idkaryawan; ?>" hidden=""  />
							   <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                          </div>
                </div>
				
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="6"></textarea>
                          </div>
                </div>
			
               
	
               
	
              
					
					
			</div>
			
			
			
				                     
				
			  </div>
			<div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="SAVE">Save changes</button>
            </div>
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
			  
			  
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>


<? }      	


     	if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$idkaryawan = $_POST['idkaryawan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
			$marketplace=$_POST['marketplace'];
                                       ?>

				<script>document.location.href='index.php?f=jadwal&p=karyawan&action=inputjadwal&num=<? echo $idkaryawan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>


<? } if(isset($_POST['PROSESFILTER2'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
		$marketplace=$_POST['marketplace'];
                                       ?>

				<script>document.location.href='index.php?f=laporan&p=laporanhotel&action=rupiah&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&reg=<? echo $marketplace;?>';</script>
<? } ?>
	
	
	<? if(isset($_POST['SAVE'])) {
			$sortir = $_POST['sortir2'];
			$idkaryawan = $_POST['idkaryawan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
			$idkaryawan = $_POST['idkaryawan'];
			$tanggal = $_POST['tanggal'];
			$jadwal_shift = $_POST['jadwal_shift'];
			$keterangan = $_POST['keterangan'];
				$dataShift = array(
					':idkaryawan'=>$idkaryawan , 
					':tanggal'=>$tanggal , 
					':jadwal_shift'=>$jadwal_shift,
					':keterangan'=>$keterangan
					);
                     $save = $db->saveJadwal($dataShift);
		
				    
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=jadwal&p=karyawan&action=inputjadwal&num=<? echo $idkaryawan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script><?php 
} ?>

 <script>
   function hapus(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					$.ajax({
	                url : 'index.php?f=jadwal&p=delete',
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
	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_lamahari(){
window.open('pages/laporan/laporanhotel-lamahari.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
		function popup_rupaih(){
window.open('pages/laporan/laporanhotel-rupiah.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>