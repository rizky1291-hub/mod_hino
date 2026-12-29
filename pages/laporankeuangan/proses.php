<?php


class proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
	public function dataTransaksiTerahir($tgl2, $tgl3) {

                $query = $this->conn->prepare("select * from tblpengeluaran_operasional WHERE date(tglpengeluaran_operasional) BETWEEN '$tgl3' AND '$tgl2' order by tglpengeluaran_operasional
		");
		$query->execute();
		return $query;
	}
		public function dataTransaksiOperasional($aa,$bb) {

                $query = $this->conn->prepare("select * from tblpengeluaran_operasional WHERE date(tglpengeluaran_operasional) BETWEEN '$aa' AND '$bb'
                order by tglpengeluaran_operasional ASC
		");
		$query->execute();
		return $query;
	}
			public function dataTransaksiLapangan() {

                $query = $this->conn->prepare("select * from tblpengeluaran_opelapa
                order by tgl_terimadana ASC
		");
		$query->execute();
		return $query;
	}
		public function tampilDanaTopup() {
                $query = $this->conn->prepare("select * from tbldanatopup  order by tanggal_topup DESC");
		$query->execute();
		return $query;
	}

	public function danaoperasional() {
            $data = $this->conn->prepare("select * from tbldanaoperasional WHERE id_danaoperasional='1'");
            $data->execute();
            
            return $data;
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