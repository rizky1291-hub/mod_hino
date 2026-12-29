<?php

include("proses.php");
$db=new proses();


?>

   <?php 

    if($_GET['action'] == '') {
		$today=date('Y-m-d');
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];
    ?>
   

   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">TRANSAKSI DANA OPERASIONAL</h3> 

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
				

<form id="prosesfilter" action="index.php?i=hdx&f=danaoperasional&p=transaksidanaoperasional&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
	  </div>
	  
	  
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
				
						 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>	 
						  </div>
			  </form>
					</br>
			</div>
	<a href="index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasional&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>
				   
				
				
                          <table class="table table-striped table-bordered table-hover" id="example3" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                     <th >Biaya Untuk</th>
                    <th >Nama</th>
                    <th >Peruntukan</th>
                     <th >Penerima</th>
                    <th>Nominal</th>
                    <th >Nominal Aktual</th>
                     <th >Selisih Dana</th>
                      <th >Dana Terpakai</th>
					<th >keterangan</th>
                  <th >Status</th>
                  <th >Action</th>
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataTransaksiOperasional($aa, $bb) as $dsn){
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                               
                                 <td><? echo $dsn['tglpengeluaran_operasional']; ?></td>
                                  <td><? echo $dsn['biaya_untuk']; ?></td>
                                  <td><? echo $dsn['nama_operasional']; ?></td>
                                      <td><? echo $dsn['peruntukanpengeluaran_operasional']; ?></td>
                                      <td><? echo $dsn['nama_penerima']; ?></td>
                                        <td>Rp. <?  echo number_format($dsn['nominalpengeluaran_operasional']); $nominal+=$dsn['nominalpengeluaran_operasional']; ?> </td>
                                      <td>Rp. <? echo number_format($dsn['nominalpengeluaran_operasional_aktual']); $nominalaktual+=$dsn['nominalpengeluaran_operasional_aktual']; ?></td>
                                            <td>Rp. <? echo number_format($selisihdana=$dsn['nominalpengeluaran_operasional']-$dsn['nominalpengeluaran_operasional_aktual']); $totalselisihdana+=$selisihdana; ?></td>
                                     <td>Rp. <? if($dsn['nominalpengeluaran_operasional_aktual']==0){ echo number_format($jadi=$dsn['nominalpengeluaran_operasional']); }else{ echo number_format($jadi=$dsn['nominalpengeluaran_operasional_aktual']) ; } ; $jadinya+=$jadi; ?></td>
					<td align="left"><?php echo $dsn['keteranganpengeluaran_operasional']; ?></td>
    
                                 <td align="center"><? if($dsn['statuspengeluaran_operasional']==0){ ?><span class="badge badge-danger">Un Complete</span> <? }else{ ?><span class="badge badge-success">Complete</span> <? } ?></td>
                                 <td align="center">
                                     <a href="index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['idpengeluaran_operasional']; ?>"> <button type="button" class="btn btn-primary" >
                  Edit
				   </button></a>
     <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idpengeluaran_operasional']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" > Delete </button></a>           
                                 </td>

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                  <td>&nbsp;<strong></td>
                                  <td>&nbsp;<strong></td>
                                      <td><strong>Total</strong></td>
                                      <td>Rp. <?php echo number_format($nominal); ?></strong></td>
                                 <td>Rp. <?php echo number_format($nominalaktual); ?></strong></td>
                                 <td>Rp. <?php echo number_format($totalselisihdana); ?></strong></td>
                                 <td>Rp. <?php echo number_format($jadinya); ?></strong></td>
                                 <td align="left"></td>
                                
                                 <td><strong></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>
	
	  <?php 

   } elseif($_GET['action'] == 'detailsparepart') {
		$today=date('Y-m-d');
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];
    ?>
   

   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">PEMBELIAN SPARE PART DETAIL</h3> 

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
				

<form id="prosesfilter" action="index.php?i=hdx&f=hdxsparepart&p=sparepart&action=detailsparepart&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
	  </div>
	  
	  	<div class="col-2 select2-primary">
	  	    
  <select id="kendaraan" class="kendaraan related-post form-control select2-primary" name="kendaraan" style="width:100%" multiple>
      <option vaue="" <? if($kendaraan=="Semua"){ ?> selected <? }else{} ?>>Semua</option>
                                                <?php foreach($db->dataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['hdxnama_kendaraan']; ?>" <? if($kendaraan==$kt['hdxnama_kendaraan']){ ?> selected <? }else{} ?>><?php echo $kt['hdxnama_kendaraan']; ?></option>
                                                <?php } ?>
        </select>
                                            
	  </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERDE" id="PROSESFILTERDE">Cek</button>
						<a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >Summary
				   </button>
						 <a href="#" rel="noopener" onClick="popup_print2()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>	 
						  </div>
			  </form>
					</br>
			</div>
	<a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepart&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>
				   
				<? if($kendaraan=="Semua"){ ?>
				
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
					<th>Nama Produk</th>
					<th>Harga Satuan</th>
					<th>Qty</th>
					<th>Diskon</th>
					<th>Total</th>
					
                  <th >Grand Total</th>
                  <th >Action</th>
                  <th >Bukti</th>

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataPengeluaransparepart($aa, $bb) as $dsn){
                               $idpengeluaran=$dsn['hdxpengeluaransparepart_id'];
                           $no++; 
                           
                           
								foreach($db->tampilpengeluaranCountGroup($idpengeluaran, $a, $b) as $d){
									$count=$d['count'];
								}
			echo	$count; ?> 

                                 
                                    <tr class="odd gradeX">
                                <td   ><?php echo $no; ?></td>
                                 <td ><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                 <td ><? echo $dsn['id_hdxkendaraan']; ?></td>
                                        <td ><?  $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $dsn['namatoko']; ?></td>
                                          <td   align="left"><?php echo $dsn['hdxpengeluaransparepart_keterangan']; ?></td>  
					

                                
							
					<td align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['namasparepart']; echo "</br>"; }
								
								?> </td>
									<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo number_format($c['hdxpengeluaransparepart_harga']); echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_qty']; echo "</br>"; }
								
								?> </td>
								
									<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_diskon']; echo "%</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){  echo number_format($c['hdxpengeluaransparepart_total']); echo "</br>"; }
								
								?> </td>
					
					
					 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_grandtotal']); ?></td>
                     <td  align="center">
                                     <a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['hdxpengeluaransparepart_id']; ?>"> <button type="button" class="btn btn-primary" >
                  Edit
				   </button></a>
                                   <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['hdxpengeluaransparepart_id']; ?>' class="delete" title="Delete" onClick='hapussparepart(this.id)'><button type="button" class="btn btn-danger" >
                 Delete
                </button></a>
                                 </td>

                           	     <td  align="center"><a href="<?php echo $dsn['hdxpengeluaransparepart_url']; ?>" class="btn btn-primary" role="button"  target="_target">Download</a> </td>
					
   </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                       <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                                 <td><strong></strong></td>
                                 <td align="center"><strong></strong></td>

                                   </tr> 
                                    
                                </tfoot>
              </table>             
             
             
  
	          
             
             
                      
                           <?
                            }else{ ?>
                                  <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
					<th>Nama Produk</th>
					<th>Qty</th>
					<th>Harga</th>
                  <th >Grand Total</th>
                  <th >Action</th>
                  <th >Bukti</th>

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                          foreach($db->dataPengeluaransparepart2($aa, $bb, $kendaraan) as $dsn){
 $idpengeluaran=$dsn['hdxpengeluaransparepart_id'];
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $dsn['hdxpengeluaransparepart_tanggal']; ?></td>
                                      <td><? echo $dsn['id_hdxkendaraan']; ?></td>
                                        <td><?  $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $dsn['namatoko']; ?></td>
                                            
					<td align="left"><?php echo $dsn['hdxpengeluaransparepart_keterangan']; ?></td>
						<td align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['namasparepart']; echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_harga']; echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){  echo number_format($c['hdxpengeluaransparepart_total']); echo "</br>"; }
								
								?> </td>
    
                                 <td align="center">Rp. <?php echo number_format($tot=$dsn['hdxpengeluaransparepart_grandtotal']); ?></td>
                                 <td align="center">
                                     <a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['hdxpengeluaransparepart_id']; ?>"> <button type="button" class="btn btn-primary" >
                  Edit
				   </button></a>
                                   <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['hdxpengeluaransparepart_id']; ?>' class="delete" title="Delete" onClick='hapussparepart(this.id)'><button type="button" class="btn btn-danger" >
                 Delete
                </button></a>
                                 </td>

                           	     <td align="center"><a href="<?php echo $dsn['hdxpengeluaransparepart_url']; ?>" class="btn btn-primary" role="button"  target="_target">Download</a> </td>

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                       <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                                 <td><strong></strong></td>
                                 <td align="center"><strong></strong></td>

                                   </tr> 
                                    
                                </tfoot>
              </table>             
         <? }?>
         
         
         
         

	
	
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>
	
	
	

			
   <?php 

	}elseif($_GET['action'] == 'transaksioperasional') {
	   
$viewSp = $db->viewIdOpe();			
foreach($viewSp as $dSp => $kodeSp){
}
$kdMaxSp = $kodeSp['idpengeluaran_operasional'];
$noUrutcus = (int) substr($kdMaxSp,0, 11);
$noUrutcus++;
$ido = sprintf("%00s", $noUrutcus);
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
                         
    ?>
   <?
 foreach($db->danaoperasional() as $dsn){ }
 ?>

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA OPERASIONAL</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdata" action="index.php?f=danaoperasional&p=transaksidanaoperasional&action=" method="POST" enctype="multipart/form-data" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                              <input type="text" id="ids" class="form-control" name="ids" value="<? echo $ido; ?>" hidden="" />
                          
            <div class="row">
              <div class="col-md-6">
                    <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Biaya Untuk</label>
                          <div class="col-sm-8">
                           			<select id="biaya" required="" class="form-control input-sm  validate[required]" name="biaya" >
                                                    <option value="">--Select--</option>
                                                      <option value="Operasional Lapangan">Operasional Lapangan</option>
                                                      <option value="Pinjaman"> Pinjaman</option>
                                                       <option value="Operasional Kantor">Operasional Kantor</option>
                                                        <option value="Pembayaran">Pembayaran</option>
                                                        <option value="Keperluan Owner">Keperluan Owner</option>
                                                        <option value="Lain-Lain">Lain-Lain</option>
                                                                                                                
                                                    		                        	</select>
                </div>              
                </div>
                
                
		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Operasional</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
                           				    <input type="text" id="id" class="form-control" name="id" value="<? echo $ido; ?>" hidden  >
					    <input type="text" id="nama" class="form-control" name="nama" value="" >
 

 </div>
                </div>              
                </div>
                
				  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Peruntukan</label>
                          <div class="col-sm-8">
                          
                           	<div class="select2-primary">
					    
  <input type="text" id="peruntukan" class="form-control" name="peruntukan" value="" >

 </div>
                          </div>
                </div>
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Penerima</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
                           				   
					    <input type="text" id="namapenerima" class="form-control" name="namapenerima" value="" >
 

 </div>
                </div>              
                </div>
                  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                           
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		               <input value="<? if($dsn['hdxpengeluaransparepart_tanggal']==''){ echo $today; }else{ echo $dsn['hdxpengeluaransparepart_tanggal']; }?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Total Dropping</label>
                          <div class="col-sm-8">
                                <input type="text" id="nominalseparator" class="form-control number-separator" name="nominalseparator" value="" onBlur="sum();" onChange="sum();" onKeyUp="sum();" >
                           <input type="number" id="nominal" class="form-control" name="nominal" value="" onBlur="sum();" onChange="sum();" onKeyUp="sum();" hidden >
                     <input type="number" id="dana" class="form-control" name="dana" value="<? echo $dsn['nominal_danaoperasional'] ; ?>" hidden="" >
       
                          </div>
                </div>
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Dana saat ini</label>
                          <div class="col-sm-8">
                         <input type="text" id="kembali" class="form-control" name="kembali" value="<? echo $dsn['nominal_danaoperasional'] ; ?>" readonly />
                          </div>
                </div>
			  </div>
				 <div class="col-md-6">
              
		                        	 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4"></textarea>
                          </div>
                </div>
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>

			  <button type="submit" class="btn btn-primary" name="PROSESSOPERASIONAL">Proses</button>
			  </form>
            <!-- /.row -->
</div>
  
   
      
 
      
      
   
      
   <?php 

	}elseif($_GET['action'] == 'transaksioperasionaldetail') {
	    $id=$_GET['id'];
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	foreach($db->danaoperasional() as $ds){ }
      foreach($db->transaksioperasionaledit($id) as $dsn){ 
      }
    ?>
  
           <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA OPERASIONAL</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdata" action="index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&id=<? echo $id; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >

                          
            <div class="row">
              <div class="col-md-6">
                      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Biaya Untuk</label>
                          <div class="col-sm-8">
                           			<select id="biaya" required="" class="form-control input-sm  validate[required]" name="biaya" >
                                       <option value="">--Select--</option>
                                        <option value="Operasional Lapangan" <? if($dsn['biaya_untuk']=="Operasional Lapangan"){ ?>selected <? }else{} ?>>Operasional Lapangan</option>
                                        <option value="Pinjaman" <? if($dsn['biaya_untuk']=="Pinjaman"){ ?>selected <? }else{} ?>> Pinjaman</option>
                                        <option value="Operasional Kantor" <? if($dsn['biaya_untuk']=="Operasional Kantor"){ ?>selected <? }else{} ?>>Operasional Kantor</option>
                                        <option value="Pembayaran" <? if($dsn['biaya_untuk']=="Pembayaran"){ ?>selected <? }else{} ?>>Pembayaran</option>
                                        <option value="Keperluan Owner" <? if($dsn['biaya_untuk']=="Keperluan Owner"){ ?>selected <? }else{} ?>>Keperluan Owner</option>
                                        <option value="Lain-Lain" <? if($dsn['biaya_untuk']=="Lain-Lain"){ ?>selected <? }else{} ?>>Lain-Lain</option>                                                                   
                                                    		                        	</select>
                </div>              
                </div>
		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
                           				    <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" hidden="">
					    <input type="text" id="nama" class="form-control" name="nama" value="<? echo $dsn['nama_operasional']; ?>"  >
  <input type="text" id="a" class="form-control" name="a" value="<? echo $aa; ?>" hidden="" >
   <input type="text" id="b" class="form-control" name="b" value="<? echo $bb; ?>"  hidden="">

 </div>
                </div>              
                </div>
				  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Peruntukan</label>
                          <div class="col-sm-8">
                          
                           	<div class="select2-primary">
					    
  <input type="text" id="peruntukan" class="form-control" name="peruntukan" value="<? echo $dsn['peruntukanpengeluaran_operasional']; ?>" >

 </div>
                          </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Penerima</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
                           				 
					    <input type="text" id="namapenerima" class="form-control" name="namapenerima" value="<? echo $dsn['nama_penerima']; ?>" >
 

 </div>
                </div>              
                </div>
                  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                           
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		               <input value="<? if($dsn['tglpengeluaran_operasional']==''){ echo $today; }else{ echo $dsn['tglpengeluaran_operasional']; }?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Total Dropping</label>
                          <div class="col-sm-8">
                              <input type="text" id="nominalseparator" class="form-control number-separator" name="nominalseparator" value="<? echo $dsn['nominalpengeluaran_operasional']; ?>"  disabled>
                           <input type="number" id="nominal" class="form-control" name="nominal" value="<? echo $dsn['nominalpengeluaran_operasional']; ?>" hidden>
                     <input type="number" id="dana" class="form-control" name="dana" value="<? echo $ds['nominal_danaoperasional'] ; ?>" hidden >
                          </div>
                </div>
			  </div>
				 <div class="col-md-6">
              
		                        	 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4"><? echo $dsn['keteranganpengeluaran_operasional']; ?></textarea>
                          </div>
                </div>
					<div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nominal Aktual</label>
                          <div class="col-sm-8">
                     <input type="number" id="aktual" class="form-control" name="aktual" value="<? echo $dsn['nominalpengeluaran_operasional_aktual'] ; ?>" >
                          </div>
                </div>
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<input type="submit" class="btn btn-primary" name="UPDATE" value="UPDATE" id="UPDATE" />
			 
			
            <!-- /.row -->
</div>
</div>

    <div class="card card-default ">
          <div class="card-body">

   	<div class="invoice p-3 mb-3">
              <!-- title row --><!-- info row --><!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
				
				
					  
					<strong> Tambah Item Operasional :</strong>
					  <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true" hidden=""/>
		        
                          <div class="row">
                   <div class="col-3 select2-primary">
					    
 
<input type="text" id="namaitem" class="form-control" name="namaitem" value="" >
        </div>
        <div class="col-2">
                           
                           
				
                        
                      <input   name="hargasep" type="text" class="form-control input-sm number-separator2" id="hargasep" placeholder="Harga" style="width:100%"  /> 
                       <input   name="harga" type="text" class="form-control input-sm " id="harga" placeholder="Harga" style="width:100%" hidden  /> 
                     </div>
                     <div class="col-1">
					  <input   name="jumlah" type="number" class="form-control " id="jumlah" placeholder="Jumlah" style="width:100%" /> 
		</div>
		
	
		<div class=" input-group col-1">
		<input type="submit" class="btn btn-primary" name="TAMBAHITEM" id="TAMBAHITEM" value="Tambah" />
		</div>
		</div>
				      
				  
					<p>
					  
					  </br>
				  </p>

				  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="5%">Action</th>
                      <th width="5%">No</th>
                      <th width="17%">Nama Item</th>
                      <th width="16%">Qty</th>
                      <th width="16%">Harga</th>
                    
                      <th width="18%">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
					
					<?  foreach($db->dataOperasionalItem($id) as $dn){ ?>
      
                    <tr>
                      <td>
				  <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dn['idpengeluaran_operasionaldetail']; ?>' class="delete" title="Delete" onClick='hapusItem(this.id)'><button type="button" class="btn btn-danger" >
                 Delete
                </button></a>
						  
					</td>
					
                      <td><?  $no++; echo $no;  ?></td>
                      <td><? echo $dn['itempengeluaran_operasional']; ?></td>
                      <td><? echo $dn['itempengeluaran_qty']; ?></td>
                      <td>Rp. <? echo number_format($dn['itempengeluaran_harga']); ?></td>
                      <td>Rp. <? echo number_format($subtotal=$dn['itempengeluaran_subtotal']); ?></td>
                    </tr>
						
						<? $total +=$subtotal;
					}
							 ?>
                  
				  
				
                   
					
                   
                    </tbody>
                  </table>
					  
					  <table class="table table-striped" width="100%">
                    <tbody>
						
                    <tr>
                    
                      <td width="45%">&nbsp;</td>
                      <td width="16%"><strong>Total</strong></td>
                      <td width="18%"><strong>Rp. <? echo number_format($grandtotal=$total); ?></strong>
                      	<input type="text" id="grandtotal" class="form-control" name="grandtotal" value="<? echo $grandtotal; ?>" readonly="true" hidden=""  />
                      </td>
                    </tr>
                    
                    
                    </tbody>
                  </table>
                
                <!-- /.col -->
      </div>
              <!-- /.row --><!-- /.row -->

              <!-- this row will not appear when printing -->
          
    </div>
    
              </div>
               <input type="submit" class="btn btn-primary" name="Simpan" value="Simpan" />  
    </div>   
     </div> 
   
   
    </form>


  
  
 
 
  
	<?php

        //============================ ELSE IF ============================
        }
       

		if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$kendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=&num=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
<?	}	elseif(isset($_POST['PROSESFILTERDE'])) {
			$sortir = $_POST['sortir2'];
			$kendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=detailsparepart&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

<? } if(isset($_POST['PROSESSOPERASIONAL'])) {
			
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
			$id=$_POST['id'];
			$biaya = $_POST['biaya'];
			$nama = $_POST['nama'];
			$namapenerima = $_POST['namapenerima'];
			$peruntukan= $_POST['peruntukan'];
			$tanggal = $_POST['tanggal'];
			$nominal = $_POST['nominal'];
			$dana = $_POST['dana'];
			$keterangan = $_POST['keterangan'];
			
				$kembali = $_POST['kembali'];
		
		    
				$dataOperasional = array(
				    ':id'=>$id,
				    ':biaya'=>$biaya ,
				    ':nama'=>$nama ,
				    ':namapenerima'=>$namapenerima ,
					':peruntukan'=>$peruntukan, 
					':tanggal'=>$tanggal, 
					':nominal'=>$nominal, 
					':dana'=>$dana, 
					':keterangan'=>$keterangan
					
					);
					
				
                     $save = $db->saveOperasional($dataOperasional); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
		
  
	
<? }if(isset($_POST['TAMBAHITEM'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$namaitem = $_POST['namaitem'];
			$harga = $_POST['harga'];
			$jumlah = $_POST['jumlah'];
				$dataTambah = array(
					':id'=>$id , 
					':namaitem'=>$namaitem,
					':harga'=>$harga,
					':jumlah'=>$jumlah
					);
                     $save = $db->saveTambah($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>
			
	
<? }if(isset($_POST['TAMBAHITEMLAPANGAN'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$namasopir = $_POST['namasopir'];
			$nokendaraan = $_POST['nokendaraan'];
			$upah = $_POST['upah'];
			$ritase = $_POST['ritase'];
				$dataTambah = array(
					':id'=>$id , 
					':namasopir'=>$namasopir,
					':nokendaraan'=>$nokendaraan,
					':upah'=>$upah,
					':ritase'=>$ritase
					);
                     $save = $db->saveTambahLapangan($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>

<? }if(isset($_POST['UPLOADLAPANGAN'])){

		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
  //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filelapangan']['name']);
		
		move_uploaded_file($_FILES['filelapangan']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-2 (karena ada header pada baris 1)
			if ($Key < 4) continue;	
			 $idi=$id;
			$nokendaraan=$Row[1];
			 $nama =$Row[2];
			 $ritase=$Row[3];
			 $totupah=$Row[4];
			 	
			 	
    if($ritase==0 or $nokendaraan==NULL){
    	    
	}else{

			 
			 $dataExcel = array(
               ':id'=>$idi,
            ':nokendaraan'=>$nokendaraan,
  	         ':nama'=>$nama,
             ':ritase'=>$ritase,
 	         ':totupah'=>$totupah
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUpload($dataExcel);  
}
 
		}
	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    
 			
 }if(isset($_POST['Simpan'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			
			$nominal = $_POST['nominal'];
			$dana = $_POST['dana'];
			$plus=$nominal+$dana;
			
			if($grandtotal==NULL){ 
			    $grandtotal = $nominal;
			    $aktual=$dana;
			}else{
				$grandtotal = $_POST['grandtotal'];
			$aktual=$plus-$grandtotal;    
			    
			}
				$Simpan = array(
					':id'=>$id , 
					':grandtotal'=>$grandtotal,
					':aktual'=>$aktual,
					':today'=>$today
					);
                     $save = $db->saveSimpan($Simpan);
				?>        
				<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=&num=Semua&a=<? echo $a;?>&b=<? echo $b;?>';</script>
	
	

	
	<? }if(isset($_POST['UPDATE'])) {
	    $sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
	    
		    $id=$_POST['id'];
		    $biaya = $_POST['biaya'];
			$nama = $_POST['nama'];
			$namapenerima = $_POST['namapenerima'];
			$peruntukan= $_POST['peruntukan'];
			$tanggal = $_POST['tanggal'];
			$nominal = $_POST['nominal'];
			$dana = $_POST['dana'];
			$keterangan = $_POST['keterangan'];
			$kembali = $_POST['kembali'];
	
				$dataOperasional = array(
				    ':id'=>$id,
				    ':biaya'=>$biaya ,
				    ':nama'=>$nama ,
				    ':namapenerima'=>$namapenerima ,
					':peruntukan'=>$peruntukan, 
					':tanggal'=>$tanggal, 
					':nominal'=>$nominal, 
					':dana'=>$dana, 
					':keterangan'=>$keterangan
					
					);

                     $save = $db->updateOperasional($dataOperasional); ?>
				    
				?>        
                                   
	<script>alert('Your data has been update.');</script>
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>
	
	<?php 
			


		}
   ?>

	 <script>
   function hapus(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=danaoperasional&p=delete',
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
   		 
   function hapusItem(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=danaoperasional&p=deleteitem',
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
       function hapusItemLapangan(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=danaoperasional&p=deleteitemlapangan',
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
	  
    
  function select(id,toko) {
            // alert(val);
            $("#modal-lg" ).modal('hide');
            $('#idtoko').val(id);
            $('#toko').val(toko);

	 }
	 function select5(id,nositb) {
            // alert(val);
            $("#modal-sitb" ).modal('hide');
            $('#idsitb').val(id);
            $('#nositb').val(nositb);

	 }
	   function select3(id,sparepart) {
            // alert(val);
            $("#modal-xl" ).modal('hide');
            $('#idsparepart').val(id);
            $('#sparepart').val(sparepart);

	 }
	 	   function select4(id,kendaraan) {
            // alert(val);
            $("#modal-xll" ).modal('hide');
            $('#idkendaraan').val(id);
            $('#kendaraan').val(kendaraan);

	 }
	 </script>
<script type="text/javascript">




        $(document).ready(function() {
            $('.kendaraan').select2();
        });
        $(document).ready(function() {
            $('.toko').select2();
        });
         $(document).ready(function() {
            $('.sparepart').select2({
                placeholder: "Pilih Sparepart",
    allowClear: true
}).on('change', function(e) {
    const price = $(".sparepart option:selected").data('price');
    const qty = $(".sparepart option:selected").data('qty');
    $("#harga").val(price);
     $("#jumlah").val(qty);
  });
            
        });
        
        $(document).ready(function() {
            $('.sopir').select2({
                placeholder: "Pilih Sopir",
    allowClear: true
}).on('change', function(e) {
    const price = $(".sopir option:selected").data('price');
$("#nokendaraan").val(price);

  });
            
        });        
        
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
    

    
    </script>
 		 	
<script>
    easyNumberSeparator({
      selector: '.number-separator',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#nominal',

    })
  </script>   
    <script>
    easyNumberSeparator2({
      selector: '.number-separator2',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#harga',

    })
  </script>   
  
    <script>
    easyNumberSeparator3({
      selector: '.number-separator3',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#upah',

    })
  </script>   
    
  <script>
function sum() {
      var nominal = document.getElementById('nominal').value;
      var dana = document.getElementById('dana').value;
		var kembali= parseInt(dana)-parseInt(nominal);
    
     document.getElementById('kembali').value = kembali;
    
}
</script>  
    
    <script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/hdxsparepart/print.php?&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
	function popup_print2(){
window.open('pages/hdxsparepart/print.php?&action=detailsparepart&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>