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

	public function bbm() {
		
                $query = $this->conn->prepare("select * from tblbbm");
		$query->execute();
		return $query;
	}
	public function updateBBM($data) {
			$bbm=$data[':bbm'];
		$save = $this->conn->prepare("update tblbbm set harga_bbm='$bbm'
			WHERE 	id_bbm='1';
										");
		$save->execute($data);
		return $this->conn->lastInsertId();
	}

	

}





  
 ?>