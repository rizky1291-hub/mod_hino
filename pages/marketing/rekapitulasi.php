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
            
            <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=rekapitulasi" method="POST">
            <div class="input-group">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>

                  <input type="text" class="form-control pull-left"  name="sortir" id="sortir" style="width:25%" readonly="readonly" 
                  value="<? echo date('d-m-Y', strtotime($a)); ?> - <? echo date('d-m-Y', strtotime($b)); ?>" >
                  <input type="submit" class="btn btn-primary" id="PROSESFILTERM" name="PROSESFILTERM" value="Proses" />
                  </form>
            </div>
            <?php foreach($db->tampilMaxoilRacing($a, $b) as $mr){
								$qty_ordermr=$mr['qty_order'];
								$harga_invoicemr=$mr['harga_invoice'];
							}
							foreach($db->tampilGrease($a, $b) as $gr){
								$qty_ordergr=$gr['qty_order'];
								$harga_invoicegr=$gr['harga_invoice'];
							}
							foreach($db->tampilF3($a, $b) as $f3){
								$qty_orderf3=$f3['qty_order'];
								$harga_invoicef3=$f3['harga_invoice'];
							}
							foreach($db->tampilMat($a, $b) as $mt){
								$qty_ordermt=$mt['qty_order'];
								$harga_invoicemt=$mt['harga_invoice'];
							}
				foreach($db->tampilIndMinDrum($a, $b) as $drm){
								$qty_orderdrm=$drm['qty_order'];
								$harga_invoicedrm=$drm['harga_invoice'];
							}	
							foreach($db->tampilIndMinDus($a, $b) as $dus){
								$qty_orderdus=$dus['qty_order'];
								$harga_invoicedus=$dus['harga_invoice'];
							}	
							foreach($db->tampilIndMinTank($a, $b) as $tk){
								$qty_ordertk=$tk['qty_order'];
								$harga_invoicetk=$tk['harga_invoice'];
							}		
								foreach($db->tampilIndMinJer($a, $b) as $jer){
								$qty_orderjer=$jer['qty_order'];
								$harga_invoicejer=$jer['harga_invoice'];
							}			
							?>
              <table width="100%" class="table table-striped table-bordered table-hover" >
                <thead>
                  <tr>
                    <th rowspan="2" align="center" valign="middle">No</th>
                    <th rowspan="2" align="center" valign="middle">JENIS BARANG</th>
                    <th colspan="4" align="center" valign="middle">UNIT JUAL</th>
                    <th width="10%" rowspan="2" align="center" valign="middle">JUMLAH (RP)</th>
                  </tr>
                  <tr>
                    <th width="8%" align="center" valign="middle">DRUM</th>
                    <th width="8%" align="center" valign="middle">DUS</th>
                    <th width="8%" align="center" valign="middle">LITER</th>
                    <th width="10%" align="center" valign="middle">JERIGEN</th>
                  </tr>
                </thead>
                <tbody>
                 
                  <tr class="odd gradeX">
                    <td align="center">1</td>
                    <td>Industri &amp; Mineral</td>
                    <td align="center"><?php echo $qty_orderdrm; ?>&nbsp;</td>
                    <td align="center"><?php echo $qty=$qty_orderdus-$qty_ordermt-$qty_orderf3-$qty_ordermr; ?></td>
                    <td align="center"><?php echo $qty_ordertk*1000; ?>&nbsp;</td>
                    <td align="right"><?php echo $qty_orderjer; ?></td>
                    <td align="right"><?php echo number_format($totind=($harga_invoicedrm+$harga_invoicedus+$harga_invoicetk+$harga_invoicejer)-$harga_invoicemt-$harga_invoicef3); ?>&nbsp;</td>
                  </tr>
                  <tr class="odd gradeX">
                    <td align="center">2</td>
                    <td>Grease</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="right"><?php echo $qty_ordergr; ?></td>
                    <td align="right"><?php echo number_format($harga_invoicegr); ?>&nbsp;</td>
                  </tr>
                  <tr class="odd gradeX">
                    <td align="center">3</td>
                    <td>Automotive (Dus)</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="right">&nbsp;</td>
                    <td align="right">&nbsp;</td>
                  </tr>
                  <tr class="odd gradeX">
                    <td align="center">&nbsp;</td>
                    <td>a) 4T Matrix 0.8 Ltr &amp; 4T Matrix 1L</td>
                    <td align="center">&nbsp;</td>
                    <td align="center"><?php echo $qty_ordermt; ?>&nbsp;</td>
                    <td align="center">&nbsp;</td>
                    <td align="right">&nbsp;</td>
                    <td align="right"><? echo number_format($harga_invoicemt); ?></td>
                  </tr>
                  <tr class="odd gradeX">
                    <td align="center">&nbsp;</td>
                    <td>b) F3000 Motor Oil &amp; Maxol F3000 Geo</td>
                    <td align="center">&nbsp;</td>
                    <td align="center"><?php echo $qty_orderf3; ?></td>
                    <td align="center">&nbsp;</td>
                    <td align="right">&nbsp;</td>
                    <td align="right"><? echo number_format($harga_invoicef3); ?></td>
                  </tr>
                  <tr class="odd gradeX">
                    <td width="5%" align="center">&nbsp;</td>
                    <td width="29%">c) 4T Maxoil Racing 0.8 &amp; Maxoil Racing 1 Ltr</td>
                    <td align="center">&nbsp;</td>
                    <td align="center"><?php echo $qty_ordermr; ?></td>
                    <td align="center">&nbsp;</td>
                    <td align="right">&nbsp;</td>
                    <td align="right">&nbsp;</td>
                  </tr>
                 
                  <tr class="odd gradeX">
                    <td colspan="2" align="center">TOTAL</td>
                    <td align="center"><?php echo $qty_orderdrm; ?></td>
                    <td align="center"><?php echo $qty+$qty_ordermt+$qty_orderf3+$qty_ordermr; ?></td>
                    <td align="center"><?php echo $qty_ordertk*1000; ?></td>
                    <td align="right"><?php echo $qty_orderjer+$qty_ordergr; ?></td>
                    <td align="right"><?php echo number_format($totind+$harga_invoicegr+$harga_invoicemt+$harga_invoicef3);?>&nbsp;</td>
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
    
		}elseif($_GET['action'] == 'unitJual') { 
	
	$a=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['a'])));
	$b=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['b'])));
	

	
	
    ?>
    
    <!-- Main content -->
<section class="content">
  
<!-- Main row --><!-- /.row (main row) -->
<div class="row">
<div class="col-xs-12">
          
<!-- /.box-header -->
<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Data Table</h3>
               <div class="box-tools pull-right">
               <button type="button" class="btn btn-box-tool" onClick="popup_printba()" data-toggle="tooltip" title="Print" /><i class="fa fa-print"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
              <i class="fa fa-times"></i></button>
          </div>
            </div>
   <!-- /.content -->  
            <div class="box-body">
            
              <form enctype="multipart/form-data" id="form-asdos" action="index.php?f=marketing&p=rekapitulasi" method="POST">  	
                <div class="input-group">
                  <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                  </div>
                  <input type="text" class="form-control pull-left"  name="sortir" id="sortir" style="width:25%" readonly="readonly" 
                  value="<? echo date('d-m-Y', strtotime($a)); ?> - <? echo date('d-m-Y', strtotime($b)); ?>" >
                  
           <input type="submit" class="btn btn-primary" id="PROSESFILTERBC" name="PROSESFILTERBC" value="Proses" />
           </div>
   </form> 
  
                  <hr />
                
                  
              <table width="100%" class="table table-striped table-bordered" >
                      <thead>
                      <tr>
                          <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" bgcolor="#FFFFFF">DUS</th>
                          <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                        </tr>
                        <tr>
                          <th width="3%" bgcolor="#CCCCCC">No</th>
                          <th width="17%" bgcolor="#CCCCCC">Nama Barang</th>
                          <th width="7%" bgcolor="#CCCCCC">Kemasan</th>
                          <th width="7%" bgcolor="#CCCCCC">Packing</th>
                          <th width="5%" bgcolor="#CCCCCC">Unit</th>
                          <th width="5%" bgcolor="#CCCCCC">Nominal</th>
                        </tr>
                       
                      </thead>
                          
                           <tbody>
                           <?php
                            foreach($db->tampilDataOrderBarangDUS() as $dsn){
								$idbarang=$dsn['id_barang'];
							
							foreach($db->tampilPenjualanCountBarangAll($idbarang, $a, $b) as $d){
								}
								 $count =$d['count'];
								?> 
								
                            <tr>
                            <?php if($count==0){ }
							else{ ?>
                         
                           <?php
								
                            foreach($db->tampilPenjualanBarangAll($idbarang, $a, $b) as $aa){
							
                            ?>
                
                        <?php }  ?>
                        
                    
                         
                        
                             <tr>
                               <td align="center" bgcolor="#FFFFFF"><?php if($count==0){ }else{ echo $i=$i+1; }?></td>
                               <td align="left" bgcolor="#FFFFFF"><?php echo $dsn['nama_barang']; ?></td>
                               <td align="center" bgcolor="#FFFFFF"><?php echo $aa['nama_kemasan']; ?></td>
                                  <td align="center" bgcolor="#FFFFFF"><?php echo $aa['kem']; ?></td>
                                  <?php foreach($db->tampilPenjualanJumBarangAll($idbarang, $a, $b) as $d){
									  $totqty_order +=$d['totqty_order'];
									  $totgrandorder +=$d['totgrand'];
								?>
                               <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d['totqty_order']); ?></strong></td>
                                <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d['totgrand']); ?></strong></td>
                                  <? } } ?>                        
                           </tr>
                            
                                
                        </tbody>
                            <? }  ?>
                    

						<thead>
                      <tr>
                               <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                               <td align="left" bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
                               <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                               <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                               <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totqty_order); ?></strong></td>
                                <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder); ?></strong></td>
                      </tr>
                     
                        </thead>
                        
                        
                        
                     
                   
              </table>
                    <hr />
              <table width="100%" class="table table-striped table-bordered" >
                      <thead>
                      <tr>
                        <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" bgcolor="#FFFFFF">JERIGEN</th>
                        <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                        <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                        <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                        <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                        </tr>
                        <tr>
                          <th width="3%" bgcolor="#CCCCCC">No</th>
                          <th width="17%" bgcolor="#CCCCCC">Nama Barang</th>
                          <th width="7%" bgcolor="#CCCCCC">Kemasan</th>
                          <th width="7%" bgcolor="#CCCCCC">Packing</th>
                          <th width="5%" bgcolor="#CCCCCC">Unit</th>
                           <th width="5%" bgcolor="#CCCCCC">Nominal</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                            foreach($db->tampilDataOrderBarangJERI() as $dsn){
								$idbarang=$dsn['id_barang'];
							
							foreach($db->tampilPenjualanCountBarangAll($idbarang, $a, $b) as $d){
								}
								 $count =$d['count'];
								?>
                        <tr>
                          <?php if($count==0){ }
							else{ ?>
                          <?php
								
                            foreach($db->tampilPenjualanBarangAll($idbarang, $a, $b) as $aa){
							
                            ?>
                          <?php }  ?>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF"><?php if($count==0){ }else{ echo $ii=$ii+1; }?></td>
                          <td align="left" bgcolor="#FFFFFF"><?php echo $dsn['nama_barang']; ?></td>
                          <td align="center" bgcolor="#FFFFFF"><?php echo $aa['nama_kemasan']; ?></td>
                          <td align="center" bgcolor="#FFFFFF"><?php echo $aa['kem']; ?></td>
                          <?php foreach($db->tampilPenjualanJumBarangAll($idbarang, $a, $b) as $d2){
									  $totqty_order2 +=$d2['totqty_order'];
									    $totgrandorder2 +=$d2['totgrand'];
								?>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d2['totqty_order']); ?></strong></td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d2['totgrand']); ?></strong></td>
                          <? } } ?>
                        </tr>
                      </tbody>
                      <? }  ?>
                      <thead>
                        <tr>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="left" bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totqty_order2); ?></strong></td>
                           <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder2); ?></strong></td>
                        </tr>
                      </thead>
              </table>
                  
                 <hr />
                    <table width="100%" class="table table-striped table-bordered" >
                      <thead>
                       <tr>
                          <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" bgcolor="#FFFFFF">DRUM</th>
                          <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                        </tr>
                        <tr>
                          <th width="3%" bgcolor="#CCCCCC">No</th>
                          <th width="17%" bgcolor="#CCCCCC">Nama Barang</th>
                          <th width="7%" bgcolor="#CCCCCC">Kemasan</th>
                          <th width="7%" bgcolor="#CCCCCC">Packing</th>
                          <th width="5%" bgcolor="#CCCCCC">Unit</th>
                          <th width="5%" bgcolor="#CCCCCC">Nominal</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                            foreach($db->tampilDataOrderBarangDRUM() as $dsn){
								$idbarang=$dsn['id_barang'];
							
							foreach($db->tampilPenjualanCountBarangAll($idbarang, $a, $b) as $d){
								}
								 $count =$d['count'];
								?>
                        <tr>
                          <?php if($count==0){ }
							else{ ?>
                          <?php
								
                            foreach($db->tampilPenjualanBarangAll($idbarang, $a, $b) as $aa){
							
                            ?>
                          <?php }  ?>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF"><?php if($count==0){ }else{ echo $iii=$iii+1; }?></td>
                          <td align="left" bgcolor="#FFFFFF"><?php echo $dsn['nama_barang']; ?></td>
                          <td align="center" bgcolor="#FFFFFF"><?php echo $aa['nama_kemasan']; ?></td>
                          <td align="center" bgcolor="#FFFFFF"><?php echo $aa['kem']; ?></td>
                          <?php foreach($db->tampilPenjualanJumBarangAll($idbarang, $a, $b) as $d3){
							  $totqty_order3 +=$d3['totqty_order'];
							    $totgrandorder3 +=$d3['totgrand'];
								?>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d3['totqty_order']); ?></strong></td>
                            <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d3['totgrand']); ?></strong></td>
                          <? } } ?>
                        </tr>
                      </tbody>
                      <? }  ?>
                      <thead>
                        <tr>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="left" bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totqty_order3); ?></strong></td>
                           <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder3); ?></strong></td>
                        </tr>
                      </thead>
              </table>  
                    
                    <hr/>
                    <table width="100%" class="table table-striped table-bordered" >
                      <thead>
                       <tr>
                          <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" bgcolor="#FFFFFF">TANKI</th>
                          <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="7%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                           <th width="5%" bgcolor="#FFFFFF">&nbsp;</th>
                        </tr>
                        <tr>
                          <th width="3%" bgcolor="#CCCCCC">No</th>
                          <th width="17%" bgcolor="#CCCCCC">Nama Barang</th>
                          <th width="7%" bgcolor="#CCCCCC">Kemasan</th>
                          <th width="7%" bgcolor="#CCCCCC">Packing</th>
                          <th width="5%" bgcolor="#CCCCCC">Unit</th>
                           <th width="5%" bgcolor="#CCCCCC">Nominal</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                            foreach($db->tampilDataOrderBarangTANK() as $dsn){
								$idbarang=$dsn['id_barang'];
							
							foreach($db->tampilPenjualanCountBarangAll($idbarang, $a, $b) as $d){
								}
								 $count =$d['count'];
								?>
                        <tr>
                          <?php if($count==0){ }
							else{ ?>
                          <?php
								
                            foreach($db->tampilPenjualanBarangAll($idbarang, $a, $b) as $aa){
							
                            ?>
                          <?php }  ?>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF"><?php if($count==0){ }else{ echo $iiii=$iiii+1; }?></td>
                          <td align="left" bgcolor="#FFFFFF"><?php echo $dsn['nama_barang']; ?></td>
                          <td align="center" bgcolor="#FFFFFF"><?php echo $aa['nama_kemasan']; ?></td>
                          <td align="center" bgcolor="#FFFFFF"><?php echo $aa['kem']; ?></td>
                          <?php foreach($db->tampilPenjualanJumBarangAll($idbarang, $a, $b) as $d4){
							  $totqty_order4 +=$d4['totqty_order'];
							  $totgrandorder4 +=$d4['totgrand'];
								?>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d4['totqty_order']); ?></strong></td>
                           <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($d4['totgrand']); ?></strong></td>
                          <? } } ?>
                        </tr>
                      </tbody>
                      <? }  ?>
                      <thead>
                        <tr>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="left" bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totqty_order4); ?></strong></td>
                           <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder4); ?></strong></td>
                        </tr>
                      </thead>
              </table>  
              
              <hr/>
              <table width="100%" class="table table-striped table-bordered" >
                      <thead>
                        <tr>
                          <th bgcolor="#FFFFFF">&nbsp;</th>
                          <th bgcolor="#FFFFFF">KESELURUHAN</th>
                          <th bgcolor="#FFFFFF">&nbsp;</th>
                          <th bgcolor="#FFFFFF">&nbsp;</th>
                        </tr>
                        <tr>
                          <th width="6%" bgcolor="#CCCCCC">No</th>
                          <th width="54%" bgcolor="#CCCCCC">KEMASAN</th>
                          <th width="15%" bgcolor="#CCCCCC">Unit</th>
                           <th width="25%" bgcolor="#CCCCCC">Nominal</th>
                        </tr>
                      </thead>
                      <tbody>
                      
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">1</td>
                          <td align="left" bgcolor="#FFFFFF">DUS</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order); ?></strong></td>
                           <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder); ?></strong></td>
                         
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">2</td>
                          <td align="left" bgcolor="#FFFFFF">JERIGEN</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order2); ?></strong></td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder2); ?></strong></td>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">3</td>
                          <td align="left" bgcolor="#FFFFFF">DRUM</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order3); ?></strong></td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder3); ?></strong></td>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">4</td>
                          <td align="left" bgcolor="#FFFFFF">TANKI</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order4); ?></strong></td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder4); ?></strong></td>
                        </tr>
                      </tbody>
                    
                      <thead>
                        <tr>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="left" bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
                          <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totqty_order+$totqty_order2+$totqty_order3+$totqty_order4); ?></strong></td>
                           <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder+$totgrandorder2+$totgrandorder3+$totgrandorder4); ?></strong></td>
                        </tr>
                      </thead>
              </table>
                  
                               <div class="box-footer">
                        	<input type="submit" class="btn btn-primary" onClick="popup_printunitjual()"  value="Print" />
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
			<script>document.location.href='index.php?f=marketing&p=rekapitulasi&num=<?php echo $idmarketing; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&action=viewOrder';</script><?php  }
			
                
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
			<script>document.location.href='index.php?f=marketing&p=rekapitulasi&num=<? echo $id; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&reg=<?php echo $reg; ?>&action=confirmPembayaran';</script><?php 
			
                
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
<script>document.location.href='index.php?f=marketing&p=rekapitulasi&num=<? echo $id; ?>&a=<?php echo $a; ?>&b=<?php echo $b; ?>&reg=<?php echo $reg; ?>&action=confirmPembayaran';</script><?php 
			
                
                //=========================  ================================
}elseif(isset($_POST['PROSESFILTERM'])) {
	
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
                                       ?>

				<script>document.location.href='index.php?f=marketing&p=rekapitulasi&num=<? echo $id; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&action=';</script><?php 
}elseif(isset($_POST['PROSESFILTERBC'])) {
			
			$sortir = $_POST['sortir'];
			$pisah = explode(" - ",$sortir);
			$awal=$pisah[0];
			$akhir=$pisah[1];
                                       ?>

<script>document.location.href='index.php?f=marketing&p=rekapitulasi&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&action=unitJual';</script><?php 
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
	var e= document.getElementsByName("qtyorder").item(0).value;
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
<script type="text/javascript">
var s5_taf_parent = window.location;
function popup_printrek(){
window.open('pages/marketing/printrekapitulasi.php?a=<? echo $a; ?>&b=<? echo $b; ?>&fil=<? echo $fil; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
function popup_printunitjual(){
window.open('pages/marketing/printunitjual.php?a=<? echo $a; ?>&b=<? echo $b; ?>&fil=<? echo $fil; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>  