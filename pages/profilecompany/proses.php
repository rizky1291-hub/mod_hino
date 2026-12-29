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

	public function profileCompany() {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tblprofile");
		$query->execute();
		return $query;
	}
	public function updateProfile($data) {
			$namacompany=$data[':namacompany'];
			$email=$data[':email'];
			$telp=$data[':telp'];
			$alamat=$data[':alamat'];
			$namafile=$data[':namafile'];
			$url=$data[':url'];
		
		$save = $this->conn->prepare("update tblprofile set profile_nama='$namacompany', 
														profile_notelp='$telp',
														profile_alamat='$alamat',
														profile_email='$email',
														profile_filename='$namafile',
														profile_url='$url'
										WHERE profile_id='1';
										");
		$save->execute($data);
		return $this->conn->lastInsertId();
	}

		public function updateProfile2($data) {
			$namacompany=$data[':namacompany'];
			$email=$data[':email'];
			$telp=$data[':telp'];
			$alamat=$data[':alamat'];
			$namafile=$data[':namafile'];
			$url=$data[':url'];
		
		$save = $this->conn->prepare("update tblprofile set profile_nama='$namacompany', 
														profile_notelp='$telp',
														profile_alamat='$alamat',
														profile_email='$email'
													
										WHERE profile_id='1';
										");
		$save->execute($data);
		return $this->conn->lastInsertId();
	}


}





  
 ?>