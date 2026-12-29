<?php

if (version_compare(phpversion(), '5.3.0', '>=') == 1) {
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    error_reporting(E_ALL & ~E_NOTICE);
}

class proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
							public function viewProfile() {
		$view = $this->conn->prepare("SELECT * FROM tblprofile  
										");
		$view->execute();
		return $view;
	}
			public function dataperiode($shift, $y) {
                $query = $this->conn->prepare("select * FROM tblperiodegaji WHERE shift_periode='$shift' AND YEAR(periodegaji_awal)='$y';");
		$query->execute();
		return $query;
	}
				public function tampilperiode($id) {
                $query = $this->conn->prepare("select * FROM tblperiodegaji WHERE idperiode_gaji='$id'");
		$query->execute();
		return $query;
	}
					public function tampilgajidetail($id,$kode) {
                $query = $this->conn->prepare("select * FROM tblgajiraw WHERE idperiode_gaji='$id' AND kode_kendaraan_gaji='$kode'");
		$query->execute();
		return $query;
	}
		public function saveCreate($dataCreate) {
 $awal=$dataCreate[':awal'];
    $akhir=$dataCreate[':akhir'];
    $periodea=date('d M', strtotime($awal));
    $periodeb=date('d M Y', strtotime($akhir));
    $shift=$dataCreate[':shift'];

		$save = $this->conn->prepare("INSERT INTO tblperiodegaji( periode_gaji, periodegaji_awal,periodegaji_akhir,shift_periode) VALUES 
                                       ('$periodea - $periodeb','$awal','$akhir','$shift');
                                       ");
	$save->execute();
		
	}
			public function datagaji($shift, $id) {
                $query = $this->conn->prepare("select *  FROM tblgajiraw WHERE shift_gaji='$shift' AND idperiode_gaji ='$id' ");
		$query->execute();
		return $query;
	}

					public function sumGaji($kode, $aa, $bb, $shift) {
                $query = $this->conn->prepare("select SUM(ritase_raw) as jumlah_ritase, SUM(timbangannetto_raw) as timbangannetto_raw, hargasatuan_raw as hargasatuan_raw, SUM(pendapatankotor_raw) as pendapatankotor_raw, SUM(pks_raw) as pks_raw, hargapks_raw as hargapks_raw, SUM(pribadi_raw) as pribadi_raw,
                SUM(pendapatanbersih_raw) as pendapatanbersih_raw FROM hdx_datamasterkwitansi_rawfix WHERE kode_kendaraan_raw='$kode' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb';");
		$query->execute();
		return $query;
	}
	public function groupTpa($kode, $aa, $bb, $shift) {
                $query = $this->conn->prepare("select COUNT(pksasal_raw) as tpa FROM hdx_datamasterkwitansi_rawfix WHERE kode_kendaraan_raw='$kode' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' GROUP BY idsitb_raw ;");
		$query->execute();
		return $query;
	}
				public function datagajisum($id, $nopolisi, $kode) {
                $query = $this->conn->prepare("select * FROM tblgajiraw WHERE idperiode_gaji='$id' AND kode_kendaraan_gaji='$kode'");
		$query->execute();
		return $query;
	}
				public function slipgaji($kode, $aa, $bb, $shift) {
                $query = $this->conn->prepare("
				
	select periodekerja_raw as periodekerja_raw, pksasal_raw as pksasal_raw, no_sitb_raw as no_sitb_raw, namatongkang_raw as namatongkang_raw, SUM(ritase_raw) as jumlah_ritase, SUM(timbangannetto_raw) as timbangannetto_raw, hargasatuan_raw as hargasatuan_raw, SUM(pendapatankotor_raw) as pendapatankotor_raw, pks_raw as pks_raw, hargapks_raw as hargapks_raw, SUM(pribadi_raw) as pribadi_raw, stat_parsial as stat_parsial, periodekerja_raw_parsial as periodekerja_raw_parsial, no_sitb_raw_parsial as no_sitb_raw_parsial FROM hdx_datamasterkwitansi_rawfix WHERE kode_kendaraan_raw='$kode' AND shift_raw='$shift' AND IF(stat_parsial = 1, date(periodekerja_akhir_parsial), date(periodekerja_akhir_raw)) BETWEEN '$aa' AND '$bb' GROUP BY idsitb_raw;
 
 ");
		$query->execute();
		return $query;
	}

					public function datagajiraw($shift, $aa,$bb) {
                $query = $this->conn->prepare("select namasopir_raw as namasopir_raw, kode_kendaraan_raw as kode_kendaraan_raw,nopolisi_raw as nopolisi_raw, SUM(pendapatanbersih_raw) as pendapatanbersih_raw  FROM hdx_datamasterkwitansi_rawfix WHERE shift_raw='$shift' AND IF(stat_parsial = 1, date(periodekerja_akhir_parsial), date(periodekerja_akhir_raw)) BETWEEN '$aa' AND '$bb' GROUP BY kode_kendaraan_raw order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}

					public function tampildatagajinopol($kode, $aa, $bb, $shift) {
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_rawfix WHERE kode_kendaraan_raw='$kode' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' LIMIT 1 ");
		$query->execute();
		return $query;
	}
	
		public function savedatagaji($savedata) {
		     $id=$savedata[':id'];
                  $kode=$savedata[':kode'];
                  $nopolisi=$savedata[':nopolisi'];
				    $periodekwitansi=$savedata[':periodekwitansi'];
                    $penanggungjawab=$savedata[':penanggungjawab'];
                    $dwikarya=$savedata[':dwikarya'];
                    $sinarberkah=$savedata[':sinarberkah'];
                    $sinarparewa=$savedata[':sinarparewa'];
                    $udkembar=$savedata[':udkembar'];
                    $berkatcempaga=$savedata[':berkatcempaga'];
                    $tokolain=$savedata[':tokolain'];
                    $grandtotalpendapanbersih=$savedata[':grandtotalpendapanbersih'];
                    $grandtotalsparepart=$savedata[':grandtotalsparepart'];
                    $grandtotal=$savedata[':grandtotal'];
                    $pottpa=$savedata[':tpa'];
                    $pinj_angsuran=$savedata[':pinj_angsuran'];
                    $pinjaman_dikantor=$savedata[':pinjaman_dikantor'];
                    $claim_cpo=$savedata[':claim_cpo'];
                    $claim_angsuran=$savedata[':claim_angsuran'];
                    $sewa_tanki=$savedata[':sewa_tanki'];

		$save = $this->conn->prepare("UPDATE tblgajiraw 
                                    SET idperiode_gaji ='$id', kode_kendaraan_gaji='$kode', nopolisi_gaji='$nopolisi', dwikarya ='$dwikarya', sinarberkah='$sinarberkah', sinarparewa='$sinarparewa',udkembar='$udkembar',berkatcempaga='$berkatcempaga',
                                    tokolain='$tokolain', tot_potsparepart='$grandtotalsparepart', pottpa='$pottpa',
                                    pinjaman_dikantor='$pinjaman_dikantor', pinj_angsuran='$pinj_angsuran', claim_cpo='$claim_cpo', claim_angsuran='$claim_angsuran', sewa_tanki='$sewa_tanki',
                                    pendapatan_bersih='$grandtotalpendapanbersih' , grandtotal_pendapatanbersih='$grandtotal' ,statgaji_raw='1'
                                    WHERE kode_kendaraan_gaji='$kode' AND idperiode_gaji ='$id';
                                       ");
	$save->execute();
	return $save;
	}
			public function prosesPosting($dataPosting) {
			     $periode=$dataPosting[':periode'];
        $id=$dataPosting[':id'];
    $kode_kendaraan_raw=$dataPosting[':kode_kendaraan_raw'];
    $nopolisi_raw=$dataPosting[':nopolisi_raw'];
    $namasopir_raw=$dataPosting[':namasopir_raw'];
     $tpa=$dataPosting[':tpa'];
     $shift=$dataPosting[':shift'];
    $pendapatanbersih_raw=$dataPosting[':pendapatanbersih_raw'];
$grandtotal=$pendapatanbersih_raw-$tpa;
		$save = $this->conn->prepare("INSERT INTO tblgajiraw( idperiode_gaji, periode_gaji, sopir_gaji, kode_kendaraan_gaji, nopolisi_gaji,tot_potsparepart,pottpa,pendapatan_bersih,grandtotal_pendapatanbersih, shift_gaji) VALUES 
                                       ('$id','$periode','$namasopir_raw','$kode_kendaraan_raw','$nopolisi_raw','0','$tpa','$pendapatanbersih_raw','$grandtotal','$shift');
                                       
                                       ");
	$save->execute();
		
	}
				public function deletePosting($dataDelete) {

        $id=$dataDelete[':id'];
  
		$save = $this->conn->prepare("DELETE FROM tblgajiraw WHERE idperiode_gaji='$id';
                                       
                                       ");
	$save->execute();
		
	}
	public function deleteperiode($id) {
		$delete = $this->conn->prepare("delete from tblperiodegaji where idperiode_gaji = '$id';
  delete from tblgajiraw where idperiode_gaji = '$id';
  
  
  ");
		$delete->execute();
	}


}
  
 ?>