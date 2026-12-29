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
                <h4 class="card-title">Laporan <strong>Restaurant</strong></h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=laporan&p=laporanrestaurant&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
			    <hr>
			<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                      <th width="15%">Invoice</th>
                   <th width="13%">Tanggal Transaksi</th>
				<th width="17%">Nama Customer</th>
				<th width="12%">Nama</th>
				<th width="11%">Qty</th>
				<th width="16%">Harga</th>
                  	<th width="16%">Total</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            foreach($db->tampilDatarestaurant($aa,$bb) as $dsn){
								$id=$dsn['transresto_id'];
								foreach($db->tampilRestoCount($id, $aa, $bb) as $d){
								}
								$count =$d['count'];
                            ?>               
                    <tr class="odd gradeX">
                    <td rowspan="<?php echo $count; ?>"><?php echo $dsn['transresto_id'];  ?> </td>
                    <td rowspan="<?php echo $count; ?>" align="left" ><? echo date('Y-m-d', strtotime($dsn['transresto_tanggal'])); ?></td>                  
					<td rowspan="<?php echo $count; ?>" align="left" ><?php echo $dsn['transresto_nama']; ?></td>
<? foreach($db->tampilDatarestaurantdetail($id) as $dd){
							 ?>
					  <td ><? echo $dd['menuresto_nama']; ?></td>
						<td><? echo $dd['transrestodetail_qty']; ?></td>
						<td>Rp. <? echo number_format($dd['transrestodetail_harga']); ?></td>
						<td>Rp. <? echo  number_format($dd['transrestodetail_qty']*$dd['transrestodetail_harga']); ?></td>
					 </tr>
                    <? $total +=$dd['transrestodetail_qty']*$dd['transrestodetail_harga']; ?>
                  
                            <?php }?><tr class="odd gradeX">
                      <td colspan="5">&nbsp;</td>
                      <td><strong>Total</strong></td>
                      <td><strong>Rp. <? echo number_format($dsn['transresto_total']); ?></strong></td>
                    </tr>
                          
                            <? } ?>
									  <tr class="odd gradeX">
                              <td colspan="5">&nbsp;</td>
                              <td><strong>Grand Total</strong></td>
                              <td><strong>Rp. <? echo number_format($total); ?></strong></td>
                            </tr> 
                                </tbody>
              </table>
                <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
				  
				
			<p>&nbsp;</p>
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

				<script>document.location.href='index.php?f=laporan&p=laporanrestaurant&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

<? } ?>
	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/laporan/laporanrestaurant-print.php?a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>