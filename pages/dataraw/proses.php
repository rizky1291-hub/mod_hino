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
				public function tampilSamm() {
                $query = $this->conn->prepare("
select shift_raw, SUM(timbangannetto_raw) as totaltimbangan, SUM(pendapatankotor_raw) as totalpendapatankotor, SUM(grandtotalbbm_raw) as totalbbm,  SUM(pribadi_raw) as totalpribadi 
                FROM hdx_datamasterkwitansi_raw group BY shift_raw ;");
		$query->execute();
		return $query;
	}
					public function tampilSammdetail($idsitb) {
                $query = $this->conn->prepare("
select shift_raw, SUM(timbangannetto_raw) as totaltimbangan, SUM(pendapatankotor_raw) as totalpendapatankotor, SUM(grandtotalbbm_raw) as totalbbm,  SUM(pribadi_raw) as totalpribadi 
                FROM hdx_datamasterkwitansi_rawfix WHERE idsitb_raw='$idsitb' group BY shift_raw ;");
		$query->execute();
		return $query;
	}
		public function tampilSammFix() {
                $query = $this->conn->prepare("
select shift_raw, SUM(timbangannetto_raw) as totaltimbangan, SUM(pendapatankotor_raw) as totalpendapatankotor, SUM(grandtotalbbm_raw) as totalbbm,  SUM(pribadi_raw) as totalpribadi 
                FROM hdx_datamasterkwitansi_rawfix ;");
		$query->execute();
		return $query;
	}
	
					public function tujuan() {
                $query = $this->conn->prepare("select * FROM tblhdxtujuan");
		$query->execute();
		return $query;
	}
public function prosesUpload($dataExcel) {
$parsial=$dataExcel[':parsial'];
    $sitb=$dataExcel[':sitb'];
  	 $pksasal=$dataExcel[':pksasal'];
    $tujuan=$dataExcel[':tujuan'];
 	 $namatongkang=$dataExcel[':namatongkang'];
 	 $tanggal=$dataExcel[':tanggal'];
 	 $date=date('Y-m-d', strtotime($tanggal));
   $namasopir=$dataExcel[':namasopir'];
   $kodekendaraan=$dataExcel[':kodekendaraan'];
  	$nopolisi=$dataExcel[':nopolisi'];
   $timbangannetto=$dataExcel[':timbangannetto'];
   $oa=$dataExcel[':oa'];
   $solar=$dataExcel[':solar'];
   $bbm=$dataExcel[':bbm'];
   $bbmh=$dataExcel[':bbmh'];
   $pendapatankotor=$oa*$timbangannetto;
   $grandtotalbbm=$solar*$bbm;
   $shift=$dataExcel[':shift'];
	$kolomC=$dataExcel[':kolomC'];
   if($shift=='H'){
       $bbma=$bbmh;
   }else{
       $bbma=$bbm;
   }
   
   if($shift=='SM' or $shift=='SM U6'){
   $pribadi=$oa*1000;
   }elseif($shift=='H'){
	if($tujuan=='LUWUK BUNTER'){
		$pribadi=270000;
	}elseif($tujuan=='BAGENDANG'){
		$pribadi=350000;
	}
	   
   }else{ 
	  if($kolomC==0){ $pribadi=0; }else{ $pribadi=$kolomC;}  
			}
   

    $year=date('Y', strtotime($date));
    
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_raw (idsitb_raw,no_sitb_raw,pksasal_raw, tujuan_raw, namatongkang_raw, tanggal_raw, namasopir_raw,kode_kendaraan_raw, nopolisi_raw, timbangannetto_raw,hargasatuan_raw,pendapatankotor_raw,pks_raw,hargapks_raw,grandtotalbbm_raw,pribadi_raw, shift_raw, stat_parsial) VALUES 
     ('$year$sitb','$sitb','$pksasal', '$tujuan', '$namatongkang', '$date', '$namasopir','$kodekendaraan', '$nopolisi',  '$timbangannetto','$oa','$pendapatankotor','$solar','$bbma','$grandtotalbbm','$pribadi', '$shift', '$parsial');
");

		$save->execute();
	
	}

public function prosesUploadPengiriman($dataPengiriman) {

    $pks=$dataPengiriman[':pks'];
  	 $idsitb=$dataPengiriman[':idsitb'];
    $tanggal=$dataPengiriman[':tanggal'];
 	 $namasopir=$dataPengiriman[':namasopir'];
 	 $nopolisi=$dataPengiriman[':nopolisi'];
   $pinjaman=$dataPengiriman[':pinjaman'];
	
  	$keterangan=$dataPengiriman[':keterangan'];
  	$tgl_real=$dataPengiriman[':tgl_real'];

		$save = $this->conn->prepare("
		UPDATE hdx_datamasterkwitansi_raw SET pribadi_raw='0' WHERE tanggal_raw='$tanggal' AND nopolisi_raw='$nopolisi'
");

		$save->execute();
		
	}
	public function prosesUploadPinjaman($dataPengiriman) {

    $pks=$dataPengiriman[':pks'];
  	 $idsitb=$dataPengiriman[':idsitb'];
    $tanggal=$dataPengiriman[':tanggal'];
 	 $namasopir=$dataPengiriman[':namasopir'];
 	 $nopolisi=$dataPengiriman[':nopolisi'];
   $pinjaman=$dataPengiriman[':pinjaman'];
		
  	$keterangan=$dataPengiriman[':keterangan'];
  	$tgl_real=$dataPengiriman[':tgl_real'];

		$save = $this->conn->prepare("INSERT INTO tblpinjamanul( idsitb, pks, tgl, nama, nopolisi, pinjaman, keterangan, tgl_real) 
		VALUES ('$idsitb','$pks','$tanggal','$namasopir','$nopolisi','$pinjaman','$keterangan', '1970-01-01');
		UPDATE hdx_datamasterkwitansi_raw SET pribadi_raw='0' WHERE tanggal_raw='$tanggal' AND nopolisi_raw='$nopolisi'
		
");

		$save->execute();
	
	}
		public function updatePinjaman($data) {

         $id=$data[':id'];
          $idsitb=$data[':idsitb'];
  	    $idpinjaman=$data[':idpinjaman'];
        $tglreal=$data[':tglreal'];
 	    $nominal=$data[':nominal'];
		$save = $this->conn->prepare("UPDATE tblpinjamanul SET  idsitb='$idsitb',tgl_real='$tglreal' WHERE id_pinjaman='$idpinjaman';
		
		UPDATE hdx_datamasterkwitansi_raw SET pribadi_raw='$nominal' WHERE  id_datamasterkwitansi_raw='$id';
		
");

		$save->execute();
		
	}
	public function updatePinjamannol($data) {

         $id=$data[':id'];
          $idsitb=$data[':idsitb'];
  	    $idpinjaman=$data[':idpinjaman'];
        $tglreal=$data[':tglreal'];
 	    $nominal=$data[':nominal'];
		$save = $this->conn->prepare("
		UPDATE hdx_datamasterkwitansi_raw SET pribadi_raw='0' WHERE  id_datamasterkwitansi_raw='$id';
		
");

		$save->execute();
		
	}
			public function updatePinjamanMenggantung($data) {
        $idsitb=$data[':idsitb'];
         $id=$data[':id'];
  	    $nopolisi=$data[':nopolisi'];

		$save = $this->conn->prepare("UPDATE tblpinjamanul SET  idsitb='$idsitb', nopolisi='$nopolisi' WHERE id_pinjaman='$id';
		
");

		$save->execute();
		
	}


		public function cekReal($tanggal, $nopolisi) {
                $query = $this->conn->prepare("select COUNT(tanggal_raw) as count,  tanggal_raw FROM hdx_datamasterkwitansi_raw WHERE tanggal_raw='$tanggal' AND nopolisi_raw='$nopolisi'");
		$query->execute();
		return $query;
	}
			public function cekRealPinj($tanggal, $nopolisi) {
                $query = $this->conn->prepare("select COUNT(tanggal_raw) as crp FROM hdx_datamasterkwitansi_raw WHERE tanggal_raw='$tanggal' AND nopolisi_raw='$nopolisi'");
		$query->execute();
		return $query;
	}
	public function countSame($nopolisi,$tgl) {
                $query = $this->conn->prepare("select COUNT(tanggal_raw) as countsame,  tanggal_raw FROM hdx_datamasterkwitansi_raw WHERE tanggal_raw='$tgl' AND nopolisi_raw='$nopolisi' AND NOT pribadi_raw='0'");
		$query->execute();
		return $query;
	}
			public function tampilpinjaman() {
                $query = $this->conn->prepare("select * FROM tblpinjamanul WHERE tgl_real='1970-01-01' order by id_pinjaman");
		$query->execute();
		return $query;
	}			public function pilihPinjaman($pinjaman) {
                $query = $this->conn->prepare("select * FROM tblpinjamanul WHERE id_pinjaman='$pinjaman' ");
		$query->execute();
		return $query;
	}
		public function prosesImportUL($dataImp) {
 $awal=$dataImp[':awal'];
    $akhir=$dataImp[':akhir'];
    $periodea=date('d M', strtotime($awal));
    $periodeb=date('d M Y', strtotime($akhir));
			$parsial=$dataImp[':parsial'];
    $idsitb=$dataImp[':idsitb'];
    $nositb=$dataImp[':nositb'];
  	 $pksasal=$dataImp[':pksasal'];
    $tujuan=$dataImp[':tujuan'];
 	 $namatongkang=$dataImp[':namatongkang'];
 	  $tanggal=$dataImp[':tanggal'];
   $namasopir=$dataImp[':namasopir'];
   $kode_kendaraan=$dataImp[':kode_kendaraan'];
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

		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_rawfix( idsitb_raw, no_sitb_raw , periodekerja_raw, periodekerja_awal_raw, periodekerja_akhir_raw, pksasal_raw, tujuan_raw, namatongkang_raw, tanggal_raw, namasopir_raw, kode_kendaraan_raw, nopolisi_raw, ritase_raw, timbangannetto_raw, hargasatuan_raw, pendapatankotor_raw,
	 pks_raw, hargapks_raw, grandtotalbbm_raw, bbmtunai_raw, pribadi_raw, pendapatanbersih_raw, shift_raw,no_sitb_raw_parsial,periodekerja_raw_parsial,periodekerja_awal_parsial, periodekerja_akhir_parsial, stat_parsial) VALUES 
                                                                                 ('$idsitb','$nositb','$periodea - $periodeb', '$awal','$akhir','$pksasal', '$tujuan', '$namatongkang', '$tanggal', '$namasopir','$kode_kendaraan', '$nopolisi', '1', '$timbangannetto', '$hargasatuan',  '$pendapatankotor',
       '$pks','$hargapks', '$grandtotalbbm', '$bbmtunai', '$pribadi', '$pendapatanbersih', '$shift','$nositb', '$periodea - $periodeb','$awal' ,'$akhir' ,'$parsial');");
	$save->execute();
	
	}
	
			public function prosesImportSamm($datasumm) {
 $awal=$datasumm[':awal'];
    $akhir=$datasumm[':akhir'];
    $periodea=date('d M', strtotime($awal));
    $periodeb=date('d M Y', strtotime($akhir));
    $idsitb=$datasumm[':idsitb'];
    $nositb=$datasumm[':nositb'];
  	 $pksasal=$datasumm[':pksasal'];
    $tujuan=$datasumm[':tujuan'];
 	 $namatongkang=$datasumm[':namatongkang'];
 	  
          $grandtotalbbm=$pks*$hargapks; 
      $bbmtunai=$datasumm[':bbmtunai'];
       $pribadi=$datasumm[':pribadi'];
       $shift=$datasumm[':shift'];

        
               $u_sumtimbangan=$datasumm[':u_sumtimbangan'];
       $u_sumkotor=$datasumm[':u_sumkotor'];
      $u_sumbbm=$datasumm[':u_sumbbm'];
        $u_sumpribadi=$datasumm[':u_sumpribadi'];
         $u_sumbersih=$datasumm[':u_sumbersih'];
         
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_rawsum(idsitb_rawsum,no_sitb_rawsum,periodekerja_rawsum,periodekerja_awal_rawsum,periodekerja_akhir_rawsum,pksasal_rawsum,tujuan_rawsum,
		namatongkang_rawsum,timbangannetto_rawsum,pendapatankotor_rawsum,grandtotalbbm_rawsum,pribadi_rawsum,pendapatanbersih_rawsum) VALUES 
         ('$idsitb','$nositb','$periodea - $periodeb', '$awal','$akhir','$pksasal', '$tujuan', '$namatongkang', '$u_sumtimbangan', '$u_sumkotor','$u_sumbbm', '$u_sumpribadi', '$u_sumbersih');
       
       
");
	$save->execute();
	
	}
		public function tampilMasterKwitansi() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw");
		$query->execute();
		return $query;
	}
	public function tampilMasterKwitansiu() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw WHERE shift_raw='' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
		public function tampilMasterKwitansiData() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw  limit 1");
		$query->execute();
		return $query;
	}
	public function tampilMasterKwitansism() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw WHERE shift_raw='SM' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
		public function tampilMasterKwitansismu6() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw WHERE shift_raw='SM U6' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
		public function tampilMasterKwitansismdetail($idsitb) {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_rawfix WHERE idsitb_raw='$idsitb' AND shift_raw='SM' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
		public function tampilMasterKwitansih() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw WHERE shift_raw='H' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
			public function tampilMasterKwitansihdetail($idsitb) {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_rawfix WHERE idsitb_raw='$idsitb' AND shift_raw='H' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
		public function tampilMasterKwitansishift() {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw WHERE shift_raw='1, 2, NS' OR shift_raw='3' order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}
			public function tampilMasterKwitansishiftdetail($idsitb) {
		//$query = $this->conn->prepare("select * from tbluser WHERE bulan='$month'");
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_rawfix WHERE idsitb_raw='$idsitb' AND (shift_raw='1, 2, NS' OR shift_raw='3') order by nopolisi_raw ASC");
		$query->execute();
		return $query;
	}

		public function tampilPeriodeawal() {

                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw order by tanggal_raw ASC LIMIT 1");
		$query->execute();
		return $query;
	}
				public function tampilPeriodeakhir() {

                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_raw order by tanggal_raw DESC LIMIT 1");
		$query->execute();
		return $query;
	}


	

				public function bbm() {

                $query = $this->conn->prepare("select * FROM tblbbm order by id_bbm ASC LIMIT 1");
		$query->execute();
		return $query;
	}


				public function countSitb($sitb) {

                $query = $this->conn->prepare("SELECT COUNT(id_datamasterkwitansi_raw) as sitbcount FROM hdx_datamasterkwitansi_rawfix 
				WHERE idsitb_raw='$sitb'");
		$query->execute();
		return $query;
	}

					public function countPksasal($pksasal) {

                $query = $this->conn->prepare("SELECT COUNT(nama_hdxpks) as pksasal FROM tblhdxpks
				WHERE nama_hdxpks='$pksasal'");
		$query->execute();
		return $query;
	}
				public function pilihKodehdx($nopolisi) {

                $query = $this->conn->prepare("SELECT * FROM tblhdxkendaraan_history 
				WHERE namakendaraan_historyhdx='$nopolisi'");
		$query->execute();
		return $query;
	}
					public function pilihKodeshift($nopolisi) {

                $query = $this->conn->prepare("SELECT * FROM tblkendaraanul_history 
				WHERE namakendaraan_ul='$nopolisi'");
		$query->execute();
		return $query;
	}
	public function pilihKodehino($nopolisi) {

                $query = $this->conn->prepare("SELECT * FROM tblkendaraan_history 
				WHERE namakendaraan_history='$nopolisi'");
		$query->execute();
		return $query;
	}
				public function countNopolisi($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_historyhdx) as nopolisi, id_kendaraan_hdx as id_kendaraan_hdx FROM tblhdxkendaraan_history 
				WHERE namakendaraan_historyhdx='$nopolisi'");
		$query->execute();
		return $query;
	}
					public function countNopolisish($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_ul) as nopolisi, id_kendaraan_ul as id_kendaraan_ul FROM tblkendaraanul_history 
				WHERE namakendaraan_ul='$nopolisi'");
		$query->execute();
		return $query;
	}
						public function countNopolisihino($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_history) as nopolisi, id_kendaraan_hino as id_kendaraan_hino FROM tblkendaraan_history 
				WHERE namakendaraan_history='$nopolisi'");
		$query->execute();
		return $query;
	}
					public function countUnitsm($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(tblhdxkendaraan_history.namakendaraan_historyhdx) as unitsm FROM tblhdxkendaraan_history 
JOIN tblhdxkendaraan ON tblhdxkendaraan.id_hdxkendaraan=tblhdxkendaraan_history.id_kendaraan_hdx
				WHERE tblhdxkendaraan_history.namakendaraan_historyhdx  ='$nopolisi' AND tblhdxkendaraan.kategori_hdx='SM'");
		$query->execute();
		return $query;
	}
						public function countUnitsmu6($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(tblhdxkendaraan_history.namakendaraan_historyhdx) as unitsmu6 FROM tblhdxkendaraan_history 
JOIN tblhdxkendaraan ON tblhdxkendaraan.id_hdxkendaraan=tblhdxkendaraan_history.id_kendaraan_hdx
				WHERE tblhdxkendaraan_history.namakendaraan_historyhdx  ='$nopolisi' AND tblhdxkendaraan.kategori_hdx='SM U6'");
		$query->execute();
		return $query;
	}
						public function countUnita($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_ul) as unita FROM tblkendaraanul_history 
                JOIN tblkendaraan_ul ON tblkendaraanul_history.id_kendaraan_ul = tblkendaraan_ul.id_kendaraan_ul
				WHERE tblkendaraanul_history.namakendaraan_ul='$nopolisi' AND tblkendaraan_ul.shift_ul='1, 2, NS';");
		$query->execute();
		return $query;
	}
					public function countUnitb($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_ul) as unitb FROM tblkendaraanul_history 
                JOIN tblkendaraan_ul ON tblkendaraanul_history.id_kendaraan_ul = tblkendaraan_ul.id_kendaraan_ul
				WHERE tblkendaraanul_history.namakendaraan_ul='$nopolisi' AND tblkendaraan_ul.shift_ul='3';");
		$query->execute();
		return $query;
	}
						public function countUnith($nopolisi) {

                $query = $this->conn->prepare("SELECT COUNT(namakendaraan_history) as unith FROM tblkendaraan_history 
                JOIN tblkendaraan ON tblkendaraan_history.id_kendaraan_hino = tblkendaraan.id_kendaraan
				WHERE tblkendaraan_history.namakendaraan_history='$nopolisi' ;");
		$query->execute();
		return $query;
	}
				public function countSupir($namasupir) {

                $query = $this->conn->prepare("SELECT COUNT(hdxnama_sopir) as supir FROM tblhdxsopir 
				WHERE hdxnama_sopir='$namasupir'");
		$query->execute();
		return $query;
	}
					public function countSupirH($namasupir) {

                $query = $this->conn->prepare("SELECT COUNT(nama_sopir) as supir FROM tblsopir 
				WHERE nama_sopir='$namasupir'");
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
				public function aliasH($namasopir) {

                $query = $this->conn->prepare("select COUNT(nama_alias) as nama_alias, nama_sopir from tblalias a
		JOIN tblsopir b ON a.id_sopir=b.id_sopir
		WHERE a.nama_alias='$namasopir'");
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
		
                $query = $this->conn->prepare("TRUNCATE TABLE hdx_datamasterkwitansi_raw;");
		$query->execute();
		return $query;
	}
		public function truncateUncategories() {
		
                $query = $this->conn->prepare("delete from hdx_datamasterkwitansi_raw where shift_raw = ''");
		$query->execute();
		return $query;
	}
			public function truncateHino() {
		
                $query = $this->conn->prepare("delete from hdx_datamasterkwitansi_raw where shift_raw = 'H'");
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
						$idkendaraan=$data[':idkendaraan'];
					$unit=$data[':unit'];
					$harga=$data[':harga'];
					$grandtotalbbm=$data[':grandtotalbbm'];
		$oa=$data[':pksraw'];

		if($unit=='SM' or $unit=='SM U6'){
   $pribadi=$oa*1000;
   }elseif($unit=='H'){
	if($tujuan=='LUWUK BUNTER'){
		$pribadi=270000;
	}elseif($tujuan=='BAGENDANG'){
		$pribadi=350000;
	}
	   
   }else{ $pribadi=0; 
			}
   

		$save = $this->conn->prepare("UPDATE hdx_datamasterkwitansi_raw
		set
		namasopir_raw='$namasopir', kode_kendaraan_raw='$idkendaraan', nopolisi_raw='$nopolisi' , hargapks_raw='$harga',
		grandtotalbbm_raw='$grandtotalbbm', pribadi_raw='$pribadi', shift_raw='$unit'
		WHERE id_datamasterkwitansi_raw='$id';
		
		");
		$save->execute();
		
	}
		public function updateDataHino($data) {
				$id=$data[':id'];
				$pksasal=$data[':pksasal'];
				 $tujuan=$data[':tujuan'];
					$namatongkang=$data[':namatongkang']; 
					$namasopir=$data[':namasopir'];
					$nopolisi=$data[':nopolisi'];
						$idkendaraan=$data[':idkendaraan'];
					$unit=$data[':unit'];
				
		$save = $this->conn->prepare("UPDATE hdx_datamasterkwitansi_raw
		set
		 namasopir_raw='$namasopir', kode_kendaraan_raw='$idkendaraan'
		WHERE id_datamasterkwitansi_raw='$id';
		
		");
		$save->execute();
		
	}
			public function updateDataSM($data) {
				$id=$data[':id'];
				$pksasal=$data[':pksasal'];
				 $tujuan=$data[':tujuan'];
					$namatongkang=$data[':namatongkang']; 
					$namasopir=$data[':namasopir'];
					$nopolisi=$data[':nopolisi'];
						$idkendaraan=$data[':idkendaraan'];
					$unit=$data[':unit'];
				$hargasatuan=$data[':hargasatuan'];
				$harg=$hargasatuan*1000;
		$save = $this->conn->prepare("UPDATE hdx_datamasterkwitansi_raw
		set
		 namasopir_raw='$namasopir', pribadi_raw='$harg'
		WHERE id_datamasterkwitansi_raw='$id';
		
		");
		$save->execute();
		
	}
	public function hapusp($id) {
		
                $query = $this->conn->prepare("delete from tblpinjamanul where idsitb = '$id';
	UPDATE hdx_datamasterkwitansi_raw SET pribadi_raw='0' WHERE shift_raw='1, 2, NS' OR shift_raw='3';			
	");
		$query->execute();
		return $query;
	}
		public function deleteraw($id) {
		
                $query = $this->conn->prepare("delete from hdx_datamasterkwitansi_rawfix where idsitb_raw = '$id';
				delete from hdx_datamasterkwitansi_rawsum where idsitb_rawsum='$id';		
	");
		$query->execute();
		return $query;
	}
			public function prosesreedit($dataImp) {

    $idsitb_raw=$dataImp[':idsitb_raw'];
    $no_sitb_raw=$dataImp[':no_sitb_raw'];
  	 $periodekerja_raw=$dataImp[':periodekerja_raw'];
    $periodekerja_awal_raw=$dataImp[':periodekerja_awal_raw'];
 	 $periodekerja_akhir_raw=$dataImp[':periodekerja_akhir_raw'];
 	  $pksasal_raw=$dataImp[':pksasal_raw'];
   $tujuan_raw=$dataImp[':tujuan_raw'];
   $namatongkang_raw=$dataImp[':namatongkang_raw'];
  	$tanggal_raw=$dataImp[':tanggal_raw'];
   $namasopir_raw=$dataImp[':namasopir_raw'];
   $kode_kendaraan_raw=$dataImp[':kode_kendaraan_raw'];
 $nopolisi_raw=$dataImp[':nopolisi_raw'];
    $ritase_raw=$dataImp[':ritase_raw'];
      $timbangannetto_raw=$dataImp[':timbangannetto_raw'];
       $hargasatuan_raw=$dataImp[':hargasatuan_raw'];
       $pendapatankotor_raw=$dataImp[':pendapatankotor_raw'];
      $pks_raw=$dataImp[':pks_raw'];
       $hargapks_raw=$dataImp[':hargapks_raw'];
       $grandtotalbbm_raw=$dataImp[':grandtotalbbm_raw'];
			 $bbmtunai_raw=$dataImp[':bbmtunai_raw'];
       $pribadi_raw=$dataImp[':pribadi_raw'];
       $pendapatanbersih_raw=$dataImp[':pendapatanbersih_raw'];
			$shift_raw=$dataImp[':shift_raw'];
			$pengali_raw=$dataImp[':pengali_raw'];
			
		$save = $this->conn->prepare("INSERT INTO `hdx_datamasterkwitansi_raw`( `idsitb_raw`, `no_sitb_raw`, `periodekerja_raw`, `periodekerja_awal_raw`, `periodekerja_akhir_raw`, `pksasal_raw`, `tujuan_raw`, `namatongkang_raw`, `tanggal_raw`, `namasopir_raw`, `kode_kendaraan_raw`, `nopolisi_raw`, `timbangannetto_raw`, `hargasatuan_raw`, `pendapatankotor_raw`, `pks_raw`, `hargapks_raw`, `grandtotalbbm_raw`, `bbmtunai_raw`, `pribadi_raw`, `pendapatanbersih_raw`,  `shift_raw`) VALUES ('$idsitb_raw','$no_sitb_raw','$periodekerja_raw','$periodekerja_awal_raw','$periodekerja_akhir_raw','$pksasal_raw','$tujuan_raw','$namatongkang_raw','$tanggal_raw','$namasopir_raw','$kode_kendaraan_raw','$nopolisi_raw','$timbangannetto_raw','$hargasatuan_raw','$pendapatankotor_raw','$pks_raw','$hargapks_raw','$grandtotalbbm_raw','$bbmtunai_raw','$pribadi_raw','$pendapatanbersih_raw','$shift_raw');");
	$save->execute();
	
	}
			public function tampilMasterKwitansiedit($id) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawfix
		WHERE idsitb_raw='$id'
		");
		$sql->execute();
		return $sql;
	}
}



  
 ?>