<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();

$a=$_GET['a'];
$aa=date('Y-m-d', strtotime('-1 days', strtotime($a)));
foreach($db->viewProfile() as $pr){
			 } 


	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;


    ?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $pr['profile_nama']; ?> | Pengeluaran Laundry</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body>

<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-12">
        

<table width="100%" border="0">
  <tbody>
    <tr>
		<td width="12%" rowspan="4"><img src="../../<? echo $pr['profile_url']; ?>" width="100px" height="100px" /></td>
      <td colspan="2"><h2 class="page-header"> <? echo $pr['profile_nama']; ?></h2></td>
      </tr>
    <tr>
      <td width="9%">Alamat</td>
      <td width="79%">: <? echo $pr['profile_alamat']; ?></td>
    </tr>
    <tr>
      <td>No Telp.</td>
      <td>: <? echo $pr['profile_notelp']; ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td>: <? echo $pr['profile_email']; ?></td>
    </tr>
  </tbody>
</table>

<hr>		
		  Pengeluaran Laundry Tanggal : <? echo $aa; ?> s/d <? echo $bb; ?>
		  <hr>
				
				
			<table class="table table-striped table-bordered table-hover" width="100%" id="">
                                <thead>
                                    <tr>
                                      <th width="4%">No</th>
                                      <th width="13%">Tanggal</th>
                                        <th width="19%">Jenis pengeluaran</th>
<th width="30%">keterangan</th>
                  					<th width="5%">Qty</th>
                  <th>Harga</th>
                  <th width="9%">Total</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->dataPengeluaranlaundry($aa, $bb) as $dsn){
								
								$no++;
                            ?>               
                                    <tr class="odd gradeX">
                                      <td><?php echo $no; ?></td>
                                      <td><? echo $dsn['pengeluaranlaundry_tanggal']; ?></td>
                                        <td><?php echo $dsn['pengeluaranlaundry_jenis']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['pengeluaranlaundry_keterangan']; ?></td>
					
					<td><?php echo $dsn['pengeluaranlaundry_qty']; ?></td>

                                      
                                      <td width="10%">Rp. <?php echo number_format($dsn['pengeluaranlaundry_harga']); ?></td>
                                      <td align="center">Rp. <?php echo number_format($tot=$dsn['pengeluaranlaundry_harga']*$dsn['pengeluaranlaundry_qty']); ?></td>
                                    </tr>
									  <?php $total +=$tot;
							
							} 
									
									?>
									<tfoot>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="left">&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td><strong>Total</strong></td>
                                      <td align="center"><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                      </tr>
										</tfoot>
                          
                                </tbody>
              </table>      
<script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>
				
