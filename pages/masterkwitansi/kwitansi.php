<?php

include("proses.php");
$db=new proses();

?>

    
<?  if($_GET['action'] == '') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$year=2023;
    ?>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Data Master Kwitansi</h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
				    </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							 
						  </div>
			    </form>
					  </div>	  
				  
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%" height="57">No</th>
                   <th width="14%">No Sitb</th>
			
                  	<th width="14%">Periode Kerja</th>
                  <th width="13%">Action</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilSitbtgl($aa, $bb) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        <td><a href="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=kwitansi&periode=<? echo $dsn['idsitb']; ?>&num=Semua&a=<?php echo date('Y-01-01'); ?>&b=<?php echo date('Y-12-31'); ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['no_sitb']; ?></a></td>

								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td align="right"><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idsitb']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
                                <tfoot>
										</tfoot>
                              
              </table>

              </div>
            </div>
          </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


<? } if($_GET['action'] == 'sitb') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    ?>
   

   

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Data Master Kwitansi SITB</h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=sitb&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
				    </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERSITB" id="PROSESFILTERSITB">Cek</button>
						<button type="submit" class="btn btn-primary" name="PROSESFILTERDETAIL" id="PROSESFILTERDETAIL">Detail Data Semua</button>	 
						  </div>
			    </form>
					  </div>	  
				  
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
			<th width="14%">SITB</th>
                  	<th width="14%">Periode Kerja</th>
                  <th>Pendapatan Kotor</th>
                  <th width="13%">Total BBM</th>
        
                  <th width="9%">BBM Tunai</th>
                  <th width="9%">Pribadi</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilMasterKwitansiSitb($aa, $bb) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
	                        <td><a href="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=cpo&num=Semua&periode=<? echo $dsn['idsitb']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['no_sitb']; ?></a></td>
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo number_format($dsn['totalpendapatankotor']); ?></td>
					          <td ><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td><?php echo number_format($dsn['totalbbmtunai']); ?></td>
                                      <td><?php echo number_format($dsn['totalpribadi']); ?></td>

                                      <td align="right"><?php echo number_format($dsn['totalpendapatanbersih']); $total +=$dsn['totalpendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
                                <tfoot>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>

                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>

              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

<? } if($_GET['action'] == 'detail') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    ?>
   

   

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Data Master Kwitansi SITB Detail</h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=sitb&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
				    </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERDETAIL" id="PROSESFILTERDETAIL">Cek</button>
						<button type="submit" class="btn btn-primary" name="PROSESFILTERSITB" id="PROSESFILTERSITB">Summery SITB</button>	 
						  </div>
			    </form>
					  </div>	  
				  
 <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				    <th width="14%">SITB</th>
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                                    <?php
                            $i=1;
                            foreach($db->tampilMasterKwitansiSitb($aa, $bb) as $d){
                                 $cou=1;
                                foreach($db->countSitb($nositb) as $c){ $cou++; }
                                
                                ?>
                            
                                <?
                            }
						
                            ?>     
                            <?php
                            
                      
                             foreach($db->tampilSitbDetail($aa, $bb) as $dsn){  ?>               
                                    <tr class="odd gradeX">
                                        
                                        
                             <td ><?php echo $i; ?></td>
                            <td ><?php echo $nositb=$dsn['no_sitb']; ?></td>    
			                	
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart2($aa,$bb) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji=$totalritase*270000);
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>

              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


  <?  }if($_GET['action'] == 'cpo') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];
    $periode=preg_replace("/semua,/","", $_GET['periode']);
   
	foreach($db->cekPeriodekerja($periode) as $p) { $sitb=$p['no_sitb']; }
 

 
    ?>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Kwitansi Angkutan CPO</h4>
              </div>
              <div class="card-body">
                  <? 
                  
                  $periode2=explode(', ', $periode); 
                  ?>
<form id="prosesfilter" action="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=cpo&periode=<? echo $periode; ?>&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					<input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
                  <label class="col-form-label">PILIH SITB</label>
					<div class="col-sm-2 select2-primary">
					    
 <select class="periode related-post form-control select2-primary"  name="periode[]" multiple>
     <option value="semua" <? foreach ($periode2 as $key => $da) {
        if($da=='semua'){ ?> selected <? }else{} 
            } ?>>Semua</option>
                              <?php foreach($db->tampilMasterKwitansiSitb($aa,$bb) as $si) { ?>  
                                 <option value="<?php echo $si['idsitb']; ?>" 
         <? foreach ($periode2 as $key => $da) {
        if($da==$si['idsitb']){ ?> selected <? }else{} 
            } ?>
                                 
                                 
                                 ><?php echo $si['no_sitb']; ?> (<?php echo $si['periodekerja']; ?>)</option>
                                 <?php } ?>
     
                            </select>

 </div><label class="col-form-label">PILIH KENDARAAN</label>
 	<div class="col-sm-2">
  <select id="kendaraan" class="form-control select2" name="kendaraan" style="width:50%">
      <option vaue="">Semua</option>
                                                <?php foreach($db->tampilDataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['id_kendaraan']; ?>" <? if($kendaraan==$kt['id_kendaraan']){ ?> selected <? }else{} ?>><?php echo $kt['nama_kendaraan']; ?></option>
                                                <?php } ?>
        </select>
                                            
	  </div>
	  
	  
						  <div class="col-sm-2">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER2" id="PROSESFILTER2">Proses</button>
						 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
					
							 
						  </div>

    </form>
			  </div>	  
					  
					  
   <? if($periode=='semua'){
      ?>  <!-- Periode semua, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ ?>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2semua($aa,$bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?i=hino&di=dhino&f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart2($aa,$bb) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   
           
      <? }else{?>
          <!-- Periode semua, Kendaraan Pilihan -->
     
         
       <?    ?>
     <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja </th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
           
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                          <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailPilihan($aa,$bb, $kendaraan) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?i=hino&di=dhino&f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
            </tbody>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
            </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                    
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart($aa,$bb, $kendaraan) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      
                                      <td align="right"><strong><?php
                              echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>           
           
    <?   }
       
   }else{
        ?>  <!-- Periode pilihan, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ 

       ?>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2($periode) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?i=hino&di=dhino&f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right"></td>
                                      <td align="right"><?php $perawal=$dsn['periodekerja_awal'];  $perakhir=$dsn['periodekerja_akhir']; ?></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php
                            foreach($db->tampilSparepart22($periode) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   


     <?  }else{ ?>
         <!-- Periode Pilihan, Kendaraan Pilihan -->
      
   <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                          
                                foreach($db->tampilMasterKwitansiDetail($periode, $kendaraan) as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?i=hino&di=dhino&f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['ritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pks']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?php $perawal=$dsn['periodekerja_awal']; $perakhir=$dsn['periodekerja_akhir']; ?><?php
                            foreach($db->tampilSparepart11($periode, $kendaraan) as $ds){
                              echo number_format($sparepart=$ds['sparepart']);
                            }
                            ?> <strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                              echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>     
        
  <?      
       }
   }
   
  ?>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


  <?  }if($_GET['action'] == 'kwitansi') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];
    $periode=preg_replace("/semua,/","", $_GET['periode']);
   
	foreach($db->cekPeriodekerja($periode) as $p) { }
 $sitb=$p['no_sitb'];

 
    ?>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Kwitansi Angkutan CPO</h4>
              </div>
              <div class="card-body">
                  <? 
                  
                  $periode2=explode(', ', $periode); 
                  ?>
	  
					  
					  
   
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
				
                  	<th width="14%">Periode Kerja</th>
                  <th>PKS Asal</th>
                  <th width="13%">Tujuan Bongkar</th>
                  <th width="14%">Nama Tongkang</th>
                  <th width="9%">Nama Sopir</th>
                  <th width="9%">No Polisi</th>
                  <th width="13%">Ritase</th>
                  <th width="13%">Timbangan Netto</th>
                  <th width="13%">Harga Satuan</th>
                  <th width="13%">Pendapatan Kotor</th>
                  <th width="13%">BBM (L)</th>
                  <th width="13%">BBM (RP)</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailK($periode) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><a href="index.php?i=hino&di=dhino&f=dashboard&p=dashboard&action=&a=<?php echo $aa; ?>&b=<?php echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $i; ?></a></td>
                                        
                                            
				
								<td><?php echo $dsn['periodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal']; ?></td>
					          <td ><?php echo $dsn['tujuan']; ?></td>
                                      <td><?php echo $dsn['namatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir']; ?></td>
                                      <td><?php echo $dsn['nopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['ritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><strong></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                     
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. TPA</strong></td>
                                      <td align="right"><strong><? echo number_format($tpa='30000'); ?></strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji=$totalritase*270000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($gaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   
    
              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

	
<? } 
if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? }
if(isset($_POST['PROSESFILTERSITB'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=sitb&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? 
}if(isset($_POST['PROSESFILTERDETAIL'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=detail&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? 

}if(isset($_POST['PROSESFILTER2'])) {
$period=implode(', ',$_POST['periode']);
$sortir=$_POST['sortir2'];
			$kendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=cpo&periode=<? echo $period; ?>&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
			
 <? } if(isset($_POST['PROSESFILTERDS'])) {
$period=$_POST['periode'];
$sortir=$_POST['sortir2'];
			$kendaraan = $_POST['kendaraan'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=cpo&periode=<? echo $period; ?>&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
			
 <? } ?>


 <script>
   function cancel(id) {
     $( "#dialog-cancel" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?i=hino&di=dhino&f=reservasi&p=cancelreservasi',
	                data: {id : id},
	                type: 'POST',
	                success : function(data){
	                    $( "#dialog-cancel" ).dialog( "close" );
	                    location.reload();                 
	                }
	            });
			},
			No: function() {
				$( this ).dialog( "close" );
				}
			}
		});
    }
	 </script>
	 <script>
   function hapus(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?i=hino&di=dhino&f=masterkwitansi&p=deleteSitb',
	                data: {id : id},
	                type: 'POST',
	                success : function(data){
	                    $( "#dialog-confirm" ).dialog( "close" );
	                    location.reload();                 
	                }
	            });
			},
			No: function() {
				$( this ).dialog( "close" );
				}
			}
		});
    }
	 </script>
	 <script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/masterkwitansi/print.php?&periode=<? echo $periode; ?>&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
</script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.periode').select2();
        });
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
  
    </script>
