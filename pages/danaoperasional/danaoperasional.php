<?
include("proses.php");
$db=new proses();
$idtopup=$_GET['id'];
?>

 <section class="content">
      <div class="container-fluid">
    <div class="row">


<div class="col-md-6">
<div class="card card-primary card-outline">
<div class="card-header">
  <h3 class="card-title"> UPDATE DANA OPERASIONAL SAAT INI</h3>
</div>
<div class="card-body">
 <?
 foreach($db->danaoperasional() as $dsn){ }
 ?>
 <font size="15" >Rp. <? echo number_format($dsn['nominal_danaoperasional']); ?> </font>
</div>
</div>

<div class="card card-primary card-outline">
<div class="card-header">
  <h3 class="card-title">DANA SELISIH LAPANGAN</h3>
</div>
<div class="card-body">
 <?
 foreach($db->danaselisihlapangan() as $dsl){ }
 ?>
 <font size="15" >Rp. <? echo number_format($dsl['nominaldanalapangan']); ?> </font>
</div>
</div>

<div class="card card-danger">
<div class="card-header">
<h3 class="card-title">Dana Diluar</h3>
</div>

<div class="card-body">
    <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >Nama</th>
                    <th >Peruntukan</th>
                    <th>Nominal</th>
                   
					<th >keterangan</th>
					<th >Action</th>
           
                 

                                    </tr>
                                </thead>
                                <tbody>
<?
$no=0;
 foreach($db->dataTransaksiOperasionaluncomplete() as $ds){
 $no++;    
   ?>  
     
          
                                    <tr class="odd gradeX">
                                <td><?php echo $no; ?></td>
                                 <td><? echo $ds['tglpengeluaran_operasional']; ?></td>
                                  <td><? echo $ds['nama_operasional']; ?></td>
                                      <td><? echo $ds['peruntukanpengeluaran_operasional']; ?></td>
                                        <td>Rp. <?  echo number_format($ds['nominalpengeluaran_operasional']); $nominal +=$ds['nominalpengeluaran_operasional']; ?> </td>
                                    
                                            
					<td align="left"><?php echo $ds['keteranganpengeluaran_operasional']; ?></td>
						<td align="left"><a href="index.php?f=danaoperasional&p=transaksidanaoperasional&action=transaksioperasionaldetail&a=&b=&id=<? echo $ds['idpengeluaran_operasional']; ?>"> <button type="button" class="btn btn-primary">
                  Pilih
				   </button></a></td>
    
                                
                                 

                                    </tr>

                          
<? }
?>
                      </tbody>
                      <tfoot>
                          <tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                               <td>Rp. <? echo number_format($nominal); ?></td>
                             
                              <td></td>
                              <td></td>
                              </tr>
                      </tfoot>
                               
              </table>  
</div>
</div>


<div class="card card-info">
<div class="card-header">
<h3 class="card-title">History Dana 5 Transaksi terahir</h3>
</div>
<div class="card-body">
    <table class="table table-striped table-bordered table-hover" id="example1" width="100%">
                                <thead>
                                    <tr>
                                   <th >No</th>
                    <th >Tanggal</th>
                    <th >Nama</th>
                    <th >Peruntukan</th>
                    <th>Nominal</th>
                    <th >Nominal Aktual</th>
					<th >keterangan</th>
           
                 

                                    </tr>
                                </thead>
                                <tbody>
<?
$n=0;
 foreach($db->dataTransaksiOperasionalcomplete() as $d){
 $n++;    
   ?>  
     
          
                                    <tr class="odd gradeX">
                                <td><?php echo $n; ?></td>
                                 <td><? echo $d['tglpengeluaran_operasional']; ?></td>
                                  <td><? echo $d['nama_operasional']; ?></td>
                                      <td><? echo $d['peruntukanpengeluaran_operasional']; ?></td>
                                        <td>Rp. <?  echo number_format($d['nominalpengeluaran_operasional']); $nominal+=$dsn['nominalpengeluaran_operasional']; ?> </td>
                                      <td>Rp. <? echo number_format($d['nominalpengeluaran_operasional_aktual']); $nominalaktual+=$dsn['nominalpengeluaran_operasional_aktual']; ?></td>
                                            
					<td align="left"><?php echo $d['keteranganpengeluaran_operasional']; ?></td>
    
                                
                                 

                                    </tr>

                          
<? }
?>
                      </tbody>
                               
              </table>  

</div>
</div>
</div>


<?php
 foreach($db->tampilDanaTopupEd($idtopup) as $edt){
 }
                            ?>  
<div class="col-md-6">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">Top Up Dana</h3>
</div>
<div class="card-body">
    
   <form id="formtipekamar" action="index.php?f=danaoperasional&p=danaoperasional&action=" enctype="multipart/form-data"  method="POST" class="form-horizontal">
           
               <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                          
							  <div class="input-group date" id="tanggal" data-target-input="nearest">
		               <input value="<? if($idtopup==NULL){ echo $today; }else{ echo $edt['tglpengeluaran_operasional']; } ?>" id="tanggal" name="tanggal" type="text" class="form-control datetimepicker-input" readonly="true" data-target="#tanggal" data-toggle="datetimepicker" />
                        <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
					  </div></div>
                          </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Nominal</label>
                          <div class="col-sm-8">
                           	<input type="text" id="ided" class="form-control" name="ided" value="<? echo $edt['idpengeluaran_operasional']; ?>" hidden  />
							   <input type="text" id="aktual" class="form-control" name="aktual" value="<? echo $dsn['nominal_danaoperasional']; ?>" hidden />
							   <input type="text" class="form-control number-separator"  name="nominal1" id="nominal1" value="<? echo $edt['nominalmasuk_operasional']; ?>"  />
							    <input type="text" id="nominal" name="nominal" hidden />
							    <input type="text" class="form-control"  name="nominalold" id="nominalold" value="<? echo $edt['nominalmasuk_operasional']; ?>"  hidden />	    
							    
							    
                          </div>
                </div>
                 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           	<input type="text" id="keterangan" class="form-control" name="keterangan" value="<? echo $edt['nama_operasional']; ?>"   />
							    
							    
							    
                          </div>
                </div>

			
		
				
				
            </div>
            <div class="modal-footer justify-content-between">
             <? if($idtopup==NULL){ ?>
              <button type="submit" class="btn btn-primary" name="SAVETOPUP">Top Up</button>
              <? }else{ ?>
       <button type="submit" class="btn btn-primary" name="EDITTOPUP">Update</button>
       <? } ?>
			  </form>  


</div>
</div>

<div class="card card-primary">
<div class="card-header">
<h3 class="card-title">History Top Up Dana </h3>
</div>
<div class="card-body">
<table class="table table-striped table-bordered table-hover" id="example2" >
                                <thead>
                                    <tr>
                                        <th>No </th>
                  					<th>Tanggal</th>
                  <th>Nominal</th>
                   <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                            <?php
							$i='1';
                            foreach($db->tampilDanaTopup() as $dt){
								
                            ?>               
                                    <tr class="odd gradeX">
                                        <td><?php echo $i++; ?></td>
                                        <td>
                                            <?php echo $dt['tglpengeluaran_operasional']; ?>

                                      </td>
                                      <td >
                                         Rp. <?php echo number_format($dt['nominalmasuk_operasional']); $tottopup +=$dt['nominalmasuk_operasional'];?>
                                    
                                      </td>
                                       <td >
                                      <a href="index.php?i=hdx&f=danaoperasional&p=danaoperasional&action=&id=<? echo $dt['idpengeluaran_operasional']; ?>"> <button type="button" class="btn btn-primary">
                Edit
				   </button></a>
                                    
                                      </td>
                                    </tr>
                                    
                                    
     

                                    
                            <?php } ?>
                            <tfoot>
                                <tr>
                                <td>
                                    
                                </td>
                                <td><strong>TOTAL</strong></td>
                                <td><strong>Rp. <? echo number_format($tottopup); ?></strong></td></tr>
                            </tfoot>
                                </tbody>
                            </table>     
</div>
<div class="card-footer">
<button type="submit" class="btn btn-primary">Lihat lebih banyak</button>
</div>
</div>
</div>


</div> 

</div>
</section>



			
	
			
	<? if(isset($_POST['SAVETOPUP'])) {
	        $tanggal = $_POST['tanggal'];
			$aktual = $_POST['aktual'];
			$nominal = $_POST['nominal'];
			$keterangan = $_POST['keterangan'];
		    $update=$aktual+$nominal;
			
				$topup = array(
					':tanggal'=>$tanggal , 
					':update'=>$update,
					':aktual'=>$aktual,
					':nominal'=>$nominal,
					':keterangan'=>$keterangan,
					);
                     $update = $db->updateTopup($topup);
                     $save = $db->saveTopup($topup);
				?>        
				<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&f=danaoperasional&p=danaoperasional&action=';</script>
			
		<? } ?>		
			<? if(isset($_POST['EDITTOPUP'])) {
			    $id = $_POST['ided'];
	        $tanggal = $_POST['tanggal'];
			$aktual = $_POST['aktual'];
			$nominal = $_POST['nominal'];
			$keterangan = $_POST['keterangan'];
			$nominalold = $_POST['nominalold'];
		    $updateold=$aktual-$nominalold;
		    $update=$updateold+$nominal;
			
				$topup = array(
				    	':id'=>$id, 
					':tanggal'=>$tanggal , 
					':update'=>$update,
					':aktual'=>$aktual,
					':nominal'=>$nominal,
					':keterangan'=>$keterangan
					);
                     $update = $db->updateTopup($topup);
                     $save = $db->editTopup($topup);
				?>        
				<script>alert('Your data has been save.');</script>
	<script>document.location.href='index.php?i=hdx&f=danaoperasional&p=danaoperasional&action=';</script>
			
		<? } ?>		
		
		 <script src="https://cdn.jsdelivr.net/gh/amiryxe/easy-number-separator/easy-number-separator.js"></script>	
<script>
    easyNumberSeparator({
      selector: '.number-separator',
      separator: '.',
      decimalSeparator: ',',
      resultInput: '#nominal',
    })
  </script>

			