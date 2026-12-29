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

	public function dataBiayaTambahan() {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tblbiayatambahan");
		$query->execute();
		return $query;
	}
	
	

	public function saveBiayatambahan($dataBiayatambahan) {
		$save = $this->conn->prepare("insert into tblbiayatambahan (tblbiayatambahan_nama, tblbiayatambahan_harga, tblbiayatambahan_keterangan) 
										values (:biayatambahan, :harga,  :keterangan) ");
		$save->execute($dataBiayatambahan);
		return $this->conn->lastInsertId();
	}
			public function updateBiayatambahan($dataBiayatambahan) {
			$biayatambahan_id=$dataBiayatambahan[':biayatambahan_id'];
			$biayatambahan=$dataBiayatambahan[':biayatambahan'];
			$harga=$dataBiayatambahan[':harga'];
			$keterangan=$dataBiayatambahan[':keterangan'];
		$save = $this->conn->prepare("update tblbiayatambahan set tblbiayatambahan_nama='$biayatambahan' ,
		tblbiayatambahan_harga='$harga',
		tblbiayatambahan_keterangan='$keterangan'
		
		WHERE tblbiayatambahan_id='$biayatambahan_id' 
		
		
		");
		$save->execute($dataBiayatambahan);
		return $this->conn->lastInsertId();
	}
        

public function deleteTambahan($id) {
		$delete = $this->conn->prepare("delete from tblbiayatambahan where tblbiayatambahan_id = '$id'");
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