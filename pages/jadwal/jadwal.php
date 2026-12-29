<?php

include("proses.php");
$db=new proses();

?>
 
    <?php 
    //=================================  =================================
if($_GET['action'] == 'jadwalshift') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;
    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Jadwal Shift <? echo $aa; ?> - <? echo $bb; ?></h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=jadwal&p=jadwal&action=jadwalshift&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
				  <table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="2%">Tanggal</th>
						<? foreach($db->tampilKaryawan() as $tp){ ?>
			
                      <th width=""><? echo $tp['firstname']; ?> </th>
						   <? } ?>
					  </tr>
                    </thead>
                    <tbody>
						<?php
					while (strtotime($aa) <= strtotime($bb)) {
						$date=$aa;
								
                            ?> 
                    <tr>
                      <td><? echo date('M-d', strtotime($aa)); ?></td>
						<? foreach($db->tampilKaryawan() as $tp){ ?>
                    
                      <td>  <? $idkaryawan=$tp['id_karyawan']; ?> <? 
						foreach($db->tampilDetailkaryawan($idkaryawan, $date) as $dt){ 
							echo $dt['jadwal_jam'];
						
							
							} 
											  
						 
						  ?>
					  
					  </d>
                
<? } ?>
                                            </tr>

                    <? $aa = date ("Y-m-d", strtotime("+1 day", strtotime($aa))); }  ?>
				  
                    </tbody>
				<tfoot>
				</tfoot>
                  </table>
			  <a href="#" rel="noopener" onClick="popup_lamahari()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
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
			$marketplace=$_POST['marketplace'];
                                       ?>

				<script>document.location.href='index.php?f=jadwal&p=jadwal&action=jadwalshift&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>


<? } if(isset($_POST['PROSESFILTER2'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
		$marketplace=$_POST['marketplace'];
                                       ?>

				<script>document.location.href='index.php?f=laporan&p=laporanhotel&action=rupiah&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&reg=<? echo $marketplace;?>';</script>
<? } ?>

	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_lamahari(){
window.open('pages/laporan/laporanhotel-lamahari.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
		function popup_rupaih(){
window.open('pages/laporan/laporanhotel-rupiah.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>