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
            <h3 class="card-title">DATA INVOICE SM</h3> 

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
				

<form id="prosesfilter" action="index.php?i=hdx&f=invoicesm&p=invoicesm&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
	<a href="index.php?f=invoicesm&p=invoicesm&action=transaksiinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>
<a href="index.php?f=invoicesm&p=invoicesm&action=uploadinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Upload Invoice
				   </button></a>
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >No Invoice</th>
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
                               
                                 <td><? echo $dsn['no_inv']; ?></td>
                                  <td><? echo $dsn['tgl_inv'];  ?></td>
                                  <td><? echo number_format($dsn['totalvolume_inv']); ?></td>
                                      <td>Rp. <? echo number_format($dsn['jumlah_inv']); $totaljumlah +=$dsn['jumlah_inv']; ?></td>
                                      <td>Rp. <? echo number_format((int)$dsn['nominalppn_inv']); $totalppn +=(int)$dsn['nominalppn_inv']; ?></td>
                                      <td>Rp. <? echo number_format((int)$dsn['grandtotal_inv']); $total +=(int)$dsn['grandtotal_inv']; ?></td>
                                       <td>Rp. <? echo number_format((int)$dsn['terbayar_inv']); $totalterbayar +=(int)$dsn['terbayar_inv']; ?></td>
                                        <td><? if($dsn['tgllunas_inv']=='0000-00-00') { }else{ echo $dsn['tgllunas_inv'];} ?></td>
                                 <td align="center"><? if($dsn['status_inv']==0){ ?><span class="badge badge-danger">Belum Selesai</span> <? }elseif($dsn['status_inv']==1){ ?><span class="badge badge-primary">Belum Lunas</span> <? }else{ ?><span class="badge badge-success">Lunas</span> <? } ?></td>
                                 <td align="center">
                                     <a href="index.php?f=invoicesm&p=invoicesm&action=detailinvoice&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['id_invsm']; ?>&tab=1"> <button type="button" class="btn btn-primary" >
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
              <form id="formdata" action="index.php?f=invoicesm&p=invoicesm&action=" method="POST" enctype="multipart/form-data" class="form-horizontal">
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
              <form id="formdata" action="index.php?f=invoicesm&p=invoicesm&action=uploadinvoice" method="POST" enctype="multipart/form-data" class="form-horizontal">
              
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
              <form id="formdata" action="index.php?f=invoicesm&p=invoicesm&action=detailinvoice&id=<? echo $id; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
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
            <!-- /.row -->
</div>
  </div>
  
  

<div class="row">
<div class="col-md-12">
            <div class="card card-primary card-tabs">
              
              <div class="card-body">
               
                    
       
<div class="invoice p-3 mb-3">
    	<strong> Tambah Item Invoice :</strong>
					  <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true"  hidden  />
                          <div class="row">
                   <div class="col-2 select2-primary">
     Periode : <input type="text" class="form-control"  name="periode" id="sortir"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
    <input type="text" class="form-control"  name="sort" id="sort"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
        </div>
         <div class="col-1 select2-primary">

Pilih PKS :<select class="pks related-post form-control select2-primary"  name="pks" multiple>
     
                              <?php foreach($db->pksasal() as $pks) { ?>  
                                 <option value="<?php echo $pks['nama_hdxpks']; ?>" ><?php echo $pks['nama_hdxpks']; ?></option>
                                 <?php } ?>
     
                            </select>
        </div>
         <div class="col-1 select2-primary">
Pilih Tonglang :<select class="tongkang related-post form-control select2-primary"  name="tongkang"  multiple>
     
                              <?php foreach($db->tongkang() as $tongkang) { ?>  
                                 <option value="<?php echo $tongkang['hdxnama_tongkang']; ?>" ><?php echo $tongkang['hdxnama_tongkang']; ?></option>
                                 <?php } ?>
     
                            </select>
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
           Harga BBM :  <input   name="hargabbm" type="text" class="form-control" id="hargabbm" placeholder="Harga BBM"   /> 
                   
                     </div>
		<div class=" input-group col-1">
		<input type="submit" class="btn btn-primary" name="TAMBAHITEM" id="TAMBAHITEM" value="Tambah" />
		</div>
		</div>
     </br>
    
 	  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     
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
                      <td><? echo number_format($invDetail['jumlah_inv']); $totaljumlah +=$invDetail['jumlah_inv']; ?>
                      <? $biayabbm=$invDetail['totalbbm_inv']*$invDetail['hargabbm_inv']; $totalbiaya +=$biayabbm; ?>
                      </td>
                    </tr>
	    	<? } ?>
			
					
                    </tbody>
                    <tfoot>
                        <tr>
                       <td ></td>
                      <td ><strong>Total</strong></td>
                       <td ><strong><? echo number_format($totalvolume); ?></strong> <input  hidden name="grandvolume" type="text" class="form-control" id="grandvolume" value=<? echo $totalvolume; ?>  /></td>
                       <td ></strong></td>
                       <td ></td>
                    </tr>
                     <tr>
                       <td></td>
                      <td >Pemakaian BBM : <?  foreach($db->totalSolar($id) as $ts){ echo number_format($ts['totalbbm_inv']); }?>  Liter <input  hidden name="grandbbm" type="text" class="form-control" id="grandbbm" value=<? echo $ts['totalbbm_inv']; ?>  /> </td>
                       <td ></td>
                       <td><strong>Jumlah</strong></td>
                      <td><strong>Rp. <? echo number_format($totaljumlah); ?></strong> <input hidden  name="grandjumlah" type="text" class="form-control" id="grandjumlah" value=<? echo $totaljumlah; ?>  /> </td>
                    </tr>
                    <tr>
                       <td></td>
                      <td ></td>
                       <td ></td>
                       <td><strong>PPN <? echo $dsn['ppn_inv'];?>%</strong></td>
                      <td><strong>Rp. <? echo number_format($ppn=($dsn['ppn_inv']/100)*$totaljumlah); ?> <input  hidden name="grandppn" type="text" class="form-control" id="grandppn" value=<? echo $ppn; ?>  /></strong>
                      	
                      </td>
                    </tr>
                     <tr>
                       <td></td>
                      <td ></td>
                       <td ></td>
                       <td><strong>Grand Total</strong></td>
                      <td><strong>Rp. <? echo number_format($grandtotal=$totaljumlah+$ppn); ?><input hidden   name="grandtotal" type="text" class="form-control" id="grandtotal" value=<? echo $grandtotal; ?>  /></strong>
                      	
                      </td>
                    </tr>
                   <tr>
                       <td></td>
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
                       <td><strong>Diterima</td>
                      <td><strong>Rp. <? if($dsn['hitungan']==0){ echo number_format($diterima=($grandtotal-$pph-$totalbiaya)); }else{ echo number_format($diterima=($totaljumlah-$pph-$totalbiaya)); } ?> <input hidden   name="diterima" type="text" class="form-control" id="diterima" value=<? echo $diterima; ?>  /></strong>
                      	
                      </td>
                    </tr>
                    </tfoot>
                  </table>
					
                </div>
<input type="submit" class="btn btn-primary" id="Simpan" name="Simpan" value="Simpan" />   
                 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default"><i class="fas fa-print"></i> Print</a>	 
                  </div> 
                  
                  
    
      
                
                <!-- /.col -->
      </div>
              <!-- /.row --><!-- /.row -->

              <!-- this row will not appear when printing -->
    </div>
              </div>
        </div>                



                </div>
                
                </form>
              </div>
              <!-- /.card -->
            
          </div>
</div>







 
      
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

				<script>document.location.href='index.php?f=invoicesm&p=invoicesm&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
 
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
	<script>document.location.href='index.php?f=invoicesm&p=invoicesm&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
 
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
			$grandjumlah = $_POST['grandjumlah'];
			$grandppn = $_POST['grandppn'];
			$grandtotal = $_POST['grandtotal'];
			$grandpph = $_POST['grandpph'];
			$diterima = $_POST['diterima'];
		
				$dataInvoice = array(
				    ':id'=>$id,
				    ':grandvolume'=>$grandvolume,
				    ':grandbbm'=>$grandbbm ,
				    ':grandjumlah'=>$grandjumlah ,
				    ':grandppn'=>$grandppn,
				    ':grandtotal'=>$grandtotal,
				     ':grandpph'=>$grandpph,
                    ':diterima'=>$diterima
					);
					
				
                     $save = $db->updateInvoice($dataInvoice); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=invoicesm&p=invoicesm&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
		
	 <? } if(isset($_POST['UPDATEINVOICE'])) {
			
			$sortir = $_POST['periode'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
			$id=$id;
			$tanggal = $_POST['tanggal'];
			$tujuan = $_POST['tujuan'];
			$penerima = $_POST['penerima'];
			$lokasitujuan=$_POST['lokasitujuan'];
			$nofaktur = $_POST['nofaktur'];
			$keterangan = $_POST['keterangan'];
				$hitungan = $_POST['hitungan'];
			
				$dataInvoice2 = array(
				    ':id'=>$id,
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
	<script>document.location.href='index.php?f=invoicesm&p=invoicesm&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
		
	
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
	 
	<script>document.location.href='index.php?f=invoicesm&p=invoicesm&action=detailinvoice&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&tab=1';</script>
			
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
			
			if ($Key < 2) continue;	
			
			$noinv=$Row[0];
			 $nofaktur =$Row[1];
			 $nofaktur2 =$Row[2];
			 $tgl=$Row[3];
			 $pttujuan=$Row[4];
			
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
		<script>document.location.href='index.php?f=invoicesm&p=invoicesm&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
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
    

    
    </script>	
  <script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/invoice/print_invoice.php?&id=<? echo $id; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}

</script>