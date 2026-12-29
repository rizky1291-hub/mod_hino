<?php

include("proses.php");
$db=new proses();
$m=$_GET['m'];
$jenis="SOP-";
$view = $db->viewIdSopir();			
foreach($view as $d => $kode){
}

$kdMax = $kode['id_sopir'];
$noUrut = (int) substr($kdMax,4, 11);
$noUrut++;
$ido = $jenis . sprintf("%010s", $noUrut);

?>

  <?php 
    //=================================  =================================
    if($_GET['action'] == '') { 
		$month=$_GET['month'];
	$upl=$_GET['upl'];
	$idsitb=$_GET['idsitb'];
	$pks=$_GET['pks'];
	
	
foreach($db->tampilPeriodeawal() as $aw){
                         $awal=$aw['tanggal_raw'];
                         $idsitbp=$aw['idsitb_raw'];
                     }
                     foreach($db->tampilPeriodeakhir() as $ak){
                         $akhir=$ak['tanggal_raw'];
                         
                     }  
    $periodea=date('d M', strtotime($awal));
    $periodeb=date('d M Y', strtotime($akhir)); 
    ?>    <!-- Main content -->
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Import data RAW</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body"> 
<? if($awal==NULL){ ?>
 

            Contoh template 
            <a href="/pages/importmasterkwitansiul/ContohUploadUnitLuar.xlsx">DOWNLOAD </a>
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4>Pastikan file yang di upload adalah file excel.<br/>
  
 </h4></div>
 
<form name="myForm" id="myForm" onSubmit="return validateForm()" action="index.php?f=dataraw&p=importraw" method="post" enctype="multipart/form-data">

				<div class="form-group row">
      <label class="col-sm-2 col-form-label">Upload parsial</label>
      <div class="col-sm-10">
      <select id="parsial" required class="form-control input-sm  validate[required]" name="parsial" style="width:50%">
                                                    <option value="0">No</option>
                                                    <option value="1">Yes</option>
		                        	</select>
		                        	</div>
      </div>
	   
    <div class="form-group row">
     <label class="col-sm-2 col-form-label">No DO</label>
     <div class="col-sm-10">
     <input size="5" type="text" id="sitb" class="form-control" name="sitb"  required  style="width:50%"/>
     </div>
     </div>
     <div class="form-group row">
      <label class="col-sm-2 col-form-label">PKS Asal</label>
      <div class="col-sm-10">
      <select id="pksasal" required class="form-control input-sm  validate[required]" name="pksasal" style="width:50%">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->pksasal() as $pks) { ?>
                                                            <option value="<?php echo $pks['nama_hdxpks']; ?>"  >
                                                            <?php echo $pks['nama_hdxpks']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div>
      </div>
      <div class="form-group row">
      <label class="col-sm-2 col-form-label">Tongkang</label>
      <div class="col-sm-10">
      <select id="tongkang" required class="form-control input-sm  validate[required]" name="tongkang" style="width:50%">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->tongkang() as $tongkang) { ?>
                                                            <option value="<?php echo $tongkang['hdxnama_tongkang']; ?>"  >
                                                            <?php echo $tongkang['hdxnama_tongkang']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div>
		                        	</div>
	<div class="form-group row">
       <label class="col-sm-2 col-form-label">Tujuan</label>
        <div class="col-sm-10">
       <select id="tujuan " required class="tujuan form-control input-sm  validate[required] select2-primary" name="tujuan" style="width:50%">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->tujuan() as $tujuan) { ?>
                                                            <option value="<?php echo $tujuan['hdxnama_tujuan']; ?>"  >
                                                            <?php echo $tujuan['hdxnama_tujuan']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div></div>
		                        	
		<div class="form-group row">
         <label class="col-sm-2 col-form-label">OA</label>       
<div class="col-3">
                      <input  name="oa" type="text" class="form-control input-sm" id="oa" placeholder="OA" style="width:100%"    /> 
	 
                     </div>
			<div class="col-3">
                       
	<input  name="oaex" type="text" class="form-control input-sm" id="oaex" placeholder="OA 1, 2, NS" style="width:100%"    />Isi jika OA berbeda
                     </div>

                     </div>
  	<div class="form-group row">
         <label class="col-sm-2 col-form-label">Solar</label>       
<div class="col-sm-10">
					  <input   name="solar" type="number" class="form-control " id="solar" placeholder="Solar" style="width:50%"   /> 
		</div>       	</div>                  	
		                        	<? foreach($db->bbm() as $bb){ $harga_bbmhino=$bb['harga_bbm']; } ?>
		   	<div class="form-group row">
         <label class="col-sm-2 col-form-label">Harga BBM</label>       
<div class="col-3">
					  <input   name="bbm" type="number" class="form-control " id="bbm" placeholder="bbm" style="width:100%"  value="7000"  />  
				   
		</div>
				<div class="col-3">
					  
				   <input   name="bbmex" type="number" class="form-control " id="bbm" placeholder="bbmex" style="width:100%"  value="7000"  />Rubah jika OA berbeda
				   
		</div>

			</div>                           	
		   	<div class="form-group row">
         <label class="col-sm-2 col-form-label">Harga BBM Hino</label>       
<div class="col-sm-10">
					   
				   <input   name="bbmhino" type="number" class="form-control " id="bbmhino" placeholder="bbmhino" style="width:50%"  value="<? echo $bb['harga_bbm'];?>"  /> 
		</div>       	</div>  
				  
    
		  <div class="form-group row">      
		  
    <label class="col-sm-2 col-form-label"> File</label> 
    <div class="col-sm-10">
    <input size="5" type="file" id="filpengiriman" class="form-control" name="filpengiriman" required style="width:50%"/></div></div>
   
    <input type="submit" name="submit" class="brn btn-sm btn-success" value="Upload" /><br/>
				   
   
</form>  
<? }else{ ?>

            Contoh template 
            <a href="/pages/importmasterkwitansiul/ContohUploadPinjamanUnitLuar.xlsx">DOWNLOAD </a>
            
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4>Pastikan file yang di upload adalah file excel.<br/>
  
 </h4></div>
 <label class="col-sm-2 col-form-label">PINJAMAN LAPANGAN UNIT LUAR</label>   
<form name="myFormpinjaman" id="myFormpinjaman" onSubmit="return validateForm()" action="index.php?f=dataraw&p=importraw" method="post" enctype="multipart/form-data">
              	
	
                       	
		  	
		  <div class="form-group row">      
		  
    <label class="col-sm-2 col-form-label"> File</label> 
    <div class="col-sm-10">
        <? 
		 $i=1;
    foreach($db->tampilMasterKwitansiData() as $data){
                             
    }
    ?>
        
        <input  name="pks" type="text" class="form-control input-sm" id="pks" value="<? echo $data['pksasal_raw']; ?>" hidden /> 
  <input  name="idsitb" type="text" class="form-control input-sm" id="idsitb" value="<? echo $data['idsitb_raw'];  ?>" hidden  /> 
    <input size="5" type="file" id="filepinjaman" class="form-control" name="filepinjaman" required style="width:50%"/></div></div>
  
    <input type="submit" name="submitpinjaman" class="brn btn-sm btn-success" value="Upload" /><br/>
		 <a style='cursor:pointer; text-decoration:none;' id='<?php echo $idsitbp; ?>' class="delete" title="Delete" onClick='hapusini(this.id)'><button type="button" class="btn btn-danger" >
                 Reset Pinjaman
                </button></a>
   
</form>  
  <div class="form-group row">
                DATA PINJAMAN MENGGANTUNG 
              <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                <thead>
                    <tr>
                        <th></th>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>No Polisi</th>
                        <th>Pinjaman</th>
                        <th>Keterangan</th>
                        </tr>
                    
                    </thead>
                <tbody>
                    <? 
                    $z=1;
                    foreach($db->tampilpinjaman() as $p){ ?>
                    <tr>
                      <td>  <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-menggantung-<?php echo $p['id_pinjaman']; ?>">Edit</button></td>
                    <td><? echo $z++; ?></td>
                    <td><? echo $p['tgl'];?></td>
                    <td><? echo $p['nama']; ?></td>
                    <td><? echo $p['nopolisi']; ?></td>
                    <td><? echo number_format($p['pinjaman']); $sisapinjaman +=$p['pinjaman']; ?></td>
                      <td><? echo $p['keterangan']; ?></td>
                    </tr>
                    
                    
    
                                    <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-menggantung-<?php echo $p['id_pinjaman']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=dataraw&p=importraw&action=" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">

                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Tanggal</label>
									<div class="col-sm-6">
									    <input type="text" id="idsitb" class="form-control" name="idsitb"  value="<? echo $data['idsitb_raw']; ?>" readonly hidden />
		                          <input type="text" id="tanggal" class="form-control" name="tanggal"  value="<? echo $p['tgl']; ?>" readonly  />
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $p['id_pinjaman']; ?>" readonly hidden />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nama" class="form-control" name="nama" value="<? echo $p['nama']; ?>" readonly/>
		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Polisi</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nopolisi" class="form-control" name="nopolisi" value="<? echo $p['nopolisi']; ?>"  />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nominal</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nominal" class="form-control" name="nominal" value="<? echo $p['pinjaman']; ?>" readonly/>
		                        </div>
								
								
								</div>

              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="UPDATE_DATAMENGGANTUNG" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		 
                    
                    <? } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>TOTAL</th> 
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th><? echo number_format($sisapinjaman); ?></th>
                            <th></th>
                             
                             
                        </tr>
                    </tfoot>
                </table>                
                
                </div>
 
 
 
 
<? } ?>
            </div>
            
            <!-- /.box-body -->
          </div>
         
          <!-- /.box -->
<?        
    
    ?>
    
    <? 
    foreach($db->tampilMasterKwitansiu() as $dsnu){
                                $pksasal=$dsnu['pksasal_raw'];
    }
    ?>
    <? if($pksasal==NULL){ ?>
        
       <div class="card">
              <div class="card-header">
                <h3 class="card-title">Summary</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
    <form name="Form" id="Form"  action="index.php?f=dataraw&p=importraw&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
<input type="submit" name="hapussemua" id="hapussemua" class="brn btn-sm btn-danger" value="Delete All" />
                  <input type="submit" name="import" class="brn btn-sm btn-success" value="Import" />
            <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Timbangan Netto</th>
                        <th>Pendapatan Kotor</th>
                        <th>Total BBM</th>
                        <th>Total Pinjaman</th>
                        <th>Pendapatan Bersih</th>
                        </tr>
                    
                    </thead>
                <tbody>
                    <?  foreach($db->tampilSamm() as $s){ ?>
                    <tr>
                    <td><? echo $s['shift_raw']; ?></td>
                    <td><? echo number_format($s['totaltimbangan']);$sumtimbangan +=$s['totaltimbangan']; ?></td>
                    <td><? echo number_format($s['totalpendapatankotor']); $sumkotor +=$s['totalpendapatankotor']; ?></td>
                    <td><? echo number_format($s['totalbbm']); $sumbbm +=$s['totalbbm']; ?></td>
                    <td><? echo number_format($s['totalpribadi']); $sumpribadi +=$s['totalpribadi']; ?></td>
                    <td><? echo number_format($pendapatanbersih=$s['totalpendapatankotor']-$s['totalbbm']-$s['totalpribadi']); $sumbersih +=$pendapatanbersih; ?></td>
                    </tr>
                    <? } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>TOTAL</th> 
                            <th><? echo number_format($sumtimbangan); ?></th>
                            <th><? echo number_format($sumkotor); ?></th>
                            <th><? echo number_format($sumbbm); ?></th>
                             <th><? echo number_format($sumpribadi); ?></th>
                              <th><? echo number_format($sumbersih); ?></th>
                        </tr>
                    </tfoot>
                </table>                
  
 			
 			</div>     
        </div>
        
  <?  }else{ ?>
    <div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>UNCATEGORIES</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form name="Form" id="Form"  action="index.php?f=dataraw&p=importraw&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
                  <input type="submit" name="hapussemua" class="brn btn-sm btn-danger" value="Delete All" /> 
                  
                  <input type="submit" name="hapusuncategories" class="brn btn-sm btn-danger" value="Delete Uncategories" />
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr><th width="11%"></th>
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    $i=1;
                            foreach($db->tampilMasterKwitansiu() as $dsnu){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$dsnu['pksasal_raw'];
                                $tujuan=$dsnu['tujuan_raw'];
                                $namatongkang=$dsnu['namatongkang_raw'];
                                $namasupir=$dsnu['namasopir_raw'];
                                $nopolisi=$dsnu['nopolisi_raw'];
                                $sitb=$dsnu['idsitb_raw'];
                                $tgl=$dsnu['tanggal_raw'];
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                       <td>
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-<?php echo $dsnu['id_datamasterkwitansi_raw']; ?>">Edit</button>
                </td>
                                        <td><? echo $shift=$dsn['shift_raw']; ?>
                                       
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><?php  foreach($db->countSitb($sitb) as $si){ $sitt=$si['sitbcount']; } if($sitt>=1){ ?> <font color="red"> <? echo $dsnu['no_sitb_raw']; ?></font><? }else{ ?> <? echo $dsnu['no_sitb_raw']; ?><? } ?></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsnu['id_datamasterkwitansiul_raw']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $dsnu['tanggal_raw'];} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   foreach($db->countSupir($namasupir) as $sup){ $supir=$sup['supir']; } if($supir>=1){  echo $namasupir;
										}else{ ?> <a href="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=formAddSopir&u=<? echo $namasupir; ?>&m=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger" ><? echo $namasupir; ?></button></a><? } ?></td>
									
										<td align="center">
										<?php   
										
										foreach($db->countNopolisi($nopolisi) as $pol){ $polisi=$pol['nopolisi']; }
										foreach($db->countNopolisish($nopolisi) as $polsh){ $polisish=$polsh['nopolisi']; }
										foreach($db->countNopolisihino($nopolisi) as $polh){ $polisih=$polh['nopolisi']; }
										
										$but=$polisi.$polisish.$polisih;
										
										if($but>='1'){ ?>
										  <? echo $nopolisi; ?>
									<?	}else{ ?>
									
									  <a href="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&u=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger"><? echo $nopolisi; ?></button></a>
									<?}
										?>
										
										</td>
										
										<td align="center"><?php echo number_format($dsnu['timbangannetto_raw']); $totaltimbanganun +=$dsnu['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($dsnu['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotor=(int)$dsnu['timbangannetto_raw']*(int)$dsnu['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsnu['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsnu['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($totalbbm=(int)$dsnu['pks_raw']*(int)$dsnu['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($ppl=$dsnu['pribadi_raw']); $totalpp +=$ppl;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersih=$pendapatankotor-$totalbbm-$ppl); $total +=$pendapatanbersih; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>
 <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-<?php echo $dsnu['id_datamasterkwitansi_raw']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=dataraw&p=importraw&action" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">PKS Asal</label>
									<div class="col-sm-6">
		                          <input type="text" id="pksasal" class="form-control" name="pksasal"  value="<? echo $dsnu['pksasal_raw']; ?>" />
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $dsnu['id_datamasterkwitansi_raw']; ?>" readonly  hidden="true"/>
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tujuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="tujuan" class="form-control" name="tujuan" value="<? echo $dsnu['tujuan_raw']; ?>" />
		                        		<input type="text" id="pendapatankotor" class="form-control" name="pendapatankotor" value="<? echo $dsnu['pendapatankotor_raw']; ?>" hidden />
		                        			<input type="text" id="pksraw" class="form-control" name="pksraw" value="<? echo $dsnu['pks_raw']; ?>" hidden />
		                        				<input type="text" id="hargapks" class="form-control" name="hargapks" value="<? echo $dsnu['hargapks_raw']; ?>" hidden />

		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama Tongkang</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namatongkang" class="form-control" name="namatongkang" value="<? echo $dsnu['namatongkang_raw']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Sopir</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namasopir" class="form-control" name="namasopir" value="<? echo $namasupir; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Polisi</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nopolisi" class="form-control" name="nopolisi" value="<? echo $nopolisi; ?>" />
		                        </div>
								</div>
									  <? 
									  
									  
											foreach($db->countUnitsm($nopolisi) as $un){ if($un['unitsm']==1){ $unitsm="SM"; }else{ $unitsm=""; } }
								foreach($db->countUnitsmu6($nopolisi) as $unu6){ if($unu6['unitsmu6']==1){ $unitsmu6="SM U6"; }else{ $unitsmu6=""; } }
			foreach($db->countUnita($nopolisi) as $una){ if($una['unita']==1){ $unita="1, 2, NS"; }else{ $unita=""; } }
			foreach($db->countUnitb($nopolisi) as $unb){ if($unb['unitb']==1){ $unitb="3"; }else{ $unitb=""; } }
			foreach($db->countUnith($nopolisi) as $unh){ if($unh['unith']==1){ $unith="H"; }else{ $unith=""; } }
			
			$shift=$unitsm.$unitsmu6.$unita.$unitb.$unith; 	  
									  
			foreach($db->pilihKodehdx($nopolisi) as $ph){ $kodekendaraanhdx=$ph['id_kendaraan_hdx'];}
        foreach($db->pilihKodeshift($nopolisi) as $ps){  $kodekendaraanshift=$ps['id_kendaraan_ul']; }
        foreach($db->pilihKodehino($nopolisi) as $pkh){  $kodekendaraanhino=$pkh['id_kendaraan_hino']; }
    
    if($shift=='H'){
        $kodekendaraan=$kodekendaraanhino;
    }elseif($shift=='SM' or $shift=='SM U6'){ 
        $kodekendaraan=$kodekendaraanhdx;
    }elseif($shift=='1, 2, NS' or $shift=='3'){
        $kodekendaraan=$kodekendaraanshift;
    }else{ 
    $kodekendaraan='';
    }?>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Id Kendaraan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="idkendaraan" class="form-control" name="idkendaraan" value="<? echo $kodekendaraan; ?>" >
		                        </div>
								</div>
<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Unit</label>
									<div class="col-sm-6">
		                        	<select name="unit" id="unit" class="form-control">
		                        	    <option value=""></option>
		                        	    <option value="H" <? if($shift=="H"){ ?> selected <? } ?>>Hino</option>
  <option value="SM" <? if($shift=="SM"){ ?> selected <? } ?>>SM</option>
	<option value="SM U6" <? if($shift=="SM U6"){ ?> selected <? } ?>>SM U6</option>
  <option value="1, 2, NS" <? if($shift=="1, 2, NS"){ ?> selected <? } ?>>1, 2, NS</option>
  <option value="3" <? if($shift=="3"){ ?> selected <? } ?>>3</option>
</select>
		                        </div>
								</div>
				  
				  
				  
				  
              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="UPDATE_DATA" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		                                
                                    
           </div>                         

                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo number_format($totaltimbanganun); ?></th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><strong><? echo number_format($totalpp); ?></strong></th>
                  <th ><strong><? echo number_format($total); ?></strong></th>

                                    </tr>
                                </tfoot>       
              </table>             
            </div>
            <!-- /.box-body -->
  </div>
          <!-- /.box -->
          
    
    <? } ?>
  
  
  
  <!-- Unit HINO -->
  
<div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit HINO</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form name="Form" id="Form"  action="index.php?f=dataraw&p=importraw&action=&a=<? echo $a; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
   <input type="submit" name="hapushino" class="brn btn-sm btn-danger" value="Delete Hino" />              
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr><th width="11%"></th>
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    
                            foreach($db->tampilMasterKwitansih() as $tmkh){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$tmkh['pksasal_raw'];
                                $tujuan=$tmkh['tujuan_raw'];
                                $namatongkang=$tmkh['namatongkang_raw'];
                                $namasupir=$tmkh['namasopir_raw'];
                                $nopolisi=$tmkh['nopolisi_raw'];
                                $sitb=$tmkh['idsitb_raw'];
                                $tgl=$tmkh['tanggal_raw'];
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                       <td> 
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-<?php echo $tmkh['id_datamasterkwitansi_raw']; ?>">Edit</button>
                </td>
                                        <td><? echo $tmkh['shift_raw']; ?>
                                       
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><?php  foreach($db->countSitb($sitb) as $si){ $sitt=$si['sitbcount']; } if($sitt>=1){ ?> <font color="red"> <? echo $tmkh['no_sitb_raw']; ?></font><? }else{ ?> <? echo $tmkh['no_sitb_raw']; ?><? } ?></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $tmkh['id_datamasterkwitansiul_raw']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $tmkh['tanggal_raw'];} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   foreach($db->countSupirH($namasupir) as $sup){ $supir=$sup['supir']; } if($supir>=1){  echo $namasupir;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=formAddSopir&u=<? echo $namasupir; ?>&m=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger" ><? echo $namasupir; ?></button></a><? } ?></td>
									
										<td align="center"><? echo $nopolisi; ?></td>
										
										<td align="center"><?php echo number_format($tmkh['timbangannetto_raw']);$totaltimbanganh +=$tmkh['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($tmkh['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotorh=(int)$tmkh['timbangannetto_raw']*(int)$tmkh['hargasatuan_raw']); $totalpendapatankotorh +=$pendapatankotorh;?></td>
										<td align="center"><?php echo number_format((int)$tmkh['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$tmkh['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbmh=(int)$tmkh['pks_raw']*(int)$tmkh['hargapks_raw']); $totalbbmh +=$bbmh; ?></td>
										<td align="center"><?php echo number_format($pplh=$tmkh['pribadi_raw']); $totalpph +=$pplh;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersihh=$pendapatankotorh-$bbmh-$pplh); $totalh +=$pendapatanbersihh; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>
 <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-<?php echo $tmkh['id_datamasterkwitansi_raw']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=dataraw&p=importraw&action" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">PKS Asal</label>
									<div class="col-sm-6">
		                          <input type="text" id="pksasal" class="form-control" name="pksasal"  value="<? echo $pksasal; ?>" />
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $tmkh['id_datamasterkwitansi_raw']; ?>" readonly  />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tujuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="tujuan" class="form-control" name="tujuan" value="<? echo $tujuan; ?>" />
		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama Tongkang</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namatongkang" class="form-control" name="namatongkang" value="<? echo $namatongkang; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Sopir</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namasopir" class="form-control" name="namasopir" value="<? echo $namasupir; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Polisi</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nopolisi" class="form-control" name="nopolisi" value="<? echo $nopolisi; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Kode kendaraan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="kode_kendaraan_raw" class="form-control" name="kode_kendaraan_raw" value="<? echo $tmkh['kode_kendaraan_raw']; ?>" />
		                        </div>
								</div>
								

				  
				  
				  
				  
              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="UPDATE_DATA_HINO" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		                                
                                    
           </div>                         

                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo number_format($totaltimbanganh); ?></th>
                  <th ></th>
                  <th ><? echo number_format($totalpendapatankotorh); ?></th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbmh); ?></th>
                  <th ><strong><? echo number_format($totalpph); ?></strong></th>
                  <th ><strong><? echo number_format($totalh); ?></strong></th>

                                    </tr>
                                </tfoot>       
              </table>             
            </div>
            <!-- /.box-body -->
  </div>
          <!-- /.box -->
          
  
    
<!-- Unit SM -->
<div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit SM</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form name="Form" id="Form"  action="index.php?f=dataraw&p=importraw&action=&a=<? echo $a; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
                 
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr><th width="11%"></th>
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    
                            foreach($db->tampilMasterKwitansism() as $dsn){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$dsn['pksasal_raw'];
                                $tujuan=$dsn['tujuan_raw'];
                                $namatongkang=$dsn['namatongkang_raw'];
                                $namasupir=$dsn['namasopir_raw'];
                                $nopolisi=$dsn['nopolisi_raw'];
                                $sitb=$dsn['idsitb_raw'];
                                $tgl=$dsn['tanggal_raw'];
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                       <td> 
                
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-<?php echo $dsn['id_datamasterkwitansi_raw']; ?>">Edit</button>
                </td>
                                        <td><? echo $dsn['shift_raw']; ?>
                                       
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><?php  foreach($db->countSitb($sitb) as $si){ $sitt=$si['sitbcount']; } if($sitt>=1){ ?> <font color="red"> <? echo $dsn['no_sitb_raw']; ?></font><? }else{ ?> <? echo $dsn['no_sitb_raw']; ?><? } ?></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_datamasterkwitansiul_raw']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $dsn['tanggal_raw'];} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   foreach($db->countSupir($namasupir) as $sup){ $supir=$sup['supir']; } if($supir>=1){  echo $namasupir;
										}else{ ?> <a href="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=formAddSopir&u=<? echo $namasupir; ?>&m=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger" ><? echo $namasupir; ?></button></a><? } ?></td>
									
										<td align="center"><?php   foreach($db->countNopolisi($nopolisi) as $pol){ $polisi=$pol['nopolisi']; } if($polisi==1){  echo $nopolisi;
										}else{ ?> <a href="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&u=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger"><? echo $nopolisi; ?></button></a><? } ?></td>
										
										<td align="center"><?php echo number_format($dsn['timbangannetto_raw']);$totaltimbangansm +=$dsn['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($dsn['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotor=(int)$dsn['timbangannetto_raw']*(int)$dsn['hargasatuan_raw']); $totalpendapatankotor +=$pendapatankotor;?></td>
										<td align="center"><?php echo number_format((int)$dsn['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsn['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbm=(int)$dsn['pks_raw']*(int)$dsn['hargapks_raw']); $totalbbm +=$bbm; ?></td>
										<td align="center"><?php echo number_format($ppl=(int)$dsn['pribadi_raw']); $totalpp +=$ppl;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersih=$pendapatankotor-$bbm-$ppl); $total +=$pendapatanbersih; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>
 <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-<?php echo $dsn['id_datamasterkwitansi_raw']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=dataraw&p=importraw&action" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">PKS Asal</label>
									<div class="col-sm-6">
		                          <input type="text" id="pksasal" class="form-control" name="pksasal"  value="<? echo $dsn['pksasal_raw']; ?>" />
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $dsn['id_datamasterkwitansi_raw']; ?>" readonly  hidden="true"/>
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tujuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="tujuan" class="form-control" name="tujuan" value="<? echo $dsn['tujuan_raw']; ?>" />
		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama Tongkang</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namatongkang" class="form-control" name="namatongkang" value="<? echo $dsn['namatongkang_raw']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Sopir</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namasopir" class="form-control" name="namasopir" value="<? echo $namasupir; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Polisi</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nopolisi" class="form-control" name="nopolisi" value="<? echo $nopolisi; ?>" />
		                        </div>
		                        </div>
		                        	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Kode kendaraan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="kode_kendaraan_raw" class="form-control" name="kode_kendaraan_raw" value="<? echo $dsn['kode_kendaraan_raw']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Harga Satuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="hargasatuan" class="form-control" name="hargasatuan" value="<? echo $dsn['hargasatuan_raw']; ?>" />
		                        </div>
								</div>
								

				  
				  
				  
				  
              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="UPDATE_DATA_SM" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		                                
                                    
           </div>                         

                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo number_format($totaltimbangansm); ?></th>
                  <th ></th>
                  <th ><? echo number_format($totalpendapatankotor); ?></th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbm); ?></th>
                  <th ><strong><? echo number_format($totalpp); ?></strong></th>
                  <th ><strong><? echo number_format($total); ?></strong></th>

                                    </tr>
                                </tfoot>       
              </table>             
            </div>
            <!-- /.box-body -->
  </div>
          <!-- /.box -->
          

<!-- Unit SM Euro 6 -->
<div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit SM Euro 6</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form name="Form" id="Form"  action="index.php?f=dataraw&p=importraw&action=&a=<? echo $a; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
                 
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr><th width="11%"></th>
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    
                            foreach($db->tampilMasterKwitansismu6() as $dsn6){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$dsn6['pksasal_raw'];
                                $tujuan=$dsn6['tujuan_raw'];
                                $namatongkang=$dsn6['namatongkang_raw'];
                                $namasupir=$dsn6['namasopir_raw'];
                                $nopolisi=$dsn6['nopolisi_raw'];
                                $sitb=$dsn6['idsitb_raw'];
                                $tgl=$dsn6['tanggal_raw'];
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                       <td> 
                
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-<?php echo $dsn['id_datamasterkwitansi_raw']; ?>">Edit</button>
                </td>
                                        <td><? echo $dsn6['shift_raw']; ?>
                                       
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><?php  foreach($db->countSitb($sitb) as $si){ $sitt=$si['sitbcount']; } if($sitt>=1){ ?> <font color="red"> <? echo $dsn['no_sitb_raw']; ?></font><? }else{ ?> <? echo $dsn['no_sitb_raw']; ?><? } ?></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn6['id_datamasterkwitansiul_raw']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $dsn6['tanggal_raw'];} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   foreach($db->countSupir($namasupir) as $sup){ $supir=$sup['supir']; } if($supir>=1){  echo $namasupir;
										}else{ ?> <a href="index.php?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=formAddSopir&u=<? echo $namasupir; ?>&m=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger" ><? echo $namasupir; ?></button></a><? } ?></td>
									
										<td align="center"><?php   foreach($db->countNopolisi($nopolisi) as $pol){ $polisi=$pol['nopolisi']; } if($polisi==1){  echo $nopolisi;
										}else{ ?> <a href="index.php?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&u=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger"><? echo $nopolisi; ?></button></a><? } ?></td>
										
										<td align="center"><?php echo number_format($dsn6['timbangannetto_raw']);$totaltimbangansm6 +=$dsn6['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($dsn6['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotor6=(int)$dsn6['timbangannetto_raw']*(int)$dsn6['hargasatuan_raw']); $totalpendapatankotor6 +=$pendapatankotor6;?></td>
										<td align="center"><?php echo number_format((int)$dsn6['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsn6['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbm6=(int)$dsn6['pks_raw']*(int)$dsn6['hargapks_raw']); $totalbbm6 +=$bbm6; ?></td>
										<td align="center"><?php echo number_format($ppl6=(int)$dsn6['pribadi_raw']); $totalpp6 +=$ppl6;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersih6=$pendapatankotor6-$bbm6-$ppl6); $total6 +=$pendapatanbersih6; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>
 <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-<?php echo $dsn['id_datamasterkwitansi_raw']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=dataraw&p=importraw&action" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">PKS Asal</label>
									<div class="col-sm-6">
		                          <input type="text" id="pksasal" class="form-control" name="pksasal"  value="<? echo $dsn['pksasal_raw']; ?>" />
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $dsn['id_datamasterkwitansi_raw']; ?>" readonly  hidden="true"/>
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tujuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="tujuan" class="form-control" name="tujuan" value="<? echo $dsn['tujuan_raw']; ?>" />
		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama Tongkang</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namatongkang" class="form-control" name="namatongkang" value="<? echo $dsn['namatongkang_raw']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Sopir</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namasopir" class="form-control" name="namasopir" value="<? echo $namasupir; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Polisi</label>
									<div class="col-sm-6">
		                        	<input type="text" id="nopolisi" class="form-control" name="nopolisi" value="<? echo $nopolisi; ?>" />
		                        </div>
		                        </div>
		                        	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Kode kendaraan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="kode_kendaraan_raw" class="form-control" name="kode_kendaraan_raw" value="<? echo $dsn['kode_kendaraan_raw']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Harga Satuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="hargasatuan" class="form-control" name="hargasatuan" value="<? echo $dsn['hargasatuan_raw']; ?>" />
		                        </div>
								</div>
								

				  
				  
				  
				  
              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="UPDATE_DATA_SM" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		                                
                                    
           </div>                         

                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo number_format($totaltimbangansm6); ?></th>
                  <th ></th>
                  <th ><? echo number_format($totalpendapatankotor6); ?></th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbm6); ?></th>
                  <th ><strong><? echo number_format($totalpp6); ?></strong></th>
                  <th ><strong><? echo number_format($total6); ?></strong></th>

                                    </tr>
                                </tfoot>       
              </table>             
            </div>
            <!-- /.box-body -->
  </div>
          <!-- /.box -->

		
  <!-- 1,2,NS -->
  <div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit Shift</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form name="Form" id="Form"  action="index.php?f=dataraw&p=importraw&action=&a=<? echo $a; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
                
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr><th width="11%">Act</th>
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    
                            foreach($db->tampilMasterKwitansishift() as $dsns){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$dsns['pksasal_raw'];
                                $tujuan=$dsns['tujuan_raw'];
                                $namatongkang=$dsns['namatongkang_raw'];
                                $namasupir=$dsns['namasopir_raw'];
                                $nopolisi=$dsns['nopolisi_raw'];
                                $sitb=$dsns['idsitb_raw'];
                                $tgl=$dsns['tanggal_raw'];
                               foreach($db->countSame($nopolisi, $tgl) as $cs){ $dcs=$cs['countsame']; }
								foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                       <td>  <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-shift-<?php echo $dsns['id_datamasterkwitansi_raw']; ?>">Edit</button>
                </td>
                                        <td><? echo $dsns['shift_raw']; ?>
                                        
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><?php  foreach($db->countSitb($sitb) as $si){ $sitt=$si['sitbcount']; } if($sitt>=1){ ?> <font color="red"> <? echo $dsns['no_sitb_raw']; ?></font><? }else{ ?> <? echo $dsns['no_sitb_raw']; ?><? } ?></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsns['id_datamasterkwitansiul_raw']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $tgl;} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><?
								
								
								echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   echo $namasupir; ?></td>
									
										<td align="center"><?php echo $nopolisi;?>	</td>
										
										<td align="center"><?php echo number_format($dsns['timbangannetto_raw']);$totaltimbanganul +=$dsns['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($dsns['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotorul=(int)$dsns['timbangannetto_raw']*(int)$dsns['hargasatuan_raw']); $totalpendapatankotorul +=$pendapatankotorul ?></td>
										<td align="center"><?php echo number_format((int)$dsns['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsns['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbmul=(int)$dsns['pks_raw']*(int)$dsns['hargapks_raw']);$totalbbmul +=$bbmul; ?></td>
										<td align="center"><font <? if($dcs>1) { ?> color='red';<? }else{ } ?> > <?php echo number_format($pplul=$dsns['pribadi_raw']); $totalpplul +=$pplul;?></font></td>
                                        <td align="center"><?php echo number_format($pendapatanbersihul=$pendapatankotorul-$bbmul-$pplul); $totalul +=$pendapatanbersihul; ?></td>
                                    </tr>
 			
 			</div>
                 
                                    
           </div>      
           
<!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-shift-<?php echo $dsns['id_datamasterkwitansi_raw']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=dataraw&p=importraw&action=" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">PKS Asal</label>
									<div class="col-sm-6">
		                          <input type="text" id="pksasal" class="form-control" name="pksasal"  value="<? echo $dsns['pksasal_raw']; ?>" readonly/>
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $dsns['id_datamasterkwitansi_raw']; ?>" readonly />
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tujuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="tujuan" class="form-control" name="tujuan" value="<? echo $dsns['tujuan_raw']; ?>" readonly/>
		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama Tongkang</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namatongkang" class="form-control" name="namatongkang" value="<? echo $dsns['namatongkang_raw']; ?>" readonly />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Sopir</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namasopir" class="form-control" name="namasopir" value="<? echo $dsns['namasopir_raw']; ?>" readonly/>
		                        </div>
								</div>
									<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Kode kendaraan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="kode_kendaraan_raw" class="form-control" name="kode_kendaraan_raw" value="<? echo $dsns['kode_kendaraan_raw']; ?>" />
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">No Polisi</label>
									<div class="col-sm-6">
									     <input type="text" id="idsitb" class="form-control" name="idsitb" value="<? echo $dsns['idsitb_raw']; ?>" hidden/>
									    <input type="text" id="tgl_real" class="form-control" name="tgl_real" value="<? echo $dsns['tanggal_raw']; ?>" hidden/>
		                        	<input type="text" id="nopolisi" class="form-control" name="nopolisi" value="<? echo $dsns['nopolisi_raw']; ?>" readonly/>
		                        </div>
								</div>
								<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Pinjaman</label>
									<div class="col-sm-6">
		                        <select id="pinjaman" required class="form-control input-sm  validate[required]" name="pinjaman" style="width:100%;">
                                                    <option value="0"></option>
                                                    <?php foreach($db->tampilpinjaman() as $p) { ?>
                                                            <option value="<?php echo $p['id_pinjaman']; ?>" <? if($p['nopolisi']==$dsns['nopolisi_raw']){ ?>  selected <? } ?> >
                                                            <?php echo $p['nopolisi']; ?> - <?php echo number_format($p['pinjaman']); ?> - <?php echo $p['keterangan']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        </div>
								</div>

              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="UPDATE_DATAPINJAMAN" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		 
      
      
                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo  number_format($totaltimbanganul); ?></th>
                  <th >&nbsp;</th>
                  <th ><? echo  number_format($totalpendapatankotorul); ?> </th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbmul); ?></th>
                  <th ><strong><? echo number_format($totalpplul); ?></strong></th>
                  <th ><strong><? echo number_format($totalul); ?></strong></th>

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
    //=================================  =================================
	}if($_GET['action'] == 'detailraw') { 
	$idsitb=$_GET['id'];
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    ?>    <!-- Main content -->

        
       <div class="card">
              <div class="card-header">
                <h3 class="card-title">Summary</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
				  <form id="prosesfilter" action="index.php?f=dataraw&p=importraw&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				
                 
 
		<input type="text" class="form-control"  name="idsitb" id="idsitb"  value="<? echo $idsitb; ?>" hidden >
				  

						<button type="submit" class="btn btn-primary" name="EDITRAW" id="EDITRAW">EDIT</button>
				  </form>
</br>
            <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Timbangan Netto</th>
                        <th>Pendapatan Kotor</th>
                        <th>Total BBM</th>
                        <th>Total Pinjaman</th>
                        <th>Pendapatan Bersih</th>
                        </tr>
                    
                    </thead>
                <tbody>
                    <?  foreach($db->tampilSammdetail($idsitb) as $s){ ?>
                    <tr>
                    <td><? echo $s['shift_raw']; ?></td>
                    <td><? echo number_format($s['totaltimbangan']);$sumtimbangan +=$s['totaltimbangan']; ?></td>
                    <td><? echo number_format($s['totalpendapatankotor']); $sumkotor +=$s['totalpendapatankotor']; ?></td>
                    <td><? echo number_format($s['totalbbm']); $sumbbm +=$s['totalbbm']; ?></td>
                    <td><? echo number_format($s['totalpribadi']); $sumpribadi +=$s['totalpribadi']; ?></td>
                    <td><? echo number_format($pendapatanbersih=$s['totalpendapatankotor']-$s['totalbbm']-$s['totalpribadi']); $sumbersih +=$pendapatanbersih; ?></td>
                    </tr>
                    <? } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>TOTAL</th> 
                            <th><? echo number_format($sumtimbangan); ?></th>
                            <th><? echo number_format($sumkotor); ?></th>
                            <th><? echo number_format($sumbbm); ?></th>
                             <th><? echo number_format($sumpribadi); ?></th>
                              <th><? echo number_format($sumbersih); ?></th>
                        </tr>
                    </tfoot>
                </table>                
  
 			
 			</div>     
        </div>
 
  
  
  
  <!-- Unit HINO -->
  
<div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit HINO</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                  
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    $i=1;
                            foreach($db->tampilMasterKwitansihdetail($idsitb) as $tmkh){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$tmkh['pksasal_raw'];
                                $tujuan=$tmkh['tujuan_raw'];
                                $namatongkang=$tmkh['namatongkang_raw'];
                                $namasupir=$tmkh['namasopir_raw'];
                                $nopolisi=$tmkh['nopolisi_raw'];
                                $sitb=$tmkh['idsitb_raw'];
                                $tgl=$tmkh['tanggal_raw'];
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                      
                                        <td><? echo $tmkh['shift_raw']; ?>
                                       
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"> <? echo $tmkh['no_sitb_raw']; ?></td>
					<td align="left"><? echo $tmkh['tanggal_raw']; ?></td>
					<td><?php echo $tmkh['periodekerja_raw']; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   foreach($db->countSupirH($namasupir) as $sup){ $supir=$sup['supir']; } if($supir>=1){  echo $namasupir;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=formAddSopir&u=<? echo $namasupir; ?>&m=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger" ><? echo $namasupir; ?></button></a><? } ?></td>
									
										<td align="center"><? echo $nopolisi; ?></td>
										
										<td align="center"><?php echo number_format($tmkh['timbangannetto_raw']);$totaltimbanganh +=$tmkh['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($tmkh['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotorh=(int)$tmkh['timbangannetto_raw']*(int)$tmkh['hargasatuan_raw']); $totalpendapatankotorh +=$pendapatankotorh;?></td>
										<td align="center"><?php echo number_format((int)$tmkh['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$tmkh['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbmh=(int)$tmkh['pks_raw']*(int)$tmkh['hargapks_raw']); $totalbbmh +=$bbmh; ?></td>
										<td align="center"><?php echo number_format($pplh=$tmkh['pribadi_raw']); $totalpph +=$pplh;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersihh=$pendapatankotorh-$bbmh-$pplh); $totalh +=$pendapatanbersihh; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>


                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                       
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo number_format($totaltimbanganh); ?></th>
                  <th ></th>
                  <th ><? echo number_format($totalpendapatankotorh); ?></th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbmh); ?></th>
                  <th ><strong><? echo number_format($totalpph); ?></strong></th>
                  <th ><strong><? echo number_format($totalh); ?></strong></th>

                                    </tr>
                                </tfoot>       
              </table>             
            </div>
            <!-- /.box-body -->
  </div>
          <!-- /.box -->
          
  
    
<!-- Unit SM -->
<div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit SM</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                  
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    
                            foreach($db->tampilMasterKwitansismdetail($idsitb) as $dsn){
                                
                          
                                $pksasal=$dsn['pksasal_raw'];
                                $tujuan=$dsn['tujuan_raw'];
                                $namatongkang=$dsn['namatongkang_raw'];
                                $namasupir=$dsn['namasopir_raw'];
                                $nopolisi=$dsn['nopolisi_raw'];
                                $sitb=$dsn['idsitb_raw'];
                                $tgl=$dsn['tanggal_raw'];
                             
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                      
                                        <td><? echo $dsn['shift_raw']; ?>
                                       
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><? echo $dsn['no_sitb_raw']; ?></td>
					<td align="left"><? echo $dsn['tanggal_raw']; ?></td>
					<td><?php  echo $dsn['periodekerja_raw'];; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><? echo $namasupir; ?></td>
									
										<td align="center"><? echo $nopolisi; ?></td>
										
										<td align="center"><?php echo number_format($dsn['timbangannetto_raw']);$totaltimbangansm +=$dsn['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($dsn['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotor=(int)$dsn['timbangannetto_raw']*(int)$dsn['hargasatuan_raw']); $totalpendapatankotor +=$pendapatankotor;?></td>
										<td align="center"><?php echo number_format((int)$dsn['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsn['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbm=(int)$dsn['pks_raw']*(int)$dsn['hargapks_raw']); $totalbbm +=$bbm; ?></td>
										<td align="center"><?php echo number_format($ppl=(int)$dsn['pribadi_raw']); $totalpp +=$ppl;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersih=$pendapatankotor-$bbm-$ppl); $total +=$pendapatanbersih; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>
 
           </div>                         

                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                       
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo number_format($totaltimbangansm); ?></th>
                  <th ></th>
                  <th ><? echo number_format($totalpendapatankotor); ?></th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbm); ?></th>
                  <th ><strong><? echo number_format($totalpp); ?></strong></th>
                  <th ><strong><? echo number_format($total); ?></strong></th>

                                    </tr>
                                </tfoot>       
              </table>             
            </div>
            <!-- /.box-body -->
  </div>
          <!-- /.box -->
          
          
  <!-- 1,2,NS -->
  <div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Data Master Kwitansi Unit Shift</strong></h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">

                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                   
                                    <th width="11%">Unit</th>
                                        <th width="11%">No</th>
                                        <th width="11%">SITB</th>
                                        <th width="14%">Tanggal</th>
                                    <th width="16%">PERIODE KERJA</th>
                  					<th width="20%">PKS ASAL</th>
                  <th>TUJUAN</th>
                  <th width="13%">NAMA TONGKANG</th>
                  <th width="13%">SOPIR</th>
                  <th width="13%">NO POLISI</th>
                  <th width="13%">TIMBANGAN NETTO</th>
                  <th width="13%">HARGA SATUAN</th>
                  <th width="13%">PENDAPATAN KOTOR</th>
                  <th width="13%">PKS</th>
                  <th width="13%">HARGA BBM</th>
                  <th width="13%">TOTAL BBM (RP)</th>
                  <th width="13%">PPL</th>
                  <th width="13%">PENDAPATAN BERSIH</th>

                                    </tr>
                                </thead>
                                <tbody>
                     <?php
                    
                            foreach($db->tampilMasterKwitansishiftdetail($idsitb) as $dsns){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$dsns['pksasal_raw'];
                                $tujuan=$dsns['tujuan_raw'];
                                $namatongkang=$dsns['namatongkang_raw'];
                                $namasupir=$dsns['namasopir_raw'];
                                $nopolisi=$dsns['nopolisi_raw'];
                                $sitb=$dsns['idsitb_raw'];
                                $tgl=$dsns['tanggal_raw'];
                               
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                      
                                        <td><? echo $dsns['shift_raw']; ?>
                                        
                                        </td>
                 <td><?php echo $i++; ?></td>
					<td align="center"><? echo $dsns['no_sitb_raw']; ?></td>
					<td align="left"><?php echo $tgl; ?></td>
					<td><?php echo $dsns['periodekerja_raw']; ?></td>
                    <td width="11%"><?
								
								
								echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
											<td align="center"><?php   echo $namasupir; ?></td>
									
										<td align="center"><?php echo $nopolisi;?>	</td>
										
										<td align="center"><?php echo number_format($dsns['timbangannetto_raw']);$totaltimbanganul +=$dsns['timbangannetto_raw']; ?></td>
										<td align="center"><?php echo ($dsns['hargasatuan_raw']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotorul=(int)$dsns['timbangannetto_raw']*(int)$dsns['hargasatuan_raw']); $totalpendapatankotorul +=$pendapatankotorul ?></td>
										<td align="center"><?php echo number_format((int)$dsns['pks_raw']); ?></td>
										<td align="center"><?php echo number_format((int)$dsns['hargapks_raw']); ?></td>
										<td align="center"><?php echo number_format($bbmul=(int)$dsns['pks_raw']*(int)$dsns['hargapks_raw']);$totalbbmul +=$bbmul; ?></td>
										<td align="center"> <?php echo number_format($pplul=$dsns['pribadi_raw']); $totalpplul +=$pplul;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersihul=$pendapatankotorul-$bbmul-$pplul); $totalul +=$pendapatanbersihul; ?></td>
                                    </tr>
 			
 			</div>
                 
                                    
           </div>      
 
      
                         <? } ?>
                                </tbody>
	<tfoot>
                                    <tr>
                                      
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
                                        <th>&nbsp;</th>
<th>&nbsp;</th>
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th ><? echo  number_format($totaltimbanganul); ?></th>
                  <th >&nbsp;</th>
                  <th ><? echo  number_format($totalpendapatankotorul); ?> </th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th ><? echo number_format($totalbbmul); ?></th>
                  <th ><strong><? echo number_format($totalpplul); ?></strong></th>
                  <th ><strong><? echo number_format($totalul); ?></strong></th>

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

<?		}if(isset($_POST['UPDATE_DATA'])) {
			
			$id = $_POST['id'];
			$pksasal = $_POST['pksasal'];
			$tujuan = $_POST['tujuan'];
			$namatongkang = $_POST['namatongkang'];
		$namasopir = $_POST['namasopir'];
			$nopolisi = $_POST['nopolisi'];
				$idkendaraan = $_POST['idkendaraan'];
			$unit = $_POST['unit'];
			$pendapatankotor = $_POST['pendapatankotor'];
			$pksraw = $_POST['pksraw'];
			$hargapks = $_POST['hargapks'];
			foreach($db->bbm() as $bb){ $harga_bbm=$bb['harga_bbm']; }
            $bbmh=$harga_bbm;
            if($unit=='H'){
                $harga=$bbmh;
            }else{
                $harga=$hargapks;
            }
            $grandtotalbbm=$pksraw*$harga;
            
				$data = array(
				
					':id'=>$id , 
					':pksasal'=>$pksasal, 
					':tujuan'=>$tujuan,
					':namatongkang'=>$namatongkang, 
					':namasopir'=>$namasopir,
					':nopolisi'=>$nopolisi,
					':idkendaraan'=>$idkendaraan,
					':unit'=>$unit,
					':harga'=>$harga,
					':grandtotalbbm'=>$grandtotalbbm,
					':pksraw'=>$pksarw
				
					);
                     $save = $db->updateData($data);
				?>        
                                   
	<script>alert('Your data has been update.');</script>
	<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>
	
	
	<?		}if(isset($_POST['UPDATE_DATA_HINO'])) {
			
			$id = $_POST['id'];
			$pksasal = $_POST['pksasal'];
			$tujuan = $_POST['tujuan'];
			$namatongkang = $_POST['namatongkang'];
		$namasopir = $_POST['namasopir'];
			$nopolisi = $_POST['nopolisi'];
				$idkendaraan = $_POST['idkendaraan'];
			$unit = $_POST['unit'];

			
				$data = array(
				
					':id'=>$id , 
					':pksasal'=>$pksasal, 
					':tujuan'=>$tujuan,
					':namatongkang'=>$namatongkang, 
					':namasopir'=>$namasopir,
					':nopolisi'=>$nopolisi,
					':idkendaraan'=>$idkendaraan,
					':unit'=>$unit
					
					);
                     $save = $db->updateDataHino($data);
				?>        
                     <script>alert('Your data has been update.');</script>              
	
	<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>
	<?		}if(isset($_POST['UPDATE_DATA_SM'])) {
			
			$id = $_POST['id'];
			$pksasal = $_POST['pksasal'];
			$tujuan = $_POST['tujuan'];
			$namatongkang = $_POST['namatongkang'];
		$namasopir = $_POST['namasopir'];
			$nopolisi = $_POST['nopolisi'];
				$idkendaraan = $_POST['idkendaraan'];
			$unit = $_POST['unit'];
			$pendapatankotor = $_POST['pendapatankotor'];
			$pksraw = $_POST['pksraw'];
			$hargapks = $_POST['hargapks'];
		$hargasatuan = $_POST['hargasatuan'];
			foreach($db->bbm() as $bb){ $harga_bbm=$bb['harga_bbm']; }
            $bbmh=$harga_bbm;
            if($unit=='H'){
                $harga=$bbmh;
            }else{
                $harga=$hargapks;
            }
            $grandtotalbbm=$pksraw*$harga;
            
				$data = array(
				
					':id'=>$id , 
					':pksasal'=>$pksasal, 
					':tujuan'=>$tujuan,
					':namatongkang'=>$namatongkang, 
					':namasopir'=>$namasopir,
					':nopolisi'=>$nopolisi,
					':idkendaraan'=>$idkendaraan,
					':unit'=>$unit,
					':harga'=>$harga,
					':grandtotalbbm'=>$grandtotalbbm,
					':hargasatuan'=>$hargasatuan
					);
                     $save = $db->updateDataSM($data);
				?>        
                        <script>alert('Your data has been update.');</script>           
	
	<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>
	
	<?		}if(isset($_POST['UPDATE_DATAPINJAMAN'])) {
			
			$id = $_POST['id'];
			$pinjaman = $_POST['pinjaman'];	
			$idsitb = $_POST['idsitb'];
			$tgl_real = $_POST['tgl_real'];
			foreach($db->pilihPinjaman($pinjaman) as $un){ $nominal=$un['pinjaman'];  }

				$data = array(
					':id'=>$id , 
					':idsitb'=>$idsitb , 
					':idpinjaman'=>$pinjaman, 
					':tglreal'=>$tgl_real,
					':nominal'=>$nominal
					);
		if($pinjaman==0){ $save = $db->updatePinjamannol($data);}else{ $save = $db->updatePinjaman($data);}

				?>        
                                   
	<script>alert('Your data has been update.');</script>
	<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>
<? }if(isset($_POST['UPDATE_DATAMENGGANTUNG'])) {
			$idsitb = $_POST['idsitb'];
			$id = $_POST['id'];
			$nopolisi = $_POST['nopolisi'];

				$data = array(
				    ':idsitb'=>$idsitb , 
					':id'=>$id , 
					':nopolisi'=>$nopolisi
					);
                     $save = $db->updatePinjamanMenggantung($data);
                  
				?>        
                                   
	<script>alert('Your data has been update.');</script>
	<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>


<?} if(isset($_POST['submit'])){
		$parsial=$_POST['parsial'];
        $sitb=$_POST['sitb'];
        $pksasal=$_POST['pksasal'];
        $tongkang=$_POST['tongkang'];
        $tujuan=$_POST['tujuan'];
        $oa=(int)$_POST['oa'];
		$oaex=(int)$_POST['oaex'];
         $solar=(int)$_POST['solar'];
          $bbm=(int)$_POST['bbm'];
	 $bbmex=(int)$_POST['bbmex'];
            $bbmh=(int)$_POST['bbmhino'];

   	require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filpengiriman']['name']);
		
		move_uploaded_file($_FILES['filpengiriman']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);
		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 12) continue;	
			 $tgl=$Row[1];
			$kolomC=(int)$Row[2];
			$sopir=$Row[7];
			$nopolup=strtoupper($Row[8]);
			$pol_hilangtitik=str_replace('.', '', $nopolup);
			$pol_hilangspace=str_replace('  ', ' ', $pol_hilangtitik);
			 $nopol  = str_replace(' ', '.', $pol_hilangspace);
			$nopolisi=str_replace(' ', '', $nopol);
			 $timbangannetto=(int)$Row[11];
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));
			
			
	
			
			foreach($db->countUnitsm($nopolisi) as $un){ if($un['unitsm']==1){ $unitsm="SM"; }else{ $unitsm=""; } }
			foreach($db->countUnitsmu6($nopolisi) as $un6){ if($un6['unitsmu6']==1){ $unitsmu6="SM U6"; }else{ $unitsmu6=""; } }
			foreach($db->countUnita($nopolisi) as $una){ if($una['unita']==1){ $unita="1, 2, NS"; }else{ $unita=""; } }
			foreach($db->countUnitb($nopolisi) as $unb){ if($unb['unitb']==1){ $unitb="3"; }else{ $unitb=""; } }
			foreach($db->countUnith($nopolisi) as $unh){ if($unh['unith']==1){ $unith="H"; }else{ $unith=""; } }
			
			$shift=$unitsm.$unitsmu6.$unita.$unitb.$unith; 
			if($tanggal=="1970-01-01"){
			    
			}else{
	
	
	if($shift=='H'){
	    foreach($db->aliasH($sopir) as $al){ $namaalias=$al['nama_alias']; $namasop=$al['nama_sopir'];  }   
	if($namaalias==1){ $namasopir=$namasop; }else{ $namasopir=$sopir; }
	}else{		    
	foreach($db->alias($sopir) as $al){ $namaalias=$al['nama_alias']; $namasop=$al['hdxnama_sopir'];  }   
	if($namaalias==1){ $namasopir=$namasop; }else{ $namasopir=$sopir; }
	
	}
        
 	    foreach($db->pilihKodehdx($nopolisi) as $ph){ $kodekendaraanhdx=$ph['id_kendaraan_hdx'];}
        foreach($db->pilihKodeshift($nopolisi) as $ps){  $kodekendaraanshift=$ps['id_kendaraan_ul']; }
        foreach($db->pilihKodehino($nopolisi) as $pkh){  $kodekendaraanhino=$pkh['id_kendaraan_hino']; }
    
    if($shift=='H'){
        $kodekendaraan=$kodekendaraanhino;
    }elseif($shift=='SM' or $shift=='SM U6'){ 
        $kodekendaraan=$kodekendaraanhdx;
    }elseif($shift=='1, 2, NS' or $shift=='3'){
        $kodekendaraan=$kodekendaraanshift;
    }
        
			
       if($oaex==0){
		   
			   $oareal=$oa;
	   
		   }else{
		   if($shift=='3'){
			   $oareal=$oa;
			
		   }else{
			   $oareal=$oaex;
			
		   }
	   }
				if($bbmex==$bbm){
				 $bbmreal=$bbm;
				}else{
					if($shift=='3'){
			   $bbmreal=$bbm;
		   }else{
			   $bbmreal=$bbmex;
		   }
				}

$dataExcel = array(
	':parsial'=>$parsial,
     ':sitb'=>$sitb,
  	 ':pksasal'=>$pksasal,
    ':tujuan'=>$tujuan,
 	 ':namatongkang'=>$tongkang,
 	 	 ':tanggal'=>$tanggal,
   ':namasopir'=>$namasopir,
   ':kodekendaraan'=>$kodekendaraan,
  	':nopolisi'=>$nopolisi,
   ':timbangannetto'=>$timbangannetto,
   ':oa'=>$oareal,
   ':solar'=>$solar,
   ':bbm'=>$bbmreal,
   ':bbmh'=>$bbmh,
   ':shift'=>$shift,
	':kolomC'=>$kolomC
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUpload($dataExcel);  
        
    

}}
 unlink($_FILES['filpengiriman']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>
                <?php
			
 
 }if(isset($_POST['submitpinjaman'])){
        $pks=$_POST['pks'];
        $idsitb=$_POST['idsitb'];
      

   	require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filepinjaman']['name']);
		
		move_uploaded_file($_FILES['filepinjaman']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);
		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 4) continue;	
			 $tgl=$Row[1];
			 $namasopir=$Row[2];
			 $nopol  = str_replace(' ', '.', $Row[3]);
			
			 $pinjaman=$Row[4];
			 $keterangan=$Row[6];
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));
			$nopolisi=str_replace(' ', '', $nopol);
			foreach($db->cekReal($tanggal, $nopolisi) as $aw){
			    if($aw['count']==0){
                         $tgl_real="1970-01-01";
                         
                     }else{
                          $tgl_real=$aw['tanggal_raw'];
                     }
			}
			
		
			
			if($tanggal=="1970-01-01"){
			    
			}else{
		
	
$dataPengiriman = array(
    ':pks'=>$pks,
    ':idsitb'=>$idsitb,
     ':tanggal'=>$tanggal,
  	 ':namasopir'=>$namasopir,
    ':nopolisi'=>$nopolisi,
 	 ':pinjaman'=>$pinjaman,
	':pinjamanbagi'=>$pinjamanbagi,
 	 	 ':keterangan'=>$keterangan,
 	 	 ':tgl_real'=>$tgl_real
					);
	//    hapus file xls yang udah dibaca
	    $save = $db->prosesUploadPinjaman($dataPengiriman);
       $edit=$db->prosesUploadPengiriman($dataPengiriman);
        


}}

 unlink($_FILES['filepinjaman']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
 
}if(isset($_POST['hapussemua'])){
	 
	  
    $del = $db->truncate();
    
   ?> <script>alert('Your data has been delete.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw&action';</script>
                <?php

    
  }if(isset($_POST['hapusuncategories'])){
	 
	  
    $del = $db->truncateUncategories();
    
   ?> <script>alert('Your data has been delete.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw&action';</script>
                <?php
  }if(isset($_POST['hapushino'])){
	 
	  
    $del = $db->truncateHino();
    
   ?> <script>alert('Your data has been delete.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw&action';</script>
                <?php

    
  }if(isset($_POST['import'])){
      foreach($db->tampilPeriodeawal() as $aw){
                         $awal=$aw['tanggal_raw'];
                        
                     }
                     foreach($db->tampilPeriodeakhir() as $ak){
                         $akhir=$ak['tanggal_raw'];
                         
                     }
                      
            
              
foreach($db->tampilMasterKwitansi() as $dsn){
       
	     $dataImp = array(
	         ':awal'=>$awal,
	         ':akhir'=>$akhir,
			':parsial'=>$dsn['stat_parsial'],
	         ':idsitb'=>$dsn['idsitb_raw'],
	         ':nositb'=>$dsn['no_sitb_raw'],
  	 ':pksasal'=>$dsn['pksasal_raw'],
    ':tujuan'=>$dsn['tujuan_raw'],
 	 ':namatongkang'=>$dsn['namatongkang_raw'],
 	 ':tanggal'=>$dsn['tanggal_raw'],
   ':namasopir'=>$dsn['namasopir_raw'],
   
   ':kode_kendaraan'=>$dsn['kode_kendaraan_raw'],
  	':nopolisi'=>$dsn['nopolisi_raw'],
   ':timbangannetto'=>$dsn['timbangannetto_raw'],
   ':hargasatuan'=>$dsn['hargasatuan_raw'],
 
 ':pks'=>$dsn['pks_raw'], 
    ':hargapks'=>$dsn['hargapks_raw'], 
     ':grandtotalbbm'=>$dsn['grandtotalbbm_raw'], 
      ':bbmtunai'=>$dsn['bbmtunai_raw'],
       ':pribadi'=>$dsn['pribadi_raw'], 
       ':shift'=>$dsn['shift_raw']
      
					);
        $save = $db->prosesImportUL($dataImp);       
	 }
	 
	 foreach($db->tampilSammFix() as $s){ 
                  
                   $sumtimbangan =$s['totaltimbangan'];
                     $sumkotor =$s['totalpendapatankotor'];
                    $sumbbm =$s['totalbbm'];
                    $sumpribadi =$s['totalpribadi'];
                   $pendapatanbersih=$s['totalpendapatankotor']-$s['totalbbm']-$s['totalpribadi']; 
                   $sumbersih =$pendapatanbersih; 
                    
                  } 

	 $datasumm=array(
                 ':awal'=>$awal,
	         ':akhir'=>$akhir,
	          ':idsitb'=>$dsn['idsitb_raw'],
	         ':nositb'=>$dsn['no_sitb_raw'],
  	 ':pksasal'=>$dsn['pksasal_raw'],
    ':tujuan'=>$dsn['tujuan_raw'],
 	 ':namatongkang'=>$dsn['namatongkang_raw'],
 	        ':u_sumtimbangan' =>$sumtimbangan,
               ':u_sumkotor'=> $sumkotor,
                    ':u_sumbbm' => $sumbbm   ,
                     ':u_sumpribadi'=> $sumpribadi ,
                     ':u_sumbersih' =>  $sumbersih  
                        ) ;
                 $save2 = $db->prosesImportSamm($datasumm);      
	 
    $del = $db->truncate();
    ?>
    <script>alert('Your data has been import.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw&action=';</script>
 <? }if(isset($_POST['EDITRAW'])) {
			
			$id= $_POST['idsitb'];
		foreach($db->tampilMasterKwitansiedit($id) as $dsn){

	     $dataImp = array(
    ':idsitb_raw'=>$dsn['idsitb_raw'],
	':no_sitb_raw'=>$dsn['no_sitb_raw'],
':periodekerja_raw'=>$dsn['periodekerja_raw'],
':periodekerja_awal_raw'=>$dsn['periodekerja_awal_raw'],
':periodekerja_akhir_raw'=>$dsn['periodekerja_akhir_raw'],
':pksasal_raw'=>$dsn['pksasal_raw'],
':tujuan_raw'=>$dsn['tujuan_raw'],
':namatongkang_raw'=>$dsn['namatongkang_raw'],
':tanggal_raw'=>$dsn['tanggal_raw'],
':namasopir_raw'=>$dsn['namasopir_raw'],
':kode_kendaraan_raw'=>$dsn['kode_kendaraan_raw'],
':nopolisi_raw'=>$dsn['nopolisi_raw'],
':ritase_raw'=>$dsn['ritase_raw'],
':timbangannetto_raw'=>$dsn['timbangannetto_raw'],
':hargasatuan_raw'=>$dsn['hargasatuan_raw'],
':pendapatankotor_raw'=>$dsn['pendapatankotor_raw'],
':pks_raw'=>$dsn['pks_raw'],
':hargapks_raw'=>$dsn['hargapks_raw'],
':grandtotalbbm_raw'=>$dsn['grandtotalbbm_raw'],
':bbmtunai_raw'=>$dsn['bbmtunai_raw'],
':pribadi_raw'=>$dsn['pribadi_raw'],
':pendapatanbersih_raw'=>$dsn['pendapatanbersih_raw'],
':shift_raw'=>$dsn['shift_raw'],
':pengali_raw'=>$dsn['pengali_raw']
      
					);
        $save = $db->prosesreedit($dataImp);     
			
	 }
            $delete = $db->deleteraw($id); 
		?>
			 <script>alert('Your data has been import.');</script>
				<script>document.location.href='index.php?f=dataraw&p=importraw&id=<? echo $id; ?>';</script>
 <? }if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
			$reg = $_POST['reg'];
			
                                       ?>

				<script>document.location.href='index.php?f=dataraw&p=importraw&a=<?php echo $awal; ?>&b=<?php echo $akhir; ?>';</script>
				
	<?	}elseif(isset($_POST['SAVE_KENDARAAN'])) {
			
			$namakendaraan = $_POST['namakendaraan'];
			
				$dataKendaraan= array(
					':namakendaraan'=>$namakendaraan	
					);
                     $save = $db->saveKendaraan($dataKendaraan);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=importmasterkwitansi&p=importhdx&action=';</script>				
	<?	}elseif(isset($_POST['SAVE_SOPIR'])) {
			
			$idsopir = $_POST['idsopir'];
			$nama_sopir = addslashes($_POST['nama_sopir']);
			$contact = $_POST['contact'];
			$address = $_POST['address'];
            $kendaraan = $_POST['kendaraan'];
			$createdate = date('Y-m-d H:i:s');
				$dataSopir = array(
					':idsopir'=>$idsopir , 
					':nama_sopir'=>$nama_sopir, 
					':contact'=>$contact,
					':address'=>$address, 
					':kendaraan'=>$kendaraan,
					':createdate'=>$createdate
					);
                     $save = $db->saveSopir($dataSopir);
				?>        
                                   
	<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?f=importmasterkwitansi&p=importhdx&num=';</script>p 			
<?php } ?>
<script type="text/javascript">
//    validasi form (hanya file .xls yang diijinkan)
    function validateForm()
    {
        function hasExtension(inputID, exts) {
            var fileName = document.getElementById(inputID).value;
            return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
        }
 
        if(!hasExtension('filepegawaiall', ['.xls'])){
            alert("Hanya file XLS (Excel 2003) yang diijinkan.");
            return false;
        }
    }



   function hapusduplikat(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?i=hdx&f=hdximportmasterkwitansi&p=delete',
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
	                url : 'index.php?i=hdx&f=hdximportmasterkwitansi&p=deleteitem',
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



	  function hapusini(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=dataraw&p=hapusp',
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
