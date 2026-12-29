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
				public function tampilPendapatanUnit($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare("select hdxnopolisi, SUM(hdxritase) as hdxritase, SUM(hdxpendapatanbersih) as hdxpendapatanbersih , SUM(hdxritase*hdxhargasatuan*1000) as hdxgaji, SUM(hdxpribadi) as pinjaman 
		from hdx_datamasterkwitansi_fix WHERE hdxnopolisi='$kendaraan' AND date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' ");
		$sql->execute();
		return $sql;
		
	}		
	
				public function tampilGajitambahan($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare("select *
		from hdx_datamasterkwitansi_fix WHERE hdxnopolisi='$kendaraan' AND date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' group by hdxnamasopir ");
		$sql->execute();
		return $sql;
		
	}		
		public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblhdxkendaraan ORDER BY hdxnama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
	public function tampilSparepart($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(hdxpengeluaransparepart_grandtotal) as sparepart   from tblhdxpengeluaransparepart
	
		where id_hdxkendaraan='$kendaraan' AND date(hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
		public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblhdxkendaraan order by hdxnama_kendaraan ASC");
            $data->execute();
            
            return $data;
	}
		
			public function tampilBulanSopir($aa,$bb) {
		$sql = $this->conn->prepare("select  COUNT(*) as jumlah_baris  from (select COUNT(`hdxidsitb`) as `hdxidsitb`, `hdxnamasopir` as `hdxnamasopir` from   hdx_datamasterkwitansi_fix WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY hdxnamasopir, YEAR(hdxperiodekerja_akhir), MONTH(hdxperiodekerja_akhir) ) as jumlah");
		$sql->execute();
		return $sql;
	}
       
}





  
 ?>