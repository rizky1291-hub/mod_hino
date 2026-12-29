<?php

include("proses.php");
$db=new proses();
$m=$_GET['m'];

$view = $db->idMax();			
foreach($view as $d => $kode){
}
$k=$kode['id_pembayaran'];
$k++;
$ido = $k;
?>

<div id="page-wrapper">
    <?php 
    //=================================  =================================
    if($_GET['action'] == '') { 
    ?>
    <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
            
        </div>
        <!-- /.col-lg-12 -->
    </div>
   

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Data Insentif </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <a href="index.php?f=purchase&p=purchase&action=" class="btn btn-primary btn-sm">Add</a>
                  
                          <hr />
                  <hr />
                          <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover" id="dataTables-dsn">
                                <thead>
                                    <tr>
                                      <th>Id </th>
                                      <th>Nama Marketing</th>
                                      <th>Total Penjualan</th>
                                 
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDataMarketing() as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                      <td width="30%"><?php echo $dsn['id_karyawan']; ?></td>
                                      <td width="30%"><?php echo $dsn['fullname']; ?></td>
                                      <td align="center">&nbsp;</td>
                                      
                                        <td align="center">
                                            <a href="index.php?f=marketing&p=insentive&num=<?php echo $dsn['id_karyawan']; ?>&a=<? echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>&action=viewOrder" style='cursor:pointer; text-decoration:none;' class="viewOrder" title="View"><i class="glyphicon glyphicon-eye-open"></i></a>
                                         
                                            
                                          
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    
 
	<?php
        //============================ View  ============================
        }elseif($_GET['action'] == 'viewOrder') {
        ?>
        	                	<?php 
		                $id = $_GET['num'];
						$a = $_GET['a'];
						$b = $_GET['b'];
		                	$data = $db->viewDataOrderM($id);
							foreach($data as $d => $vals){
		                		
								}
		                ?>
        <div class="row">
            <div class="col-lg-12" style="margin-top: 10px;">
           
            </div>
        </div>
		<div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Pengajuan Insentif </div>
                <!-- /.panel-heading -->

							 <div class="panel-body">
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=insentive" method="POST">
                	  <div class="row">
                	    <div class="col-xs-6">
                	      <div class="form-group">
                	        <label class="col-sm-4 control-label" for="noregistrasi">Id Marketing</label>: 
                          <?php echo $vals['id_karyawan']; ?></div>
                	      <div class="form-group">
                	        <label class="col-sm-4 control-label">Name</label>
                	        : 
                            <?php echo $vals['fullname']; ?>
                	       
                	      </div>
                           <div class="form-group">
                	        <label class="col-sm-4 control-label">Periode</label>
                	        : 
                            <?php echo $vals['periode']; ?>
                	       
                	      </div>
                	      <div class="form-group"></div>
                	      
              	      </div>
                	    <!-- Batas -->
                	    <div class="col-xs-6">
                
              	      </div>
              	    </div>
                    <hr />
                    <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=customer&p=piutang" method="POST">
		                          <input type="text" id="awal" class="input-block-level validate[required]" name="awal" style="width:15%"  readonly="readonly" placeholder="Tanggal Awal"  value="<? echo $a; ?>" />        
                                  <input type="text" id="akhir" class="input-block-level validate[required]" name="akhir" style="width:15%"  readonly="readonly" placeholder="Tanggal Akhir"  value="<? echo $b;?>" />   <input type="submit" class="btn btn-primary" id="PROSESFILTER" name="PROSESFILTER" value="Proses" />
                                 <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:15%"  readonly="readonly"  value="<? echo $id; ?>"  hidden=""/>
                              
                               <!-- <a href="pages/marketing/xls.php?num=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>" target="_blank">Export Tabel Provinsi</a>
                               --></form>
                	  <hr />
                      <div style="overflow-x: scroll; width: 100%; height: 550px;">
                      <div style="width: 150%; height: 1px;">
                        <table width="100%" class="table table-bordered">
                          <thead>
                            <tr>
                              <th width="184" rowspan="2" class="text-center">Nama Pelanggan</th>
                              <th width="76" rowspan="2" class="text-center">No Faktur</th>
                              <th width="239" rowspan="2" class="text-center">Nama Barang</th>
                              <th width="26" rowspan="2"  class="text-center">Jml</th>
                              <th width="65" rowspan="2"  class="text-center">Price List</th>
                              <th width="107" rowspan="2" class="text-center">Harga Invoice</th>
                              <th width="93" rowspan="2" class="text-center">DPP</th>
                              <th colspan="2" class="text-center">Pot Perusahaan</th>
                              <th colspan="2" class="text-center">Pot Purchase</th>
                              <th colspan="2" class="text-center">Insentive Marketing</th>
                              <th width="97" rowspan="2" class="text-center">Tanggal Invoice</th>
                              <th width="99" rowspan="2" class="text-center">Tanggal Lunas</th>
                              <th width="99" rowspan="2" class="text-center">Lama Pembayaran</th>
                            </tr>
                            <tr>
                              <th width="99" class="text-center">%</th>
                              <th width="98" class="text-center">Rp</th>
                              <th width="93" class="text-center">%</th>
                              <th width="91" class="text-center">Rp</th>
                              <th width="97" class="text-center">%</th>
                              <th width="95" class="text-center">Rp</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            foreach($db->viewDataOrderDetailL($id, $a, $b) as $dsn){
								
								$grandtotal +=$dsn['harga_invoice'];
								$i++;
                            ?>
                            <tr class="odd gradeX">
                              <td><? echo $dsn['nama_customer']; ?></td>
                              <td><? echo $dsn['no_faktur']; ?></td>
                              <td>
                                <?php 
							  $idorder=$dsn['idorder_mrkt'];
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
								  ?>
                                  <?php if($ds['pot_pur'] == 0 && $ds['insentive'] ==0) { ?>
                                  <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&b=<? echo $ds['id_barang']; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ok"></i></a>
                                <?php }else{ 
											?>
                                             <i class="glyphicon glyphicon-ban-circle"></i>
                                <?php } ?>
                                  <?
							  echo $ds['nama_barang'];
							  ?>
                              <br />
                              <?
							  }
							  ?></td>
                              <td><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo $qtyorder =$ds['qty_order'];
							  ?>
                              <br />
                              <?
							  }
							  $qtyordertotal +=$qtyorder;
							  ?></td>
                              <td align="right"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format($pricelist =$ds['total']);
							  ?>
                              <br />
                              <?
							  }
							  $pricelisttotal +=$pricelist;
							  ?></td>
                              <td align="right"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format($hargainvoice =$ds['harga_invoice']);
							  ?>
                              <br />
                              <?
							  }
							  $hargainvoicetotal +=$hargainvoice;
							  ?></td>
                              <td align="right"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format($dpp =$ds['dpp']);
							  ?>
                              <br />
                              <?
							  }
							  $dpptotal +=$dpp;
							  ?></td>
                              <td align="center"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format(($perpot_per =($ds['pot_per']/$ds['total'])*100),2);
							  ?>
                              <br />
                              <?
							  }
							 
							  ?></td>
                              <td align="right"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format($potper =$ds['pot_per']);
							  ?>
                              <br />
                              <?
							  }
							  $potpertotal +=$potper;
							  ?></td>
                              <td align="center"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format(($perpot_pur =($ds['pot_pur']/$ds['total'])*100),2);
							  ?>
                                <br />
                              <?
							  }
							 
							  ?></td>
                              <td align="right"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format($potpur =$ds['pot_pur']);
							  ?>
                              <br />
                              <?
							  }
							  $potpurtotal +=$potpur;
							  ?></td>
                              <td align="center"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format(($perinsentive =($ds['insentive']/$ds['total'])*100),2);
							  ?>
                                <br />
                              <?
							  }
							 
							  ?></td>
                              <td align="right"><?php 
							 
							  foreach($db->tampilDetailPiutang($idorder) as $ds){
							  echo number_format($insentive =$ds['insentive']);
							  ?>
                              <br />
                              <?
							  }
							  $insentivetotal +=$insentive;
							  ?></td>
                              <td align="center"><? echo $date1=date('Y-m-d',strtotime($dsn['date'])); ?></td>
                              <td align="center"><?php 
							 
							  foreach($db->tampilPembayaranL($idorder) as $s){

							  }
							  echo $date2=date('Y-m-d',strtotime($s['date_bayar']));
							  ?></td>
                              <td align="center"><? 
						
							$periode= "month";
							$periode2= "day";
							$month = bulan($date1, $date2, $periode);
							$day = bulan($date1, $date2, $periode2);
							  
							  echo $day." Hari";
							  ?> </td>
                            </tr>
                            <?php } ?>
                            <tr>
                              <td align="right"><strong>Grand Total</strong></td>
                              <td align="right">&nbsp;</td>
                              <td align="right">&nbsp;</td>
                              <td align="right"><strong><? echo number_format($qtyordertotal); ?></strong></td>
                              <td align="right"><strong><? echo number_format($pricelisttotal); ?></strong></td>
                              <td align="right"><strong><? echo number_format($hargainvoicetotal); ?></strong></td>
                              <td align="right"><strong><? echo number_format($dpptotal); ?></strong></td>
                              <td align="center">&nbsp;</td>
                              <td align="right"><strong><? echo number_format($potpertotal); ?></strong></td>
                              <td align="center">&nbsp;</td>
                              <td align="right"><strong><? echo number_format($potpurtotal); ?></strong></td>
                              <td align="center">&nbsp;</td>
                              <td align="right"><strong><? echo number_format($insentivetotal); ?></strong></td>
                              <td></td>
                              <td align="center">&nbsp;</td>
                              <td align="center">&nbsp;</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
	</div>
				    </form>
                     <div class="form-actions">
                        	<input type="submit" class="btn btn-primary" onClick="popup_print()"  value="Print" />
                        </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    
        <?php 
    
		}elseif($_GET['action'] == 'confirmPembayaran') { 
    ?>
    <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
            
        </div>
        <!-- /.col-lg-12 -->
    </div>
 <?php 
		                	$id = $_GET['num'];
							
		                	// echo "aaaaaaaaaa".$_GET['num']; 
		                	$view = $db->viewDataOrderP($id);
		                	//print "<pre>".print_r($view, 1)."</pre>";
							
							
							foreach($view as $d => $vals){
		                		
								}
		                ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Confirmasi Pembayaran<?php if($vals['lunas'] == 1) {
                                                echo "<span class='label label-success'>Lunas</span>";
                                        }else{
                                                echo "<span class='label label-danger'>Not Confirm</span>";
                                        } ?></div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                                  <a href="index.php?f=customer&p=piutang&num=<? echo $vals['id_customer']; ?>&action=viewOrder" class="btn btn-primary btn-sm">Back</a>
                  
                          <hr />

                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&action=confirmPembayaran" method="POST">
	                	<div class="row">
		                	<div class="col-xs-6">
                            <div class="form-group">
                              <label class="col-sm-4 control-label" >Id Pembayaran</label>
                                  <input name="idbayar" type="text" class="input-block-level validate[required]" id="idbayar" placeholder="No Faktur" style="width:50%" value="<? echo $ido; ?>" readonly="readonly"  />
	                          </div>
	                          <div class="form-group">
                                <label class="col-sm-4 control-label" >No.Faktur</label>
                                  <input name="noorder" type="text" class="input-block-level validate[required]" id="noorder" placeholder="No Faktur" style="width:50%" value="<? echo $vals['no_faktur']; ?>" readonly="readonly"  />
	                          </div>

		                        <div class="form-group">
	                              <label class="col-sm-4 control-label">Nama Customer</label>
		                        	<input name="namamarketing" type="text" class="input-block-level validate[required]" id="namamarketing" placeholder="Cari Marketing" style="width:50%" value="<? echo $vals['nama_customer']; ?>" readonly="readonly" />
                                    <input name="idorder" type="text" class="input-block-level validate[required]" id="idorder" style="width:50%" value="<? echo $id; ?>" hidden=""/>
	                              <input name="idmarketing" type="text" class="input-block-level validate[required]" id="idmarketing" style="width:50%" readonly="readonly" placeholder="Cari Marketing" hidden="" />
		                        </div>
	                          <div class="form-group">
                                <label class="col-sm-4 control-label">Sisa Piutang</label>
	                        	  <input name="sisapiutang" type="text" class="input-block-level validate[required]" id="sisapiutang" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['saldo_piutang']; ?>" readonly="readonly" />

	                          </div>
   <div class="form-group">
                                <label class="col-sm-4 control-label">Bayar</label>
	                        	  <input name="bayar" type="text" class="input-block-level validate[required]" id="bayar" placeholder="Bayar" style="width:50%"/>

	                          </div>
		                        
		                        
                          </div>
                                <!-- Batas --> 
		                        <div class="col-xs-6">
   		                          <div class="form-group">
		                          <label class="col-sm-4 control-label">Date</label>
		                          <input type="text" id="date" class="input-block-level validate[required]" name="date" style="width:50%"  readonly="readonly" value="<?php echo date('Y-m-d H:i:s'); ?>" />
	                          </div>
   		                          
		                        </div>
                      </div>
 <?php if($vals['lunas'] == 0) {
                                               
                 ?>
<div class="form-actions">
                        	<input type="submit" class="btn btn-primary" name="PROSES_BAYAR" value="Proses" />
                  </form>
                  <a name="<?php echo $id; ?>" title="Blocked" class="blocked" id='<?php echo $id; ?>' style='cursor:pointer; text-decoration:none;' onClick='updateLunas(this.id)'>  <input type="submit" class="btn btn-primary" value="Lunas"  /></a>  
</div>
                  <?          
                            
	                                        }else{
                                                
                                        } ?>    			    
          </div>
               
                <!-- /.panel-body -->
      </div>
            
            <!-- /.panel -->
  </div>
        <!-- /.col-lg-12 -->
</div>
    <!-- /.row -->
        <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Data Pembayaran</div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <hr />
                          <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover" id="dataTables-dsn">
                                <thead>
                                    <tr>
                                      <th>Id </th>
                                      <th>Tanggal Bayar</th>
                                      <th>Total Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilPembayaran($id) as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                      <td width="30%"><?php echo $dsn['id_pembayaran']; ?></td>
                                      <td width="30%"><?php echo $dsn['date_bayar']; ?></td>
                                      <td align="center"><?php echo "Rp. ".number_format($dsn['bayar']); ?></td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                            </table>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
            <?php 
    
		}elseif($_GET['action'] == 'confirmPot') { 
    ?>
    <div class="row">
        <div class="col-lg-12" style="margin-top: 10px;">
          
        </div>
        <!-- /.col-lg-12 -->
    </div>
 <?php 
		                	$id = $_GET['num'];
							$b = $_GET['b'];
		                	// echo "aaaaaaaaaa".$_GET['num']; 
		                	$view = $db->viewDataOrder($id, $b);
		                	//print "<pre>".print_r($view, 1)."</pre>";
							
							
							foreach($view as $d => $vals){
		                		
								}
		                ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Confirmasi Potongan</div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&num=<? echo $vals['id_marketing']; ?>&action=viewOrder" method="POST">
	                	<div class="row">
		                	<div class="col-xs-6">
		                	  <div class="form-group">
                                <label class="col-sm-4 control-label" >No.Faktur</label>
                                  <input name="noorder" type="text" class="input-block-level validate[required]" id="noorder" placeholder="No Faktur" style="width:50%" value="<? echo $vals['no_faktur']; ?>" readonly="readonly"  />
                                <input name="idorder" type="text" class="input-block-level validate[required]" id="idorder" placeholder="No Faktur" style="width:50%" value="<? echo $vals['idorder_mrkt']; ?>" readonly="readonly"  hidden="" />
		                	  </div>

	                          <div class="form-group">
	                              <label class="col-sm-4 control-label">Name Marketing</label>
		                        	<input name="namamarketing" type="text" class="input-block-level validate[required]" id="namamarketing" placeholder="Cari Marketing" style="width:50%" value="<? echo $vals['fullname']; ?>" readonly="readonly" />
	                            <input name="idmarketing" type="text" class="input-block-level validate[required]" id="idmarketing" placeholder="Cari Marketing" style="width:50%" value="<? echo $vals['id_karyawan']; ?>" readonly="readonly" hidden="" />
	                          </div>
                              <div class="form-group">
                                <label class="col-sm-4 control-label">Company</label>
	                        	  <input name="namacustomer" type="text" class="input-block-level validate[required]" id="namacustomer" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['nama_customer']; ?>" readonly="readonly" />

	                          </div>
                              <div class="form-group">
                                <label class="col-sm-4 control-label">Nama Barang</label>
	                        	  <input name="namabarang" type="text" class="input-block-level validate[required]" id="namabarang" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['nama_barang']; ?>" readonly="readonly" />

                                <input name="idbarang" type="text" class="input-block-level validate[required]" id="idbarang" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['id_barang']; ?>" readonly="readonly" />
                              </div>
                                               
 <div class="form-group">
                  <label class="col-sm-4 control-label">Pot Purchase</label>
	                        	  <input name="potpurchase" type="text" class="input-block-level validate[required]" id="potpurchase" placeholder="Pot Purchase" style="width:50%"/>

	                          </div>
                               <div class="form-group">
                  <label class="col-sm-4 control-label">Insentive</label>
	                        	  <input name="insentive" type="text" class="input-block-level validate[required]" id="insentive" placeholder="Insentive" style="width:50%"/>

	                          </div>
   
		                        
		                        
                          </div>
                                <!-- Batas --> 
		                        <div class="col-xs-6">
   		                         
   		                          
		                        </div>
                      </div>
<div class="form-actions">
                        	<input type="submit" class="btn btn-primary" name="SAVE_POTONGAN" value="Save" />
                      </div>
                            
                            
				    </form>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
<?	
	
	//=========================  ================================
		}if(isset($_POST['SAVE_POTONGAN'])) {
			
			$idorder = $_POST['idorder'];
			$potpurchase=$_POST['potpurchase'];
			$insentive=$_POST['insentive'];
			$idmarketing=$_POST['idmarketing'];
			$idbarang=$_POST['idbarang'];
			
				$dataPotongan = array(
				
					':idorder'=>$idorder, 
					':potpurchase'=>$potpurchase, 
					':insentive'=>$insentive,
					':idbarang'=>$idbarang
					
					);
                     $edit = $db->savePotongan($dataPotongan);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=marketing&p=penjualan&num=<? echo $idmarketing; ?>&action=viewOrder';</script><?php 
			
                
                //=========================  ================================
				}elseif(isset($_POST['PROSES_BAYAR'])) {
			
			$idorder = $_POST['idorder'];
			$idbayar=$_POST['idbayar'];
			$sisapiutang=$_POST['sisapiutang'];
			$bayar=$_POST['bayar'];
			$date=date('Y-m-d H:i:s');
			$totalpiutang=$sisapiutang-$bayar;
			
				$dataBayar = array(
				
					':idorder'=>$idorder, 
					':idbayar'=>$idbayar, 
					':totalpiutang'=>$totalpiutang,
					':bayar'=>$bayar,
					':date'=>$date
					
					);
                     $save = $db->saveBayar($dataBayar);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&action=confirmPembayaran';</script><?php 
			
                
                //=========================  ================================
		
		}elseif(isset($_POST['LUNAS'])) {
			
			$idorder = $_POST['idorder'];
			
			
				$dataLunas = array(
				
					':idorder'=>$idorder
					
					
					);
                     $save = $db->updaetLunas($dataLunas);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
<script>document.location.href='index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&action=confirmPembayaran';</script><?php 
			
                
                //=========================  ================================
}elseif(isset($_POST['PROSESFILTER'])) {
	$id=$_POST['id'];
			$awal = $_POST['awal'];
			$akhir = $_POST['akhir'];
                                       ?>

				<script>document.location.href='index.php?f=marketing&p=insentive&num=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&action=viewOrder';</script><?php 
}
?>


<!-- ------------------------------------------- --><script>
jQuery(document).ready(function() {
        jQuery('#dataTables-dsn').dataTable({
        	"iDisplayLength": 10,
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });

    jQuery(document).ready(function() {
        jQuery('#dataTables-pop').dataTable({
        	"iDisplayLength": 5,
        	"aLengthMenu": [5, 10, 25, 50, 100],
        });
    });

    var arrNama = <?php echo json_encode($auto); ?>;
	  $(document).ready(function() { 
	        $("#kota").autocomplete({
	          source: arrNama
	        });
	  });


	 $('#awal').datepicker({
        showAnim: 'fold',
        showOn: 'focus', 
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        yearRange: '-5:+3',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
    });

	 $('#akhir').datepicker({
        showAnim: 'fold',
        showOn: 'focus', 
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        yearRange: '-5:+3',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
    });

	

	 window.history.forward(); 
     function noBack(){
            window.history.forward();
        }
        
        $(document).ready(function(){
            $("#form-user").validationEngine({
                promptPosition : "bottomLeft"
            });
    });

    function noBack(){
            window.history.forward();
        }
        
        $(document).ready(function(){
            $("#form-asdos").validationEngine();
    });

    function noBack(){
            window.history.forward();
        }
        
        $(document).ready(function(){
            $("#form-upload").validationEngine();
    });
	
	
	
    function updateLunas(id) {
        $( "#dialog-confirm" ).dialog({
			resizable: false,
			width:350,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=marketing&p=updateLunas',
	                data: {ID : id},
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
window.open('pages/customer/printfaktur.php?num=<? echo $id; ?>&a=<? echo $a;?>&b=<? echo $b; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>   