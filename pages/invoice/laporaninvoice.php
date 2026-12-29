<?php

include("proses.php");
$db=new proses();
$y=$_GET['y'];
  $year=date('Y');
  
  if($y==NULL){
     $select=$year; 
  }else{ $select=$y; }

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
            <h3 class="card-title">DATA INVOICE</h3> 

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
				
				

<form id="prosesfilter" action="index.php?i=hdx&f=invoice&p=laporaninvoice&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-sm-3 col-form-label">Pilih Tahun</label>
					<div class="col-sm-3">
 <select class="form-control" name="filtertahun" id="filtertahun"  style="width:100%">
   <? for ($tahun =2024; $tahun <= $year; $tahun++) { ?>
<option value="<? echo $tahun; ?>" <? if($tahun==$select) { ?> selected <? } ?>><? echo $tahun;?></option>
<? } ?>
</select>
	  </div>
	  
	  
						  <div class="col-sm-3">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERTAHUN" id="PROSESFILTERTAHUN">Cek</button>
				
						 <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>	 
						  </div>
			  </form>
					</br>
			</div>


                          <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                                  
                    <th >No Invoice</th>
                      <th >No Faktur</th>
                     <th >Tanggal Inv</th>
                    <th >Total Voloume</th>
                    <th >Jumlah</th>
                     <th >PPN</th>
                    <th>Grand Total</th>
                    <th >PPH</th>
                  <th >Diterima</th>
                 

                                    </tr>
                                </thead>
                                <tbody>
                           <? 
                           $no=0;
                           foreach($db->dataInvoiceYear($y) as $dsn){
                          
                           $periode=$dsn['periode_inv'];
                            foreach($db->dataInvoiceMonth($periode) as $d){
                                 $no++; 
                           ?>   
                           
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                               
                                 <td><? echo $d['no_inv']; ?></td>
                                  <td><? echo $d['faktur_inv']; ?></td>
                                  <td><? echo $d['tgl_inv'];  ?></td>
                                  <td><? echo number_format($d['totalvolume_inv']); ?></td>
                                      <td>Rp. <? echo number_format((int)$d['jumlah_inv']); $totaljumlah +=(int)$d['jumlah_inv']; ?></td>
                                      <td>Rp. <? echo number_format((int)$d['nominalppn_inv']); $totalppn +=(int)$d['nominalppn_inv']; ?></td>
                                      <td>Rp. <? echo number_format((int)$d['grandtotal_inv']); $total +=(int)$d['grandtotal_inv']; ?></td>
                                 <td >Rp. <? echo number_format((int)$d['nominalpph_inv']); $totalpph +=(int)$d['nominalpph_inv']; ?></td>
                                 <td >Rp. <? echo number_format((int)$d['diterima_inv']); $totalditerima +=(int)$d['diterima_inv']; ?> </td>

                                    </tr>
                            <?php  $total +=$tot;
 } ?>
 <?  foreach($db->sumInvoiceMonth($periode) as $da){ } ?>
 <tr color="yellow"> 
                                <td></td>
                                 <td></td>
                                  <td><strong><? echo date('F Y', strtotime($da['tgl_inv']));  ?></strong> </td>
                                  <td></td>
                                  <td><strong><? echo number_format($da['totalvolume_inv']); ?></strong></td>
                                      <td><strong>Rp. <? echo number_format($da['jumlah_inv']); ?></strong></td>
                                      <td><strong>Rp. <? echo number_format($da['nominalppn_inv']); ?></strong></td>
                                      <td><strong>Rp. <? echo number_format($da['grandtotal_inv']); ?></strong></td>
                                 <td ><strong>Rp.  <? echo number_format($da['nominalpph_inv']); ?></strong></td>
                                 <td ><strong>Rp. <? echo number_format($da['diterima_inv']); ?></strong></td>

                                    </tr>
 
 <? } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                      <td>&nbsp;</td>
                                        <td></td>
                                         <td><strong>GRAND TOTAL</strong></td>
                                 <td></td>
                                  <td>&nbsp;</td>
                                  <td><strong>Rp. <?php echo number_format($totaljumlah); ?></strong></td>
                                      <td><strong>Rp. <?php echo number_format($totalppn); ?></strong></td>
                                    
                                
                                 <td><strong>Rp. <?php echo number_format($total); ?></strong></td>
                                
  <td><strong>Rp. <?php echo number_format($totalpph); ?></strong></td>
    <td><strong>Rp. <?php echo number_format($totalditerima); ?></strong></td>
                                   </tr> 
                                    
                                </tfoot>
              </table>             
                      
                        
           </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->

	

	<? 	
        
    } ?>
    
  <?  if(isset($_POST['PROSESFILTERTAHUN'])) {
			$sortir = $_POST['filtertahun'];
                                       ?>

				<script>document.location.href='index.php?f=invoice&p=laporaninvoice&action=&y=<? echo $sortir; ?>';</script>
<? } ?>