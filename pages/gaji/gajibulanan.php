

<?php

include("proses.php");
$db=new proses();
?>

   <?php 

    if($_GET['action'] == '') {
		foreach($db->viewProfile() as $pr){
			 } 
		$month=$_GET['month'];
    ?>
   

        <div class="card card-default">
   <div class="card-header">
            <h3 class="card-title">DATA GAJI BULAN </h3>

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
			  <form id="prosesfilter" action="index.php?f=gaji&p=gajibulanan" method="POST" class="form-horizontal">
			 <label class="col-sm-3 col-form-label">Pilih Bulan</label>
			  <div class="col-sm-3">
			  <input type="text" id="date-month" class="form-control datetimepicker-input" data-target="#date-month" data-toggle="datetimepicker" name="date-month" value="<? echo $month; ?>"  readonly  />
			  </div>
			   <div class="col-sm-3">

					<button type="submit" class="btn btn-primary" name="PROSESFILTER" id="PROSESFILTER">Proses</button>
						
							 
			      </div>
				  </form>
			  <a href="#" rel="noopener" onClick="popup_print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print</a>
			  <hr/>
<?php foreach($db->tampilDataKaryawan() as $dsn){ 
		$idkaryawan=$dsn['id_karyawan'];
                            ?>     
	 
<table width="100%" border="1">
  <tbody>
    <tr >
      <td><table width="100%" border="0">
        <tbody>
          <tr>
            <td width="47%" align="center"><img src="<? echo $pr['profile_url']; ?>" width="100px" height="100px" /><br>
              <? echo $pr['profile_alamat']; ?></td>
            <td colspan="2"><table width="100%" border="0">
              <tbody>
                <tr>
                  <td colspan="2"><strong>SLIP GAJI</strong>
                  
					 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-lg-tipekamar-<? echo $idkaryawan; ?>"> Tambah</button>
					 <a style='cursor:pointer; text-decoration:none;' id='<?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo $gb['id_gajibulanan'];  } ?>'  title="Delete" onClick='hapus(this.id)' class="btn btn-danger">Hapus</a>
					  </td>
                  </tr>
                <tr>
                  <td width="24%">Periode</td>
                  <td width="76%">: 
                     <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo date("m-Y",strtotime($gb['gajibulanan_bulan']));  } ?></td>
                </tr>
                <tr>
                  <td>Nama Karyawan</td>
                  <td>: <? echo $dsn['fullname']; ?></td>
                </tr>
                <tr>
                  <td>Jabatan</td>
                  <td>: <? echo $dsn['nama_job_title']; ?></td>
                </tr>
                <tr>
                  <td>Status</td>
                  <td>:</td>
                </tr>
              </tbody>
            </table></td>
            </tr>
          <tr>
            <td colspan="3"><hr/></td>
            </tr>
          <tr>
            <td><strong>PENERIMAAN</strong></td>
            <td colspan="2"><strong>POTONGAN</strong></td>
          </tr>
          <tr>
            <td colspan="3"><table width="100%" border="0">
              <tbody>
                <tr>
                  <td width="23%">- Gaji Pokok</td>
                  <td width="1%">: </td>
                  <td width="11%" align="right">Rp.  <?php foreach($db->viewGaji($idkaryawan) as $g){ echo number_format($g['gaji_pokok']); } ?></td>
                  <td width="12%">&nbsp;</td>
                  <td width="21%">- Potongan kasbon</td>
                  <td width="1%">:</td>
                  <td width="15%">Rp. 
                    <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_kasbon']);  } ?></td>
                  <td width="16%">&nbsp;</td>
                </tr>
                <tr>
                  <td>- Uang Makan</td>
                  <td>: </td>
                  <td align="right">Rp. <?php foreach($db->viewGaji($idkaryawan) as $g){ echo number_format($g['uang_makan']);  } ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td colspan="3">&nbsp;</td>
                </tr>
                <tr>
                  <td>- Tunjangan Transportasi</td>
                  <td>: </td>
                  <td align="right">Rp.
                    <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_transport']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>- Tunjangan BPJS</td>
                  <td>: </td>
                  <td align="right">Rp. <?php foreach($db->viewGaji($idkaryawan) as $g){ echo number_format($g['bpjs_ketenagakerjaan']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>- Lembur / Longshift</td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_longshift']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>- Bonus / THR</td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_bonus']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>- Penerimaan Lainnya</td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_lainnya']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td><strong>Total Penghasilan Bruto</strong></td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_total']+$gb['gajibulanan_kasbon']);  } ?></td>
                  <td>&nbsp;</td>
                  <td><strong>TOTAL PENERIMAAN KARYAWAN</strong></td>
                  <td>:</td>
                  <td><strong>Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_total']);  } ?></strong></td>
                  <td>&nbsp;</td>
                </tr>
              </tbody>
            </table></td>
            </tr>
          <tr>
            <td colspan="3"># Terbilang :
              <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo terbilang($gb['gajibulanan_total']);  } ?>
            </td>
            </tr>
          <tr>
            <td colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td width="37%" align="right">Sampit, <? echo $today;?></td>
            <td width="16%" align="right">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3" align="center"><table width="468" border="0">
              <tbody>
                <tr>
                  <td width="222" align="center">Penerima</td>
                  <td width="31">&nbsp;</td>
                  <td width="201" align="center">AULIA DINAR HOTEL</td>
                </tr>
                <tr>
                  <td rowspan="3">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td rowspan="3">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td align="center"><u><? echo $dsn['fullname']; ?></u></td>
                  <td align="center">&nbsp;</td>
                  <td align="center"><u>Teti Mariati</u></td>
                </tr>
                <tr>
                  <td align="center"><? echo $dsn['nama_job_title']; ?></td>
                  <td align="center">&nbsp;</td>
                  <td align="center">Manager</td>
                </tr>
              </tbody>
            </table></td>
            </tr>
          </tbody>
        </table></td>
    </tr>
    </tbody>
</table>
			  
			  
			  <hr/>
			  
					<!-- /.modal-content -->
 <div class="modal fade" id="modal-lg-tipekamar-<? echo $idkaryawan; ?>">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Isi Data Gaji <? echo $dsn['fullname']; ?></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
		  <form id="formtipekamar" action="index.php?f=gaji&p=gajibulanan&action=" method="POST" class="form-horizontal">
            <div class="modal-body">
				
				<div class="row"> 
              <div class="col-md-6">
				   <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tanggal</label>
                          <div class="col-sm-8">
                           <input type="text" id="tanggal" class="form-control datetimepicker-input" data-target="#tanggal" data-toggle="datetimepicker" name="tanggal" value="<? echo $month; ?>-01"  />
							  
                          </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Gaji Pokok</label>
                          <div class="col-sm-8">
                           <input type="text" id="gajipokok" class="form-control" name="gajipokok" value="<? echo $g['gaji_pokok']; ?>"  />
							  <input hidden="" type="text" id="idkaryawan" class="form-control" name="idkaryawan" value="<? echo $idkaryawan; ?>"  />
                          </div>
                </div>
				  
			
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Uang Makan</label>
                          <div class="col-sm-8">
                           <input type="text" id="uangmakan" class="form-control" name="uangmakan" value="<? echo $g['uang_makan']; ?>"  />
                          </div>
                </div>
					 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tunjangan Transportasi</label>
                          <div class="col-sm-8">
                           <input type="number" id="tunjangantransport" class="form-control" name="tunjangantransport" value=""  />
                       </div>
                </div>
						 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Tunjangan BPJS</label>
                          <div class="col-sm-8">
                           <input type="number" id="tunjanganbpjs" class="form-control" name="tunjanganbpjs" value="<? echo $g['bpjs_ketenagakerjaan']; ?>"  />
                       </div>
                </div>
						 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Lembur / Longshift (Hari)</label>
                          <div class="col-sm-8">
                           <input type="number" id="lembur" class="form-control" name="lembur" value=""  />
                           <input type="number" id="longshift" class="form-control" name="longshift" value="<? echo $g['longshift']; ?>" readonly=""  />
                       </div>
                </div>
						 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Bonus / THR</label>
                          <div class="col-sm-8">
                           <input type="number" id="bonus" class="form-control" name="bonus" value=""  />
                       </div>
                </div>
						 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Lainnya</label>
                          <div class="col-sm-8">
                           <input type="number" id="lainnya" class="form-control" name="lainnya" value=""  />
                       </div>
							 
                </div>
				</div>
			
				<div class="col-md-6">
				
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Keterangan</label>
                          <div class="col-sm-8">
                           <textarea id="keterangan" class="form-control" name="keterangan" rows="6"></textarea>
                          </div>
                </div>
					 <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Potongan Kasbon</label>
                          <div class="col-sm-8">
                           <input type="number" id="kasbon" class="form-control" name="kasbon" value=""  />
                       </div>
							 
                </div>
				</div>
				</div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary" name="SAVE">Save Gaji</button>
            </div>
			  </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->			
			  </div>		  
			  
			  
  <? } ?>


			</div></div>



	<?php
        //============================ ELSE IF ============================
        }

        ?>

	<?	if(isset($_POST['PROSESFILTER'])) {
			$sortir = $_POST['date-month'];
                                       ?>

				<script>document.location.href='index.php?f=gaji&p=gajibulanan&month=<?echo $sortir; ?>&action=';</script>		
			
	<!-- /.LOGIC -->		
<? } if(isset($_POST['SAVE'])) {
			$idkaryawan=$_POST['idkaryawan'];
			$tanggal=$_POST['tanggal'];
			$gajipokok = $_POST['gajipokok'];
			$uangmakan = $_POST['uangmakan'];
			$tunjangantransport = $_POST['tunjangantransport'];
			$tunjanganbpjs = $_POST['tunjanganbpjs'];
			$lembur = $_POST['lembur']*$_POST['longshift'];
			$bonus = $_POST['bonus'];
			$lainnya = $_POST['lainnya'];
			$keterangan = $_POST['keterangan'];
	$kasbon = $_POST['kasbon'];
	$month=date('Y-m', strtotime($tanggal));
	$total=($gajipokok+$uangmakan+$tunjangantransport+$tunjanganbpjs+$lembur+$bonus+$lainnya)-$kasbon;
			
				$dataGajibulanan = array(
					':id_karyawan'=>$idkaryawan,
					':gajibulanan_tanggal'=>$tanggal,
					':gajibulanan_gajipokok'=>$gajipokok , 
					':gajibulanan_uangmakan'=>$uangmakan,
					':gajibulanan_bpjsket'=>$tunjanganbpjs,
					':gajibulanan_transport'=>$tunjangantransport,
					':gajibulanan_longshift'=>$lembur,
					':gajibulanan_bonus'=>$bonus,
					':gajibulanan_lainnya'=>$lainnya,
					':gajibulanan_keterangan'=>$keterangan,
					':gajibulanan_potongan'=>$kasbon,
					':gajibulanan_total'=>$total
					);
                     $save = $db->saveGajibulanan($dataGajibulanan);
				?>        
                                   
	
	<script>document.location.href='index.php?f=gaji&p=gajibulanan&month=<?echo $month; ?>';</script><?php 
			
                

		
		}	if(isset($_POST['UPDATE'])) {
			$id = $_POST['id'];
			$nama = $_POST['nama'];
			$harga = $_POST['harga'];
	$lamahari = $_POST['lamahari'];
			$keterangan = $_POST['keterangan'];
			
				$dataMenu = array(
				':id'=>$id , 
					':nama'=>$nama , 
					':harga'=>$harga,
					':lamahari'=>$lamahari,
					':keterangan'=>$keterangan
					);
                     $save = $db->updateMenu($dataMenu);
				?>        
                                   
	
	<script>document.location.href='index.php?f=menulaundry&p=menulaundry&action=';</script>
  <? } ?>
	 
 
	 <script>
   function hapus(id) {
        $( "#dialog-confirm" ).dialog({
     resizable: false,
      height: "auto",
      width: 350,
      modal: true,
	
			buttons: {
			Yes: function() {
					$.ajax({
	                url : 'index.php?f=gaji&p=delete',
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
		<?php 
 

 
	function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = penyebut($nilai - 10). " Belas";
		} else if ($nilai < 100) {
			$temp = penyebut($nilai/10)." Puluh". penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " Seratus" . penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = penyebut($nilai/100) . " Ratus" . penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " Seribu" . penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = penyebut($nilai/1000) . " Ribu" . penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = penyebut($nilai/1000000) . " Juta" . penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = penyebut($nilai/1000000000) . " Milyar" . penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = penyebut($nilai/1000000000000) . " Trilyun" . penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim(penyebut($nilai));
		} else {
			$hasil = trim(penyebut($nilai));
		}     		
		return $hasil;
	}
 

	?>
	<script type="text/javascript">
	var s5_taf_parent = window.location;
	function popup_print(){
window.open('pages/gaji/printgajibulanan.php?month=<? echo $month; ?>','page','toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=0,width=750,height=600,left=50,top=50,titlebar=yes')
}
		
</script>
