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
	
	
		public function dataKamar() {

                $query = $this->conn->prepare("select * from tblkamar a
		INNER JOIN tbltipekamar b ON b.tipekamar_id=a.kamar_tipekamar
		order by a.kamar_nama ASC
		");
		$query->execute();
		return $query;
	}
	public function saveTipekamar($dataTipekamar) {
		$save = $this->conn->prepare("insert into tbltipekamar (tipekamar_nama, tipekamar_harga, tipekamar_kapasitas, tipekamar_keterangan) 
										values (:tipekamar_nama, :tipekamar_harga, :tipekamar_kapasitas, :tipekamar_keterangan) ");
		$save->execute($dataTipekamar);
		return $this->conn->lastInsertId();
	}
		public function updateTipekamar($dataTipekamar) {
			$tipekamar_id=$dataTipekamar[':tipekamar_id'];
			$tipekamar_nama=$dataTipekamar[':tipekamar_nama'];
			$tipekamar_harga=$dataTipekamar[':tipekamar_harga'];
			$tipekamar_kapasitas=$dataTipekamar[':tipekamar_kapasitas'];
			$tipekamar_keterangan=$dataTipekamar[':tipekamar_keterangan'];
		$save = $this->conn->prepare("update tbltipekamar set tipekamar_nama='$tipekamar_nama' ,
		tipekamar_harga='$tipekamar_harga',
		tipekamar_kapasitas='$tipekamar_kapasitas',
		tipekamar_keterangan='$tipekamar_keterangan'
		
		WHERE tipekamar_id='$tipekamar_id' 
		
		
		");
		$save->execute($dataTipekamar);
		return $this->conn->lastInsertId();
	}
			public function updateKamar($dataKamar) {
			$kamar_id=$dataKamar[':kamar_id'];
			$kamar_nama=$dataKamar[':kamar_nama'];
			$kamar_tipekamar=$dataKamar[':kamar_tipekamar'];
			$kamar_keterangan=$dataKamar[':kamar_keterangan'];
		$save = $this->conn->prepare("update tblkamar set kamar_nama='$kamar_nama' ,
		kamar_tipekamar='$kamar_tipekamar',
		kamar_keterangan='$kamar_keterangan'
		
		WHERE kamar_id='$kamar_id' 
		
		
		");
		$save->execute($dataKamar);
		return $this->conn->lastInsertId();
	}
		public function saveKamar($dataKamar) {
		$save = $this->conn->prepare("insert into tblkamar (kamar_nama, kamar_tipekamar, kamar_keterangan) 
										values (:kamar_nama, :kamar_tipekamar, :kamar_keterangan) ");
		$save->execute($dataKamar);
		return $this->conn->lastInsertId();
	}

  public function deleteTipeKamar($id) {
		$delete = $this->conn->prepare("delete from tbltipekamar where tipekamar_id = '$id'");
		$delete->execute();
		
		$this->deleteFailed($id);
	}      

public function deleteKamar($id) {
		$delete = $this->conn->prepare("delete from tblkamar where kamar_id = '$id'");
		$delete->execute();
		
		$this->deleteFailed($id);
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