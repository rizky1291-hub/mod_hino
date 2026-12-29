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
	
			public function pksasal() {
                $query = $this->conn->prepare("select * FROM tblhdxpks");
		$query->execute();
		return $query;
	}
				public function tongkang() {
                $query = $this->conn->prepare("select * FROM tblhdxtongkang ORDER BY hdxnama_tongkang ASC");
		$query->execute();
		return $query;
	}
					public function tujuan() {
                $query = $this->conn->prepare("select * FROM tblhdxtujuan");
		$query->execute();
		return $query;
	}
public function prosesUpload($dataExcel) {

    $nositb=$dataExcel[':nositb'];
  	 $pksasal=$dataExcel[':pksasal'];
    $tujuan=$dataExcel[':tujuan'];
 	 $namatongkang=$dataExcel[':namatongkang'];
 	 $tanggal=$dataExcel[':tanggal'];
 	 $tanggalid=$dataExcel[':tanggalid'];
 	 $date=date('Y-m-d', strtotime($tanggal));
 	 $dateid=date('Y-m-d', strtotime($tanggalid));
   $namasopir=$dataExcel[':namasopir'];
  	$nopolisi=$dataExcel[':nopolisi'];
   $timbangannetto=$dataExcel[':timbangannetto'];
   $hargasatuan=$dataExcel[':hargasatuan'];
 $pks=$dataExcel[':pks'];
    $hargapks=$dataExcel[':hargapks'];

      $bbmtunai=$dataExcel[':bbmtunai'];
       $pribadi=$dataExcel[':pribadi'];
$year=date('Y', strtotime($dateid));
    
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi (idsitb,no_sitb,pksasal, tujuan, namatongkang, tanggal, namasopir, nopolisi,  hargasatuan, timbangannetto,
	 pks, hargapks, bbmtunai, pribadi) VALUES 
     ('$year$nositb','DO $nositb','$pksasal', '$tujuan', '$namatongkang', '$date', '$namasopir', '$nopolisi',  '$hargasatuan',  '$timbangannetto',
       '$pks','$hargapks',  '$bbmtunai', '$pribadi');
");

		$save->execute();
		
	}

		public function prosesImportHDX($dataImp) {
 $awal=$dataImp[':awal'];
    $akhir=$dataImp[':akhir'];
    $periodea=date('d M', strtotime($awal));
    $periodeb=date('d M Y', strtotime($akhir));
    $idsitb=$dataImp[':idsitb'];
    $nositb=$dataImp[':nositb'];
  	 $pksasal=$dataImp[':pksasal'];
    $tujuan=$dataImp[':tujuan'];
 	 $namatongkang=$dataImp[':namatongkang'];
 	  $tanggal=$dataImp[':tanggal'];
   $namasopir=$dataImp[':namasopir'];
   $kodekendaraan=$dataImp[':kodekendaraan'];
  	$nopolisi=$dataImp[':nopolisi'];
   $timbangannetto=$dataImp[':timbangannetto'];
   $hargasatuan=$dataImp[':hargasatuan'];
 $pendapatankotor=$timbangannetto*$hargasatuan;
 $pks=$dataImp[':pks'];
    $hargapks=$dataImp[':hargapks'];
          $grandtotalbbm=$pks*$hargapks; 
      $bbmtunai=$dataImp[':bbmtunai'];
       $pribadi=$dataImp[':pribadi'];
        $pendapatanbersih =$pendapatankotor-($grandtotalbbm+$pribadi);
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_apr ( hdxidsitb, hdxno_sitb , hdxperiodekerja, hdxperiodekerja_awal, hdxperiodekerja_akhir, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxtanggal, hdxnamasopir, kode_hdxkendaraan,hdxnopolisi, hdxritase, hdxtimbangannetto, hdxhargasatuan, hdxpendapatankotor,
	 hdxpks, hdxhargapks, hdxgrandtotalbbm, hdxbbmtunai, hdxpribadi, hdxpendapatanbersih) VALUES 
                      ('$idsitb','$nositb','$periodea - $periodeb', '$awal','$akhir','$pksasal', '$tujuan', '$namatongkang', '$tanggal', '$namasopir','$kodekendaraan', '$nopolisi', '1', '$timbangannetto', '$hargasatuan',  '$pendapatankotor',
       '$pks','$hargapks', '$grandtotalbbm', '$bbmtunai', '$pribadi', '$pendapatanbersih');
");

		$save->execute();
		
	}
			public function aliaskendaraan($nopolisi) {
            $data = $this->conn->prepare("select * from tblhdxkendaraan_history where namakendaraan_historyhdx='$nopolisi'");
            $data->execute();
            
            return $data;
	}
	public function tampilMasterKwitansi() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi");
		$query->execute();
		return $query;
	}

		public function tampilPeriodeawal() {

                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi order by tanggal ASC LIMIT 1");
		$query->execute();
		return $query;
	}
				public function tampilPeriodeakhir() {

                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi order by tanggal DESC LIMIT 1");
		$query->execute();
		return $query;
	}


				public function alias($namasopir) {

                $query = $this->conn->prepare("select COUNT(hdxnama_alias) as nama_alias, hdxnama_sopir from tblhdxalias a
		JOIN tblhdxsopir b ON a.id_hdxsopir=b.id_hdxsopir
		WHERE a.hdxnama_alias='$namasopir'");
		$query->execute();
		return $query;
	}

				public function bbm() {

                $query = $this->conn->prepare("select * FROM tblbbm order by id_bbm ASC LIMIT 1");
		$query->execute();
		return $query;
	}

			public function countSupir($namasupir) {

                $query = $this->conn->prepare("SELECT COUNT(hdxnama_sopir) as supir FROM tblhdxsopir 
				WHERE hdxnama_sopir='$namasupir'");
		$query->execute();
		return $query;
	}
				public function countSitb($sitb) {

                $query = $this->conn->prepare("SELECT COUNT(hdxid_datamasterkwitansi) as sitbcount FROM hdx_datamasterkwitansi_fix 
				WHERE hdxidsitb='$sitb'");
		$query->execute();
		return $query;
	}
				public function countTujuan($tujuan) {

                $query = $this->conn->prepare("SELECT COUNT(hdxnama_tujuan) as tujuan FROM tblhdxtujuan 
				WHERE hdxnama_tujuan='$tujuan'");
		$query->execute();
		return $query;
	}
					public function countPksasal($pksasal) {

                $query = $this->conn->prepare("SELECT COUNT(nama_hdxpks) as pksasal FROM tblhdxpks
				WHERE nama_hdxpks='$pksasal'");
		$query->execute();
		return $query;
	}
				public function countTongkang($namatongkang) {

                $query = $this->conn->prepare("SELECT COUNT(hdxnama_tongkang) as tongkang FROM tblhdxtongkang
				WHERE hdxnama_tongkang='$namatongkang'");
		$query->execute();
		return $query;
	}
				public function countPks($pksasal) {

                $query = $this->conn->prepare("SELECT COUNT(nama_pks) as pksasal FROM tblpks
				WHERE nama_pks='$pksasal'");
		$query->execute();
		return $query;
	}
				public function countNopolisi($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_historyhdx) as nopolisi FROM tblhdxkendaraan_history 
				WHERE namakendaraan_historyhdx='$nopolisi'");
		$query->execute();
		return $query;
	}
					public function countDuplicate($periodekerja, $namasupir,$nopolisi, $tgl) {

                $query = $this->conn->prepare("SELECT COUNT(hdxid_datamasterkwitansi) as duplicate FROM hdx_datamasterkwitansi_fix
				WHERE  hdxperiodekerja='$periodekerja' AND hdxtanggal='$tgl' AND hdxnamasopir='$namasupir' AND hdxnopolisi='$nopolisi'");
		$query->execute();
		return $query;
	}

	
		public function truncate() {
		
                $query = $this->conn->prepare("TRUNCATE TABLE hdx_datamasterkwitansi;");
		$query->execute();
		return $query;
	}
		public function saveKendaraan($dataKendaraan) {
		$save = $this->conn->prepare("insert into tblkendaraan (nama_kendaraan) 
										values (:namakendaraan) ");
		$save->execute();
	
	}
				public function viewIdSopir() {
		$view = $this->conn->prepare("SELECT max(id_sopir) as id_sopir FROM tblsopir
										");
		$view->execute();
		return $view;
	}
		public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblkendaraan order by nama_kendaraan ASC");
            $data->execute();
            
            return $data;
	}
		public function saveSopir($dataSopir) {
	    	$idsopir=$dataSopir[':idsopir'];
				$nama_sopir=$dataSopir[':nama_sopir'];
				 $contact=$dataSopir[':contact'];
					$address=$dataSopir[':address']; 
					$kendaraan=$dataSopir[':kendaraan'];
		$upload = $this->conn->prepare("insert into tblsopir (id_sopir, nama_sopir,	contact_sopir,	alamat_sopir,	kendaraan_sopir	) 
										values ('$idsopir', '$nama_sopir', '$contact', '$address', '$kendaraan')");
		$upload->execute();
	}
	public function deleteduplicate($id) {
		$delete = $this->conn->prepare("delete from hdx_datamasterkwitansi where id_datamasterkwitansi = '$id'");
		$delete->execute();
	}
		public function deleteitem($id) {
		$delete = $this->conn->prepare("delete from hdx_datamasterkwitansi where id_datamasterkwitansi = '$id'");
		$delete->execute();
	}
	public function updateData($data) {
				$id=$data[':id'];
				$pksasal=$data[':pksasal'];
				 $tujuan=$data[':tujuan'];
					$namatongkang=$data[':namatongkang']; 
					$namasopir=$data[':namasopir'];
					$nopolisi=$data[':nopolisi'];
				
		$save = $this->conn->prepare("UPDATE hdx_datamasterkwitansi
		set
		pksasal='$pksasal', tujuan='$tujuan',  namatongkang='$namatongkang',  namasopir='$namasopir', nopolisi='$nopolisi' 
		WHERE id_datamasterkwitansi='$id';
		
		");
		$save->execute();
		
	}
	

}



  
 ?>