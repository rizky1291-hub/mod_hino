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

				public function tampilGajiSopir($aa,$bb) {
		$sql = $this->conn->prepare("select COUNT( * ) as jumlahsopir from hdx_datamasterkwitansi_fix WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY hdxnamasopir
		 ORDER BY hdxnamasopir ASC");
		$sql->execute();
		return $sql;
	}
				public function tampilPendapatanUnit($aa,$bb, $kendaraan, $shift) {
		$sql = $this->conn->prepare("select nopolisi_raw, SUM(ritase_raw) as hdxritase, SUM(pendapatanbersih_raw) as hdxpendapatanbersih , SUM(ritase_raw*hargasatuan_raw*1000) as hdxgaji, SUM(pribadi_raw) as pinjaman 
		from hdx_datamasterkwitansi_rawfix WHERE kode_kendaraan_raw='$kendaraan' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' ");
		$sql->execute();
		return $sql;
		
	}	
					public function tampilPendapatanUnitH($aa,$bb, $kendaraan, $shift) {
		$sql = $this->conn->prepare("select nopolisi_raw, SUM(ritase_raw) as ritase, SUM(pendapatanbersih_raw) as pendapatanbersih , SUM(ritase_raw*pribadi_raw) as gaji, SUM(pribadi_raw) as pinjaman 
		from hdx_datamasterkwitansi_rawfix WHERE kode_kendaraan_raw='$kendaraan' AND shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' ");
		$sql->execute();
		return $sql;
		
	}	
	
				public function tampilGajitambahan($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare("select *
		from hdx_datamasterkwitansi_fix WHERE hdxnopolisi='$kendaraan' AND date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' group by hdxnamasopir ");
		$sql->execute();
		return $sql;
		
	}		
		public function tampilDataKendaraanHdx($shift) {
		$sql = $this->conn->prepare("select * from tblhdxkendaraan WHERE kategori_hdx='$shift' ORDER BY hdxnama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
			public function tampilDataKendaraanH() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
	public function tampilSparepart($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(hdxpengeluaransparepart_grandtotal) as sparepart   from tblhdxpengeluaransparepart
	
		where kode_hdxkendaraan='$kendaraan' AND date(hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
	public function tampilSparepartH($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_grandtotal) as sparepart   from tblpengeluaransparepart
	
		where kode_kendaraan='$kendaraan' AND date(pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
		public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblhdxkendaraan order by hdxnama_kendaraan ASC");
            $data->execute();
            
            return $data;
	}
		
			public function tampilBulanSopir($aa,$bb, $shift) {
		$sql = $this->conn->prepare("select  COUNT(*) as jumlah_baris  from (select COUNT(`idsitb_raw`) as `hdxidsitb`, `namasopir_raw` as `hdxnamasopir` from   hdx_datamasterkwitansi_rawfix WHERE shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' GROUP BY namasopir_raw, YEAR(periodekerja_akhir_raw), MONTH(periodekerja_akhir_raw) ) as jumlah");
		$sql->execute();
		return $sql;
	}
       
}





  
 ?>