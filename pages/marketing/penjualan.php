<?php
 $url = isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : '';
include("proses.php");
$db=new proses();
$m=$_GET['m'];


?>


    <?php 
    //=================================  =================================
    if($_GET['action'] == '') { 
	$a=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['a'])));
	$b=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['b'])));
	$fil=$_GET['fil'];

    ?>
    

    <!-- Main content -->
<section class="content">
  
<!-- Main row --><!-- /.row (main row) -->
<div class="row">
<div class="col-xs-12">
          
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Data Sale</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
            
            <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan" method="POST">
            <div class="input-group">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>

                  <input type="text" class="form-control pull-left"  name="sortir" id="sortir" style="width:25%" readonly="readonly" 
                  value="<? echo date('d-m-Y', strtotime($a)); ?> - <? echo date('d-m-Y', strtotime($b)); ?>" >
                  
                  
                    <select id="reg" class="form-control validate[required]" name="reg" style="width:15%">                   
                      <option <?php if($fil=='0'){ ?>selected="selected" <?php }else{ }?> value="0">Pusat</option>
                        <option <?php if($fil=='2'){ ?>selected="selected" <?php }else{ }?> value="2">Bandung</option>
                        <option <?php if($fil=='3'){ ?>selected="selected" <?php }else{ }?> value="3">Makasar</option>
                       <option <?php if($fil=='4'){ ?>selected="selected" <?php }else{ }?> value="4">Sukabumi</option>
                                            <option <?php if($fil=='5'){ ?>selected="selected" <?php }else{ }?> value="5">Surabaya</option>   
                                            <option <?php if($fil=='6'){ ?>selected="selected" <?php }else{ }?> value="6">Yogyakarta</option>
                                            </select>
                        
                                  <input type="submit" class="btn btn-primary" id="PROSESFILTERM" name="PROSESFILTERM" value="Proses" />
                  </form>
            </div>
            <br/>
            <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan" method="POST">
            </form>
              <table width="100%" class="table table-striped table-bordered table-hover" >
                <thead>
                  <tr>
                    <th rowspan="2" align="center" valign="middle">No</th>
                    <th rowspan="2" align="center" valign="middle">Nama Marketing</th>
                    <th rowspan="2" align="center" valign="middle">Target Penjualan</th>
                    <th colspan="2" align="center" valign="middle">HASIL PENJUALAN (DRUM)</th>
                    <th align="center" valign="middle">&nbsp;</th>
                    <th width="13%" rowspan="2" align="center" valign="middle">Nominal</th>
                    <th width="8%" rowspan="2" align="center" valign="middle">% Pencapaian</th>
                    <th width="6%" rowspan="2" align="center" valign="middle">Komisi</th>
                    <th width="6%" rowspan="2" align="center" valign="middle">Penjualan(2%)</th>
                    <th width="6%" rowspan="2" align="center" valign="middle">Penjualan</th>
                  </tr>
                  <tr>
                    <th width="11%" align="center" valign="middle">Produk Target</th>
                    <th width="14%" align="center" valign="middle">Produk Non Target</th>
                    <th width="6%" align="center" valign="middle">Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
							$i=1;
                           
							foreach($db->tampilDataMarketing() as $dsn){
							$hari_ini = date("Y-m-d"); 
							$idkarywan=$dsn['id_karyawan'];
							foreach($db->tampilSumAll($idkarywan, $a, $b, $fil) as $dsa){
								$reg=$dsa['reg'];
								
							}
							
							foreach($db->tampilSum($idkarywan, $a, $b, $fil) as $ds){
								$totorder+=$ds['qty_order'];
								$totinvoice+=$ds['harga_invoice'];
							}
							foreach($db->tampilSumT($idkarywan, $a, $b, $fil) as $d){
								$qtank +=$d['qty_order']*5;
								$invoicetank +=$d['harga_invoice'];
							}
							foreach($db->tampilSumTarget($idkarywan, $a, $b, $fil) as $dn){ 
								$totordertarget+=$dn['qty_order'];
									} 
								foreach($db->tampilSumTTarget($idkarywan, $a, $b, $fil) as $dnn){
								$qtanktarget +=$dnn['qty_order']*5;
								
							}
							$jum=$ds['qty_order']+($d['qty_order']*5);
							$nontarget=$dn['qty_order']+($dnn['qty_order']*5);
						
							if($ds['qty_order']>0 or ($idkarywan==34 & $fil==2) or ($idkarywan==55 & $fil==0) or ($idkarywan==54 & $fil==0) or ($idkarywan==61 & $fil==0) or ($idkarywan==62 & $fil==0) or ($idkarywan==24 & $fil==0) or ($idkarywan==25 & $fil==0) or ($idkarywan==58 & $fil==0) or ($idkarywan==66 & $fil==0) or ($idkarywan==72 & $fil==0)){
                            ?>
                  <tr class="odd gradeX">
                    <td width="3%"><?php echo $i++; ?></td>
                    <td width="23%"><?php echo $dsn['fullname']; ?></td>
                    <td width="10%">
					<?php 
					foreach($db->jumTargetMrkt($idkarywan, $a, $b) as $jtm){ 
							$record=$jtm['record'];
						if($record==0){
									echo $jumlahTarget=0;
								}else{		
					
					foreach($db->tampilTargetMrkt($idkarywan, $a, $b) as $tm){ 
							
									echo $jumlahTarget=$tm['jumlah_target'];
								}
					}
									} 
									
								?> </td>
                    <td align="center"><?php echo $jumnon=$jum-$nontarget; ?></td>
                    <td align="center"><?php echo $nontarget; ?></td>
                    <td align="center"><?php echo $jum; ?></td>
                    <td align="right"><?php echo 'Rp. '.number_format($ds['harga_invoice']+$d['harga_invoice']);?></td>
                    <td align="center"><?php if($jumlahTarget==0){ echo '0'; }else{ echo number_format((($jumnon/$jumlahTarget)*100),2); } ?></td>
                    <td align="center"><a href="index.php?f=marketing&amp;p=komisi&amp;num=<?php echo $dsn['id_karyawan']; ?>&amp;a=<? echo $a; ?>&amp;b=<?php echo $b; ?>&amp;action=komisi" style='cursor:pointer; text-decoration:none;' class="viewOrder" title="View"><i class="glyphicon glyphicon-eye-open"></i></a></td>
                    <td align="center"><a href="index.php?f=marketing&amp;p=penjualan&amp;num=<?php echo $dsn['id_karyawan']; ?>&amp;a=<? echo $a; ?>&amp;b=<?php echo $b; ?>&amp;action=viewOrder2" style='cursor:pointer; text-decoration:none;' class="viewOrder" title="View"><i class="glyphicon glyphicon-eye-open"></i></a></td>
                    <td align="center"><a href="index.php?f=marketing&amp;p=penjualan&amp;num=<?php echo $dsn['id_karyawan']; ?>&amp;a=<? echo $a; ?>&amp;b=<?php echo $b; ?>&amp;action=viewOrder" style='cursor:pointer; text-decoration:none;' class="viewOrder" title="View"><i class="glyphicon glyphicon-eye-open"></i></a></td>
                  </tr>
                  <?php } } 
							$jumlahordernt=$totordertarget+$qtanktarget;
							$jumlah=$totorder+$qtank;
							?>
                  <tr class="odd gradeX">
                    <td colspan="3" align="center">TOTAL</td>
                    <td align="center"><?php echo $jumlah-$jumlahordernt; ?></td>
                    <td align="center"><?php echo $jumlahordernt; ?></td>
                    <td align="center"><?php echo $jumlah; ?></td>
                    <td align="right"><?php echo 'Rp. '.number_format($totinvoice+$invoicetank); ?>&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                  </tr>
                
                </tbody>
              </table>
              
              
              
        <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" onClick="popup_printrek()"  value="Print" />
        </div>
</div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer --><!-- Main row --><!-- /.row (main row) -->


</section>

    
 
	<?php
        //============================ View  ============================
        }elseif($_GET['action'] == 'viewOrder') {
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
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&num=<? echo $id; ?>" method="POST">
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
                     <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=customer&p=piutang" method="POST">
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
                              <th width="97" rowspan="2" class="text-center">Tanggal</th>
                              <th width="184" rowspan="2" class="text-center">Nama Pelanggan</th>
                              <th width="76" rowspan="2" class="text-center">No Faktur</th>
                              <th width="239" rowspan="2" class="text-center">Nama Barang</th>
                              <th width="26" rowspan="2"  class="text-center">Jml</th>
                              <th width="65" rowspan="2"  class="text-center">Price List</th>
                              <th width="107" rowspan="2" class="text-center">Harga Invoice</th>
                              <th width="93" rowspan="2" class="text-center">DPP</th>
                              <th width="93" rowspan="2" class="text-center">PPN</th>
                              <th colspan="2" class="text-center">Pot Perusahaan</th>
                              <th colspan="2" class="text-center">Pot Purchase</th>
                              <th colspan="2" class="text-center">Insentive Marketing</th>
                              <th width="99" rowspan="2" class="text-center">MU</th>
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
                            foreach($db->viewDataOrderDetail($id, $a, $b) as $dsn){
								 $idorder=$dsn['idorder_mrkt'];
								$grandtotal +=$dsn['harga_invoice'];
								$i++;
								
								
                                                     foreach($db->tampilDetailPiutangCount($idorder) as $der){
								
								}
								$count =$der['count'];
								?> 
        <tr class="odd gradeX">
          <td rowspan="<?php echo $count; ?>" align="center" valign="top"><? echo date('d-M',strtotime($dsn['delivery_date'])); ?></td>
          <td  rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['nama_customer'];?></td>
          <td rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['no_faktur']; ?></td>
          
          <?php 
							 
							  foreach($db->tampilDetailPiutang($idorder, $a, $b) as $ds){

							  ?>
          <td valign="top">
		    <?php if($ds['pot_pur'] == 0 && $ds['insentive'] ==0) { ?>
                                  <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ban-circle"></i></a>
                                <?php }else{ ?>  
                             <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ok"></i></a>
                                <?php } 
		    echo $ds['nama_barang'];  ?></td>
          <td align="center" valign="top"><?php if($ds['id_kemasan']=='KMSN0015'){  echo $qtyorder =$ds['qty_order']*5; $qtyordertotal +=$qtyorder; }else{ echo $qtyorder =$ds['qty_order']; $qtyordertotal +=$qtyorder; }  ?></td>
          <td align="right" valign="top"><?php  echo number_format($pricelist =$ds['total']);$pricelisttotal +=$pricelist;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($hargainvoice =$ds['harga_invoice']); $hargainvoicetotal +=$hargainvoice;?></td>
          <td align="right" valign="top"><?php  echo number_format($dpp =$ds['dpp']); $dpptotal +=$dpp;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($ppn =$ds['ppn']);$ppntotal +=$ppn; ?></td>
          <td align="right" valign="top">
		  <?php 
							 
							
								   if($ds['total']=='0'){
									   echo $perpot_per=0;
								  }else{
							$perpot_per =(($ds['pot_per']/$ds['dpp'])*100);
							  if($perpot_per>'50'){
								   echo '0.00';
							  }else{
								  echo number_format(($perpot_per =($ds['pot_per']/$ds['dpp'])*100),2);
							  }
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
	$potpur =$ds['pot_pur'];
								   if($ds['total']=='0' and $potpur=='75000'){
									   echo '0';
								  }else{
									  if($ds['pot_pur']==0 and $ds['dpp']==0){
										  echo $perpot_pur=0;
									  }else{
							  echo number_format(($perpot_pur =($ds['pot_pur']/$ds['dpp'])*100),2);	
									  }
								  }
							  ?></td>
          <td align="right" valign="top"><?php 		
							  echo number_format($potpur =$ds['pot_pur']);
							
							  $potpurtotal +=$potpur;
							  ?></td>
          <td align="right" valign="top"><?php 
							 $insentive =$ds['insentive'];
							 if($ds['persent']=='1' ){
								echo '0.00'; 
							 }else{
								  if($ds['total']=='0' or $insentive=='65000' or $insentive=='130000'){
									  echo '0.00';
								  }else{
								
							  $aa=(number_format(($perpot_per),2));
							  $bb=(number_format(($perpot_pur),2));
							  
							 echo number_format(50-($aa+$bb),2);
								  }} 
							  ?></td>
          <td align="right" valign="top"><?php 
							  echo number_format($insentive =$ds['insentive']);  $insentivetotal +=$insentive;
							  ?></td>
          <td align="right" valign="top"><?php 
							  echo number_format($mu =$ds['mu']);
							  $mutotal +=$mu;
							  ?></td>
								<?php ?>
                                
          </tr>
        <?php }  } ?>
        <tr>
          <td colspan="4" align="right" valign="top"> <strong>Grand Total</strong></td>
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
          <td align="right" valign="top"><strong><? echo number_format($mutotal); ?></strong></td>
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
        }elseif($_GET['action'] == 'viewOrder2') {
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
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&num=<? echo $id; ?>" method="POST">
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
                     <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=customer&p=piutang" method="POST">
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
                      <div style="width: 100%; height: 1px;">
                        <table width="100%" class="table table-bordered">
                          <thead>
                            <tr>
                              <th width="97" class="text-center">Tanggal</th>
                              <th width="184" class="text-center">Nama Pelanggan</th>
                              <th width="76" class="text-center">No Faktur</th>
                              <th width="239" class="text-center">Nama Barang</th>
                              <th width="26"  class="text-center">Jml</th>
                              <th width="65"  class="text-center">Harga Satuan</th>
                              <th width="107" class="text-center">Harga Invoice</th>
                              <th width="93" class="text-center">Komisi 2%</th>
                            </tr>
                          </thead>
<tbody>
                            <?php
                            foreach($db->viewDataOrderDetail($id, $a, $b) as $dsn){
								 $idorder=$dsn['idorder_mrkt'];
								$grandtotal +=$dsn['harga_invoice'];
								$i++;
								
								
                                                     foreach($db->tampilDetailPiutangCount($idorder) as $der){
								
								}
								$count =$der['count'];
								?> 
        <tr class="odd gradeX">
          <td rowspan="<?php echo $count; ?>" align="center" valign="top"><? echo date('d-M',strtotime($dsn['delivery_date'])); ?></td>
          <td  rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['nama_customer'];?></td>
          <td rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['no_faktur']; ?></td>
          
          <?php 
							 
							  foreach($db->tampilDetailPiutang($idorder, $a, $b) as $ds){

							  ?>
          <td valign="top">
		    <?php if($ds['pot_pur'] == 0 && $ds['insentive'] ==0) { ?>
                                  <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ban-circle"></i></a>
                                <?php }else{ ?>  
                             <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ok"></i></a>
                                <?php } 
		    echo $ds['nama_barang'];  ?></td>
          <td align="center" valign="top"><?php if($ds['id_kemasan']=='KMSN0015'){  echo $qtyorder =$ds['qty_order']*5; $qtyordertotal +=$qtyorder; }else{ echo $qtyorder =$ds['qty_order']; $qtyordertotal +=$qtyorder; }  ?></td>
          <td align="right" valign="top"><?php  echo number_format($pricelist =$ds['price']);$pricelisttotal +=$pricelist;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($hargainvoice =$ds['harga_invoice']); $hargainvoicetotal +=$hargainvoice;?></td>
          <td align="right" valign="top"><?php  echo number_format($komisi2=$hargainvoice*2/100); $komisi2total +=$komisi2;  ?></td>
          <?php ?>
                                
          </tr>
        <?php }  } ?>
        <tr>
          <td colspan="4" align="right" valign="top"> <strong>Grand Total</strong></td>
          <td align="center" valign="top"><strong><? echo number_format($qtyordertotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($pricelisttotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($hargainvoicetotal); ?></strong></td>
          <td align="right" valign="top"><strong><? echo number_format($komisi2total); ?></strong></td>
          </tr>
                          </tbody>                        </table>
                      </div>
</div>
				    </form>
                     <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" onClick="popup_print2()"  value="Print" />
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
        }elseif($_GET['action'] == 'viewOrderLiter') {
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
              <h3 class="box-title">Tampil Data Order Liter</h3>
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
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&num=<? echo $id; ?>" method="POST">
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
                     <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=customer&p=piutang" method="POST">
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
                              <th width="97" rowspan="2" class="text-center">Tanggal</th>
                              <th width="184" rowspan="2" class="text-center">Nama Pelanggan</th>
                              <th width="76" rowspan="2" class="text-center">No Faktur</th>
                              <th width="239" rowspan="2" class="text-center">Nama Barang</th>
                              <th width="26" rowspan="2"  class="text-center">Qty</th>
                              <th width="65" rowspan="2"  class="text-center">Liter</th>
                              <th width="65" rowspan="2"  class="text-center">Price List</th>
                              <th width="107" rowspan="2" class="text-center">Harga Invoice</th>
                              <th width="93" rowspan="2" class="text-center">DPP</th>
                              <th width="93" rowspan="2" class="text-center">PPN</th>
                              <th colspan="2" class="text-center">Pot Perusahaan</th>
                              <th colspan="2" class="text-center">Pot Purchase</th>
                              <th colspan="2" class="text-center">Insentive Marketing</th>
                              <th width="99" rowspan="2" class="text-center">MU</th>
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
                            foreach($db->viewDataOrderDetail($id, $a, $b) as $dsn){
								 $idorder=$dsn['idorder_mrkt'];
								$grandtotal +=$dsn['harga_invoice'];
								$i++;
								
								
                                                     foreach($db->tampilDetailPiutangCount($idorder) as $der){
								
								}
								$count =$der['count'];
								?> 
        <tr class="odd gradeX">
          <td rowspan="<?php echo $count; ?>" align="center" valign="top"><? echo date('d-M',strtotime($dsn['delivery_date'])); ?></td>
          <td  rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['nama_customer'];?></td>
          <td rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['no_faktur']; ?></td>
          
          <?php 
							 
							  foreach($db->tampilDetailPiutang($idorder, $a, $b) as $ds){

							  ?>
          <td valign="top">
		    <?php if($ds['pot_pur'] == 0 && $ds['insentive'] ==0) { ?>
                                  <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ban-circle"></i></a>
                                <?php }else{ ?>  
                             <a href="index.php?f=marketing&p=penjualan&num=<? echo $dsn['idorder_mrkt']; ?>&kar=<?php echo $vals['id_karyawan']; ?>&ba=<? echo $ds['id_barang']; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>&action=confirmPot" style='cursor:pointer; text-decoration:none;' class="delete" title="Confirm" ><i class="glyphicon glyphicon-ok"></i></a>
                                <?php } 
		    echo $ds['nama_barang'];  ?></td>
          <td align="center" valign="top"><?php if($ds['id_kemasan']=='KMSN0015'){  echo $qtyorder =$ds['qty_order']*5; $qtyordertotal +=$qtyorder; }else{ echo $qtyorder =$ds['qty_order']; $qtyordertotal +=$qtyorder; }  ?></td>
          <td align="right" valign="top"><?php
		   echo $liter=($ds['liter']*$ds['nilai'])*$qtyorder;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($pricelist =$ds['total']);$pricelisttotal +=$pricelist;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($hargainvoice =$ds['harga_invoice']); $hargainvoicetotal +=$hargainvoice;?></td>
          <td align="right" valign="top"><?php  echo number_format($dpp =$ds['dpp']); $dpptotal +=$dpp;  ?></td>
          <td align="right" valign="top"><?php  echo number_format($ppn =$ds['ppn']);$ppntotal +=$ppn; ?></td>
          <td align="right" valign="top">
		  <?php 
							 
							
								   if($ds['total']=='0'){
									   echo $perpot_per=0;
								  }else{
							$perpot_per =(($ds['pot_per']/$ds['dpp'])*100);
							  if($perpot_per>'50'){
								   echo '0.00';
							  }else{
								  echo number_format(($perpot_per =($ds['pot_per']/$ds['dpp'])*100),2);
							  }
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
	$potpur =$ds['pot_pur'];
								   if($ds['total']=='0' and $potpur=='75000'){
									   echo '0';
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
								echo '0.00'; 
							 }else{
								  if($ds['total']=='0' or $insentive=='65000'){
									  echo '0.00';
								  }else{
							  $aa=(number_format(($perpot_per),2));
							  $bb=(number_format(($perpot_pur),2));
							 echo number_format(50-($aa+$bb),2);
								  }} 
							  ?></td>
          <td align="right" valign="top"><?php 
							  echo number_format($insentive =$ds['insentive']);  $insentivetotal +=$insentive;
							  ?></td>
          <td align="right" valign="top"><?php 
							  echo number_format($mu =$ds['mu']);
							  $mutotal +=$mu;
							  ?></td>
								<?php ?>
                                
          </tr>
        <?php }  } ?>
        <tr>
          <td colspan="4" align="right" valign="top"> <strong>Grand Total</strong></td>
          <td align="center" valign="top"><strong><? echo number_format($qtyordertotal); ?></strong></td>
          <td align="right" valign="top">&nbsp;</td>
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
          <td align="right" valign="top"><strong><? echo number_format($mutotal); ?></strong></td>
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
    
		}elseif($_GET['action'] == 'confirmPembayaran') { 
    ?>
     <?php 
		                	$id = $_GET['num'];
							$a=$_GET['a'];
							$b=$_GET['b'];
							$reg=$_GET['reg'];
							
							$view = $db->idMax($id);			
							foreach($view as $d => $kode){
							}
							$k=$kode['id_pembayaran'];
							$k++;
							$ido = $k;
		                	// echo "aaaaaaaaaa".$_GET['num']; 
		                	$view = $db->viewDataOrderP($id);
		                	//print "<pre>".print_r($view, 1)."</pre>";
							
							
							foreach($view as $d => $vals){
		                		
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
              <h3 class="box-title">Hover Data Table <?php if($vals['lunas'] == 1) {
                                                echo "<span class='label label-success'>Lunas</span>";
                                        }else{
                                                echo "<span class='label label-danger'>Not Confirm</span>";
                                        } ?></h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
                                <a href="index.php?f=piutang&p=piutang&action=&a=<?php echo $a; ?>&b=<?php echo $b; ?>&reg=<?php echo $reg; ?>" class="btn btn-primary btn-sm">Back</a>                             
                  
                          <hr />

                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&action=confirmPembayaran" method="POST">
	                	<div class="row">
		                	<div class="col-xs-6">
                            <div class="form-group">
                              <label class="col-sm-4 control-label" >Kunjungan Ke</label>
                                  <input name="idbayar" type="text" class="form-control input-sm  validate[required]" id="idbayar" placeholder="No Faktur" style="width:50%" value="<? echo $ido; ?>" readonly="readonly"  />
	                          </div>
	                          <div class="form-group">
                                <label class="col-sm-4 control-label" >No.Faktur</label>
                                  <input name="noorder" type="text" class="form-control input-sm  validate[required]" id="noorder" placeholder="No Faktur" style="width:50%" value="<? echo $vals['no_faktur']; ?>" readonly="readonly"  />
	                          </div>

		                        <div class="form-group">
	                              <label class="col-sm-4 control-label">Nama Customer</label>
		                        	<input name="namamarketing" type="text" class="form-control input-sm  validate[required]" id="namamarketing" placeholder="Cari Marketing" style="width:50%" value="<? echo $vals['nama_customer']; ?>" readonly="readonly" />
                                    <input name="idorder" type="text" class="input-block-level validate[required]" id="idorder" style="width:50%" value="<? echo $id; ?>" hidden=""/>
	                              <input name="reg" type="text" class="input-block-level validate[required]" id="reg" style="width:50%" readonly="readonly" placeholder="Cari Marketing" value="<?php echo $reg; ?>"  hidden="" />
		                        </div>
	                          <div class="form-group">
                                <label class="col-sm-4 control-label">Sisa Piutang</label>
	                        	  <input name="sisapiutang" type="text" class="input-block-level validate[required]" id="sisapiutang" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['saldo_piutang']; ?>" readonly="readonly" hidden="" />
<input name="sisapiutanghid" type="text" class="form-control input-sm  validate[required]" id="sisapiutanghid" placeholder="Cari Customer" style="width:50%" value="<? echo "Rp. ".number_format($vals['saldo_piutang']); ?>" readonly="readonly" />
	                          </div>
   <div class="form-group">
                                <label class="col-sm-4 control-label">Bayar</label>
	                        	  <input name="bayar" type="text" class="form-control input-sm  validate[required]" id="bayar" placeholder="Bayar" style="width:50%"/>

	                          </div>
		                <div class="form-group">
                          <label class="col-sm-4 control-label">Tanggal Bayar</label>
	                        	  <input name="tglbayar" type="text" class="form-control input-sm  validate[required]" id="tglbayar" placeholder="Tanggal Bayar" style="width:50%" readonly="readonly"/>
	                          </div>  
                              <div class="form-group">
                          <label class="col-sm-4 control-label">*Tanggal GIRO</label>
                        	    <input name="tglgiro" type="text" class="form-control input-sm" id="tglgiro" placeholder="Wajib di isi jika menggunakan GIRO" style="width:50%" readonly="readonly"/>
	                          </div>         
		                     <div class="form-group">
			                            <label class="col-sm-4 control-label">Keterangan</label>
			                        	<textarea id="keterangan" class="form-control input-sm  validate[required]" name="keterangan" rows="6" placeholder="tanggal giro jangan di isi di sini" style="width:60%"></textarea>
		                        	</div>  
                              <div class="form-group"><label class="col-sm-4 control-label">Kolektor</label>		  
               <select id="kolektor" class="form-control input-sm " name="kolektor" style="width:50%">
                           <option value="">--Select--</option>
                            <option value="0">Transfer</option>
                                                <?php foreach($db->autoCompleteKolektor() as $rge) { ?>
                                                        <option value="<?php echo $rge['id_karyawan']; ?>"
                                                        ><?php echo $rge['fullname']; ?></option>
                                                <?php } ?>
                                            </select>
	                          </div>
                          <?php    if($vals['lunas'] == 1) { }
						  else{
						  ?>
                          
                               <div class="form-group"><label class="col-sm-4 control-label">Status Lunas</label>		  
               <select id="lunas" class="form-control input-sm validate[required]" name="lunas" style="width:50%">
                            <option value="0">Belum Lunas</option>
                            <option value="1">Lunas</option>
                                               
                                            </select>
                                            
	                          </div>
                              <?php } ?>
                          </div>
                                <!-- Batas --> 
		                        <div class="col-xs-6">
   		                          <div class="form-group">
		                          <label class="col-sm-4 control-label">Date</label>
		                          <input type="text" id="date" class="form-control input-sm  validate[required]" name="date" style="width:50%"  readonly="readonly" value="<?php echo date('Y-m-d'); ?>" />
	                              <input type="text" id="a" class="input-block-level validate[required]" name="a" style="width:50%"  readonly="readonly" value="<?php echo $a; ?>" hidden="" />
   		                          </div>
   		                          <span class="form-group">
   		                          <input type="text" id="b" class="input-block-level validate[required]" name="b" style="width:50%"  readonly="readonly" value="<?php echo $b; ?>" hidden="" />
   		                          </span>
   		                          
                                  
                                  <table width="100%" class="table table-bordered">
                                    <thead>
		           <tr>
		             <th colspan="6" bgcolor="#CCCCCC" class="text-center">Kunjungan</th>
		             </tr>
		           </thead>
		         <tbody>
		          
		           <tr class="odd gradeX">
		             <td width="478" align="center" bgcolor="#CCCCCC">Hapus</td>
		             <td width="478" align="center" bgcolor="#CCCCCC"><strong>Ke</strong></td>
		             <td width="478" align="center" bgcolor="#CCCCCC"><strong>Kolektor</strong></td>
		             <td width="478" align="center" bgcolor="#CCCCCC"><strong>Tanggal</strong></td>
		             <td width="678" align="center" bgcolor="#CCCCCC"><strong>Keterangan</strong></td>
		             <td width="678" align="center" bgcolor="#CCCCCC"><strong>Bayar</strong></td>
		             </tr>
                     <?php
					 $i=1;
                            foreach($db->tampilPembayaran($id) as $dsn){
                            ?>     
                  <tr class="odd gradeX">
                    <td align="center"><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['id_pembayaran']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><i class="glyphicon glyphicon-trash"></i></a></td>
                    <td align="center"><?php echo $i++; ?></td>
                    <td align="center"><?php echo $dsn['firstname']; ?></td>

                     
					  <td align="center"><?php echo date('d-m-Y', strtotime($dsn['tgl_bayar'])); ?></td>
					  <td align="center"><?php echo $dsn['keterangan']; ?> <?php if($dsn['tgl_giro']=='0000-00-00'){ }else{ echo date('d-m-Y', strtotime($dsn['tgl_giro'])); } ?></td>
		             <td align="center"><?php echo "Rp. ".number_format($dsn['bayar']); ?></td>
                    
                    	
                              </tr>
                          <?php } ?>
		           
		           
		           </tbody>
		         </table>
                                  
                                  
		                        </div>
                      </div>
                      
                      *Tanggal GIRO hanya di isi jika pembayaran menggunakan GIRO
 <?php 
                                               
                 ?>
<div class="box-footer">
                        	<input type="submit" class="btn btn-primary" name="PROSES_BAYAR" value="Proses" />
                  </form>
                
                

   		             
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
    
		}elseif($_GET['action'] == 'confirmPot') { 
    ?>
     <?php 
		                	$id = $_GET['num'];
							$ba = $_GET['ba'];
							$a = $_GET['a'];
							$b = $_GET['b'];
							$is = $_GET['is'];
							$kar = $_GET['kar'];
		                	// echo "aaaaaaaaaa".$_GET['num']; 
		                	$view = $db->viewDataOrder($id, $ba);
		                	//print "<pre>".print_r($view, 1)."</pre>";
							
							
							foreach($view as $d => $vals){
		                		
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
              <h3 class="box-title">Hover Data Table</h3>
               <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
      
               <a href="index.php?f=marketing&p=komisi&num=<?php echo $kar; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&action=komisi" class="btn btn-primary btn-sm">Back To Komisi</a> 
                    <a href="index.php?f=marketing&p=penjualan&num=<?php echo $kar; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&action=viewOrder" class="btn btn-primary btn-sm">Back To Data PO</a>
                   
                        <hr/>
                	<form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=penjualan&action=viewOrder" method="POST">
	                	<div class="row">
		                	<div class="col-xs-6">
		                	  <div class="form-group">
                                <label class="col-sm-4 control-label" >No.Faktur</label>
                                  <input name="noorder" type="text" class="form-control input-sm  validate[required]" id="noorder" placeholder="No Faktur" style="width:50%" value="<? echo $vals['no_faktur']; ?>" readonly="readonly"  />
                                   <input name="is" type="text" class="" id="is" placeholder="No Faktur" style="width:50%" value="<? echo $is; ?>" readonly="readonly"  hidden="" />
                                   <input name="a" type="text" class="input-block-level validate[required]" id="a" placeholder="No Faktur" style="width:50%" value="<? echo $a; ?>" readonly="readonly" hidden=""  />                                   <input name="b" type="text" class="input-block-level validate[required]" id="b" placeholder="No Faktur" style="width:50%" value="<? echo $b; ?>" readonly="readonly" hidden=""  />
                                <input name="idorder" type="text" class="input-block-level validate[required]" id="idorder" placeholder="No Faktur" style="width:50%" value="<? echo $idorder_mrkt=$vals['idorder_mrkt']; ?>" readonly="readonly"  hidden="" />
		                	  </div>

	                          <div class="form-group">
	                              <label class="col-sm-4 control-label">Name Marketing</label>
		                        	<input name="namamarketing" type="text" class="form-control input-sm  validate[required]" id="namamarketing" placeholder="Cari Marketing" style="width:50%" value="<? echo $vals['fullname']; ?>" readonly="readonly" />
	                            <input name="idmarketing" type="text" class="input-block-level validate[required]" id="idmarketing" placeholder="Cari Marketing" style="width:50%" value="<? echo $vals['id_karyawan']; ?>" readonly="readonly" hidden="" />
	                          </div>
                              <div class="form-group">
                                <label class="col-sm-4 control-label">Company</label>
	                        	  <input name="namacustomer" type="text" class="form-control input-sm  validate[required]" id="namacustomer" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['nama_customer']; ?>" readonly="readonly" />

	                          </div>
                              <div class="form-group">
                                <label class="col-sm-4 control-label">Nama Barang</label>
	                        	  <input name="namabarang" type="text" class="form-control input-sm  validate[required]" id="namabarang" placeholder="Cari Customer" style="width:50%" value="<? echo $vals['nama_barang']; ?>" readonly="readonly" />

                                <input name="idbarang" type="text" class="input-block-level validate[required]" id="idbarang" placeholder="Cari Customer" style="width:50%" value="<? echo $idbarang=$vals['id_barang']; ?>" readonly="readonly"  hidden=""/>
                              </div>
                              <?php 
							 
							  foreach($db->tampilDetailPiutang1($idbarang,$idorder_mrkt) as $dds){
							  $pricelist =$dds['price_list'];
						
							  }
							 
							  ?>
                              <div class="form-group">
                              <label class="col-sm-4 control-label">Price List</label>
                              <input name="pricelist" type="text" class="form-control input-sm  validate[required]" id="pricelist" placeholder="Pot Perusahaan" style="width:50%" value="<?php echo $pricelist; ?>" onblur="hitung();" /> </div>
                              <div class="form-group">
                              <label class="col-sm-4 control-label">Harga</label>
                    <input name="harga" type="text" class="form-control input-sm  validate[required]" id="harga" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $dds['price']; ?>" onblur="hitung();" /></div>
                              
                               <div class="form-group">
                              <label class="col-sm-4 control-label">Qty Order</label>
                              <input name="qtyorder" type="text" class="form-control input-sm  validate[required]" id="qtyorder" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $dds['qty_order']; ?>" onblur="hitung();"  /></div>
                               <div class="form-group">
                              <label class="col-sm-4 control-label">Total</label>
                              <input name="total" type="text" class="form-control input-sm  validate[required]" id="total" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $dds['total']; ?>" onblur="hitung();"   /></div>
                               <div class="form-group">
                              <label class="col-sm-4 control-label">Harga Invoice</label>
                              <input name="hargainvoice" type="text" class="form-control input-sm  validate[required]" id="hargainvoice" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $dds['harga_invoice']; ?>" onblur="hitung();"  /></div>
                   <div class="form-group">
                              <label class="col-sm-4 control-label">DPP</label>
                    <input name="dpp" type="text" class="form-control input-sm  validate[required]" id="dpp" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $dds['dpp']; ?>"onblur="hitung();"  /></div>
                    
                                       <div class="form-group">
                              <label class="col-sm-4 control-label">PPN</label>
                    <input name="ppn" type="text" class="form-control input-sm  validate[required]" id="ppn" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $dds['ppn']; ?>" onblur="hitung();"  /></div>
                            
   
		                        
		                        
                          </div>
                                <!-- Batas --> 
		                        <div class="col-xs-6">
   		         <div class="form-group">
                              <label class="col-sm-4 control-label">Pot</label>
                              <input name="pot" type="text" class="form-control input-sm  validate[required]" id="pot" placeholder="Pot Purchase" style="width:50%" value="<? echo $vals['pot']; ?>" onblur="hitung();"  />
 </div>      
                              <div class="form-group">
                              <label class="col-sm-4 control-label">Pot Perusahaan</label>
                              <input name="potperusahaan" type="text" class="form-control input-sm  validate[required]" id="potperusahaan" placeholder="Pot Perusahaan" style="width:50%" value="<? echo $vals['pot_per']; ?>"  onblur="hitung();" />
 </div>                  
 <div class="form-group">
                  <label class="col-sm-4 control-label">Pot Purchase</label>
	                        	  <input name="potpurchase" value="<? echo $vals['pot_pur']; ?>" type="text" class="form-control input-sm  validate[required]" id="potpurchase" placeholder="Pot Purchase" style="width:50%" onblur="hitung();" />
 </div>

                               <div class="form-group">
                  <label class="col-sm-4 control-label">Insentive</label>
	                        	  <input name="insentive" value="<? echo $vals['insentive']; ?>" type="text" class="form-control input-sm  validate[required]" id="insentive" placeholder="Insentive" style="width:50%" onblur="" />

	                          </div>
                              <div class="form-group">
                  <label class="col-sm-4 control-label">Mark Up</label>
	                        	  <input name="mu" type="text" value="<? echo $vals['mu']; ?>" class="form-control input-sm  validate[required]" id="mu" placeholder="Mark Up" style="width:50%" onblur="hitung();" />
	                          </div>                 
   		                          
		                        </div>
                      </div>
                	  <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" name="SAVE_POTONGAN" value="Save" />
                      </div>
                            
                            
				    </form>             
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer --><!-- Main row --><!-- /.row (main row) -->


</section>

<?	
	
	//=========================  ================================
		}if(isset($_POST['SAVE_POTONGAN'])) {
			$idmarketing=$_POST['idmarketing'];
			$a=$_POST['a'];
			$b=$_POST['b'];
			$is=$_POST['is'];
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
			if($is==1){ ?>
            	<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=marketing&p=komisi&num=<?php echo $idmarketing; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&action=komisi';</script>
                        <?
			}else{
				?>        
                                   
				<script>alert('Your data has been save.');</script>
			<script>document.location.href='index.php?f=marketing&p=penjualan&num=<?php echo $idmarketing; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&action=viewOrder';</script><?php  }
			
                
                //=========================  ================================
				}elseif(isset($_POST['PROSES_BAYAR'])) {
			
			$idorder = $_POST['idorder'];
			$idbayar=$_POST['idbayar'];
			$sisapiutang=$_POST['sisapiutang'];
			$bayar=$_POST['bayar'];
			$date=date('Y-m-d H:i:s');
			$tglbayar=$_POST['tglbayar'];
			$tglgiro=$_POST['tglgiro'];
			$keterangan=$_POST['keterangan'];
			$totalpiutang=$sisapiutang-$bayar;
			$kolektor=$_POST['kolektor'];
			$reg=$_POST['reg'];
			$a = $_POST['a'];
			$b = $_POST['b'];
			
			$lunas=$_POST['lunas'];
			

				$dataBayar = array(
				
					':idorder'=>$idorder, 
					':idbayar'=>$idbayar, 
					':totalpiutang'=>$totalpiutang,
					':bayar'=>$bayar,
					':date'=>$date,
					':tglbayar'=>$tglbayar,
					':tglgiro'=>$tglgiro,
					':keterangan'=>$keterangan,
					':kolektor'=>$kolektor
					
					);
                     $save = $db->saveBayar($dataBayar);
		$dataBayarL = array(
			':idorder'=>$idorder,
			':tglbayar'=>$tglbayar, 
			':tglgiro'=>$tglgiro,
			':lunas'=>$lunas
			);	 
					 if($lunas=='1'){
					 $lunassave = $db->saveLunas($dataBayarL);	 
					 }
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

				<script>document.location.href='index.php?f=marketing&p=penjualan&num=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&action=viewOrder';</script><?php 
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
	 	 $('#tglgiro').datepicker({
		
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
window.open('pages/marketing/printpenjmrkt.php?num=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
function popup_print2(){
window.open('pages/marketing/printpenjmrkt2.php?num=<? echo $id; ?>&a=<? echo $a; ?>&b=<? echo $b; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>   
<script type="text/javascript">
function hitung()
{
	var potpurchase= document.getElementsByName("potpurchase").item(0).value;
	var pot= document.getElementsByName("pot").item(0).value;
	var potperusahaan= document.getElementsByName("potperusahaan").item(0).value;
	var total= document.getElementsByName("total").item(0).value;
	
	var qtyorder= document.getElementsByName("qtyorder").item(0).value;
	var pricelist= document.getElementsByName("pricelist").item(0).value;
	
	var hargainvoice= document.getElementsByName("hargainvoice").item(0).value;
	var harga= document.getElementsByName("harga").item(0).value;
	var dpp= document.getElementsByName("dpp").item(0).value;
	

	
	
	
	if(Number(potpurchase)>0)
	{
		 var setengah= Number(total)/2;
		 var kurang=setengah-Number(potperusahaan);
		 var hasiltotal=kurang-Number(potpurchase);
		 
	}
	
	if(qtyorder>0)
	{
		 var hasilordprice=Number(qtyorder)*Number(pricelist);
		 document.getElementsByName("total").item(0).value=hasilordprice;
	}
	
	if(Number(harga) < Number(pricelist)){
	var ghasil=Number(hargainvoice)/1.1
	 var hasilpotper=(Number(dpp)-ghasil);
	document.getElementsByName("potperusahaan").item(0).value=hasilpotper;
	}
	else
	{
		var hasilpotper=0;
	document.getElementsByName("potperusahaan").item(0).value=hasilpotper;
	
	}
	
	if(hasilordprice>0){
		 var hasildpp=hasilordprice/1.1;
		 var hasilppn=hasildpp*0.1;
		 var dppfix=hasildpp.toFixed();
		  var ppnfix=hasilppn.toFixed();
		 document.getElementsByName("dpp").item(0).value=dppfix;
		 document.getElementsByName("ppn").item(0).value=ppnfix;
	}
	
	 var potperpur=hasilpotper+Number(potpurchase);
	var hasildppbagi=hasildpp/2;
	var hasilinsentive=hasildppbagi-potperpur;
		
		 document.getElementsByName("insentive").item(0).value=hasilinsentive;
	
	
	if(Number(harga)>Number(pricelist)){
		 var mu=Number(hargainvoice)-hasilordprice;
		 var plus=mu/1.1;
		  var plusfix=plus.toFixed();
		 document.getElementsByName("mu").item(0).value=plusfix;
	}else{
		var mu=0;
		 document.getElementsByName("mu").item(0).value=mu;
	}
}




   function hapus(id) {
        $( "#dialog-confirm" ).dialog({
			resizable: false,
			width:350,
			modal: true,
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=marketing&p=delete',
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
<script type="text/javascript">
var s5_taf_parent = window.location;
function popup_printrek(){
window.open('pages/marketing/printrekappenjmkt.php?a=<? echo $a; ?>&b=<? echo $b; ?>&fil=<? echo $fil; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>  