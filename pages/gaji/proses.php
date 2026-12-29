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

	public function tampilDataKaryawan() {
		$sql = $this->conn->prepare("select * from tblkaryawan a 
		JOIN tbljobtitle c ON c.id_job_title=a.id_job_title
		WHERE a.stat_gaji='1'");
		$sql->execute();
		return $sql;
	}

	public function saveGajibulanan($dataGajibulanan) {
		$save = $this->conn->prepare("insert into tblgajibulanan(id_karyawan, gajibulanan_bulan, gajibulanan_gajipokok, gajibulanan_uangmakan, gajibulanan_bpjsket, gajibulanan_transport , gajibulanan_longshift, gajibulanan_bonus, gajibulanan_lainnya, gajibulanan_keterangan, gajibulanan_potongan, gajibulanan_total) 
										values (:id_karyawan, :gajibulanan_tanggal, :gajibulanan_gajipokok,  :gajibulanan_uangmakan, :gajibulanan_bpjsket, :gajibulanan_transport, :gajibulanan_longshift, :gajibulanan_bonus, :gajibulanan_lainnya, :gajibulanan_keterangan, :gajibulanan_potongan, :gajibulanan_total) ");
		$save->execute($dataGajibulanan);
		return $this->conn->lastInsertId();
	}

public function viewGaji($idkaryawan) {
                $query = $this->conn->prepare("select * from tblgaji WHERE id_karyawan='$idkaryawan' AND gaji_active=0
");
		$query->execute();
		return $query;
	}
	public function viewGajibulanan($idkaryawan, $month) {
		$month1=date('Y-m-01', strtotime($month));
		$month2=date('Y-m-t', strtotime($month));
                $query = $this->conn->prepare("select * from tblgajibulanan WHERE id_karyawan='$idkaryawan' AND date(gajibulanan_bulan) BETWEEN '$month1' AND '$month2'
");
		$query->execute();
		return $query;
	}
						public function viewProfile() {
		$view = $this->conn->prepare("SELECT * FROM tblprofile  
										");
		$view->execute();
		return $view;
	}

	public function delete($id) {
		$delete = $this->conn->prepare("delete from tblgajibulanan where id_gajibulanan = '$id'");
		$delete->execute();
	}
    

}


  
 ?>