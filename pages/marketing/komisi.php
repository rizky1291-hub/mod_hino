<?php
 $url = isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : '';
include("proses.php");
$db=new proses();
$m=$_GET['m'];


?>


 
	<?php
        //============================ View  ============================
        if($_GET['action'] == 'komisi') {
        ?>
        	                	<?php 
		                	$id = $_GET['num'];
	$a=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['a'])));
	$b=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['b'])));
		                	$data = $db->viewDataOrderM($id);
							foreach($data as $d => $vals){
		                		
								}
		                ?>
   

    <!-- Main content -->
<section class="content">
  
<!-- Main row --><!-- /.row (main row) -->
<div class="row">
<div class="col-xs-12">
          
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Tampil Data Order</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
                       <a href="index.php?f=marketing&p=penjualan&a=<?php echo $a; ?>&b=<?php echo $b; ?>&&action=" class="btn btn-primary btn-sm">Back</a>
                        <hr/>
                        <h/>
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=komisi&num=<? echo $id; ?>" method="POST">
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
                	      <div class="form-group"></div>
                	      
              	      </div>
                	    <!-- Batas -->
                	    <div class="col-xs-6">
                
              	      </div>
              	    </div>
                    <hr />
                     <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=komisi" method="POST">
   <div class="input-group">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                  <input type="text" class="form-control pull-left"  name="sortir" id="sortir" style="width:25%" readonly="readonly" 
                  value="<? echo date('d-m-Y', strtotime($a)); ?> - <? echo date('d-m-Y', strtotime($b)); ?>" >
                                   <input type="submit" class="btn btn-primary" id="PROSESFILTER" name="PROSESFILTER" value="Proses" />
                                 <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:15%"  readonly="readonly"  value="<? echo $id; ?>"  hidden=""/>
                                 </div>
                               </form>
                	  <hr />
                      <div style="overflow-x: scroll; width: 100%; height: 550px;">
                      <div style="width: 150%; height: 1px;">
                        <table width="100%" class="table table-bordered">
                          <thead>
                            <tr>
                              <th width="190" rowspan="3" class="text-center">Nama Pelanggan</th>
                              <th width="78" rowspan="3" class="text-center">No Faktur</th>
                              <th width="247" rowspan="3" class="text-center">Nama Barang</th>
                              <th width="27" rowspan="3"  class="text-center">Jml</th>
                              <th width="67" rowspan="3"  class="text-center">Price List</th>
                              <th width="110" rowspan="3" class="text-center">Harga Invoice</th>
                              <th width="96" rowspan="3" class="text-center">DPP</th>
                              <th width="96" rowspan="3" class="text-center">PPN</th>
                              <th colspan="6" class="text-center">Potongan</th>
                              <th width="102" rowspan="3" class="text-center">Tanggal Invoice</th>
                              <th width="98" rowspan="3" class="text-center">Tanggal Lunas</th>
                              <th width="106" rowspan="3" class="text-center">Lama Pembayaran</th>
                            </tr>
                            <tr>
                              <th colspan="2" class="text-center">Pot Perusahaan</th>
                              <th colspan="2" class="text-center">Pot Purchase</th>
                              <th colspan="2" class="text-center">Insentive Marketing</th>
                            </tr>
                            <tr>
                              <th width="102" class="text-center">%</th>
                              <th width="101" class="text-center">Rp</th>
                              <th width="96" class="text-center">%</th>
                              <th width="94" class="text-center">Rp</th>
                              <th width="100" class="text-center">%</th>
                              <th width="98" class="text-center">Rp</th>
                            </tr>
                          </thead>
<tbody>
                            <?php
                            foreach($db->viewDataOrderDetailKom($id, $a, $b) as $dsn){
								 $idorder=$dsn['idorder_mrkt'];
								$grandtotal +=$dsn['harga_invoice'];
								$i++;
								
								
                                                     foreach($db->tampilDetailPiutangCountKom($idorder) as $der){
								
								}
								$count =$der['count'];
								?> 
                                 <?php 
								if($dsn['tgl_giro']=='0000-00-00'){
								 $selisih = ((abs(strtotime ($dsn['delivery_date']) - strtotime ($dsn['tgl_lunas'])))/(60*60*24));
								}else{
									$selisih = ((abs(strtotime ($dsn['delivery_date']) - strtotime ($dsn['tgl_giro'])))/(60*60*24));
								}?>
        <tr class="odd gradeX">
          <td  rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['nama_customer'];?></td>
          <td rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['no_faktur']; ?></td>
          
          <?php 
		  
							  foreach($db->tampilDetailPiutang($idorder, $a, $b) as $ds){
								  

							  ?>
          <td valign="top">
		  <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot&is=1">  <?php 
		    echo $ds['nama_barang'];  ?></a></td>
          <td align="center" valign="top"><?php if($ds['id_kemasan']=='KMSN0015'){  echo $qtyorder =$ds['qty_order']*5; $qtyordertotal +=$qtyorder; }else{ echo $qtyorder =$ds['qty_order']; $qtyordertotal +=$qtyorder; }  ?></td>
          <td align="right" valign="top"><?php  echo number_format($pricelist =$ds['total']);$pricelisttotal +=$pricelist;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($hargainvoice =$ds['harga_invoice']); $hargainvoicetotal +=$hargainvoice;?></td>
          <td align="right" valign="top"><?php  echo number_format($dpp =$ds['dpp']); $dpptotal +=$dpp;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($ppn =$ds['ppn']);$ppntotal +=$ppn; ?></td>
          <td align="right" valign="top"><?php 
							 
							
								   if($ds['total']=='0'){
									   echo $perpot_per=0;
								  }else{
								
							  echo number_format(($perpot_per =($ds['pot_per']/$ds['dpp'])*100),2);
								  }
							  ?></td>
          <td align="right" valign="top"><?php 
							 
							if($perpot_per==0){
								echo '0';
							}else{
							 echo number_format($potper =$ds['pot_per']);
							  $potpertotal +=$potper;
							}
							  ?></td>
          <td align="right" valign="top"><?php 
	
								   if($ds['total']=='0' or $ds['pot_pur']=='75000'){
									   echo '0.00';
								  }else{
							  echo number_format(($perpot_pur =($ds['pot_pur']/$ds['dpp'])*100),2);								
								  }
							  ?></td>
          <td align="right" valign="top"><?php 		
							  echo number_format($potpur =$ds['pot_pur']);
							
							  $potpurtotal +=$potpur;
							  ?></td>
          <td align="right" valign="top"><?php 
							 $insentive =$ds['insentive'];
							 if($ds['persent']=='1' ){
								echo '0'; 
							 }else{
								  if($ds['total']=='0'){
									  echo '0';
								  }else{
							  $aa=(number_format(($perpot_per),2));
							  $bb=(number_format(($perpot_pur),2));
							 $i=(50-($aa+$bb));
							 if($i==50){
								 echo "0";
							 }else{
									echo number_format(($i),2);
								 }
								  }} 
							  ?></td>
          <td align="right" valign="top"><?php  if($selisih>=91){
							  echo number_format($insentive =0);
		  }elseif($selisih>=75){
			  echo number_format($insentive =$ds['insentive']/2);
		  }else{
			  echo number_format($insentive =$ds['insentive']);
		  }
			  $insentivetotal +=$insentive;
							  ?></td>
          <td align="center" valign="top"><? echo date('d/m/Y',strtotime($dsn['delivery_date'])); ?></td>
          <td align="right" valign="top"><?php
          foreach($db->tampilPembayaranLimitLunas($idorder) as $ds){
			}
							if($dsn['lunas']=='1'){
								if($dsn['tgl_giro']=='0000-00-00'){
									echo date('d/m/Y',strtotime($dsn['tgl_lunas']));
								}else{
									echo date('d/m/Y',strtotime($dsn['tgl_giro'])); 
								}
							 
							
							}
                            ?>
                           </td>
          <td align="right" valign="top"><?php echo $selisih;?> Hari</td>
          
          </tr>
        <?php } } ?>
        <tr>
          <td colspan="3" align="right" valign="top"><strong>Grand Total</strong></td>
          <td align="center" valign="top"><strong><? echo number_format($qtyordertotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($pricelisttotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($hargainvoicetotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($dpptotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($ppntotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top"><strong><? echo number_format($potpertotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top"><strong><? echo number_format($potpurtotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top"><strong><? echo number_format($insentivetotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top">&nbsp;</td>
          </tr>
                          </tbody>                        </table>
                      </div>
</div>
				    </form>
                     <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" onClick="popup_print()"  value="Print" />
                        </div>            
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>

<!-- Main row --><!-- /.row (main row) -->


</section>

 
	<?php
        //============================ View  ============================
		}elseif($_GET['action'] == 'komisiKG') {
        ?>
        	                	<?php 
		                	$num = $_GET['num'];
	$a=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['a'])));
	$b=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['b'])));
		                	$data = $db->viewDataOrderM($id);
							foreach($data as $d => $vals){
		                		
								}
		                ?>
   

    <!-- Main content -->
<section class="content">
  
<!-- Main row --><!-- /.row (main row) -->
<div class="row">
<div class="col-xs-12">
          
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Tampil Data Insentif Kepala Group</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
                       <a href="index.php?f=marketing&p=penjualan&a=<?php echo $a; ?>&b=<?php echo $b; ?>&&action=" class="btn btn-primary btn-sm">Back</a>
                        <hr/>
                        <h/>
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=komisi&num=<? echo $id; ?>" method="POST">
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
                	      <div class="form-group"></div>
                	      
              	      </div>
                	    <!-- Batas -->
                	    <div class="col-xs-6">
                
              	      </div>
              	    </div>
                    <hr />
                     <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=komisi" method="POST">
   <div class="input-group">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                  <input type="text" class="form-control pull-left"  name="sortir" id="sortir" style="width:25%" readonly="readonly" 
                  value="<? echo date('d-m-Y', strtotime($a)); ?> - <? echo date('d-m-Y', strtotime($b)); ?>" >
                                   <input type="submit" class="btn btn-primary" id="PROSESFILTER" name="PROSESFILTER" value="Proses" />
                                 <input type="text" id="id" class="input-block-level validate[required]" name="id" style="width:15%"  readonly="readonly"  value="<? echo $id; ?>"  hidden=""/>
                                 </div>
                               </form>
                	  <hr />
                      <div style="overflow-x: scroll; width: 100%; height: 550px;">
                      <div style="width: 150%; height: 1px;">
                        <table width="100%" class="table table-bordered">
                          <thead>
                            <tr>
                              <th width="190" rowspan="2" class="text-center">Nama Pelanggan</th>
                              <th width="78" rowspan="2" class="text-center">No Faktur</th>
                              <th width="247" rowspan="2" class="text-center">Nama Barang</th>
                              <th width="27" rowspan="2"  class="text-center">Jml</th>
                              <th width="67" rowspan="2"  class="text-center">Price List</th>
                              <th width="110" rowspan="2" class="text-center">Harga Invoice</th>
                              <th width="96" rowspan="2" class="text-center">DPP</th>
                              <th width="96" rowspan="2" class="text-center">PPN</th>
                              <th colspan="2" class="text-center">Dasar Perhitungan</th>
                              <th colspan="2" class="text-center">Insentive</th>
                              <th width="102" rowspan="2" class="text-center">Tanggal Invoice</th>
                              <th width="98" rowspan="2" class="text-center">Tanggal Lunas</th>
                              <th width="106" rowspan="2" class="text-center">Lama Pembayaran</th>
                            </tr>
                            <tr>
                              <th width="102" class="text-center">%</th>
                              <th width="101" class="text-center">Rp</th>
                              <th width="100" class="text-center">%</th>
                              <th width="98" class="text-center">Rp</th>
                            </tr>
                          </thead>
<tbody>
 <?   foreach($db->tampilDataMarketing() as $dn){
$id= $dn['id_karyawan'];
	  ?>
                  <tr class="odd gradeX">
                                   <td colspan="15" valign="top"><b><? echo $dn['fullname']; ?></b></td>
                  </tr>
                  
                            <?php
                            foreach($db->viewDataOrderDetailKom($id, $a, $b) as $dsn){
								 $idorder=$dsn['idorder_mrkt'];
								$grandtotal +=$dsn['harga_invoice'];
								$i++;
								
								
                                                     foreach($db->tampilDetailPiutangCountKom($idorder) as $der){
								
								}
								$count =$der['count'];
								?> 
                                 <?php 
								if($dsn['tgl_giro']=='0000-00-00'){
								 $selisih = ((abs(strtotime ($dsn['delivery_date']) - strtotime ($dsn['tgl_lunas'])))/(60*60*24));
								}else{
									$selisih = ((abs(strtotime ($dsn['delivery_date']) - strtotime ($dsn['tgl_giro'])))/(60*60*24));
								}?>
                            
                  <tr class="odd gradeX">
          <td  rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['nama_customer'];?></td>
          <td rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['no_faktur']; ?></td>
          
          <?php 
		  
							  foreach($db->tampilDetailPiutang($idorder, $a, $b) as $ds){
								  

							  ?>
          <td valign="top">
		  <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot&is=1">  <?php 
		    echo $ds['nama_barang'];  ?></a></td>
          <td align="center" valign="top"><?php if($ds['id_kemasan']=='KMSN0015'){  echo $qtyorder =$ds['qty_order']*5; $qtyordertotal +=$qtyorder; }else{ echo $qtyorder =$ds['qty_order']; $qtyordertotal +=$qtyorder; }  ?></td>
          <td align="right" valign="top"><?php  echo number_format($pricelist =$ds['total']);$pricelisttotal +=$pricelist;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($hargainvoice =$ds['harga_invoice']); $hargainvoicetotal +=$hargainvoice;?></td>
          <td align="right" valign="top"><?php  echo number_format($dpp =$ds['dpp']); $dpptotal +=$dpp;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($ppn =$ds['ppn']);$ppntotal +=$ppn; ?></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top"><?php  echo number_format($dpp); ?></td>
          <td align="right" valign="top">1 <? $insentivee=($dpp/100)*1; ?></td>
          <td align="right" valign="top"><?php  if($selisih>=90){
							  echo number_format($insentive =0);
		  }elseif($selisih>=75){
			  echo number_format($insentive =$insentivee/2);
		  }else{
			  echo number_format($insentive =$insentivee);
		  }
			  $insentivetotal +=$insentive;
							  ?></td>
          <td align="center" valign="top"><? echo date('d/m/Y',strtotime($dsn['delivery_date'])); ?></td>
          <td align="right" valign="top"><?php
          foreach($db->tampilPembayaranLimitLunas($idorder) as $ds){
			}
							if($dsn['lunas']=='1'){
								if($dsn['tgl_giro']=='0000-00-00'){
									echo date('d/m/Y',strtotime($dsn['tgl_lunas']));
								}else{
									echo date('d/m/Y',strtotime($dsn['tgl_giro'])); 
								}
							 
							
							}
                            ?>
                    </td>
          <td align="right" valign="top"><?php echo $selisih;?> Hari</td>
          
          </tr>
        <?php } } ?>
         <tr>
          <td colspan="3" align="right" valign="top"><strong>Total</strong></td>
          <td align="center" valign="top"><strong><? echo number_format($qtyordertotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($pricelisttotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($hargainvoicetotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($dpptotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($ppntotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top"><strong><? echo number_format($potpertotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top"><strong><? echo number_format($insentivetotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top">&nbsp;</td>
          <td align="right" valign="top">&nbsp;</td>
          </tr>
                          </tbody> <? } ?>
                              </table>
                      </div>
</div>
				    </form>
                     <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" onClick="popup_print()"  value="Print" />
                        </div>            
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>

<!-- Main row --><!-- /.row (main row) -->


</section>

   
	<?php
        //============================ View  ============================
		}elseif($_GET['action'] == 'slippengajuan') {
        ?>        
<?	
	
	//=========================  ================================
		}if(isset($_POST['SAVE_POTONGAN'])) {
			$idmarketing=$_POST['idmarketing'];
			$a=$_POST['a'];
			$b=$_POST['b'];
			$idorder = $_POST['idorder'];
			$potpurchase=$_POST['potpurchase'];
			$insentive=$_POST['insentive'];
			$idmarketing=$_POST['idmarketing'];
			$idbarang=$_POST['idbarang'];
			$pricelist=$_POST['pricelist'];
			$pot=$_POT['pot'];
			$qtyorder=$_POST['qtyorder'];
			$hargainvoice=$_POST['hargainvoice'];
			$total=$_POST['total'];
			$dpp=$_POST['dpp'];
			$ppn=$_POST['ppn'];
			$harga=$_POST['harga'];
			$pot_per=$_POST['potperusahaan'];
			$mu=$_POST['mu'];
		
				$dataPotongan = array(
				
					':idorder'=>$idorder, 
					':potpurchase'=>$potpurchase, 
					':insentive'=>$insentive,
					':idbarang'=>$idbarang,
					':pricelist'=>$pricelist,
					':total'=>$total,
					':pot'=>$pot,
					':ppn'=>$ppn,
					':dpp'=>$dpp,
					':pot_per'=>$pot_per,
					':mu'=>$mu
					);
                     $edit = $db->savePotongan($dataPotongan);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=marketing&p=penjualan&num=<?php echo $idmarketing; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&action=viewOrder';</script><?php 
			
                
                //=========================  ================================
				}elseif(isset($_POST['PROSES_BAYAR'])) {
			
			$idorder = $_POST['idorder'];
			$idbayar=$_POST['idbayar'];
			$sisapiutang=$_POST['sisapiutang'];
			$bayar=$_POST['bayar'];
			$date=date('Y-m-d H:i:s');
			$tglbayar=$_POST['tglbayar'];
			$keterangan=$_POST['keterangan'];
			$totalpiutang=$sisapiutang-$bayar;
			$kolektor=$_POST['kolektor'];
			$reg=$_POST['reg'];
			$a = $_POST['a'];
			$b = $_POST['b'];
				$dataBayar = array(
				
					':idorder'=>$idorder, 
					':idbayar'=>$idbayar, 
					':totalpiutang'=>$totalpiutang,
					':bayar'=>$bayar,
					':date'=>$date,
					':tglbayar'=>$tglbayar,
					':keterangan'=>$keterangan,
					':kolektor'=>$kolektor
					
					);
                     $save = $db->saveBayar($dataBayar);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&reg=<?php echo $reg; ?>&action=confirmPembayaran';</script><?php 
			
                
                //=========================  ================================
		
		}elseif(isset($_POST['LUNAS'])) {
			
			$id = $_POST['idorder'];
			$reg=$_POST['reg'];
			$a = $_POST['a'];
			$b = $_POST['b'];
			
			
				$dataLunas = array(
				':tglbayar'=>$tglbayar
				
					
					
					);
                     $save = $db->updaetLunas($dataLunas);
				?>        
                                   
				<script>alert('Your data has been save.');</script>
<script>document.location.href='index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&reg=<?php echo $reg; ?>&action=confirmPembayaran';</script><?php 
			
                
                //=========================  ================================
}elseif(isset($_POST['PROSESFILTER'])) {
	$id=$_POST['id'];
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
                                       ?>

				<script>document.location.href='index.php?f=marketing&p=komisi&num=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&action=komisi';</script><?php 
}elseif(isset($_POST['PROSESFILTERM'])) {
			$reg=$_POST['reg'];
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
                                       ?>

<script>document.location.href='index.php?f=marketing&p=penjualan&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&fil=<? echo $reg; ?>&action=';</script><?php 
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



		 
	 	 $('#tglbayar').datepicker({
		maxDate: 0,
        showAnim: 'fold',
        showOn: 'focus', 
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true,
        yearRange: '-35:+1',
        onSelect: function (dateText, inst){
            this.focus(); this.blur();this.focus();
        },
        // onClose: function( selectedDate ){
        //     jQuery( '#dateTo' ).datepicker( "option", "minDate", selectedDate );
        // }
    });
 $(function () {
	$('#sortir').daterangepicker({
    "showDropdowns": true,
    "autoApply": true,
    "locale": {
        "format": "DD/MM/YYYY",
        "separator": " - ",
    },
	
});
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
        $( "#dialog-conf" ).dialog({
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
	                    $( "#dialog-conf" ).dialog( "close" );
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
window.open('pages/marketing/printpenjkom.php?num=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>   
<script type="text/javascript">
function hitung()
{
	var a= document.getElementsByName("potpurchase").item(0).value;
	var b= document.getElementsByName("pot").item(0).value;
	var c= document.getElementsByName("potperusahaan").item(0).value;
	var d= document.getElementsByName("total").item(0).value;
	if(a>0)
	{
		 var setengah= Number(d)/2;
		 var kurang=setengah-Number(c);
		 var hasil=kurang-Number(a);
		 document.getElementsByName("insentive").item(0).value=hasil;
	}
}

function hitungTot()
{
	var a= document.getElementsByName("qtyorder").item(0).value;
	var b= document.getElementsByName("pricelist").item(0).value;
	if(a>0)
	{
		 var hasil=Number(a)*Number(b);
		 document.getElementsByName("total").item(0).value=hasil;
	}
}

function hitungPot()
{
	var a= document.getElementsByName("total").item(0).value;
	var b= document.getElementsByName("hargainvoice").item(0).value;
	var c= document.getElementsByName("harga").item(0).value;
	var d= document.getElementsByName("pricelist").item(0).value;
	
	if(c>d){
	var hasil=0;
		 document.getElementsByName("potperusahaan").item(0).value=hasil;
	}
	else
	{

		 var hasil=Number(a)-Number(b);
		 document.getElementsByName("potperusahaan").item(0).value=hasil;
	}
}
function hitungDP()
{
	var a= document.getElementsByName("total").item(0).value;
	var b= document.getElementsByName("pricelist").item(0).value;
	
	if(a>0){
		 var dpp=Number(a)/1.1;
		 var ppn=dpp*0.1;
		 var dppfix=dpp.toFixed();
		  var ppnfix=ppn.toFixed();
		 document.getElementsByName("dpp").item(0).value=dppfix;
		 document.getElementsByName("ppn").item(0).value=ppnfix;
	}
}
function hitungMU()
{
	var a= document.getElementsByName("harga").item(0).value;
	var b= document.getElementsByName("pricelist").item(0).value;
	
	if(a>b){
		 var mu=Number(a)-Number(b);
		 var plus=mu/1.1;
		  var plusfix=plus.toFixed();
		 document.getElementsByName("mu").item(0).value=plusfix;
	}else{
		var mu=0;
		 document.getElementsByName("mu").item(0).value=mu;
	}
}
</script>  
