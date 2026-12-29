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
require "excel_reader.php";
?>

  <?php 
    //=================================  =================================
    if($_GET['action'] == '') { 
		$month=$_GET['month'];
	$upl=$_GET['upl'];
    ?>    <!-- Main content -->
<div class="card">
              <div class="card-header">
                <h3 class="card-title">Import data HINO</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body"> 
            Contoh template 
            <a href="/files/Template Kwitansi Pembayaran CPO.xls">DOWNLOAD </a>
  <div class="alert alert-info alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><h4>Pastikan Extensi File Excel yang digunakan excel 2003 (.xls)<br/>
  
 </h4></div>
 
<form name="myForm" id="myForm" onSubmit="return validateForm()" action="index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import" method="post" enctype="multipart/form-data">
     <div class="form-group row">
    <label class="col-sm-2 col-form-label">No SITB</label> 
     <div class="col-sm-10">
    <input size="5" type="number" id="sitb" class="form-control" name="sitb"  required />
    </div>
       </div>
      <div class="form-group row">
      <label class="col-sm-2 col-form-label">Tongkang</label>
      <div class="col-sm-10">
      <select id="tongkang" required class="form-control input-sm  validate[required]" name="tongkang" style="width:50%">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->tongkang() as $tongkang) { ?>
                                                            <option value="<?php echo $tongkang['nama_tongkang']; ?>"  >
                                                            <?php echo $tongkang['nama_tongkang']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div>
		                        	</div>
     <div class="form-group row">
       <label class="col-sm-2 col-form-label">Tujuan</label>
        <div class="col-sm-10">
       <select id="tujuan" required class="form-control input-sm  validate[required]" name="tujuan" style="width:50%">
                                                    <option value="">--Select--</option>
                                                    <?php foreach($db->tujuan() as $tujuan) { ?>
                                                            <option value="<?php echo $tujuan['nama_tujuan']; ?>"  >
                                                            <?php echo $tujuan['nama_tujuan']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div></div>
	<div class="form-group row">	                        	
    <label class="col-sm-2 col-form-label">file</label> 
    <div class="col-sm-10">
    <input size="5" type="file" id="filepegawaiall" class="form-control" name="filepegawaiall" required />
   </div>
   </div>
    <input type="submit" name="submit" class="brn btn-sm btn-success" value="Upload" /><br/>
   
</form>   
<?php if($upl=='1'){  ?>
 <div class="box-body">
  <div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>      
 
 <?php }else{ } ?>  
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
<form name="Form" id="Form"  action="index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&a=<? echo $a; ?>&b=<? echo $akhir; ?>" method="post" enctype="multipart/form-data">
                  <input type="submit" name="delete" class="brn btn-sm btn-danger" value="Delete All" />
                  <input type="submit" name="import" class="brn btn-sm btn-success" value="Import" />
                  </form>
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th width="11%">No</th>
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
                               foreach($db->countDuplicate($periodekerja,$namasupir,$nopolisi) as $dup){ $duplicate=$dup['duplicate']; } 
                            ?>              
                            
                            
                            
                            
                                    <tr class="odd gradeX">
                                        <td><button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-<?php echo $dsn['id_datamasterkwitansi']; ?>"><?php echo $dsn['id_datamasterkwitansi']; ?></button></td>
					<td align="left"><?php if($duplicate>=1){ ?><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_datamasterkwitansi']; ?>' class="delete" title="Delete" onClick='hapusduplikat(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus Data Duplikat
                </button></a><? }else{ echo $dsn['tanggal'];} ?></td>
					<td><?php echo $periodea; ?> - <?php echo $periodeb; ?></td>
                    <td width="11%"><?php   foreach($db->countPksasal($pksasal) as $pas){ $pksas=$pas['pksasal']; } if($pksas==1){  echo $pksasal;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=pks&p=pks&action=formAddPks&u=<? echo $pksasal; ?>"><button type="button" class="btn btn-danger" ><? echo $pksasal; ?></button></a><? } ?></td>
                                      
                                      <td align="center"><?php   foreach($db->countTujuan($tujuan) as $tuj){ $tuju=$tuj['tujuan']; } if($tuju==1){  echo $tujuan;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=tujuan&p=tujuan&action=formAddtujuan&u=<? echo $tujuan; ?>"><button type="button" class="btn btn-danger" ><? echo $tujuan; ?></button></a><? } ?></td>
										
										<td align="center"><?php   foreach($db->countTongkang($namatongkang) as $tong){ $tongkang=$tong['tongkang']; } if($tongkang==1){  echo $namatongkang;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=tongkang&p=tongkang&action=formAddtongkang&u=<? echo $namatongkang; ?>"><button type="button" class="btn btn-danger" ><? echo $namatongkang; ?></button></a><? } ?></td>
									
										<td align="center"><?php   foreach($db->countSupir($namasupir) as $sup){ $supir=$sup['supir']; } if($supir>=1){  echo $namasupir;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=sopir&p=sopir&action=formAddSopir&u=<? echo $namasupir; ?>&m=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger" ><? echo $namasupir; ?></button></a><? } ?></td>
									
										<td align="center"><?php   foreach($db->countNopolisi($nopolisi) as $pol){ $polisi=$pol['nopolisi']; } if($polisi==1){  echo $nopolisi;
										}else{ ?> <a href="index.php?i=hino&di=dhino&f=kendaraan&p=kendaraan&u=<? echo $nopolisi; ?>"><button type="button" class="btn btn-danger"><? echo $nopolisi; ?></button></a><? } ?></td>
										
										<td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
										<td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
										<td align="center"><?php echo number_format($pendapatankotor=$dsn['timbangannetto']*$dsn['hargasatuan']); ?></td>
										<td align="center"><?php echo number_format($dsn['pks']); ?></td>
										<td align="center"><?php echo number_format($dsn['hargapks']); ?></td>
										<td align="center"><?php echo number_format($totalbbm=$dsn['pks']*$dsn['hargapks']); ?></td>
                                        <td align="center"><?php echo number_format($pendapatanbersih=$pendapatankotor); $total +=$pendapatanbersih; ?></td>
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
             
         			<form id="formdatatamu" action="index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&action=" method="POST" class="form-horizontal">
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
                  					<th width="20%">&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
            
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
                  <th>&nbsp;</th>
                  <th >&nbsp;</th>
                  <th >&nbsp;</th>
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
                                   
	
	<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import';</script>
<? }
//jika tombol import ditekan
if(isset($_POST['submit'])){
        $sitb=$_POST['sitb'];
        $namatongkang1=$_POST['tongkang'];
        $tujuan1=$_POST['tujuan'];
     foreach($db->pks() as $pk){ $pksasal1=$pk['nama_pks']; }
     
     foreach($db->bbm() as $bb){ $bbm=$bb['harga_bbm']; }
    
     
    
   $target = basename($_FILES['filepegawaiall']['name']) ;
    move_uploaded_file($_FILES['filepegawaiall']['tmp_name'], $target);
    
    $data = new Spreadsheet_Excel_Reader($_FILES['filepegawaiall']['name']);
		 $baris = $data->rowcount($sheet_index=0); 
for ($i=2; $i<=$baris; $i++)
    { 
        $nositb=$sitb;
  	 $pksasal    = $pksasal1;
    $tujuan    = $tujuan1;
 	 $namatongkang  = $namatongkang1;
 	 $tanggal  = $data->val($i, 1);
   $sopir  = $data->val($i, 2);
  	$nopolisi  = $data->val($i, 3);
   $timbangannetto  = $data->val($i, 4);
   $hargasatuan = $data->val($i, 5);
    $pks  = $data->val($i, 6);
    $hargapks =$bbm;
      $bbmtunai  = $data->val($i, 7); 
       $pribadi1  = $data->val($i, 8); 
       $pribadi=preg_replace("/[^0-9]/", "",$pribadi1);
       
    foreach($db->alias($sopir) as $al){ $namaalias=$al['nama_alias']; $namasop=$al['nama_sopir'];  }   
   
	if($namaalias==1){ $namasopir=$namasop; }else{ $namasopir=$sopir; }
	if($tanggal==NULL){
	    
	}else{
	    
	if($tujuan=="CEMPAGA"){
	    $pengali=270000;
	}elseif($tujuan=="BAGENDANG"){
	    $pengali=350000;
	}
 $dataExcel = array(
     ':idsitb'=>$idsitb,
     ':nositb'=>$nositb,
  	 ':pksasal'=>$pksasal,
    ':tujuan'=>$tujuan,
 	 ':namatongkang'=>$namatongkang,
 	 	 ':tanggal'=>$tanggal,
   ':namasopir'=>$namasopir,
  	':nopolisi'=>$nopolisi,
   ':timbangannetto'=>$timbangannetto,
   ':hargasatuan'=>$hargasatuan,
    ':pks'=>$pks, 
    ':hargapks'=>$hargapks, 
      ':bbmtunai'=>$bbmtunai,
       ':pribadi'=>$pribadi,
       ':pengali'=>$pengali
					);
	//    hapus file xls yang udah dibaca
        $save = $db->prosesUpload($dataExcel);  
        
    }

}
	  unlink($_FILES['filepegawaiall']['name']);
	?>
    
                   <script>alert('Your data has been upload.');</script>
				<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&action=&upl=1&month=<? echo $month ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
    
 
}elseif(isset($_POST['delete'])){
	 
	  
    $del = $db->truncate();
    
   ?> <script>alert('Your data has been delete.');</script>
				<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&action=';</script>
                <?php

    
  }if(isset($_POST['import'])){
      foreach($db->tampilPeriodeawal() as $aw){
                         $awal=$aw['tanggal'];
                         
                     }
                     foreach($db->tampilPeriodeakhir() as $ak){
                         $akhir=$ak['tanggal'];
                         
                     }
                           

   
    

	 foreach($db->tampilMasterKwitansi() as $dsn){
	     
	     $nopolisi=$dsn['nopolisi'];
        foreach($db->aliaskendaraan($nopolisi) as $ak){ $kodekendaraan=$ak['id_kendaraan_hino'];  }  
        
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
   ':kodekendaraan'=>$kodekendaraan,
  	':nopolisi'=>$dsn['nopolisi'],
   ':timbangannetto'=>$dsn['timbangannetto'],
   ':hargasatuan'=>$dsn['hargasatuan'],
 
 ':pks'=>$dsn['pks'], 
    ':hargapks'=>$dsn['hargapks'], 
     ':grandtotalbbm'=>$dsn['grandtotalbbm'], 
      ':bbmtunai'=>$dsn['bbmtunai'],
       ':pribadi'=>$dsn['pribadi'], 
       ':pengali'=>$dsn['pengali']
       
					);
        $save = $db->prosesImport($dataImp);       
	 }
    $del = $db->truncate();
    ?>
    <script>alert('Your data has been import.');</script>
				<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&action=&month=<? echo date("Y-m"); ?>';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';


 }if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
			$reg = $_POST['reg'];
			
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=import&p=import&a=<?php echo $awal; ?>&b=<?php echo $akhir; ?>';</script>
				
	<?	}elseif(isset($_POST['SAVE_KENDARAAN'])) {
			
			$namakendaraan = $_POST['namakendaraan'];
			
				$dataKendaraan= array(
					':namakendaraan'=>$namakendaraan	
					);
                     $save = $db->saveKendaraan($dataKendaraan);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&action=';</script>				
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
	<script>document.location.href='index.php?i=hino&di=dhino&f=importmasterkwitansi&p=import&num=';</script>p 			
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
	                url : 'index.php?i=hino&di=dhino&f=importmasterkwitansi&p=delete',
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



