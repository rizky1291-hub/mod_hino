<?php

include("proses.php");
$db=new proses();


?>
 <?php 

    if($_GET['action'] == '') {
		$today=date('Y-m-d');
			$a=date('m/d/Y', strtotime($_GET['a'] ?? ''));
	$b=date('m/d/Y', strtotime($_GET['b'] ?? ''));
	$aa=$_GET['a'] ?? '';
	$bb=$_GET['b'] ?? '';

    ?>
   

   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA INVOICE</h3> 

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
				

<form id="prosesfilter" action="index.php?i=hdx&f=invoice&p=invoice&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
	<a href="index.php?f=invoice&p=invoice&action=transaksiinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>
<a href="index.php?f=invoice&p=invoice&action=uploadinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Upload Invoice
				   </button></a>
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
		<th >ID</th>
                    <th >No Invoice</th>
                    <th >No SIPB</th>
                     <th >Tanggal</th>
                    <th >Total Voloume</th>
                    <th >Jumlah</th>
                     <th >PPN</th>
                    <th>Grand Total</th>
                     <th>Terbayar</th>
                     <th>Tanggal Lunas</th>
                    <th >Status</th>
                  <th >Action</th>
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataInvoice($aa, $bb) as $dsn){
                               
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                <td><? echo $dsn['id_invhdx']; ?></td>
                                 <td><? echo $dsn['no_inv']; ?></td>
                                 <td><? 
                                 $id= $dsn['id_invhdx'];
                                foreach($db->dataInvDetail($id) as $invDetail){
                                    echo $invDetail['nosipb_inv']; echo " ";
                                    }

                                  ?></td>
                                  <td><? echo $dsn['tgl_inv'];  ?></td>
                                  <td><? echo number_format($dsn['totalvolume_inv']); ?></td>
                                      <td>Rp. <? echo number_format($dsn['jumlah_inv']); $totaljumlah +=$dsn['jumlah_inv']; ?></td>
                                      <td>Rp. <? echo number_format($nominalppninv=(int)$dsn['nominalppn_inv']); $totalppn +=$nominalppninv; ?></td>
                                      <td>Rp. <? echo number_format((int)$dsn['grandtotal_inv']); $total +=(int)$dsn['grandtotal_inv']; ?></td>
                                       <td>Rp. <? echo number_format($terbayarinv=(int)$dsn['terbayar_inv']); $totalterbayar +=$terbayarinv; ?></td>
                                        <td><? if($dsn['tgllunas_inv']=='0000-00-00') { }else{ echo $dsn['tgllunas_inv'];} ?></td>
                                 <td align="center"><? if($dsn['status_inv']==0){ ?><span class="badge badge-danger">Belum Selesai</span> <? }elseif($dsn['status_inv']==1){ ?><span class="badge badge-primary">Belum Lunas</span> <? }else{ ?><span class="badge badge-success">Lunas</span> <? } ?></td>
                                 <td align="center">
                                     <a href="index.php?f=invoice&p=invoice&action=detailinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invhdx']; ?>&tab=1"> <button type="button" class="btn btn-primary" >
                  Edit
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
                                 <td></td>
                                  <td>&nbsp;</td>
                                  <td><strong>Rp. <?php echo number_format($totaljumlah); ?></strong></td>
                                      <td><strong>Rp. <?php echo number_format($totalppn); ?></strong></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                 <td><strong>Rp. <?php echo number_format($totalterbayar); ?></strong></td>
                                 <td></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	

	<? 	
        
    }elseif($_GET['action'] == 'transaksiinvoice') {
	   
$viewIdInv = $db->viewIdInvoice();			
foreach($viewIdInv as $dSp => $kodeinv){
}
$kdMaxInv = $kodeinv['id_invhdx'];
$noUrutcus = (int) substr($kdMaxInv,0, 11);
$noUrutcus++;
$ido = sprintf("%00s", $noUrutcus);
			$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

$period=romanNumerals(date('n', strtotime($_GET['a']))).("/").date('y', strtotime($_GET['a']));
$view = $db->viewId($period);			
foreach($view as $d => $kod){
}
$kdMax2= $kod['no_inv']+1;


$jadi =sprintf("%03s", $kdMax2).("/").("INV/MSJ-BGA/").romanNumerals(date('n', strtotime($_GET['a']))).("/").date('y', strtotime($_GET['a']));
                         
    ?>


        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA INVOICE (ID: <? echo $ido; ?>)</h3>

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
              <form id="formdata" action="index.php?f=invoice&p=invoice&action=" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                        
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Invoice</label>
                          <div class="col-sm-8">
                              <input type="text" id="id" class="form-control" name="id" value="<? echo $ido; ?>" hidden  >
                            
                        <input type="text" class="form-control"  name="noinvoice" id="noinvoice" placeholder="No Invoice" value="<? echo $jadi; ?>"  >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                            
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		                
		               <input value="<?  echo $today; ?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
         
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">PT Tujuan</label>
                          <div class="col-sm-8 select2-primary">
                         <select class="tujuan related-post form-control select2-primary"  name="tujuan" multiple>
     
                              <?php foreach($db->tujuanPT() as $tpt) { ?>  
                                 <option value="<?php echo $tpt['singkatan_pt']; ?>" ><?php echo $tpt['singkatan_pt']; ?></option>
                                 <?php } ?>
     
                            </select>     
                        
                          </div>
                </div>
             
               
                
		      
           		         
          
                       		        
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Penerima</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="penerima" id="penerima" placeholder="Nama Penerima"  >
                          </div>
                </div>
                  
                     <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Lokasi Tujuan</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="lokasitujuan" id="lokasitujuan" placeholder="Lokasi Tujuan"  >
                          </div>
                </div>
                      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Faktur</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="nofaktur" id="nofaktur" placeholder="No Faktur"  >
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

			  <button type="submit" class="btn btn-primary" name="PROSESSINVOICE">Proses</button>
			  </form>
            <!-- /.row -->
</div>
  </div>
  
    	<? 	
        
    }elseif($_GET['action'] == 'uploadinvoice') {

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
            <h3 class="card-title">Upload Invoice</h3>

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
              <form id="formdata" action="index.php?f=invoice&p=invoice&action=uploadinvoice" method="POST" enctype="multipart/form-data" class="form-horizontal">
              
            <div class="row">
              <div class="col-md-6">
                 
         
                       		        
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">File Upload</label>
                          <div class="col-sm-8">
                        <input size="5" type="file" id="fileinvoice" class="form-control" name="fileinvoice" style="width:100%" />
                         <input type="text" class="form-control"  name="sortir" id="sortir"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
                          </div>
                </div>
                  
                 
                 
			  </div>
				

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>

			
			 <input type="submit" name="UPLOADINVOICE" id="UPLOADINVOICE" class="btn btn-success"  value="Upload" />   
			 </form>
            <!-- /.row -->
</div>
  </div>    

 	<? 	
        
    }elseif($_GET['action'] == 'detailinvoice') {

	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    $id=$_GET['id'];
         $tab=$_GET['tab'];                
    ?>


        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">DATA INVOICE (ID: <? echo $id; ?>)</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          <?
 foreach($db->transaksiInvoice($id) as $dsn){ 
      }
	?>		
          <!-- /.card-header -->
          <div class="card-body">
              <form id="formdata" action="index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                        
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Invoice</label>
                          <div class="col-sm-8">
                              <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" hidden  >
                              
                        <input type="text" class="form-control"  name="noinvoice" id="noinvoice" placeholder="No Invoice" value="<? echo $dsn['no_inv']; ?>"  >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                            
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		                
		               <input value="<? echo $dsn['tgl_inv']; ?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
         
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">PT Tujuan</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="tujuan" id="tujuan" placeholder="PT Tujuan" value="<? echo $dsn['pttujuan_inv']; ?>"  >
                          </div>
                </div>
             
               
                
		      
           		         
          
                       		        
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Penerima</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="penerima" id="penerima" placeholder="Nama Penerima" value="<? echo $dsn['penerima_inv']; ?>"  >
                          </div>
                </div>
                  
                     <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Lokasi Tujuan</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="lokasitujuan" id="lokasitujuan" placeholder="Lokasi Tujuan" value="<? echo $dsn['lokasitujuan_inv']; ?>"  >
                          </div>
                </div>
                  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Faktur</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="nofaktur" id="nofaktur" placeholder="No Faktur" value="<? echo $dsn['faktur_inv']; ?>"  >
                          </div>
                </div>
                 
			  </div>
				 <div class="col-md-6">
              
		                        	 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4"><? echo $dsn['keterangan_inv']; ?></textarea>
                          </div>
                </div>
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Hitungan</label>
                          <div class="col-sm-8">
                           <select class="form-control" id="hitungan" name="hitungan">
                          <option <? if($dsn['hitungan']==0){ ?> selected <? }else{ } ?> value='0'>Kurangi Jumlah</option>
                          <option <? if($dsn['hitungan']==1){ ?> selected <? }else{ } ?> value='1'>Kurangi Inv</option>
                        </select>
                          </div>
                </div>
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>

			
			 <button type="submit" class="btn btn-primary" name="UPDATEINVOICE">Update</button>
		 <a href="index.php?f=invoice&p=pembayaraninvoice&action=pembayaran&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invhdx']; ?>"> <button type="button" class="btn btn-primary" >
                  Bayar
				   </button></a>
            <!-- /.row -->
</div>
  </div>
  
  

<div class="row">
<div class="col-md-12">
            <div class="card card-primary card-tabs">
              <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='1'){ ?> active <? }else{ } ?>" id="custom-tabs-four-rincian-tab" data-toggle="pill" href="#custom-tabs-four-rincian" role="tab" aria-controls="custom-tabs-four-operasional" aria-selected="<? if($tab=='1'){ ?> true <? }else{ } ?>">Rincian Invoice</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='2'){ ?> active <? }else{ } ?>" id="custom-tabs-four-pengiriman-tab" data-toggle="pill" href="#custom-tabs-four-pengiriman" role="tab" aria-controls="custom-tabs-four-kantor" aria-selected="<? if($tab=='2'){ ?> true <? }else{ } ?>">laporan Pengiriman</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='3'){ ?> active <? }else{ } ?>" id="custom-tabs-four-bahanbakar-tab" data-toggle="pill" href="#custom-tabs-four-bahanbakar" role="tab" aria-controls="custom-tabs-four-shift" aria-selected="<? if($tab=='3'){ ?> true <? }else{ } ?>">Pemakaian Bahan Bakar</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                    
        <div class="tab-pane fade <? if($tab=='1'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-rincian" role="tabpanel" aria-labelledby="custom-tabs-four-rincian-tab">
<div class="invoice p-3 mb-3">
    	<strong> Tambah Item Invoice :</strong>
					  <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true"  hidden  />
					  <div class="col-1"> 
                   <input placeholder="Pilih SITB" type="text" id="pilihsitb" data-toggle="modal" data-target="#modal-pilihsitb" class="form-control input-sm  validate[required]" name="pilihsitb"  readonly />
                   </div>
					  
                          <div class="row">
                         
                   <div class="col-2 select2-primary">
     Periode : <input type="text" class="form-control"  name="periode" id="sortir"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
    <input type="text" class="form-control"  name="sort" id="sort"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
        </div>
         <div class="col-1 select2-primary">

Pilih PKS : <input type="text" class="form-control"  name="pks" id="pks"  >
        </div>
         <div class="col-1 select2-primary">
Pilih Tongkang :<input type="text" class="form-control"  name="tongkang" id="tongkang"  >
        </div>
        <div class="col-2">
         No Kontrak :    <input   name="nokontrakk" type="text" class="form-control" id="nokontrakk" placeholder="No Kontrak"  /> 
                   
                     </div>
                     <div class="col-2">
       No SIPB :      <input   name="nosipb" type="text" class="form-control" id="nosipb" placeholder="No SIPB"  /> 
                   
                     </div>
                     <div class="col-1">
         Volume :    <input   name="volumeinv" type="text" class="form-control" id="volumeinv"  placeholder="Volume"  /> 
                   
                     </div>
                      <div class="col-1">
           Harga :  <input   name="hargainv" type="text" class="form-control" id="hargainv" placeholder="Harga"   /> 
                   
                     </div>  <div class="col-1">
           Total BBM :  <input   name="totbbm" type="text" class="form-control" id="totbbm" placeholder="Total BBM"   /> 
                   
                     </div>
		  <div class="col-1">
           Total Harga BBM :  <input   name="hargabbm" type="text" class="form-control" id="hargabbm" placeholder="Harga BBM"   /> 
                   
                     </div>
		<div class=" input-group col-1">
		<input type="submit" class="btn btn-primary" name="TAMBAHITEM" id="TAMBAHITEM" value="Tambah" />
		</div>
		</div>
     </br>
    
 	  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     <th width="5%"></th>
                      <th width="5%">No</th>
                      <th width="17%">Uraian</th>
                      <th width="17%">Volume</th>
                      <th width="16%">Harga</th>
                      <th width="16%">Jumlah</th>
                    </tr>
                    </thead>
                    <tbody>

      	<?  foreach($db->dataInvDetail($id) as $invDetail){ ?>
                    <tr>
                        <td><a style='cursor:pointer; text-decoration:none;' id='<?  echo  $invDetail['id_detailinv']; ?>' class="btn btn-danger" title="Delete" onClick='hapus2(this.id)' >Delete</a></td>
                      <td><?  $ng++; echo $ng;  ?></td>
                       <td>Ongkos Angkut CPO : <? echo $invDetail['periodeawal_inv']; ?> s/d <? echo $invDetail['periodeakhir_inv']; ?>
                       </br>
                       Dari PKS : <? echo $invDetail['pks_inv']; ?> ke <? echo $invDetail['tujuan_inv']; ?>
                       </br>
                       No Kontrak :   <? echo $invDetail['nokontrak_inv']; ?>
                       </br>
                       No SIPB : <? echo $invDetail['nosipb_inv']; ?>
                       </td>
                       <td><? echo number_format($invDetail['volume_inv']);  $totalvolume +=$invDetail['volume_inv']; ?> </td>
                      <td><? echo number_format($invDetail['harga_inv']);  ?></td>
                      <td><? echo number_format($invDetail['jumlah_inv']); $totaljumlah +=$invDetail['jumlah_inv']; ?></td>
                    </tr>
	    	<? } ?>
			
					
                    </tbody>
                    <tfoot>
                        <tr>
                       <td ></td>
                       <td ></td>
                      <td ><strong>Total</strong></td>
                       <td ><strong><? echo number_format($totalvolume); ?></strong> <input  hidden name="grandvolume" type="text" class="form-control" id="grandvolume" value=<? echo $totalvolume; ?>  /></td>
                       <td ></strong></td>
                       <td ></td>
                    </tr>
                     <tr>
                       <td></td>
                        <td ></td>
                      <td >Pemakaian BBM : <?  foreach($db->totalSolar($id) as $ts){ echo number_format((int)$ts['totalbbm_inv']); }
		if($ts['totalbbm_inv']==0){
			$totahargabbm=0;
		}else{
		$totahargabbm=(int)$ts['tothargabbm_inv']/(int)$ts['totalbbm_inv'];
		}
		
		?>  Liter <input  hidden name="grandbbm" type="text" class="form-control" id="grandbbm" value=<? echo $ts['totalbbm_inv']; ?>  /> </td>
                       <td ></td>
                       <td><strong>Jumlah</strong></td>
                      <td><strong>Rp. <? echo number_format($totaljumlah); ?></strong> <input hidden  name="grandjumlah" type="text" class="form-control" id="grandjumlah" value=<? echo $totaljumlah; ?>  /> </td>
                    </tr>
                    <tr>
                       <td></td>
                        <td ></td>
                      <td >Harga BBM : <?  echo number_format($totahargabbm, 2); ?>  <input hidden  name="grandhargabbm" type="text" class="form-control" id="grandhargabbm" value=<? echo round($totahargabbm, 2); ?>  /></td>
                       <td ></td>
                       <td><strong>PPN <? echo $dsn['ppn_inv'];?>%</strong></td>
                      <td><strong>Rp. <? echo number_format($ppn=($dsn['ppn_inv']/100)*$totaljumlah); ?> <input  hidden name="grandppn" type="text" class="form-control" id="grandppn" value=<? echo $ppn; ?>  /></strong>
                      	
                      </td>
                    </tr>
                     <tr>
                       <td></td>
                        <td ></td>
                      <td >Total Harga BBM : <?  echo number_format($ts['tothargabbm_inv']); ?>  <input hidden  name="grandtothargabbm" type="text" class="form-control" id="grandtothargabbm" value=<? echo $ts['tothargabbm_inv']; ?>  /></td>
                       <td ></td>
                       <td><strong>Grand Total</strong></td>
                      <td><strong>Rp. <? echo number_format($grandtotal=$totaljumlah+$ppn); ?><input hidden   name="grandtotal" type="text" class="form-control" id="grandtotal" value=<? echo $grandtotal; ?>  /></strong>
                      	
                      </td>
                    </tr>
                   <tr>
                       <td></td>
                        <td ></td>
                      <td ></td>
                       <td ></td>
                       <td><strong>PPH <? echo $dsn['pph_inv'];?>%</strong></td>
                      <td><strong>Rp. <? echo number_format($pph=($dsn['pph_inv']/100)*$totaljumlah); ?> <input hidden   name="grandpph" type="text" class="form-control" id="grandpph" value=<? echo $pph; ?>  /></strong>
                      	
                      </td>
                    </tr>
                     <tr>
                       <td></td>
                      <td ></td>
                       <td ></td>
                       <td ></td>
                       <td><strong>Diterima</td>
                      <td><strong>Rp. <? if($dsn['hitungan']==0){ echo number_format($diterima=($grandtotal-$pph-$ts['tothargabbm_inv'])); }else{ echo number_format($diterima=($totaljumlah-$pph)); } ?> <input hidden   name="diterima" type="text" class="form-control" id="diterima" value=<? echo $diterima; ?>  /></strong>
                      	
                      </td>
                    </tr>
                    </tfoot>
                  </table>
					
                </div>

                  </div> 
                  
                  
       <div class="tab-pane fade <? if($tab=='2'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-pengiriman" role="tabpanel" aria-labelledby="custom-tabs-four-pengiriman-tab">

   	<div class="invoice p-3 mb-3">
              <!-- title row --><!-- info row --><!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
					     Contoh template 
            <a href="/pages/importmasterkwitansiul/ContohUploadInvoicePengiriman.xlsx">DOWNLOAD </a>
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Pastikan file yang di upload adalah file excel dan memiliki 1 sheet saja<br/>
  
 </div>

		<div class="row">
		         <div class="col-1 select2-primary">
Pilih PKS : <select class="pks related-post form-control select2-primary"  name="pks" multiple>
     
                              <?php foreach($db->pksasal() as $pks) { ?>  
                                 <option value="<?php echo $pks['nama_hdxpks']; ?>" ><?php echo $pks['nama_hdxpks']; ?></option>
                                 <?php } ?>
     
                            </select>
        </div>
         <div class="col-1 select2-primary">
Pilih Tongkang : <select class="tongkang related-post form-control select2-primary"  name="tongkang"  multiple>
     
                              <?php foreach($db->tongkang() as $tongkang) { ?>  
                                 <option value="<?php echo $tongkang['hdxnama_tongkang']; ?>" ><?php echo $tongkang['hdxnama_tongkang']; ?></option>
                                 <?php } ?>
     
                            </select>
        </div>       
        <div class="col-1 select2-primary">
         No Kontrak :    <input   name="nokontrak" type="text" class="form-control" id="nokontrak" placeholder="No Kontrak"  /> 
                   
                     </div>
                           <div class="col-1 select2-primary">
         Harga :    <input   name="harga" type="text" class="form-control" id="harga" placeholder="harga"  /> 
                   
                     </div>    
                     <div class="col-3 select2-primary">
                      Upload file : <input size="5" type="file" id="filpengiriman" class="form-control" name="filpengiriman" style="width:100%" />
                             </div>
    <div class="col-1 select2-primary">
    <br> <input type="submit" name="UPLOADPENGIRIMAN" id="UPLOADPENGIRIMAN" class="btn btn-success"  value="Upload" />   
    
                         </div>
                         </div>
					<p>
					  </br>
				  </p>
				  
<table class="table table-striped" width="100%">
    <thead>
    <th>
        <td>No</td>
        <td>Periode</td>
        <td>PKS</td>
        <td>Tujuan</td>
        <td>No Kontrak</td>
        <td>No SIPB</td>
        <td>Volume</td>
      <td>Harga</td>
    </th>
    </thead>
    <tbody>
        <?  foreach($db->dataRangkumanPengiriman($id) as $rp){ ?>

    <tr>
        <td><a href data-toggle="modal" data-target="#modal-lg" /><button type="submit" class="btn btn-primary"/>RINCIAN</button></a></td>
        <td><? $n++; echo $n; ?></td>
        <td> <?  foreach($db->dataPeriodePengirimanawal($id) as $pp){ echo $pp['tglblk_inv']; } ?> s/d <?  foreach($db->dataPeriodePengirimanakhir($id) as $pa){ echo $pa['tglblk_inv']; } ?></td>
        <td><? echo $rp['pks_inv']; ?> </td>
        <td><? echo $rp['tongkang_inv']; ?></td>
        <td><? echo $rp['nokontrak_inv']; ?></td>
        <td><? echo $rp['nositb_inv']; ?></td>
        <td><? echo ($rp['nettoblk_inv']); ?></td>
        <td><? echo $rp['harga_inv']; ?></td>
    </tr>
    <? } ?>
    </tbody>
</table>
                
                <!-- /.col -->
      </div>
              <!-- /.row --><!-- /.row -->

              <!-- this row will not appear when printing -->
    </div>
              </div>
        </div>              
                    
      
             <div class="tab-pane fade <? if($tab=='3'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-bahanbakar" role="tabpanel" aria-labelledby="custom-tabs-four-bahanbakar-tab">

   	<div class="invoice p-3 mb-3">
              <!-- title row --><!-- info row --><!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
						     Contoh template 
            <a href="/pages/importmasterkwitansiul/CContohUploadInvoiceSolar.xlsx">DOWNLOAD </a>
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Pastikan file yang di upload adalah file excel dan memiliki 1 sheet saja<br/>
  
 </div>
		<div class="row">
		         <div class="col-3 select2-primary">
Pilih No SITB : <select class="sitb related-post form-control select2-primary" style="width:100%"  name="sitb" multiple>
     
                            <?  foreach($db->dataInvDetail($id) as $invDetail){ ?>
                                 <option value="<?php echo $invDetail['nosipb_inv']; ?>" ><?php echo $invDetail['nosipb_inv']; ?></option>
                                 <?php } ?>
     
                            </select>
        </div>
        
             <div class="col-3 select2-primary">
                      Upload file : <input size="5" type="file" id="filebahanbakar" class="form-control" name="filebahanbakar" style="width:100%" />
                             </div>
    <div class="col-1 select2-primary">
    <br> <input type="submit" name="UPLOADBAHANBAKAR" id="UPLOADBAHANBAKAR" class="btn btn-success"  value="Upload" />   
    
                         </div>
                         </div>
					<p>
					  </br>
				  </p>
				  
<table class="table table-striped" width="100%">
    <thead>
    <th>
        <td>No</td>
         <td>No SIPB</td>
        <td>Tanggal</td>
        <td>Solar</td>
        
    </th>
    </thead>
    <tbody>
        <?  foreach($db->dataRangkumanBahanbakar($id) as $rb){ ?>

    <tr>
        <td><a href data-toggle="modal" data-target="#modal-bahanbakar" /><button type="submit" class="btn btn-primary"/>RINCIAN</button></a></td>
        <td><? $nn++; echo $nn; ?></td>
        <td> <?  echo $rb['nositb_bahanbakar']; ?></td>
        <td> <?  echo $rb['tanggal_bahanbakar']; ?></td>
        <td><? echo $rb['solar_bahanbakar']; ?> </td>
       
    </tr>
    <? } ?>
    </tbody>
</table>
                
                <!-- /.col -->
      </div>
              <!-- /.row --><!-- /.row -->

              <!-- this row will not appear when printing -->
    </div>
              </div>
        </div>                



                </div>
                <input type="submit" class="btn btn-primary" id="Simpan" name="Simpan" value="Simpan" />   
                 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default"><i class="fas fa-print"></i> Print</a>	 
                </form>
              </div>
              <!-- /.card -->
            </div>
          </div>
</div>







 <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Data Rincian Pengiriman</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
            
				  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     
                      <th width="5%">No</th>
                      <th width="18%">No SITB</th>
                      <th width="17%">Nama Supir</th>
                      <th width="16%">No polisi</th>
                       <th width="16%">Tanggal</th>
                    <th width="16%">No Tiket</th>
                           <th width="16%">Netto BLK</th>
                    </tr>
                    </thead>
                    <tbody>
					<?  foreach($db->dataRincianPengiriman($id) as $dn){ ?>
                    <tr>
                      
                      <td><?  $il++; echo $il;  ?></td>
                      <td><? echo $dn['nositb_inv']; ?></td>
                      <td><? echo $dn['namasupir_inv']; ?></td>
                      <td><? echo $dn['nopolisi_inv']; ?></td>
                       <td><? echo $dn['tglblk_inv']; ?></td>
                        <td><? echo $dn['notiket_inv']; ?></td>
                           <td><? echo number_format($dn['nettoblk_inv']); ?></td>
                    </tr>
						<? $total +=$dn['nettoblk_inv'];
					}
							 ?>
           
                    </tbody>
                  </table>
					  <table class="table table-striped" width="100%">
                    <tbody>
                    <tr>
                      <td width="45%">&nbsp;</td>
                      <td ></td>
                        <td ></td>
                       <td ></td>
                       <td ></td>
                       <td ></td>
                      <td width="16%"><strong>Total</strong></td>
                      <td width="18%"><strong><? echo number_format($total); ?></strong>
                  
                      </td>
                    </tr>
                    </tbody>
                  </table>
            
            
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
      
      <div class="modal fade" id="modal-pilihsitb">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Pilih SITB</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                
                <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     
                      <th width="5%">No</th>
                      <th width="18%">No Sitb</th>
                      <th width="17%">Periode Kerja</th>
                      <th width="16%">PKS</th>
                       <th width="16%">Tujuan</th>
                    <th width="16%">Tongkang</th>
                     <th width="16%">Volume</th>
                      <th width="16%">Pilih</th>
                         
                    </tr>
                    </thead>
                    <tbody>
				 <? 
				 $in=0;
				 foreach($db->tampilMasterRaw() as $dn){ 
				 	$awal_rawsum=date('m/d/Y', strtotime($dn['periodekerja_awal_rawsum']));
	               $akhir_rawsum=date('m/d/Y', strtotime($dn['periodekerja_akhir_rawsum']));
				 
				 
				 ?>
                    <tr>
                      
                      <td><?  $in++; echo $in;  ?></td>
                      <td><? echo $dn['no_sitb_rawsum']; ?></td>
                      <td><? echo $dn['periodekerja_rawsum']; ?></td>
                      <td><? echo $dn['pksasal_rawsum']; ?></td>
                       <td><? echo $dn['tujuan_rawsum']; ?></td>
                        <td><? echo $dn['namatongkang_rawsum']; ?></td>
                        <td><? echo $dn['timbangannetto_rawsum']; ?></td>
                         <td><a id="<?php echo $dn['idsitb_rawsum']; ?>" class="btn btn-primary btn-sm" onClick="select(this.id,'<?php echo $dn['no_sitb_rawsum']; ?>','<? echo $awal_rawsum; ?>' ,'<? echo $akhir_rawsum; ?>' ,'<?php echo $dn['pksasal_rawsum']; ?>', '<?php echo $dn['namatongkang_rawsum']; ?>', '<?php echo $dn['timbangannetto_rawsum']; ?>')">select</a></td>
                          
                    </tr>
						
				<?	}
							 ?>
           
                    </tbody>
                  </table>

            
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal --> 
      
<div class="modal fade" id="modal-bahanbakar">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Data Rincian Bahan Bakar</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
            
				  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     
                      <th width="5%">No</th>
                      <th width="18%">Tanggal</th>
                      <th width="17%">No tiket</th>
                      <th width="16%">Nama Sopir</th>
                       <th width="16%">No Polisi</th>
                    <th width="16%">Solar</th>
                         
                    </tr>
                    </thead>
                    <tbody>
					<?  foreach($db->dataRincianBahanbakar($id) as $rbb){ ?>
                    <tr>
                      
                      <td><?  $ii++; echo $ii;  ?></td>
                      <td><? echo $rbb['tanggal_bahanbakar']; ?></td>
                      <td><? echo $rbb['notiket_bahanbakar']; ?></td>
                      <td><? echo $rbb['namasopir_bahanbakar']; ?></td>
                       <td><? echo $rbb['nopolisi_bahanbakar']; ?></td>
                        <td><? echo $rbb['solar_bahanbakar']; ?></td>
                          
                    </tr>
						<? $totalsolar +=$rbb['solar_bahanbakar'];
					}
							 ?>
           
                    </tbody>
                  </table>
					  <table class="table table-striped" width="100%">
                    <tbody>
                    <tr>
                      <td width="45%">&nbsp;</td>
                      <td ></td>
                        <td ></td>
                       <td ></td>
                       <td ></td>
                       <td ></td>
                      <td width="16%"><strong>Total</strong></td>
                      <td width="18%"><strong><? echo number_format($totalsolar); ?></strong>
                  
                      </td>
                    </tr>
                    </tbody>
                  </table>
            
            
            </div>
            
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
      
      
	<?php

        //============================ ELSE IF ============================//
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

				<script>document.location.href='index.php?f=invoice&p=invoice&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
 
 <? } if(isset($_POST['PROSESSINVOICE'])) {
			
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
          
          
      foreach($db->viewppn() as $dsn){ 
      }
      foreach($db->viewpph() as $ds){ 
      }
            $ppn=$dsn['persentase_ppn'];
             $pph=$ds['presentase_pph'];
			$id=$_POST['id'];
			$noinvoice = $_POST['noinvoice'];
			$tanggal = $_POST['tanggal'];
			$tujuan = $_POST['tujuan'];
			$penerima = $_POST['penerima'];
			$lokasitujuan=$_POST['lokasitujuan'];
			$nofaktur = $_POST['nofaktur'];
			$keterangan = $_POST['keterangan'];
			
			$periode=romanNumerals(date('n', strtotime($_POST['tanggal']))).("/").date('Y', strtotime($_POST['tanggal']));
			
				$period = $periode;
			
		    
				$dataInvoice = array(
				    ':ppn'=>$ppn,
				    ':pph'=>$pph,
				    ':id'=>$id,
				    ':noinvoice'=>$noinvoice ,
				    ':tanggal'=>$tanggal ,
				    ':tujuan'=>$tujuan,
				    ':penerima'=>$penerima ,
				     ':lokasitujuan'=>$lokasitujuan ,
				     ':nofaktur'=>$nofaktur ,
					':keterangan'=>$keterangan,
					':period'=>$period
					
					);
					
				
                     $save = $db->saveInvoice($dataInvoice); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
 
 <? } if(isset($_POST['Simpan'])) {
			
			$sortir = $_POST['periode'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
			$id=$id;
			$grandvolume = $_POST['grandvolume'];
			$grandbbm = $_POST['grandbbm'];
			$grandhargabbm = $_POST['grandhargabbm'];
			$grandtothargabbm = $_POST['grandtothargabbm'];
			$grandjumlah = $_POST['grandjumlah'];
			$grandppn = $_POST['grandppn'];
			$grandtotal = $_POST['grandtotal'];
			$grandpph = $_POST['grandpph'];
			$diterima = $_POST['diterima'];
		
				$dataInvoice = array(
				    ':id'=>$id,
				    ':grandvolume'=>$grandvolume,
				    ':grandbbm'=>$grandbbm ,
					 ':grandhargabbm'=>$grandhargabbm ,
					 ':grandtothargabbm'=>$grandtothargabbm ,
				    ':grandjumlah'=>$grandjumlah ,
				    ':grandppn'=>$grandppn,
				    ':grandtotal'=>$grandtotal,
				     ':grandpph'=>$grandpph,
                    ':diterima'=>$diterima
					);
					
				
                     $save = $db->updateInvoice($dataInvoice); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
		
	 <? } if(isset($_POST['UPDATEINVOICE'])) {
			
			$sortir = $_POST['periode'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
			$id=$id;
			$noinvoice=$_POST['noinvoice'];
			$tanggal = $_POST['tanggal'];
			$tujuan = $_POST['tujuan'];
			$penerima = $_POST['penerima'];
			$lokasitujuan=$_POST['lokasitujuan'];
			$nofaktur = $_POST['nofaktur'];
			$keterangan = $_POST['keterangan'];
				$hitungan = $_POST['hitungan'];
			
				$dataInvoice2 = array(
				    ':id'=>$id,
				     ':noinvoice'=>$noinvoice,
				    ':tanggal'=>$tanggal ,
				    ':tujuan'=>$tujuan,
				    ':penerima'=>$penerima ,
				     ':lokasitujuan'=>$lokasitujuan ,
				     ':nofaktur'=>$nofaktur ,
					':keterangan'=>$keterangan,
						':hitungan'=>$hitungan
					);
					
				
                     $save = $db->updateInvoice2($dataInvoice2); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
		
	
	<? }if(isset($_POST['TAMBAHITEM'])) {
            $sortir = $_POST['periode'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal1=date('Y-m-d', strtotime($pisahawal));
			$akhir1=date('Y-m-d', strtotime($pisahakhir));
			
			
			$sort = $_POST['sort'];
			$pisahsort = explode(" - ",$sort);
			$pisahawalsort=$pisahsort[0];
			$pisahakhirsort=$pisahsort[1];
			$awal=date('Y-m-d', strtotime($pisahawalsort));
			$akhir=date('Y-m-d', strtotime($pisahakhirsort));
			
			$id = $_POST['id'];
			$pilihsitb = $_POST['pilihsitb'];
			$sortir = $_POST['sortir'];
			$pks= $_POST['pks'];
			$ke = $_POST['tongkang'];
			$nokontrak = $_POST['nokontrakk'];
			$nosipb = $_POST['nosipb'];
			$volume = $_POST['volumeinv'];
			$harga = $_POST['hargainv'];
				$totbbm = $_POST['totbbm'];
			$hargabbm = $_POST['hargabbm'];
				$dataTambah = array(
					':id'=>$id , 
					':pilihsitb'=>$pilihsitb , 
					':sortir'=>$sortir,
					':pks'=>$pks,
					':ke'=>$ke,
					':nokontrak'=>$nokontrak,
					':nosipb'=>$nosipb,
					':volume'=>$volume,
					':harga'=>$harga,
					':totbbm'=>$totbbm,
					':hargabbm'=>$hargabbm,
					':tglblkawal'=>$awal1,
					':tglblkakhir'=>$akhir1
					);
                     $save = $db->saveTambah($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
			
	<? } ?>
	
<? if(isset($_POST['UPLOADPENGIRIMAN'])){
    $sortir = $_POST['periode'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
			
          $pks= $_POST['pks'];
		  $tongkang = $_POST['tongkang'];
		  $nokontrak = $_POST['nokontrak'];
		  $harga = $_POST['harga'];
		  $id = $_POST['id'];
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filpengiriman']['name']);
		
		move_uploaded_file($_FILES['filpengiriman']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 1) continue;	
			 $idi=$id;
			$nosipb=$Row[1];
			 $namasupir =$Row[2];
			 $nopol  = str_replace(' ', '.', $Row[3]);
			 $nopolisi=str_replace(' ', '', $nopol);
			 $tgl=$Row[4];
			 $notiket=$Row[5];
			 $netto=$Row[6];	
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));
			
             if($nosipb==NULL or $netto==NULL){
    	    
	}else{

			 
			 $dataExcel = array(
               ':id'=>$idi,
            ':nosipb'=>$nosipb,
  	         ':namasupir'=>$namasupir,
             ':nopolisi'=>$nopolisi,
 	         ':tanggal'=>$tanggal,
 	          ':notiket'=>$notiket,
 	           ':netto'=>$netto,
 	           ':pks'=>$pks,
 	           ':tongkang'=>$tongkang,
 	           ':nokontrak'=>$nokontrak,
 	           ':harga'=>$harga
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUploadPengiriman($dataExcel);  
}
 
		}
		unlink($_FILES['filpengiriman']['name']);
	foreach($db->dataRangkumanPengiriman($id) as $rp){ }
foreach($db->dataPeriodePengirimanawal($id) as $pp){  }
foreach($db->dataPeriodePengirimanakhir($id) as $pa){  }
        $pks=$rp['pks_inv'];
       $ke= $rp['tongkang_inv']; 
        $nokontrak= $rp['nokontrak_inv']; 
       $nosipb= $rp['nositb_inv']; 
        $nettoblk_inv=$rp['nettoblk_inv'];
      $volume=$rp['nettoblk_inv']; 
      $harga=$pp['harga_inv'];
      $tglblkawal=$pp['tglblk_inv'];
      $tglblkahir=$pa['tglblk_inv'];
      $sortir=$tglblkawal." s/d ".$tglblkahir;
      $dataTambah = array(
					':id'=>$id , 
					':pks'=>$pks,
					':ke'=>$ke,
					':nokontrak'=>$nokontrak,
					':nosipb'=>$nosipb,
					':volume'=>$volume,
					':harga'=>$harga,
					':tglblkawal'=>$tglblkawal,
					':tglblkahir'=>$tglblkahir
					);
                     $simpan = $db->saveTambah($dataTambah);
	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=2';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    } ?>	
	
<? if(isset($_POST['UPLOADINVOICE'])){
    $sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
			
			foreach($db->viewppn() as $dsn){ 
      }
      foreach($db->viewpph() as $ds){ 
      }
            $ppn=$dsn['persentase_ppn'];
             $pph=$ds['presentase_pph'];
			
				
			
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['fileinvoice']['name']);
		
		move_uploaded_file($_FILES['fileinvoice']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			
			if ($Key < 0) continue;	
			
			$noinv=$Row[0];
			 $nofaktur =$Row[1];
			 $nofaktur2 =$Row[2];
			 $tgl=$Row[3];
			 $pttujuan=$Row[6];
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));
			
             if($noinv==NULL){
    	    
	}else{

			 $periode=romanNumerals(date('n', strtotime($tanggal))).("/").date('Y', strtotime($tanggal));
			 $dataExcel = array(
			     ':ppn'=>$ppn,
			     ':pph'=>$pph,
            ':noinv'=>$noinv,
  	         ':nofaktur'=>$nofaktur,
  	         ':nofaktur2'=>$nofaktur2,
             ':pttujuan'=>$pttujuan,
 	         ':tanggal'=>$tanggal,
 	         ':periode'=>$periode
 	          
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUploadInvoice($dataExcel);  
}
 
		}
		unlink($_FILES['fileinvoice']['name']);

	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=invoice&p=invoice&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    } ?>		
	<? if(isset($_POST['UPLOADBAHANBAKAR'])){
    $sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
			
          $sitb= $_POST['sitb'];
		  
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filebahanbakar']['name']);
		
		move_uploaded_file($_FILES['filebahanbakar']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 1) continue;	
			 $idi=$id;
			$tgl=$Row[1];
			 $notiket=$Row[2];
			 $namasopir=$Row[3];
			$nopol  = str_replace(' ', '.', $Row[4]);
			 $nopolisi=str_replace(' ', '', $nopol);
			 $solar=$Row[5];	
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));
             if($tgl==NULL){
    	    
	}else{

			 
			 $dataExcel = array(
             ':id'=>$idi,
            ':nosipb'=>$sitb,
  	         ':tanggal'=>$tanggal,
  	         ':notiket'=>$notiket,
  	          ':namasopir'=>$namasopir,
             ':nopolisi'=>$nopolisi,
 	          ':solar'=>$solar
					);
        $save = $db->prosesUploadBahanbakar($dataExcel);  
}
 
}
		unlink($_FILES['filebahanbakar']['name']);
	foreach($db->dataRangkumanBahanbakar($id) as $rb){ }
	$nositb_bahanbakar=$rb['nositb_bahanbakar'];
	$totalbahanbakar=$rb['solar_bahanbakar'];
	$dataUpdate = array(
					':id'=>$id , 
					':nositb_bahanbakar'=>$nositb_bahanbakar,
					':totalbahanbakar'=>$totalbahanbakar
					
					);
                     $simpan = $db->saveUpdate($dataUpdate);
	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=invoice&p=invoice&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=3';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    } ?>	
	
<script type="text/javascript">

function select(id,sitb,a,b, pks, tongkang, netto) {
            // alert(val);
            $("#modal-pilihsitb" ).modal('hide');
            $('#pilihsitb').val(id);
            $('#nosipb').val(sitb);
            hasil = a + " - " + b;
             $('#sortir').val(hasil);
             
            $('#pks').val(pks);
            $('#tongkang').val(tongkang);
            $('#volumeinv').val(netto);
	 }

        $(document).ready(function() {
            $('.pks').select2();
        });
        
        $(document).ready(function() {
            $('.tongkang').select2();
        });
        $(document).ready(function() {
            $('.tujuan').select2();
        });
         $(document).ready(function() {
            $('.sitb').select2();
        });
        $(document).ready(function() {
            $('.nokendaraan').select2({placeholder: "Pilih Kendaraan",
    allowClear: true});
        });
                $(document).ready(function() {
            $('.sopir').select2({
                placeholder: "Pilih Sopir",
    allowClear: true
}).on('change', function(e) {
    const qty = $(".sopir option:selected").data('qty');
$("#ritase").val(qty);

  });
            
        });  
            
        
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
    
    function hapus2(id) {
    	// alert(blok);
        $( "#dialog-confirm" ).dialog({
			resizable: false,
			width:380,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=invoice&p=deleteItem',
	                data: {ID:id},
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
	function popup_print(){
window.open('pages/invoice/print_invoice.php?&id=<? echo $id; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}

</script>