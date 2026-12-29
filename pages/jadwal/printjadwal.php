<?
session_start();
ob_start();
include('../../config/koneksi.php'); 
include("proses.php");
$db=new proses();
$today=date('Y-m-d');
$month=$_GET['month'];
foreach($db->viewProfile() as $pr){
			 }
    ?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><? echo $pr['profile_nama']; ?> | Slip Gaji</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body>

<div class="wrapper">
  <!-- Main content -->
  <section class="invoice">
    <!-- title row -->
    <div class="row">
      <div class="col-12">

<?php foreach($db->tampilDataKaryawan() as $dsn){ 
		$idkaryawan=$dsn['id_karyawan'];
                            ?>     
	 
<table width="100%" border="1">
  <tbody>
    <tr >
      <td><table width="100%" border="0">
        <tbody>
          <tr>
            <td width="3%" align="center">&nbsp;</td>
            <td width="49%" align="center"><img src="../../<? echo $pr['profile_url']; ?>" width="100px" height="100px" /><br>
              <? echo $pr['profile_alamat']; ?></td>
            <td colspan="2"><table width="100%" border="0">
              <tbody>
                <tr>
                  <td colspan="2"><strong>SLIP GAJI</strong>  </td>
                  </tr>
                <tr>
                  <td width="24%">Periode</td>
                  <td width="76%">: 
                    <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo ($gb['gajibulanan_bulan']);  } ?></td>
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
            <td colspan="4"><hr/></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td><strong>PENERIMAAN</strong></td>
            <td colspan="2"><strong>POTONGAN</strong></td>
          </tr>
          <tr>
            <td colspan="4"><table width="100%" border="0">
              <tbody>
                <tr>
                  <td width="3%">&nbsp;</td>
                  <td width="31%">- Gaji Pokok</td>
                  <td width="1%">: </td>
                  <td width="8%" align="right">Rp.  <?php foreach($db->viewGaji($idkaryawan) as $g){ echo number_format($g['gaji_pokok']);  } ?></td>
                  <td width="9%">&nbsp;</td>
                  <td width="16%">- Potongan kasbon</td>
                  <td width="1%">:</td>
                  <td width="12%">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_potongan']);  } ?></td>
                  <td width="19%">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>- Uang Makan</td>
                  <td>: </td>
                  <td align="right">Rp. <?php foreach($db->viewGaji($idkaryawan) as $g){ echo number_format($g['uang_makan']);  } ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td colspan="3">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>- Tunjangan Transportasi</td>
                  <td>: </td>
                  <td align="right">Rp.
                    <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_transport']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>- Tunjangan BPJS</td>
                  <td>: </td>
                  <td align="right">Rp. <?php foreach($db->viewGaji($idkaryawan) as $g){ echo number_format($g['bpjs_ketenagakerjaan']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>- Lembur / Longshift</td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_longshift']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>- Bonus / THR</td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_bonus']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>- Penerimaan Lainnya</td>
                  <td>:</td>
                  <td align="right">Rp. <?php foreach($db->viewGajibulanan($idkaryawan, $month) as $gb){ echo number_format($gb['gajibulanan_lainnya']);  } ?></td>
                  <td>&nbsp;</td>
                  <td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td><strong>Total Penghasilan Bruto</strong></td>
                  <td>:</td>
                  <td align="right">Rp. <? echo number_format($bruto=$g['gaji_pokok']+$g['uang_makan']+$gb['gajibulanan_transport']+$g['bpjs_ketenagakerjaan']+$gb['gajibulanan_longshift']+$gb['gajibulanan_bonus']+$gb['gajibulanan_lainnya']); ?></td>
                  <td>&nbsp;</td>
                  <td><strong>TOTAL PENERIMAAN KARYAWAN</strong></td>
                  <td>:</td>
                  <td><strong>Rp. <? echo number_format($total=$bruto+$gb['gajibulanan_potongan']); ?></strong></td>
                  <td>&nbsp;</td>
                </tr>
              </tbody>
            </table></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td colspan="3"># Terbilang : <? echo terbilang($total); ?></td>
            </tr>
          <tr>
            <td colspan="4">&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td width="35%" align="right">Sampit, <? echo $today;?></td>
            <td width="13%" align="right">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="4" align="center"><table width="468" border="0">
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
		  </table></br><? } ?>
		  <script>
	
	
  window.addEventListener("load", window.print());
</script>
</body>
</html>
	  		<?php 
 
	// FUNGSI TERBILANG OLEH : MALASNGODING.COM
	// WEBSITE : WWW.MALASNGODING.COM
	// AUTHOR : https://www.malasngoding.com/author/admin
 
 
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
		