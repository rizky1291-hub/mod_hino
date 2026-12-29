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
					public function tampilMarketplace() {
			$query = $this->conn->prepare("select * from tblmarketplace
	
		");
		$query->execute();
		return $query;
	}
					public function tampilMarketplacePrint($reg) {
			$query = $this->conn->prepare("select * from tblmarketplace WHERE marketplace_id='$reg'
	
		");
		$query->execute();
		return $query;
	}
		public function tampilTipekamar() {
		$event = $this->conn->prepare("select * FROM tbltipekamar
		");
		$event->execute();
	return $event;
	} 
			public function tampilDetailkamar($idtipekamar, $date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasikamar_lamahari) as reservasikamar_lamahari, SUM(a.reservasikamar_lamahari*a.reservasikamar_harga) as reservasikamar_total,  SUM((b.reservasi_diskon/100)*(a.reservasikamar_lamahari*a.reservasikamar_harga)) as diskon,
		b.reservasi_komisi as komisi 
		FROM tblreservasikamar a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasikamar_idreservasi
		JOIN tblkamar c ON c.kamar_nama=a.reservasikamar_nokamar
		JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_tipekamar
		
		WHERE d.tipekamar_id='$idtipekamar' AND date(a.reservasikamar_checkin)='$date' AND date(a.reservasikamar_tanggal)='$date'
		AND a.reservasikamar_status='2' AND b.reservasi_marketplace='$reg';
		");
		$event->execute();
	return $event;
	}
				public function tampilDetailextrabed($idtipekamar, $date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as extrabed
		FROM tblreservasibiaya a
		INNER JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		INNER JOIN tblkamar c ON c.kamar_nama=a.reservasibiaya_nokamar
		INNER JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_tipekamar
		
		WHERE d.tipekamar_id='$idtipekamar' AND date(b.reservasi_checkin)='$date'
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='4';
		");
		$event->execute();
	return $event;
	}
			public function tampilExtrabed( $date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as extrabed
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		
		
		WHERE date(b.reservasi_checkin)='$date' 
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='5';
		");
		$event->execute();
	return $event;
	}
				public function tampilSarapan( $date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as sarapan
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		
		
		WHERE date(b.reservasi_checkin)='$date' 
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='4';
		");
		$event->execute();
	return $event;
	}
					public function tampilEarly( $date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as early
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		
		WHERE date(b.reservasi_checkin)='$date'
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='2';
		");
		$event->execute();
	return $event;
	}
						public function tampilLate( $date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as late
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		
		
		WHERE date(b.reservasi_checkin)='$date' 
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='3';
		");
		$event->execute();
	return $event;
	}

				public function tampilDetailkamarbydate($date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasikamar_lamahari) as reservasikamar_lamahari, SUM(a.reservasikamar_lamahari*a.reservasikamar_harga) as reservasikamar_total, SUM((b.reservasi_diskon/100)*(a.reservasikamar_lamahari*a.reservasikamar_harga)) as diskon,
		b.reservasi_komisi as komisi 
		FROM tblreservasikamar a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasikamar_idreservasi
		JOIN tblkamar c ON c.kamar_nama=a.reservasikamar_nokamar
		JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_tipekamar
		WHERE date(a.reservasikamar_checkin)='$date' AND date(a.reservasikamar_tanggal)='$date'
		AND a.reservasikamar_status='2'  AND b.reservasi_marketplace='$reg';
		");
		$event->execute();
	return $event;
	}
		public function tampilDetailkamarbydateextrabed($date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as extrabed
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		JOIN tblkamar c ON c.kamar_nama=a.reservasibiaya_nokamar
		JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_tipekamar
		
		WHERE date(b.reservasi_checkin)='$date' 
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='4';
		");
		$event->execute();
	return $event;
	}
			public function tampilextrabydate($date, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as extrabydate
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		
		
		WHERE date(b.reservasi_checkin)='$date'
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' ;
		");
		$event->execute();
	return $event;
	}
			public function tampilTotTipekamar($idtipekamar, $aaa, $bbb, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasikamar_lamahari) as reservasikamar_lamahari, SUM(a.reservasikamar_lamahari*a.reservasikamar_harga) as reservasikamar_total, SUM((b.reservasi_diskon/100)*(a.reservasikamar_lamahari*a.reservasikamar_harga)) as diskon,
		b.reservasi_komisi as komisi 
		FROM tblreservasikamar a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasikamar_idreservasi
		JOIN tblkamar c ON c.kamar_nama=a.reservasikamar_nokamar
		JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_tipekamar
		WHERE d.tipekamar_id='$idtipekamar' 
		AND a.reservasikamar_status='2' AND b.reservasi_marketplace='$reg' AND date(a.reservasikamar_checkin) LIKE date(a.reservasikamar_tanggal) AND   date(a.reservasikamar_checkin)  BETWEEN '$aaa' AND '$bbb'
		");
		$event->execute();
	return $event;
	}
				public function tampilTotTipekamarextrabed($idtipekamar, $aaa, $bbb, $reg) {
		$event = $this->conn->prepare("select SUM(a.reservasibiaya_total) as extrabed
	    FROM tblreservasibiaya a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasibiaya_idreservasi
		JOIN tblkamar c ON c.kamar_nama=a.reservasibiaya_nokamar
		JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_tipekamar
		
		WHERE d.tipekamar_id='$idtipekamar' AND date(b.reservasi_checkin)  BETWEEN '$aaa' AND '$bbb'
		AND b.reservasi_status='2' AND b.reservasi_marketplace='$reg' AND a.reservasibiaya_idtambahan='4';
		");
		$event->execute();
	return $event;
	}

	
				public function tampilTotalkamar($date) {
		$event = $this->conn->prepare("select SUM(a.reservasikamar_lamahari) AS reservasikamar_lamahari FROM tblreservasikamar a
		JOIN tblreservasi b ON b.reservasi_id=a.reservasikamar_idreservasi
		JOIN tblkamar c ON c.kamar_nama=a.reservasikamar_nokamar
		JOIN tbltipekamar d ON d.tipekamar_id=c.kamar_id
		WHERE date(a.reservasikamar_checkin)='$date'
GROUP BY a.reservasikamar_nokamar
		");
		$event->execute();
	return $event;
	}
	
				public function tampilDatarestaurant($aa, $bb) {
		$sql = $this->conn->prepare("select * from tbltransresto 
		
		WHERE date(transresto_tanggal) BETWEEN '$aa' AND '$bb' AND transresto_status='1'");
		$sql->execute();
		return $sql;
	}
					public function tampilDatarestaurantdetail($id) {
		$sql = $this->conn->prepare("select * from tbltransresto a
		JOIN tbltransrestodetail b ON b.transrestodetail_idtrans=a.transresto_id
		JOIN tblmenuresto c ON c.menuresto_id=b.transrestodetail_menu
		WHERE transresto_id='$id' ");
		$sql->execute();
		return $sql;
	}
		public function tampilRestoCount($id, $aa, $bb) {
		
                $query = $this->conn->prepare("select count(a.transresto_id) as count  from tbltransresto a
				
				JOIN tbltransrestodetail b ON b.transrestodetail_idtrans=a.transresto_id
Where a.transresto_id='$id' AND date(a.transresto_tanggalbayar) BETWEEN '$aa' AND '$bb' AND a.transresto_status='1'");
		$query->execute();
		return $query;
	}
					public function tampilDatalaundry($aa, $bb) {
		$sql = $this->conn->prepare("select * from tbltranslaundry
		
		WHERE date(translaundry_tanggal) BETWEEN '$aa' AND '$bb' AND translaundry_status='1'");
		$sql->execute();
		return $sql;
	}
					public function tampilDatalaundrydetail($id) {
		$sql = $this->conn->prepare("select * from tbltranslaundry a
		JOIN tbltranslaundrydetail b ON b.translaundrydetail_idtrans=a.translaundry_id
		JOIN tblmenulaundry c ON c.menulaundry_id=b.translaundrydetail_menu
		WHERE translaundry_id='$id' ");
		$sql->execute();
		return $sql;
	}
		public function tampilLaundryCount($id, $aa, $bb) {
		
                $query = $this->conn->prepare("select count(a.translaundry_id) as count  from tbltranslaundry a
				
				JOIN tbltranslaundrydetail b ON b.translaundrydetail_idtrans=a.translaundry_id
Where a.translaundry_id='$id' AND date(a.translaundry_tanggalbayar) BETWEEN '$aa' AND '$bb' AND a.translaundry_status='1'");
		$query->execute();
		return $query;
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
				public function dataPengeluaranlaundry($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranlaundry WHERE date(pengeluaranlaundry_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
	
}





  
 ?>