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

    $sitb=$dataExcel[':sitb'];
  	 $pksasal=$dataExcel[':pksasal'];
    $tujuan=$dataExcel[':tujuan'];
 	 $namatongkang=$dataExcel[':namatongkang'];
 	 $tanggal=$dataExcel[':tanggal'];
 	 $date=date('Y-m-d', strtotime($tanggal));
   $namasopir=$dataExcel[':namasopir'];
  	$nopolisi=$dataExcel[':nopolisi'];
   $timbangannetto=$dataExcel[':timbangannetto'];
   $oa=$dataExcel[':oa'];
   $solar=$dataExcel[':solar'];
   $bbm=$dataExcel[':bbm'];
   $pendapatankotor=$oa*$timbangannetto;
   $grandtotalbbm=$solar*$bbm;
   $shift=$dataExcel[':shift'];

    $year=date('Y', strtotime($date));
    
		$save = $this->conn->prepare("INSERT INTO datamasterkwitansi_ul (idsitb,no_sitb,pksasal, tujuan, namatongkang, tanggal, namasopir, nopolisi, timbangannetto,hargasatuan,pendapatankotor,pks,hargapks,grandtotalbbm, shift) VALUES 
     ('$year$sitb','$sitb','$pksasal', '$tujuan', '$namatongkang', '$date', '$namasopir', '$nopolisi',  '$timbangannetto','$oa','$pendapatankotor','$solar','$bbm','$grandtotalbbm', '$shift');
");

		$save->execute($dataExcel);
		return $this->conn->lastInsertId();
	}

public function prosesUploadPengiriman($dataPengiriman) {

    $pks=$dataPengiriman[':pks'];
  	 $idsitb=$dataPengiriman[':idsitb'];
    $tanggal=$dataPengiriman[':tanggal'];
 	 $namasopir=$dataPengiriman[':namasopir'];
 	 $nopolisi=$dataPengiriman[':nopolisi'];
   $pinjaman=$dataPengiriman[':pinjaman'];
  	$keterangan=$dataPengiriman[':keterangan'];

		$save = $this->conn->prepare("INSERT INTO tblpinjamanul( idsitb, pks, tgl, nama, nopolisi, pinjaman, keterangan) 
		VALUES ('$idsitb','$pks','$tanggal','$namasopir','$nopolisi','$pinjaman','$keterangan');
		
		UPDATE datamasterkwitansi_ul SET pribadi='$pinjaman' WHERE idsitb='$idsitb' AND tanggal='$tanggal' AND nopolisi='$nopolisi'
");

		$save->execute($dataPengiriman);
		return $this->conn->lastInsertId();
	}


		public function prosesImportUL($dataImp) {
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
  	$nopolisi=$dataImp[':nopolisi'];
   $timbangannetto=$dataImp[':timbangannetto'];
   $hargasatuan=$dataImp[':hargasatuan'];
 $pendapatankotor=$timbangannetto*$hargasatuan;
 $pks=$dataImp[':pks'];
    $hargapks=$dataImp[':hargapks'];
          $grandtotalbbm=$pks*$hargapks; 
      $bbmtunai=$dataImp[':bbmtunai'];
       $pribadi=$dataImp[':pribadi'];
       $shift=$dataImp[':shift'];
        $pendapatanbersih =$pendapatankotor-($grandtotalbbm+$pribadi);
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_ulfix( ulidsitb, ulno_sitb , ulperiodekerja, ulperiodekerja_awal, ulperiodekerja_akhir, ulpksasal, ultujuan, ulnamatongkang, ultanggal, ulnamasopir, ulnopolisi, ulritase, ultimbangannetto, ulhargasatuan, ulpendapatankotor,
	 ulpks, ulhargapks, ulgrandtotalbbm, ulbbmtunai, ulpribadi, ulpendapatanbersih, shift) VALUES 
                      ('$idsitb','$nositb','$periodea - $periodeb', '$awal','$akhir','$pksasal', '$tujuan', '$namatongkang', '$tanggal', '$namasopir', '$nopolisi', '1', '$timbangannetto', '$hargasatuan',  '$pendapatankotor',
       '$pks','$hargapks', '$grandtotalbbm', '$bbmtunai', '$pribadi', '$pendapatanbersih', '$shift');
");

		$save->execute($dataImp);
		return $this->conn->lastInsertId();
	}

	public function tampilMasterKwitansi() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM datamasterkwitansi_ul order by tanggal ASC");
		$query->execute();
		return $query;
	}

		public function tampilPeriodeawal() {

                $query = $this->conn->prepare("select * FROM datamasterkwitansi_ul order by tanggal ASC LIMIT 1");
		$query->execute();
		return $query;
	}
				public function tampilPeriodeakhir() {

                $query = $this->conn->prepare("select * FROM datamasterkwitansi_ul order by tanggal DESC LIMIT 1");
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


				public function countSitb($sitb) {

                $query = $this->conn->prepare("SELECT COUNT(ulid_datamasterkwitansi) as sitbcount FROM hdx_datamasterkwitansi_ulfix 
				WHERE ulidsitb='$sitb'");
		$query->execute();
		return $query;
	}

					public function countPksasal($pksasal) {

                $query = $this->conn->prepare("SELECT COUNT(nama_hdxpks) as pksasal FROM tblhdxpks
				WHERE nama_hdxpks='$pksasal'");
		$query->execute();
		return $query;
	}

				public function countNopolisi($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(nama_kendaraan_ul) as nopolisi FROM tblkendaraan_ul
				WHERE nama_kendaraan_ul='$nopolisi'");
		$query->execute();
		return $query;
	}
					public function countDuplicate($periodekerja, $namasupir,$nopolisi, $tgl) {

                $query = $this->conn->prepare("SELECT COUNT(ulid_datamasterkwitansi) as duplicate FROM hdx_datamasterkwitansi_ulfix
				WHERE  ulperiodekerja='$periodekerja' AND ultanggal='$tgl' AND ulnamasopir='$namasupir' AND ulnopolisi='$nopolisi'");
		$query->execute();
		return $query;
	}

	
		public function truncate() {
		
                $query = $this->conn->prepare("TRUNCATE TABLE datamasterkwitansi_ul;");
		$query->execute();
		return $query;
	}
		public function saveKendaraan($dataKendaraan) {
		$save = $this->conn->prepare("insert into tblkendaraan (nama_kendaraan) 
										values (:namakendaraan) ");
		$save->execute($dataKendaraan);
		return $this->conn->lastInsertId();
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
		$upload->execute($dataSopir);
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
		$save->execute($data);
		return $this->conn->lastInsertId();
	}
	

}



  
 ?>