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

    ?>
   

   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA INVOICE BELUM LUNAS  <a href="index.php?f=invoice&p=pembayaraninvoice&action=lunas"> <button type="button" class="btn btn-primary" >
                  Lunas
				   </button></a></h3> 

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
				


				<div class="form-group row">
					
                 
		
					</br>
			</div>
  <a href="index.php?f=invoice&p=pembayaraninvoice&action=uploadpembayaran"> <button type="button" class="btn btn-primary" >
                  Upload Bayar
				   </button></a>
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
		<th >ID</th>
                    <th >No Invoice</th>
                     <th >Tanggal</th>
                    <th >Total Volume</th>
                    <th >Jumlah</th>
                     <th >PPN</th>
                    <th>Grand Total</th>
                     <th>Diterima</th>
                    <th >Terbayar</th>
                     <th >Sisa</th>
                  <th >Action</th>
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataInvoiceBL() as $dsn){
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                               <td><? echo $dsn['id_invhdx']; ?></td>
                                 <td><? echo $dsn['no_inv']; ?></td>
                                  <td><? echo $dsn['tgl_inv'];  ?></td>
                                  <td><? echo number_format($dsn['totalvolume_inv']); ?></td>
                                      <td>Rp. <? echo number_format($dsn['jumlah_inv']); $totaljumlah +=(int)$dsn['jumlah_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['nominalppn_inv']); $totalppn +=(int)$dsn['nominalppn_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['grandtotal_inv']); $total +=(int)$dsn['grandtotal_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['diterima_inv']); $totalditerima +=(int)$dsn['diterima_inv']; ?></td>
                                 <td align="center">Rp. <? echo number_format((int)$dsn['terbayar_inv']); ?></td>
                                  <td align="center">Rp. <? echo number_format((int)$dsn['diterima_inv']-(int)$dsn['terbayar_inv']); ?></td>
                                 <td align="center">
                                     <a href="index.php?f=invoice&p=invoice&action=detailinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invhdx']; ?>&tab=1"> <button type="button" class="btn btn-primary" >
                  Detail
				   </button></a>
                                     <a href="index.php?f=invoice&p=pembayaraninvoice&action=pembayaran&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invhdx']; ?>"> <button type="button" class="btn btn-primary" >
                  Bayar
				   </button></a>
    <!-- <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idpengeluaran_operasional']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" > Delete </button></a>    -->       
                                 </td>

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                        <td></td>
                                 <td></td>
                                  <td>&nbsp;</td>
                                  <td><strong>Rp. <?php echo number_format($totaljumlah); ?></strong></td>
                                      <td><strong>Rp. <?php echo number_format($totalppn); ?></strong></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                  <td><strong>Rp. <?php echo number_format($totalditerima); ?></strong></td>
                                <td></td>
                                  <td>&nbsp;</td>

                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	


     <?php 

  }  if($_GET['action'] == 'lunas') {
		$today=date('Y-m-d');
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

    ?>
   

   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA INVOICE LUNAS  <a href="index.php?f=invoice&p=pembayaraninvoice&action="> <button type="button" class="btn btn-primary" >
                  Belum Lunas
				   </button></a></h3> 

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
				


				<div class="form-group row">
					
                 
		
					</br>
			</div>
  
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >No Invoice</th>
                     <th >Tanggal</th>
                    <th >Total Volume</th>
                    <th >Jumlah</th>
                     <th >PPN</th>
                    <th>Grand Total</th>
                     <th>Diterima</th>
                    <th >Terbayar</th>
                     <th >Penyusutan</th>
                     <th >Tgl Bayar</th>
                  <th >Action</th>
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataInvoiceL() as $dsn){
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                               
                                 <td><? echo $dsn['no_inv']; ?></td>
                                  <td><? echo $dsn['tgl_inv'];  ?></td>
                                  <td><? echo number_format($dsn['totalvolume_inv']); ?></td>
                                      <td>Rp. <? echo number_format($dsn['jumlah_inv']); $totaljumlah +=$dsn['jumlah_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['nominalppn_inv']); $totalppn +=$dsn['nominalppn_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['grandtotal_inv']); $total +=$dsn['grandtotal_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['diterima_inv']); $totalditerima +=$dsn['diterima_inv']; ?></td>
                                 <td align="center">Rp. <? echo number_format($dsn['terbayar_inv']); $totalterbayar +=$dsn['terbayar_inv']; ?></td>
                                  <td align="center">Rp. <? echo number_format($dsn['diterima_inv']-$dsn['terbayar_inv']); $totalpenyusutan +=$dsn['diterima_inv']-$dsn['terbayar_inv']; ?></td>
                                  <td align="center"><? echo $dsn['tgllunas_inv']; ?></td>
                                 <td align="center">
                                     <a href="index.php?f=invoice&p=invoice&action=detailinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invhdx']; ?>&tab=1"> <button type="button" class="btn btn-primary" >
                  Detail
				   </button></a>
                                     <a href="index.php?f=invoice&p=pembayaraninvoice&action=pembayaran&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invhdx']; ?>"> <button type="button" class="btn btn-primary" >
                  Bayar
				   </button></a>
    <!-- <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idpengeluaran_operasional']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" > Delete </button></a>    -->       
                                 </td>

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                        <td></td>
                                 <td></td>
                                  <td>&nbsp;</td>
                                  <td><strong>Rp. <?php echo number_format($totaljumlah); ?></strong></td>
                                      <td><strong>Rp. <?php echo number_format($totalppn); ?></strong></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                  <td><strong>Rp. <?php echo number_format($totalditerima); ?></strong></td>
                                <td><strong>Rp. <?php echo number_format($totalterbayar); ?></strong></td>
                                <td><strong>Rp. <?php echo number_format($totalpenyusutan); ?></strong></td>
<td>&nbsp;</td>
                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	

    	<? 	
        
    }elseif($_GET['action'] == 'pembayaran') {
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    $id=$_GET['id'];
        
        $view = $db->idMax($id);			
							foreach($view as $d => $kode){
							}
							$k=$kode['id_pembayaran'];
							$k++;
							$ido = $k;
							
		foreach($db->transaksiInvoice($id) as $dsn){ 
      }
    ?>


        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">DATA INVOICE (ID: <? echo $id; ?>) <? if($dsn['status_inv']==0){ ?><span class="badge badge-danger">Belum Selesai</span> <? }elseif($dsn['status_inv']==1){ ?><span class="badge badge-primary">Belum Lunas</span> <? }else{ ?><span class="badge badge-success">Lunas</span> <? } ?></h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
		
          <!-- /.card-header -->
          <div class="card-body">
              <form id="formdatabayar" action="index.php?f=invoice&p=pembayaraninvoice&action=pembayaran" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                        
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Invoice</label>
                          <div class="col-sm-8">
                              <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" hidden  >
                              
                        <input type="text" class="form-control"  name="noinvoice" id="noinvoice" placeholder="No Invoice" value="<? echo $dsn['no_inv']; ?>" readonly="true" >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                            
		            <div class="input-group date" id="tanggalinv" data-target-input="nearest">
		                
		               <input value="<? echo $dsn['tgl_inv']; ?>" id="tanggalinv" name="tanggalinv" type="text" class="form-control" readonly="true" />
                        <div class="input-group-append">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">PT Tujuan</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="tujuan" id="tujuan" placeholder="PT Tujuan" value="<? echo $dsn['pttujuan_inv']; ?>" readonly="true" >
                          </div>
                </div>
                        <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Diterima</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="grandtotal" id="grandtotal" placeholder="Grand Total" value="<? echo number_format((int)$dsn['diterima_inv']); ?>" readonly="true"  >
                          </div>
                </div>
                       <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Sudah Terbayar</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="sudahterbayar" id="sudahterbayar" placeholder="Sudah Terbayar" value="<? echo number_format((int)$dsn['terbayar_inv']); ?>" readonly="true" >
                          </div>
                </div>
                       <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Sisa Hutang</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="sisahutang" id="sisahutang" placeholder="Sisa Hutang" value="<? echo number_format((int)$dsn['diterima_inv']-(int)$dsn['terbayar_inv']); ?>" readonly="true" >
                          </div>
                </div>
                 
			  </div>
				 <div class="col-md-6">
              
		                        	 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4" readonly="true"><? echo $dsn['keterangan_inv']; ?></textarea>
                          </div>
                </div>
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>

 <button type="submit" class="btn btn-primary" name="PROSESLUNAS">Lunas</button>


</div>
  </div>
  
  
  
         <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">PEMBAYARAN</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
   	
          <!-- /.card-header -->
          <div class="card-body">
              
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Pembayaran Ke</label>
                          <div class="col-sm-8">
                          
                        <input type="text" class="form-control"  name="pembayaranke" id="pembayaranke" placeholder="Pembayaran Ke" value="<? echo $ido; ?>" readonly >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal Bayar</label>
                          <div class="col-sm-8">
                            
		            <div class="input-group date" id="tanggalbayar" data-target-input="nearest">
		                
		               <input value="<? echo $today; ?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
         
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nominal Bayar</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control number-separator"  name="nominalbayar" id="nominalbayar" placeholder="Nominal Bayar"   >
                        
							    <input type="text" id="nominal" name="nominal" hidden  />
                          </div>
                </div>
             
               
                
		      
           		         
          
                       		        
      
            
                 
			  </div>
				 <div class="col-md-6">
              
		                        	 <div class="form-group row">
     <table class="table table-striped" width="100%">
    <thead>
    <tr>
        
         <td>Action</td>
        <td width="20%">Pembayaran Ke</td>
        <td>Tanggal Bayar</td>
        <td>Nominal Bayar</td>
    </tr>
     </thead>
    <tbody>
         <? foreach($db->dataPembayaranInv($id) as $d){ ?>
        <tr>
             <td></td>
             <td><? echo $d['pembayaran_ke']; ?></td>
             <td><? echo $d['tanggal_bayar']; ?></td>
             <td>Rp. <? echo number_format($d['nominal_bayar']); ?></td>
        </tr>
 <? } ?>
     </tbody>
</table>
                </div>
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>



			  <button type="submit" class="btn btn-primary" name="PROSESBAYAR">Bayar</button>
			  </form>
            <!-- /.row -->
</div>
  </div>
  
  	<? 	
        
    }elseif($_GET['action'] == 'uploadpembayaran') {

	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    $id=$_GET['id'];
         $tab=$_GET['tab'];    
         
          $year=date('Y');
  
  if($y==NULL){
     $select=$year; 
  }else{ $select=$y; }
    ?>


        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">Upload Pembayaran</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
 
          <!-- /.card-header -->
          <div class="card-body">
              <form id="formdata" action="index.php?f=invoice&p=pembayaraninvoice&action=uploadpembayaran" method="POST" enctype="multipart/form-data" class="form-horizontal">
              
            <div class="row">
              <div class="col-md-6">
                 
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tahun Invoice</label>
                          <div class="col-sm-8">
                        <select class="form-control" name="tahun" id="tahun"  style="width:100%">
   <? for ($tahun =2022; $tahun <= $year; $tahun++) { ?>
<option value="<? echo $tahun; ?>" <? if($tahun==$select) { ?> selected <? } ?>><? echo $tahun;?></option>
<? } ?>
</select>
                          </div>
                </div>

                       		        
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">File Upload</label>
                          <div class="col-sm-8">
                        <input size="5" type="file" id="filepembayaran" class="form-control" name="filepembayaran" style="width:100%" />
                          </div>
                </div>
                  
                 
                 
			  </div>
				

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>

			
			 <input type="submit" name="UPLOADBAYAR" id="UPLOADBAYAR" class="btn btn-success"  value="Upload" />   
			 </form>
            <!-- /.row -->
</div>
  </div>
  
 <?php 

   } if($_GET['action'] == 'cekupload') {
		$today=date('Y-m-d');
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
$year=$_GET['year'];
    ?>
   

   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">Sinkron Data Pembayaran</h3> 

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
				


				<div class="form-group row">

			</div>
 Tidak Ada Data
                        <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >No Invoice</th>
                     <th >Pengurang</th>
                    <th >Bayar</th>
                    <th >Total Bayar</th>
                   
                    
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $noo=0;
                           foreach($db->dataPembayaranNS($year) as $d){
                             $inv=  $d['noinvoice'];
                             foreach($db->dataCek($inv,$year) as $dd){}
                             $count=$dd['COUNT'];
                             
                             if($count==0){ $noo++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $noo; ?></td>
                               
                                 <td><? echo $d['noinvoice']; ?></td>
                                  <td><? echo number_format($d['pengurang']); ?></td>
                                  <td><? echo number_format($d['nominalbayar']);  ?></td>
                                      <td>Rp. <? echo number_format($d['totalbayar']);  ?></td>
                                     
                                 
                                    </tr> <? } ?>
                             
                          
                            <?php  
 } ?>
                                </tbody>
                                
              </table>             
  </br>
 </hr>
 </br>
<form id="formdata" action="index.php?f=invoice&p=pembayaraninvoice&action=lunas" method="POST" enctype="multipart/form-data" class="form-horizontal">
     <input type="text" class="form-control"  name="tahun" id="tahun" value=<? echo $year; ?>  >
 <input type="submit" name="prosespembayaran" id="prosespembayaran" class="btn btn-success"  value="Proses Pembayaran" />
     </form>
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >No Invoice</th>
                     <th >Pengurang</th>
                    <th >Bayar</th>
                    <th >Total Bayar</th>
                     <th >Inv Sys</th>
                    <th>Total Hutang</th>
                    
                    
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataPembayaranUpload($year) as $dsn){
                               
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                               
                                 <td><? echo $dsn['noinvoice']; ?></td>
                                  <td><? echo number_format($dsn['pengurang']); $totalpengurang +=$dsn['pengurang']; ?></td>
                                  <td><? echo number_format($dsn['nominalbayar']); $totalnominal +=$dsn['nominalbayar']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['totalbayar']); $totalbayar +=$dsn['totalbayar']; ?></td>
                                      <td><? echo $dsn['no_inv']; ?></td>
                                      <td>Rp. <? echo number_format($dsn['diterima_inv']); $hutang +=$dsn['diterima_inv']; ?></td>
                                 
                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                        <td></td>
                                 <td><strong>Rp. <?php echo number_format($totalpengurang); ?></strong></td>
                                  <td><strong>Rp. <?php echo number_format($totalnominal); ?></strong></td>
                                  <td><strong>Rp. <?php echo number_format($totalbayar); ?></strong></td>
                                      <td></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($hutang); ?></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	


    
    
  
   <? 	}if(isset($_POST['PROSESLUNAS'])) { 
       
       	$id = $_POST['id'];
       $dataLunas = array(
           ':id'=>$id
           	);
                     $save = $db->saveLunas($dataLunas);
       ?>
       	<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=invoice&p=pembayaraninvoice&action=pembayaran&id=<? echo $id; ?>';</script>
  <? 	}if(isset($_POST['PROSESBAYAR'])) {
			
			$id = $_POST['id'];
			$pembayaranke=$_POST['pembayaranke'];
			$grandtotal=$_POST['grandtotal'];
			$sudahterbayar=$_POST['sudahterbayar'];
			$sisahutang=$_POST['sisahutang'];
			$tanggal=$_POST['tanggal'];
			$nominal=$_POST['nominal'];
			$totalpiutang=$sudahterbayar+$nominal;
				$dataBayar = array(
					':id'=>$id, 
					':pembayaranke'=>$pembayaranke, 
					':grandtotal'=>$grandtotal,
					':sudahterbayar'=>$sudahterbayar,
					':sisahutang'=>$sisahutang,
					':tanggal'=>$tanggal,
					':nominal'=>$nominal,
					':totalpiutang'=>$totalpiutang
				
					);
                     $save = $db->saveBayar($dataBayar);
	
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=invoice&p=pembayaraninvoice&action=pembayaran&id=<? echo $id; ?>';</script>
	<?php } ?>
	
			  <? 	if(isset($_POST['prosespembayaran'])) {
			$year = $_POST['tahun'];
			foreach($db->dataPembayaranUpload($year) as $n){
			    $th=$year;
			  $id_invhdx=  $n['id_invhdx'];
			  $noinvoice=$n['noinvoice'];
              $pengurang=$n['pengurang']; 
               $nominalbayar=$n['nominalbayar'];
                $totalbayar=$n['totalbayar'];
                $no_inv =  $n['no_inv']; 
                $diterima_inv=$n['diterima_inv'];
               $tglbayar=$n['tglbayar'];
                
                $prosespembayaran = array(
                    ':year'=>$th,
                    ':id_invhdx'=>$id_invhdx,
					':noinvoice'=>$noinvoice, 
					':pengurang'=>$pengurang, 
					':nominalbayar'=>$nominalbayar,
					':totalbayar'=>$totalbayar,
					':no_inv'=>$no_inv,
					':diterima_inv'=>$diterima_inv,
					':tglbayar'=>$tglbayar
					);
                     $save = $db->saveProsesPembayaran($prosespembayaran);
                     
	
			}

				
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=invoice&p=pembayaraninvoice&action=lunas';</script>
	<?php } ?>
   	<? if(isset($_POST['UPLOADBAYAR'])){
    
			
          $tahun= $_POST['tahun'];
		  
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filepembayaran']['name']);
		
		move_uploaded_file($_FILES['filepembayaran']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			
			if ($Key < 2) continue;	
			$inv=$Row[2];
			 $sipb=$Row[6];
			 $pengurang=$Row[8];
			 $bayar=$Row[9];
			 $totalbayar=$pengurang+$bayar;	
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $Row[10])));
            

			 if($inv==NULL or $tanggal=='1970-01-01'){
			     
			     }else{
			     
			 $dataExcelBayar = array(
             ':inv'=>$inv,
              ':sipb'=>$sipb,
             ':tahun'=>$tahun,
            ':pengurang'=>$pengurang,
  	         ':bayar'=>$bayar,
  	         ':totalbayar'=>$totalbayar,
  	          ':tanggal'=>$tanggal
					);
        $save = $db->prosesUploadBayar($dataExcelBayar);  
}
 
}
		unlink($_FILES['filepembayaran']['name']);

	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=invoice&p=pembayaraninvoice&action=cekupload&year=<? echo $tahun; ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    } ?>	
	             
         
  
  		 <script src="https://cdn.jsdelivr.net/gh/amiryxe/easy-number-separator/easy-number-separator.js"></script>	
<script>
    easyNumberSeparator({
      selector: '.number-separator',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#nominal',
    })
  </script>
      