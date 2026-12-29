<?php

if (version_compare(phpversion(), '7.3.0', '>=') == 1) {
        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    error_reporting(E_ALL & ~E_NOTICE);
}

class proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
public function prosesUpload($dataExcel) {

    $nositb=$dataExcel[':nositb'];
  	 $pksasal=$dataExcel[':pksasal'];
    $tujuan=$dataExcel[':tujuan'];
 	 $namatongkang=$dataExcel[':namatongkang'];
 	 $tanggal=$dataExcel[':tanggal'];
 	 $date=date('Y-m-d', strtotime($tanggal));
   $namasopir=$dataExcel[':namasopir'];
  	$nopolisi=$dataExcel[':nopolisi'];
   $timbangannetto=$dataExcel[':timbangannetto'];
   $hargasatuan=$dataExcel[':hargasatuan'];
 $pks=$dataExcel[':pks'];
    $hargapks=$dataExcel[':hargapks'];
      $bbmtunai=$dataExcel[':bbmtunai'];
       $pribadi=$dataExcel[':pribadi'];
        $pengali=$dataExcel[':pengali'];
$year=date('Y', strtotime($date));
    
		$save = $this->conn->prepare("INSERT INTO datamasterkwitansi (idsitb,no_sitb,pksasal, tujuan, namatongkang, tanggal, namasopir, nopolisi,  hargasatuan, timbangannetto,
	 pks, hargapks, bbmtunai, pribadi, pengali) VALUES 
                                                                 ('$year$nositb','SITB $nositb','$pksasal', '$tujuan', '$namatongkang', '$date', '$namasopir', '$nopolisi',  '$hargasatuan',  '$timbangannetto',
       '$pks','$hargapks',  '$bbmtunai', '$pribadi', '$pengali');
");

		$save->execute();
		
	}
	public function prosesImport($dataImp) {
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
        $pengali=$dataImp[':pengali'];
		$save = $this->conn->prepare("INSERT INTO datamasterkwitansi_fix ( idsitb, no_sitb , periodekerja, periodekerja_awal, periodekerja_akhir, pksasal, tujuan, namatongkang, tanggal, namasopir,kode_kendaraan, nopolisi, ritase, timbangannetto, hargasatuan, pendapatankotor,
	 pks, hargapks, grandtotalbbm, bbmtunai, pribadi, pendapatanbersih, pengali) VALUES 
                      ('$idsitb','$nositb','$periodea - $periodeb', '$awal','$akhir','$pksasal', '$tujuan', '$namatongkang', '$tanggal', '$namasopir','$kodekendaraan', '$nopolisi', '1', '$timbangannetto', '$hargasatuan',  '$pendapatankotor',
       '$pks','$hargapks', '$grandtotalbbm', '$bbmtunai', '$pribadi', '$pendapatanbersih','$pengali');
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
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_fix ( idsitb, no_sitb , periodekerja, periodekerja_awal, periodekerja_akhir, pksasal, tujuan, namatongkang, tanggal, namasopir, nopolisi, ritase, timbangannetto, hargasatuan, pendapatankotor,
	 pks, hargapks, grandtotalbbm, bbmtunai, pribadi, pendapatanbersih) VALUES 
                      ('$idsitb','$nositb','$periodea - $periodeb', '$awal','$akhir','$pksasal', '$tujuan', '$namatongkang', '$tanggal', '$namasopir', '$nopolisi', '1', '$timbangannetto', '$hargasatuan',  '$pendapatankotor',
       '$pks','$hargapks', '$grandtotalbbm', '$bbmtunai', '$pribadi', '$pendapatanbersih');
");

		$save->execute();
	
	}
	public function tampilMasterKwitansi() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM datamasterkwitansi");
		$query->execute();
		return $query;
	}
		public function tampilPeriodeawal() {

                $query = $this->conn->prepare("select * FROM datamasterkwitansi order by tanggal ASC LIMIT 1");
		$query->execute();
		return $query;
	}
				public function tampilPeriodeakhir() {

                $query = $this->conn->prepare("select * FROM datamasterkwitansi order by tanggal DESC LIMIT 1");
		$query->execute();
		return $query;
	}
			public function pks() {

                $query = $this->conn->prepare("select * FROM tblpks order by id_pks ASC LIMIT 1");
		$query->execute();
		return $query;
	}
				public function cekidsitb($idsitb) {

                $query = $this->conn->prepare("select COUNT(idsitb) as countsitb FROM datamasterkwitansi_fix where idsitb='$idsitb'");
		$query->execute();
		return $query;
	}
				public function alias($namasopir) {

                $query = $this->conn->prepare("select COUNT(nama_alias) as nama_alias, nama_sopir from tblalias a
		JOIN tblsopir b ON a.id_sopir=b.id_sopir
		WHERE a.nama_alias='$namasopir'");
		$query->execute();
		return $query;
	}
				public function tujuan() {

                $query = $this->conn->prepare("select * FROM tbltujuan order by id_tujuan ASC");
		$query->execute();
		return $query;
	}
				public function tongkang() {

                $query = $this->conn->prepare("select * FROM tbltongkang order by id_tongkang ASC ");
		$query->execute();
		return $query;
		
	}
				public function bbm() {

                $query = $this->conn->prepare("select * FROM tblbbm order by id_bbm ASC LIMIT 1");
		$query->execute();
		return $query;
	}

			public function countSupir($namasupir) {

                $query = $this->conn->prepare("SELECT COUNT(nama_sopir) as supir FROM tblsopir 
				WHERE nama_sopir='$namasupir'");
		$query->execute();
		return $query;
	}
				public function countTujuan($tujuan) {

                $query = $this->conn->prepare("SELECT COUNT(nama_tujuan) as tujuan FROM tbltujuan 
				WHERE nama_tujuan='$tujuan'");
		$query->execute();
		return $query;
	}
					public function countPksasal($pksasal) {

                $query = $this->conn->prepare("SELECT COUNT(nama_pks) as pksasal FROM tblpks
				WHERE nama_pks='$pksasal'");
		$query->execute();
		return $query;
	}
				public function countTongkang($namatongkang) {

                $query = $this->conn->prepare("SELECT COUNT(nama_tongkang) as tongkang FROM tbltongkang
				WHERE nama_tongkang='$namatongkang'");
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

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_history) as nopolisi FROM tblkendaraan_history
				WHERE namakendaraan_history='$nopolisi'");
		$query->execute();
		return $query;
	}
					public function countDuplicate($periodekerja, $namasupir,$nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(id_datamasterkwitansi) as duplicate FROM datamasterkwitansi_fix
				WHERE  periodekerja='$periodekerja' AND namasopir='$namasupir' AND nopolisi='$nopolisi'");
		$query->execute();
		return $query;
	}
						public function cekdataduplicate($periodekerja) {

                $query = $this->conn->prepare("SELECT COUNT(id_datamasterkwitansi) as duplicate FROM datamasterkwitansi_fix
				WHERE periodekerja='$periodekerja'");
		$query->execute();
		return $query;
	}
	
	
		public function truncate() {
		
                $query = $this->conn->prepare("TRUNCATE TABLE datamasterkwitansi;");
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
			public function aliaskendaraan($nopolisi) {
            $data = $this->conn->prepare("select * from tblkendaraan_history where namakendaraan_history='$nopolisi'");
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
		$delete = $this->conn->prepare("delete from datamasterkwitansi where id_datamasterkwitansi = '$id'");
		$delete->execute();
	}
	public function updateData($data) {
				$id=$data[':id'];
				$pksasal=$data[':pksasal'];
				 $tujuan=$data[':tujuan'];
					$namatongkang=$data[':namatongkang']; 
					$namasopir=$data[':namasopir'];
					$nopolisi=$data[':nopolisi'];
				
		$save = $this->conn->prepare("UPDATE datamasterkwitansi
		set
		pksasal='$pksasal', tujuan='$tujuan',  namatongkang='$namatongkang',  namasopir='$namasopir', nopolisi='$nopolisi' 
		WHERE id_datamasterkwitansi='$id';
		
		");
		$save->execute();
		
	}
	

}



  
 ?>