<?php

if (version_compare(phpversion(), '5.3.0', '>=') == 1) {
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    error_reporting(E_ALL & ~E_NOTICE);
}
class Proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
	

	public function totalhino() {
		$event = $this->conn->prepare("select count(id_kendaraan) as totalhino FROM tblkendaraan
		
		");
		$event->execute();
		return $event;
		
	}
		public function totals3() {
		$event = $this->conn->prepare("select count(nama_kendaraan_ul) as totals3 FROM tblkendaraan_ul WHERE shift_ul='3'
		
		");
		$event->execute();
		return $event;
		
	}
	
		public function totalhdx() {
		$event = $this->conn->prepare("select count(id_hdxkendaraan) as totalhdx FROM tblhdxkendaraan WHERE kategori_hdx='SM'
		
		");
		$event->execute();
		return $event;
		
	}
		public function totalhdxu6() {
		$event = $this->conn->prepare("select count(id_hdxkendaraan) as totalhdx FROM tblhdxkendaraan WHERE kategori_hdx='SM U6'
		
		");
		$event->execute();
		return $event;
		
	}
	public function tampilGajiSopir($bulan,$y) {
		$sql = $this->conn->prepare("select namasopir_raw as hdxnamasopir from hdx_datamasterkwitansi_rawfix WHERE MONTH(periodekerja_akhir_raw)='$bulan' AND YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='SM' GROUP BY namasopir_raw
		 ORDER BY namasopir_raw ASC;");
		$sql->execute();
		return $sql;
	}
			public function pendapatanbulanone($y,$m) {
		$event = $this->conn->prepare("select  SUM(pendapatanbersih_raw) as pendapatanbersih, MONTH(periodekerja_awal_raw) as bulan FROM hdx_datamasterkwitansi_rawfix WHERE year(periodekerja_awal_raw)='$y' AND MONTH(periodekerja_awal_raw)='$m' AND shift_raw='H' group by MONTH(periodekerja_awal_raw),
  YEAR(periodekerja_awal_raw);
		
		");
		$event->execute();
		return $event;
		
	}
			public function gajibulanhdx($y) {
		$event = $this->conn->prepare("
  SELECT SUM((hargasatuan_raw*ritase_raw*1000)-pribadi_raw) as gaji, MONTH(periodekerja_akhir_raw) as bulan FROM hdx_datamasterkwitansi_rawfix WHERE YEAR(periodekerja_akhir_raw)='$y'
  AND shift_raw='SM' group by MONTH(periodekerja_akhir_raw),
  YEAR(periodekerja_akhir_raw );
 
		
		");
		$event->execute();
		return $event;
		
	}
				public function tampilGajiSopirA($y) {
		$sql = $this->conn->prepare("select namasopir_raw, SUM(ritase_raw) as hdxritase, SUM(ritase_raw*hargasatuan_raw*1000) as gajihdx, SUM(pribadi_raw) as pinjaman from hdx_datamasterkwitansi_rawfix WHERE YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='SM' GROUP BY namasopir_raw
		 ORDER BY namasopir_raw ASC");
		$sql->execute();
		return $sql;
	}
					public function tampilBulanSopirA($y,$namasopir) {
		$sql = $this->conn->prepare("select  COUNT(*) as jumlah_baris  from (select * from   hdx_datamasterkwitansi_fix WHERE hdxnamasopir='$namasopir' AND YEAR(hdxperiodekerja_akhir)='$y' GROUP BY YEAR(hdxperiodekerja_akhir), MONTH(hdxperiodekerja_akhir) ) as jumlah
		 ");
		$sql->execute();
		return $sql;
	}
		public function pendapatanbulan($y) {
		$event = $this->conn->prepare("select  SUM(pendapatanbersih) as pendapatanbersih, MONTH(periodekerja_akhir) as bulan FROM datamasterkwitansi_fix WHERE year(periodekerja_akhir)='$y' group by MONTH(periodekerja_akhir),
  YEAR(periodekerja_akhir);
		
		");
		$event->execute();
		return $event;
		
	}
	
			public function totalinBL($y) {
		$event = $this->conn->prepare("select  SUM(diterima_inv) as belumlunas FROM tblinv_hdx WHERE status_inv='1' AND year(tgl_inv)='$y';
		
		");
		$event->execute();
		return $event;
		
	}
		public function totalinBLsm($y) {
		$event = $this->conn->prepare("select  SUM(grandtotal_inv) as belumlunas FROM tblinv_sm WHERE status_inv='1' AND year(tgl_inv)='$y';
		
		");
		$event->execute();
		return $event;
		
	}
				public function totalinL($y) {
		$event = $this->conn->prepare("select  SUM(terbayar_inv) as lunas FROM tblinv_hdx WHERE status_inv='2' AND year(tgl_inv)='$y';
		
		");
		$event->execute();
		return $event;
		
	}
					public function totalinLsm($y) {
		$event = $this->conn->prepare("select  SUM(terbayar_inv) as lunas FROM tblinv_sm WHERE status_inv='2' AND year(tgl_inv)='$y';
		
		");
		$event->execute();
		return $event;
		
	}
	
			public function pendapatanbulanhdx($y) {
		$event = $this->conn->prepare("select  SUM(pendapatanbersih_raw) as pendapatanbersih, MONTH(periodekerja_akhir_raw) as bulan FROM hdx_datamasterkwitansi_rawfix WHERE year(periodekerja_akhir_raw)='$y' AND shift_raw='SM' group by MONTH(periodekerja_akhir_raw),
  YEAR(periodekerja_akhir_raw);
		
		");
		$event->execute();
		return $event;
		
	}
			public function totalsparepartbulan($y) {
		$event = $this->conn->prepare("SELECT SUM(pengeluaransparepart_grandtotal) as totalsparepart, MONTH(pengeluaransparepart_tanggal) as bulanspare FROM tblpengeluaransparepart WHERE YEAR(pengeluaransparepart_tanggal)='$y' group by MONTH(pengeluaransparepart_tanggal),
  YEAR(pengeluaransparepart_tanggal);
		
		");
		$event->execute();
		return $event;
		
	}
				public function totalsparepartbulanhdx($y) {
		$event = $this->conn->prepare("SELECT SUM(hdxpengeluaransparepart_grandtotal) as totalsparepart, MONTH(hdxpengeluaransparepart_tanggal) as bulanspare FROM tblhdxpengeluaransparepart WHERE YEAR(hdxpengeluaransparepart_tanggal)='$y' group by MONTH(hdxpengeluaransparepart_tanggal),
  YEAR(hdxpengeluaransparepart_tanggal);
		
		");
		$event->execute();
		return $event;
		
	}
	
		public function totalsparepart($y) {
		$event = $this->conn->prepare("SELECT SUM(pengeluaransparepart_grandtotal) as totalsparepart FROM tblpengeluaransparepart WHERE YEAR(pengeluaransparepart_tanggal)='$y'
		
		");
		$event->execute();
		return $event;
		
	}
			public function totalsparepartHdx($y) {
		$event = $this->conn->prepare("SELECT SUM(hdxpengeluaransparepart_grandtotal) as totalspareparthdx FROM tblhdxpengeluaransparepart WHERE YEAR(hdxpengeluaransparepart_tanggal)='$y'
		
		");
		$event->execute();
		return $event;
		
	}
			public function totalpendapatan($y) {
		$event = $this->conn->prepare("SELECT SUM(pendapatanbersih) as totalpendapatan FROM datamasterkwitansi_fix WHERE YEAR(periodekerja_akhir)='$y'
		
		");
		$event->execute();
		return $event;
		
	}
				public function totalpendapatankotor($y) {
		$event = $this->conn->prepare("SELECT SUM(pendapatanbersih_raw) as totalpendapatankotor FROM hdx_datamasterkwitansi_rawfix WHERE YEAR(periodekerja_akhir_raw)='$y'
		AND shift_raw='H'
		");
		$event->execute();
		return $event;
		
	}
					public function totalpendapatankotorHDX($y) {
		$event = $this->conn->prepare("SELECT SUM(pendapatanbersih_raw) as hdxtotalpendapatankotor FROM hdx_datamasterkwitansi_rawfix WHERE YEAR(periodekerja_akhir_raw)='$y'
		AND shift_raw='SM'
		");
		$event->execute();
		return $event;
		
	}
					public function Totalbulan($y) {
		$event = $this->conn->prepare("SELECT * FROM hdx_datamasterkwitansi_rawfix WHERE YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='H' GROUP BY MONTH(periodekerja_akhir_raw)
		
		");
		$event->execute();
		return $event;
		
	}
					public function Totalsupir($y) {
		$event = $this->conn->prepare("SELECT * FROM hdx_datamasterkwitansi_rawfix WHERE YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='H' GROUP BY namasopir_raw
		
		");
		$event->execute();
		return $event;
		
	}
	
		public function totalritase($y) {
		$event = $this->conn->prepare("select count(ritase_raw) as ritase, count(ritase_raw*pengali_raw) as ripe FROM hdx_datamasterkwitansi_rawfix
		WHERE NOT periodekerja_raw='01 Jan - 01 Jan 1970' AND YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='H'
		");
		$event->execute();
		return $event;
		
	}

			public function totalgajiHino($y) {
		$event = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_rawfix
		WHERE NOT periodekerja_raw='01 Jan - 01 Jan 1970' AND YEAR(periodekerja_akhir_raw)='$y'
  AND shift_raw='H'
		");
		$event->execute();
		return $event;
		
	}
	public function totalritasebulan($y) {
		$event = $this->conn->prepare("select count(ritase_raw) as ritase FROM hdx_datamasterkwitansi_rawfix WHERE NOT periodekerja_raw='01 Jan - 01 Jan 1970' AND YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='SM' GROUP BY MONTH(periodekerja_akhir_raw);
		");
		$event->execute();
		return $event;
		
	}
		public function totalritaseHDX($y) {
		$event = $this->conn->prepare("select SUM(ritase_raw) as ritase FROM hdx_datamasterkwitansi_rawfix
		WHERE NOT periodekerja_raw='01 Jan - 01 Jan 1970' AND YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='SM'
		");
		$event->execute();
		return $event;
		
	}
			public function totalritaseHDXs3($y) {
		$event = $this->conn->prepare("select SUM(ritase_raw) as ritase FROM hdx_datamasterkwitansi_rawfix
		WHERE NOT periodekerja_raw='01 Jan - 01 Jan 1970' AND YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='3'
		");
		$event->execute();
		return $event;
		
	}
			public function totalritaseHDXu6($y) {
		$event = $this->conn->prepare("select SUM(ritase_raw) as ritase FROM hdx_datamasterkwitansi_rawfix
		WHERE NOT periodekerja_raw='01 Jan - 01 Jan 1970' AND YEAR(periodekerja_akhir_raw)='$y' AND shift_raw='SM U6'
		");
		$event->execute();
		return $event;
		
	}
		public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
					public function totalgajiHDX($y) {
		$event = $this->conn->prepare("SELECT SUM(hdxhargasatuan*hdxritase*1000) as hdxgaji, SUM(hdxpribadi) as pinjaman FROM hdx_datamasterkwitansi_fix WHERE YEAR(hdxperiodekerja_akhir)='$y'
		
		");
		$event->execute();
		return $event;
		
	}

	
}
?>