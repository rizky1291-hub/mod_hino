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
            <h3 class="card-title">PEMBELIAN SPARE PART </h3> 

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
				

<form id="prosesfilter" action="index.php?i=hdx&f=hdxsparepart&p=sparepart&action=&num=Semua&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							<a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=detailsparepart&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >Detail
				   </button>
						 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>	
						
						  </div>
			  </form>
					</br>
			</div>
	<a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepart&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>
				   
				<? if($kendaraan=="Semua"){ ?>
				
                          <table class="table table-striped table-bordered table-hover" id="example3" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
                  <th >Grand Total</th>
                  <th >Action</th>
                  <th >Bukti</th>

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataPengeluaransparepart($aa, $bb) as $dsn){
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
                  <th >Grand Total</th>
                

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                          foreach($db->dataPengeluaransparepart2($aa, $bb, $kendaraan) as $d){

                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $d['hdxpengeluaransparepart_tanggal']; ?></td>
                                      <td><? echo $d['id_hdxkendaraan']; ?></td>
                                        <td><?  $idsitb=$d['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $d['namatoko']; ?></td>
                                            
					<td align="left"><?php echo $d['hdxpengeluaransparepart_keterangan']; ?></td>
    
                                 <td align="center">Rp. <?php echo number_format($tot=$d['hdxpengeluaransparepart_grandtotal']); ?></td>
                                 <td align="center">
                                     <a href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $d['hdxpengeluaransparepart_id']; ?>"> <button type="button" class="btn btn-primary" >
                  Edit
				   </button></a>
                                   <a style='cursor:pointer; text-decoration:none;' id='<?php echo $d['hdxpengeluaransparepart_id']; ?>' class="delete" title="Delete" onClick='hapussparepart(this.id)'><button type="button" class="btn btn-danger" >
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
 <script>  
 $(document).ready(function(){  
      $('#create_excel').click(function(){  
           var excel_data = $('#example1').html();  
           var page = "excel.php?data=" + excel_data;  
           window.location = page;  
      });  
 });  
 </script>  	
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
			$count; ?> 

                                 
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

	}elseif($_GET['action'] == 'transaksisparepart') {
	    $jenis="TRS";
$viewSp = $db->viewIdSp();			
foreach($viewSp as $dSp => $kodeSp){
}
$kdMaxSp = $kodeSp['hdxpengeluaransparepart_id'];
$noUrutcus = (int) substr($kdMaxSp,3, 11);
$noUrutcus++;
$ido = $jenis . sprintf("%08s", $noUrutcus);
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
                         
    ?>
  
        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA PEMBELIAN SPAREPART</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatoko" action="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepart" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                              <input type="text" id="ids" class="form-control" name="ids" value="<? echo $ido; ?>" hidden="" />
                          
            <div class="row">
              <div class="col-md-6">
                  
		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Polisi</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
					    
 <select class="kendaraan related-post form-control select2-primary"  name="kendaraan" multiple>
     
                              <?php foreach($db->dataKendaraan() as $abc) { ?>  
                                 <option value="<?php echo $abc['id_hdxkendaraan']; ?>" ><?php echo $abc['hdxnama_kendaraan']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                </div>              
                </div>
				  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Toko Sparepart</label>
                          <div class="col-sm-8">
                          
                           	<div class="select2-primary">
					    
 <select class="toko related-post form-control select2-primary"  name="idtoko" multiple>
     
                              <?php foreach($db->tampilToko() as $ab) { ?>  
                                 <option value="<?php echo $ab['tokosparepart_id']; ?>" ><?php echo $ab['namatoko']; ?></option>
                                 <?php } ?>
     
                            </select>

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
                
			  </div>
				 <div class="col-md-6">
               
			<div class="form-group row">
                  <label class="col-sm-4 col-form-label">SITB</label>
                          <div class="col-sm-8">
                           <input type="text" id="nositb" class="form-control" name="nositb" value="<? $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?>" data-toggle="modal" data-target="#modal-sitb" readonly="true"  />
                           <input type="text" id="idsitb" class="form-control" name="idsitb" value="<? echo $dsn['idsitb_hdxsparepart']; ?>"   readonly="true" hidden="" />
                           
                          </div>
                </div>
               
              
					<div class="form-group row">
			                            <label class="col-sm-4 control-label">Upload File Bukti</label>
						<div class="col-sm-8">
			                        	<input type="file" name="uploade" id="uploade" class="form-control" />
						</div>
		                        	</div>
		                        	 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4"><? echo $dsn['hdxpengeluaransparepart_keterangan']; ?></textarea>
                          </div>
                </div>
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<input type="submit" class="btn btn-primary" name="PROSESSPAREPART" value="Proses" /> 
			 
			  </form>
            <!-- /.row -->
</div>
  
   
      
          				<!-- /.modal-content -->
 <div class="modal fade" id="modal-sitb">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Pilih SITB</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
              <table class="table table-bordered table-striped" id="example4">
				  <thead>
				      
		        <tr>
		            
		            <th>ID</th>
		            <th>DO</th>
		            <th>Periode Kerja</th>
		            <th>Action</th>
		        </tr>
		    </thead>
		    <tbody>
			 <?php foreach($db->tampilMasterKwitansiSitb() as $si) { ?>  
			 <tr class="odd gradeX">
				            <td><?php echo $si['idsitb']; ?></td>
				            <td><?php echo $si['no_sitb']; ?></td>
				            <td><?php echo $si['periodekerja']; ?></td>
				            <td align="center">
				            	<a id="<?php echo $si['idsitb']; ?>" class="btn btn-primary btn-sm" onClick="select5(this.id,'<?php echo $si['no_sitb']; ?>')">select</a>
				           	</td>
				        </tr>
				<?php } ?>
		    </tbody>
				</table>
        
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      </div>
      
      <!-- /.modal -->			   
      
      
   
      
   <?php 

	}elseif($_GET['action'] == 'transaksisparepartdetail') {
	    $id=$_GET['id'];
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
      foreach($db->dataPengeluaransparepartDetail($id) as $dsn){ 
      }
    ?>
  
        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA PEMBELIAN SPAREPART <? echo $dsn['id_kendaraan']; ?></h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			<form id="formdatatoko" action="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                  
		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Polisi</label>
                          <div class="col-sm-8">
                              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                              <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true" hidden="" />
                           
                            
                            	<div class="select2-primary">
					    
 <select class="kendaraan related-post form-control select2-primary"  name="kendaraan" multiple>
     
                              <?php foreach($db->dataKendaraan() as $abc) { ?>  
                                 <option value="<?php echo $abc['hdxnama_kendaraan']; ?>" <? if($dsn['id_hdxkendaraan']==$abc['hdxnama_kendaraan']){ ?> selected <? }else{ } ?>><?php echo $abc['hdxnama_kendaraan']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                           
                          </div>
                </div>              
                
				  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Toko Sparepart</label>
                          <div class="col-sm-8">
                          
                             	<div class="select2-primary">
					    
 <select class="toko related-post form-control select2-primary"  name="idtoko" multiple>
     
                              <?php foreach($db->tampilToko() as $ab) { ?>  
                                 <option value="<?php echo $ab['tokosparepart_id']; ?>" <? if($dsn['hdxpengeluaransparepart_toko']==$ab['tokosparepart_id']){ ?> selected <? }else{ } ?>><?php echo $ab['namatoko']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                          </div>
                </div>
                  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                           
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		               <input value="<? echo $dsn['hdxpengeluaransparepart_tanggal']; ?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
			  </div>
				 <div class="col-md-6">
               
			<div class="form-group row">
                  <label class="col-sm-4 col-form-label">SITB</label>
                          <div class="col-sm-8">
                           <input type="text" id="nositb" class="form-control" name="nositb" value="<? $idsitb=$dsn['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?>" data-toggle="modal" data-target="#modal-sitb" readonly="true"  />
                           <input type="text" id="idsitb" class="form-control" name="idsitb" value="<? echo $dsn['idsitb_hdxsparepart']; ?>"   readonly="true" hidden="" />
                           
                          </div>
                </div>
               
              
					<div class="form-group row">
			                            <label class="col-sm-4 control-label">Upload File Bukti</label>
						<div class="col-sm-8">
			                        	<input type="file" name="uploade" id="uploade" class="form-control" />
						</div>
		                        	</div>
		                        	 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4"><? echo $dsn['hdxpengeluaransparepart_keterangan']; ?></textarea>
                          </div>
                </div>
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
<input type="submit" class="btn btn-primary" name="UPDATE" value="Update" />
			 
			  </form>
            <!-- /.row -->
</div>
<? $iditem=$_GET['item']; 
foreach($db->tampileditItem($id, $iditem) as $it) {   } ?> 

   	<div class="invoice p-3 mb-3">
              <!-- title row --><!-- info row --><!-- /.row -->
              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
				  <form id="formbiaya" action="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&id=<? echo $id; ?>&a=<? echo $aa; ?>&b=<? echo $bb;?>" method="POST" class="form-horizontal">
					<strong> Tambah Sparepart :</strong>
					  <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true" hidden=""/>
					  <input type="text" id="iditem" class="form-control" name="iditem" value="<? echo $iditem; ?>" readonly="true" hidden=""/>
		        
                          <div class="row">
                   <div class="col-3 select2-primary">
					    
 <select class="sparepart form-control select2-primary"  name="idsparepart" id="idsparepart" multiple style="width:100%"  >
     
                              <?php 
                              $no=1;
                              foreach($db->tampilSparepart() as $a) { ?>  
                                 <option value="<?php echo $a['sparepart_id']; ?>" data-price="<?php echo $a['hargasparepart']; ?>" data-qty="1" <? if($a['sparepart_id']==$it['sparepart_id']){ ?>selected <? }else{ } ?> ><?php echo $a['namasparepart']; ?> | <?php echo $a['keterangansparepart']; ?></option>
                                 <?php } ?>
     
                            </select>

        </div>
        <div class="col-2">
                           
                           
					  <input type="text" id="a" class="form-control" name="a" value="<?php echo $_GET['a']; ?>" hidden="" />
						<input type="text" id="b" class="form-control" name="b" value="<?php echo $_GET['b']; ?>" hidden="" />
                        
                      <input   name="harga" type="number" class="form-control input-sm" id="harga" placeholder="Harga" value=<? echo $it['hdxpengeluaransparepart_harga']; ?> style="width:100%"  /> 
                     </div>
                     <div class="col-1">
					  <input   name="jumlah" type="number" class="form-control " id="jumlah" placeholder="Jumlah" style="width:100%"  value=<? echo $it['hdxpengeluaransparepart_qty']; ?> /> 
		</div>
		
		<div class=" input-group col-1">
		<input   name="diskon" type="number" class="form-control" id="diskon" placeholder="Diskon" value=<? if($iditem==NULL){ echo $dsn['diskon_toko']; }else{ echo  $it['hdxpengeluaransparepart_diskon'];  } ?>
		/> <div class="input-group-append">
<span class="input-group-text">%</span>
</div>
		</div>
		<div class=" input-group col-1">
		    
		  <? if($_GET['item']==NULL){ ?>  
		<input type="submit" class="btn btn-primary" name="TAMBAHSPAREPART" value="Tambah" />
		<? }else{  ?>
			<input type="submit" class="btn btn-primary" name="UPDATESPAREPART" value="Update" />
			<? } ?>
		</div>
		</div>
				      
				  
					<p>
					  
					  </br>
				  </p>

				  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="10%">Action</th>
                      <th width="5%">No</th>
                      <th width="17%">Sparepart</th>
                      <th width="16%">Qty</th>
                      <th width="16%">Harga</th>
                      <th width="16%">Diskon</th>
                      <th width="18%">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
					
					<?  foreach($db->dataPengeluaransparepartItem($id) as $dn){ ?>
      
                    <tr>
                      <td><a style='cursor:pointer; text-decoration:none;' id="<? echo $dn['idhdxpengeluaransparepart_detail']; ?>" class="delete" title="Delete" onClick="hapusItem(this.id)"><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a>
                <a style='cursor:pointer; text-decoration:none;' href="index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&id=<? echo $id; ?>&a=<? echo $aa; ?>&b=<? echo $bb;?>&item=<? echo $dn['idhdxpengeluaransparepart_detail']; ?>" class="edit" title="Edit"><button type="button" class="btn btn-success" >
                 Edit
                </button></a>
				
						  
					</td>
					
                      <td><? echo $no; $no++; ?></td>
                      <td><? echo $dn['namasparepart']; ?></td>
                      <td><? echo $dn['hdxpengeluaransparepart_qty']; ?></td>
                      <td>Rp. <? echo number_format($dn['hdxpengeluaransparepart_harga']); ?></td>
                      <td><? echo $dn['hdxpengeluaransparepart_diskon']; ?>%</td>
                      <td>Rp. <? echo number_format($subtotal=$dn['hdxpengeluaransparepart_total']); ?></td>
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
     <input type="submit" class="btn btn-primary" name="Simpan" value="Simpan" />  
    </div>
    </form>


  
  
 
  
  

      
          				<!-- /.modal-content -->
 <div class="modal fade" id="modal-sitb">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Pilih SITB</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
              <table class="table table-bordered table-striped" id="example4">
				  <thead>
				      
		        <tr>
		            
		            <th>ID</th>
		            <th>DO</th>
		            <th>Periode Kerja</th>
		            <th>Action</th>
		        </tr>
		    </thead>
		    <tbody>
			 <?php foreach($db->tampilMasterKwitansiSitb() as $si) { ?>  
			 <tr class="odd gradeX">
				            <td><?php echo $si['idsitb']; ?></td>
				            <td><?php echo $si['no_sitb']; ?></td>
				            <td><?php echo $si['periodekerja']; ?></td>
				            <td align="center">
				            	<a id="<?php echo $si['idsitb']; ?>" class="btn btn-primary btn-sm" onClick="select5(this.id,'<?php echo $si['no_sitb']; ?>')">select</a>
				           	</td>
				        </tr>
				<?php } ?>
		    </tbody>
				</table>
        
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      </div>
      
      <!-- /.modal -->			   
      
      
  
      
 
  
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

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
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
<? } if(isset($_POST['PROSESSPAREPART'])) {
			
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        	$kendaraan = $_POST['kendaraan'];
			$id=$_POST['ids'];
			$idtoko = $_POST['idtoko'];
			$idsitb = $_POST['idsitb'];
			$keterangan = $_POST['keterangan'];
			$tanggal = $_POST['tanggal'];
			$namafile=$_FILES['uploade']['name'];
			$nama_file = $id."_".$namafile;
			$ukuran = $_FILES['uploade']['size'];
			$tmp_file = $_FILES['uploade']['tmp_name'];
	 $plat = $db->tampilKendaraan($kendaraan);			
        foreach($plat as $nplat => $noplat){
            $platno=$noplat['hdxnama_kendaraan'];
        }
			$uploadDir = "files/hdxsparepart/";
			$url = "$uploadDir$nama_file";
		
					if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
				move_uploaded_file($tmp_file,$url);
				
				$dataPengeluaran = array(
				    ':id'=>$id,
				    ':kendaraan'=>$kendaraan ,
					':platno'=> $platno,
					':idtoko'=>$idtoko, 
					':idsitb'=>$idsitb, 
					':keterangan'=>$keterangan, 
					':tanggal'=>$tanggal,
					':filename'=>$nama_file,
                    ':url'=>$url
					);
                     $save = $db->savePengeluaransparepart($dataPengeluaran);
		
				    
				?>        
                       	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
	
	
<? }if(isset($_POST['TAMBAHSPAREPART'])) {
        $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$idsparepart = $_POST['idsparepart'];
			$harga = $_POST['harga'];
			$jumlah = $_POST['jumlah'];
			$diskon = $_POST['diskon'];
			
				$dataTambah = array(
					':id'=>$id , 
					':idsparepart'=>$idsparepart, 					
					':harga'=>$harga,
					':jumlah'=>$jumlah,
					':diskon'=>$diskon
					);
                     $save = $db->saveTambah($dataTambah);
				?>        
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>
	<? }if(isset($_POST['UPDATESPAREPART'])) {
        $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$iditem = $_POST['iditem'];
			$idsparepart = $_POST['idsparepart'];
			$harga = $_POST['harga'];
			$jumlah = $_POST['jumlah'];
			$diskon = $_POST['diskon'];
			
				$dataUpdate = array(
					':id'=>$id , 
					':iditem'=>$iditem , 
					':idsparepart'=>$idsparepart, 					
					':harga'=>$harga,
					':jumlah'=>$jumlah,
					':diskon'=>$diskon
					);
                     $save = $db->saveUpdateItem($dataUpdate);
				?>        
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=transaksisparepartdetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>
			
		

	<? }if(isset($_POST['Simpan'])) {
        $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$grandtotal = $_POST['grandtotal'];
		
			
				$Simpan = array(
					':id'=>$id , 
					':grandtotal'=>$grandtotal
					);
                     $save = $db->saveSimpan($Simpan);
				?>        
				<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&f=hdxsparepart&p=sparepart&action=&num=Semua&a=<? echo $a; ?>&b=<? echo $b; ?>';</script>
			
	
	<? }elseif(isset($_POST['UPDATE'])) {
			$num=$_POST['num'];
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        	$kendaraan = $_POST['idkendaraan'];
			$idsparepart = $_POST['idsparepart'];
			$idtoko = $_POST['idtoko'];
			$idsitb = $_POST['idsitb'];
			$keterangan = $_POST['keterangan'];
			$qty = $_POST['qty'];
			$harga = $_POST['harga'];
			$tanggal = $_POST['tanggal'];
			$namafile=$_FILES['uploade']['name'];
			$nama_file = $id."_".$namafile;
			$ukuran = $_FILES['uploade']['size'];
			$tmp_file = $_FILES['uploade']['tmp_name'];
	
			$uploadDir = "files/hdxsparepart/";
			$url = "$uploadDir$nama_file";
		
					if(!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
				move_uploaded_file($tmp_file,$url);
				
				$dataPengeluaran = array(
				    ':num'=>$num,
				    ':kendaraan'=>$kendaraan ,
					':idsparepart'=>$idsparepart , 
					':idtoko'=>$idtoko, 
					':idsitb'=>$idsitb, 
					':keterangan'=>$keterangan, 
					':qty'=>$qty,
					':harga'=>$harga,
					':tanggal'=>$tanggal,
					':filename'=>$nama_file,
                    ':url'=>$url
					);
                     $save = $db->updatePengeluaransparepart($dataPengeluaran);
		
				    
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxsparepart&p=sparepart&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
	
	<?php 
			


		}
   ?>

	 <script>
   function hapussparepart(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?i=hdx&di=dhdx&f=hdxsparepart&p=delete',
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
	                url : 'index.php?f=hdxsparepart&p=deleteitem',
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
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
    

    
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