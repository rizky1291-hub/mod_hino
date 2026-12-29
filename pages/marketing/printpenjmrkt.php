<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

?>
  
  <style type="text/css">
  body,td,th {
	font-size: 10px;
	font-family: Arial, Helvetica, sans-serif;
}

  </style>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
</head>
<body onLoad="loadprint();">

<?php 
		                	$id = $_GET['num'];
						$a = $_GET['a'];
						$b = $_GET['b'];
							
				$data = $db->viewDataOrderM($id);
							foreach($data as $d => $vals){
		                		
								}
		                ?>
							
							
							
<table width="100%" height="539"  border="0">
  <tr>
    <td height="59">&nbsp;</td>
    <td width="7%" rowspan="2"><img src="../../files/logothp.jpg" width="102" height="64"></td>
    <td colspan="2" align="center"><strong>
    <h1>LAPORAN PENJUALAN MARKETING</h1>
    </strong></td>
    <td colspan="2" rowspan="2" align="right" valign="top"><table width="100%" border="1" cellpadding="3" cellspacing="0">
      <tr>
        <td width="32%" align="center">DIBUAT</td>
        <td width="33%" align="center">DIPERIKSA</td>
        <td width="35%" align="center">DISAHKAN</td>
        </tr>
      <tr>
        <td height="67" align="center" valign="bottom"><br>
          <br>
          <u>RIDHA YULIANA</u><br>
          STAF ADM. MKTG</td>
        <td align="center" valign="bottom"><br>
          <br>
          <u>SRI WAHYUMI</u><br>
          KABAG. MKTG</td>
        <td align="center" valign="bottom"><br>
          <br>
          <u>DEDDY F MAXWELL</u><br>
          GENERAL MANAGER</td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td height="30">&nbsp;</td>
    <td colspan="2" align="center"><table width="100%" border="0">
      <tr>
        <td width="31%" align="right" valign="top"><table width="15%" border="1" cellpadding="0" cellspacing="0">
          <tr>
            <td>&nbsp;</td>
            </tr>
          </table></td>
        <td width="21%" valign="top"> <h3><strong>AUTOMOTIVE</strong></h3></td>
        <td width="5%" valign="top"><table width="100%" border="1" cellpadding="0" cellspacing="0">
          <tr>
            <td>&nbsp;</td>
            </tr>
          </table></td>
        <td width="43%" valign="top">
          <h3><strong>INDUSTRI</strong></h3></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td height="20">&nbsp;</td>
    <td align="left"><strong>MARKETING </strong></td>
    <td align="left"><strong>: <?php echo $vals['lastname']; ?> </strong></td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
    <td height="20">&nbsp;</td>
    <td align="left"><strong>BULAN</strong></td>
    <td align="left"><strong> : <?php $aa=date('F Y',strtotime($a)); $bb=date('F Y',strtotime($b)); 
	if($aa==$bb){
		echo $aa;
	}else{
		echo $aa; echo " - "; echo $bb;
	}
	
	?></strong></td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
    <td width="0%" height="297">&nbsp;</td>
    <td colspan="5" rowspan="2" valign="top"><table width="100%" border="1" cellpadding="3" cellspacing="0" class="table table-striped" >
      <thead>
        <tr>
          <th width="71" rowspan="2" class="text-center">Tanggal</th>
          <th width="265" rowspan="2" class="text-center">Nama Pelanggan</th>
          <th width="61" rowspan="2" class="text-center">No Faktur</th>
          <th width="241" rowspan="2" class="text-center">Nama Barang</th>
          <th width="31" rowspan="2"  class="text-center">Jml</th>
          <th width="70" rowspan="2"  class="text-center">Price List</th>
          <th width="70" rowspan="2" class="text-center">Harga Invoice</th>
          <th width="70" rowspan="2" class="text-center">DPP</th>
          <th width="70" rowspan="2" class="text-center">PPN</th>
          <th colspan="2" class="text-center">Pot Perusahaan</th>
          <th colspan="2" class="text-center">Pot Purchase</th>
          <th colspan="2" class="text-center">Insentive Marketing</th>
          <th width="58" rowspan="2" class="text-center">MU</th>
          </tr>
        <tr>
          <th width="30" class="text-center">%</th>
          <th width="70" class="text-center">Rp</th>
          <th width="30" class="text-center">%</th>
          <th width="70" class="text-center">Rp</th>
          <th width="31" class="text-center">%</th>
          <th width="70" class="text-center">Rp</th>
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
          <td  rowspan="<?php echo $count; ?>" valign="top"><? echo $dsn['nama_customer']; ?></td>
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
          <td align="right" valign="top"><?php 
							 
							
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
                          </tbody>   
    </table></td>
  </tr>
  <tr>
    <td height="18">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td width="42%">&nbsp;</td>
    <td width="7%">&nbsp;</td>
    <td width="35%" valign="top">&nbsp;</td>
    <td width="9%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td colspan="4">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
             
                </body>
</html><!-- Akhir halaman HTML yang akan di konvert -->

