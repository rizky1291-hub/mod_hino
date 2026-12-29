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
				

<form id="prosesfilter" action="index.php?i=hdx&f=laporankeuangan&p=laporankeuangan&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
				   
 <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                            <th >No</th>     
                    <th >Tanggal</th>
                     
                    <th >Nama</th>
                   
                    <th >Dana Keluar</th>
					<th >Dana topup</th>
                  <th >Sisa</th>
                 
                                    </tr>
                                </thead>
                                <tbody>
                                    
                               <? $tgl2 =date('Y-m-d', strtotime('-1 days', strtotime($aa)));  $tgl3 = '2024-01-01'; 
                                  foreach($db->dataTransaksiTerahir($tgl2, $tgl3) as $n){ 
                                   if($n['nominalpengeluaran_operasional_aktual']=='0'){ 
                                       $pengeluaran=$n['nominalpengeluaran_operasional']; 
                                   }else{ 
                                       $pengeluaran=$n['nominalpengeluaran_operasional']; } 
                                  $totpengeluaran +=$pengeluaran; 
                                  $totmasuk +=$n['nominalmasuk_operasional'];
                                  } ?>      
                                    
                                  <tr class="odd gradeX">
                                <td></td>
                                 <td>Data sampai <? echo $tgl2;?> </td>
                                  <td><strong>Saldo Terahir</strong></td>    
                                  
                                      <td>Rp. <? echo number_format($totpengeluaran); ?></td>
                                       <td>Rp. <? echo number_format($totmasuk); ?></td>
                                 <td > <strong>Rp. <? echo number_format($saldo=$totmasuk-$totpengeluaran); ?></strong>
                                 </td>

                                    </tr>            
                                    
                                    
                           <? 
                           $no=1;
                           foreach($db->dataTransaksiOperasional($aa,$bb) as $dsn){
                            ?>         
                                    <tr class="odd gradeX">
                              <td><? echo $no++; ?></td>
                                 <td><? echo $dsn['tglpengeluaran_operasional']; ?></td>
                                  <td><? echo $dsn['biaya_untuk']; echo " "; echo $dsn['nama_operasional']; ?></td>
                                        
                                        <td>Rp. <? if($dsn['nominalpengeluaran_operasional_aktual']=='0'){ echo number_format($nominalpeng=$dsn['nominalpengeluaran_operasional']); }else{ echo number_format($nominalpeng=$dsn['nominalpengeluaran_operasional']); } $nn +=$nominalpeng; ?></td>    
					<td align="left">Rp. <?  echo number_format($dsn['nominalmasuk_operasional']); $nominalmasuk +=$dsn['nominalmasuk_operasional']; ?> </td>
    
                                 <td >Rp. <? $sisa =$sisa+($dsn['nominalmasuk_operasional']-$nominalpeng); echo number_format($hasil =$sisa+$saldo); ?></td>
                                
   </tr>
                   
                                 
                            <?php  
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                     
                                       <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                  <td>&nbsp;<strong></td>
                                 
                                     
                                 <td align="left"><strong>Rp. <?php echo number_format($nn); ?></strong></td>
                                
                                
                                <td align="left"><strong>Rp. <?php echo number_format($nominalmasuk); ?></strong></td>
 <td></td>
                                      
                                   </tr> 
                                   
                                    <tr>
                                 <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                  <td></td>
                                 
                                      <td><strong>Sisa Saldo</strong></td>
                                      
                                 <td align="left"><strong>Rp. <? echo number_format(($jum=$nominalmasuk+$totmasuk)-($nn+$totpengeluaran)); ?></strong></td>
                                <td align="left"></td>

                                   </tr> 
                                          <tr>
                                 <td>&nbsp;</td>
                                  <td></td>
                                  <td></td>
                                      <td><strong>Sisa Aktual</strong></td>
                                    
                                 <td align="left">
                                      <?
 foreach($db->danaoperasional() as $d){ }
 ?>
                                  <strong><? if($d[nominal_danaoperasional]==$jum){ ?> <button type="submit" class="btn btn-danger" name="" id="">Rp. <?php echo number_format($d[nominal_danaoperasional]); ?></button><? }else{ 
                                  ?> <button type="submit" class="btn btn-success" name="" id="">Rp. <?php echo number_format($d[nominal_danaoperasional]); ?></button><?
                                  } ?> </strong></td>
                                <td align="left"></td>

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

				<script>document.location.href='index.php?f=laporankeuangan&p=laporankeuangan&action=&num=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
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