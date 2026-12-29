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


		public function tampilMasterKwitansi($aa,$bb) {
		    	$month1=date('Y-m-01', strtotime($aa));
		$month2=date('Y-m-t', strtotime($bb));
		$sql = $this->conn->prepare("select * from datamasterkwitansi_fix
		WHERE date(tanggal) BETWEEN '$month1' AND '$month2'
		");
		$sql->execute();
		return $sql;
	}
			public function tampilMasterKwitansiedit($id) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE idsitb_raw='$id'
		");
		$sql->execute();
		return $sql;
	}
	public function deleteSitb($id) {
		$delete = $this->conn->prepare("delete from datamasterkwitansi_fix where idsitb = '$id'");
			$delete->execute();
	}
	public function deleteRaw($id) {
		$delete = $this->conn->prepare("delete from hdx_datamasterkwitansi_rawfix where idsitb_raw = '$id';
		delete from hdx_datamasterkwitansi_rawsum where idsitb_rawsum = '$id';");
			$delete->execute();
	}
	
		public function tampilSitb($year) {
		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE year(periodekerja_awal_raw)='$year' group by idsitb_raw
		");
		$sql->execute();
		return $sql;
	}
		public function tampilSitbtgl($aa,$bb) {
		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb'  group by idsitb_raw
		");
		$sql->execute();
		return $sql;
	}
	public function tampilSitbtglsum($aa,$bb) {
		$sql = $this->conn->prepare("select idsitb_raw, no_sitb_raw,periodekerja_raw, pksasal_raw, tujuan_raw, namatongkang_raw, SUM(timbangannetto_raw) as timbangannetto_raw,
  SUM(pendapatankotor_raw) as pendapatankotor_raw, SUM(grandtotalbbm_raw) as grandtotalbbm_raw, SUM(pribadi_raw) as pribadi_raw, SUM(pendapatanbersih_raw) as pendapatanbersih_raw from hdx_datamasterkwitansi_rawfix
		WHERE date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb'  group by idsitb_raw
		");
		$sql->execute();
		return $sql;
	}
		public function tampilMasterKwitansiSitb($aa,$bb, $n) {
		 $month1=date('Y-m-01', strtotime($aa));
		$month2=date('Y-m-t', strtotime($bb));
		$sql = $this->conn->prepare("select idsitb_raw as idsitb, no_sitb_raw as no_sitb, periodekerja_raw as periodekerja,SUM(timbangannetto_raw) as timbangannetto_raw ,SUM(pendapatankotor_raw) as totalpendapatankotor, 
		SUM(grandtotalbbm_raw) as totalbbm, SUM(bbmtunai_raw) as totalbbmtunai, 
		SUM(pribadi_raw) as totalpribadi, SUM(pendapatanbersih_raw) as totalpendapatanbersih
		from hdx_datamasterkwitansi_rawfix
		WHERE  shift_raw='$n'  AND date(periodekerja_akhir_raw) BETWEEN '$month1' AND '$month2'  GROUP BY periodekerja_raw
		");
		$sql->execute();
		return $sql;
	}
				public function countSitb($nositb) {

		$sql = $this->conn->prepare("select COUNT(no_sitb) as count
		from datamasterkwitansi_fix
		WHERE no_sitb='$nositb' Group by nopolisi
		");
		$sql->execute();
		return $sql;
	}


			public function tampilMasterKwitansiDetail($periode, $kendaraan) {

		$sql = $this->conn->prepare("select *
		from datamasterkwitansi_fix
		WHERE idsitb IN ($periode) AND kode_kendaraan='$kendaraan' 
		"); 
		$sql->execute();
		return $sql;
	}

				public function tampilMasterKwitansiDetailPilihan($aa, $bb, $kendaraan) {
		    	$month1=date('Y-m-d', strtotime($aa));
		$month2=date('Y-m-d', strtotime($bb));
		$sql = $this->conn->prepare("select periodekerja, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE date(periodekerja_akhir) BETWEEN '$month1' AND '$month2' AND kode_kendaraan='$kendaraan' group by periodekerja, nopolisi 
		");
		$sql->execute();
		return $sql;
	}
				public function tampilMasterKwitansiDetail2($periode) {


		$sql = $this->conn->prepare("select periodekerja,periodekerja_awal,periodekerja_akhir, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE idsitb IN ($periode) group by periodekerja, nopolisi 
		");
		$sql->execute();
		return $sql;
	}
					public function tampilMasterKwitansiDetailCPO($n,$shift, $aa, $bb) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE kode_kendaraan_raw='$n' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb'  ORDER BY tanggal_raw 
		");
		$sql->execute();
		return $sql;
	}
						public function dataRawParsial() {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE stat_parsial='1'   GROUP BY idsitb_raw 
		");
		$sql->execute();
		return $sql;
	}
						public function tampilMasterKwitansiDetailCPOsopir($n, $shift, $aa, $bb) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE namasopir_raw='$n' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb'  ORDER BY tanggal_raw 
		");
		$sql->execute();
		return $sql;
	}
						public function tampilMasterKwitansiDetailSITB($shift, $id, $aa, $bb) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE idsitb_raw='$id' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb'  ORDER BY nopolisi_raw 
		");
		$sql->execute();
		return $sql;
	}
			public function tampilMasterKwitansiDetailKendaraan($kendaraan, $aa, $bb) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE kode_kendaraan_raw='$kendaraan' AND date(periodekerja_awal_raw) BETWEEN '$aa' AND '$bb'  
		");
		$sql->execute();
		return $sql;
	}
					public function tampilSitbDetail($aa, $bb) {

		$sql = $this->conn->prepare("select no_sitb, periodekerja, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE  date(periodekerja_awal) BETWEEN '$aa' AND '$bb' group by periodekerja, nopolisi ORDER by no_sitb
		");
		$sql->execute();
		return $sql;
	}
	public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
		public function cekPeriodekerja($periode) {
		$sql = $this->conn->prepare("select * from datamasterkwitansi_fix WHERE periodekerja='$periode' GROUP BY periodekerja");
		$sql->execute();
		return $sql;
	}
				public function tampilSopirGaji($aa,$bb, $namasopir) {
		$sql = $this->conn->prepare(" 
		select SUM(if(timbangannetto<10,(pendapatankotor*0.30)-(pribadi),0))  as total, SUM(if(timbangannetto>10,(hargasatuan*1000)-(pribadi),0))  as totaldua  from datamasterkwitansi_fix
		where namasopir='$namasopir' AND date(tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}

	
					public function tampilSparepart($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_grandtotal) as sparepart   from tblpengeluaransparepart 
		
		where id_kendaraan='$kendaraan' AND date(pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
						public function tampilSparepart11($periode, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_total) as sparepart   from tblpengeluaransparepart a
		JOIN tblkendaraan b ON b.id_kendaraan=a.id_kendaraan
		where b.nama_kendaraan='$kendaraan' AND a.idsitb_sparepart IN ($periode)
	");
		$sql->execute();
		return $sql;
	}
							public function tampilSparepart2($aa,$bb) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_grandtotal) as sparepart   from tblpengeluaransparepart a
		
		where  date(pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
						public function tampilSparepart22($periode) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_total) as sparepart   from tblpengeluaransparepart a
		JOIN tblkendaraan b ON b.id_kendaraan=a.id_kendaraan
		where a.idsitb_sparepart IN ($periode)
	");
		$sql->execute();
		return $sql;
	}


}
  
 ?>