<?php

include("proses.php");
$db=new proses();

?>

    
<?  if($_GET['action'] == 'periode') { 
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
    $shift=$_GET['shift'];
    
    $y=$_GET['y'];
  $year=date('Y');
  
  if($y==NULL){
     $select=$year; 
  }else{ $select=$y; }
    ?>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Data Gaji Shift <? echo $shift;?></h4>
              </div>
              <div class="card-body">
				  <form id="prosesfilter" action="index.php?f=penggajianraw&p=penggajian&action=<? echo $_GET['action']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Tahun</label>
					<div class="col-sm-3">
					     <input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>" hidden>
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
 

					    <select class="form-control" name="filtertahun" id="filtertahun"  style="width:100%">
   <? for ($tahun =2025; $tahun <= $year; $tahun++) { ?>
<option value="<? echo $tahun; ?>" <? if($tahun==$select) { ?> selected <? } ?>><? echo $tahun;?></option>
<? } ?>
</select>	    
				    </div>



				    
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Cek</button>
							 
						  </div>
			    </form>
					  </div>	  
				  <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg-buatgaji">Buat Gaji</button>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%" height="57">No</th>
                   <th >Periode Gaji</th>
			
                  	<th >Total Diterima</th>
                  	<th >Total TPA</th>
                  		<th >Total Gaji</th>
                  	
                  <th >Action</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->dataperiode($shift, $y) as $dsn){
								
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $dsn['periode_gaji']; ?></td>

								<td><?php echo $dsn['periodekerja_rawsum']; ?></td>
								<td><?php echo $dsn['pksasal_rawsum']; ?></td>
								<td><?php echo $dsn['tujuan_rawsum']; ?></td>
								
						
			<td align="center">
			     <a href="index.php?f=penggajianraw&p=penggajian&id=<? echo $dsn['idperiode_gaji']; ?>&shift=<? echo $shift; ?>&action=create&a=<? echo $dsn['periodegaji_awal']; ?>&b=<? echo $dsn['periodegaji_akhir']; ?>" class="btn btn-primary">Edit</a>
			    <a style='cursor:pointer; text-decoration:none;' id='<?php echo $dsn['idperiode_gaji']; ?>' class="delete" title="Delete" onClick='hapusPeriode(this.id)'><button type="button" class="btn btn-danger" >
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
    
    
    
     <!-- /.modal-content -->
       <div class="modal fade" id="modal-lg-buatgaji">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Buat Periode Gaji</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  
            <div class="modal-body">
             
         			<form id="formdatatamu" action="index.php?f=penggajianraw&p=penggajian&action=<? echo $_GET['action']; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md">
                

              
                 <div class="form-group row">
		                          <label class="col-sm-4 col-form-label">Periode Kerja</label>
									<div class="col-sm-6">
									    <input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>"  hidden>
									    <input type="text" class="form-control"  name="year" id="year"  value="<? echo $y; ?>" hidden >
		                         <input type="text" class="form-control"  name="sortir3" id="sortir3"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
									</div>
		                        </div>
				 
								
								

				  
				  
				  
				  
              </div>

             
				
              <!-- /.col -->
            </div>


<input type="submit" class="btn btn-primary" name="prosescreateperiode" value="SAVE" />
			 
			  </form>
				
            </div>
            
		
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->		                                
                                    
           </div>  
    

<? 	
        
    }elseif($_GET['action'] == 'create') {
        	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$shift=$_GET['shift'];
    $id=$_GET['id'];

                         
    ?>


        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">PERIODE GAJI  <? echo $aa ?> s/d <? echo $bb; ?></h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			
          <!-- /.card-header -->
          <div class="card-body">
           	
           	 <form id="prosesfilter" action="index.php?f=penggajianraw&p=penggajian&id=<? echo $id; ?>&shift=<? echo $shift ;?>&action=create&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
					     <input type="text" class="form-control"  name="shift" id="shift"  value="<? echo $shift; ?>" hidden >
					     <input type="text" class="form-control"  name="id" id="id"  value="<? echo $id; ?>" hidden >
                 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" hidden  >
				 
				 <input type="submit" class="btn btn-primary" name="prosesposting" value="Proses Posting" />
				  <input type="submit" class="btn btn-danger" name="deleteposting" value="Delete Posting" />
				  <a href="#" rel="noopener" onClick="popup_printall()" class="btn btn-default"><i class="fas fa-print"></i> Print</a>	
				 </form>
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%" height="57">No</th>
                   <th >Nama Sopir</th>
                   <th >Plat No</th>
                  	<th >Total Gaji</th>
                  		<th >Total Sparepart</th>
                  	<th >Total TPA</th>
                  		<th >Total Diterima</th>
                  	
                  <th >Action</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->datagaji($shift, $id) as $dsn){
							$nopolisi=	$dsn['nopolisi_gaji'];
							$kode=$dsn['kode_kendaraan_gaji'];
							
						    
                            ?>               
                                    <tr class="odd gradeX">
                                     <td><?php echo $i; ?></td>
                                      <td><?php echo $dsn['sopir_gaji']; ?></td>
                                   <td><?php echo $nopolisi; ?></td>
                                        <td><?php  echo number_format($dsn['pendapatan_bersih']); $sumpendapatan +=$dsn['pendapatan_bersih']; ?></td>
								<td><?php  echo number_format($dsn['tot_potsparepart']);  ?></td>
								<td><?php  echo number_format($dsn['pottpa']); $sumpotpa +=$dsn['pottpa']; ?></td>
								<td><?php  echo number_format($dsn['grandtotal_pendapatanbersih']); $sumgrandtotal +=$dsn['grandtotal_pendapatanbersih']; ?></td>
								
						
			<td align="center">
			     <a href="index.php?f=penggajianraw&p=penggajian&kode=<? echo $kode; ?>&id=<? echo $id; ?>&shift=<? echo $shift; ?>&action=slipgaji&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Edit</a>
			   </td>
                                    </tr>
									
                            <?php 	$i++;	 } ?>
                                </tbody>
                                <tfoot>
                                     <tr class="odd gradeX">
                                        <td></td>
                                        <td><strong>TOTAL</strong></td>
                                        <td></td>
								<td><strong><? echo number_format($sumpendapatan); ?></strong></td>
								<td></td>
								<td><strong><? echo number_format($sumpotpa); ?></strong></td>
								
						
		            	<td><strong><? echo number_format($sumgrandtotal ); ?></strong></td>
			    
                                    </tr>
										</tfoot>
                              
              </table>   
            <!-- /.row -->
</div>
  </div>
  
    	<? 	
        
    }elseif($_GET['action'] == 'slipgaji') {
	   $shift=$_GET['shift'];
	   $kode=$_GET['kode'];
	   $id=$_GET['id'];
	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];


                         
    ?>
 <?
 foreach($db->tampildatagajinopol($kode, $aa, $bb, $shift) as $tdgn){ 
      }
       foreach($db->tampilperiode($id) as $tp){ 
      }
      $periodegaji=$tp['periode_gaji'];
       foreach($db->tampilgajidetail($id, $kode) as $tgd){ 
      }
	?>	

        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">KWITANSI PEMBAYARAN GAJI <? if($tgd['statgaji_raw']==0){ ?><span class="badge badge-danger">Uncomplete</span> <? }elseif($tgd['statgaji_raw']==1){ ?><span class="badge badge-primary">Complete</span> <? } ?></h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
          
			
          <!-- /.card-header -->
          <div class="card-body">
                      <form id="formdata" action="index.php?f=penggajianraw&p=penggajian&kode=<? echo $kode;?>&id=<? echo $id;?>&shift=<? echo $shift; ?>&action=slipgaji&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
              <input type="text" class="form-control"  name="sortir2" id="sortir2" readonly="readonly" value="<? echo date($a); ?> - <? echo date($b); ?>" hidden >
                        
                          
            <div class="row">
              <div class="col-md-6">
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Penanggung Jawab</label>
                          <div class="col-sm-8">
                              <input type="text" id="id" class="form-control" name="id" value="<? echo $id; ?>"  hidden >
                               <input type="text" id="kode" class="form-control" name="kode" value="<? echo $kode; ?>"  hidden >
                              
                        <input type="text" class="form-control"  name="penanggungjawab" id="penanggungjawab"  value="<? echo $tp['periode_penanggungjawab']; ?>"  >
                          </div>
                </div>
                   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">No Polisi</label>
                          <div class="col-sm-8">
                             <input type="text" class="form-control"  name="nopolisi" id="nopolisi"  value="<? echo $tdgn['nopolisi_raw']; ?>"  >
		            
                          </div>
                </div>
               
         
            <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nama Sopir</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="namasopir" id="namasopir"  value="<? echo $tdgn['namasopir_raw']; ?>"  >
                          </div>
                </div>
             
               
                
		      
           		         
          
                       		        
      <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Periode Kwitansi</label>
                          <div class="col-sm-8">
                        <input type="text" class="form-control"  name="periodekwitansi" id="periodekwitansi"  value="<? echo $tp['periode_gaji']; ?>"  >
                          </div>
                </div>
                  
                     
                 
			  </div>
				 <div class="col-md-6">
              
		         
					
			</div>

              <div class="col-md-6">
				 
                
				 
				
                <!-- /.form-group -->
              
                <!-- /.form-group -->
              </div>
				
              <!-- /.col -->
            </div>   				 
				
				
<table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                   <th width="5%" height="57">NO</th>
                   <th >PERIODE KERJA</th>
                  	<th >PKS ASAL</th>
                  	<th >SITB</th>
                  		<th >NAMA TONGKANG</th>
                  	
                 
                   <th >JUMLAH RITASE</th>
                    <th >TOTAL TIMBANGAN NETTO</th>
                    <th >HARGA SATUAN</th>
                     <th >PENDAPATAN KOTOR</th>
                      <th >PKS (Liter)</th>
                      <th >TOTAL BBM (RP)</th>
                      <th >PINJAMAN PRIBADI</th>
                      <th >PENDAPATAN BERSIH</th>
                  </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=1;
                            foreach($db->slipgaji($kode, $aa, $bb, $shift) as $dsn){
								$parsial=$dsn['stat_parsial'];
						
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        <td><?php if($parsial==0){ echo $dsn['periodekerja_raw']; }else{ echo $dsn['periodekerja_raw_parsial']; } ?></td>
								<td><?php echo $dsn['pksasal_raw']; ?></td>
								<td><?php if($parsial==0){ echo $dsn['no_sitb_raw']; }else{ echo $dsn['no_sitb_raw_parsial']; } ?></td>
								<td><?php echo $dsn['namatongkang_raw']; ?></td>
								
							
								<td><?php echo $dsn['jumlah_ritase']; $totalritase +=$dsn['jumlah_ritase']; ?></td>
								<td><?php echo number_format($dsn['timbangannetto_raw']); $totaltimbangannetto +=$dsn['timbangannetto_raw']; ?></td>
								<td><?php echo $dsn['hargasatuan_raw']; ?></td>
								<td><?php echo number_format($dsn['pendapatankotor_raw']); $totalpendapatankotor +=$dsn['pendapatankotor_raw']; ?></td>
								<td><?php echo $jumlahpks=$dsn['pks_raw']*$dsn['jumlah_ritase']; $totalpksliter +=$jumlahpks; ?></td>
								<td><?php echo number_format($totalbbm=$dsn['hargapks_raw']*$jumlahpks); $totaljumlahbbm +=$totalbbm; ?></td>
								<td><?php echo number_format($dsn['pribadi_raw']); $totalpinjaman +=$dsn['pribadi_raw'];  ?></td>
									<td><?php echo number_format($totalpendapanbersih=$dsn['pendapatankotor_raw']-$totalbbm-$dsn['pribadi_raw']); $grandtotalpendapanbersih +=$totalpendapanbersih;?></td>
								
						
			
                                    </tr>
									
                            <?php 	$i++;	 } ?>
	
                            
                           
                                </tbody>
                                <tfoot>
                                   <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								
							
								<td><?php echo $totalritase; ?></td>
								<td><?php echo number_format($totaltimbangannetto); ?></td>
								<td></td>
								<td><?php echo number_format($totalpendapatankotor); ?></td>
								<td><?php echo $totalpksliter; ?></td>
								<td><?php echo number_format($totaljumlahbbm); ?></td>
								<td><?php echo number_format($totalpinjaman); ?></td>
								<td><?php echo number_format($grandtotalpendapanbersih); ?></td>
								
						
			
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2">POTONGAN NOTA S.PART :</td>
							
								<td colspan="2">DWI KARYA</td>
								<td><input type="text" class="form-control"  name="dwikarya" id="dwikarya" value="<? echo $tgd['dwikarya']; ?>"  ></td>
								<td><input type="text" class="form-control"  name="grandtotalpendapanbersih" id="grandtotalpendapanbersih" value="<? echo $grandtotalpendapanbersih; ?>" hidden  ></td>
								
                                    </tr> 
                                <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2"></td>
							
								<td colspan="2">SINAR BERKAH</td>
								<td><input type="text" class="form-control"  name="sinarberkah" id="sinarberkah" value="<? echo $tgd['sinarberkah']; ?>"  ></td>
								<td></td>
								
                                    </tr>     
                                   
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2"></td>
							
								<td colspan="2">SINAR PAREWA</td>
								<td><input type="text" class="form-control"  name="sinarparewa" id="sinarparewa" value="<? echo $tgd['sinarparewa']; ?>"  ></td>
								<td></td>
								
                                    </tr>  
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2"></td>
							
								<td colspan="2">UD KEMBAR</td>
								<td><input type="text" class="form-control"  name="udkembar" id="udkembar" value="<? echo $tgd['udkembar']; ?>"  ></td>
								<td></td>
								
                                    </tr>  
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2"></td>
							
								<td colspan="2">BERKAT CEMPAGA</td>
								<td><input type="text" class="form-control"  name="berkatcempaga" id="berkatcempaga" value="<? echo $tgd['berkatcempaga']; ?>"  ></td>
								<td></td>
								
                                    </tr> 
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2"></td>
							
								<td colspan="2">TOKO LAIN</td>
								<td><input type="text" class="form-control"  name="tokolain" id="tokolain" value="<? echo $tgd['tokolain']; ?>"  ></td>
								<td></td>
								
                                    </tr>    
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="4">TOTAL POTONGAN SPARE PART</td>
							
								<td></td>
								<td><? echo $tgd['tot_potsparepart']; ?></td>
								
                                    </tr> 
                          <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="4">POT. TPA (KEGIATAN LOADING AKTIF *Rp 10.000)</td>
							
								<td></td>
								<td><? 
	$grouptpa=0;
	foreach($db->groupTpa($kode, $aa, $bb, $shift) as $gt){
		
		$grouptpa++;
	} 
	if($shift==3){
		$tpa=30000;
	}elseif($shift=='1, 2, NS'){
		$tpa=$grouptpa*10000;
	} ?>
		<input type="text" class="form-control"  name="tpa" id="tpa" value="<? echo $tpa; ?>" hidden><? echo number_format($tpa); ?>
		</td>
								
                                    </tr> 
                         <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2">PINJAMAN DIKANTOR</td>
						    	<td colspan="2">Angsuran ke <input type="text" size="4" class="form-control"  name="pinj_angsuran" id="pinj_angsuran" value="<? echo $tgd['pinj_angsuran']; ?>"></td>
								<td></td>
								<td><input type="text" class="form-control"  name="pinjaman_dikantor" id="pinjaman_dikantor" value="<? echo $tgd['pinjaman_dikantor']; ?>"  ></td>
								
                                    </tr> 
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="2">CLAIM CPO</td>
						    	<td colspan="2">Angsuran ke <input type="text" class="form-control"  name="claim_angsuran" id="claim_angsuran" value="<? echo $tgd['claim_angsuran']; ?>"  ></td>
								<td></td>
								<td><input type="text" class="form-control"  name="claim_cpo" id="claim_cpo" value="<? echo $tgd['claim_cpo']; ?>"  ></td>
								
                                    </tr> 
                <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="4">SEWA TANKI </td>
							
								<td></td>
								<td><input type="text" class="form-control"  name="sewa_tanki" id="sewa_tanki" value="<? echo $tgd['sewa_tanki']; ?>"  ></td>
								
                                    </tr> 
                <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td colspan="4"> PENDAPATAN BERSIH</td>
							
								<td></td>

			
			
	<td><? echo number_format($grandtotalpendapanbersih-(int)$tgd['dwikarya']-(int)$tgd['sinarberkah']-(int)$tgd['sinarparewa']-(int)$tgd['udkembar']-(int)$tgd['berkatcempaga']-(int)$tgd['tokolain']-(int)$tgd['pinjaman_dikantor']-(int)$tgd['claim_cpo']-(int)$tgd['sewa_tanki']-$tpa); ?></td>
								
                                    </tr> 
										</tfoot>
                              
              </table>   
              
             <input type="submit" class="btn btn-primary" name="simpangaji" id="simpangaji" value="SAVE" />
			  <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default"><i class="fas fa-print"></i> Print</a>	 
			  </form> 
            <!-- /.row -->
</div>
  </div>
  
    	<? 	} 
    	
    			if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
				$filtertahun = $_POST['filtertahun'];
			$shift= $_POST['shift'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?f=penggajianraw&p=penggajian&shift=<? echo $shift; ?>&y=<? echo $filtertahun;?>&action=periode&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				
 
 <? } 
    	
    			if(isset($_POST['prosescreateperiode'])) {
    			    
    			    
			$sortir = $_POST['sortir3'];
				$shift = $_POST['shift'];
				$year= $_POST['year'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       
            $dataCreate = array(
				    
				    ':awal'=>$awal,
				    ':akhir'=>$akhir,
                    ':shift'=>$shift
					);
					
				
                     $save = $db->saveCreate($dataCreate); ?>
                    
                      	<script>alert('Your data has been save.');</script>            
	
				<script>document.location.href='index.php?f=penggajianraw&p=penggajian&shift=<? echo $shift; ?>&action=periode&a=<? echo $awal; ?>&b=<? echo $akhir; ?>&y=<? echo $year; ?>';</script>
				
 
 <? } if(isset($_POST['simpangaji'])) {
	    
			$sortir = $_POST['sortir2'];
			
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
	
		    $id = $_POST['id'];
		    $kode = $_POST['kode'];
		    $nopolisi = $_POST['nopolisi'];
		     $tpa = $_POST['tpa'];
			$periodekwitansi = $_POST['periodekwitansi'];
	    	$penanggungjawab= $_POST['penanggungjawab'];
			$dwikarya= (int)$_POST['dwikarya'];
			$sinarberkah= (int)$_POST['sinarberkah'];
			$sinarparewa= (int)$_POST['sinarparewa'];
			$udkembar= (int)$_POST['udkembar'];
			$berkatcempaga= (int)$_POST['berkatcempaga'];
			$tokolain= (int)$_POST['tokolain'];
			$grandtotalpendapanbersih= $_POST['grandtotalpendapanbersih'];
			
			$pinjaman_dikantor= (int)$_POST['pinjaman_dikantor'];
			$pinj_angsuran= (int)$_POST['pinj_angsuran'];
			$claim_cpo= (int)$_POST['claim_cpo'];
			$claim_angsuran= (int)$_POST['claim_angsuran'];
			$sewa_tanki= (int)$_POST['sewa_tanki'];
			
			$grandtotalsparepart=$dwikarya+$sinarberkah+$sinarparewa+$udkembar+$berkatcempaga+$tokolain;
			$grandtotal=$grandtotalpendapanbersih-$grandtotalsparepart-$tpa-$pinjaman_dikantor-$claim_cpo-$sewa_tanki;
                                       
            $savedata = array(
				    
				    ':id'=>$id,
				    ':kode'=>$kode,
				    ':nopolisi'=>$nopolisi,
				    ':periodekwitansi'=>$periodekwitansi,
                    ':penanggungjawab'=>$penanggungjawab,
                    ':dwikarya'=>$dwikarya,
                    ':sinarberkah'=>$sinarberkah,
                    ':sinarparewa'=>$sinarparewa,
                    ':udkembar'=>$udkembar,
                    ':berkatcempaga'=>$berkatcempaga,
                    ':tokolain'=>$tokolain,
                    ':grandtotalpendapanbersih'=>$grandtotalpendapanbersih,
                    ':grandtotalsparepart'=>$grandtotalsparepart,
                    ':grandtotal'=>$grandtotal,
                    ':tpa'=>$tpa,
                    ':pinjaman_dikantor'=>$pinjaman_dikantor,
                    ':pinj_angsuran'=>$pinj_angsuran,
                    ':claim_cpo'=>$claim_cpo,
                    ':claim_angsuran'=>$claim_angsuran,
                    ':sewa_tanki'=>$sewa_tanki
                    
                    
					);
					
				
                     $save = $db->savedatagaji($savedata); ?>
                    
                      	<script>alert('Your data has been save.');</script>            
	
				<script>document.location.href='index.php?f=penggajianraw&p=penggajian&kode=<? echo $kode; ?>&id=<? echo $id; ?>&shift=<? echo $shift; ?>&action=slipgaji&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>
				<? 
				
		  }
		  
		  
		  if(isset($_POST['prosesposting'])){
		      
			$sortir = $_POST['sortir2'];
			
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	        $awal=date('Y-m-d', strtotime($pisahawal));
	        $akhir=date('Y-m-d', strtotime($pisahakhir));
		     $aa=$awal;
		     $bb=$akhir;
		      $id = $_POST['id'];
		    $shift = $_POST['shift'];
		    
			  
		    foreach($db->tampilperiode($id) as $tp){ $periode=$tp['periode_gaji']; }
		    
        foreach($db->datagajiraw($shift, $aa, $bb) as $dsn){
         $kode=$dsn['kode_kendaraan_raw'];
          $grouptpa=0;
	foreach($db->groupTpa($kode, $aa, $bb, $shift) as $gt){
		$grouptpa++;
	}
		
	
	if($shift==3){
		$tpa=30000;
	}elseif($shift=='1, 2, NS'){
		$tpa=$grouptpa*10000;
	}
         
	     $dataPosting = array(
	         ':periode'=>$periode,
                ':id'=>$id,
	         ':kode_kendaraan_raw'=>$dsn['kode_kendaraan_raw'],
	         ':nopolisi_raw'=>$dsn['nopolisi_raw'],
	         ':namasopir_raw'=>$dsn['namasopir_raw'],
	         ':tpa'=>$tpa,
	         ':shift'=>$shift,
            ':pendapatanbersih_raw'=>$dsn['pendapatanbersih_raw']
      
					);
        $save = $db->prosesPosting($dataPosting);       
	 }
	 
	
    ?>
    <script>alert('Your data has been posting.');</script>
				<script>document.location.href='index.php?f=penggajianraw&p=penggajian&id=<? echo $id; ?>&shift=<? echo $shift; ?>&action=create&a=<? echo $awal;?>&b=<? echo $akhir;?>';</script>		
		<? } 
			   			if(isset($_POST['deleteposting'])) {
    			    
    	$sortir = $_POST['sortir2'];
			
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	        $awal=date('Y-m-d', strtotime($pisahawal));
	        $akhir=date('Y-m-d', strtotime($pisahakhir));
		     $aa=$awal;
		     $bb=$akhir;
		      $id = $_POST['id'];
		    $shift = $_POST['shift'];
                                       
            $dataDelete = array(
				    
				    ':id'=>$id
					);
					
				
                     $save = $db->deletePosing($dataDelete); ?>
                    
                      	    <script>alert('Your data has been deleted.');</script>
				<script>document.location.href='index.php?f=penggajianraw&p=penggajian&id=<? echo $id; ?>&shift=<? echo $shift; ?>&action=create&a=<? echo $awal;?>&b=<? echo $akhir;?>';</script>	
			<? } ?>	

<script type="text/javascript">						
   function hapusPeriode(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					// alert(val);
					$.ajax({
	                url : 'index.php?f=penggajianraw&p=deleteperiode',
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
	  						
		
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/penggajianraw/print_slip.php?&id=<? echo $id; ?>&kode=<? echo $kode; ?>&shift=<? echo $shift; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}

</script>
<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_printall(){
window.open('pages/penggajianraw/print_slipall.php?&id=<? echo $id; ?>&shift=<? echo $shift; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}

</script>