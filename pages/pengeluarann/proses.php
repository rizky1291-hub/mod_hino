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

	public function dataTipekamar() {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tbltipekamar");
		$query->execute();
		return $query;
	}
				public function viewIdpengeluaranHotel() {
		$view = $this->conn->prepare("SELECT max(pengeluaranhotel_id) as pengeluaranhotel_id FROM tblpengeluaranhotel
										");
		$view->execute();
		return $view;
	}
					public function viewIdpengeluaranResto() {
		$view = $this->conn->prepare("SELECT max(pengeluaranresto_id) as pengeluaranresto_id FROM tblpengeluaranresto
										");
		$view->execute();
		return $view;
	}
						public function viewIdpengeluaranLaundry() {
		$view = $this->conn->prepare("SELECT max(pengeluaranlaundry_id) as pengeluaranlaundry_id FROM tblpengeluaranlaundry
										");
		$view->execute();
		return $view;
	}
	
		public function dataPengeluaranhotel($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranhotel WHERE date(pengeluaranhotel_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
			public function dataPengeluaranresto($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranresto WHERE date(pengeluaranresto_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
				public function dataPengeluaranlaundry($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaranlaundry WHERE date(pengeluaranlaundry_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
	public function savePengeluaranhotel($dataPengeluaran) {
					$id=$dataPengeluaran[':id'];
					$pengeluaran=$dataPengeluaran[':pengeluaran'];
					$keterangan=$dataPengeluaran[':keterangan'];
					$qty=$dataPengeluaran[':qty'];
					$harga=$dataPengeluaran[':harga']; 
					$tanggal=$dataPengeluaran[':tanggal'];
					$filename=$dataPengeluaran[':filename'];
					$url=$dataPengeluaran[':url'];
		
		$save = $this->conn->prepare("insert into tblpengeluaranhotel (pengeluaranhotel_id,pengeluaranhotel_jenis, pengeluaranhotel_keterangan, pengeluaranhotel_qty, pengeluaranhotel_harga, pengeluaranhotel_tanggal, pengeluaranhotel_filename, pengeluaranhotel_url ) 
										values ('$id','$pengeluaran', '$keterangan', '$qty', '$harga', '$tanggal', '$filename', '$url') ");
		$save->execute();
		
	}
		public function savePengeluaranresto($dataPengeluaran) {
					$id=$dataPengeluaran[':id'];
					$pengeluaran=$dataPengeluaran[':pengeluaran'];
					$keterangan=$dataPengeluaran[':keterangan'];
					$qty=$dataPengeluaran[':qty'];
					$harga=$dataPengeluaran[':harga']; 
					$tanggal=$dataPengeluaran[':tanggal'];
					$filename=$dataPengeluaran[':filename'];
					$url=$dataPengeluaran[':url'];
		$save = $this->conn->prepare("insert into tblpengeluaranresto(pengeluaranresto_id, pengeluaranresto_jenis, pengeluaranresto_keterangan, pengeluaranresto_qty, pengeluaranresto_harga, pengeluaranresto_tanggal, pengeluaranresto_filename, pengeluaranresto_url ) 
										values ('$id','$pengeluaran', '$keterangan', '$qty', '$harga', '$tanggal', '$filename', '$url') ");
		$save->execute();
	
	}
			public function savePengeluaranlaundry($dataPengeluaran) {
					$id=$dataPengeluaran[':id'];
					$pengeluaran=$dataPengeluaran[':pengeluaran'];
					$keterangan=$dataPengeluaran[':keterangan'];
					$qty=$dataPengeluaran[':qty'];
					$harga=$dataPengeluaran[':harga']; 
					$tanggal=$dataPengeluaran[':tanggal'];
					$filename=$dataPengeluaran[':filename'];
					$url=$dataPengeluaran[':url'];
		$save = $this->conn->prepare("insert into tblpengeluaranlaundry(pengeluaranlaundry_id, pengeluaranlaundry_jenis, pengeluaranlaundry_keterangan, pengeluaranlaundry_qty, pengeluaranlaundry_harga, pengeluaranlaundry_tanggal, pengeluaranlaundry_filename, pengeluaranlaundry_url ) 
										values ('$id','$pengeluaran', '$keterangan', '$qty', '$harga', '$tanggal', '$filename', '$url') ");
		$save->execute();
		
	}
	
  public function deletePengeluaranhotel($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaranhotel where pengeluaranhotel_id = '$id'");
		$delete->execute();
		
		$this->deleteFailed();
	}   
	  public function deletePengeluaranresto($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaranresto where pengeluaranresto_id = '$id'");
		$delete->execute();
		
		$this->deleteFailed();
	}   
		  public function deletePengeluaranlaundry($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaranlaundry where pengeluaranlaundry_id = '$id'");
		$delete->execute();
		
		$this->deleteFailed();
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