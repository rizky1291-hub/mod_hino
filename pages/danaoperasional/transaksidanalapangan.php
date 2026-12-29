<?php

include("proseslapangan.php");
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
   
<div class="card card-primary card-outline">
<div class="card-header">
  <h3 class="card-title">DANA SELISIH LAPANGAN</h3>
</div>
<div class="card-body">
 <?
 foreach($db->danaselisihlapangan() as $dsl){ }
 ?>
 <font size="15" >Rp. <? echo number_format($dsl['nominaldanalapangan']); ?> </font>
</div>
</div>
   <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">TRANSAKSI DANA OPERASIONAL LAPANGAN</h3> 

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
				

<form id="prosesfilter" action="index.php?i=hdx&f=danaoperasional&p=transaksidanalapangan&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
	<a href="index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangan&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>
				   
				
				
                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                     <th >Nominal</th>
                    <th >Tongkang</th>
                    <th >PKS Asal</th>
                     <th >Tujuan</th>
                    <th>Kuantiti</th>
                    <th >Periode Kerja</th>
                     <th >Total Aktual</th>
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
                               
                                 <td><? echo $dsn['tgl_terimadana']; ?></td>
                                  <td><? echo number_format($dsn['nominal_terimadana']); $nominal +=$dsn['nominal_terimadana'] ?></td>
                                  <td><? echo $dsn['nama_tongkang']; ?></td>
                                      <td><? echo $dsn['pks_asal']; ?></td>
                                      <td><? echo $dsn['tujuan']; ?></td>
                                       <td><? echo $dsn['kuantiti']; ?></td>
                                        <td><?  echo $dsn['periodekerja_awal']; ?> - <?  echo $dsn['periodekerja_akhir']; ?></td>
                                      <td><? echo number_format($dsn['total_aktualopelap']); $nominalaktual +=$dsn['total_aktualopelap']?></td>
                                 <td align="center"><? if($dsn['status_opelap']==0){ ?><span class="badge badge-danger">Un Complete</span> <? }else{ ?><span class="badge badge-success">Complete</span> <? } ?></td>
                                 <td align="center">
                                     <a href="index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&a=<? echo $aa; ?>&b=<? echo $bb; ?>&id=<? echo $dsn['idpengeluaran_opelap']; ?>&tab=4"> <button type="button" class="btn btn-primary" >
                  Edit
				   </button></a>
     <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idpengeluaran_opelap']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" > Delete </button></a>           
                                 </td>

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                        <td></td>
                                 <td><strong>Rp. <?php echo number_format($nominal); ?></strong></td>
                                  <td>&nbsp;</td>
                                  <td></td>
                                      <td></td>
                                      <td></td>
                                 <td></td>
                                 <td align="left"><strong>Rp. <?php echo number_format($nominalaktual); ?></strong></td>
                                
                                 <td><strong></strong></td>
                                

                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	

	
	
	

			
   <?php 

	}elseif($_GET['action'] == 'transaksilapangan') {
	   
$viewSp = $db->viewIdOpe();			
foreach($viewSp as $dSp => $kodeSp){
}
$kdMaxSp = $kodeSp['idpengeluaran_opelap'];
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
            <h3 class="card-title">ISI DATA LAPANGAN (LOADING CPO)</h3>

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
              <form id="formdata" action="index.php?f=danaoperasional&p=transaksidanalapangan&action=" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                              <input type="text" id="ids" class="form-control" name="ids" value="<? echo $ido; ?>" hidden="" />
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal Terima Dana</label>
                          <div class="col-sm-8">
                            <input type="text" id="id" class="form-control" name="id" value="<? echo $ido; ?>" hidden  >
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		                
		               <input value="<? if($dsn['tgl_terimadana']==''){ echo $today; }else{ echo $dsn['tgl_terimadana']; }?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
                
                
		        <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nominal</label>
                          <div class="col-sm-4">
                                <input type="text" id="nominalseparator" class="form-control number-separator" name="nominalseparator" value="" onBlur="sum();" onChange="sum();" onKeyUp="sum();" placeholder="Nominal" >
                           <input type="number" id="nominal" class="form-control" name="nominal" value="" onBlur="sum();" onChange="sum();" onKeyUp="sum();" hidden >
                     <input type="number" id="dana" class="form-control" name="dana" value="<? echo $dsn['nominal_danaoperasional'] ; ?>" hidden="" >
               
                          </div>
                          <div class="col-sm-4">
                               
                <input type="text" id="nama_pengambil" class="form-control" name="nama_pengambil" value="" placeholder="Nama Pengambil"   >
                          </div>
                </div>
           		         
          
                    		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tongkang</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
					    
 <select class="tongkang related-post form-control select2-primary"  name="tongkang"  multiple>
     
                              <?php foreach($db->tongkang() as $tongkang) { ?>  
                                 <option value="<?php echo $tongkang['hdxnama_tongkang']; ?>" ><?php echo $tongkang['hdxnama_tongkang']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                </div>              
                </div>  
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">PKS</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
					    
 <select class="pks related-post form-control select2-primary"  name="pks[]" multiple>
     
                              <?php foreach($db->pksasal() as $pks) { ?>  
                                 <option value="<?php echo $pks['nama_hdxpks']; ?>" ><?php echo $pks['nama_hdxpks']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                </div>              
                </div>  
                       		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tujuan</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
					    
 <select class="tujuan related-post form-control select2-primary"  name="tujuan" multiple>
     
                              <?php foreach($db->tujuan() as $tujuan) { ?>  
                                 <option value="<?php echo $tujuan['hdxnama_tujuan']; ?>" ><?php echo $tujuan['hdxnama_tujuan']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                </div>              
                </div>  
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Kuanititi</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="kuantiti" id="kuantiti" placeholder="Kuantiti"  >
                          </div>
                </div>
                  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Lokasi Tujuan</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="kuantiti" id="kuantiti" placeholder="Kuantiti"  >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Periode Kerja</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="sortir" id="sortir"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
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
  </div>
  
      
 
      
      
   
      
   <?php 

	}elseif($_GET['action'] == 'transaksilapangandetail') {
	    $id=$_GET['id'];
	     $tab=$_GET['tab'];
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	foreach($db->danaoperasional() as $ds){ }
      foreach($db->transaksilapanganedit($id) as $dsn){ 
      }
    ?>
  
           <div class="card card-default">
          <div class="card-header ">
            <h3 class="card-title">ISI DATA LAPANGAN (LOADING CPO)</h3>

            <div class="card-tools ">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
             
            </div>
          </div>
          
			
          <!-- /.card-header -->
          <div class="card-body">
              <form id="formdata" action="index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                              <input type="text" id="ids" class="form-control" name="ids" value="<? echo $ido; ?>" hidden="" />
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal Terima Dana</label>
                          <div class="col-sm-8">
                            <input type="text" id="id" class="form-control" name="id" value="<? echo $ido; ?>" hidden  >
		            <div class="input-group date" id="tanggaldua" >
		                
		               <input value="<? if($dsn['tgl_terimadana']==''){ echo $today; }else{ echo $dsn['tgl_terimadana']; }?>" id="tanggaldua" name="tanggaldua" type="text" class="form-control " readonly data-target="#tanggaldua"  />
                        <div class="input-group-append" data-target="#tanggaldua" >
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
                
                
		        <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nominal</label>
                          <div class="col-sm-8">
              <input type="text" id="nominaltotal" class="form-control number-separator" name="nominaltotal"  value="<? echo $dsn['nominal_terimadana']; ?>" readonly >
                           <input type="number" id="nominaltotalasli" class="form-control" name="nominaltotalasli" value="<? echo $dsn['nominal_terimadana']; ?>" hidden >
                     <input type="number" id="dana" class="form-control" name="dana" value="<? echo $ds['nominal_danaoperasional'] ; ?>" hidden  >
       
                          </div>
                </div>
 
          
                    		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tongkang</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
					    
 <select class="tongkang related-post form-control select2-primary"  name="tongkang" multiple>
     
                              <?php foreach($db->tongkang() as $tongkang) { ?>  
                                 <option value="<?php echo $tongkang['hdxnama_tongkang']; ?>" <? if($tongkang['hdxnama_tongkang']==$dsn['nama_tongkang']) { ?> selected <? }else{ } ?>><?php echo $tongkang['hdxnama_tongkang']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                </div>              
                </div>  
                           		          <div class="form-group row">
           		                <?   
                            
                          
	$text=$dsn['pks_asal'];

	$pkss=explode(",", $text);

?>
                  <label class="col-sm-4 col-form-label">PKS</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
 <select class="pks related-post form-control select2-primary"  name="pks" multiple>
     
       <?php foreach($db->pksasal() as $pks) { ?>  
                                 <option value="<?php echo $pks['nama_hdxpks']; ?>" <?
                                 foreach ($pkss as $key => $data) {  if($pks['nama_hdxpks']==$data) { ?> selected <? }else{ } 
                                 }?>><?php echo $pks['nama_hdxpks']; ?></option>
                                 <?php } ?>
     </select>
 </div>
                </div>              
                </div> 
                       		          <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tujuan</label>
                          <div class="col-sm-8">
                           				<div class="select2-primary">
					    
 <select class="tujuan related-post form-control select2-primary"  name="tujuan" multiple>
     
                              <?php foreach($db->tujuan() as $tujuan) { ?>  
                                 <option value="<?php echo $tujuan['hdxnama_tujuan']; ?>" <? if($tujuan['hdxnama_tujuan']==$dsn['tujuan']) { ?> selected <? }else{ } ?>><?php echo $tujuan['hdxnama_tujuan']; ?></option>
                                 <?php } ?>
     
                            </select>

 </div>
                </div>              
                </div>  
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Kuantiti</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="kuantiti" id="kuantiti" value="<? echo $dsn['kuantiti']; ?>" >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Periode Kerja</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="sortir" id="sortir"  value="<? echo date('m/d/Y', strtotime($dsn['periodekerja_awal'])); ?> - <? echo date('m/d/Y', strtotime($dsn['periodekerja_akhir']));  ?>" >
                          </div>
                </div>
               
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Dana saat ini</label>
                          <div class="col-sm-8">
                         <input type="text" id="kembali" class="form-control" name="kembali" value="<? echo $ds['nominal_danaoperasional'] ; ?>" readonly />
                          </div>
                </div>
                  <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="4"><? echo $ds['keterangan_opelap'] ; ?></textarea>
                          </div>
                </div>
			  </div>
				 <div class="col-md-6">
              
		        
				
			 <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Pengambilan Dana</label>
                          <div class="col-sm-3">
                               <input type="text" id="nominalseparator" class="form-control number-separator" name="nominalseparator"  onBlur="sum();" onChange="sum();" onKeyUp="sum();" placeholder="Nominal"  >
                           <input type="number" id="nominal" class="form-control" name="nominal" value="" onBlur="sum();" onChange="sum();" onKeyUp="sum();" hidden >
                   
       
                          </div>
                          <div class="col-sm-3">
                               
                <input type="text" id="nama_pengambil2" class="form-control" name="nama_pengambil2" value="" placeholder="Nama Pengambil"   >
                          </div>
                           <div class="col-sm-3">
                <div class="input-group date" id="tanggal" data-target-input="nearest">
		                
		               <input value="<? echo $today; ?>" id="tanggal" name="tanggal_pengambilan" type="text" class="form-control datetimepicker-input" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                           <button type="tambahpengambilan" class="btn btn-primary" name="TAMBAHPENGAMBILAN">Tambah</button>
                </div>
           		         			
		<div class="form-group row">
		     <label class="col-sm-2 col-form-label">Rincian Pengambilan</label>
		    <div class="col-sm-10">
      <div class="invoice p-3 mb-3">
 	  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     
                      <th width="5%">No</th>
                      <th width="17%">Tanggal</th>
                      <th width="17%">Nominal Pengambilan</th>
                      <th width="16%">Nama Pengambil</th>
                    </tr>
                    </thead>
                    <tbody>

	    
	<?	foreach($db->dataPengambilandana($id) as $pengdana) { ?>  
				<tr>
                      <td><?  $pd++; echo $pd;  ?></td>
                       <td><? echo $pengdana['tgl_pengambilan']; ?></td>
                       <td>Rp. <? echo number_format($pengdana['nominal_pengambilan']); $totalpengambilan +=$pengdana['nominal_pengambilan']  ?></td>
                      <td><? echo $pengdana['nama_pengambil']; ?></td>
                     
                    </tr>
                    <? } ?>

                    </tbody>
                    <tfoot>
                        <tr>
                       <td ></td>
                      <td ><strong>Total</strong></td>
                       <td ><strong>Rp. <? echo number_format($totalpengambilan); ?></strong></td>
                       <td ></td>
                     
                    </tr>
               
                
                    </tfoot>
                  </table>
					
                </div>
                         
                </div>
					
				
				</div>	
			</div>
		

             
				
              <!-- /.col -->
            </div>

			 
			 
            <!-- /.row -->
</div>
</div>





<div class="row">
<div class="col-md-12">
            <div class="card card-primary card-tabs">
              <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='1'){ ?> active <? }else{ } ?>" id="custom-tabs-four-operasional-tab" data-toggle="pill" href="#custom-tabs-four-operasional" role="tab" aria-controls="custom-tabs-four-operasional" aria-selected="<? if($tab=='1'){ ?> true <? }else{ } ?>">Biaya Operasional Lapangan</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='2'){ ?> active <? }else{ } ?>" id="custom-tabs-four-kantor-tab" data-toggle="pill" href="#custom-tabs-four-kantor" role="tab" aria-controls="custom-tabs-four-kantor" aria-selected="<? if($tab=='2'){ ?> true <? }else{ } ?>">Keperluan & Pinjaman Unit Kantor</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='3'){ ?> active <? }else{ } ?>" id="custom-tabs-four-shift-tab" data-toggle="pill" href="#custom-tabs-four-shift" role="tab" aria-controls="custom-tabs-four-shift" aria-selected="<? if($tab=='3'){ ?> true <? }else{ } ?>">Keperluan & Pinjaman Unit Shift</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link <? if($tab=='4'){ ?> active <? }else{ } ?>" id="custom-tabs-four-rincian-tab" data-toggle="pill" href="#custom-tabs-four-rincian" role="tab" aria-controls="custom-tabs-four-rincian" aria-selected="<? if($tab=='4'){ ?> true <? }else{ } ?>">Rinciang Pengeluaran Lapangan</a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content" id="custom-tabs-four-tabContent">
                  <div class="tab-pane fade <? if($tab=='1'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-operasional" role="tabpanel" aria-labelledby="custom-tabs-four-operasional-tab">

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
        <div class="col-5">
              
                      <input   name="hargasep" type="text" class="form-control input-sm number-separator2" id="hargasep" placeholder="Harga" style="width:100%"  /> 
                       <input   name="harga" type="text" class="form-control input-sm " id="harga" placeholder="Harga" style="width:100%" hidden  /> 
                     </div>
                     <div class="col-1">
					  <input   name="keterangan_operasional" type="text" class="form-control " id="keterangan_operasional" placeholder="Keterangan" style="width:100%" /> 
		</div>
		<div class=" input-group col-1">
		<input type="submit" class="btn btn-primary" name="TAMBAHITEM" id="TAMBAHITEM" value="Tambah" />
		</div>
		</div>
				      
				   File untuk upload data (Pastikan excel hanya 1 sheet)</br>
		<div class="row">
		       
                               
                     <div class="col-3 select2-primary">
                         <input size="5" type="file" id="fileuraian" class="form-control" name="fileuraian" style="width:100%" />
                             </div>
    <div class="col-1">
    <input type="submit" name="UPLOADURAIANLAPANGAN" id="UPLOADURAIANLAPANGAN" class="btn btn-success"  value="Upload" />   
    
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
                      <th width="18%">Keterangan</th>
                      <th width="17%">Nama Item</th>
                      <th width="16%">Harga</th>
                    </tr>
                    </thead>
                    <tbody>
					<?  foreach($db->dataOperasionalItemLapangan($id) as $dn){ ?>
                    <tr>
                      <td>
				  <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dn['idpengeluaran_lapangan ']; ?>' class="delete" title="Delete" onClick='hapusItemLapangan(this.id)'><button type="button" class="btn btn-danger" >
                 Delete
                </button></a>
					</td>
                      <td><?  $il++; echo $il;  ?></td>
                      <td><? echo $dn['keterangan_lapangan']; ?></td>
                      <td><? echo $dn['item_lapangan']; ?></td>
                      <td>Rp. <? echo number_format($subtotallapangan=$dn['biaya_lapangan']); ?></td>
                    </tr>
						<? $totallapangan +=$subtotallapangan;
					}
							 ?>
           
                    </tbody>
                  </table>
					  <table class="table table-striped" width="100%">
                    <tbody>
                    <tr>
                      <td width="45%">&nbsp;</td>
                      <td width="16%"><strong>Total</strong></td>
                      <td width="18%"><strong>Rp. <? echo number_format($grandtotallapangan=$totallapangan); ?></strong>
                  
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
                    
                    
                  </div>
                  <div class="tab-pane fade <? if($tab=='2'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-kantor" role="tabpanel" aria-labelledby="custom-tabs-four-kantor-tab">


   	<div class="invoice p-3 mb-3">
              <!-- title row --><!-- info row --><!-- /.row -->
              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
					<strong> Tambah Ritase Unit Kantor :</strong>
					  <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true" hidden=""/>
		        
                          <div class="row">
                        <div class="col-3 select2-primary">
					   <input   name="ritase_keterangan" type="text" class="form-control " id="ritase_keterangan" placeholder="Keterangan" style="width:100%" />   
 

        </div>                 
                     <div class="col-3 select2-primary">
					    
 <select class="sopir form-control select2-primary"  name="namasopir" id="namasopir" multiple style="width:100%"  >
     
                              <?php 
                             
                              foreach($db->dataSopir() as $oplap) { ?>  
                                 <option value="<?php echo $oplap['hdxnama_sopir']; ?>" data-qty="1"><?php echo $oplap['hdxnama_sopir']; ?> </option>
                                 <?php } ?>
                                 
                              <?php 
                             
                              foreach($db->dataSopirHino() as $sophino) { ?>  
                                 <option value="<?php echo $sophino['nama_sopir']; ?>" data-qty="1"><?php echo $sophino['nama_sopir']; ?> - Hino </option>
                                 <?php } ?>
     
                            </select>

        </div>          
                          <div class="col-3 select2-primary">
					    
 <select class="nokendaraan form-control select2-primary"  name="nokendaraan" id="nokendaraan" multiple style="width:100%"  >
     
                              <?php 
                             
                              foreach($db->tampilDataKendaraan() as $ken) { ?>  
                                 <option value="<?php echo $ken['hdxnama_kendaraan']; ?>" ><?php echo $ken['hdxnama_kendaraan']; ?> </option>
                                 <?php } ?>
                                  <?php 
                             
                              foreach($db->tampilDataKendaraanHino() as $kenhino) { ?>  
                                 <option value="<?php echo $kenhino['nama_kendaraan']; ?>" ><?php echo $kenhino['nama_kendaraan']; ?> </option>
                                 <?php } ?>
     
                            </select>
        </div>               
        <div class="col-2">
                  <input   name="hargasep3" type="text" class="form-control input-sm number-separator3" id="hargasep3" placeholder="Harga" style="width:100%"  /> 
                       <input   name="nilairitase" type="text" class="form-control input-sm " id="nilairitase" style="width:100%" hidden  /> 
                     </div>
                     <div class="col-1">
					  <input   name="ritase" type="text" class="form-control " id="ritase" placeholder="Ritase" style="width:100%" /> 
		</div>
		<div class=" input-group col-1">
		<input type="submit" class="btn btn-primary" name="TAMBAHRITASEITEMLAPANGAN" id="TAMBAHRITASEITEMLAPANGAN" value="Tambah" />
		</div>
		</div>
		 File untuk upload data (Pastikan excel hanya 1 sheet)</br>
		<div class="row">
		       
                                <div class="col-3 select2-primary">
					   <input   name="ritase_keterangan2" type="text" class="form-control " id="ritase_keterangan2" placeholder="Keterangan" style="width:100%" />   
        </div>                 
                     <div class="col-3 select2-primary">
                         <input size="5" type="file" id="filelapangan" class="form-control" name="filelapangan" style="width:100%" />
                             </div>
    <div class="col-1">
    <input type="submit" name="UPLOADRITASELAPANGAN" id="UPLOADRITASELAPANGAN" class="btn btn-success"  value="Upload" />   
    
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
                      <th width="17%">No Kendaraan</th>
                      <th width="17%">Nama Sopir</th>
                      <th width="16%">Ritase</th>
                      <th width="16%">Upah</th>
                    
                      <th width="18%">Total</th>
                    </tr>
                    </thead>
                    <tbody>
					<?  foreach($db->dataRitaseItemLapangan($id) as $dn){ ?>
                    <tr>
                      <td>
				  <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dn['id_ritaselapangan']; ?>' class="delete" title="Delete" onClick='hapusItemRitaseLapangan(this.id)'><button type="button" class="btn btn-danger" >
                 Delete
                </button></a>
					</td>
                      <td><?  $no++; echo $no;  ?></td>
                       <td><? echo $dn['no_kendaraan']; ?></td>
                       <td><? echo $dn['nama_sopir']; ?></td>
                      <td><? echo $dn['ritase_operasional']; ?></td>
                      <td>Rp. <? echo number_format($dn['upah_sopir']); ?></td>
                      <td>Rp. <? echo number_format($subtotal=$dn['jumlah_upah']); ?></td>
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
                      <td width="18%"><strong>Rp. <? echo number_format($grandtotalkantor=$total); ?></strong>
                     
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

                  </div>
                  <div class="tab-pane fade <? if($tab=='3'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-shift" role="tabpanel" aria-labelledby="custom-tabs-four-shift-tab">
 
   	<div class="invoice p-3 mb-3">
              <!-- title row --><!-- info row --><!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
					<strong> Tambah Operasional Unit Shift :</strong>
					  <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>" readonly="true" hidden=""/>
		        
                          <div class="row">
                        <div class="col-3 select2-primary">
					   <input   name="keterangan_shift" type="text" class="form-control " id="keterangan_shift" placeholder="Keterangan" style="width:100%" />   
 

        </div>                 
                     <div class="col-3 select2-primary">
					    
 <input   name="sopir_shift" type="text" class="form-control " id="sopir_shift" placeholder="Sopir Shift" style="width:100%" />   

        </div>          
                          <div class="col-3 select2-primary">
					    
 <input   name="nokendaraan_shift" type="text" class="form-control " id="nokendaraan_shift" placeholder="No Kendaraan Shift" style="width:100%" />   

        </div>               
        <div class="col-2">
                 <input type="text" id="upah" class="form-control number-separator4" name="upah" value=""  placeholder="Nominal" >
                      
                     </div>
                     <div class="col-1">
					 
		</div>
		<div class=" input-group col-1">
		<input type="submit" class="btn btn-primary" name="TAMBAHSHIFTITEMLAPANGAN" id="TAMBAHSHIFTITEMLAPANGAN" value="Tambah" />
		</div>
		</div>
		 File untuk upload data (Pastikan excel hanya 1 sheet)</br>
		<div class="row">
		       
                                <div class="col-3 select2-primary">
					   <input   name="unitshift_keterangan2" type="text" class="form-control " id="unitshift_keterangan2" placeholder="Keterangan" style="width:100%" />   
 

        </div>                 
                     <div class="col-3 select2-primary">
                         <input size="5" type="file" id="fileunitshift" class="form-control" name="fileunitshift" style="width:100%" />
                             </div>
    <div class="col-1">

    <input type="submit" name="UPLOADOPERASIONALSHIFT" id="UPLOADOPERASIONALSHIFT" class="btn btn-success"  value="Upload" />   
    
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
                      <th width="17%">Nama Sopir</th>
                      <th width="17%">No Kendaraan</th>
                      <th width="16%">Nominal</th>
                      <th width="16%">Keterangan</th>
                    </tr>
                    </thead>
                    <tbody>
					<?  foreach($db->dataUnitshiftItemLapangan($id) as $us){ ?>
      
                    <tr>
                      <td>
				  <a style='cursor:pointer; text-decoration:none;' id='<?php echo $us['idpengeluaran_unitshift']; ?>' class="delete" title="Delete" onClick='hapusItemUnitshiftLapangan(this.id)'><button type="button" class="btn btn-danger" >
                 Delete
                </button></a>
					</td>
                      <td><?  $nous++; echo $nous;  ?></td>
                       
                       <td><? echo $us['namasopir_unitshift']; ?></td>
                      <td><? echo $us['nokendaraan_unitshift']; ?></td>
                      <td>Rp. <? echo number_format($subunitshift=$us['nominal_unitshift']); ?></td>
                    <td><? echo $us['keterangan_unitshift']; ?></td>
                    </tr>
						
						<? $totalunitshift +=$subunitshift;
					}
							 ?>
                    </tbody>
                  </table>
					  <table class="table table-striped" width="100%">
                    <tbody>
                    <tr>
                       <td width="45%">&nbsp;</td>
                      <td width="16%"><strong>Total</strong></td>
                      <td width="18%"><strong>Rp. <? echo number_format($grandtotalunitshift=$totalunitshift); ?></strong>
                      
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
 
 
                  </div>
                  <div class="tab-pane fade <? if($tab=='4'){ ?> show active <? }else{ } ?>" id="custom-tabs-four-rincian" role="tabpanel" aria-labelledby="custom-tabs-four-rincian-tab">
<div class="invoice p-3 mb-3">
 	  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                     
                      <th width="5%">No</th>
                      <th width="17%">Uraian</th>
                      <th width="17%">Biaya Operasional Lapangan</th>
                      <th width="16%">Keperluan & Pinjaman Unit Kantor</th>
                      <th width="16%">Keperluan & Pinjaman Unit Shift</th>
                    </tr>
                    </thead>
                    <tbody>

      	<?  foreach($db->dataRitaseItemLapanganGroup($id) as $ritaseG){ ?>
                    <tr>
                      <td><?  $ng++; echo $ng;  ?></td>
                       <td><? echo $ritaseG['ritase_keterangan']; ?> Ritase</td>
                       <td></td>
                      <td>Rp. <? echo number_format($ritaseG['jumlah_upah']);  ?></td>
                      <td></td>
                    </tr>
	    	<? } ?>
			<?  foreach($db->dataUnitshiftItemLapanganGroup($id) as $shiftG){ ?>
				<tr>
                      <td><?  $ng++; echo $ng;  ?></td>
                       <td><? echo $shiftG['keterangan_unitshift']; ?></td>
                       <td></td>
                      <td></td>
                      <td>Rp. <? echo number_format($shiftG['nominal_unitshift']); ?></td>
                    </tr>
                   <? } ?>
            <?  foreach($db->dataOperasionalItemLapanganGroup($id) as $uraianGr){  ?>
            <tr>
                      <td></td>
                       <td><strong><? echo $ketlap=$uraianGr['keterangan_lapangan']; ?></strong></td>
                       <td></td>
                      <td></td>
                      <td></td>
                    </tr>
             <?  foreach($db->dataOperasionalItemLapanganGrouping($id,$ketlap) as $uraianG){ ?>
                  
                  <tr>
                      <td><?  $ng++; echo $ng;  ?></td>
                       <td><?  echo $uraianG['item_lapangan']; ?></td>
                       <td>Rp. <? echo number_format($uraianG['biaya_lapangan']); ?></td>
                      <td></td>
                      <td></td>
                    </tr>
                  <? } } ?>

					
                    </tbody>
                    <tfoot>
                        <tr>
                       <td ></td>
                      <td ><strong>Total</strong></td>
                       <td ><strong>Rp. <? echo number_format($grandtotallapangan); ?></strong></td>
                       <td ><strong>Rp. <? echo number_format($grandtotalkantor); ?></strong></td>
                       <td ><strong>Rp. <? echo number_format($grandtotalunitshift); ?></strong></td>
                    </tr>
                     <tr>
                       <td></td>
                      <td ></td>
                       <td ></td>
                       <td><strong>Total Dropp</strong></td>
                      <td><strong>Rp. <? echo number_format($dsn['nominal_terimadana']); ?></strong></td>
                    </tr>
                     <tr>
                       <td></td>
                      <td ></td>
                       <td ></td>
                       <td><strong>Grand Total</strong></td>
                      <td><strong>Rp. <? echo number_format($grandtotal=$grandtotallapangan+$grandtotalkantor+$grandtotalunitshift); ?></strong>
                      	
                      </td>
                    </tr>
                    <tr>
                       <td></td>
                      <td ></td>
                       <td ></td>
                       <td><strong>Sisa Dana</strong></td>
                      <td><strong>Rp. <? echo number_format($sisadana=$dsn['nominal_terimadana']-$grandtotal); ?></strong>
                      <input type="text" id="grandtotal" class="form-control" name="grandtotal" value="<? echo $grandtotal; ?>" readonly="true" hidden=""  />
                      <input type="text" id="sisadana" class="form-control" name="sisadana" value="<? echo $sisadana; ?>" readonly="true" hidden=""  />
                      </td>
                    </tr>
                    </tfoot>
                  </table>
					
                </div>

                  </div>
                </div>
                <input type="submit" class="btn btn-primary" id="Simpan" name="Simpan" value="Simpan" />    
              </div>
              <!-- /.card -->
            </div>
          </div>
</div>
  </form>

 
  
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

				<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=&num=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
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
        
            $periode = $_POST['sortir'];
			$pisah2 = explode(" - ",$periode);
			$pisahawal2=$pisah2[0];
			$pisahakhir2=$pisah2[1];
			$periodeawal=date('Y-m-d', strtotime($pisahawal2));
			$periodeakhir=date('Y-m-d', strtotime($pisahakhir2));
        
        
        
			$id=$_POST['id'];
			$tanggal = $_POST['tanggal'];
			$nominal = $_POST['nominal'];
			$nama_pengambil = $_POST['nama_pengambil'];
			
			$pkss= $_POST['pks'];
            $pks = implode(',', $pkss);
			$tongkang= $_POST['tongkang'];
			$tujuan = $_POST['tujuan'];
			$kuantiti = $_POST['kuantiti'];
			$dana = $_POST['dana'];
			$keterangan = $_POST['keterangan'];
			
		    
				$dataOperasional = array(
				    ':id'=>$id,
				    ':tanggal'=>$tanggal ,
				    ':nominal'=>$nominal ,
				    ':nama_pengambil'=>$nama_pengambil,
				    ':pks'=>$pks ,
					':tongkang'=>$tongkang, 
					':tujuan'=>$tujuan,
					':kuantiti'=>$kuantiti,
			        ':periodeawal'	=>	$periodeawal,
			        ':periodeakhir'	=>	$periodeakhir,
					':dana'=>$dana, 
					':keterangan'=>$keterangan
					
					);
					
				
                     $save = $db->saveOperasional($dataOperasional); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
		
  
<? } if(isset($_POST['UPDATEOPERASIONAL'])) {
			
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
			$awal=date('Y-m-d', strtotime($pisahawal));
			$akhir=date('Y-m-d', strtotime($pisahakhir));
        
            $periode = $_POST['sortir'];
			$pisah2 = explode(" - ",$periode);
			$pisahawal2=$pisah2[0];
			$pisahakhir2=$pisah2[1];
			$periodeawal=date('Y-m-d', strtotime($pisahawal2));
			$periodeakhir=date('Y-m-d', strtotime($pisahakhir2));
        
        
        
			$id=$_POST['id'];
			$tanggal = $_POST['tanggal'];
			$nominal = $_POST['nominal'];
			
			$pkss= $_POST['pks'];
            $pks = implode(',', $pkss);
			$tongkang= $_POST['tongkang'];
			$tujuan = $_POST['tujuan'];
			$kuantiti = $_POST['kuantiti'];
			$dana = $_POST['dana'];
			$keterangan = $_POST['keterangan'];
			
		    
				$dataOperasional = array(
				    ':id'=>$id,
				    ':tanggal'=>$tanggal ,
				    ':nominal'=>$nominal ,
				    ':pks'=>$pks ,
					':tongkang'=>$tongkang, 
					':tujuan'=>$tujuan,
					':kuantiti'=>$kuantiti,
			        ':periodeawal'	=>	$periodeawal,
			        ':periodeakhir'	=>	$periodeakhir,
					':dana'=>$dana, 
					':keterangan'=>$keterangan
					
					);
                     $save = $db->update($dataOperasional); ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? }if(isset($_POST['TAMBAHPENGAMBILAN'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id=$_POST['id'];
			$tanggal_pengambilan = $_POST['tanggal_pengambilan'];
			$nominal = $_POST['nominal'];
			$nama_pengambil2 = $_POST['nama_pengambil2'];
			$nominaltotalasli= $_POST['nominaltotalasli'];
			$dana= $_POST['dana'];
		
				$dataTambah = array(
					':id'=>$id , 
					':tanggal_pengambilan'=>$tanggal_pengambilan,
					':nominal'=>$nominal,
					':nama_pengambil2'=>$nama_pengambil2,
					':nominaltotalasli'=>$nominaltotalasli,
					':dana'=>$dana
					);
                     $save = $db->saveTambahPengambilan($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=4';</script>
						
<? }if(isset($_POST['TAMBAHITEM'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$namaitem = $_POST['namaitem'];
			$harga = $_POST['harga'];
			$keterangan = $_POST['keterangan_operasional'];
				$dataTambah = array(
					':id'=>$id , 
					':namaitem'=>$namaitem,
					':harga'=>$harga,
					':keterangan'=>$keterangan
					);
                     $save = $db->saveTambah($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=1';</script>
			
	
<? }if(isset($_POST['TAMBAHRITASEITEMLAPANGAN'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$namasopir = $_POST['namasopir'];
			$nokendaraan = $_POST['nokendaraan'];
			$upah = $_POST['nilairitase'];
			$ritase = $_POST['ritase'];
			$ritase_keterangan = $_POST['ritase_keterangan'];
				$dataTambah = array(
					':id'=>$id , 
					':namasopir'=>$namasopir,
					':nokendaraan'=>$nokendaraan,
					':upah'=>$upah,
					':ritase'=>$ritase,
					':ritase_keterangan'=>$ritase_keterangan
					);
                     $save = $db->saveTambahRitaseLapangan($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=2';</script>
<? }if(isset($_POST['TAMBAHSHIFTITEMLAPANGAN'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
			$keterangan_shift = $_POST['keterangan_shift'];
			$sopir_shift = $_POST['sopir_shift'];
			$upah = $_POST['upah'];
			$nokendaraan_shift = $_POST['nokendaraan_shift'];
		
				$dataTambah = array(
					':id'=>$id , 
					':keterangan_shift'=>$keterangan_shift,
					':sopir_shift'=>$sopir_shift,
					':upah'=>$upah,
					':nokendaraan_shift'=>$nokendaraan_shift,
				
					);
                     $save = $db->saveTambahShiftLapangan($dataTambah);
				?>  
	 
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=3';</script>

<? }if(isset($_POST['UPLOADRITASELAPANGAN'])){
     $a = $_POST['a'];
	        $b = $_POST['b'];
$ritase_keterangan = $_POST['ritase_keterangan2'];
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
  //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filelapangan']['name']);
		
		move_uploaded_file($_FILES['filelapangan']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 3) continue;	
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
 	         ':totupah'=>$totupah,
 	          ':ritase_keterangan'=>$ritase_keterangan
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUploadRitase($dataExcel);  
}
 
		}
		  unlink($_FILES['filelapangan']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=2';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    
  }if(isset($_POST['UPLOADURAIANLAPANGAN'])){
 $a = $_POST['a'];
	        $b = $_POST['b'];
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
  //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['fileuraian']['name']);
		
		move_uploaded_file($_FILES['fileuraian']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			
			if ($Key < 2) continue;	
			 $idi=$id;
			$uraian=$Row[2];
			 $keterangan =$Row[3];
			 $biaya=$Row[4];
    if($uraian==NULL or $biaya==NULL){
    	    
	}else{

			 
			 $dataExcel = array(
               ':id'=>$idi,
            ':uraian'=>$uraian,
  	         ':keterangan'=>$keterangan,
             ':biaya'=>$biaya
 	      
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUploadUraian($dataExcel);  
}
 
		}
		 unlink($_FILES['fileuraian']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=1';</script>
                <?php
				
    
  }if(isset($_POST['UPLOADOPERASIONALSHIFT'])){
$unitshift_keterangan = $_POST['unitshift_keterangan2'];
		require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
  //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['fileunitshift']['name']);
		
		move_uploaded_file($_FILES['fileunitshift']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);

		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 2) continue;	
			 $idi=$id;
			$nama=$Row[1];
			 $noplat =$Row[2];
			 $pinjaman=$Row[3];
			
			 	
    if($nama==NULL or $pinjaman==NULL){
    	    
	}else{

			 
			 $dataExcel = array(
               ':id'=>$idi,
            ':nama'=>$nama,
             ':noplat'=>$noplat,
 	         ':pinjaman'=>$pinjaman,
 	          ':unitshift_keterangan'=>$unitshift_keterangan
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUploadUnitshift($dataExcel);  
}
 
		}
		 unlink($_FILES['fileunitshift']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
		<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=transaksilapangandetail&id=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&tab=3';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    
 			
 }if(isset($_POST['Simpan'])) {
            $a = $_POST['a'];
	        $b = $_POST['b'];
			$id = $_POST['id'];
	
             foreach($db->danaselisihlapangan() as $dsl){ $nominaldanalapangan=$dsl['nominaldanalapangan']; }
			$nominal = (int)$_POST['nominal'];
			$dana = (int)$_POST['dana'];
			$plus=$nominal+$dana;
			
		
			$grandtotal = $_POST['grandtotal'];
			$sisadana=$_POST['sisadana'];   
			    
		
				$Simpan = array(
					':id'=>$id , 
					':grandtotal'=>$grandtotal,
					':sisadana'=>$sisadana,
			':nominaldanalapangan'	=>$nominaldanalapangan
					);
                     $save = $db->saveSimpan($Simpan);
				?>        
				<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=danaoperasional&p=transaksidanalapangan&action=&num=Semua&a=<? echo $a;?>&b=<? echo $b;?>';</script>
	
	

	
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
       function hapusItemRitaseLapangan(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=danaoperasional&p=deleteitemRitaselapangan',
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
       function hapusItemUnitshiftLapangan(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=danaoperasional&p=deleteitemUnitshiftlapangan',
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
            $('.pks').select2();
        });
        
        $(document).ready(function() {
            $('.tongkang').select2();
        });
        $(document).ready(function() {
            $('.tujuan').select2();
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
      resultInput: '#nilairitase',

    })
  </script>   
      <script>
    easyNumberSeparator4({
      selector: '.number-separator4',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#pinjaman',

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