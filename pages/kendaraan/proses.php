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


	public function tampilDataKendaraan() {
		$sql = $this->conn->prepare("select * from tblkendaraan ORDER BY nama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
			public function dataPengeluaransparepart($aa, $bb, $namakendaraan) {

                $query = $this->conn->prepare("select * from tblpengeluaransparepart a
                	JOIN tblkendaraan b ON b.id_kendaraan=a.kode_kendaraan
                	JOIN tblpengeluaransparepart_detail c ON c.pengeluaransparepart_id=a.pengeluaransparepart_id
                JOIN tblsparepart d ON d.sparepart_id=c.pengeluaransparepart_jenis
                WHERE b.id_kendaraan='$namakendaraan' AND date(a.pengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb'
		");
		$query->execute();
		return $query;
	}
        
			public function tampilDataKendaraanEdit($num) {
		$view = $this->conn->prepare("select * from tblkendaraan where id_kendaraan='$num'
										");
		$view->execute();
		return $view;
	}
				public function tampilKendaraanDetail($num) {
		$view = $this->conn->prepare("select * from tblkendaraan where id_kendaraan='$num'
										");
		$view->execute();
		return $view;
	}
					public function tampilDataKendaraanHistory($num) {
		$view = $this->conn->prepare("select * from tblkendaraan_history where id_kendaraan_hino ='$num'
										");
		$view->execute();
		return $view;
	}
public function delete($id) {
		$delete = $this->conn->prepare("delete from tblkendaraan where id_kendaraan = '$id'");
		$delete->execute();

	}
	
	public function saveKendaraan($dataKendaraan) {
		$save = $this->conn->prepare("insert into tblkendaraan (nama_kendaraan) 
										values (:namakendaraan) ");
		$save->execute($dataKendaraan);
		return $this->conn->lastInsertId();
	}

	public function viewDataJenis($id) {
            $view = $this->conn->prepare("select 
                                        *
                                        from tbljnsbarang
                                        where id_jenis='$id'");
            $view->execute();
            $array = array();
            while ($feed = $view->fetch()) {
                $newarray = array();
                $newarray['id_jenis'] =$feed['id_jenis'];
                $newarray['nama_jenis'] =$feed['nama_jenis'];
                $newarray['kode'] =$feed['kode'];
                $array[] = $newarray;
	    }
	    return $array;
	}

	public function editKendaraanPlus($editKendaraan) {
        $id=$editKendaraan[':id'];
		$nama=$editKendaraan[':nama'];
		$tahun=$editKendaraan[':tahun'];
		$norangka=$editKendaraan[':norangka'];
		$nomesin=$editKendaraan[':nomesin'];
		$edit = $this->conn->prepare("
			update tblkendaraan_history  set  stat='0' where id_kendaraan_hino='$id';
		update tblkendaraan set
		nama_kendaraan ='$nama', tahun_hino='$tahun', norangka_hino='$norangka', nomesin_hino='$nomesin' where id_kendaraan='$id' ;
		insert into tblkendaraan_history (id_kendaraan_hino,namakendaraan_history,stat )
										values ('$id','$nama', '1');
		");
										
		$edit->execute();
                return $edit;
	}
		public function editKendaraan($editKendaraan) {
        $id=$editKendaraan[':id'];
		$nama=$editKendaraan[':nama'];
		$tahun=$editKendaraan[':tahun'];
		$norangka=$editKendaraan[':norangka'];
		$nomesin=$editKendaraan[':nomesin'];
		$edit = $this->conn->prepare("
		
		update tblkendaraan set
		tahun_hino='$tahun', norangka_hino='$norangka', nomesin_hino='$nomesin' where id_kendaraan='$id' ;");
										
		$edit->execute();
                return $edit;
	}

	
        
  

}





  
 ?>