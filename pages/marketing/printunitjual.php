<?
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
body,td,th {
	font-size: 12px;
}
</style>
</head>

<body>
<?
 $a=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['a'])));
	$b=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['b'])));
	?>
<table width="100%" border="0">
  <tr>
        <td align="center"><strong><h3>LAPORAN UNIT JUAL</h3></strong></td>
  </tr>
      <tr>
        <td>Bulan : <?php $aa=date('F Y',strtotime($a)); $bb=date('F Y',strtotime($b)); 
	if($aa==$bb){
		echo $aa;
	}else{
		echo $aa; echo " - "; echo $bb;
	}
	
	?>&nbsp;</td>
      </tr>
    </table>
<br />
<table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
                      <thead>
                      <tr>
                        <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" align="left" bgcolor="#FFFFFF">DUS</th>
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
                                <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($d['totgrand']); ?></strong></td>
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
                                <td align="right" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder); ?></strong></td>
                      </tr>
                     
                        </thead>
                        
                        
                        
                     
                   
</table>

                    <hr />
<table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
                      <thead>
                      <tr>
                        <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" align="left" bgcolor="#FFFFFF">JERIGEN</th>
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
                          <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($d2['totgrand']); ?></strong></td>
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
                           <td align="right" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder2); ?></strong></td>
                        </tr>
                      </thead>
</table>
                  
                 <hr />
<table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
                      <thead>
                       <tr>
                          <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" align="left" bgcolor="#FFFFFF">DRUM</th>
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
                            <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($d3['totgrand']); ?></strong></td>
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
                           <td align="right" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder3); ?></strong></td>
                        </tr>
                      </thead>
              </table>  
                    
                    <hr/>
<table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
                      <thead>
                       <tr>
                          <th width="3%" bgcolor="#FFFFFF">&nbsp;</th>
                          <th width="17%" align="left" bgcolor="#FFFFFF">TANKI</th>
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
                           <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($d4['totgrand']); ?></strong></td>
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
                           <td align="right" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder4); ?></strong></td>
                        </tr>
                      </thead>
              </table>  
                <hr/>
<table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
                      <thead>
                        <tr>
                          <th bgcolor="#FFFFFF">&nbsp;</th>
                          <th align="left" bgcolor="#FFFFFF">KESELURUHAN</th>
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
                           <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder); ?></strong></td>
                         
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">2</td>
                          <td align="left" bgcolor="#FFFFFF">JERIGEN</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order2); ?></strong></td>
                          <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder2); ?></strong></td>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">3</td>
                          <td align="left" bgcolor="#FFFFFF">DRUM</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order3); ?></strong></td>
                          <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder3); ?></strong></td>
                        </tr>
                        <tr>
                          <td align="center" bgcolor="#FFFFFF">4</td>
                          <td align="left" bgcolor="#FFFFFF">TANKI</td>
                          <td align="center" bgcolor="#FFFFFF"><strong><?php echo number_format($totqty_order4); ?></strong></td>
                          <td align="right" bgcolor="#FFFFFF"><strong><?php echo number_format($totgrandorder4); ?></strong></td>
                        </tr>
                      </tbody>
                    
                      <thead>
                        <tr>
                          <td align="center" bgcolor="#CCCCCC">&nbsp;</td>
                          <td align="left" bgcolor="#CCCCCC"><strong>TOTAL</strong></td>
                          <td align="center" bgcolor="#CCCCCC"><strong><?php echo number_format($totqty_order+$totqty_order2+$totqty_order3+$totqty_order4); ?></strong></td>
                           <td align="right" bgcolor="#CCCCCC"><strong><?php echo number_format($totgrandorder+$totgrandorder2+$totgrandorder3+$totgrandorder4); ?></strong></td>
                        </tr>
                      </thead>
              </table>
<br/>
<p>&nbsp;</p>
</body>
</html>