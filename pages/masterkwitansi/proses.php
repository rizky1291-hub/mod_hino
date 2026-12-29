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
		$delete = $this->conn->prepare("delete from datamasterkwitansi_fix where idsitb = '$id'");
			$delete->execute();
	}
		public function tampilSitb($year) {
		$sql = $this->conn->prepare("select * from datamasterkwitansi_fix
		WHERE year(periodekerja_awal)='$year' group by idsitb
		");
		$sql->execute();
		return $sql;
	}
		public function tampilSitbtgl($aa,$bb) {
		$sql = $this->conn->prepare("select * from datamasterkwitansi_fix
		WHERE date(periodekerja_akhir) BETWEEN '$aa' AND '$bb'  group by idsitb
		");
		$sql->execute();
		return $sql;
	}
			public function tampilMasterKwitansiSitb($aa,$bb) {
		    	$month1=date('Y-m-01', strtotime($aa));
		$month2=date('Y-m-t', strtotime($bb));
		$sql = $this->conn->prepare("select idsitb as idsitb, no_sitb as no_sitb, periodekerja as periodekerja, SUM(pendapatankotor) as totalpendapatankotor, 
		SUM(grandtotalbbm) as totalbbm, SUM(bbmtunai) as totalbbmtunai, 
		SUM(pribadi) as totalpribadi, SUM(pendapatanbersih) as totalpendapatanbersih
		from datamasterkwitansi_fix
		WHERE date(periodekerja_awal) BETWEEN '$month1' AND '$month2' GROUP BY periodekerja
		");
		$sql->execute();
		return $sql;
	}
				public function countSitb($nositb) {

		$sql = $this->conn->prepare("select COUNT(no_sitb) as count
		from datamasterkwitansi_fix
		WHERE no_sitb='$nositb' Group by nopolisi
		");
		$sql->execute();
		return $sql;
	}


			public function tampilMasterKwitansiDetail($periode, $kendaraan) {

		$sql = $this->conn->prepare("select *
		from datamasterkwitansi_fix
		WHERE idsitb IN ($periode) AND kode_kendaraan='$kendaraan' 
		"); 
		$sql->execute();
		return $sql;
	}

				public function tampilMasterKwitansiDetailPilihan($aa, $bb, $kendaraan) {
		    	$month1=date('Y-m-d', strtotime($aa));
		$month2=date('Y-m-d', strtotime($bb));
		$sql = $this->conn->prepare("select periodekerja, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE date(periodekerja_akhir) BETWEEN '$month1' AND '$month2' AND kode_kendaraan='$kendaraan' group by periodekerja, nopolisi 
		");
		$sql->execute();
		return $sql;
	}
				public function tampilMasterKwitansiDetail2($periode) {


		$sql = $this->conn->prepare("select periodekerja,periodekerja_awal,periodekerja_akhir, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE idsitb IN ($periode) group by periodekerja, nopolisi 
		");
		$sql->execute();
		return $sql;
	}
					public function tampilMasterKwitansiDetailK($periode) {


		$sql = $this->conn->prepare("select *
		from datamasterkwitansi_fix
		WHERE idsitb IN ($periode)
		");
		$sql->execute();
		return $sql;
	}
					public function tampilMasterKwitansiDetail2semua($aa, $bb) {

		$sql = $this->conn->prepare("select periodekerja, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE date(periodekerja_awal) BETWEEN '$aa' AND '$bb' group by periodekerja, nopolisi 
		");
		$sql->execute();
		return $sql;
	}
					public function tampilSitbDetail($aa, $bb) {

		$sql = $this->conn->prepare("select no_sitb, periodekerja, pksasal, tujuan, namatongkang, namasopir, nopolisi, SUM(ritase) as jumlahritase, SUM(timbangannetto) as timbangannetto, hargasatuan, 
	SUM(pendapatankotor) as pendapatankotor,	SUM(pks) as totalbbm, SUM(grandtotalbbm) as grandtotalbbm, SUM(bbmtunai) as bbmtunai, SUM(pribadi) as pribadi, SUM(pendapatanbersih) as pendapatanbersih
		from datamasterkwitansi_fix
		WHERE  date(periodekerja_awal) BETWEEN '$aa' AND '$bb' group by periodekerja, nopolisi ORDER by no_sitb
		");
		$sql->execute();
		return $sql;
	}
	public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
		public function cekPeriodekerja($periode) {
		$sql = $this->conn->prepare("select * from datamasterkwitansi_fix WHERE periodekerja='$periode' GROUP BY periodekerja");
		$sql->execute();
		return $sql;
	}
				public function tampilSopirGaji($aa,$bb, $namasopir) {
		$sql = $this->conn->prepare(" 
		select SUM(if(timbangannetto<10,(pendapatankotor*0.30)-(pribadi),0))  as total, SUM(if(timbangannetto>10,(hargasatuan*1000)-(pribadi),0))  as totaldua  from datamasterkwitansi_fix
		where namasopir='$namasopir' AND date(tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}

	
					public function tampilSparepart($aa,$bb, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_grandtotal) as sparepart   from tblpengeluaransparepart 
		
		where id_kendaraan='$kendaraan' AND date(pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
						public function tampilSparepart11($periode, $kendaraan) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_total) as sparepart   from tblpengeluaransparepart a
		JOIN tblkendaraan b ON b.id_kendaraan=a.id_kendaraan
		where b.nama_kendaraan='$kendaraan' AND a.idsitb_sparepart IN ($periode)
	");
		$sql->execute();
		return $sql;
	}
							public function tampilSparepart2($aa,$bb) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_grandtotal) as sparepart   from tblpengeluaransparepart a
		
		where date(pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
	");
		$sql->execute();
		return $sql;
	}
						public function tampilSparepart22($periode) {
		$sql = $this->conn->prepare(" 
		select SUM(pengeluaransparepart_total) as sparepart   from tblpengeluaransparepart a
		JOIN tblkendaraan b ON b.id_kendaraan=a.id_kendaraan
		where a.idsitb_sparepart IN ($periode)
	");
		$sql->execute();
		return $sql;
	}


}
  
 ?>