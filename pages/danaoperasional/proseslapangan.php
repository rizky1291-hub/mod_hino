<?php


class proses extends koneksi {

	public function __construct() {
		parent::__construct();
	}
					public function viewIdOpe() {
		$view = $this->conn->prepare("SELECT max(idpengeluaran_opelap  ) as idpengeluaran_opelap   FROM tblpengeluaran_opelapa
										");
		$view->execute();
		return $view;
	}
		public function dataTransaksiOperasional($aa, $bb) {

                $query = $this->conn->prepare("select * from tblpengeluaran_opelapa
                WHERE date(tgl_terimadana) BETWEEN '$aa' AND '$bb' order by tgl_terimadana ASC
		");
		$query->execute();
		return $query;
	}
			public function dataPengambilandana($id) {

                $query = $this->conn->prepare("select * from tblpengambilan_opelap
                WHERE idpengeluaran_opelap='$id';
		");
		$query->execute();
		return $query;
	}
		public function danaoperasional() {
            $data = $this->conn->prepare("select * from tbldanaoperasional WHERE id_danaoperasional='1'");
            $data->execute();
            
            return $data;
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
					public function tujuan() {
                $query = $this->conn->prepare("select * FROM tblhdxtujuan");
		$query->execute();
		return $query;
	}
			public function saveOperasional($dataOperasional) {
	            	$id=$dataOperasional[':id'];
	            	$tanggal=$dataOperasional[':tanggal'];
	            	$nominal=$dataOperasional[':nominal'];
	            	$nama_pengambil=$dataOperasional[':nama_pengambil'];
	            	$pks=$dataOperasional[':pks'];
					$tongkang=$dataOperasional[':tongkang'];
					$tujuan=$dataOperasional[':tujuan'];
						$kuantiti=$dataOperasional[':kuantiti'];
					$periodeawal=$dataOperasional[':periodeawal'];
					$periodeakhir=$dataOperasional[':periodeakhir'];
					$dana=$dataOperasional[':dana'];
					$update=$dana-$nominal;
					$keterangan=$dataOperasional[':keterangan'];
					
		$save = $this->conn->prepare("insert into tblpengeluaran_opelapa (idpengeluaran_opelap, tgl_terimadana, nominal_terimadana,nama_tongkang,pks_asal,tujuan,kuantiti,
		periodekerja_awal,periodekerja_akhir,keterangan_opelap,status_opelap)
		values ('$id',  '$tanggal', '$nominal', '$tongkang','$pks','$tujuan',  '$kuantiti','$periodeawal','$periodeakhir','$keterangan','0'); 
		insert into tblpengambilan_opelap (idpengeluaran_opelap, nominal_pengambilan, tgl_pengambilan, nama_pengambil) values ('$id', '$nominal', '$tanggal', '$nama_pengambil' );
	
		
		");
		$save->execute();
		
	}
			public function transaksilapanganedit($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_opelapa WHERE idpengeluaran_opelap='$id'");
            $data->execute();
            
            return $data;
	}
			public function dataSopir() {
            $data = $this->conn->prepare("select a.hdxnama_sopir as hdxnama_sopir , b.hdxnama_kendaraan as hdxnama_kendaraan from tblhdxsopir a
            	JOIN tblhdxkendaraan b ON b.id_hdxkendaraan=a.hdxkendaraan_sopir
             order by a.hdxnama_sopir ASC
            ");
            $data->execute();
            
            return $data;
	}
				public function dataSopirHino() {
            $data = $this->conn->prepare("select a.nama_sopir as nama_sopir , b.nama_kendaraan as nama_kendaraan from tblsopir a
            	JOIN tblkendaraan b ON b.id_kendaraan=a.kendaraan_sopir
             order by a.nama_sopir ASC
            ");
            $data->execute();
            
            return $data;
	}
	
	public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblhdxkendaraan ORDER BY hdxnama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
		public function tampilDataKendaraanHino() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
				public function dataRitaseItemLapangan($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_ritaselapangan WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
					public function dataRitaseItemLapanganGroup($id) {
            $data = $this->conn->prepare("select ritase_keterangan as ritase_keterangan, SUM(ritase_operasional) as ritase_operasional, SUM(jumlah_upah) as jumlah_upah from tblpengeluaran_ritaselapangan WHERE idpengeluaran_operasional='$id' GROUP BY ritase_keterangan");
            $data->execute();
            
            return $data;
	}
					public function dataUnitshiftItemLapangan($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_unitshift WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
						public function dataUnitshiftItemLapanganGroup($id) {
            $data = $this->conn->prepare("select SUM(nominal_unitshift) as nominal_unitshift, keterangan_unitshift as keterangan_unitshift from tblpengeluaran_unitshift WHERE idpengeluaran_operasional='$id' GROUP BY idpengeluaran_operasional");
            $data->execute();
            
            return $data;
	}
			public function danaselisihlapangan() {
            $data = $this->conn->prepare("select * from tbldanalapangan WHERE iddanalapangan='1'");
            $data->execute();
            
            return $data;
	}
	public function saveSimpan($Simpan) {
	            	$id=$Simpan[':id'];
					$grandtotal=$Simpan[':grandtotal'];
					$sisadana=$Simpan[':sisadana'];
				    $nominaldanalapangan=$Simpan[':nominaldanalapangan'];
	$aktual=	$sisadana+$nominaldanalapangan;
		$save = $this->conn->prepare("UPDATE tblpengeluaran_opelapa SET   total_aktualopelap='$grandtotal' , status_opelap='1'
				WHERE idpengeluaran_opelap='$id'	;
				UPDATE tbldanalapangan SET nominaldanalapangan='$aktual' where iddanalapangan='1'");
		$save->execute();
		
	}

			public function dataOperasionalItem($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_operasionaldetail WHERE idpengeluaran_operasional='$id'");
            $data->execute();
            
            return $data;
	}
					public function dataOperasionalItemLapanganGroup($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_lapangan WHERE idpengeluaran_operasional ='$id' GROUP BY keterangan_lapangan");
            $data->execute();
            
            return $data;
	}
					public function dataOperasionalItemLapanganGrouping($id,$ketlap) {
            $data = $this->conn->prepare("select * from tblpengeluaran_lapangan WHERE idpengeluaran_operasional ='$id' AND keterangan_lapangan='$ketlap'");
            $data->execute();
            
            return $data;
	}
				public function dataOperasionalItemLapangan($id) {
            $data = $this->conn->prepare("select * from tblpengeluaran_lapangan WHERE idpengeluaran_operasional ='$id'");
            $data->execute();
            
            return $data;
	}

			 public function deleteOperasionalItemlapangan($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaran_lapangan where idpengeluaran_lapangan  = '$id'");
		$delete->execute();

	}   
	   public function saveTambah($dataTambah) {
			$id = $dataTambah[':id'];
             $namaitem = $dataTambah[':namaitem'];
			$harga = $dataTambah[':harga'];
			$keterangan = $dataTambah[':keterangan'];
			
		$save = $this->conn->prepare("insert into tblpengeluaran_lapangan (idpengeluaran_operasional,item_lapangan, biaya_lapangan, keterangan_lapangan) 
										values ('$id','$namaitem', '$harga', '$keterangan')");
		$save->execute();
	}
		   public function saveTambahPengambilan($dataTambah) {
		     
			$id = $dataTambah[':id'];
             $tanggal_pengambilan = $dataTambah[':tanggal_pengambilan'];
			$nominal = $dataTambah[':nominal'];
				$nama_pengambil2= $dataTambah[':nama_pengambil2'];
			$nominaltotalasli = $dataTambah[':nominaltotalasli'];
			$dana = $dataTambah[':dana'];
			$grandtotal=$nominal+$nominaltotalasli;
			$aktual=$dana-$nominal;
		$save = $this->conn->prepare("insert into tblpengambilan_opelap (idpengeluaran_opelap,nominal_pengambilan, tgl_pengambilan, nama_pengambil) 
										values ('$id','$nominal', '$tanggal_pengambilan', '$nama_pengambil2');
								UPDATE tblpengeluaran_opelapa SET   nominal_terimadana='$grandtotal' 
				WHERE idpengeluaran_opelap='$id';
				
										");
		$save->execute();
	}
	    public function saveTambahRitaseLapangan($dataTambah) {
			$id = $dataTambah[':id'];
             $namasopir = $dataTambah[':namasopir'];
             $nokendaraan= $dataTambah[':nokendaraan'];
			$upah = $dataTambah[':upah'];
			$ritase = $dataTambah[':ritase'];
			$ritase_keterangan = $dataTambah[':ritase_keterangan'];
				$total=$ritase*$upah;
			
		$save = $this->conn->prepare("insert into tblpengeluaran_ritaselapangan (idpengeluaran_operasional,nama_sopir, no_kendaraan, ritase_operasional, upah_sopir,jumlah_upah,ritase_keterangan) 
										values ('$id','$namasopir', '$nokendaraan', '$ritase', '$upah', '$total','$ritase_keterangan')");
		$save->execute();
	}

		    public function saveTambahShiftLapangan($dataTambah) {
			$id = $dataTambah[':id'];
             $keterangan_shift = $dataTambah[':keterangan_shift'];
             $sopir_shift= $dataTambah[':sopir_shift'];
			$upah = $dataTambah[':upah'];
			$nokendaraan_shift = $dataTambah[':nokendaraan_shift'];
		$save = $this->conn->prepare("insert into tblpengeluaran_unitshift (idpengeluaran_operasional,namasopir_unitshift, nokendaraan_unitshift,  nominal_unitshift,keterangan_unitshift) 
										values ('$id','$sopir_shift', '$nokendaraan_shift', '$upah','$keterangan_shift')");
		$save->execute();
	}
			 public function deleteItemRitaselapangan($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaran_ritaselapangan where id_ritaselapangan = '$id'");
		$delete->execute();

	} 
				 public function deleteItemUnitshiftlapangan($id) {
		$delete = $this->conn->prepare("delete from tblpengeluaran_unitshift where idpengeluaran_unitshift = '$id'");
		$delete->execute();

	} 
		public function prosesUploadRitase($dataExcel) {


    $id=$dataExcel[':id'];
  	 $nokendaraan=$dataExcel[':nokendaraan'];
    $nama=$dataExcel[':nama'];
 	 $ritase=$dataExcel[':ritase'];
 	 $totupah=$dataExcel[':totupah'];
 	 $ritase_keterangan=$dataExcel[':ritase_keterangan'];
 	 $upah_sopir=$totupah/$ritase;
 	
    
		$save = $this->conn->prepare("INSERT INTO tblpengeluaran_ritaselapangan (idpengeluaran_operasional,nama_sopir,no_kendaraan, ritase_operasional, upah_sopir, jumlah_upah,ritase_keterangan) VALUES 
                                                                 ('$id','$nama', '$nokendaraan', '$ritase', '$upah_sopir', '$totupah','$ritase_keterangan');
");

		$save->execute();
		
	}
			public function prosesUploadUraian($dataExcel) {
    $id=$dataExcel[':id'];
  	 $uraian=$dataExcel[':uraian'];
    $keterangan=$dataExcel[':keterangan'];
 	 $biaya=$dataExcel[':biaya'];
		$save = $this->conn->prepare("INSERT INTO tblpengeluaran_lapangan (idpengeluaran_operasional,item_lapangan,biaya_lapangan, keterangan_lapangan) VALUES 
                                                                 ('$id','$uraian', '$biaya', '$keterangan');
");

		$save->execute();
		
	}
	
	public function prosesUploadUnitshift($dataExcel) {

    $id=$dataExcel[':id'];
  	 $nama=$dataExcel[':nama'];
    $noplat=$dataExcel[':noplat'];
 	 $pinjaman=$dataExcel[':pinjaman'];
 	 $unitshift_keterangan=$dataExcel[':unitshift_keterangan'];
 
    
		$save = $this->conn->prepare("INSERT INTO tblpengeluaran_unitshift (idpengeluaran_operasional,namasopir_unitshift,nokendaraan_unitshift,nominal_unitshift, keterangan_unitshift) VALUES 
                                                                 ('$id','$nama', '$noplat','$pinjaman','$unitshift_keterangan'); ");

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