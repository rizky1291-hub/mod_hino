<?php


class proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
				public function viewIdSp() {
		$view = $this->conn->prepare("SELECT max(hdxpengeluaransparepart_id) as hdxpengeluaransparepart_id FROM tblhdxpengeluaransparepart
										");
		$view->execute();
		return $view;
	}
	public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblhdxkendaraan order by hdxnama_kendaraan ASC");
            $data->execute();
            
            return $data;
	}
		public function tampilSParepart() {
                $query = $this->conn->prepare("select * from tblsparepart order by namasparepart ASC");
		$query->execute();
		return $query;
	}
		public function tampilToko() {
                $query = $this->conn->prepare("select * from tbltokosparepart");
		$query->execute();
		return $query;
	}
		public function dataPengeluaransparepart($aa, $bb) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
                	
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                WHERE date(a.hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb' order by a.hdxpengeluaransparepart_tanggal ASC
		");
		$query->execute();
		return $query;
	}
		public function tampilKendaraan($kendaraan) {
            $data = $this->conn->prepare("select * from tblhdxkendaraan WHERE id_hdxkendaraan='$kendaraan'");
            $data->execute();
            
            return $data;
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
			public function dataPengeluaransparepart2($aa, $bb, $kendaraan) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
                
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                WHERE date(a.hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb' AND a.id_hdxkendaraan='$kendaraan'
		");
		$query->execute();
		return $query;
	}
			public function dataPengeluaransparepartDetail($id) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
                
                
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.hdxpengeluaransparepart_toko
                WHERE a.hdxpengeluaransparepart_id='$id' 
		");
		$query->execute();
		return $query;
	}
				public function dataPengeluaransparepartItem($id) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart_detail a
                	JOIN tblsparepart c ON c.sparepart_id=a.hdxpengeluaransparepart_jenis
                WHERE a.hdxpengeluaransparepart_id='$id' 
		");
		$query->execute();
		return $query;
	}
					public function tampileditItem($id, $iditem) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart_detail a
                	JOIN tblsparepart c ON c.sparepart_id=a.hdxpengeluaransparepart_jenis
                WHERE a.hdxpengeluaransparepart_id='$id' AND a.idhdxpengeluaransparepart_detail='$iditem'
		");
		$query->execute();
		return $query;
	}
				public function saveTambah($dataTambah) {
			$id = $dataTambah[':id'];
			$idsparepart = $dataTambah[':idsparepart'];
			$harga = $dataTambah[':harga'];
			$jumlah = $dataTambah[':jumlah'];
				$diskon = $dataTambah[':diskon'];
				$total=$harga*$jumlah;
				$totaldiskon=($diskon/100)*$total;
			    $grandtotal=$total-$totaldiskon;
		$save = $this->conn->prepare("insert into tblhdxpengeluaransparepart_detail (hdxpengeluaransparepart_id,hdxpengeluaransparepart_jenis, hdxpengeluaransparepart_harga, hdxpengeluaransparepart_diskon, hdxpengeluaransparepart_qty, hdxpengeluaransparepart_total) 
										values ('$id', '$idsparepart','$harga','$diskon', '$jumlah', '$grandtotal');");
		$save->execute();
	}
				public function detailSitb($idsitb) {

                $query = $this->conn->prepare("select * from hdx_datamasterkwitansi_fix
                WHERE hdxidsitb='$idsitb' GROUP BY hdxidsitb
		");
		$query->execute();
		return $query;
	}
		
	
	public function savePengeluaransparepart($dataPengeluaran) {
	                $id=$dataPengeluaran[':id'];
	            	$kendaraan=$dataPengeluaran[':kendaraan'];
			$platno=$dataPengeluaran[':platno'];
					$idtoko=$dataPengeluaran[':idtoko'];
					$idsitb=$dataPengeluaran[':idsitb'];
					$keterangan=$dataPengeluaran[':keterangan'];
					$tanggal=$dataPengeluaran[':tanggal'];
					$filename=$dataPengeluaran[':filename'];
					$url=$dataPengeluaran[':url'];
		
		$save = $this->conn->prepare("insert into tblhdxpengeluaransparepart (hdxpengeluaransparepart_id, kode_hdxkendaraan,id_hdxkendaraan,idsitb_hdxsparepart, hdxpengeluaransparepart_toko ,
		hdxpengeluaransparepart_keterangan, 
	hdxpengeluaransparepart_tanggal, hdxpengeluaransparepart_filename, hdxpengeluaransparepart_url,  hdxpengeluaransparepart_grandtotal) 
										values ('$id','$kendaraan','$platno','$idsitb', '$idtoko','$keterangan', '$tanggal', '$filename', '$url','0') ");
		$save->execute();
		
	}
	
		public function updatePengeluaransparepart($dataPengeluaran) {
	            	$kendaraan=$dataPengeluaran[':kendaraan'];
	            	$num=$dataPengeluaran[':num'];
					$idsparepart=$dataPengeluaran[':idsparepart'];
					$idtoko=$dataPengeluaran[':idtoko'];
					$idsitb=$dataPengeluaran[':idsitb'];
					$keterangan=$dataPengeluaran[':keterangan'];
					$qty=$dataPengeluaran[':qty'];
					$harga=$dataPengeluaran[':harga']; 
					$total=$qty*$harga;
					$tanggal=$dataPengeluaran[':tanggal'];
					$filename=$dataPengeluaran[':filename'];
					$url=$dataPengeluaran[':url'];
		
		$save = $this->conn->prepare("UPDATE tblhdxpengeluaransparepart SET id_hdxkendaraan='$kendaraan',idsitb_hdxsparepart='$idsitb', hdxpengeluaransparepart_toko='$idtoko' ,pengeluaransparepart_keterangan='$keterangan', pengeluaransparepart_qty='$qty',
		pengeluaransparepart_harga='$harga',pengeluaransparepart_total='$total', pengeluaransparepart_tanggal='$tanggal'  
				WHERE pengeluaransparepart_id='$num'			 ");
		$save->execute();
		
	}
	
	
		public function saveUpdateItem($dataUpdate) {
			$id = $dataUpdate[':id'];
			$iditem = $dataUpdate[':iditem'];
			$idsparepart = $dataUpdate[':idsparepart'];
			$harga = $dataUpdate[':harga'];
			$jumlah = $dataUpdate[':jumlah'];
				$diskon = $dataUpdate[':diskon'];
				$total=$harga*$jumlah;
				$totaldiskon=($diskon/100)*$total;
			    $grandtotal=$total-$totaldiskon;
		$save = $this->conn->prepare("	UPDATE tblhdxpengeluaransparepart_detail SET hdxpengeluaransparepart_jenis='$idsparepart', hdxpengeluaransparepart_harga='$harga', hdxpengeluaransparepart_diskon='$diskon',hdxpengeluaransparepart_qty='$jumlah',hdxpengeluaransparepart_total='$grandtotal'
			WHERE idhdxpengeluaransparepart_detail='$iditem' ");
		$save->execute();
		
	}
	
	
			public function saveSimpan($Simpan) {
	            	$id=$Simpan[':id'];
					$grandtotal=$Simpan[':grandtotal'];
		
		$save = $this->conn->prepare("UPDATE tblhdxpengeluaransparepart SET hdxpengeluaransparepart_grandtotal='$grandtotal' 
				WHERE hdxpengeluaransparepart_id='$id'			 ");
		$save->execute();
		
	}

  public function deletePengeluaransparepart($id) {
		$delete = $this->conn->prepare("delete from tblhdxpengeluaransparepart where hdxpengeluaransparepart_id = '$id';
		delete from tblhdxpengeluaransparepart_detail where hdxpengeluaransparepart_id = '$id';
		
		");
		$delete->execute();

	}   
	 public function deleteItem($id) {
		$delete = $this->conn->prepare("delete from tblhdxpengeluaransparepart_detail where idhdxpengeluaransparepart_detail = '$id'");
		$delete->execute();

	}   
	public function tampilMasterKwitansiSitb() {

		$sql = $this->conn->prepare("select hdxidsitb as idsitb, hdxno_sitb as no_sitb, hdxperiodekerja as periodekerja
		from hdx_datamasterkwitansi_fix
		 GROUP BY hdxperiodekerja
		");
		$sql->execute();
		return $sql;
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