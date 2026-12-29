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

	public function tampilData() {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select a.* from dataUser a");
		$query->execute();
		return $query;
	}
		public function idMax($id) {
		$view = $this->conn->prepare("SELECT count(id_pembayaran) as id_pembayaran FROM tblpembayaran WHERE idorder_mrkt='$id'
										");
		$view->execute();
		return $view;
	}
	public function tampilDataCustomer() {
		$sql = $this->conn->prepare("select * from tblcustomer a
		JOIN tblkota b ON b.kode_kota=a.kota
		JOIN tblorder_mrkt c ON c.id_customer=a.id_customer
		 ORDER BY nama_customer ASC");
		$sql->execute();
		return $sql;
	}
		public function tampilDataCustomerPiutang() {
		$sql = $this->conn->prepare("select * from tblcustomer
		
		 ORDER BY nama_customer ASC");
		$sql->execute();
		return $sql;
	}
				public function autoCompleteKolektor() { 
            $data = $this->conn->prepare("select * from tblkaryawan where id_job_title='12' or id_job_title='13' order by firstname ASC");
            $data->execute();
            
            return $data;
	}
			public function tampilDataPiutang($idcustomer) {
		$sql = $this->conn->prepare("select * from tblorder_mrkt a
		WHERE id_customer='$idcustomer'
		AND lunas='0'
		");
		$sql->execute();
		return $sql;
	}
				public function tampilDetailPiutang($idorder) {
		$sql = $this->conn->prepare("select * from tblorder_mrkt_item a
		JOIN tblbarang_jadi b ON b.id_barang=a.id_barang
		JOIN tblkemasan c ON c.id_kemasan=b.id_kemasan
		WHERE a.idorder_mrkt='$idorder' and a.id_barang <> 1 
		
		");
		$sql->execute();
		return $sql;
	}
					public function cekDetailPiutang($idorder) {
		$sql = $this->conn->prepare("select count(idorder_mrkt) as countDP from tblorder_mrkt_item a
		JOIN tblbarang_jadi b ON b.id_barang=a.id_barang
		JOIN tblkemasan c ON c.id_kemasan=b.id_kemasan
		WHERE a.idorder_mrkt='$idorder' and a.id_barang <> 1 AND c.kem == 'BOTOL'
		
		");
		$sql->execute();
		return $sql;
	}
public function tampilDataOrderBarang() {
		$sql = $this->conn->prepare("select * from tblbarang_jadi a
		
		JOIN tblkemasan b ON b.id_kemasan=a.id_kemasan
		WHERE (a.id_barang<>1) AND (a.id_satuan<>1) AND (a.id_kemasan<>1) AND (a.nama_barang<>'BROSUR')
		 ORDER BY nama_barang ASC");
		$sql->execute();
		return $sql;
	}
		public function tampilPenjualanJumBarang($idbarang, $a, $b) {
		
                $query = $this->conn->prepare("select sum(b.qty_order) as totqty_order, sum(b.price) as tot_hs, sum(b.harga_invoice) as totgrand   from tblorder_mrkt a
				join tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
Where a.reg<>'1' and b.id_barang='$idbarang' AND a.delivery_date BETWEEN '$a' AND '$b'");

		$query->execute();
		return $query;
	}

		public function tampilPenjualanCountBarang($idbarang, $a, $b) {
		
                $query = $this->conn->prepare("select count(a.id_item) as count  from tblorder_mrkt_item a
				JOIN tblorder_mrkt b ON b.idorder_mrkt=a.idorder_mrkt
				
Where b.reg<>'1' and a.id_barang='$idbarang' AND b.delivery_date BETWEEN '$a' AND '$b'");
		$query->execute();
		return $query;
	}
	public function tampilTargetMrkt($idkarywan, $a, $b) {
		
                $query = $this->conn->prepare("select * from tbltarget_markt WHERE id_marketing='$idkarywan' AND tgl_target BETWEEN '$a' AND '$b'");
		$query->execute();
		return $query;
	}
		public function jumTargetMrkt($idkarywan, $a, $b) {
	
                $query = $this->conn->prepare("select count(*) as record FROM tbltarget_markt WHERE id_marketing='$idkarywan' AND tgl_target BETWEEN '$a' AND '$b'");
		$query->execute();
		return $query;
	}
		public function tampilPenjualanBarang($idbarang, $a, $b) {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select *  from tblorder_mrkt_item a
				JOIN tblorder_mrkt b ON b.idorder_mrkt=a.idorder_mrkt
				JOIN tblcustomer c ON c.id_customer=b.id_customer
				JOIN tblbarang_jadi d on d.id_barang=a.id_barang
				JOIN tblkemasan e ON e.id_kemasan=d.id_kemasan
Where b.reg<>'1' and a.id_barang='$idbarang'   AND b.delivery_date BETWEEN '$a' AND '$b'");
		$query->execute();
		return $query;
	}
	public function tampilDetailPiutangCount($idorder) {
		$sql = $this->conn->prepare("select count(a.id_barang) as count from tblorder_mrkt_item a
		JOIN tblbarang_jadi b ON b.id_barang=a.id_barang
		WHERE a.idorder_mrkt='$idorder' and a.id_barang <> 1 
		
		");
		$sql->execute();
		return $sql;
	}
	public function tampilDetailPiutangCountKom($idorder) {
		$sql = $this->conn->prepare("select count(a.id_barang) as count from tblorder_mrkt_item a
		JOIN tblbarang_jadi b ON b.id_barang=a.id_barang
		WHERE a.idorder_mrkt='$idorder' and a.id_barang <> 1 
		
		");
		$sql->execute();
		return $sql;
	}
		public function tampilDetailPiutang1($idbarang,$idorder_mrkt) {
		$sql = $this->conn->prepare("select * from tblorder_mrkt_item 
		
		WHERE idorder_mrkt='$idorder_mrkt' and id_barang='$idbarang'
		
		");
		$sql->execute();
		return $sql;
	}
	
		public function tampilDataMarketing() {
		$sql = $this->conn->prepare("select * from tblkaryawan WHERE id_job_title='13' AND id_karyawan <> '15' AND id_karyawan <> '31' AND id_karyawan <> '60' 
		");

		$sql->execute();
		return $sql;
	}
			public function tampilDataMarketingKep() {
		$sql = $this->conn->prepare("select * from tblkaryawan WHERE id_job_title='13' AND id_karyawan = '60' 
		");

		$sql->execute();
		return $sql;
	}
		public function tampilIndMinDrum($a, $b) {
				$namabarang='MAXOIL RACING';
				$namabarang2='Grease';
				$namabarang3='F 3000';
				$namabarang4='Matrix';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE (d.kem='DRUM' ) AND (a.reg<>'1') AND (c.nama_barang NOT LIKE '%".$namabarang."%' OR c.nama_barang NOT LIKE '%".$namabarang2."%' OR c.nama_barang NOT LIKE '%".$namabarang3."%') AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
			public function tampilIndMinDus($a, $b) {
				$namabarang='MAXOIL RACING';
				$namabarang2='Grease';
				$namabarang3='F 3000';
				$namabarang4='Matrix';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE (d.kem='DUS' ) AND (a.reg<>'1') AND (c.nama_barang NOT LIKE '%".$namabarang."%' OR c.nama_barang NOT LIKE '%".$namabarang2."%' OR c.nama_barang NOT LIKE '%".$namabarang3."%' OR c.nama_barang NOT LIKE '%".$namabarang4."%') AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
				public function tampilIndMinTank($a, $b) {
				$namabarang='MAXOIL RACING';
				$namabarang2='Grease';
				$namabarang3='F 3000';
				$namabarang4='Matrix';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE (d.kem='TANK' ) AND (a.reg<>'1') AND (c.nama_barang NOT LIKE '%".$namabarang."%' OR c.nama_barang NOT LIKE '%".$namabarang2."%' OR c.nama_barang NOT LIKE '%".$namabarang3."%') AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
					public function tampilIndMinJer($a, $b) {
				$namabarang='MAXOIL RACING';
				$namabarang2='Grease';
				$namabarang3='F 3000';
				$namabarang4='Matrix';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE (d.kem='JERIGEN' ) AND (a.reg<>'1') AND (c.nama_barang NOT LIKE '%".$namabarang."%' OR c.nama_barang NOT LIKE '%".$namabarang2."%' OR c.nama_barang NOT LIKE '%".$namabarang3."%') AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
		public function tampilF3($a, $b) {
				$namabarang='F 3000';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE d.kem='DUS' AND a.reg <> '1' AND c.nama_barang LIKE '%".$namabarang."%' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
		public function tampilMat($a, $b) {
				$namabarang='matrix';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE d.kem='DUS' AND a.reg <> '1' AND c.nama_barang LIKE '%".$namabarang."%' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
			public function tampilMaxoilRacing($a, $b) {
				$namabarang='MAXOIL RACING';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE d.kem='DUS' AND a.reg <> '1' AND c.nama_barang LIKE '%".$namabarang."%' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
		public function tampilGrease($a, $b) {
				$namabarang='grease';
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE  a.reg <> '1' AND c.nama_barang LIKE '%".$namabarang."%' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
		public function tampilSum($idkarywan, $a, $b, $fil) {
			
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE a.id_marketing='$idkarywan' AND a.reg='$fil' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
			public function tampilSumAll($idkarywan, $a, $b, $fil) {
			
		$sql = $this->conn->prepare("select reg as reg from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE a.id_marketing='$idkarywan' AND a.reg='$fil' order by a.delivery_date DESC LIMIT 1
		");
		$sql->execute();
		return $sql;
	}
	public function tampilSumT($idkarywan, $a, $b, $fil) {
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE d.kem='TANK' AND a.id_marketing='$idkarywan' AND a.reg='$fil' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}
			public function tampilSumTarget($idkarywan, $a, $b, $fil) {
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE (d.kem='DRUM' OR d.kem='PAIL') AND a.id_marketing='$idkarywan' AND a.reg='$fil' AND c.target='1' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}

		public function tampilSumTTarget($idkarywan, $a, $b, $fil) {
		$sql = $this->conn->prepare("select SUM(qty_order) as qty_order,  SUM(harga_invoice) as harga_invoice from tblorder_mrkt a 
JOIN tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
JOIN tblbarang_jadi c ON c.id_barang=b.id_barang
JOIN tblkemasan d ON d.id_kemasan=c.id_kemasan
WHERE d.kem='TANK' AND a.id_marketing='$idkarywan' AND a.reg='$fil' AND c.target='1' AND a.delivery_date BETWEEN '$a' AND '$b'
		");
		$sql->execute();
		return $sql;
	}

		public function viewIdOrderMrkt() {
		$view = $this->conn->prepare("SELECT max(idorder_mrkt) as idorder_mrkt FROM tblorder_mrkt
										");
		$view->execute();
		return $view;
	}
			public function viewId($period) {
		$view = $this->conn->prepare("SELECT max(idorder_mrkt) as idorder_mrkt FROM tblorder_mrkt WHERE periode='$period'
										");
		$view->execute();
		return $view;
	}
			public function viewIdItemMrkt() {
		$view = $this->conn->prepare("SELECT max(id_item) as id_item FROM tblorder_mrkt_item
										");
		$view->execute();
		return $view;
	}
			public function tampilPembayaran($id) {
		$view = $this->conn->prepare("SELECT * FROM tblpembayaran a
		JOIN tblkaryawan b ON b.id_karyawan=a.kolektor WHERE idorder_mrkt='$id' order by a.kunjungan ASC
										");
		$view->execute();
		return $view;
	}
	public function tampilPembayaranLimitLunas($idorder) {
		$view = $this->conn->prepare("SELECT * FROM tblpembayaran a
		JOIN tblkaryawan b on b.id_karyawan=a.kolektor WHERE idorder_mrkt='$idorder' order by a.kunjungan DESC limit 1
										");
		$view->execute();
		return $view;
	}
				public function tampilPembayaranL($idorder) {
		$view = $this->conn->prepare("SELECT * FROM tblpembayaran WHERE idorder_mrkt='$idorder'
										");
		$view->execute();
		return $view;
	}
        public function cityName($id) {
            $sql = $this->conn->prepare("select a.nama_kota from tblkota a where kode_kota = ".$id);
            $sql->execute();
            
            foreach($sql as $k) {
                return $k['nama_kota'];
            }
        }
	public function autoCompleteKota() {
            $data = $this->conn->prepare("select kode_kota, nama_kota from tblkota order by nama_kota ASC");
            $data->execute();
            
            return $data;
	}
		public function autoCompleteRegional() {
            $data = $this->conn->prepare("select id_regional, nama_regional from tblregional order by nama_regional ASC");
            $data->execute();
            
            return $data;
	}
	public function autoComplete() {
            $data = $this->conn->prepare("select id_satuan, nama_satuan from tblsatuan order by nama_satuan ASC");
            $data->execute();
            
            return $data;
	}

		public function saveBayar($dataBayar) {
			$idorder=$dataBayar[':idorder'];
		$idbayar=$dataBayar[':idbayar'];
		$totalpiutang=$dataBayar[':totalpiutang'];
		$bayar=$dataBayar[':bayar'];
		$date=$dataBayar[':date'];
		$tglbayar=$dataBayar[':tglbayar'];
		$tglgiro=$dataBayar[':tglgiro'];
		$keterangan=$dataBayar[':keterangan'];
		$kolektor=$dataBayar[':kolektor'];
		$save = $this->conn->prepare("insert into tblpembayaran (idorder_mrkt, bayar, keterangan,  date_bayar, tgl_bayar, tgl_giro, kolektor, kunjungan) 
										values ( '$idorder', '$bayar', '$keterangan',  '$date', '$tglbayar', '$tglgiro', '$kolektor', '$idbayar');
		update tblorder_mrkt set 
		saldo_piutang = '$totalpiutang'
		where idorder_mrkt='$idorder';");
		$save->execute($dataBayar);
		return $this->conn->lastInsertId();
	}
			public function saveLunas($dataBayarL) {
		$idorder=$dataBayarL[':idorder'];
		$tglbayar=$dataBayarL[':tglbayar'];
		$tglgiro=$dataBayarL[':tglgiro'];
		$lunas=$dataBayarL[':lunas'];
		$save = $this->conn->prepare("update tblorder_mrkt set 
		lunas = '1',
		tgl_lunas='$tglbayar',
		tgl_giro='$tglgiro'
		where idorder_mrkt='$idorder';");
		$save->execute($dataBayarL);
		return $this->conn->lastInsertId();
	}


  	public function updateLunas($id) {
		$blok = $this->conn->prepare("update tblorder_mrkt set 
		lunas = '1'
		where idorder_mrkt='$id';");
		$blok->execute();
		
		$this->deleteFailed($id);
	}


		public function viewDataOrder($id, $ba) {
            $data = $this->conn->prepare("select * from 
			tblorder_mrkt_item a 
			JOIN tblorder_mrkt b ON b.idorder_mrkt=a.idorder_mrkt
			JOIN tblcustomer c ON c.id_customer=b.id_customer
			JOIN tblkaryawan d ON d.id_karyawan=b.id_marketing
			JOIN tblbarang_jadi e ON e.id_barang=a.id_barang
			 WHERE a.idorder_mrkt='$id' and a.id_barang='$ba'
			 ");
            $data->execute();
            
            return $data;
	}
	public function viewDataOrderP($id) {
            $data = $this->conn->prepare("select * from 
			tblorder_mrkt_item a 
			JOIN tblorder_mrkt b ON b.idorder_mrkt=a.idorder_mrkt
			JOIN tblcustomer c ON c.id_customer=b.id_customer
			JOIN tblbarang_jadi e ON e.id_barang=a.id_barang
			 WHERE a.idorder_mrkt='$id'
			 ");
            $data->execute();
            
            return $data;
	}
			public function viewDataOrderM($id) {
            $data = $this->conn->prepare("select * from tblkaryawan 
			
			 WHERE id_karyawan='$id' 
			 
			");
            $data->execute();
            
            return $data;
	}
			public function viewDataOrderDetail($id,$a, $b) {
            $data = $this->conn->prepare("select * from tblorder_mrkt a
			
			JOIN tblcustomer c ON c.id_customer=a.id_customer
			JOIN tblkaryawan d ON d.id_karyawan=a.id_marketing
			
			 WHERE a.id_marketing='$id' AND  a.delivery_date BETWEEN '$a' AND '$b'
			 order by a.delivery_date ASC
			");
            $data->execute();
            
            return $data;
	}
	public function viewDataOrderDetailKom($id,$a, $b) {
            $data = $this->conn->prepare("select * from tblorder_mrkt a
			
			JOIN tblcustomer c ON c.id_customer=a.id_customer
			JOIN tblkaryawan d ON d.id_karyawan=a.id_marketing
			
			 WHERE a.id_marketing='$id' AND lunas='1' and  IF(a.tgl_giro='0000-00-00',a.tgl_lunas BETWEEN '$a' AND '$b',a.tgl_giro BETWEEN '$a' AND '$b' ) 
			 order by a.delivery_date ASC
			");
            $data->execute();
            
            return $data;
	}
	
	
	
			public function tampilDataOrderBarangDUS() {
		$sql = $this->conn->prepare("select * from tblbarang_jadi a
		
		JOIN tblkemasan b ON b.id_kemasan=a.id_kemasan
		WHERE (a.id_barang<>1) AND (a.id_satuan<>1) AND (a.id_kemasan<>1) AND (a.nama_barang<>'BROSUR') AND (b.kem='DUS')
		 ORDER BY nama_barang ASC");
		$sql->execute();
		return $sql;
	}
			public function tampilPenjualanCountBarangAll($idbarang, $a, $b) {
		
                $query = $this->conn->prepare("select count(a.id_item) as count  from tblorder_mrkt_item a
				JOIN tblorder_mrkt b ON b.idorder_mrkt=a.idorder_mrkt
				
Where b.reg<>'1' AND a.id_barang='$idbarang' AND b.delivery_date BETWEEN '$a' AND '$b'");
		$query->execute();
		return $query;
	}
		public function tampilPenjualanBarangAll($idbarang, $a, $b) {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select *  from tblorder_mrkt_item a
				JOIN tblorder_mrkt b ON b.idorder_mrkt=a.idorder_mrkt
				JOIN tblcustomer c ON c.id_customer=b.id_customer
				JOIN tblbarang_jadi d on d.id_barang=a.id_barang
				JOIN tblkemasan e ON e.id_kemasan=d.id_kemasan
Where b.reg<>'1' AND  a.id_barang='$idbarang'   AND b.delivery_date BETWEEN '$a' AND '$b'");
		$query->execute();
		return $query;
	}
		public function tampilPenjualanJumBarangAll($idbarang, $a, $b) {
		
                $query = $this->conn->prepare("select sum(b.qty_order) as totqty_order, sum(b.price) as tot_hs, sum(b.harga_invoice) as totgrand   from tblorder_mrkt a
join tblorder_mrkt_item b ON b.idorder_mrkt=a.idorder_mrkt
Where a.reg<>'1' AND b.id_barang='$idbarang' AND a.delivery_date BETWEEN '$a' AND '$b'");

		$query->execute();
		return $query;
	}
		public function tampilDataOrderBarangDRUM() {
		$sql = $this->conn->prepare("select * from tblbarang_jadi a
		
		JOIN tblkemasan b ON b.id_kemasan=a.id_kemasan
		WHERE (a.id_barang<>1) AND (a.id_satuan<>1) AND (a.id_kemasan<>1) AND (a.nama_barang<>'BROSUR') AND (b.kem='DRUM')
		 ORDER BY nama_barang ASC");
		$sql->execute();
		return $sql;
	}
		public function tampilDataOrderBarangTANK() {
		$sql = $this->conn->prepare("select * from tblbarang_jadi a
		
		JOIN tblkemasan b ON b.id_kemasan=a.id_kemasan
		WHERE (a.id_barang<>1) AND (a.id_satuan<>1) AND (a.id_kemasan<>1) AND (a.nama_barang<>'BROSUR') AND (b.kem='TANK')
		 ORDER BY nama_barang ASC");
		$sql->execute();
		return $sql;
	}
				public function viewDataOrderDetailL($id,$a, $b) {
            $data = $this->conn->prepare("select * from tblorder_mrkt a
			
			JOIN tblcustomer c ON c.id_customer=a.id_customer
			JOIN tblkaryawan d ON d.id_karyawan=a.id_marketing
			
			 WHERE a.id_marketing='$id' AND  DATE_FORMAT(a.delivery_date,'%Y-%m-%d') BETWEEN '$a' AND '$b' AND a.lunas='1'
			 order by a.delivery_date ASC
			");
            $data->execute();
            
            return $data;
	}
		public function tampilDataOrderBarangJERI() {
		$sql = $this->conn->prepare("select * from tblbarang_jadi a
		
		JOIN tblkemasan b ON b.id_kemasan=a.id_kemasan
		WHERE (a.id_barang<>1) AND (a.id_satuan<>1) AND (a.id_kemasan<>1) AND (a.nama_barang<>'BROSUR') AND (b.kem='JERIGEN' OR b.kem='PAIL')
		 ORDER BY nama_barang ASC");
		$sql->execute();
		return $sql;
	}
	
public function delete($idbayar, $jadi, $idinv) {
		$delete = $this->conn->prepare("delete from tblpembayaran where id_pembayaran = '$idbayar' ; update tblorder_mrkt set 
		saldo_piutang = '$jadi'
		where idorder_mrkt='$idinv'; " );
	
		$delete->execute();
	}
	
	
	public function savePotongan($dataPotongan) {
		$idorder=$dataPotongan[':idorder'];
		$idbarang=$dataPotongan[':idbarang'];
		$potpurchase=$dataPotongan[':potpurchase'];
		$insentive=$dataPotongan[':insentive'];
		$pricelist=$dataPotongan[':pricelist'];
		$pot=$dataPotongan[':pot'];

		 $total =$dataPotongan[':total'];
		 $dpp=$dataPotongan[':dpp'];
		 $ppn=$dataPotongan[':ppn'];
		 $pot_per=$dataPotongan[':pot_per'];
		 $mu=$dataPotongan[':mu'];
		$edit = $this->conn->prepare("update tblorder_mrkt_item set 
		price_list='$pricelist',
		total='$total',
		dpp='$dpp',
		ppn='$ppn',
		pot='$pot',
		pot_per='$pot_per',
		pot_pur = '$potpurchase', 
		insentive='$insentive',
		mu='$mu'
		
		where id_barang = '$idbarang' AND idorder_mrkt='$idorder';
		
		");
		$edit->execute();
                return $edit;
	}

        public function randomCode()
        {
            $YEAR = date('Y');
            $MONTH = date('m');
            $NUMB_1 = rand(0, 9);
            $NUMB_2 = rand(0, 9);
            $NUMB_3 = rand(0, 9);
            $NUMB_4 = rand(0, 9);

            $CHAR_1 = ($NUMB_1 < 4) ? rand(1, 10) : $NUMB_1;
            $CHAR_2 = ($NUMB_2 <= 5) ? rand(1, 10) : $NUMB_2;
            $CHAR_3 = ($NUMB_3 <= 6) ? rand(1, 10) : $NUMB_3;
            $CHAR_4 = ($NUMB_1 > 3) ? rand(1, 10) : $NUMB_1;
            $CHAR_5 = ($NUMB_2 >= 7) ? rand(1, 10) : $NUMB_2;
            $CHAR_6 = ($NUMB_3 >= 8) ? rand(1, 10) : $NUMB_3;

            $TRAN = $MONTH.$YEAR .'.'. $CHAR_1 . $CHAR_2 . $CHAR_3 . '.' .
                    $CHAR_4 . $CHAR_5 . $CHAR_6 . $NUMB_4;

            return $TRAN;
        }

}





  
 ?>