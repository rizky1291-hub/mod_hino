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
public function tampilSopirGajiH($aa,$bb, $shift) {
		$sql = $this->conn->prepare(" select namasopir_raw, nopolisi_raw, SUM(ritase_raw) as ritase, SUM(ritase_raw*pribadi_raw) as gaji, SUM(pribadi_raw) as pinjaman from hdx_datamasterkwitansi_rawfix WHERE shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' GROUP BY namasopir_raw
		 ORDER BY namasopir_raw ASC

  
	");
		$sql->execute();
		return $sql;
	}
	
			public function tampilGajiSopirSM($aa,$bb, $shift) {
		$sql = $this->conn->prepare("select namasopir_raw, nopolisi_raw, SUM(ritase_raw) as hdxritase, SUM(ritase_raw*hargasatuan_raw*1000) as gajihdx, SUM(pribadi_raw) as pinjaman from hdx_datamasterkwitansi_rawfix WHERE shift_raw='$shift' AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' GROUP BY namasopir_raw ORDER BY namasopir_raw ASC");
		$sql->execute();
		return $sql;
	}
					public function tampilBulanSopir($aa,$bb, $namasopir, $shift) {
		$sql = $this->conn->prepare("select  COUNT(*) as jumlah_baris  from (select * from   hdx_datamasterkwitansi_rawfix WHERE namasopir_raw='$namasopir' AND shift_raw='$shift'  AND date(periodekerja_akhir_raw) BETWEEN '$aa' AND '$bb' GROUP BY YEAR(periodekerja_akhir_raw), MONTH(periodekerja_akhir_raw) ) as jumlah
		 ");
		$sql->execute();
		return $sql;
	}
       
}




  
 ?>