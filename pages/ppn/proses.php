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

	public function ppn() {
		
                $query = $this->conn->prepare("select * from ppn");
		$query->execute();
		return $query;
	}
	public function updatePPN($data) {
			$ppn=$data[':ppn'];
		$save = $this->conn->prepare("update ppn set persentase_ppn='$ppn'
			WHERE 	id_ppn='1';
										");
		$save->execute($data);
		return $this->conn->lastInsertId();
	}

	

}





  
 ?>