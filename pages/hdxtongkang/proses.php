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
		$delete = $this->conn->prepare("delete from tblhdxtongkang where id_hdxtongkang = '$id'");
		$delete->execute();
	}

		public function tampiltongkang() {
		$sql = $this->conn->prepare("select * from tblhdxtongkang
		
		 ORDER BY hdxnama_tongkang ASC");
		$sql->execute();
		return $sql;
	}
		public function tampiltongkangDetail($num) {
		$sql = $this->conn->prepare("select * from tblhdxtongkang
		WHERE id_hdxtongkang='$num'");
		$sql->execute();
		return $sql;
	}
	public function dataKota() {
            $data = $this->conn->prepare("select * from tblkota order by nama_kota ASC");
            $data->execute();
            
            return $data;
	}
	public function savetongkang($datatongkang) {
		$upload = $this->conn->prepare("insert into tblhdxtongkang ( hdxnama_tongkang,	hdxcontact_tongkang,	hdxalamat_tongkang,	hdxemail_tongkang	) 
										values (:nama_tongkang, :contact, :address, :email)");
		$upload->execute($datatongkang);
	}
public function updatetongkang($datatongkang) {
				$idtongkang=$datatongkang[':idtongkang'];
				$nama_tongkang=addslashes($datatongkang[':nama_tongkang']);
				 $contact=$datatongkang[':contact'];
					$address=$datatongkang[':address']; 
					$email=$datatongkang[':email'];
				
				
		$save = $this->conn->prepare("UPDATE tblhdxtongkang
		set
		hdxnama_tongkang='$nama_tongkang', hdxcontact_tongkang='$contact',  hdxalamat_tongkang='$address',  hdxemail_tongkang='$email' 
		WHERE id_hdxtongkang='$idtongkang';
		
		");
		$save->execute();
		
	}
	
	

       
}





  
 ?>