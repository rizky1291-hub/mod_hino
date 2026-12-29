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

	public function dataMenu() {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tblmenulaundry");
		$query->execute();
		return $query;
	}
	
	

	public function saveMenu($dataMenu) {
		$save = $this->conn->prepare("insert into tblmenulaundry(menulaundry_nama, menulaundry_harga,menulaundry_lamahari, menulaundry_keterangan) 
										values (:nama, :harga, :lamahari,  :keterangan) ");
		$save->execute($dataMenu);
		return $this->conn->lastInsertId();
	}

public function updateMenu($dataMenu) {
			$id=$dataMenu[':id'];
			$nama=$dataMenu[':nama'];
			$harga=$dataMenu[':harga'];
	$lamahari=$dataMenu[':lamahari'];
			$keterangan=$dataMenu[':keterangan'];
		$save = $this->conn->prepare("update tblmenulaundry set menulaundry_nama='$nama' ,
		menulaundry_harga='$harga',
		menulaundry_lamahari='$lamahari',
		menulaundry_keterangan='$keterangan'
		
		WHERE menulaundry_id='$id' 
		
		
		");
		$save->execute($dataMenu);
		return $this->conn->lastInsertId();
	}

	public function deleteLaundry($id) {
		$delete = $this->conn->prepare("delete from tblmenulaundry where menulaundry_id = '$id'");
		$delete->execute();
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