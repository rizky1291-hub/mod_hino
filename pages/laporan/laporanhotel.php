<?php

include("proses.php");
$db=new proses();

?>
 
    <?php 
    //=================================  =================================
if($_GET['action'] == 'lamahari') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;
$reg=$_GET['reg'];
    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Laporan <strong>Hotel</strong> (Lama Hari)</h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=laporan&p=laporanhotel&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" ><select id='marketplace' name='marketplace' class="form-control" >
							  <?  foreach($db->tampilMarketplace() as $mrk){  ?>
                			<option value='<? echo $mrk['marketplace_id'];?>' <? if($reg==$mrk['marketplace_id']){ ?> selected <? } ?> ><? echo $mrk['marketplace_nama']; ?></option>
						  <? } ?>
							  </select >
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
						<? foreach($db->tampilTipekamar() as $tp){ ?>
			
                      <th width=""><? echo $tp['tipekamar_nama']; ?> </th>
						   <? } ?>
						<th> Total</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
					while (strtotime($aa) <= strtotime($bb)) {
						$date=$aa;
								
                            ?> 
                    <tr>
                      <td><? echo date('M-d', strtotime($aa)); ?></td>
						<? foreach($db->tampilTipekamar() as $tp){ ?>
                    
                      <td>  <? $idtipekamar=$tp['tipekamar_id']; ?> <? foreach($db->tampilDetailkamar($idtipekamar, $date, $reg) as $dt){ 
							echo number_format($lamahari=$dt['reservasikamar_lamahari']);
						
							
							} 
									$totlamahari +=$lamahari			  
						 
						  ?>
					  
					  </d>
                
<? } ?>
						  
                      <td><? foreach($db->tampilDetailkamarbydate($date, $reg) as $dd){ }
						 echo number_format($dd['reservasikamar_lamahari']);
							
						  ?></td>
                      </tr>

                    <? $aa = date ("Y-m-d", strtotime("+1 day", strtotime($aa))); }  ?>
				  
                    </tbody>
				<tfoot>
					<tr>
      <td><strong>Total</strong></td>
	<? foreach($db->tampilTipekamar() as $tp){ ?>
      <td><strong>
        <?$idtipekamar=$tp['tipekamar_id']; foreach($db->tampilTotTipekamar($idtipekamar,  $aaa, $bbb, $reg) as $tot){ echo number_format($tot['reservasikamar_lamahari']);  } ?> 
        </strong></td>
	<? } ?>
      <td><strong><? echo number_format($totlamahari); ?></strong></td>
    </tr>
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
if($_GET['action'] == 'rupiah') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;
	$reg=$_GET['reg'];

    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Laporan <strong>Hotel</strong> (Rupiah)</h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=laporan&p=laporanhotel&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" ><select id='marketplace' name='marketplace' class="form-control" >
							  <?  foreach($db->tampilMarketplace() as $mrk){  ?>
                			<option value='<? echo $mrk['marketplace_id'];?>' <? if($reg==$mrk['marketplace_id']){ ?> selected <? } ?> ><? echo $mrk['marketplace_nama']; ?></option>
						  <? } ?>
							  </select >
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER2" id="PROSESFILTER2">Cek</button>
						
							 
			      </div>
				  </div>
					
			  </form>
			    <hr>
				  <table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="2%">Tanggal</th>
						<? foreach($db->tampilTipekamar() as $tp){ ?>
			
                      <th width=""><? echo $tp['tipekamar_nama']; ?> (Rp)</th>
						   <? } ?>
						<th> Total (Rp)</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
					while (strtotime($aa) <= strtotime($bb)) {
						$date=$aa;
								
                            ?> 
                    <tr>
                      <td><? echo date('M-d', strtotime($aa)); ?></td>
						<? foreach($db->tampilTipekamar() as $tp){ ?>
                    
                      <td>  <? $idtipekamar=$tp['tipekamar_id']; ?> <? 
                      if($reg==0){ }else{
                      	foreach($db->tampilDetailextrabed($idtipekamar, $date, $reg) as $et){ 
                          $extrabed=$et['extrabed'];
							} 
                      }
                      foreach($db->tampilDetailkamar($idtipekamar, $date, $reg) as $dt){ 
                          if($reg==0){
                          $komisi= ($dt['komisi']/100)*$dt['reservasikamar_total'];
							echo number_format($lamahari=(($dt['reservasikamar_total']-$komisi)-$dt['diskon']));
                          }else{
                              $komisi= ($dt['komisi']/100)*($dt['reservasikamar_total']+$extrabed);
							echo number_format($lamahari=((($dt['reservasikamar_total']+$extrabed)-$komisi)-$dt['diskon']));
                          }
						
							} 
							
									$totlamahari +=$lamahari			  
						 
						  ?>
					  
					  </d>
                
<? } ?>
						  
                      <td><? 
                      if($reg==0){ }else{
                      foreach($db->tampilDetailkamarbydateextrabed($date, $reg) as $ed){ }
	                  $extrabed2=$ed['extrabed'];
                      }
                      foreach($db->tampilDetailkamarbydate($date, $reg) as $dd){ }
                      if($reg==0){
	 $komisi2= ($dd['komisi']/100)*$dd['reservasikamar_total'];
								echo number_format(($dd['reservasikamar_total']-$komisi2)-$dd['diskon']);
								
                      }else{
                          $komisi2= ($dd['komisi']/100)*($dd['reservasikamar_total']+$extrabed2);
								echo number_format((($dd['reservasikamar_total']+$extrabed2)-$komisi2)-$dd['diskon']);
                      }
					
						  ?></td>
                      </tr>

                    <? $aa = date ("Y-m-d", strtotime("+1 day", strtotime($aa))); }  ?>
				  
                    </tbody>
				<tfoot>
					<tr>
      <td><strong>Total</strong></td>
	<? foreach($db->tampilTipekamar() as $tp){ ?>
      <td><? $idtipekamar=$tp['tipekamar_id']; 
      if($reg==0){
      }else{
      foreach($db->tampilTotTipekamarextrabed($idtipekamar,  $aaa, $bbb, $reg) as $eot){ 
    $extrabed3=$eot['extrabed']; }
      }
      foreach($db->tampilTotTipekamar($idtipekamar,  $aaa, $bbb, $reg) as $tot){ 

          }
                    if($reg==0){
      $komisi3= ($tot['komisi']/100)*$tot['reservasikamar_total'];
      echo number_format(($tot['reservasikamar_total']-$komisi3)-$tot['diskon']); 
          }else{
              $komisi3= ($tot['komisi']/100)*($tot['reservasikamar_total']+$extrabed3);
      echo number_format((($tot['reservasikamar_total']+$extrabed3)-$komisi3)-$tot['diskon']); 
      
      } ?> </td>
	<? } ?>
      <td><? echo number_format($totlamahari); ?></td>
    </tr>
				</tfoot>
                  </table>
			  <a href="#" rel="noopener" onClick="popup_rupaih()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

<? }      	
if($_GET['action'] == 'extra') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];

	$aaa=$aa;
	$bbb=$bb;
	$reg=$_GET['reg'];

    ?>
<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Laporan <strong>Extra</strong></h4>
              </div>
              <div class="card-body">
			    <form id="prosesfilter" action="index.php?f=laporan&p=laporanhotel&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" ><select id='marketplace' name='marketplace' class="form-control" >
							  <?  foreach($db->tampilMarketplace() as $mrk){  ?>
                			<option value='<? echo $mrk['marketplace_id'];?>' <? if($reg==$mrk['marketplace_id']){ ?> selected <? } ?> ><? echo $mrk['marketplace_nama']; ?></option>
						  <? } ?>
							  </select >
				  </div>
				  <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER3" id="PROSESFILTER3">Cek</button>
						
							 
			      </div>
				  </div>
					
			  </form>
			    <hr>
				  <table  class="table table-bordered table-striped" width="100%">
                    <thead>
                    <tr>
                      <th width="2%">Tanggal</th>
					
			
                      <th width="">Extrabed</th>
                      <th width="">Sarapan</th>
                      <th width="">Early Checkin</th>
                      <th width="">Late Checkout</th>
						  
						<th> Total (Rp)</th>
                      </tr>
                    </thead>
                    <tbody>
						<?php
					while (strtotime($aa) <= strtotime($bb)) {
						$date=$aa;
								
                            ?> 
                    <tr>
                      <td><? echo date('M-d', strtotime($aa)); ?></td>
						
                    
                      <td> <? foreach($db->tampilExtrabed($date, $reg) as $eb){ echo number_format($eb['extrabed']); } $extrabed+=$eb['extrabed'];?></td>
                     <td><? foreach($db->tampilSarapan($date, $reg) as $sr){ echo number_format($sr['sarapan']); } $sarapan+=$sr['sarapan']; ?></td> 
                    <td><? foreach($db->tampilEarly($date, $reg) as $er){ echo number_format($er['early']); } $early+=$er['early']; ?></td>
                    <td><? foreach($db->tampilLate($date, $reg) as $lt){ echo number_format($lt['late']); } $late+=$lt['late']; ?></td>
						  
                      <td><? foreach($db->tampilextrabydate($date, $reg) as $ed){ echo number_format($ed['extrabydate']); } ?></td>
                      </tr>

                    <? $aa = date ("Y-m-d", strtotime("+1 day", strtotime($aa)));  } ?>
				  
                    </tbody>
				<tfoot>
					<tr>
      <td><strong>Total</strong></td>
</td>

      <td><? echo number_format($extrabed); ?></td>
      <td><? echo number_format($sarapan); ?></td>
      <td><? echo number_format($early); ?></td>
      <td><? echo number_format($late); ?></td>
      <td><? echo number_format($total=$extrabed+$sarapan+$early+$late); ?></td>
    </tr>
				</tfoot>
                  </table>
			  <a href="#" rel="noopener" onClick="popup_extra()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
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

				<script>document.location.href='index.php?f=laporan&p=laporanhotel&action=lamahari&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&reg=<? echo $marketplace;?>';</script>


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
<? } if(isset($_POST['PROSESFILTER3'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
		$marketplace=$_POST['marketplace'];
                                       ?>

				<script>document.location.href='index.php?f=laporan&p=laporanhotel&action=extra&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&reg=<? echo $marketplace;?>';</script>
<? } ?>

	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_lamahari(){
window.open('pages/laporan/laporanhotel-lamahari.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
		function popup_rupaih(){
window.open('pages/laporan/laporanhotel-rupiah.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
		function popup_extra(){
window.open('pages/laporan/laporanhotel-extra.php?&a=<? echo $aaa; ?>&b=<? echo $bbb;?>&reg=<? echo $reg; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>