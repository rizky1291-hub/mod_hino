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
	public function estimasiSarapan($aa) {
		$event = $this->conn->prepare("select * FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		WHERE a.reservasibiaya_idtambahan='4' AND date(b.reservasi_checkin)='$aa' 
		");
		$event->execute();
	return $event;
	}

			public function tampilShift() {
		$sql = $this->conn->prepare("select * from tblshift");
		$sql->execute();
		return $sql;
	}

					public function tampilMarketplacePrint($reg) {
			$query = $this->conn->prepare("select * from tblmarketplace WHERE marketplace_id='$reg'
	
		");
		$query->execute();
		return $query;
	}
		public function tampilKaryawan() {
		$event = $this->conn->prepare("select * from tblkaryawan a 
		JOIN tbljobtitle c ON c.id_job_title=a.id_job_title
		WHERE a.stat_jadwal='1'
		
		");
		$event->execute();
	return $event;
	} 
			public function tampilDetailkaryawan($idkaryawan, $date) {
		$event = $this->conn->prepare("select * FROM tbljadwal
		
		
		WHERE jadwal_idkaryawan='$idkaryawan' AND date(jadwal_tanggal)='$date' ;
		");
		$event->execute();
	return $event;
	}
			public function tampilJadwalkaryawan($idkaryawan, $aa, $bb) {
		$event = $this->conn->prepare("select * FROM tbljadwal
		
		
		WHERE jadwal_idkaryawan='$idkaryawan' AND date(jadwal_tanggal) BETWEEN '$aa' AND '$bb'
		ORDER BY jadwal_tanggal ASC;
		");
		$event->execute();
	return $event;
	}
			public function tampilDetailShift1($idkaryawan, $aa, $bb) {
		$event = $this->conn->prepare("select COUNT(jadwal_jam) as shift1 FROM tbljadwal
		
		
		WHERE jadwal_idkaryawan='$idkaryawan' AND jadwal_jam='08.00-16.00' AND date(jadwal_tanggal) BETWEEN '$aa' AND '$bb'
		ORDER BY jadwal_tanggal ASC;
		");
		$event->execute();
	return $event;
	}
				public function tampilDetailShift2($idkaryawan, $aa, $bb) {
		$event = $this->conn->prepare("select COUNT(jadwal_jam) as shift2 FROM tbljadwal
		
		
		WHERE jadwal_idkaryawan='$idkaryawan' AND jadwal_jam='16.00-23.00' AND date(jadwal_tanggal) BETWEEN '$aa' AND '$bb'
		ORDER BY jadwal_tanggal ASC;
		");
		$event->execute();
	return $event;
	}
					public function tampilDetailShift3($idkaryawan, $aa, $bb) {
		$event = $this->conn->prepare("select COUNT(jadwal_jam) as shift3 FROM tbljadwal
		
		
		WHERE jadwal_idkaryawan='$idkaryawan' AND jadwal_jam='23.00-08.00' AND date(jadwal_tanggal) BETWEEN '$aa' AND '$bb'
		ORDER BY jadwal_tanggal ASC;
		");
		$event->execute();
	return $event;
	}
					public function tampilDetailoff($idkaryawan, $aa, $bb) {
		$event = $this->conn->prepare("select COUNT(jadwal_jam) as off FROM tbljadwal
		
		
		WHERE jadwal_idkaryawan='$idkaryawan' AND jadwal_jam='off' AND date(jadwal_tanggal) BETWEEN '$aa' AND '$bb'
		ORDER BY jadwal_tanggal ASC;
		");
		$event->execute();
	return $event;
	}

	
			public function saveJadwal($dataShift) {
			$idkaryawan=$dataShift[':idkaryawan']; 
					$tanggal=$dataShift[':tanggal']; 
					$jadwal_shift=$dataShift[':jadwal_shift'];
			$keterangan=$dataShift[':keterangan'];
					
		$save = $this->conn->prepare("insert into tbljadwal (jadwal_idkaryawan,jadwal_tanggal,jadwal_jam,jadwal_keterangan) 
                                                            values ('$idkaryawan','$tanggal','$jadwal_shift','$keterangan')");
		$save->execute();
                return $save;
	}	
	
			public function dataPengeluaranhotel($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranhotel WHERE date(pengeluaranhotel_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
			public function dataPengeluaranresto($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranresto WHERE date(pengeluaranresto_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
	public function delete($id) {
		$delete = $this->conn->prepare("delete from tbljadwal where id_jadwal = '$id'");
		$delete->execute();
	}
				public function dataPengeluaranlaundry($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranlaundry WHERE date(pengeluaranlaundry_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
	
}





  
 ?>