<?php

include("proses.php");
$db=new proses();

?>
    <?php 
    //=================================  =================================
if($_GET['action'] == '') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    ?>

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Data Transaksi Laundry</h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?f=laundry&p=datalaundry&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" >
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
						
							 
				    </div>
					  </div>
					
			  </form>
<table class="table table-striped table-bordered table-hover" id="example1">
                                <thead>
                                    <tr>
                   <th width="11%">Id Transaksi</th>
                   <th width="19%">Tanggal Transaksi</th>
                   <th width="19%">Tanggal Selesai</th>
				<th width="19%">Nama Customer</th>
                  	<th width="20%">Total</th>
                  <th width="11%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDatalaundry($aa, $bb) as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?f=laundry&p=laundry&num=<? echo $dsn['translaundry_id']; ?>&action=" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['translaundry_id']; ?></a></td>
                                        <td align="left"><? echo $dsn['translaundry_tanggal']; ?></td>
                                        <td align="left"><? echo $dsn['translaundry_tanggal']; ?></td>
                                        
                                            
					<td align="left"><?php echo $dsn['translaundry_nama']; ?></td>
								<td><?php echo $dsn['translaundry_total']; ?></td>
					          <td align="center">
                                  <? if($dsn['translaundry_status']=='1'){ ?> <span class="badge badge-success">Lunas</span> <? }else{ ?> <span class="badge badge-danger">Belum Lunas</span> <? } ?></td>
                                    </tr>
                            <?php } ?>
                                </tbody>
              </table>

              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
<? } 
      	if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=laundry&p=datalaundry&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? } ?>	