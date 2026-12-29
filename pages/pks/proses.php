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
		public function idMaxRej() {
		$view = $this->conn->prepare("SELECT max(id_reject) as id_reject FROM tblreject
										");
		$view->execute();
		return $view;
	}

public function delete($id) {
		$delete = $this->conn->prepare("delete from tblpks where id_pks = '$id'");
		$delete->execute();
	}

		public function tampilPks() {
		$sql = $this->conn->prepare("select * from tblpks
		
		 ORDER BY nama_pks ASC");
		$sql->execute();
		return $sql;
	}
		public function tampilPksDetail($num) {
		$sql = $this->conn->prepare("select * from tblpks
		WHERE id_pks='$num'");
		$sql->execute();
		return $sql;
	}
	public function dataKota() {
            $data = $this->conn->prepare("select * from tblkota order by nama_kota ASC");
            $data->execute();
            
            return $data;
	}
	public function savePks($dataPks) {
		$upload = $this->conn->prepare("insert into tblpks ( nama_pks,	contact,	alamat_pks,	email	) 
										values (:nama_pks, :contact, :address, :email)");
		$upload->execute($dataPks);
	}
public function updatePks($dataPks) {
				$idpks=$dataPks[':idpks'];
				$nama_pks=addslashes($dataPks[':nama_pks']);
				 $contact=$dataPks[':contact'];
					$address=$dataPks[':address']; 
					$email=$dataPks[':email'];
				
				
		$save = $this->conn->prepare("UPDATE tblpks
		set
		nama_pks='$nama_pks', contact='$contact',  alamat_pks='$address',  email='$email' 
		WHERE id_pks='$idpks';
		
		");
		$save->execute($dataPks);
		return $this->conn->lastInsertId();
	}
	
	

       
}




  
 ?>