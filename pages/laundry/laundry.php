  <? include("proses.php");
$db=new proses();
	foreach($db->cekPPN() as $p){
	
	}
$ppn=$p['persentase_ppn'];

?>

<? if($_GET['action'] == '') { ?>

<?  
	$jenis='LDR-';
$view = $db->viewIdlaundry();			
foreach($view as $d => $kode){
} 

$kdMax = $kode['translaundry_id'];
$noUrut = (int) substr($kdMax,4, 11);
$noUrut++;
$ido = $jenis . sprintf("%010s", $noUrut);
if($_GET['num']==''){
	$id=$ido;
}else{
	$id=$_GET['num'];
}
	

				foreach($db->tampilLaundry($id) as $ds){
				}
	
				 
?>

<div class="card card-primary">
              <div class="card-header">
                <h5 class="m-0">Laundry <? if($ds['translaundry_status']=='1'){ ?> <span class="badge badge-success">Lunas</span> <? }else{ ?> <span class="badge badge-danger">Belum Lunas</span> <? } ?></h5>
              </div>
              <div class="card-body">
                <form id="formbiaya" action="index.php?f=laundry&p=laundry&num=<? echo $id; ?>&action=" method="POST" class="form-horizontal">
					  
				<div class="row">
              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Invoice </label>
                                  <div class="col-sm-6">
                                    <input type="text" id="idlaundry" class="form-control" name="idlaundry" value="<?php echo $id; ?>" readonly />
									   <input type="text" id="ppn" class="form-control" name="ppn" value="<?php echo $ppn; ?>" readonly hidden="" />
                                </div>
                </div>

				   <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama customer</label>
									<div class="col-sm-6">
		                        	<input type="text" id="customer" class="form-control" name="customer"  d value='<? echo $ds['translaundry_nama'];?>' placeholder="Nama customer"  />
										<input type="text" id="idcustomer" value="<? echo $ds['translaundry_idcustomer'];?>" class="form-control" name="idcustomer" hidden=""  />
										<input type="text" id="idreservasi" value="<? echo $ds['translaundry_idreservasi'];?>" class="form-control" name="idreservasi" hidden=""  />
										Jika pelanggan adalah tamu hotel pilih <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-lg">disini</button>
		                        </div>
				</div>
			     
				  
				  
				 
				  

              </div>

              <div class="col-md-6">
				   		<div class="form-group row">
				<label class="col-sm-4 control-label">No kamar</label>	
					  <div class="col-sm-6">
                <input value="<? echo $ds['translaundry_kamar']; ?>" type="text" id="nokamar" class="form-control" name="nokamar" readonly />
                    </div>
				</div>
                <div class="form-group row">
				<label class="col-sm-4 control-label">No Telp</label>	
					  <div class="col-sm-6">
                <input value="<? echo $ds['translaundry_telp']; ?>" type="text" id="notelp" class="form-control" name="notelp" />
                    </div>
				</div>
<div class="form-group row">
				<label class="col-sm-4 control-label">Email</label>	
					  <div class="col-sm-6">
                <input value="<? echo $ds['translaundry_email']; ?>" type="text" id="email" class="form-control" name="email" />
                    </div>
				</div>
				    <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Tanggal</label>
									<div class="col-sm-6">
										 <div class="input-group date" id="tanggal" data-target-input="nearest">
		                          <input name="tanggal" id="tanggal" type="text" class="form-control datetimepicker-input" data-target="#tanggal" data-toggle="datetimepicker" value="<? if($ds['translaundry_tanggal']==''){ echo $today; }else{ echo $ds['translaundry_tanggal']; } ?>"/>
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
											 </div></div>
									</div>
		                        </div>
				   

	  			  <div class="form-group row">
				<label class="col-sm-4 control-label">Diskon %</label>	
					  <div class="col-sm-6">
                <input value="<? echo $diskon=$ds['translaundry_diskon']; ?>" type="number" id="diskon" class="form-control" name="diskon" />
                    </div>


				</div>
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
            </div>
							<? if($_GET['num']==''){ ?>	<input type="submit" class="btn btn-primary" name="PROSES_LAUNDRY" value="Proses" /> <?}else{ ?>
				<input type="submit" class="btn btn-primary" name="UPDATE_LAUNDRY" value="Update" /> <? } ?>
              <!-- /.col -->
					<button type="button" class="btn btn-success float-right" data-toggle="modal" data-target="#modal-checkout" <? if($ds['translaundry_status']=='1' ){ ?>disabled <? } ?>>Pembayaran</button>
					<a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
					  </form>
              </div>
</div>

<? if($_GET['num']==''){
					 
				 }else{ ?>
<div class="card ">
             
              <div class="card-body">
				  
			    <form id="formbiaya" action="index.php?f=laundry&p=laundry&num=<?php echo $id; ?>&action=" method="POST" class="form-horizontal">
					  
					<strong> Tambah menu</strong>
		         <input   name="idmenu" type="text" data-toggle="modal" data-target="#modal-lgg" id="idmenu" placeholder="Cari Biaya Tambahan" style="width:20%" readonly="readonly" hidden=""  />
						 <input type="text" id="idlaundry" class="form-control" name="idlaundry" value="<?php echo $id; ?>" hidden=""  />
                   <input name="namamenu" class="input-sm" data-toggle="modal" data-target="#modal-lgg"  type="text" id="namamenu" placeholder="Nama Menu" style="width:20%"    readonly />        
                      <input   name="harga" type="text" class="input-sm" id="harga" placeholder="Harga" style="width:10%" readonly="readonly" />  <input   name="lamahari" type="text" class="input-sm" id="lamahari" placeholder="Lamahari" style="width:10%" readonly="readonly" />  
					  <input   name="jumlah" type="number" value="1" class="input-sm" id="jumlah" placeholder="Jumlah" style="width:10%" />
				    <input type="submit" class="btn btn-primary" name="TAMBAHMENU" value="Tambah" />
					  </form>
<table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="5%">No</th>
                      <th width="17%">Menu</th>
                      <th width="16%">Qty</th>
                      <th width="16%">Harga</th>
                      <th width="18%">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
						<?php
                            foreach($db->tampilLaundrydetail($id) as $d){ 
$j=$d['translaundrydetail_lamahari'];
$format='days';
								$no2++;
                            ?> 
                    <tr>
                      <td><? echo $no2; ?></td>
                      <td><? echo $d['menulaundry_nama']; ?> (Selesai Tanggal <? echo date('Y-m-d', strtotime($j.' '.$format, strtotime($ds['translaundry_tanggal'])));
								
								 ?>)</td>
                      <td><? echo $d['translaundrydetail_qty']; ?></td>
                      <td>Rp. <? echo number_format($dpp=((100/($ds['translaundry_ppn']+100))*$d['translaundrydetail_harga'])); ?></td>
                      <td>Rp. <? echo number_format($total=$dpp*$d['translaundrydetail_qty']); ?></td>
                    </tr>
						<? $totalbiaya +=$total;
							
							} ?>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td><strong>Total</strong></td>
                      <td><strong>Rp. <? echo number_format($totalbiaya); ?></strong></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td><strong>Diskon
                          <? echo $ds['translaundry_diskon'];?>
                      %</strong></td>
                      <td><strong>Rp. <? echo number_format($disc=(($ds['translaundry_diskon']/100)*$totalbiaya)); ?></strong></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td><strong>PPN <? echo $ds['translaundry_ppn']; ?>%</strong></td>
                      <td><strong>Rp. <? echo number_format($pp=($ds['translaundry_ppn']/100)*($totalbiaya-$disc)); ?></strong></td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td>&nbsp;</td>
                      <td><strong>Grand Total</strong></td>
                      <td><strong>Rp. <? echo number_format(($totalbiaya-$disc)+$pp); ?></strong></td>
                    </tr>
                    </tbody>
                  </table>
              </div>
            </div>
<? } ?>
 				<!-- /.modal-content -->
    <!-- /.modal -->		
<div class="modal fade" id="modal-checkout">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Proses Bayar</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		    <form id="formcheckout" action="index.php?f=laundry&p=laundry&num=<? echo $id; ?>&action=" method="POST" class="form-horizontal">
            <div class="modal-body">
				 <input type="text" id="idresto" class="form-control" name="idreseto" value="<?php echo $id; ?>" readonly  hidden="" />
<table class="table " id="" width="80%" >
				  <thead>
		        <tr>
		          <td width="55%"><strong>Total menu</strong></td>
		          <td width="2%"><strong>:</strong></td>
		          <td width="43%"> <strong>
	              <input type="text" id="total" class="" name="total" value="<?php echo $totalbiaya; ?>" hidden="" readonly />
	              Rp. <? echo number_format($totalbiaya); ?></strong></td>
		          </tr>
		        <tr class="odd gradeX">
		          <td><strong>Diskon
		            <? $ds['translaundry_diskon'];?>
		            %</strong></td>
		          <td><strong>:</strong></td>
		          <td><strong>
		            <input type="text" id="diskon" class="" name="diskon" value="<? echo ($disc=(($ds['translaundry_diskon']/100)*$totalbiaya)); ?>" readonly hidden="" />
		            Rp. <? echo number_format($disc=(($ds['translaundry_diskon']/100)*$totalbiaya)); ?></strong></td>
		          </tr>
            </thead>
		    <tbody>
				        <tr class="odd gradeX">
				          <td><strong>PPN</strong></td>
				          <td><strong>:</strong></td>
				          <td><strong>
			              <input type="text" id="ppn2" class="" name="ppn2" value="<? echo $pp=($ds['translaundry_ppn']/100)*($totalbiaya-$disc); ?>" readonly hidden="" />
Rp. <? echo number_format($pp=($ds['translaundry_ppn']/100)*($totalbiaya-$disc)); ?></strong></td>
	          </tr>
				        <tr class="odd gradeX">
							<td><strong><font size="+2">Grand Total</font></strong></td>
				          <td><strong>:</strong></td>
				          <td><input type="text" id="grandtotal" class="" name="grandtotal" value="<? echo $grandtotal=($totalbiaya+$pp)-$disc; ?>" readonly hidden="" />
                          <strong><font size="+2" color="#001DF8">Rp. <? echo number_format(($totalbiaya+$pp)-$disc); ?></font></strong></td>
	          </tr>
				        <tr class="odd gradeX">
				          <td><strong>Bayar</strong></td>
				          <td><strong>:</strong></td>
				          <td><input type="number" id="bayar" class="form-control" data-inputmask='"mask": "(999) 999-9999"' data-mask name="bayar" value="" onBlur="sum();" onChange="sum();" onKeyUp="sum();" />
							
							</td>
	          </tr>
				        <tr class="odd gradeX">
				          <td><strong>Kembali</strong></td>
				          <td><strong>:</strong></td>
				          <td><input type="text" id="kembali" class="form-control" name="kembali" value="" readonly /></td>
	          </tr>
				</table>
		    </tbody>
				
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <input type="submit" class="btn btn-primary" name="BAYAR" value="BAYAR" />
			</form>
          </div>
  </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->

	  <div class="modal fade" id="modal-lgg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Pilih Menu</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
			  <div class="modal-body">
              <table class="table table-bordered table-striped" id="example2">
				  <thead>
		        <tr>
		            <th>Nama menu</th>
		            <th>Harga</th>
		            <th>Lama hari</th>
					<th>Action</th>
		        </tr>
		    </thead>
		    <tbody>
				<?php
				foreach($db->tampilMenu() as $cd){
				?>               
				        <tr class="odd gradeX">
				            <td><?php echo $cd['menulaundry_nama']; ?></td>
				            <td>Rp.<?php echo number_format($cd['menulaundry_harga']); ?></td>
				            <td align="center"><?php echo $cd['menulaundry_lamahari']; ?></td>
							<td align="center">
				            	<a id="<?php echo $cd['menulaundry_id']; ?>" class="btn btn-primary btn-sm" onClick="select3(this.id,'<?php echo $cd['menulaundry_nama']; ?>','<?php echo $cd['menulaundry_harga']; ?>','<?php echo $cd['menulaundry_lamahari']; ?>')">select</a>
				           	</td>
				        </tr>
				<?php } ?>
		    </tbody>
				</table>
        
				
            </div>
          </div>
			
        </div>
          <!-- /.modal-content -->
</div>
        <!-- /.modal-dialog -->
      </div>

 <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Pilih Customer</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
              <table class="table table-bordered table-striped" id="example1">
				  <thead>
		        <tr>
		            <th>Fullname</th>
		            <th>Phone</th>
					<th>No Kamar</th>
		            <th>Action</th>
		        </tr>
		    </thead>
		    <tbody>
				<?php
				foreach($db->tampilDataCustomer() as $abc){
				?>               
				        <tr class="odd gradeX">
				            <td><?php echo $abc['nama_customer']; ?></td>
				            <td><?php echo $abc['contact']; ?></td>
							<td><?php echo $abc['reservasikamar_nokamar']; ?></td>
				            <td align="center">
			            	  <a id="<?php echo $abc['id_customer']; ?>" class="btn btn-primary btn-sm" onClick="select(this.id,'<?php echo $abc['nama_customer']; ?>', '<?php echo $abc['reservasikamar_nokamar']; ?>', '<?php echo $abc['contact']; ?>',  '<?php echo $abc['reservasikamar_idreservasi']; ?>')">select</a>
				           	</td>
				        </tr>
				<?php } ?>
		    </tbody>
			  </table>
        
				
            </div>
            
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
<? } 


	if(isset($_POST['PROSES_LAUNDRY'])) {
			$idlaundry = $_POST['idlaundry'];
		$customer = $_POST['customer'];
			$idcustomer = $_POST['idcustomer'];
			$idreservasi = $_POST['idreservasi'];
			$nokamar = $_POST['nokamar'];
			$notelp = $_POST['notelp'];
			$email = $_POST['email'];
		$ppn = $_POST['ppn'];
			$tanggal = $_POST['tanggal'];
				$dataLaundry = array(
					':idlaundry'=>$idlaundry , 
					':idcustomer'=>$idcustomer, 					
					':customer'=>$customer,
					':idreservasi'=>$idreservasi,
					':nokamar'=>$nokamar,
					':notelp'=>$notelp,
					':email'=>$email,
					':ppn'=>$ppn,
					':tanggal'=>$tanggal
					);
                     $save = $db->prosesLaundry($dataLaundry);
				?>        

<script>document.location.href='index.php?f=laundry&p=laundry&num=<? echo $idlaundry; ?>&action=';</script><?php 
			}if(isset($_POST['UPDATE_LAUNDRY'])) {
			$idlaundry = $_POST['idlaundry'];
		$customer = $_POST['customer'];
			$idcustomer = $_POST['idcustomer'];
			$idreservasi = $_POST['idreservasi'];
			$nokamar = $_POST['nokamar'];
		$diskon = $_POST['diskon'];
			$notelp = $_POST['notelp'];
			$email = $_POST['email'];
		$ppn = $_POST['ppn'];
			$createdate = date('Y-m-d H:i:s');
				$dataLaundry = array(
					':idlaundry'=>$idlaundry , 
					':idcustomer'=>$idcustomer, 					
					':customer'=>$customer,
					':idreservasi'=>$idreservasi,
					':diskon'=>$diskon,
					':nokamar'=>$nokamar,
					':notelp'=>$notelp,
					':email'=>$email,
					':ppn'=>$ppn
					);
                     $save = $db->updateLaundry($dataLaundry);
				?>        

<script>document.location.href='index.php?f=laundry&p=laundry&num=<? echo $idlaundry; ?>&action=';</script>
 <? }if(isset($_POST['BAYAR'])) {

			$idlaundry = $id;
			$total = $_POST['total'];
	 		$bayar = $_POST['grandtotal'];
	 		$status = 1;
				$dataLaundry = array(
					':idlaundry'=>$idlaundry, 
					':total'=>$total,
					':bayar'=>$bayar,
					':status'=>$status
					);
                     $save = $db->updateBayar($dataLaundry);
				?>        
                                   
	<script>alert('<? echo $id;  ?> Lunas');</script>
	<script>document.location.href='index.php?f=laundry&p=laundry&num=<? echo $id; ?>&action=';</script><?php 
 }
if(isset($_POST['TAMBAHMENU'])) {
			$idlaundry = $_POST['idlaundry'];
			$idmenu = $_POST['idmenu'];
			$harga = $_POST['harga'];
			$jumlah = $_POST['jumlah'];
	$lamahari = $_POST['lamahari'];
				$dataLaundry = array(
					':idlaundry'=>$idlaundry , 
					':idmenu'=>$idmenu, 					
					':harga'=>$harga,
					':jumlah'=>$jumlah,
					':lamahari'=>$lamahari
					
					);
                     $save = $db->prosesMenu($dataLaundry);
				?>        

<script>document.location.href='index.php?f=laundry&p=laundry&num=<? echo $idlaundry; ?>&action=';</script><?php 
			
 } ?>


<script>function select(id,customer, nokamar, notelp, idreservasi) {
            // alert(val);
            $("#modal-lg" ).modal('hide');
            $('#idcustomer').val(id);
            $('#customer').val(customer);
		$('#nokamar').val(nokamar);
		$('#notelp').val(notelp);
$('#idreservasi').val(idreservasi);
	 }
	
	function select3(id,namamenu, harga, lamahari) {
            // alert(val);
            $("#modal-lgg" ).modal('hide');
            $('#idmenu').val(id);
            $('#namamenu').val(namamenu);
	 		$('#harga').val(harga);
		$('#lamahari').val(lamahari);

	 }
	function sum() {
      var grandtotal = document.getElementById('grandtotal').value;
      var bayar = document.getElementById('bayar').value;
		var kembali= parseInt(bayar)-parseInt(grandtotal);
    
     document.getElementById('kembali').value = kembali;
    
}

</script>
<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/laundry/invoice-print.php?num=<? echo $id;; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>