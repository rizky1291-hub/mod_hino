<?php

include("proses.php");
$db=new proses();

?>
    <?php 
    //=================================  =================================
if($_GET['action'] == '') { 

    ?>

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-primary">
              <div class="card-header">
                <h4 class="card-title">Laporan</h4>
              </div>
              <div class="card-body">
<table class="table table-striped table-bordered table-hover" id="example2" width="100%">
                                <thead>
                                    <tr>
                   <th width="7%">No</th>
                   <th width="67%">Nama Laporan</th>
				<th width="26%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                       
                                  <tr class="odd gradeX">
                                        <td>1</td>
                                        <td align="left">Laporan Estimasi Sarapan</td>
                                        
					<td align="center">

                        <a href="index.php?f=laporan&p=laporansarapanharian&a=<?php echo date('Y-m-d', strtotime('+1 days', strtotime($today))); ?>" title="Update"><i class="fa fa-print"></i></a></td>
                                    </tr>
                                  <tr class="odd gradeX">
                                    <td>2</td>
                                    <td align="left">Laporan Hotel (Lama Hari)</td>
                                    <td align="center"><a href="index.php?f=laporan&p=laporanhotel&action=lamahari&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>&reg=0" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>3</td>
                                    <td align="left">Laporan Hotel (Rupiah)</td>
                                    <td align="center"><a href="index.php?f=laporan&p=laporanhotel&action=rupiah&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>&reg=0" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>4</td>
                                    <td align="left">Laporan Hotel Extra</td>
                                    <td align="center"><a href="index.php?f=laporan&p=laporanhotel&action=extra&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>&reg=0" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>5</td>
                                    <td align="left">Laporan Restaurant</td>
                                    <td align="center"><a href="index.php?f=laporan&p=laporanrestaurant&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini));  ?>&action=" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>6</td>
                                    <td align="left">Laporan Laundry</td>
                                    <td align="center"><a href="index.php?f=laporan&p=laporanlaundry&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini));  ?>&action=" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>7</td>
                                    <td align="left">Laporan Pengeluaran Hotel</td>
                                    <td align="center"><a href="index.php?f=laporan&p=pengeluaranhotel&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini));  ?>&action=" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>8</td>
                                    <td align="left">Laporan Pengeluaran Restaurant</td>
                                    <td align="center"><a href="index.php?f=laporan&p=pengeluaranresto&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini));  ?>&action=" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                    <td>9</td>
                                    <td align="left">Laporan Pengeluaran Laundry</td>
                                    <td align="center"><a href="index.php?f=laporan&p=pengeluaranlaundry&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini));  ?>&action=" title="Update"><i class="fa fa-print"></i></a></td>
                                  </tr>
                            
                                </tbody>
              </table>

              </div>
            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
<? } ?>