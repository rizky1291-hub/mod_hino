<?php
ini_set('display_errors', 1);//Atauerror_reporting(E_ALL && ~E_NOTICE);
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
    ?>    <!-- Main content -->
<div class="card">
              <div class="card-header">
                <h3 class="card-title"><? if($upl==1){ ?>Import data pinjaman <? }else{ ?>Import data Unit Luar <? } ?> </h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body"> 
<? if($upl==1){ ?>
 
            Contoh template 
            <a href="/pages/importmasterkwitansiul/ContohUploadPinjamanUnitLuar.xlsx">DOWNLOAD </a>
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4>Pastikan file yang di upload adalah file excel.<br/>
  
 </h4></div>
 
<form name="myFormpinjaman" id="myFormpinjaman" onSubmit="return validateForm()" action="index.php?i=ul&f=importmasterkwitansiul&upl=1&p=importul" method="post" enctype="multipart/form-data">
              	
		<div class="form-group row">
         <label class="col-sm-2 col-form-label">PKS</label>       
<div class="col-sm-10">
                      <input  name="pks" type="text" class="form-control input-sm" id="pks" placeholder="OA" style="width:50%" value="<? echo $pks;?>" readonly    /> 
                     </div>
                     </div>
                	
		                        	
		   	<div class="form-group row">
         <label class="col-sm-2 col-form-label">idsitb</label>       
<div class="col-sm-10">
					  <input   name="idsitb" type="text" class="form-control " id="idsitb"  style="width:50%" value="<? echo $idsitb;?>"  readonly /> 
		</div>       	</div>                           	
		  	
		  <div class="form-group row">      
		  
    <label class="col-sm-2 col-form-label"> File</label> 
    <div class="col-sm-10">
    <input size="5" type="file" id="filepinjaman" class="form-control" name="filepinjaman" required style="width:50%"/></div></div>
   
    <input type="submit" name="submitpengiriman" class="brn btn-sm btn-success" value="Upload" /><br/>
   
</form>  
 
 
<? }else{ ?>
            Contoh template 
            <a href="/pages/importmasterkwitansiul/ContohUploadUnitLuar.xlsx">DOWNLOAD </a>
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4>Pastikan file yang di upload adalah file excel.<br/>
  
 </h4></div>
 
<form name="myForm" id="myForm" onSubmit="return validateForm()" action="index.php?i=ul&f=importmasterkwitansiul&p=importul" method="post" enctype="multipart/form-data">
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
<div class="col-sm-10">
                      <input  name="oa" type="number" class="form-control input-sm" id="oa" placeholder="OA" style="width:50%"    /> 
                     </div>
                     </div>
  	<div class="form-group row">
         <label class="col-sm-2 col-form-label">Solar</label>       
<div class="col-sm-10">
					  <input   name="solar" type="number" class="form-control " id="solar" placeholder="Solar" style="width:50%"   /> 
		</div>       	</div>                  	
		                        	
		   	<div class="form-group row">
         <label class="col-sm-2 col-form-label">Harga BBM</label>       
<div class="col-sm-10">
					  <input   name="bbm" type="number" class="form-control " id="bbm" placeholder="bbm" style="width:50%"  value="7000"  /> 
		</div>       	</div>                           	
		      <div class="form-group row">
      <label class="col-sm-2 col-form-label">Shift</label>
      <div class="col-sm-10">
      <select id="shift" required class="form-control input-sm  validate[required]" name="shift" style="width:50%">
                                                    <option value="A">3</option>
                                                    <option value="B" >1, 2, NS</option>
                                                            
		                        	</select>
		                        	</div>
		                        	</div>
		  <div class="form-group row">      
		  
    <label class="col-sm-2 col-form-label"> File</label> 
    <div class="col-sm-10">
    <input size="5" type="file" id="filpengiriman" class="form-control" name="filpengiriman" required style="width:50%"/></div></div>
   
    <input type="submit" name="submit" class="brn btn-sm btn-success" value="Upload" /><br/>
   
</form>  
<? } ?>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
<?        foreach($db->tampilPeriodeawal() as $aw){
                         $awal=$aw['tanggal'];
                         
                     }
                     foreach($db->tampilPeriodeakhir() as $ak){
                         $akhir=$ak['tanggal'];
                         
                     }  
    $periodea=date('d M', strtotime($awal));
    $periodeb=date('d M Y', strtotime($akhir)); 
    
    ?>

<div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Master Kwitansi</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form name="Form" id="Form"  action="index.php?i=ul&f=importmasterkwitansiul&p=importul&a=<? echo $a; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
                  <input type="submit" name="delete" class="brn btn-sm btn-danger" value="Delete All" />
                  <input type="submit" name="import" class="brn btn-sm btn-success" value="Import" />
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr><th width="11%"></th>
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
                    
                            foreach($db->tampilMasterKwitansi() as $dsn){
                                
                           $periodekerja="$periodea - $periodeb";
                                $pksasal=$dsn['pksasal'];
                                $tujuan=$dsn['tujuan'];
                                $namatongkang=$dsn['namatongkang'];
                                $namasupir=$dsn['namasopir'];
                                $nopolisi=$dsn['nopolisi'];
                                $sitb=$dsn['idsitb'];
                                $tgl=$dsn['tanggal'];
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi, $tgl) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                                        <td><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_datamasterkwitansiul']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a></td>
                 <td><button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-<?php echo $dsn['id_datamasterkwitansiul']; ?>"><?php echo $dsn['id_datamasterkwitansiul']; ?></button></td>
					<td align="center"><?php  foreach($db->countSitb($sitb) as $si){ $sitt=$si['sitbcount']; } if($sitt>=1){ ?> <font color="red"> <? echo $dsn['no_sitb']; ?></font><? }else{ ?> <? echo $dsn['no_sitb']; ?><? } ?></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_datamasterkwitansiul']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $dsn['tanggal'];} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><? echo $pksasal; ?></td>
                                      
                                      <td align="center"><? echo $tujuan; ?></td>
										
										<td align="center"><? echo $namatongkang; ?></td>
									
										<td align="center"><? echo $namasupir; ?></td>
									
										<td align="center"><?php   foreach($db->countNopolisi($nopolisi) as $pol){ $polisi=$pol['nopolisi']; } if($polisi==1){  echo $nopolisi;
										}else{ ?> <a href="index.php?i=ul&di=dul&f=kendaraanul&p=kendaraanul&action=&u=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger"><? echo $nopolisi; ?></button></a><? } ?></td>
										
										<td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
										<td align="center"><?php echo ($dsn['hargasatuan']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotor=$dsn['timbangannetto']*$dsn['hargasatuan']); ?></td>
										<td align="center"><?php echo number_format($dsn['pks']); ?></td>
										<td align="center"><?php echo number_format($dsn['hargapks']); ?></td>
										<td align="center"><?php echo number_format($totalbbm=$dsn['pks']*$dsn['hargapks']); ?></td>
										<td align="center"><?php echo number_format($ppl=$dsn['pribadi']); $totalpp +=$ppl;?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersih=$pendapatankotor-$totalbbm-$ppl); $total +=$pendapatanbersih; ?></td>
                                    </tr>
                                    
                             
  
 			
 			</div>
 <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-<?php echo $dsn['id_datamasterkwitansi']; ?>">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=hdximportmasterkwitansi&p=hdximport&action=" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">PKS Asal</label>
									<div class="col-sm-6">
		                          <input type="text" id="pksasal" class="form-control" name="pksasal"  value="<? echo $dsn['pksasal']; ?>" />
		                          <input type="text" id="id" class="form-control input-sm  validate[required]" name="id" value="<?php echo $dsn['id_datamasterkwitansi']; ?>" readonly  hidden="true"/>
									</div>
		                        </div>
				  <div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Tujuan</label>
									<div class="col-sm-6">
		                        	<input type="text" id="tujuan" class="form-control" name="tujuan" value="<? echo $dsn['tujuan']; ?>" />
		                        </div>
								</div>
				   
		            	<div class="form-group row">
	                              <label class="col-sm-4 col-form-label">Nama Tongkang</label>
									<div class="col-sm-6">
		                        	<input type="text" id="namatongkang" class="form-control" name="namatongkang" value="<? echo $dsn['namatongkang']; ?>" />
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
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            <th >&nbsp;</th>
                  <th >&nbsp;</th>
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
 </div>  
<!-- /.box-footer -->  
</div>

<!-- Main row --><!-- /.row (main row) -->



<?		}if(isset($_POST['UPDATE_DATA'])) {
			
			$id = $_POST['id'];
			$pksasal = $_POST['pksasal'];
			$tujuan = $_POST['tujuan'];
			$namatongkang = $_POST['namatongkang'];
		$namasopir = $_POST['namasopir'];
			$nopolisi = $_POST['nopolisi'];

				$data = array(
				
					':id'=>$id , 
					':pksasal'=>$pksasal, 
					':tujuan'=>$tujuan,
					':namatongkang'=>$namatongkang, 
					':namasopir'=>$namasopir,
					':nopolisi'=>$nopolisi
					);
                     $save = $db->updateData($data);
				?>        
                                   
	
	<script>document.location.href='index.php?i=hdx&f=hdximportmasterkwitansi&p=hdximport';</script>
<? }
//jika tombol import ditekan
if(isset($_POST['submit'])){
        $sitb=$_POST['sitb'];
        $pksasal=$_POST['pksasal'];
        $tongkang=$_POST['tongkang'];
        $tujuan=$_POST['tujuan'];
        $oa=$_POST['oa'];
         $solar=$_POST['solar'];
          $bbm=$_POST['bbm'];
        $shift=$_POST['shift'];
     
     
    
   	require('php-excel-reader/excel_reader2.php');
		require('SpreadsheetReader.php');
    //upload data excel kedalam folder uploads
		$target_dir = basename($_FILES['filpengiriman']['name']);
		
		move_uploaded_file($_FILES['filpengiriman']['tmp_name'],$target_dir);

		$Reader = new SpreadsheetReader($target_dir);
		foreach ($Reader as $Key => $Row)
		{
			// import data excel mulai baris ke-4 (karena ada header pada baris 1)
			if ($Key < 18) continue;	
			 $tgl=$Row[1];
			$namasopir=$Row[6];
			 $nopol  = str_replace(' ', '.', $Row[7]);
			 $timbangannetto=$Row[10];
			$tanggal=date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));
			$nopolisi=str_replace(' ', '', $nopol);
			if($tanggal=="1970-01-01"){
			    
			}else{
$dataExcel = array(
     ':sitb'=>$sitb,
  	 ':pksasal'=>$pksasal,
    ':tujuan'=>$tujuan,
 	 ':namatongkang'=>$tongkang,
 	 	 ':tanggal'=>$tanggal,
   ':namasopir'=>$namasopir,
  	':nopolisi'=>$nopolisi,
   ':timbangannetto'=>$timbangannetto,
   ':oa'=>$oa,
   ':solar'=>$solar,
   ':bbm'=>$bbm,
   ':shift'=>$shift
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUpload($dataExcel);  
        
    

}}
 unlink($_FILES['filpengiriman']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
				<script>document.location.href='index.php?i=ul&f=importmasterkwitansiul&p=importul&action=&upl=1&month=<? echo $month ?>&idsitb=<? $date=date('Y-m-d', strtotime($tanggal)); $year=date('Y', strtotime($date)); echo $year; echo $sitb;  ?>&pks=<? echo $pksasal; ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    
 
 }if(isset($_POST['submitpengiriman'])){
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
			if($tanggal=="1970-01-01"){
			    
			}else{
$dataPengiriman = array(
    ':pks'=>$pks,
    ':idsitb'=>$idsitb,
     ':tanggal'=>$tanggal,
  	 ':namasopir'=>$namasopir,
    ':nopolisi'=>$nopolisi,
 	 ':pinjaman'=>$pinjaman,
 	 	 ':keterangan'=>$keterangan
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUploadPengiriman($dataPengiriman);  
        
    

}}

 unlink($_FILES['filepinjaman']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
				<script>document.location.href='index.php?i=ul&f=importmasterkwitansiul&p=importul&action=&upl=1&month=<? echo $month ?>&idsitb=<? echo $idsitb;  ?>&pks=<? echo $pks; ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
 
}elseif(isset($_POST['delete'])){
	 
	  
    $del = $db->truncate();
    
   ?> <script>alert('Your data has been delete.');</script>
				<script>document.location.href='index.php?i=ul&f=importmasterkwitansiul&p=importul&action=';</script>
                <?php

    
  }if(isset($_POST['import'])){
      foreach($db->tampilPeriodeawal() as $aw){
                         $awal=$aw['tanggal'];
                         
                     }
                     foreach($db->tampilPeriodeakhir() as $ak){
                         $akhir=$ak['tanggal'];
                         
                     }
                           
foreach($db->tampilMasterKwitansi() as $dsn){
       
	     $dataImp = array(
	         ':awal'=>$awal,
	         ':akhir'=>$akhir,
	         ':idsitb'=>$dsn['idsitb'],
	         ':nositb'=>$dsn['no_sitb'],
  	 ':pksasal'=>$dsn['pksasal'],
    ':tujuan'=>$dsn['tujuan'],
 	 ':namatongkang'=>$dsn['namatongkang'],
 	 ':tanggal'=>$dsn['tanggal'],
   ':namasopir'=>$dsn['namasopir'],
  	':nopolisi'=>$dsn['nopolisi'],
   ':timbangannetto'=>$dsn['timbangannetto'],
   ':hargasatuan'=>$dsn['hargasatuan'],
 
 ':pks'=>$dsn['pks'], 
    ':hargapks'=>$dsn['hargapks'], 
     ':grandtotalbbm'=>$dsn['grandtotalbbm'], 
      ':bbmtunai'=>$dsn['bbmtunai'],
       ':pribadi'=>$dsn['pribadi'], 
       ':shift'=>$dsn['shift'], 
       
					);
        $save = $db->prosesImportUL($dataImp);       
	 }
    $del = $db->truncate();
    ?>
    <script>alert('Your data has been import.');</script>
				<script>document.location.href='index.php?i=ul&f=importmasterkwitansiul&p=importul&action=&month=<? echo date("Y-m"); ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';


 }if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
			$reg = $_POST['reg'];
			
                                       ?>

				<script>document.location.href='index.php?f=import&p=importhdx&a=<?php echo $awal; ?>&b=<?php echo $akhir; ?>';</script>
				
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

  
	 </script>
