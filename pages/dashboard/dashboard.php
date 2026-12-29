<?php

include("proses.php");
$db=new proses();
$y=$_GET['y'];
  $year=date('Y');
  
  if($y==NULL){
     $select=$year; 
  }else{ $select=$y; }
  
?>  
 <? 	$a=date('m/d/Y', strtotime($_GET['a']));
	$b=date('m/d/Y', strtotime($_GET['b']));
	$aa=$_GET['a'];
	$bb=$_GET['b'];
	$kendaraan=$_GET['num'];?>
	
<? 
$selisih=1;
foreach($db->Totalbulan($y) as $to){ 
    $selisihBu=$selisih++;
  
					}
					$spr=1;
foreach($db->Totalsupir($y) as $sp){ 
    $totalsupir=$spr++;
  
					}
 $totalsupir;


 $selisihBulan= $selisihBu;
?>	
	
	
	
<!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        
    <!--   <div class="alert alert-warning alert-dismissible">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<h5><i class="icon fas fa-ban"></i> Remainder</h5>
Hosting & Domain will expire in August 2024. 
</div>
        -->
     <form id="prosesfiltertahun" action="index.php?f=dashboard&p=dashboard&action=" method="POST" class="form-horizontal">  
          <div class="row"><div class="col-12 col-sm-6 col-md-3">
        <div class="form-group">
<label>Tahun</label>
<select class="form-control" name="filtertahun" id="filtertahun"  style="width:100%">
   <? for ($tahun =2022; $tahun <= $year; $tahun++) { ?>
<option value="<? echo $tahun; ?>" <? if($tahun==$select) { ?> selected <? } ?>><? echo $tahun;?> </option>
<? } ?>
</select>
	<button type="submit" class="btn btn-primary" name="PROSESFILTERTAHUN" id="PROSESFILTERTAHUN">Proses</button>
</div></div></div></form>
		  
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-truck"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total HINO</strong></span>
                <span class="info-box-number"><h2>
					<?php
					foreach($db->totalhino() as $hin){ 
					}
					echo number_format($hin['totalhino']); ?>
               </h2>
                </span>
              </div>
              <!-- /.info-box-content -->
              
            </div>
            <!-- /.info-box -->
          </div>
          
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-refresh"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total Ritase Hino <? echo $y; ?></strong></span>
                <span class="info-box-number"><h2>
<?php
					foreach($db->totalritase($y) as $rit){ 
					}
					echo $rit['ritase']; ?></h2></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            
            
            
          </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-truck"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total HDX</strong></span>
                <span class="info-box-number"><h2>
					<?php
					foreach($db->totalhdx() as $hin){ 
					}
					echo number_format($hin['totalhdx']); ?>
               </h2>
                </span>
              </div>
              <!-- /.info-box-content -->
              
            </div>
            <!-- /.info-box -->
          </div>
          
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-refresh"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total Ritase HDX <? echo $y; ?></strong></span>
                <span class="info-box-number"><h2>
<?php
					foreach($db->totalritaseHDX($y) as $ri){ 
					}
					echo $ri['ritase'];  ?></h2></span>
              </div>
              <!-- /.info-box-content -->


				
            </div>
            <!-- /.info-box -->
			  
            </div>
  
           <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-truck"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total SM U6</strong></span>
                <span class="info-box-number"><h2>
					<?php
					foreach($db->totalhdxu6() as $u6){ 
					}
					echo number_format($u6['totalhdx']); ?>
               </h2>
                </span>
              </div>
              <!-- /.info-box-content -->
              
            </div>
            <!-- /.info-box -->
          </div>
          
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-refresh"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total Ritase HDX U6 <? echo $y; ?></strong></span>
                <span class="info-box-number"><h2>
<?php
					foreach($db->totalritaseHDXu6($y) as $riu6){ 
					}
					echo $riu6['ritase'];  ?></h2></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            
            
            
          </div>
			 <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-truck"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total Shift 3</strong></span>
                <span class="info-box-number"><h2>
					<?php
					foreach($db->totals3() as $s3){ 
					}
					echo number_format($s3['totals3']); ?>
               </h2>
                </span>
              </div>
              <!-- /.info-box-content -->
              
            </div>
            <!-- /.info-box -->
          </div>
          
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-refresh"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Total Ritase HDX U6 <? echo $y; ?></strong></span>
                <span class="info-box-number"><h2>
<?php
					foreach($db->totalritaseHDXs3($y) as $ris3){ 
					}
					echo $ris3['ritase'];  ?></h2></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            
            
            
          </div>
          
</div>
     <div class="row">
     <div class="col-md-6">
<div class="container-fluid">
<div class="card card-primary card-outline">

<div class="card-body">
<font size="10"><b>Jam: <span id="jam" ></span><br>
Tanggal: <?php echo $today; ?></b></font>
</div>
</div>
</div>
</div> 



</div> 

<? if($session_jobT==1){ ?>
     <div class="row">
     <div class="col-md-6">
<div class="container-fluid">


<div class="card-body">
<div class="info-box mb-3 bg-danger">
              <span class="info-box-icon"><i class="fas fa-globe"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Pendapatan Kotor HINO (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalpendapatankotor($y) as $penk){ 
					}
					echo number_format($penk['totalpendapatankotor']); ?></h1></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <div class="info-box mb-3 bg-warning">
              <span class="info-box-icon"><i class="fas fa-bacon"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Gaji Sopir HINO (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><? 
                	foreach($db->totalgajiHino($y) as $gh){ 
                	   $ripe=$gh['ritase_raw']*270000;
                	   $gaji +=$ripe;
					}
                echo number_format($gaji);?></h1></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <div class="info-box mb-3 bg-warning">
              <span class="info-box-icon"><i class="fas fa-gears"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Pengeluaran Sparepart HINO (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalsparepart($y) as $sp){ 
					}
					echo number_format($sp['totalsparepart']); ?></h1></span>
              </div>
              <!-- /.info-box-content -->
            </div>
             <div class="info-box mb-3 bg-info">
              <span class="info-box-icon"><i class="fas fa-bank"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Pendapatan Bersih HINO (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalpendapatan($y) as $pen){ 
					}
					echo number_format($pen['totalpendapatan']-$sp['totalsparepart']-$gaji); ?></h1></span>
              </div>
              
              <!-- /.info-box-content -->
            </div> 
            
            </hr>
              <div class="info-box mb-3 bg-danger">
              <span class="info-box-icon"><i class="fas fa-bank"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Inv Belum Lunas (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalinBL($y) as $ibl){ 
					}
					echo number_format($ibl['belumlunas']); ?></h1></span>
              </div>
              
              
              <!-- /.info-box-content -->
            </div> 
             <div class="info-box mb-3 bg-danger">
              <span class="info-box-icon"><i class="fas fa-bank"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Inv Belum Lunas SM (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalinBLsm($y) as $iblsm){ 
					}
					echo number_format($iblsm['belumlunas']); ?></h1></span>
              </div>
              
              
              <!-- /.info-box-content -->
            </div> 
</div>

</div>
</div> 

<div class="col-md-6">
<div class="container-fluid">


<div class="card-body">
<div class="info-box mb-3 bg-danger">
              <span class="info-box-icon"><i class="fas fa-globe"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Pendapatan Kotor HDX (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalpendapatankotorHDX($y) as $hdxpenk){ 
					}
					echo number_format($hdxpenk['hdxtotalpendapatankotor']); ?></h1></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <div class="info-box mb-3 bg-warning">
              <span class="info-box-icon"><i class="fas fa-bacon"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Gaji Sopir HDX (<? echo $y; ?>)</strong></span>
                <span class="info-box-number">
                    
                    
                    
                    <h1>
                                       <?php 
                
                 foreach($db->tampilGajiSopirA($y) as $dsn){
                     $namasopir=$dsn['hdxnamasopir'];
                     $grandtotal +=$dsn['gajihdx'];
                     $grandtotalpinjaman +=$dsn['pinjaman'];
                     foreach($db->tampilBulanSopirA($y, $namasopir) as $bs){   }
                     $grandtotalselisih +=$bs['jumlah_baris']*1000000;
                   
                 }

					$totalgaji=($grandtotal-$grandtotalpinjaman)+$grandtotalselisih; ?> 
                       <? echo number_format($totalgaji); ?>
               </h1></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <div class="info-box mb-3 bg-warning">
              <span class="info-box-icon"><i class="fas fa-gears"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Pengeluaran Sparepart HDX (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalsparepartHdx($y) as $sphdx){ 
					}
					echo number_format($sphdx['totalspareparthdx']); ?></h1></span>
              </div>
              <!-- /.info-box-content -->
            </div>
             <div class="info-box mb-3 bg-info">
              <span class="info-box-icon"><i class="fas fa-bank"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Pendapatan Bersih HDX (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalpendapatan($y) as $pen){ 
					}
					echo number_format($hdxpenk['hdxtotalpendapatankotor']-($totalgaji+$sphdx['totalspareparthdx'])); ?></h1></span>
              </div>
              <!-- /.info-box-content -->
            </div> 
            
            <div class="info-box mb-3 bg-info">
              <span class="info-box-icon"><i class="fas fa-bank"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Inv Terbayar (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalinL($y) as $il){ 
					}
					echo number_format($il['lunas']); ?></h1></span>
              </div>
              
              <!-- /.info-box-content -->
            </div> 
            <div class="info-box mb-3 bg-info">
              <span class="info-box-icon"><i class="fas fa-bank"></i></span>

              <div class="info-box-content">
                <span class="info-box-text"><strong>Inv Terbayar SM (<? echo $y; ?>)</strong></span>
                <span class="info-box-number"><h1><?php
					foreach($db->totalinLsm($y) as $ilsm){ 
					}
					echo number_format($ilsm['lunas']); ?></h1></span>
              </div>
              
              <!-- /.info-box-content -->
            </div> 
</div>

</div>
</div> 

</div> 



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
<form id="prosesfilter" action="index.php?f=masterkwitansi&p=kwitansi&action=cpo&periode=semua&num=&a=<? echo $aa; ?>&b=<? echo $bb; ?>" method="POST" class="form-horizontal">
				<div class="form-group row">
					
                  <label class="col-form-label">Cek tanggal</label>
					<div class="col-sm-3">
					    <input type="text" class="form-control"  name="periode" id="periode"  value="semua" hidden >
 <input type="text" class="form-control"  name="sortir2" id="sortir2"  value="<? echo date($a); ?> - <? echo date($b); ?>" >
 </div>
 	<div class="col-sm-3">
  <select id="kendaraan" class="form-control select2bs4" name="kendaraan" style="width:50%">
      <option vaue="Semua">Semua</option>
                                                <?php foreach($db->tampilDataKendaraan() as $kt) { ?>
                                                        <option value="<?php echo $kt['nama_kendaraan']; ?>" <? if($kendaraan==$kt['nama_kendaraan']){ ?> selected <? }else{} ?>><?php echo $kt['nama_kendaraan']; ?></option>
                                                <?php } ?>
        </select>
                                            
	  </div>
	  
						  <div class="col-sm-2">

						<button type="submit" class="btn btn-primary" name="PROSESFILTERDS" id="PROSESFILTERDS">Cek</button>
							 
						  </div>

    </form>
					  </div>	  
					  

              </div>
            </div>
          </div>
        </div>
   

<? }if($session_jobT==1 or $session_jobT==18){ ?>
<?
for($m=1 ; $m<=12 ; $m++){
  foreach($db->pendapatanbulanone($y,$m) as $tes){ 
     $pend1=$tes['bulan'];
     if($pend1==NULL){ $pend2='0';}else{ $pend2=$pend1; }
    $pendapatanarray1 .= "'$pend2'". ", ";
					} 
}



foreach($db->Totalbulan($y) as $to){ 
    $selisihBu=$selisih++;
  
					}
					$spr=1;
foreach($db->Totalsupir($y) as $sp){ 
    $totalsupir=$spr++;
  
					}
 $totalsupir;


 $selisihBulan= $selisihBu;
$totalgaji=(($gajihdx-$gajihdxpinjaman)+(($selisihBulan*$totalsupir)*1000000)); 

foreach($db->gajibulanhdx($y) as $gjhdxbln){ 
  $bulan=$gjhdxbln['bulan'];
    $aa=0;
    foreach($db->tampilGajiSopir($bulan, $y) as $bln) { $aa++; }
    
		$gajihdxbln =$gjhdxbln['gaji']+($aa*1000000);
					    $gajihdxblnarray .= "'$gajihdxbln'". ", ";
					}
foreach($db->totalritasebulan($y) as $r){ 
					
					$rts=$r['ritase']*270000;
					$rtsarray .="'$rts'". ", ";
}
  foreach($db->pendapatanbulan($y) as $penb){ 
      $pend=$penb['pendapatanbersih'];
     $pendapatanarray .= "'$pend'". ", ";
     
					} 
					
  foreach($db->pendapatanbulanhdx($y) as $penbhdx){ 
      $pendhdx=$penbhdx['pendapatanbersih'];
     $pendapatanarrayhdx .= "'$pendhdx'". ", ";
     
					} 
				
foreach($db->totalsparepartbulan($y) as $spar){ 
      $part=$spar['totalsparepart'];
      $sparepartarray .= "'$part'". ", ";
					}
					
foreach($db->totalsparepartbulanhdx($y) as $sparhdx){ 
      $parthdx=$sparhdx['totalsparepart'];
      $sparepartarrayhdx .= "'$parthdx'". ", ";
					}   
   
   ?>
 
 <div class="row">
       <div class="col-md-6">
<div class="container-fluid">
<div class="card card-primary card-outline">

<div class="card-body">
 <canvas id="myChart" style="width:100%;max-width:100%"></canvas>
</div>
</div>
</div>
</div>   

       <div class="col-md-6">
<div class="container-fluid">
<div class="card card-primary card-outline">

<div class="card-body">
 <canvas id="myChartHdx" style="width:100%;max-width:100%"></canvas>
</div>
</div>
</div>
</div>   
  </div>
            <!-- /.card -->
     
        
      </div><!-- /.container-fluid -->
      
 <? } ?>     

      
      
      
    </section>
    <!-- /.content -->

<?

if(isset($_POST['PROSESFILTERTAHUN'])) {
			$sortir = $_POST['filtertahun'];
                                       ?>

				<script>document.location.href='/index.php?f=dashboard&p=dashboard&action=&y=<? echo $sortir; ?>';</script>
<? } ?>
  <!-- /.content-wrapper -->
        </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
    <script type="text/javascript">
        window.onload = function() { jam(); }
       
        function jam() {
            var e = document.getElementById('jam'),
            d = new Date(), h, m, s;
            h = d.getHours();
            m = set(d.getMinutes());
            s = set(d.getSeconds());
       
            e.innerHTML = h +':'+ m +':'+ s;
       
            setTimeout('jam()', 1000);
        }
       
        function set(e) {
            e = e < 10 ? '0'+ e : e;
            return e;
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script>

function addCommas(nStr)
{
    nStr += '';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
        x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
}

const xValues = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

new Chart("myChart", {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{ 
      data: [<?php echo $rtsarray; ?>],
      borderColor: "black",
      backgroundColor: "red",
       label: 'Gaji Sopir',
				borderWidth: 1,
      fill: false
    }, { 
      data: [<?php echo ($sparepartarray); ?>],
      borderColor: "black",
       backgroundColor:"green",
      label: 'Sparepart',
				borderWidth: 1,
      fill: false
    }, { 
      data: [<?php echo $pendapatanarray; ?>],
     borderColor: "black",
       backgroundColor:"blue",
     label: 'Pendapatan',
				borderWidth: 1,
      fill: false
    }]
  },
 options: {
     
			scales: {
				y: {
					beginAtZero: true
				}
			}
		}
});

new Chart("myChartHdx", {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{ 
      data: [<?php echo $gajihdxblnarray; ?>],
      borderColor: "black",
      backgroundColor: "red",
      label: 'Gaji Sopir',
				borderWidth: 1,
      fill: false
    }, { 
      data: [<?php echo $sparepartarrayhdx; ?>],
      borderColor: "black",
       backgroundColor:"green",
      label: 'Sparepart',
				borderWidth: 1,
      fill: false
    }, { 
      data: [<?php echo $pendapatanarrayhdx; ?>],
     borderColor: "black",
       backgroundColor:"blue",
     label: 'Pendapatan',
				borderWidth: 1,
      fill: false
    }]
  },
 options: {
     
			scales: {
				y: {
					beginAtZero: true
				}
			}
		}
});


</script>

