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


	public function tampilDataKota() {
		$sql = $this->conn->prepare("select * from tblkota ORDER BY nama_kota ASC");
		$sql->execute();
		return $sql;
	}
	
        
			public function tampilDataKotaEdit($num) {
		$view = $this->conn->prepare("select * from tblkota where kode_kota='$num'
										");
		$view->execute();
		return $view;
	}
public function deleteKota($id) {
		$delete = $this->conn->prepare("delete from tblkota where kode_kota = '$id'");
		$delete->execute();
		
		$this->deleteFailed($id);
	}
	
	public function saveKota($dataKota) {
		$save = $this->conn->prepare("insert into tblkota (nama_kota) 
										values (:namakota) ");
		$save->execute($dataKota);
		return $this->conn->lastInsertId();
	}

	public function viewDataJenis($id) {
            $view = $this->conn->prepare("select 
                                        *
                                        from tbljnsbarang
                                        where id_jenis='$id'");
            $view->execute();
            $array = array();
            while ($feed = $view->fetch()) {
                $newarray = array();
                $newarray['id_jenis'] =$feed['id_jenis'];
                $newarray['nama_jenis'] =$feed['nama_jenis'];
                $newarray['kode'] =$feed['kode'];
                $array[] = $newarray;
	    }
	    return $array;
	}

	public function editKota($editKota) {
		// print_r($data);
		// exit();
		$kodekota=$editKota[':kodekota'];
		$namakota=$editKota[':namakota'];

		$edit = $this->conn->prepare("update tblkota set
												 nama_kota ='$namakota'
									
												where kode_kota='$kodekota' ");
										
		$edit->execute();
                return $edit;
	}

	
        
  

}





  
 ?>