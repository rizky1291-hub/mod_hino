<?php

include("prosestransaksikebun.php");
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
            <h3 class="card-title">DATA TRANSAKSI KEBUN</h3> 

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
				

<form id="prosesfilter" action="index.php?f=kebun&p=transaksikebun&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
	<a href="index.php?f=kebun&p=transaksikebun&action=inputtransaksi&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-primary" >
                  Tambah
				   </button></a>

                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                   <thead>
                    <tr>
                    <th >No</th>
                    <th >Tanggal</th>
                    <th >Nama Transaksi</th>
                    <th >Keterangan</th>
                    <th >Dana Masuk</th>
                    <th >Dana Keluar</th>
                    <th>Saldo</th>
                    <th>Action</th>
                    </tr>
                    </thead>
                                <tbody>
                                  <? $tgl2 =date('Y-m-d', strtotime('-1 days', strtotime($aa)));  $tgl3 = '2025-01-01'; 
                                  foreach($db->dataTransaksiTerahir($tgl2, $tgl3) as $n){  } ?>
                     <tr class="odd gradeX">
                                <td></td>
                               
                                 <td>Data sampai <? echo $tgl2;?> </td>
                                  <td><strong>Saldo Terahir</strong></td>    
                                  <td></td>
                                      <td>Rp. <? echo number_format($n['masuk_transkasitotal']); ?></td>
                                       <td>Rp. <? echo number_format($n['keluar_transkasitotal']); ?></td>
                                 <td >
                                    
   <strong>Rp. <? echo number_format($saldo=$n['masuk_transkasitotal']-$n['keluar_transkasitotal']); ?></strong>
                                 </td>

                                    </tr>                
                                    
                                    
                                    
                           <? 
                           $no=0;
                           foreach($db->dataTransaksi($aa, $bb) as $dsn){
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                               
                                 <td><? echo $dsn['tgl_transaksi']; ?></td>
                                 
                                  <td><? echo $dsn['deskripsi_transaksi'];  ?></td>
                                  <td><? echo $dsn['keterangan_transaksi']; ?></td>
                                  <td>Rp. <? echo number_format((int)$dsn['masuk_transaksi']); $masuktotal +=(int)$dsn['masuk_transaksi'];?></td>
                                      <td>Rp. <? echo number_format((int)$dsn['keluar_transaksi']); $keluartotal +=(int)$dsn['keluar_transaksi'];?></td>
                                       <td>Rp. <? $sisa =$sisa+((int)$dsn['masuk_transaksi']-(int)$dsn['keluar_transaksi']); echo number_format($hasil=$sisa+$saldo)?></td>
                                 <td align="center">
                                    
    	<a href="index.php?f=kebun&p=transaksikebun&action=inputtransaksi&id=<? echo $dsn['id_transaksi']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>"> <button type="button" class="btn btn-success" >
                  Edit
				   </button></a>
				   
				   <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_transaksi']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" > Delete </button></a>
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
                                  <td><strong>Rp. <?php echo number_format($m=$masuktotal+$n['masuk_transkasitotal']); ?></strong></td>
                                      <td><strong>Rp. <?php echo number_format($k=$keluartotal+$n['keluar_transkasitotal']); ?></strong></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($m-$k); ?></strong></td>
                                
                                 <td></td>
                                

                                   </tr> 
                                   
                                   <? foreach($db->dataTransaksiAktual() as $l){  } ?>
                                    <tr>
                                      <td>&nbsp;</td>
                                        <td></td>
                                 <td></td>
                                     <td></td>
                                  <td></td>
                                      <td><strong>Saldo Saat Ini</strong></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($aktsaldo=$l['aktmasuk_transkasitotal']-$l['aktkeluar_transkasitotal']); ?></strong></td>
                                
                                 <td></td>
                                

                                   </tr> 
                                </tfoot>
                                
                                   
                                    
                                
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	

	<? 	
        
    }elseif($_GET['action'] == 'inputtransaksi') {
	   

			$a=date('m/d/Y', strtotime($_GET['a'] ?? ''));
	$b=date('m/d/Y', strtotime($_GET['b'] ?? ''));
	$aa=$_GET['a'] ?? '';
	$bb=$_GET['b'] ?? '';
	$id=$_GET['id'] ?? '';
    foreach($db->dataTransaksiDetail($aa, $bb, $id) as $dsn){
 }
                         
    ?>


        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">ISI DATA TRANSAKSI</h3>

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
              <form id="formdata" action="index.php?f=kebun&p=transaksikebun&action=" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="" >
                        
                          <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
                          <input type="text" class="form-control"  name="id" id="id"  value="<? echo $id; ?>" hidden >
            <div class="row">
              <div class="col-md-6">
                 
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                            
		            <div class="input-group date" id="tanggal" data-target-input="nearest">
		                
		               <input value="<?  echo $dsn['tgl_transaksi']; ?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
               
         
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Deskripsi</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="deskripsi" id="deskripsi" placeholder="Deskripsi"  value="<?  echo $dsn['deskripsi_transaksi']; ?>">
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Keterangan" ><?  echo $dsn['keterangan_transaksi']; ?></textarea>
                          </div>
                </div>
             
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Untuk</label>
                          <div class="col-sm-8">
                          
                           	<div class="select2-primary">
					    
 <select class="toko related-post form-control select2-primary"  name="untuk" >
                                 <option value="masuk" <? if($dsn['masuk_transaksi']==NULL){}else{ ?>selected <? } ?>>Dana Masuk</option>
                                 <option value="keluar" <? if($dsn['keluar_transaksi']==NULL){}else{ ?>selected <? } ?>>Dana Keluar</option>
     
                            </select>

 </div>
                          </div>
                </div>
                
		       <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nominal</label>
                          <div class="col-sm-8">
                       
                          <input type="text" class="form-control number-separator"  name="nominal1" id="nominal1" value="<? echo $dsn['keluar_transaksi']; echo $dsn['masuk_transaksi'];  ?>"  />
                           <input type="text" id="nominal" name="nominal" hidden   />
                          </div>
                </div>
           		         
          
                       		        
      
                
			  </div>
				

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>
            <? if($id==NULL){ ?>  
			  <button type="submit" class="btn btn-primary" name="PROSESSTRANSAKSI">Proses</button>
			  <? }else{ ?>
			  <button type="submit" class="btn btn-success" name="EDITTRANSAKSI">Update</button>
			  <?} ?>
			  </form>
            <!-- /.row -->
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

				<script>document.location.href='index.php?f=kebun&p=transaksikebun&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
 
 <? } if(isset($_POST['PROSESSTRANSAKSI'])) {
				$sortir = $_POST['sortir2'];
			$kendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
	
			$tanggal = $_POST['tanggal'];
			$deskripsi = $_POST['deskripsi'];
        	$keterangan = $_POST['keterangan'];
        	$untuk = $_POST['untuk'];
        	$nominal = $_POST['nominal'];

 
				$dataTransaksi = array(
				    ':tanggal'=>$tanggal,
				    ':deskripsi'=>$deskripsi,
				    ':keterangan'=>$keterangan,
				    ':untuk'=>$untuk,
				    ':nominal'=>$nominal 
				
					);
 if($untuk=='masuk'){
     $save = $db->saveTransaksiMasuk($dataTransaksi);
 }else{
     $save = $db->saveTransaksiKeluar($dataTransaksi);
 }
                      ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=kebun&p=transaksikebun&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
 
 
 <? } if(isset($_POST['EDITTRANSAKSI'])) {
				$sortir = $_POST['sortir2'];
			$kendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
	        $id=$_POST['id'];
			$tanggal = $_POST['tanggal'];
			$deskripsi = $_POST['deskripsi'];
        	$keterangan = $_POST['keterangan'];
        	$untuk = $_POST['untuk'];
        	$nominal = $_POST['nominal'];

				$dataTransaksi = array(
				    ':id'=>$id,
				    ':tanggal'=>$tanggal,
				    ':deskripsi'=>$deskripsi,
				    ':keterangan'=>$keterangan,
				    ':untuk'=>$untuk,
				    ':nominal'=>$nominal ,
				    ':sisasaldo'=>$sisasaldo 
				
					);
 if($untuk=='masuk'){
     $save = $db->updateTransaksiMasuk($dataTransaksi);
 }else{
     $save = $db->updateTransaksiKeluar($dataTransaksi);
 }
                      ?>
                      	<script>alert('Your data has been save.');</script>            
	<script>document.location.href='index.php?f=kebun&p=transaksikebun&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
 
 
 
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
			$sortir = $_POST['sortir'];
			$pks= $_POST['pks'];
			$ke = $_POST['tongkang'];
			$nokontrak = $_POST['nokontrakk'];
			$nosipb = $_POST['nosipb'];
			$volume = $_POST['volumeinv'];
			$harga = $_POST['hargainv'];
				$totbbm = $_POST['totbbm'];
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
	 <script src="https://cdn.jsdelivr.net/gh/amiryxe/easy-number-separator/easy-number-separator.js"></script>	
<script>
    easyNumberSeparator({
      selector: '.number-separator',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#nominal',
    })
  </script>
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
	                url : 'index.php?f=kebun&p=delete',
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
