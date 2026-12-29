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
				public function dataKamar() {

                $query = $this->conn->prepare("SELECT * FROM tblkamar a
INNER JOIN tbltipekamar b ON b.tipekamar_id=a.kamar_tipekamar
		order by a.kamar_nama ASC");
		$query->execute();
		return $query;
	}

}
  
 ?>