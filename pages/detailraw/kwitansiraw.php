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
                <h4 class="card-title">Data Master Kwitansi RAW</h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?f=detailraw&p=kwitansiraw&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
	
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
				    </div>
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							 
						  </div>
			 
					  </div>	  
				  <a href="index.php?f=detailraw&p=kwitansiraw&action=merger&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary" >MERGER DATA</a>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%" height="57">No</th>
                   <th >No Sitb</th>
			
                  	<th >Periode Kerja</th>
                  	<th >PKS</th>
                  		<th >Tujuan</th>
                  		<th >Tongkang</th>
                  		<th >Timbangan</th>
                  			<th >Pendapatan Kotor</th>
                  			<th >BBM</th>
                  			<th >Pinjaman</th>
                  				<th >Pendapatan Bersih</th>
                  <th >Action</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilSitbtglsum($aa, $bb) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        <td><a href="index.php?f=dataraw&p=importraw&action=detailraw&id=<? echo $dsn['idsitb_raw']; ?>&a=<?php echo date('Y-01-01'); ?>&b=<?php echo date('Y-12-31'); ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['no_sitb_raw']; ?></a></td>

								<td><?php echo $dsn['periodekerja_raw']; ?></td>
								<td><?php echo $dsn['pksasal_raw']; ?></td>
								<td><?php echo $dsn['tujuan_raw']; ?></td>
								<td><?php echo $dsn['namatongkang_raw']; ?></td>
								<td><?php echo number_format($dsn['timbangannetto_raw']); ?></td>
								<td><?php echo number_format($dsn['pendapatankotor_raw']); ?></td>
								<td><?php echo number_format($dsn['grandtotalbbm_raw']); ?></td>
								<td><?php echo number_format($dsn['pribadi_raw']); ?></td>
								<td><?php echo number_format($dsn['pendapatanbersih_raw']); ?></td>
			<td align="right">
				
				
				
				<a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idsitb_raw']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn btn-danger" >
                 Hapus
                </button></a></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
                                <tfoot>
	
										</tfoot>
                              
              </table>
   </form>
              </div>
            </div>
          </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

<? } if($_GET['action'] == 'merger') { 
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
                <h4 class="card-title">Merger data RAW</h4>
              </div>
              <div class="card-body">
	<div class="card-body"> 

<form name="myForm" id="myForm" onSubmit="return validateForm()" action="index.php?f=dataraw&p=importraw" method="post" enctype="multipart/form-data">
<div class="form-group row">
     <label class="col-sm-2 col-form-label">No DO</label>
     <div class="col-sm-10">
     <input size="5" type="text" id="sitb" class="form-control" name="sitb"  required  style="width:50%"/>
     </div>
     </div>
				<div class="form-group row">
      <label class="col-sm-2 col-form-label">Data Raw 1</label>
      <div class="col-sm-10">
      <select id="raw1" required class="form-control input-sm  validate[required]" name="raw1" style="width:50%">
                                                    <?php foreach($db->dataRawParsial() as $dr) { ?>
                                                            <option value="<?php echo $dr['no_sitb_raw_parsial']; ?>"  >
                                                            <?php echo $dr['no_sitb_raw_parsial']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div>
      </div>
	   
    
     <div class="form-group row">
      <label class="col-sm-2 col-form-label">Data Raw 2</label>
      <div class="col-sm-10">
      <select id="raw2" required class="form-control input-sm  validate[required]" name="raw2" style="width:50%">
                                                    <?php foreach($db->dataRawParsial() as $dr) { ?>
                                                            <option value="<?php echo $dr['no_sitb_raw_parsial']; ?>"  >
                                                            <?php echo $dr['no_sitb_raw_parsial']; ?></option>
                                                    <?php } ?>
		                        	</select>
		                        	</div>
      </div>
     

    <input type="submit" name="MERGER" id="MERGER" class="brn btn-sm btn-success" value="Merger" /><br/>
				   
   
</form>  
			  </div>
              </div>
            </div>
          </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


<? } if($_GET['action'] == 'data') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$n=$_GET['n'];
    ?>
   

   

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Data Master Kwitansi SITB <? echo $n; ?></h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?f=detailraw&p=kwitansiraw&action=data&n=<? echo $n; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
 <input type="text" class="form-control"  name="n" id="n"  value="<? echo $n; ?>" hidden>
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
			<th width="14%">Tonase</th>
                  <th>Pendapatan Kotor</th>
                  <th width="13%">Total BBM</th>
        
                 
                  <th width="9%">Pribadi</th>
	
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->tampilMasterKwitansiSitb($aa, $bb, $n) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
	                        <td><a href="index.php?f=detailraw&p=kwitansiraw&action=cpo&shift=<? echo $n; ?>&id=<? echo $dsn['idsitb']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" style='cursor:pointer; text-decoration:none;'title="View"><?php echo $dsn['no_sitb']; ?></a></td>
										 <td><?php echo $dsn['periodekerja']; ?></td>
										<td><?php echo number_format($dsn['timbangannetto_raw']); $timbangannetto_raw +=$dsn['timbangannetto_raw']; ?></td>
								
					          <td width="13%"><?php echo number_format($dsn['totalpendapatankotor']); $totalpendapatankotor +=$dsn['totalpendapatankotor']; ?></td>
					          <td ><?php echo number_format($dsn['totalbbm']); $totalbbm +=$dsn['totalbbm']; ?></td>
                                    
                                      <td><?php echo number_format($dsn['totalpribadi']); $totalpribadi += $dsn['totalpribadi'];?></td>

                                      <td align="right"><?php echo number_format($dsn['totalpendapatanbersih']); $total +=$dsn['totalpendapatanbersih']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
                                <tfoot>
                                    <tr class="odd gradeX">
                                      <td>&nbsp;</td>
									<td><strong>TOTAL</strong></td>
                                      <td>&nbsp;</td>
                                      <td><strong><? echo number_format($timbangannetto_raw); ?></strong></td>
                                      <td ><strong><? echo number_format($totalpendapatankotor); ?></strong></td>
                                      <td><strong><? echo number_format($totalbbm); ?></strong></td>
                                      <td><strong><? echo number_format($totalpribadi); ?></strong></td>
                                      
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
	$n=$_GET['n'];
	$shift=$_GET['shift'];
    $id=$_GET['id'];
   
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
	<th width="13%">Pinjaman</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            if($id==NULL){
								
							
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailCPO($n,$shift, $aa, $bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td><?php echo $dsn['no_sitb_raw']; ?></td>
					<td><?php echo $dsn['tanggal_raw']; ?></td>
								<td><?php echo $dsn['periodekerja_raw']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal_raw']; ?></td>
					          <td ><?php echo $dsn['tujuan_raw']; ?></td>
                                      <td><?php echo $dsn['namatongkang_raw']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir_raw']; ?></td>
                                      <td><?php echo $dsn['nopolisi_raw']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['ritase_raw']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto_raw']); $totaltimbangan +=$dsn['timbangannetto_raw']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan_raw']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor_raw']); $totalkotor +=$dsn['pendapatankotor_raw']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pks_raw']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm_raw']); $totalbbm +=$dsn['grandtotalbbm_raw'];?></td>
								 <td align="center"><?php echo number_format($dsn['pribadi_raw']); $totalpinjaman +=$dsn['pribadi_raw']; ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih_raw']); $total +=$dsn['pendapatanbersih_raw']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } }else{ ?>
                            <?php
                            
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailSITB($shift, $id, $aa, $bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            
					<td><?php echo $dsn['no_sitb_raw']; ?></td>
					<td><?php echo $dsn['tanggal_raw']; ?></td>
								<td><?php echo $dsn['periodekerja_raw']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal_raw']; ?></td>
					          <td ><?php echo $dsn['tujuan_raw']; ?></td>
                                      <td><?php echo $dsn['namatongkang_raw']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir_raw']; ?></td>
                                      <td><?php echo $dsn['nopolisi_raw']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['ritase_raw']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto_raw']); $totaltimbangan +=$dsn['timbangannetto_raw']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan_raw']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor_raw']); $totalkotor +=$dsn['pendapatankotor_raw']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pks_raw']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm_raw']); $totalbbm +=$dsn['grandtotalbbm_raw'];?></td>
								 <td align="center"><?php echo number_format($dsn['pribadi_raw']); $totalpinjaman +=$dsn['pribadi_raw']; ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih_raw']); $total +=$dsn['pendapatanbersih_raw']; ?></td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>

								
							<?}?>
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
                                      <td align="right"><strong><? echo number_format($totaltimbangan); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($totalkotor); ?></strong></td>
                                      <td align="right"></td>
						<td align="right"><strong><? echo number_format($totalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($totalpinjaman); ?></strong></td>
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
                                      <td align="right">&nbsp;</td>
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
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


  <?  }if($_GET['action'] == 'cposopir') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$n=$_GET['num'];
	$shift=$_GET['shift'];
    $id=$_GET['id'];
   
    ?>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Kwitansi Angkutan CPO <? echo $n; ?></h4>
              </div>
              <div class="card-body">

				  
					  
					  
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
	<th width="13%">Pinjaman</th>
                  <th width="13%">Pendapatan Bersih</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                           
							
                            $i=1;
                      
                             foreach($db->tampilMasterKwitansiDetailCPOsopir($n,$shift, $aa, $bb) as $dsn){
								
                            
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i++; ?></td>
                                        
                                            
					<td><?php echo $dsn['no_sitb_raw']; ?></td>
					<td><?php echo $dsn['tanggal_raw']; ?></td>
								<td><?php echo $dsn['periodekerja_raw']; ?></td>
					          <td width="13%"><?php echo $dsn['pksasal_raw']; ?></td>
					          <td ><?php echo $dsn['tujuan_raw']; ?></td>
                                      <td><?php echo $dsn['namatongkang_raw']; ?></td>
                                      <td><?php echo $namasopir=$dsn['namasopir_raw']; ?></td>
                                      <td><?php echo $dsn['nopolisi_raw']; ?></td>
                                      <td align="center"><?php echo number_format($jumlahritase=$dsn['ritase_raw']); $totalritase +=$jumlahritase; ?></td>
                                      <td align="center"><?php echo number_format($dsn['timbangannetto_raw']); $totaltimbangan +=$dsn['timbangannetto_raw']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['hargasatuan_raw']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['pendapatankotor_raw']); $totalkotor +=$dsn['pendapatankotor_raw']; ?></td>
                                      <td align="center"><?php echo number_format($dsn['pks_raw']); ?></td>
                                      <td align="center"><?php echo number_format($dsn['grandtotalbbm_raw']); $totalbbm +=$dsn['grandtotalbbm_raw'];?></td>
								 <td align="center"><?php echo number_format($dsn['pribadi_raw']); $totalpinjaman +=$dsn['pribadi_raw']; ?></td>
                                      <td align="right"><?php echo number_format($dsn['pendapatanbersih_raw']); $total +=$dsn['pendapatanbersih_raw']; ?></td>
                                    </tr>
									
                           
								
							<?}?>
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
                                      <td align="right"><strong><? echo number_format($totaltimbangan); ?></strong></td>
                                      <td align="right">&nbsp;</td>
                                      <td align="right"><strong><? echo number_format($totalkotor); ?></strong></td>
                                      <td align="right"></td>
						<td align="right"><strong><? echo number_format($totalbbm); ?></strong></td>
                                      <td align="right"><strong><? echo number_format($totalpinjaman); ?></strong></td>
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
                                      <td align="right">&nbsp;</td>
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

				<script>document.location.href='index.php?f=detailraw&p=kwitansiraw&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? }
if(isset($_POST['MERGER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=detailraw&p=kwitansiraw&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
<? }
if(isset($_POST['PROSESFILTERSITB'])) {
			$sortir = $_POST['sortir2'];
			$n = $_POST['n'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=detailraw&p=kwitansiraw&action=data&n=<? echo $n; ?>&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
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
	                url : 'index.php?f=detailraw&p=deleteRaw',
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
										  	 <script>
   function reedit(id) {
        $( "#dialog-import" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=detailraw&p=reeditRaw',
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
