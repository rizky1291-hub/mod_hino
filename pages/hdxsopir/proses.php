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
		$view = $this->conn->prepare("SELECT max(id_hdxsopir) as id_hdxsopir FROM tblhdxsopir
										");
		$view->execute();
		return $view;
	}

public function delete($id) {
		$delete = $this->conn->prepare("delete from tblhdxsopir where id_hdxsopir = '$id'");
		$delete->execute();
	}
		public function tampilSopirdata() {
		$sql = $this->conn->prepare("select * from tblhdxsopir order by hdxnama_sopir ASC");
		$sql->execute();
		return $sql;
	}
		public function tampilSopir($aa,$bb) {
		$sql = $this->conn->prepare("select * from tblhdxsopir a
		JOIN hdx_datamasterkwitansi_fix b ON a.hdxnama_sopir =b.hdxnamasopir
		WHERE date(b.hdxperiodekerja_awal) BETWEEN '$aa' AND '$bb'
		 GROUP BY a.hdxnama_sopir ASC");
		$sql->execute();
		return $sql;
	}
			public function tampilGajiSopir($aa,$bb) {
		$sql = $this->conn->prepare("select hdxnamasopir, SUM(hdxritase) as hdxritase, SUM(hdxritase*hdxhargasatuan*1000) as gajihdx, SUM(hdxpribadi) as pinjaman from hdx_datamasterkwitansi_fix WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY hdxnamasopir
		 ORDER BY hdxnamasopir ASC");
		$sql->execute();
		return $sql;
	}
				public function tampilBulanSopir($aa,$bb,$namasopir) {
		$sql = $this->conn->prepare("select  COUNT(*) as jumlah_baris  from (select * from   hdx_datamasterkwitansi_fix WHERE hdxnamasopir='$namasopir' AND date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY YEAR(hdxperiodekerja_akhir), MONTH(hdxperiodekerja_akhir) ) as jumlah
		 ");
		$sql->execute();
		return $sql;
	}
			
					public function tampilNamaalias($num) {
		$sql = $this->conn->prepare("select * from tblhdxalias a
		JOIN tblhdxsopir b ON a.id_hdxsopir=b.id_hdxsopir
		WHERE b.id_hdxsopir='$num'
		
		 ");
		$sql->execute();
		return $sql;
	}public function tampilSopirGaji($aa,$bb, $namasopir) {
		$sql = $this->conn->prepare("select nopolisi,SUM(ritase) as ritase, SUM(timbangannetto) as timbangannetto, hargasatuan, SUM(pendapatankotor) as pendapatankotor, SUM(pks) as pks, hargapks, SUM(grandtotalbbm) as grandtotalbbm, SUM(pendapatanbersih) as pendapatanbersih  from datamasterkwitansi_fix
		where namasopir='$namasopir' AND date(tanggal) BETWEEN '$aa' AND '$bb' GROUP BY namasopir
	");
		$sql->execute();
		return $sql;
	}
		public function tampilSopirDetail($num) {
		$sql = $this->conn->prepare("select * from tblhdxsopir
		WHERE id_hdxsopir='$num'");
		$sql->execute();
		return $sql;
	}
			public function tampilSopirGajiDetail($aa,$bb,$namasopir) {
		$sql = $this->conn->prepare("select hdxno_sitb, hdxperiodekerja, hdxpksasal, hdxnamatongkang, hdxtujuan, hdxnopolisi,SUM(hdxritase) as ritase, SUM(hdxtimbangannetto) as timbangannetto, 
		hdxhargasatuan, SUM(hdxpendapatankotor) as pendapatankotor, SUM(hdxpks) as pks, hdxhargapks, SUM(hdxgrandtotalbbm) as grandtotalbbm, SUM(hdxpendapatanbersih) as pendapatanbersih , SUM(hdxpribadi) as pribadi
		from hdx_datamasterkwitansi_fix
		where hdxnamasopir='$namasopir' AND date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' GROUP BY hdxidsitb ORDER BY hdxperiodekerja_akhir");
		$sql->execute();
		return $sql;
	}
	public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblhdxkendaraan order by hdxnama_kendaraan ASC");
            $data->execute();
            return $data;
	}
		public function dataKendaraan2($kendaraan) {
            $data = $this->conn->prepare("select * from tblhdxkendaraan WHERE id_hdxkendaraan='$kendaraan'");
            $data->execute();
            
            return $data;
	}
	public function saveSopir($dataSopir) {
				$nama_sopir=$dataSopir[':nama_sopir'];
				 $contact=$dataSopir[':contact'];
					$address=$dataSopir[':address']; 
					$kendaraan=$dataSopir[':kendaraan'];
		$upload = $this->conn->prepare("insert into tblhdxsopir ( hdxnama_sopir,	hdxcontact_sopir,	hdxalamat_sopir,	hdxkendaraan_sopir	) 
										values ( '$nama_sopir', '$contact', '$address', '$kendaraan')");
		$upload->execute();
	}
		public function saveAlias($dataAlias) {
				$namaalias=$dataAlias[':namaalias'];
				 $idsopir=$dataAlias[':idsopir'];
				
		$upload = $this->conn->prepare("insert into tblhdxalias ( hdxnama_alias,	id_hdxsopir) 
										values ( '$namaalias', '$idsopir')");
		$upload->execute();
	}
public function updateSopir($dataSopirr) {
				$idsopir=$dataSopirr[':idsopir'];
					$nama_sopir=addslashes($dataSopirr[':nama_sopir']);
				 $contact=$dataSopirr[':contact'];
					$address=$dataSopirr[':address']; 
					$kendaraan=$dataSopirr[':kendaraan'];

				
		$save = $this->conn->prepare("UPDATE tblhdxsopir
		set
		hdxnama_sopir='$nama_sopir', hdxcontact_sopir='$contact',  hdxalamat_sopir='$address',  hdxkendaraan_sopir='$kendaraan' 
		WHERE id_hdxsopir='$idsopir';
		
		");
		$save->execute();
		return $save;
	}
	
	

       
}




  
 ?>