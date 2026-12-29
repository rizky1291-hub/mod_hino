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
                $query = $this->conn->prepare("select * from tblmenuresto");
		$query->execute();
		return $query;
	}
	
	

	public function saveMenu($dataMenu) {
		$save = $this->conn->prepare("insert into tblmenuresto (menuresto_nama, menuresto_harga, menuresto_keterangan) 
										values (:nama, :harga,  :keterangan) ");
		$save->execute($dataMenu);
		return $this->conn->lastInsertId();
	}
	public function updateMenu($dataMenu) {
			$id=$dataMenu[':id'];
			$nama=$dataMenu[':nama'];
			$harga=$dataMenu[':harga'];
			$keterangan=$dataMenu[':keterangan'];
		$save = $this->conn->prepare("update tblmenuresto set menuresto_nama='$nama' ,
		menuresto_harga='$harga',
		menuresto_keterangan='$keterangan'
		
		WHERE menuresto_id='$id' 
		
		
		");
		$save->execute($dataMenu);
		return $this->conn->lastInsertId();
	}


	public function cancelresto($id) {
		$delete = $this->conn->prepare("delete from tblmenuresto where menuresto_id = '$id'");
		$delete->execute();
	}

        
      
}





  
 ?>