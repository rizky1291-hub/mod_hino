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
		$delete = $this->conn->prepare("delete from tbltongkang where id_tongkang = '$id'");
		$delete->execute();
	}

		public function tampiltongkang() {
		$sql = $this->conn->prepare("select * from tbltongkang
		
		 ORDER BY nama_tongkang ASC");
		$sql->execute();
		return $sql;
	}
		public function tampiltongkangDetail($num) {
		$sql = $this->conn->prepare("select * from tbltongkang
		WHERE id_tongkang='$num'");
		$sql->execute();
		return $sql;
	}
	public function dataKota() {
            $data = $this->conn->prepare("select * from tblkota order by nama_kota ASC");
            $data->execute();
            
            return $data;
	}
	public function savetongkang($datatongkang) {
		$upload = $this->conn->prepare("insert into tbltongkang ( nama_tongkang,	contact_tongkang,	alamat_tongkang,	email_tongkang	) 
										values (:nama_tongkang, :contact, :address, :email)");
		$upload->execute();
	}
public function updatetongkang($datatongkang) {
				$idtongkang=$datatongkang[':idtongkang'];
				$nama_tongkang=addslashes($datatongkang[':nama_tongkang']);
				 $contact=$datatongkang[':contact'];
					$address=$datatongkang[':address']; 
					$email=$datatongkang[':email'];
				
				
		$save = $this->conn->prepare("UPDATE tbltongkang
		set
		nama_tongkang='$nama_tongkang', contact_tongkang='$contact',  alamat_tongkang='$address',  email_tongkang='$email' 
		WHERE id_tongkang='$idtongkang';
		
		");
		$save->execute();
	
	}
	
	

       
}




  
 ?>