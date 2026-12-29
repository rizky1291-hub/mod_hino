<?php

include("proses.php");
$db=new proses();

?>
	<?php
        //====================== Form Edit Bahan =============================================

        if($_GET['action'] == '') { 
            	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
            	$kendaraan=$_GET['num']; 
        ?>
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Pendapatan Unit</h3>
              </div>
          
<!-- /.box-header -->
<div class="card-body">
<form id="prosesfilter" action="index.php?i=hino&f=pendapatanunit&p=pendapatanunit&action=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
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
                <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                        <th >NO</th>
                                         <th >ID</th>
                                    <th >No Unit</th>
                  					
                  					<th >Ritase</th>
                  					<th>Pendapatan</th>
                  					<th>Gaji Sopir</th>
                  					<th>Sparepart</th>
                  					<th >Pendapatan Bersih</th>
                  <th >Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
                            $i=0;
                            foreach($db->tampilDataKendaraan() as $dsn){
                              
                           $i++;
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i; ?></td>
                                        
                                            <td align="left"><? echo $idkendaraan=$dsn['id_kendaraan']; ?></td>
					<td align="left"><? echo $kendaraan=$dsn['nama_kendaraan']; $idkendaraan=$dsn['id_kendaraan']; ?></td>
					<td align="center"><?php foreach($db->tampilPendapatanUnit($aa,$bb,$idkendaraan) as $d){ echo number_format($d['ritase']); $grandritase +=$d['ritase']; } ?></td>
					
					<td align="right">Rp. <?php foreach($db->tampilPendapatanUnit($aa,$bb,$idkendaraan) as $d){ echo number_format($totalbersih =$d['pendapatanbersih']); $grandtotalbersih +=$totalbersih; } ?> </td> 
						<td align="right">Rp. <?php foreach($db->tampilPendapatanUnit($aa,$bb,$idkendaraan) as $d){ echo number_format($totalgaji=$d['gaji']); $grandtotalgaji +=$totalgaji; } ?> </td>
						<td align="right">Rp. <?   foreach($db->tampilSparepart($aa,$bb, $idkendaraan) as $ds){ echo number_format($sparepart=$ds['sparepart']); $grandsparepart +=$sparepart; } ?> </td>
							<td align="right">Rp. <?php foreach($db->tampilPendapatanUnit($aa,$bb,$idkendaraan) as $d){ echo number_format($total =$d['pendapatanbersih']-($d['gaji']-$d['pinjaman'])-$sparepart); $grandtotal +=$total; } ?> </td>
                                        <td align="center">
                                           
								 
               <a href="index.php?i=hino&di=dhino&f=masterkwitansi&p=kwitansi&action=cpo&periode=semua&num=<? echo $idkendaraan; ?>&a=<? echo $aa; ?>&b=<? echo $bb; ?>" class="btn btn-primary">Detail</a>
                
                                     
                                    
                                      </td>
                                    </tr>
                            <?php } ?>
                                </tbody>
                                <tfoot>
                                   <tr>
                                       <td></td>
                                       <td><b>TOTAL</b></td>
                                       <td></td>
                                       <td><b> <? echo number_format($grandritase); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotalbersih); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotalgaji); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandsparepart); ?></b></td>
                                       <td align="right"><b>Rp. <? echo number_format($grandtotal); ?></b></td>
                                       
                                   </tr> 
                                    
                                </tfoot>
              </table>             
            </div>
            <!-- /.box-body -->
      </div>
          <!-- /.box -->
 </div>  
<!-- /.box-footer -->  
</div>

<!-- Main row --><!-- /.row (main row) -->

<?  
}if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['sortir2'];
			$pisah = explode(" - ",$sortir);
			$pisahawal=$pisah[0];
			$pisahakhir=$pisah[1];
	$awal=date('Y-m-d', strtotime($pisahawal));
	$akhir=date('Y-m-d', strtotime($pisahakhir));
                                       ?>

				<script>document.location.href='index.php?i=hino&f=pendapatanunit&p=pendapatanunit&action=&a=<? echo $awal; ?>&b=<? echo $akhir; ?>';</script>

<?php 
} ?>


<script type="text/javascript">




        $(document).ready(function() {
            $('.kendaraan').select2();
        });
        </script>
        <script type="text/javascript">
$(function() {

    var start = moment().subtract(29, 'days');
    var end = moment();

    function cb(start, end) {
        $('#reportrange span').html(start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
    }

    $('#reportrange').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);

    cb(start, end);

});
</script>
