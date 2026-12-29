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
			public function viewIdSopir() {
		$view = $this->conn->prepare("SELECT max(id_sopir) as id_sopir FROM tblsopir
										");
		$view->execute();
		return $view;
	}

public function delete($id) {
		$delete = $this->conn->prepare("delete from tblsopir where id_sopir = '$id'");
		$delete->execute();
	}

		public function tampilSopir() {
		$sql = $this->conn->prepare("select * from tblsopir a
		JOIN tblkendaraan b ON a.kendaraan_sopir=b.id_kendaraan
		
		 ORDER BY nama_sopir ASC");
		$sql->execute();
		return $sql;
	}
			public function tampilGajiSopir($a,$b) {
		$sql = $this->conn->prepare("select hdxnamasopir, SUM(hdxritase) as ritase from hdx_datamasterkwitansi_fix WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY hdxnamasopir
		 ORDER BY hdxnamasopir ASC");
		$sql->execute();
		return $sql;
	}	
					public function tampilNamaalias($num) {
		$sql = $this->conn->prepare("select * from tblalias a
		JOIN tblsopir b ON a.id_sopir=b.id_sopir
		WHERE b.id_sopir='$num'
		
		 ");
		$sql->execute();
		return $sql;
	}public function tampilSopirGaji($aa,$bb) {
		$sql = $this->conn->prepare("select namasopir, SUM(ritase) as ritase, SUM(ritase*270000) as gaji, SUM(pribadi) as pinjaman from datamasterkwitansi_fix WHERE date(periodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY namasopir
		 ORDER BY namasopir ASC
	");
		$sql->execute();
		return $sql;
	}
		public function tampilSopirDetail($num) {
		$sql = $this->conn->prepare("select * from tblsopir
		WHERE id_sopir='$num'");
		$sql->execute();
		return $sql;
	}
			public function tampilSopirGajiDetail($aa,$bb,$namasopir) {
		$sql = $this->conn->prepare("select periodekerja, pksasal, namatongkang, tujuan, nopolisi,SUM(ritase) as ritase, SUM(timbangannetto) as timbangannetto, 
		hargasatuan, SUM(pendapatankotor) as pendapatankotor, SUM(pks) as pks, hargapks, SUM(grandtotalbbm) as grandtotalbbm, SUM(pendapatanbersih) as pendapatanbersih , SUM(pribadi) as pribadi
		from datamasterkwitansi_fix
		where namasopir='$namasopir' AND date(periodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY periodekerja");
		$sql->execute();
		return $sql;
	}
	public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblkendaraan order by nama_kendaraan ASC");
            $data->execute();
            return $data;
	}
		public function dataKendaraan2($kendaraan) {
            $data = $this->conn->prepare("select * from tblkendaraan WHERE id_kendaraan='$kendaraan'");
            $data->execute();
            
            return $data;
	}
	public function saveSopir($dataSopir) {
				$nama_sopir=$dataSopir[':nama_sopir'];
				 $contact=$dataSopir[':contact'];
					$address=$dataSopir[':address']; 
					$kendaraan=$dataSopir[':kendaraan'];
		$upload = $this->conn->prepare("insert into tblsopir ( nama_sopir,	contact_sopir,	alamat_sopir,	kendaraan_sopir	) 
										values ( '$nama_sopir', '$contact', '$address', '$kendaraan')");
		$upload->execute();
	}
		public function saveAlias($dataAlias) {
				$namaalias=$dataAlias[':namaalias'];
				 $idsopir=$dataAlias[':idsopir'];
				
		$upload = $this->conn->prepare("insert into tblalias ( nama_alias,	id_sopir) 
										values ( '$namaalias', '$idsopir')");
		$upload->execute();
	}
public function updateSopir($dataSopirr) {
				$idsopir=$dataSopirr[':idsopir'];
				$nama_sopir=addslashes($dataSopirr[':nama_sopir']);
				 $contact=$dataSopirr[':contact'];
					$address=$dataSopirr[':address']; 
					$kendaraan=$dataSopirr[':kendaraan'];

				
		$save = $this->conn->prepare("UPDATE tblsopir
		set
		nama_sopir='$nama_sopir', contact_sopir='$contact',  alamat_pks='$address',  kendaraan_sopir='$kendaraan' 
		WHERE id_sopir='$idsopir';
		
		");
		$save->execute();
	
	}
	
	

       
}




  
 ?>