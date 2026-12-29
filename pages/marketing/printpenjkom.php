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

<?php                	$id = $_GET['num'];
	$a=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['a'])));
	$b=date('Y-m-d', strtotime(str_replace('/', '-', $_GET['b'])));
		                	$data = $db->viewDataOrderM($id);
							foreach($data as $d => $vals){
		                		
								}
		                ?>
							
							
							
<table width="100%" height="539"  border="0">
  <tr>
    <td height="59">&nbsp;</td>
    <td width="7%" rowspan="2"><img src="../../files/logothp.jpg" width="102" height="64"></td>
    <td colspan="2" align="center"><strong>
    <h1>LAPORAN KOMISI MARKETING</h1>
    </strong></td>
    <td colspan="2" rowspan="2" align="right" valign="top"><table width="100%" border="1" cellpadding="3" cellspacing="0">
      <tr>
        <td width="32%" align="center">DIBUAT</td>
        <td width="34%" align="center">DIPERIKSA</td>
        <td width="34%" align="center">DISAHKAN</td>
        </tr>
      <tr>
        <td height="67" align="center" valign="bottom"><br>
          <br>
          <br>
          STAF ADM. MKTG</td>
        <td align="center" valign="bottom"><br>
          <br>
          <br>
          KABAG. MKTG</td>
        <td align="center" valign="bottom"><br>
          <br>
          <br>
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
            <?php 
		    echo $ds['nama_barang'];  ?>
          </td>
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
	$potpur =$ds['pot_pur'];
								   if($ds['total']=='0' or $potpur=='75000'){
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
          <td align="right" valign="top"><?php  if($selisih>=90){
							  echo number_format($insentive =0);
		  }elseif($selisih>=74){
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
                            ?></td>
          <td align="right" valign="top"><?php echo number_format($selisih,0);?> Hari</td>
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
</html>

