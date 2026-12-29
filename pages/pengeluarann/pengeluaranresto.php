<?php

include("proses.php");
$db=new proses();
$jenis="PRS-";
$view = $db->viewIdpengeluaranHotel();			
foreach($view as $d => $kode){
}

$kdMax = $kode['pengeluaranresto_id'];
$noUrut = (int) substr($kdMax,4, 11);
$noUrut++;
$ido = $jenis . sprintf("%010s", $noUrut);
?>

   <?php 

    if($_GET['action'] == '') {
		$today=date('Y-m-d');
							$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    ?>
   

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">PENGELUARAN RESTAURANT</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
			
			<div class="card-body">
				<form id="prosesfilter" action="index.php?f=pengeluaran&p=pengeluaranresto&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" >
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
						
							 
				    </div>
					
			  </form>
					</br>
			</div>
				 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-tipekamar">
                  Tambah
						</button>
				
				
			<table class="table table-striped table-bordered table-hover" width="100%" id="">
                                <thead>
                                    <tr>
                                      <th width="4%">No</th>
                                      <th width="13%">Tanggal</th>
                                        <th width="19%">Jenis pengeluaran</th>
<th width="30%">keterangan</th>
                  					<th width="5%">Qty</th>
                  <th>Harga</th>
                  <th width="9%">Total</th>
                  <th width="10%">Action</th>
                  <th width="10%">Bukti</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->dataPengeluaranresto($aa, $bb) as $dsn){
								
								$no++;
                            ?>               
                                    <tr class="odd gradeX">
                                      <td><?php echo $no; ?></td>
                                      <td><? echo $dsn['pengeluaranresto_tanggal']; ?></td>
                                        <td><?php echo $dsn['pengeluaranresto_jenis']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['pengeluaranresto_keterangan']; ?></td>
					
					<td><?php echo $dsn['pengeluaranresto_qty']; ?></td>

                                      
                                      <td width="10%">Rp. <?php echo number_format($dsn['pengeluaranresto_harga']); ?></td>
                                      <td align="center">Rp. <?php echo number_format($tot=$dsn['pengeluaranresto_harga']*$dsn['pengeluaranresto_qty']); ?></td>
                                      <td align="center"><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['pengeluaranresto_id']; ?>' class="delete" title="Delete" onClick='hapusresto(this.id)'><i class="nav-icon fas fa-trash"></i></a></td>

                                   	  <td align="center"><a href="<?php echo $dsn['pengeluaranresto_url']; ?>" class="btn btn-primary" role="button"  target="_target">Download</a></td>
                                    </tr>
									  <?php $total +=$tot;
							
							} 
									
									?>
									<tfoot>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td><strong>Total</strong></td>
                                      <td align="center"><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                      <td align="center">&nbsp;</td>
                                      <td align="center">&nbsp;</td>
                                    </tr>
										</tfoot>
                          
                                </tbody>
              </table>      
			</div>
			
				<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-tipekamar">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Isi Data Pengeluaran</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=pengeluaran&p=pengeluaranresto&action=" enctype="multipart/form-data"  method="POST" class="form-horizontal">
            <div class="modal-body">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Jenis pengeluaran</label>
                          <div class="col-sm-8">
                           <input type="text" id="pengeluaran" class="form-control" name="pengeluaran" value=""  />
							   <input type="text" id="id" class="form-control" name="id" value="<? echo $ido; ?>" hidden=""  />
							   <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                          </div>
                </div>
			  </div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="6"></textarea>
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Qty</label>
                          <div class="col-sm-8">
                           <input type="text" id="qty" class="form-control" name="qty" value=""  />
                          </div>
                </div>
				</div>
				<div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Harga</label>
                          <div class="col-sm-8">
                           <input type="text" id="harga" class="form-control" name="harga" value=""  />
                          </div>
                </div>
				</div>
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
					<div class="form-group row">
			                            <label class="col-sm-4 control-label">Upload File Bukti</label>
			                        	<input type="file" name="uploade" id="uploade" class="form-control" />
		                        	</div>
                </div>
				</div>
				
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="SAVERESTO">Save changes</button>
            </div>
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
			

	<?php

        //============================ ELSE IF ============================
        }
      	if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=pengeluaran&p=pengeluaranresto&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? } ?>		

				
			
	<!-- /.LOGIC -->		
<? if(isset($_POST['SAVERESTO'])) {
	$id = $_POST['id'];
						$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
	
			$pengeluaran = $_POST['pengeluaran'];
			$keterangan = $_POST['keterangan'];
			$qty = $_POST['qty'];
			$harga = $_POST['harga'];
			$tanggal = $_POST['tanggal'];
			$namafile=$_FILES['uploade']['name'];
			$nama_file = $id."_".$namafile;
			$ukuran = $_FILES['uploade']['size'];
			$tmp_file = $_FILES['uploade']['tmp_name'];
	
			$uploadDir = "files/resto/";
			$url = "$uploadDir$nama_file";
			if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
				move_uploaded_file($tmp_file,$url);

					if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
				move_uploaded_file($tmp_file,$url);
			
				$dataPengeluaran = array(
				
					':pengeluaran'=>$pengeluaran , 
					':keterangan'=>$keterangan, 
					':qty'=>$qty,
					':harga'=>$harga,
					':tanggal'=>$tanggal,
					':filename'=>$nama_file,
                    ':url'=>$url
					
					);
                     $save = $db->savePengeluaranresto($dataPengeluaran);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=pengeluaran&p=pengeluaranresto&action=&a<? echo $awal;?>&b=<? echo $akhir;?>';</script><?php 
			
                

		}elseif(isset($_POST['SAVEKAMAR'])) {
			
			$kamar_nama = $_POST['kamar_nama'];
			$kamar_tipekamar = $_POST['kamar_tipekamar'];
			$kamar_keterangan = $_POST['kamar_keterangan'];
			
			
				$dataKamar = array(
				
					':kamar_nama'=>$kamar_nama , 
					':kamar_tipekamar'=>$kamar_tipekamar, 
					':kamar_keterangan'=>$kamar_keterangan
					);
                     $save = $db->saveKamar($dataKamar);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=room&p=room&num=&action=room';</script>
	 <?php 

		}	
   ?>

	 <script>
   function hapusresto(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=pengeluaran&p=deletepengeluaranresto',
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
	 	 <script>
  
	 </script>
