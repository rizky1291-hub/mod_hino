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
				public function viewIdSp() {
		$view = $this->conn->prepare("SELECT max(pengeluaransparepart_id) as pengeluaransparepart_id FROM tblpengeluaransparepart
										");
		$view->execute();
		return $view;
	}
	public function dataKendaraan() {
            $data = $this->conn->prepare("select * from tblkendaraan order by nama_kendaraan ASC");
            $data->execute();
            
            return $data;
	}
	public function tampilKendaraan($kendaraan) {
            $data = $this->conn->prepare("select * from tblkendaraan WHERE id_kendaraan='$kendaraan'");
            $data->execute();
            
            return $data;
	}
		public function tampilSParepart() {
                $query = $this->conn->prepare("select * from tblsparepart");
		$query->execute();
		return $query;
	}
		public function tampilToko() {
                $query = $this->conn->prepare("select * from tbltokosparepart");
		$query->execute();
		return $query;
	}
		public function dataPengeluaransparepart($aa, $bb) {

                $query = $this->conn->prepare("
                
                select * from tblpengeluaransparepart a
                	
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.pengeluaransparepart_toko
                WHERE date(a.pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
			public function dataPengeluaransparepart2($aa, $bb, $kendaraan) {

                $query = $this->conn->prepare("select * from tblpengeluaransparepart a
                
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.pengeluaransparepart_toko
                WHERE date(a.pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb' AND a.kode_kendaraan='$kendaraan'
		");
		$query->execute();
		return $query;
	}
			public function dataPengeluaransparepartDetail($id) {

                $query = $this->conn->prepare("select * from tblpengeluaransparepart a
                
                
                	JOIN tbltokosparepart d ON d.tokosparepart_id=a.pengeluaransparepart_toko
                WHERE a.pengeluaransparepart_id='$id'
		");
		$query->execute();
		return $query;
	}
	
					public function dataPengeluaransparepartItem($id) {

                $query = $this->conn->prepare("select * from tblpengeluaransparepart_detail a
                	JOIN tblsparepart c ON c.sparepart_id=a.pengeluaransparepart_jenis
                WHERE a.pengeluaransparepart_id='$id' 
		");
		$query->execute();
		return $query;
	}
				public function detailSitb($idsitb) {

                $query = $this->conn->prepare("select * from datamasterkwitansi_fix
                WHERE idsitb='$idsitb' GROUP BY idsitb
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
		
		$save = $this->conn->prepare("insert into tblpengeluaransparepart (pengeluaransparepart_id,kode_kendaraan,id_kendaraan,idsitb_sparepart, pengeluaransparepart_toko ,
		pengeluaransparepart_keterangan, 
	pengeluaransparepart_tanggal, pengeluaransparepart_filename, pengeluaransparepart_url,  pengeluaransparepart_grandtotal ) 
										values ('$id','$platno','$kendaraan','$idsitb', '$idtoko','$keterangan', '$tanggal', '$filename', '$url', '0') ");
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
		
		$save = $this->conn->prepare("UPDATE tblpengeluaransparepart SET id_kendaraan='$kendaraan',idsitb_sparepart='$idsitb', pengeluaransparepart_toko='$idtoko' ,pengeluaransparepart_keterangan='$keterangan',
		] pengeluaransparepart_tanggal='$tanggal'  
				WHERE pengeluaransparepart_id='$num'			 ");
		$save->execute();
	
	}
		 public function deleteItem($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaransparepart_detail where idpengeluaransparepart_detail = '$id'");
		$delete->execute();

	} 
				public function saveSimpan($Simpan) {
	            	$id=$Simpan[':id'];
					$grandtotal=$Simpan[':grandtotal'];
		
		$save = $this->conn->prepare("UPDATE tblpengeluaransparepart SET pengeluaransparepart_grandtotal='$grandtotal' 
				WHERE pengeluaransparepart_id='$id'			 ");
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
		$save = $this->conn->prepare("UPDATE tblpengeluaransparepart_detail SET pengeluaransparepart_jenis='$idsparepart', pengeluaransparepart_qty='$harga', pengeluaransparepart_harga='$jumlah', pengeluaransparepart_diskon='$diskon',pengeluaransparepart_total='$grandtotal'
			WHERE idpengeluaransparepart_detail='$iditem' ");
		$save->execute();
		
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
			
		$save = $this->conn->prepare("insert into tblpengeluaransparepart_detail (pengeluaransparepart_id,pengeluaransparepart_jenis, pengeluaransparepart_qty, pengeluaransparepart_harga,pengeluaransparepart_diskon, pengeluaransparepart_total) 
										values ('$id', '$idsparepart','$harga', '$jumlah','$diskon',  '$grandtotal');");
		$save->execute();
	}
						public function tampileditItem($id, $iditem) {

                $query = $this->conn->prepare("select * from tblpengeluaransparepart_detail a
                	JOIN tblsparepart c ON c.sparepart_id=a.pengeluaransparepart_jenis
                WHERE a.pengeluaransparepart_id='$id' AND a.idpengeluaransparepart_detail='$iditem'
		");
		$query->execute();
		return $query;
	}
  public function deletePengeluaransparepart($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaransparepart where pengeluaransparepart_id = '$id';
		delete from tblpengeluaransparepart_detail where pengeluaransparepart_id = '$id';");
		$delete->execute();

	}   
	public function tampilMasterKwitansiSitb() {

		$sql = $this->conn->prepare("select idsitb as idsitb, no_sitb as no_sitb, periodekerja as periodekerja
		from datamasterkwitansi_fix
		 GROUP BY periodekerja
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