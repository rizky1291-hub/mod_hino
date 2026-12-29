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

				public function dataTransaksi($aa, $bb) {

                $query = $this->conn->prepare("select * from kebun_transaksi WHERE date(tgl_transaksi) BETWEEN '$aa' AND '$bb' order by tgl_transaksi ASC
		");
		$query->execute();
		return $query;
	}
					public function dataTransaksiDetail($aa, $bb, $id) {

                $query = $this->conn->prepare("select * from kebun_transaksi WHERE id_transaksi='$id'
		");
		$query->execute();
		return $query;
	}
					public function dataTransaksiTerahir($tgl2, $tgl3) {

                $query = $this->conn->prepare("select  sum(masuk_transaksi) as masuk_transkasitotal, sum(keluar_transaksi) as keluar_transkasitotal from kebun_transaksi WHERE date(tgl_transaksi) BETWEEN '$tgl3' AND '$tgl2' order by id_transaksi
		");
		$query->execute();
		return $query;
	}
						public function dataTransaksiAktual() {

                $query = $this->conn->prepare("select sum(masuk_transaksi) as aktmasuk_transkasitotal, sum(keluar_transaksi) as aktkeluar_transkasitotal from kebun_transaksi order by id_transaksi 
		");
		$query->execute();
		return $query;
	}
				public function dataterahir() {

                $query = $this->conn->prepare("select * from kebun_transaksi order by id_transaksi DESC LIMIT 1
		");
		$query->execute();
		return $query;
	}	
	public function saveTransaksiMasuk($dataTransaksi) {
	         $tanggal = $dataTransaksi[':tanggal'];
	         	$deskripsi = $dataTransaksi[':deskripsi'];
			$keterangan = $dataTransaksi[':keterangan'];
			$untuk = $dataTransaksi[':untuk'];
			$nominal = $dataTransaksi[':nominal'];
		
		$save = $this->conn->prepare("insert into kebun_transaksi  (deskripsi_transaksi, keterangan_transaksi,tgl_transaksi,masuk_transaksi) 
										values ('$deskripsi','$keterangan','$tanggal','$nominal') ");
		$save->execute();
	
	}
		public function updateTransaksiMasuk($dataTransaksi) {
		    $id=$dataTransaksi[':id'];
	         $tanggal = $dataTransaksi[':tanggal'];
	         	$deskripsi = $dataTransaksi[':deskripsi'];
			$keterangan = $dataTransaksi[':keterangan'];
			$untuk = $dataTransaksi[':untuk'];
			$nominal = $dataTransaksi[':nominal'];
			
		
		$save = $this->conn->prepare("update kebun_transaksi set  
		deskripsi_transaksi='$deskripsi', keterangan_transaksi='$keterangan',tgl_transaksi='$tanggal',masuk_transaksi='$nominal', keluar_transaksi=''
		where id_transaksi='$id'
										");
		$save->execute();
		
	}
		public function saveTransaksiKeluar($dataTransaksi) {
	         $tanggal = $dataTransaksi[':tanggal'];
	         $deskripsi = $dataTransaksi[':deskripsi'];
			$keterangan = $dataTransaksi[':keterangan'];
			$untuk = $dataTransaksi[':untuk'];
			$nominal = $dataTransaksi[':nominal'];
			$sisasaldo = $dataTransaksi[':sisasaldo'];
		
		$save = $this->conn->prepare("insert into kebun_transaksi  (deskripsi_transaksi, keterangan_transaksi,tgl_transaksi,keluar_transaksi) 
										values ('$deskripsi','$keterangan','$tanggal','$nominal') ");
		$save->execute();
		
	}
		public function updateTransaksiKeluar($dataTransaksi) {
		    $id=$dataTransaksi[':id'];
	         $tanggal = $dataTransaksi[':tanggal'];
	         $deskripsi = $dataTransaksi[':deskripsi'];
			$keterangan = $dataTransaksi[':keterangan'];
			$untuk = $dataTransaksi[':untuk'];
			$nominal = $dataTransaksi[':nominal'];
		
		
		$save = $this->conn->prepare("update kebun_transaksi set  
		deskripsi_transaksi='$deskripsi', keterangan_transaksi='$keterangan',tgl_transaksi='$tanggal',masuk_transaksi='', keluar_transaksi='$nominal'
		where id_transaksi='$id' ");
		$save->execute();
	
	}
	 public function deleteTransaksiItem($id) {
		$delete = $this->conn->prepare("delete from kebun_transaksi where id_transaksi = '$id'");
		$delete->execute();

	}   
}

 ?>