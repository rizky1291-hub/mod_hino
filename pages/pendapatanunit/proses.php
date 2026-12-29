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

	
		public function tampilPendapatanUnit($aa,$bb, $idkendaraan) {
		$sql = $this->conn->prepare("select nopolisi, SUM(ritase) as ritase, SUM(pendapatanbersih) as pendapatanbersih , SUM(ritase*pengali) as gaji, SUM(pribadi) as pinjaman 
		from datamasterkwitansi_fix WHERE kode_kendaraan='$idkendaraan' AND date(periodekerja_akhir) BETWEEN '$aa' AND '$bb' ");
		$sql->execute();
		return $sql;
		 
	}		
		public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
	public function tampilSparepart($aa,$bb, $idkendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_grandtotal) as sparepart   from tblpengeluaransparepart
	
		where kode_kendaraan='$idkendaraan' AND date(pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
		public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblkendaraan order by nama_kendaraan ASC");
            $data->execute();
            
            return $data;
	}
		

       
}





  
 ?>