<?php


class proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
	

	
	
				public function viewIdOpe() {
		$view = $this->conn->prepare("SELECT max(idpengeluaran_operasional ) as idpengeluaran_operasional  FROM tblpengeluaran_operasional
										");
		$view->execute();
		return $view;
	}
	public function danaoperasional() {
            $data = $this->conn->prepare("select * from tbldanaoperasional WHERE id_danaoperasional='1'");
            $data->execute();
            
            return $data;
	}
		public function danaselisihlapangan() {
            $data = $this->conn->prepare("select * from tbldanalapangan WHERE iddanalapangan='1'");
            $data->execute();
            
            return $data;
	}
		public function dataOperasionalItem($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_operasionaldetail WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
			public function dataOperasionalItemLapangan($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_operasionallapangan WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
	
		public function transaksioperasionaledit($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_operasional WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
		public function pilihoperasional($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_operasional WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
		public function tampilDanaTopup() {
                $query = $this->conn->prepare("select * from tblpengeluaran_operasional WHERE keluarmasuk='1' order by tglpengeluaran_operasional DESC");
		$query->execute();
		return $query;
	}
			public function tampilDanaTopupEd($idtopup) {
                $query = $this->conn->prepare("select * from tblpengeluaran_operasional  where idpengeluaran_operasional='$idtopup'");
		$query->execute();
		return $query;
	}
			public function tampilSopir() {
                $query = $this->conn->prepare("select * from tblsopir");
		$query->execute();
		return $query;
	}
				public function tampilHDXSopir() {
                $query = $this->conn->prepare("select * from tblhdxsopir");
		$query->execute();
		return $query;
	}
		public function tampilToko() {
                $query = $this->conn->prepare("select * from tbltokosparepart");
		$query->execute();
		return $query;
	}
		public function dataTransaksiOperasional($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaran_operasional
                WHERE date(tglpengeluaran_operasional) BETWEEN '$aa' AND '$bb' AND keluarmasuk='0' order by tglpengeluaran_operasional ASC
		");
		$query->execute();
		return $query;
	}		public function dataTransaksiOperasionaluncomplete() {

                $query = $this->conn->prepare("select * from tblpengeluaran_operasional
                WHERE statuspengeluaran_operasional='0' order by tglpengeluaran_operasional ASC
		");
		$query->execute();
		return $query;
	}
			public function dataTransaksiOperasionalcomplete() {

                $query = $this->conn->prepare("select * from tblpengeluaran_operasional
                WHERE statuspengeluaran_operasional='1'  order by tglpengeluaran_operasional ASC LIMIT 5
		");
		$query->execute();
		return $query;
	}

				public function updateTopup($topup) {
			$tanggal = $topup[':tanggal'];
			$update = $topup[':update'];
			$aktual = $topup[':aktual'];
			$nominal = $topup[':nominal'];
	
		$save = $this->conn->prepare("UPDATE tbldanaoperasional SET nominal_danaoperasional='$update' where id_danaoperasional='1'");
		$save->execute();
	}

	public function saveTopup($topup) {
	            	$tanggal = $topup[':tanggal'];
			$update = $topup[':update'];
			$aktual = $topup[':aktual'];
			$nominal = $topup[':nominal'];
			$keterangan = $topup[':keterangan'];
		
		$save = $this->conn->prepare("insert into tblpengeluaran_operasional (biaya_untuk, nama_operasional,tglpengeluaran_operasional, nominalmasuk_operasional,statuspengeluaran_operasional,keluarmasuk) 
										values ('TOPUP', '$keterangan', '$tanggal','$nominal','1','1') ");
		$save->execute();
		
	}
		public function editTopup($topup) {
		    $id = $topup[':id'];
	         $tanggal = $topup[':tanggal'];
			$update = $topup[':update'];
			$aktual = $topup[':aktual'];
			$nominal = $topup[':nominal'];
			$keterangan = $topup[':keterangan'];
		$save = $this->conn->prepare("UPDATE tblpengeluaran_operasional SET nama_operasional='$keterangan', tglpengeluaran_operasional='$tanggal', nominalmasuk_operasional='$nominal' where idpengeluaran_operasional='$id' ");
		$save->execute();
		
	}
	
		public function saveOperasional($dataOperasional) {
	            	$id=$dataOperasional[':id'];
	            	$biaya=$dataOperasional[':biaya'];
	            	$nama=$dataOperasional[':nama'];
	            	$namapenerima=$dataOperasional[':namapenerima'];
					$peruntukan=$dataOperasional[':peruntukan'];
					$tanggal=$dataOperasional[':tanggal'];
					$nominal=$dataOperasional[':nominal'];
					$dana=$dataOperasional[':dana'];
					$update=$dana-$nominal;
					$keterangan=$dataOperasional[':keterangan'];
		$save = $this->conn->prepare("insert into tblpengeluaran_operasional (idpengeluaran_operasional, biaya_untuk, nama_operasional,nama_penerima,tglpengeluaran_operasional,peruntukanpengeluaran_operasional,nominalpengeluaran_operasional,
		keteranganpengeluaran_operasional)
		values ('$id',  '$biaya', '$nama', '$namapenerima','$tanggal','$peruntukan',  '$nominal','$keterangan'); 
		
	UPDATE tbldanaoperasional SET nominal_danaoperasional='$update' where id_danaoperasional='1'
		
		");
		$save->execute();
		
	}
					public function updateOperasional($dataOperasional) {
			$id=$dataOperasional[':id'];
				$biaya=$dataOperasional[':biaya'];
	            	$nama=$dataOperasional[':nama'];
	            	$namapenerima=$dataOperasional[':namapenerima'];
					$peruntukan=$dataOperasional[':peruntukan'];
					$tanggal=$dataOperasional[':tanggal'];
					$nominal=$dataOperasional[':nominal'];
					$dana=$dataOperasional[':dana'];
					$update=$dana-$nominal;
					$keterangan=$dataOperasional[':keterangan'];
	
		$save = $this->conn->prepare("UPDATE tblpengeluaran_operasional SET  biaya_untuk='$biaya', nama_operasional='$nama', nama_penerima='$namapenerima', tglpengeluaran_operasional='$tanggal', 
		peruntukanpengeluaran_operasional='$peruntukan', keteranganpengeluaran_operasional='$keterangan'
		where idpengeluaran_operasional ='$id'");
		$save->execute();
	}
			public function saveSimpan($Simpan) {
	            	$id=$Simpan[':id'];
					$grandtotal=$Simpan[':grandtotal'];
					$aktual=$Simpan[':aktual'];
					$today=$Simpan[':today'];
		
		$save = $this->conn->prepare("UPDATE tblpengeluaran_operasional SET  tglaktualpengeluaran_operasional='$today', nominalpengeluaran_operasional_aktual='$grandtotal' , statuspengeluaran_operasional='1'
				WHERE idpengeluaran_operasional='$id'	;
				");
		$save->execute();
		
	}

	
		public function updateOperasionalDel($update) {
	          
		$save = $this->conn->prepare("UPDATE tbldanaoperasional SET nominal_danaoperasional='$update' where id_danaoperasional='1'; 
				");
		$save->execute();
	
	}
  public function deleteOperasional($id) {
		$delete = $this->conn->prepare("
		
		DELETE from tblpengeluaran_opelapa where idpengeluaran_opelap = '$id';
		DELETE from tblpengeluaran_lapangan where idpengeluaran_operasional = '$id';
		DELETE from tblpengeluaran_ritaselapangan where idpengeluaran_operasional = '$id';
		DELETE from tblpengeluaran_unitshift where idpengeluaran_operasional = '$id';
		DELETE from tblpengambilan_opelap where idpengeluaran_opelap = '$id';
		");
		$delete->execute();

	}   
	 public function deleteTransaksiItem($id) {
		$delete = $this->conn->prepare("delete from kebun_transaksi where id_transaksi = '$id'");
		$delete->execute();

	}   

	
    public function saveTambah($dataTambah) {
			$id = $dataTambah[':id'];
             $namaitem = $dataTambah[':namaitem'];
			$harga = $dataTambah[':harga'];
			$jumlah = $dataTambah[':jumlah'];
				$total=$harga*$jumlah;
			
		$save = $this->conn->prepare("insert into tblpengeluaran_operasionaldetail (idpengeluaran_operasional,itempengeluaran_operasional, itempengeluaran_harga, itempengeluaran_qty, itempengeluaran_subtotal) 
										values ('$id','$namaitem', '$harga', '$jumlah', '$total')");
		$save->execute();
	}
	    public function saveTambahLapangan($dataTambah) {
			$id = $dataTambah[':id'];
             $namasopir = $dataTambah[':namasopir'];
             $nokendaraan= $dataTambah[':nokendaraan'];
			$upah = $dataTambah[':upah'];
			$ritase = $dataTambah[':ritase'];
				$total=$ritase*$upah;
			
		$save = $this->conn->prepare("insert into tblpengeluaran_operasionallapangan (idpengeluaran_operasional,nama_sopir, no_kendaraan, ritase_operasional, upah_sopir,jumlah_upah) 
										values ('$id','$namasopir', '$nokendaraan', '$ritase', '$upah', '$total')");
		$save->execute();
	}
		public function dataSopir() {
            $data = $this->conn->prepare("select a.hdxnama_sopir as hdxnama_sopir , b.hdxnama_kendaraan as hdxnama_kendaraan from tblhdxsopir a
            	JOIN tblhdxkendaraan b ON b.id_hdxkendaraan=a.hdxkendaraan_sopir
             order by a.hdxnama_sopir ASC
            ");
            $data->execute();
            
            return $data;
	}
	public function prosesUpload($dataExcel) {


    $id=$dataExcel[':id'];
  	 $nokendaraan=$dataExcel[':nokendaraan'];
    $nama=$dataExcel[':nama'];
 	 $ritase=$dataExcel[':ritase'];
 	 $totupah=$dataExcel[':totupah'];
 	 $upah_sopir=$totupah/$ritase;
 	
    
		$save = $this->conn->prepare("INSERT INTO tblpengeluaran_operasionallapangan (idpengeluaran_operasional,nama_sopir,no_kendaraan, ritase_operasional, upah_sopir, jumlah_upah) VALUES 
                                                                 ('$id','$nama', '$nokendaraan', '$ritase', '$upah_sopir', '$totupah');
");

		$save->execute();
		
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