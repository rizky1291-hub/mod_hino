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
		$delete = $this->conn->prepare("delete from tblhdxtujuan where id_hdxtujuan = '$id'");
		$delete->execute();
	}

		public function tampiltujuan() {
		$sql = $this->conn->prepare("select * from tblhdxtujuan
		
		 ORDER BY hdxnama_tujuan ASC");
		$sql->execute();
		return $sql;
	}
		public function tampiltujuanDetail($num) {
		$sql = $this->conn->prepare("select * from tblhdxtujuan
		WHERE id_hdxtujuan='$num'");
		$sql->execute();
		return $sql;
	}
	public function dataKota() {
            $data = $this->conn->prepare("select * from tblkota order by nama_kota ASC");
            $data->execute();
            
            return $data;
	}
	public function savetujuan($datatujuan) {
		$upload = $this->conn->prepare("insert into tblhdxtujuan ( hdxnama_tujuan,	hdxcontact_tujuan,	hdxalamat_tujuan,	hdxemail_tujuan	) 
										values (:nama_tujuan, :contact, :address, :email)");
		$upload->execute($datatujuan);
	}
public function updatetujuan($datatujuan) {
				$idtujuan=$datatujuan[':idtujuan'];
				$nama_tujuan=addslashes($datatujuan[':nama_tujuan']);
				 $contact=$datatujuan[':contact'];
					$address=$datatujuan[':address']; 
					$email=$datatujuan[':email'];
				
				
		$save = $this->conn->prepare("UPDATE tblhdxtujuan
		set
		hdxnama_tujuan='$nama_tujuan', hdxcontact_tujuan='$contact',  hdxalamat_tujuan='$address',  hdxemail_tujuan='$email' 
		WHERE id_hdxtujuan='$idtujuan';
		
		");
		$save->execute($datatujuan);
		return $this->conn->lastInsertId();
	}
	
	

       
}




  
 ?>