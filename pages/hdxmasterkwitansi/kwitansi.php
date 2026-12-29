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
				  <form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
				  
<table width="100%" class="table table-striped table-bordered table-hover" id="example1">
                                <thead>
                                    <tr>
                   <th width="5%" height="57">No</th>
                   <th width="14%">No DO</th>
                  	<th width="14%">Periode Kerja</th>
                  		<th width="14%">PKS Asal</th>
                  			<th width="14%">Tongkang</th>
                  				<th width="14%">Pendapatan</th>
                  				<th width="14%">Tujuan</th>
                  <th width="13%">Action</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilSitb($aa,$bb) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        <td><a href="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=detailcpo&periode=<? echo $dsn['hdxidsitb']; ?>&num=Semua&a=<?php echo date('Y-01-01'); ?>&b=<?php echo date('Y-12-31'); ?>" style='cursor:pointer; text-decoration:none;'title="View">
                                            <?php echo $dsn['hdxno_sitb']; ?></a></td>
<td><?php echo $dsn['hdxpksasal']; ?></td>
<td><?php echo $dsn['hdxtujuan']; ?></td>
<td><?php echo $dsn['hdxnamatongkang']; ?></td>
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
								<td><?php echo number_format($dsn['hdxpendapatanbersih']); ?></td>
					          <td align="right"><a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['hdxidsitb']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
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
	$periode=$_GET['periode'];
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
				  <form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
				    </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERSITB" id="PROSESFILTERSITB">Cek</button>
						<button type="submit" class="btn btn-primary" name="PROSESFILTERDETAIL" id="PROSESFILTERDETAIL">Detail Data Semua</button>	 
						<a href="#" rel="noopener" onClick="popup_print1()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
						  </div>
			    </form>
					  </div>	  
					  
			 <form id="prosescheck" action="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">	  
<table width="100%" class="table table-striped table-bordered table-hover" id="example5">
    <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden="">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" onClick="toggle(this)" /></th>
                   <th >No</th>
			<th >SITB</th>
                  	<th >Periode Kerja</th>
                  <th>Pendapatan Kotor</th>
                  <th >Total BBM</th>
        
                  <th >BBM Tunai</th>
                  <th >Pribadi</th>
                  <th>Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;

                            foreach($db->tampilMasterKwitansiSitbFilter($aa, $bb, $periode) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                         <td><input type="checkbox" name="idsitb[]" value="<? echo $dsn['idsitb']; ?>"></td>
                                        <td><?php echo $i; ?></td>
	                        <td><a href="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&num=Semua&periode=<? echo $dsn['idsitb']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['no_sitb']; ?></a></td>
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
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
                                    </tr>
										</tfoot>
                              
              </table>
<button type="submit" class="btn btn-primary" name="PROSESCHECK" id="PROSESCHECK">Proses</button>
<? if($periode==NULL){ ?>
<a class="btn btn-primary" href="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&num=Semua&periode=semua&a=<? echo $aa; ?>&b=<? echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View">Detail Semua</a>
<? }else{ ?> 
<a class="btn btn-primary" href="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&num=Semua&periode=<? echo $periode; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View">Detail Semua</a>
<? } ?>

</form>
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
				  <form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
                            <td ><?php echo $nositb=$dsn['hdxno_sitb']; ?></td>    
			                	
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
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
   
	foreach($db->cekPeriodekerja($periode) as $p) {  $sitb=$p['no_sitb'];
}

 
    
 // Tanggal awal
$tanggalAwal = new DateTime($_GET['a']);

// Tanggal akhir
$tanggalAkhir = new DateTime($_GET['b']);

// Hitung selisih tahun dan bulan
$selisihBu = $tanggalAwal->diff($tanggalAkhir)->days;
if($selisihBu<=30){ $selisihBu2='1'; }elseif($selisihBu<=61 && $selisihBu>=31){ $selisihBu2='2'; }elseif($selisihBu<=91 && $selisihBu>=62){ $selisihBu2='3'; }elseif($selisihBu<=120 && $selisihBu>=92){ $selisihBu2='4'; }
elseif($selisihBu<=152 && $selisihBu>=121){ $selisihBu2='5'; }elseif($selisihBu<=181 && $selisihBu>=153){ $selisihBu2='6'; }elseif($selisihBu<=210 && $selisihBu>=182){ $selisihBu2='7'; }
elseif($selisihBu<=240 && $selisihBu>=211){ $selisihBu2='8'; }elseif($selisihBu<=270 && $selisihBu>=241){ $selisihBu2='9'; }elseif($selisihBu<=300 && $selisihBu>=271){ echo '10'; }
elseif($selisihBu<=330 && $selisihBu>=301){ $selisihBu2='11'; }elseif($selisihBu<=365 && $selisihBu>=331){ $selisihBu2='12'; }else{ $selisihBu2='0'; }
$selisihBulan= $selisihBu2;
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
<form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&periode=<? echo $periode; ?>&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					<input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
                  <label class="col-form-label">PILIH DO</label>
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
 	<div class="col-2 select2-primary">
	  	    
  <select id="kendaraan" class="kendaraan related-post form-control select2-primary" name="kendaraan" style="width:100%" multiple>
      <option vaue="" <? if($kendaraan=="Semua"){ ?> selected <? }else{} ?>>Semua</option>
                                                <?php foreach($db->tampilDataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['hdxnama_kendaraan']; ?>" <? if($kendaraan==$kt['hdxnama_kendaraan']){ ?> selected <? }else{} ?>><?php echo $kt['hdxnama_kendaraan']; ?></option>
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
       <?
       $jml=0;
       foreach($db->tampilJumlahSupir($aa,$bb) as $js){
           $jml++;
       } 
       ?>
       
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pendapatan</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2semua($aa,$bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                     <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['jumlahritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?   foreach($db->tampilSparepart2($aa,$bb) as $ds){ echo number_format($sparepart=$ds['sparepart']); } ?></strong></td>
                                    </tr>
                                     <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>TOTAL PINJAMAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($grandpribadi); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI TAMBAHAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($tambahan=($selisihBulan*1000000)*$jml); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>SISA GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($grandgaji=($gaji-$grandpribadi)+$tambahan); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      
                                       <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   
           
      <? }else{?>
          <!-- Periode semua, Kendaraan Pilihan -->
     
         
       <?    ?>
     <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                    <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                          <tbody>
                            <?php
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailPilihan($aa,$bb, $kendaraan) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo $dsn['hdxhargasatuan']; 
                                      $gaji +=($dsn['hdxhargasatuan']*$dsn['jumlahritase'])*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
            </tbody>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
            </tr>
                                     <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>POT. SPARE PART</strong></td>
                                      <td align="right"><strong><?   foreach($db->tampilSparepart($aa,$bb, $kendaraan) as $ds){ echo number_format($sparepart=$ds['sparepart']); } ?></strong></td>
                                    </tr>
                                   
                                     <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($gaji); ?> </strong></td>
                                    </tr>
                                    
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>TOTAL PINJAMAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($grandpribadi); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                       
                                      <td align="right"><strong>GAJI TAMBAHAN</strong></td>
                                      <td align="right"><strong><?php
                           echo number_format($tambahan=$selisihBulan*1000000); ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                       <td align="right">&nbsp;</td>
                                      <td align="right"><strong>SISA GAJI SOPIR</strong></td>
                                      
                                      <td align="right"><strong><?php
                               echo number_format($grandgaji=($gaji-$grandpribadi)+$tambahan);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                       <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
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
                  <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2($periode) as $dsn){
								
                            
                            ?>               
                                     <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['jumlahritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                     <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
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
                                      <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                          echo number_format($grandgaji=$gaji-$grandpribadi);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   


     <?  }else{ ?>
         <!-- Periode Pilihan, Kendaraan Pilihan -->
      
   <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                          
                                foreach($db->tampilMasterKwitansiDetail($periode, $kendaraan) as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            <td><?php echo $dsn['hdxno_sitb']; ?></td>
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['hdxritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxtimbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['hdxritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpendapatankotor']);$grandpendapatankotor +=$dsn['hdxpendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpks']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxgrandtotalbbm']); $grandtotalbbm +=$dsn['hdxgrandtotalbbm'];  ?></td>
                                       <td align="center"><?php echo number_format($dsn['hdxpribadi']); $grandpribadi +=$dsn['hdxpribadi']; ?></td>
                                      <td align="right"><?php echo number_format($dsn['hdxpendapatanbersih']); $total +=$dsn['hdxpendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                               echo number_format($grandgaji=$gaji-$grandpribadi);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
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
      
        <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Pengeluaran sparepart</h4>
              </div>
              <div class="card-body">
                  <? 
          
                  ?>
  
					  
					  
   <? if($periode=='semua'){
      ?>  <!-- Periode semua, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ ?>
       <?

       ?>

                            <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
					<th>Nama Produk</th>
					<th>Harga Satuan</th>
					<th>Qty</th>
					<th>Diskon</th>
					<th>Total</th>
					
                  <th >Grand Total</th>
          

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataPengeluaransparepart($aa, $bb) as $ds){
                               $idpengeluaran=$ds['hdxpengeluaransparepart_id'];
                           $no++; 
                           
                           
								foreach($db->tampilpengeluaranCountGroup($idpengeluaran, $a, $b) as $d){
									$count=$d['count'];
								}
				$count; ?> 

                                 
                                    <tr class="odd gradeX">
                                <td   ><?php echo $no; ?></td>
                                 <td ><? echo $ds['hdxpengeluaransparepart_tanggal']; ?></td>
                                 <td ><? echo $ds['id_hdxkendaraan']; ?></td>
                                        <td ><?  $idsitb=$ds['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                                      <td><? echo $ds['namatoko']; ?></td>
                                          <td   align="left"><?php echo $ds['hdxpengeluaransparepart_keterangan']; ?></td>  
					

                                
							
					<td align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['namasparepart']; echo "</br>"; }
								
								?> </td>
									<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo number_format($c['hdxpengeluaransparepart_harga']); echo "</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_qty']; echo "</br>"; }
								
								?> </td>
								
									<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_diskon']; echo "%</br>"; }
								
								?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){  echo number_format($c['hdxpengeluaransparepart_total']); echo "</br>"; }
								
								?> </td>
					
					
					 <td align="right">Rp. <?php echo number_format($tot=$ds['hdxpengeluaransparepart_grandtotal']); ?></td>
                     
					
   </tr>
                            <?php  $total +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                       <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($total); ?></strong></td>
                               

                                   </tr> 
                                    
                                </tfoot>
              </table>             
           
      <? }else{?>
          <!--  Kendaraan Pilihan -->
     
         
       <?    ?>
                                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >No Kendaraan</th>
                    <th>DO</th>
                    <th >Toko</th>
					<th >keterangan</th>
					<th>Nama Produk</th>
					<th>Qty</th>
					<th>Harga</th>
                  <th >Grand Total</th>
                  

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                          foreach($db->dataPengeluaransparepart2($aa, $bb, $kendaraan) as $d){
 $idpengeluaran=$d['hdxpengeluaransparepart_id'];
                           $no++; ?>         
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $d['hdxpengeluaransparepart_tanggal']; ?></td>
                                <td><? echo $d['id_hdxkendaraan']; ?></td>
                                <td><?  $idsitb=$d['idsitb_hdxsparepart'];
                           foreach($db->detailSitb($idsitb) as $n){ }
                           echo $n['hdxno_sitb']; ?> </td>
                             <td><? echo $d['namatoko']; ?></td>
                                            
					<td align="left"><?php echo $d['hdxpengeluaransparepart_keterangan']; ?></td>
						<td align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['namasparepart']; echo "</br>"; }	?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){ echo $c['hdxpengeluaransparepart_qty']; echo "</br>"; }	?> </td>
					<td  align="left"> <?	foreach($db->tampilpengeluaranGroup($idpengeluaran) as $c){  echo number_format($c['hdxpengeluaransparepart_total']); echo "</br>"; }	?> </td>
                     <td align="right">Rp. <?php echo number_format($tot=$d['hdxpengeluaransparepart_grandtotal']); ?></td>
                             
                                    </tr>
                            <?php  $totall +=$tot;
 } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                       <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                 <td>&nbsp;</td>
                                 <td align="left">&nbsp;<strong>Total</strong></td>
                                 <td>&nbsp;<strong>Rp. <?php echo number_format($totall); ?></strong></td>
                                 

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
                  <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetail2($periode) as $dsn){
								
                            
                            ?>               
                                     <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                         <td><?php echo $dsn['hdxno_sitb']; ?></td>
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td ><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['jumlahritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor']); $grandpendapatankotor +=$dsn['pendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['totalbbm']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm']); $grandtotalbbm +=$dsn['grandtotalbbm']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pribadi']); $grandpribadi +=$dsn['pribadi']; ?></td>
                        
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih']); $total +=$dsn['pendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                     <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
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
                                      <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                          echo number_format($grandgaji=$gaji-$grandpribadi);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
                                    </tr>
			</tfoot>
                              
              </table>
   


     <?  }else{ ?>
         <!-- Periode Pilihan, Kendaraan Pilihan -->
      
   <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th >No</th>
                   <th >No SITB</th>
				
                  	<th >Periode Kerja</th>
                  <th >PKS Asal</th>
                  <th >Tujuan Bongkar</th>
                  <th >Nama Tongkang</th>
                  <th >Nama Sopir</th>
                  <th >No Polisi</th>
                  <th >Ritase</th>
                  <th >Timbangan Netto</th>
                  <th >Harga Satuan</th>
                  <th >Pendapatan Kotor</th>
                  <th >BBM (L)</th>
                  <th >BBM (RP)</th>
                  <th >Pinj. Pribadi</th>
                 <th >Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                      
                          
                                foreach($db->tampilMasterKwitansiDetail($periode, $kendaraan) as $dsn){
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            <td><?php echo $dsn['hdxno_sitb']; ?></td>
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['hdxritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxtimbangannetto']); ?></td>
                                      <td align="center"><?php echo ($dsn['hdxhargasatuan']); 
                                      $gaji +=$dsn['hdxhargasatuan']*$dsn['hdxritase']*1000;
                                      ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpendapatankotor']);$grandpendapatankotor +=$dsn['hdxpendapatankotor']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpks']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxgrandtotalbbm']); $grandtotalbbm +=$dsn['hdxgrandtotalbbm'];  ?></td>
                                       <td align="center"><?php echo number_format($dsn['hdxpribadi']); $grandpribadi +=$dsn['hdxpribadi']; ?></td>
                                      <td align="right"><?php echo number_format($dsn['hdxpendapatanbersih']); $total +=$dsn['hdxpendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
  <tfoot>
       <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                      <td></td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td >&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td>&nbsp;</td>
                                      <td align="right"></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL</strong></td>
                                      <td align="right"><strong><? echo number_format($grandpendapatankotor); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($grandtotalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($grandpribadi); ?></strong></td>
                                      
                                      <td align="right"><strong><? echo number_format($total); ?></strong></td>
              </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                               echo number_format($grandgaji=$gaji-$grandpribadi);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
                                       <td></td>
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
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong>TOTAL PENDAPATAN</strong></td>
                                      <td align="right"><strong><? echo number_format(($total)-($grandgaji+$sparepart+$tpa)); ?></strong></td>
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


  <?  }if($_GET['action'] == 'detailcpo') { 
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
<form id="prosesfilter" action="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&periode=<? echo $periode; ?>&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					<input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
                  <label class="col-form-label">PILIH DO</label>
					<div class="col-sm-2 select2-primary">
					    
 <select class="periode related-post form-control select2-primary"  name="periode[]" multiple>
     <option value="semua" <? foreach ($periode2 as $key => $da) {
        if($da=='semua'){ ?> selected <? }else{} 
            } ?>>Semua</option>
                              <?php foreach($db->tampilMasterKwitansiSitb($aa,$bb) as $si) { ?>  
                                 <option value="<?php echo $si['idsitb']; ?>" 
         <? foreach ($periode2 as $key => $da) {
        if($da==$si['idsitb']){ ?> selected <? }else{} 
            } ?>><?php echo $si['no_sitb']; ?> (<?php echo $si['periodekerja']; ?>)</option>
                                 <?php } ?>
     
                            </select>

 </div><label class="col-form-label">PILIH KENDARAAN</label>
 	<div class="col-sm-2">
  <select id="kendaraan" class="form-control select2" name="kendaraan" style="width:50%">
      <option vaue="">Semua</option>
                                                <?php foreach($db->tampilDataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['hdxnama_kendaraan']; ?>" <? if($kendaraan==$kt['hdxnama_kendaraan']){ ?> selected <? }else{} ?>><?php echo $kt['hdxnama_kendaraan']; ?></option>
                                                <?php } ?>
        </select>
                                            
	  </div>
	  
	  
						  <div class="col-sm-2">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER2" id="PROSESFILTER2">Proses</button>
						 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
					
							 
						  </div>

    </form>
			  </div>	  
					  
					  

   <!-- Periode pilihan, Kendaraan Semua -->
      <?
       if($kendaraan=='Semua'){ 

       ?>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%">No</th>
					<th width="14%">No DO</th>
						<th width="14%">Tanggal</th>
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
                      
                             foreach($db->tampilMasterKwitansiDetailCPO($periode) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td><?php echo $dsn['hdxno_sitb']; ?></td>
					<td><?php echo $dsn['hdxtanggal']; ?></td>
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['jumlahritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxhargasatuan']); ?></td>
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
                          echo number_format($gaji=$totalritase*$dsn['hdxhargasatuan']*1000);
                           
                             
                            ?> </strong></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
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
                                        <td><?php echo $i; ?></td>
                                        
                                            
				
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
					          <td width="13%"><?php echo $dsn['hdxpksasal']; ?></td>
					          <td ><?php echo $dsn['hdxtujuan']; ?></td>
                                      <td><?php echo $dsn['hdxnamatongkang']; ?></td>
                                      <td><?php echo $namasopir=$dsn['hdxnamasopir']; ?></td>
                                      <td><?php echo $dsn['hdxnopolisi']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['hdxritase']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxtimbangannetto']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxhdxhargasatuan']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpendapatankotor']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxpks']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['hdxgrandtotalbbm']); ?></td>
                                      <td align="right"><?php echo number_format($dsn['hdxpendapatanbersih']); $total +=$dsn['hdxpendapatanbersih']; ?></td>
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
                                      <td align="right"><strong>GAJI SOPIR</strong></td>
                                      <td align="right"><strong><?php
                               echo number_format($gaji=$totalritase*$dsn['hdxhargasatuan']*1000);
                           
                             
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
   
   
  ?>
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

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? }
if(isset($_POST['PROSESCHECK'])) {
			$r = $_POST['idsitb'];
foreach ($r as $nomor=>$nilai)
{
    $ss=implode(', ',$r);
}
           $sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));                            ?>

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&periode=<? echo $ss; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? }
if(isset($_POST['PROSESFILTERSITB'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? 
}if(isset($_POST['PROSESFILTERDETAIL'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=detail&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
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

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&periode=<? echo $period; ?>&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
			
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

				<script>document.location.href='index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansi&action=cpo&periode=<? echo $period; ?>&num=<? echo $kendaraan; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
			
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxreservasi&p=cancelreservasi',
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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=deleteSitb',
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
window.open('pages/hdxmasterkwitansi/print.php?&periode=<? echo $periode; ?>&num=<? echo $kendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
	function popup_print1(){
window.open('pages/hdxmasterkwitansi/print1.php?&periode=<? echo $periode; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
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
    
    
  $(document).ready(function() {
    $('#table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
exportOptions: {
                    columns: [ 0,1,5,6 ]
                },
                message: 'DATA MASTER KWITANSI CPO',
 
 customize: function ( win ) { $(win.document.body) .css( 'font-size', '10pt' ) .prepend( '' ); $(win.document.body).find( 'table' ) .addClass( 'compact' ) .css( 'font-size', 'inherit' ); }
                
            }
        ]
    } );
} );
    </script>
    <script language="JavaScript">
function toggle(source) {
  checkboxes = document.getElementsByName('idsitb[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
<script type="text/javascript">
        $(document).ready(function() {
            $('.kendaraan').select2();
        });
       
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    });
    
    
    </script>
