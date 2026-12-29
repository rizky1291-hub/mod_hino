<?php

include("proses.php");
$db=new proses();

?>
 
    <?php 
    //=================================  =================================
if($_GET['action'] == '') { 
	$a=$_GET['a'];
	$aa=date('Y-m-d', strtotime('-1 days', strtotime($a)));

    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Laporan Estimasi Sarapan</h4>
              </div>
              <div class="card-body">
				   <form id="prosesfilter" action="index.php?f=laporan&p=laporansarapanharian&a=<? echo $a;?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text"  name="tanggal" id="tanggal" readonly="readonly" data-target="#tanggal" data-toggle="datetimepicker" class="form-control datetimepicker-input"  value="<? echo date($a); ?>" >
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
					<p>&nbsp;</p>
						
							 
				    </div>
					
			  </form>
<table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="4%">No</th>
                      <th width="60%">No kamar</th>
                      <th width="36%">Jumlah</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
	
					foreach($db->estimasiSarapan($aa) as $d){ 
								$no++;
                            ?> 
                    <tr>
                      <td><? echo $no; ?></td>
                      <td><? echo $d['reservasibiaya_nokamar']; ?></td>
                      <td><? echo $qty=$d['reservasibiaya_qty']; ?></td>
                      </tr>

                    <? $qtysarapan +=$qty; }  ?>
						                    <tr>
                      <td>&nbsp;</td>
                      <td align="right"><strong>Estimasi Sarapan</strong></td>
                      <td><strong><? echo $qtysarapan; ?></strong></td>
                    </tr>
                    </tbody>
                  </table>
<a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<? }      	
if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['tanggal'];
			
                                       ?>

				<script>document.location.href='index.php?f=laporan&p=laporansarapanharian&a=<? echo $sortir;?>';</script>
<? } ?>	
	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/laporan/laporansarapanharian-print.php?a=<? echo $a; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>
	