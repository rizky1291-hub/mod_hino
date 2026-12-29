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


		public function tampilMasterKwitansi($aa,$bb) {
		    	$month1=date('Y-m-01', strtotime($aa));
		$month2=date('Y-m-t', strtotime($bb));
		$sql = $this->conn->prepare("select * from datamasterkwitansi_fix
		WHERE date(tanggal) BETWEEN '$month1' AND '$month2'
		");
		$sql->execute();
		return $sql;
	}
	public function deleteSitb($id) {
		$delete = $this->conn->prepare("delete from hdx_datamasterkwitansi_fix where hdxidsitb = '$id'");
			$delete->execute();
	}
		public function deleteSitbApr($id) {
		$delete = $this->conn->prepare("delete from hdx_datamasterkwitansi_apr where hdxidsitb = '$id'");
			$delete->execute();
	}
			public function tampilMasterKwitansiApr($periode) {
	
                $query = $this->conn->prepare("select * FROM hdx_datamasterkwitansi_apr WHERE hdxidsitb='$periode'");
		$query->execute();
		return $query;
	}
				public function prosesImportHDXApr($dataImp) {
                $hdxidsitb=$dataImp[':hdxidsitb'];
	         $hdxno_sitb=$dataImp[':hdxno_sitb'];
	         $hdxperiodekerja=$dataImp[':hdxperiodekerja'];
  	 $hdxperiodekerja_awal=$dataImp[':hdxperiodekerja_awal'];
    $hdxperiodekerja_akhir=$dataImp[':hdxperiodekerja_akhir'];
 	 $hdxpksasal=$dataImp[':hdxpksasal'];
 	 $hdxtujuan=$dataImp[':hdxtujuan'];
   $hdxnamatongkang=$dataImp[':hdxnamatongkang'];
  	$hdxtanggal=$dataImp[':hdxtanggal'];
   $hdxnamasopir=$dataImp[':hdxnamasopir'];
  $hdxnopolisi=$dataImp[':hdxnopolisi'];
 $hdxritase=$dataImp[':hdxritase'];
   $hdxtimbangannetto=$dataImp[':hdxtimbangannetto']; 
     $hdxhargasatuan=$dataImp[':hdxhargasatuan'];
      $hdxpendapatankotor=$dataImp[':hdxpendapatankotor'];
       $hdxpks=$dataImp[':hdxpks'];
       $hdxhargapks=$dataImp[':hdxhargapks'];
       $hdxgrandtotalbbm=$dataImp[':hdxgrandtotalbbm'];
       $hdxbbmtunai=$dataImp[':hdxbbmtunai'];
        $hdxpribadi=$dataImp[':hdxpribadi'];
        $hdxpendapatanbersih=$dataImp[':hdxpendapatanbersih'];
		$save = $this->conn->prepare("INSERT INTO hdx_datamasterkwitansi_fix ( hdxidsitb, hdxno_sitb , hdxperiodekerja, hdxperiodekerja_awal, hdxperiodekerja_akhir, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxtanggal, hdxnamasopir, hdxnopolisi, hdxritase, hdxtimbangannetto, hdxhargasatuan, hdxpendapatankotor,
	 hdxpks, hdxhargapks, hdxgrandtotalbbm, hdxbbmtunai, hdxpribadi, hdxpendapatanbersih) VALUES 
                      ('$hdxidsitb','$hdxno_sitb','$hdxperiodekerja', '$hdxperiodekerja_awal','$hdxperiodekerja_akhir','$hdxpksasal', '$hdxtujuan', '$hdxnamatongkang', '$hdxtanggal', '$hdxnamasopir', '$hdxnopolisi', '$hdxritase', '$hdxtimbangannetto', '$hdxhargasatuan',  '$hdxpendapatankotor',
       '$hdxpks','$hdxhargapks', '$hdxgrandtotalbbm', '$hdxbbmtunai', '$hdxpribadi', '$hdxpendapatanbersih');
");

		$save->execute($dataImp);
		return $this->conn->lastInsertId();
	}
		public function tampilSitb($aa,$bb) {
		$sql = $this->conn->prepare("select hdxidsitb,hdxno_sitb,hdxpksasal,hdxtujuan,hdxnamatongkang,hdxperiodekerja,SUM(hdxpendapatanbersih) as hdxpendapatanbersih from  hdx_datamasterkwitansi_fix
		 WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' group by hdxidsitb order by hdxperiodekerja_akhir ASC
		");
		$sql->execute();
		return $sql;
	}
			public function tampilSitbCheck() {
		$sql = $this->conn->prepare("select hdxidsitb,hdxno_sitb,hdxpksasal,hdxtujuan,hdxnamatongkang,hdxperiodekerja,SUM(hdxpendapatanbersih) as hdxpendapatanbersih from  hdx_datamasterkwitansi_apr
		 group by hdxidsitb order by hdxperiodekerja_akhir ASC
		");
		$sql->execute();
		return $sql;
	}
			public function tampilMasterKwitansiSitb($aa,$bb) {
		    	$month1=date('Y-m-01', strtotime($aa));
		$month2=date('Y-m-t', strtotime($bb));
		
		$sql = $this->conn->prepare("select hdxidsitb as idsitb, hdxno_sitb as no_sitb, hdxperiodekerja as periodekerja, SUM(hdxpendapatankotor) as totalpendapatankotor, 
		SUM(hdxgrandtotalbbm) as totalbbm, SUM(hdxbbmtunai) as totalbbmtunai, 
		SUM(hdxpribadi) as totalpribadi, SUM(hdxpendapatanbersih) as totalpendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE date(hdxperiodekerja_akhir) BETWEEN '$month1' AND '$month2' GROUP BY hdxidsitb
		");

		$sql->execute();
		return $sql;
	}
				public function tampilMasterKwitansiSitbFilter($aa,$bb, $periode) {
		    	$month1=date('Y-m-01', strtotime($aa));
		$month2=date('Y-m-t', strtotime($bb));
		if($periode==NULL){
		$sql = $this->conn->prepare("select hdxidsitb as idsitb, hdxno_sitb as no_sitb, hdxperiodekerja as periodekerja, SUM(hdxpendapatankotor) as totalpendapatankotor, 
		SUM(hdxgrandtotalbbm) as totalbbm, SUM(hdxbbmtunai) as totalbbmtunai, 
		SUM(hdxpribadi) as totalpribadi, SUM(hdxpendapatanbersih) as totalpendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE date(hdxperiodekerja_akhir) BETWEEN '$month1' AND '$month2' GROUP BY hdxidsitb ORDER BY hdxperiodekerja_awal
		");
		}else{
		    $sql = $this->conn->prepare("select hdxidsitb as idsitb, hdxno_sitb as no_sitb, hdxperiodekerja as periodekerja, SUM(hdxpendapatankotor) as totalpendapatankotor, 
		SUM(hdxgrandtotalbbm) as totalbbm, SUM(hdxbbmtunai) as totalbbmtunai, 
		SUM(hdxpribadi) as totalpribadi, SUM(hdxpendapatanbersih) as totalpendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE date(hdxperiodekerja_akhir) BETWEEN '$month1' AND '$month2' AND hdxidsitb IN ($periode) GROUP BY hdxidsitb ORDER BY hdxperiodekerja_awal
		");
		}
		$sql->execute();
		return $sql;
	}
				public function countSitb($nositb) {

		$sql = $this->conn->prepare("select COUNT(hdxno_sitb) as count
		from hdx_datamasterkwitansi_fix
		WHERE hdxno_sitb='$nositb' Group by hdxnopolisi
		");
		$sql->execute();
		return $sql;
	}


			public function tampilMasterKwitansiDetail($periode, $kendaraan) {

		$sql = $this->conn->prepare("select *
		from hdx_datamasterkwitansi_fix
		WHERE hdxidsitb IN ($periode) AND hdxnopolisi='$kendaraan' 
		");
		$sql->execute();
		return $sql;
	}

				public function tampilMasterKwitansiDetailPilihan($aa, $bb, $kendaraan) {
		    	$month1=date('Y-m-d', strtotime($aa));
		$month2=date('Y-m-d', strtotime($bb));
		$sql = $this->conn->prepare("select hdxno_sitb, hdxperiodekerja, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxnamasopir, hdxnopolisi, SUM(hdxritase) as jumlahritase, SUM(hdxtimbangannetto) as timbangannetto, hdxhargasatuan, 
	SUM(hdxpendapatankotor) as pendapatankotor,	SUM(hdxpks) as totalbbm, SUM(hdxgrandtotalbbm) as grandtotalbbm, SUM(hdxbbmtunai) as bbmtunai, SUM(hdxpribadi) as pribadi, SUM(hdxpendapatanbersih) as pendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE date(hdxperiodekerja_akhir) BETWEEN '$month1' AND '$month2' AND hdxnopolisi='$kendaraan' group by hdxidsitb, hdxnopolisi, hdxnamasopir  ORDER By hdxperiodekerja_akhir
		");
		$sql->execute();
		return $sql;
	}
				public function tampilMasterKwitansiDetail2($periode) {


		$sql = $this->conn->prepare("select hdxno_sitb,hdxperiodekerja,hdxperiodekerja_awal,hdxperiodekerja_akhir, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxnamasopir, hdxnopolisi, SUM(hdxritase) as jumlahritase, SUM(hdxtimbangannetto) as timbangannetto, hdxhargasatuan, 
	SUM(hdxpendapatankotor) as pendapatankotor,	SUM(hdxpks) as totalbbm, SUM(hdxgrandtotalbbm) as grandtotalbbm, SUM(hdxbbmtunai) as bbmtunai, SUM(hdxpribadi) as pribadi, SUM(hdxpendapatanbersih) as pendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE hdxidsitb IN ($periode) group by hdxidsitb, hdxnopolisi 
		");
		$sql->execute();
		return $sql;
	}
					public function tampilMasterKwitansiDetailCPO($periode) {


		$sql = $this->conn->prepare("select hdxno_sitb, hdxperiodekerja,hdxperiodekerja_awal,hdxperiodekerja_akhir, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxtanggal,hdxnamasopir, hdxnopolisi, hdxritase as jumlahritase, hdxtimbangannetto as timbangannetto, hdxhargasatuan, 
	hdxpendapatankotor as pendapatankotor,	hdxpks as totalbbm, hdxgrandtotalbbm as grandtotalbbm, hdxbbmtunai as bbmtunai, hdxpribadi as pribadi, hdxpendapatanbersih as pendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE hdxidsitb IN ($periode) ORDER BY hdxnopolisi
		");
		$sql->execute();
		return $sql;
	}
						public function tampilMasterKwitansiDetailCPOCheck($periode) {


		$sql = $this->conn->prepare("select hdxno_sitb, hdxperiodekerja,hdxperiodekerja_awal,hdxperiodekerja_akhir, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxtanggal,hdxnamasopir, hdxnopolisi, hdxritase as jumlahritase, hdxtimbangannetto as timbangannetto, hdxhargasatuan, 
	hdxpendapatankotor as pendapatankotor,	hdxpks as totalbbm, hdxgrandtotalbbm as grandtotalbbm, hdxbbmtunai as bbmtunai, hdxpribadi as pribadi, hdxpendapatanbersih as pendapatanbersih
		from hdx_datamasterkwitansi_apr
		WHERE hdxidsitb IN ($periode) ORDER BY hdxnopolisi
		");
		$sql->execute();
		return $sql;
	}
					public function tampilMasterKwitansiDetail2semua($aa, $bb) {

		$sql = $this->conn->prepare("select hdxno_sitb, hdxperiodekerja, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxnamasopir, hdxnopolisi, SUM(hdxritase) as jumlahritase, SUM(hdxtimbangannetto) as timbangannetto, hdxhargasatuan, 
	SUM(hdxpendapatankotor) as pendapatankotor,	SUM(hdxpks) as totalbbm, SUM(hdxgrandtotalbbm) as grandtotalbbm, SUM(hdxbbmtunai) as bbmtunai, SUM(hdxpribadi) as pribadi, SUM(hdxpendapatanbersih) as pendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' group by hdxidsitb, hdxnopolisi 
		");
		$sql->execute();
		return $sql;
	}
						public function tampilJumlahSupir($aa, $bb) {

		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_fix
		WHERE date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' group by hdxnamasopir
		");
		$sql->execute();
		return $sql;
	}
					public function tampilSitbDetail($aa, $bb) {

		$sql = $this->conn->prepare("select hdxno_sitb, hdxperiodekerja, hdxpksasal, hdxtujuan, hdxnamatongkang, hdxnamasopir, hdxnopolisi, SUM(hdxritase) as jumlahritase, SUM(hdxtimbangannetto) as timbangannetto, hdxhargasatuan, 
	SUM(hdxpendapatankotor) as pendapatankotor,	SUM(hdxpks) as totalbbm, SUM(hdxgrandtotalbbm) as grandtotalbbm, SUM(hdxbbmtunai) as bbmtunai, SUM(hdxpribadi) as pribadi, SUM(hdxpendapatanbersih) as pendapatanbersih
		from hdx_datamasterkwitansi_fix
		WHERE  date(hdxperiodekerja_akhir) BETWEEN '$aa' AND '$bb' group by hdxidsitb, hdxnopolisi ORDER by hdxno_sitb
		");
		$sql->execute();
		return $sql;
	}
	public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblhdxkendaraan ORDER BY hdxnama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
		public function cekPeriodekerja($periode) {
		$sql = $this->conn->prepare("select * from hdx_datamasterkwitansi_fix WHERE hdxperiodekerja='$periode' GROUP BY hdxidsitb");
		$sql->execute();
		return $sql;
	}
				public function tampilSopirGaji($aa,$bb, $namasopir) {
		$sql = $this->conn->prepare(" 
		select SUM(if(hdxtimbangannetto<10,(hdxpendapatankotor*0.30)-(pribadi),0))  as total, SUM(if(hdxtimbangannetto>10,(hdxhargasatuan*1000)-(pribadi),0))  as totaldua  from hdx_datamasterkwitansi_fix
		where hdxnamasopir='$namasopir' AND date(hdxtanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
					public function tampilSparepart($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(hdxpengeluaransparepart_grandtotal) as sparepart   from tblhdxpengeluaransparepart
	
		where id_hdxkendaraan='$kendaraan' AND date(hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
						public function tampilSparepart11($periode, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(hdxpengeluaransparepart_grandtotal) as sparepart   from tblhdxpengeluaransparepart a
		JOIN tblhdxkendaraan b ON b.id_hdxkendaraan=a.id_hdxkendaraan
		where b.hdxnama_kendaraan='$kendaraan' AND a.idsitb_hdxsparepart IN ($periode)
	");
		$sql->execute();
		return $sql;
	}
							public function tampilSparepart2($aa,$bb) {
		$sql = $this->conn->prepare(" 
		select SUM(hdxpengeluaransparepart_grandtotal) as sparepart   from tblhdxpengeluaransparepart 
		where date(hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
						public function tampilSparepart22($periode) {
		$sql = $this->conn->prepare(" 
		select SUM(hdxpengeluaransparepart_grandtotal) as sparepart   from tblhdxpengeluaransparepart a
		JOIN tblhdxkendaraan b ON b.id_hdxkendaraan=a.id_hdxkendaraan
		where a.idsitb_hdxsparepart IN ($periode)
	");
		$sql->execute();
		return $sql;
	}
			public function dataPengeluaransparepart($aa, $bb) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
                	
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                WHERE date(a.hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb' order by a.hdxpengeluaransparepart_tanggal ASC
		");
		$query->execute();
		return $query;
	}
			public function dataPengeluaransparepart2($aa, $bb, $kendaraan) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
                
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                WHERE date(a.hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb' AND a.id_hdxkendaraan='$kendaraan'
		");
		$query->execute();
		return $query;
	}
					public function detailSitb($idsitb) {

                $query = $this->conn->prepare("select * from hdx_datamasterkwitansi_fix
                WHERE hdxidsitb='$idsitb' GROUP BY hdxidsitb
		");
		$query->execute();
		return $query;
	}
					public function tampilpengeluaranGroup($idpengeluaran) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
                	
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                	JOIN tblhdxpengeluaransparepart_detail e ON e.hdxpengeluaransparepart_id=a.hdxpengeluaransparepart_id
                	JOIN tblsparepart f ON f.sparepart_id=e.hdxpengeluaransparepart_jenis
                WHERE a.hdxpengeluaransparepart_id='$idpengeluaran'
		");
		$query->execute();
		return $query;
	}
				public function tampilpengeluaranCountGroup($idpengeluaran,$aa, $bb) {

                $query = $this->conn->prepare("select COUNT(*) as count from tblhdxpengeluaransparepart a
                	
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                	JOIN tblhdxpengeluaransparepart_detail e ON e.hdxpengeluaransparepart_id=a.hdxpengeluaransparepart_id
                WHERE a.hdxpengeluaransparepart_id='$idpengeluaran'
		");
		$query->execute();
		return $query;
	}

}
  
 ?>