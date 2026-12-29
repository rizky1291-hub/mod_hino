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

	public function tampilToko() {
                $query = $this->conn->prepare("select * from tbltokosparepart");
		$query->execute();
		return $query;
	}
		public function tampilSParepart() {
                $query = $this->conn->prepare("select * from tblsparepart order by namasparepart ASC");
		$query->execute();
		return $query;
	}
		public function tampilTokoDetail($num) {
                $query = $this->conn->prepare("select * from tbltokosparepart where tokosparepart_id='$num'");
		$query->execute();
		return $query;
	}
			public function tampilSparepartDetail($num) {
                $query = $this->conn->prepare("select * from tblsparepart where sparepart_id='$num'");
		$query->execute();
		return $query;
	}
	
	

	public function saveToko($dataToko) {
	    $nama_toko=$dataToko[':nama_toko'];
			$address=$dataToko[':address'];
			$contact=$dataToko[':contact'];
			$diskon_toko=$dataToko['diskon_toko'];
		$save = $this->conn->prepare("insert into tbltokosparepart (namatoko, alamattoko, kontaktoko, diskon_toko) 
										values ('$nama_toko', '$address',  '$contact', '$diskon_toko') ");
		$save->execute();
		
	}
		public function saveSparepart($dataSparepart) {
	    $nama_sparepart=$dataSparepart[':nama_sparepart'];
	    $harga_sparepart=$dataSparepart[':harga_sparepart'];
			$keterangan=$dataSparepart[':keterangan'];
		
		$save = $this->conn->prepare("insert into tblsparepart (namasparepart, hargasparepart,keterangansparepart) 
										values ('$nama_sparepart','$harga_sparepart', '$keterangan') ");
		$save->execute();
	
	}
		

      	public function updateToko($dataToko) {
			$id=$dataToko[':id'];
			$nama_toko=$dataToko[':nama_toko'];
			$address=$dataToko[':address'];
			$contact=$dataToko[':contact'];
			$diskon_toko=$dataToko[':diskon_toko'];
		$save = $this->conn->prepare("update tbltokosparepart set namatoko='$nama_toko' ,
		alamattoko='$address',
		kontaktoko='$contact',
		diskon_toko='$diskon_toko'
		
		WHERE tokosparepart_id='$id' 
		
		
		");
		$save->execute();
		
	}  
	    	public function updateSparepart($dataSparepart) {
			$id=$dataSparepart[':id'];
		 $nama_sparepart=$dataSparepart[':nama_sparepart'];
		 $harga_sparepart=$dataSparepart[':harga_sparepart'];
			$keterangan=$dataSparepart[':keterangan'];
		
		$save = $this->conn->prepare("update tblsparepart set namasparepart='$nama_sparepart' ,hargasparepart='$harga_sparepart',
		keterangansparepart='$keterangan'
		
		WHERE sparepart_id='$id' 
		
		
		");
		$save->execute();
		
	}  

public function deleteToko($id) {
		$delete = $this->conn->prepare("delete from tbltokosparepart where tokosparepart_id = '$id'");
		$delete->execute();
	}
	public function deletePart($id) {
		$delete = $this->conn->prepare("delete from tblsparepart where sparepart_id = '$id'");
		$delete->execute();
	}

	
        
   

}





  
 ?>