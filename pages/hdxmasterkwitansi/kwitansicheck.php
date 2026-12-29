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
                            foreach($db->tampilSitbCheck() as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        <td><a href="index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=kwitansicheck&action=detailcpo&periode=<? echo $dsn['hdxidsitb']; ?>&num=Semua&a=<?php echo date('Y-01-01'); ?>&b=<?php echo date('Y-12-31'); ?>" style='cursor:pointer; text-decoration:none;'title="View">
                                            <?php echo $dsn['hdxno_sitb']; ?></a></td>
<td><?php echo $dsn['hdxpksasal']; ?></td>
<td><?php echo $dsn['hdxtujuan']; ?></td>
<td><?php echo $dsn['hdxnamatongkang']; ?></td>
								<td><?php echo $dsn['hdxperiodekerja']; ?></td>
								<td><?php echo number_format($dsn['hdxpendapatanbersih']); ?></td>
					          <td align="right">
					            
					              <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['hdxidsitb']; ?>' class="delete" title="Delete" onClick='hapus(this.id)'><button type="button" class="btn  btn-sm btn-danger" >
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
                <h4 class="card-title">Kwitansi Angkutan CPO </h4>
              </div>
              <div class="card-body">
               <form name="Form" id="Form"  action="index.php?i=hdx&f=hdxmasterkwitansi&p=kwitansicheck" method="post" enctype="multipart/form-data">
                   
                   <input size="5" type="number" id="sitb" class="form-control" name="sitb" value="<? echo $periode; ?>" hidden />
			 	   <input type="submit" name="import" class="brn btn-sm btn-success" value="Import To System" />
					  
					  
</form>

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
                      
                             foreach($db->tampilMasterKwitansiDetailCPOCheck($periode) as $dsn){
								
                            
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
   

              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
	
	<? } ?>

<?
 if(isset($_POST['import'])){
     $periode=$_POST['sitb'];
                $id=  $periode;         
foreach($db->tampilMasterKwitansiApr($periode) as $dsn){
   
       
	     $dataImp = array(
	         ':hdxidsitb'=>$dsn['hdxidsitb'],
	         ':hdxno_sitb'=>$dsn['hdxno_sitb'],
	         ':hdxperiodekerja'=>$dsn['hdxperiodekerja'],
  	 ':hdxperiodekerja_awal'=>$dsn['hdxperiodekerja_awal'],
    ':hdxperiodekerja_akhir'=>$dsn['hdxperiodekerja_akhir'],
 	 ':hdxpksasal'=>$dsn['hdxpksasal'],
 	 ':hdxtujuan'=>$dsn['hdxtujuan'],
   ':hdxnamatongkang'=>$dsn['hdxnamatongkang'],
  	':hdxtanggal'=>$dsn['hdxtanggal'],
   ':hdxnamasopir'=>$dsn['hdxnamasopir'],
   ':hdxnopolisi'=>$dsn['hdxnopolisi'],
 ':hdxritase'=>$dsn['hdxritase'], 
    ':hdxtimbangannetto'=>$dsn['hdxtimbangannetto'], 
     ':hdxhargasatuan'=>$dsn['hdxhargasatuan'], 
      ':hdxpendapatankotor'=>$dsn['hdxpendapatankotor'],
       ':hdxpks'=>$dsn['hdxpks'], 
       ':hdxhargapks'=>$dsn['hdxhargapks'],
       ':hdxgrandtotalbbm'=>$dsn['hdxgrandtotalbbm'],
       ':hdxbbmtunai'=>$dsn['hdxbbmtunai'],
        ':hdxpribadi'=>$dsn['hdxpribadi'],
        ':hdxpendapatanbersih'=>$dsn['hdxpendapatanbersih']
					);
        $save = $db->prosesImportHDXApr($dataImp);       
	 }
	 
	 $delete=$db->deleteSitbApr($id);
    ?>
    <script>alert('Your data has been import.');</script>
				<script>document.location.href='index.php?i=hdx&f=hdxmasterkwitansi&p=kwitansicheck';</script>
                <?php
				echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Data berhasil di upload</div>';
} ?>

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
	                url : 'index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=deleteSitbApr',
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
   function import(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?i=hdx&di=dhdx&f=hdxmasterkwitansi&p=deleteSitbApr',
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