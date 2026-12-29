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

		public function viewIdlaundry() {
		$view = $this->conn->prepare("SELECT max(translaundry_id) as translaundry_id FROM tbltranslaundry
										");
		$view->execute();
		return $view;
	}
			public function tampilMenu() {
		$view = $this->conn->prepare("SELECT * FROM tblmenulaundry
										");
		$view->execute();
		return $view;
	}
				public function cekPPN() {
            $data = $this->conn->prepare("select * from ppn");
            $data->execute();
            
            return $data;
	}
						public function viewProfile() {
		$view = $this->conn->prepare("SELECT * FROM tblprofile  
										");
		$view->execute();
		return $view;
	}
		public function tampilDataCustomer() {
		$sql = $this->conn->prepare("select * from tblreservasi a
		JOIN tblcustomer b ON b.id_customer=a.reservasi_idcustomer
		JOIN tblreservasikamar c ON c.reservasikamar_idreservasi=a.reservasi_id
		WHERE a.reservasi_status='1'
		 GROUP BY c.reservasikamar_nokamar");
		$sql->execute();
		return $sql;
	}
			public function tampilLaundry($id) {
		$sql = $this->conn->prepare("select * from tbltranslaundry WHERE translaundry_id='$id'");
		$sql->execute();
		return $sql;
	}
				public function tampilDatalaundry($aa, $bb) {
		$sql = $this->conn->prepare("select * from tbltranslaundry as a
		JOIN tbltranslaundrydetail b ON b.translaundrydetail_idtrans=a.translaundry_id
		WHERE date(a.translaundry_tanggal) BETWEEN '$aa' AND '$bb' 
		GROUP BY a.translaundry_id");
		$sql->execute();
		return $sql;
	}
				public function tampilLaundrydetail($id) {
		$sql = $this->conn->prepare("select * from tbltranslaundrydetail a
		JOIN tblmenulaundry b ON b.menulaundry_id=a.translaundrydetail_menu
		WHERE a.translaundrydetail_idtrans='$id'");
		$sql->execute();
		return $sql;
	}
        public function prosesLaundry($dataLaundry) {
				$idlaundry=$dataLaundry[':idlaundry'];
					$idcustomer=$dataLaundry[':idcustomer'];				
					$customer=$dataLaundry[':customer'];
					$idreservasi=$dataLaundry[':idreservasi'];
					$nokamar=$dataLaundry[':nokamar'];
					$notelp=$dataLaundry[':notelp'];
					$email=$dataLaundry[':email'];
			$ppn=$dataLaundry[':ppn'];
			$tanggal=$dataLaundry[':tanggal'];
		$save = $this->conn->prepare("insert into tbltranslaundry(translaundry_id, translaundry_nama, translaundry_idcustomer, translaundry_telp, translaundry_email, translaundry_idreservasi, translaundry_kamar, translaundry_tanggal, translaundry_ppn) 
										values ('$idlaundry', '$customer', '$idcustomer', '$notelp', '$email', '$idreservasi', '$nokamar', '$tanggal', '$ppn');
										");
		$save->execute($dataLaundry);
		return $this->conn->lastInsertId();
	}	
		public function updateLaundry($dataLaundry) {
				$idlaundry=$dataLaundry[':idlaundry'];
					$idcustomer=$dataLaundry[':idcustomer'];				
					$customer=$dataLaundry[':customer'];
					$idreservasi=$dataLaundry[':idreservasi'];
					$nokamar=$dataLaundry[':nokamar'];
					$notelp=$dataLaundry[':notelp'];
					$email=$dataLaundry[':email'];
			$diskon=$dataLaundry[':diskon'];
			$ppn=$dataLaundry[':ppn'];

		$save = $this->conn->prepare("update tbltranslaundry set translaundry_nama='$customer', 
														translaundry_idcustomer='$idcustomer',
														translaundry_telp='$notelp',
														translaundry_email='$email',
														translaundry_idreservasi='$idreservasi',
														translaundry_kamar='$nokamar',
														translaundry_diskon='$diskon'
										WHERE translaundry_id='$idlaundry';
									
										");
		$save->execute($dataLaundry);
		return $this->conn->lastInsertId();
	}	
			public function updateBayar($dataLaundry) {
			$idlaundry=$dataLaundry[':idlaundry'];
				$total=$dataLaundry[':total'];
			$bayar=$dataLaundry[':bayar'];
			$status=$dataLaundry[':status'];
				$today=date('Y-m-d H:i');
		$save = $this->conn->prepare("update tbltranslaundry set translaundry_total='$total', 
														translaundry_bayar='$bayar',
														translaundry_tanggalbayar='$today',
														translaundry_status='$status'
										WHERE translaundry_id='$idlaundry';
									
										");
		$save->execute($dataLaundry);
		return $this->conn->lastInsertId();
	}	
	       public function prosesMenu($dataLaundry) {
				$idlaundry=$dataLaundry[':idlaundry'];
					$idmenu=$dataLaundry[':idmenu'];				
					$harga=$dataLaundry[':harga'];
					$jumlah=$dataLaundry[':jumlah'];
			   $lamahari=$dataLaundry[':lamahari'];
		$save = $this->conn->prepare("insert into tbltranslaundrydetail (translaundrydetail_idtrans, translaundrydetail_menu, translaundrydetail_lamahari, translaundrydetail_harga, translaundrydetail_qty) 
										values ('$idlaundry', '$idmenu', '$lamahari', '$harga', '$jumlah');
										");
		$save->execute($dataLaundry);
		return $this->conn->lastInsertId();
	}	

        public function randomCode()
        {
            $YEAR = date('Y');
            $MONTH = date('m');
            $NUMB_1 = rand(0, 9);
            $NUMB_2 = rand(0, 9);
            $NUMB_3 = rand(0, 9);
            $NUMB_4 = rand(0, 9);

            $CHAR_1 = ($NUMB_1 < 4) ? rand(1, 10) : $NUMB_1;
            $CHAR_2 = ($NUMB_2 <= 5) ? rand(1, 10) : $NUMB_2;
            $CHAR_3 = ($NUMB_3 <= 6) ? rand(1, 10) : $NUMB_3;
            $CHAR_4 = ($NUMB_1 > 3) ? rand(1, 10) : $NUMB_1;
            $CHAR_5 = ($NUMB_2 >= 7) ? rand(1, 10) : $NUMB_2;
            $CHAR_6 = ($NUMB_3 >= 8) ? rand(1, 10) : $NUMB_3;

            $TRAN = $MONTH.$YEAR .'.'. $CHAR_1 . $CHAR_2 . $CHAR_3 . '.' .
                    $CHAR_4 . $CHAR_5 . $CHAR_6 . $NUMB_4;

            return $TRAN;
        }

}





  
 ?>