<?php

include("proses.php");
$db=new proses();

?>

   <?php 

    if($_GET['action'] == '') {
		$today=date('Y-m-d');
					$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    ?>
   

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">PENGELUARAN LAUNDRY</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
			
			<div class="card-body">
					<form id="prosesfilter" action="index.php?f=laporan&p=pengeluaranlaundry&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" >
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
						
							 
				    </div>
					
			  </form>
					</br>
			</div>
		
				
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
<a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
			</div>
			

	<?php

        //============================ ELSE IF ============================
        }
      
		if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=laporan&p=pengeluaranlaundry&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? } ?>		

				
	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/laporan/pengeluaranlaundry-print.php?a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>
