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
		$sql = $this->conn->prepare("select * from tblhdxkendaraan ORDER BY hdxnama_kendaraan ASC");
		$sql->execute();
		return $sql;
	}
			public function dataPengeluaransparepart($aa, $bb, $namakendaraan) {

                $query = $this->conn->prepare("select * from tblhdxpengeluaransparepart a
				JOIN tblhdxpengeluaransparepart_detail b ON b.hdxpengeluaransparepart_id=a.hdxpengeluaransparepart_id
                JOIN tblsparepart c ON c.sparepart_id=b.hdxpengeluaransparepart_jenis
                WHERE a.id_hdxkendaraan='$namakendaraan' AND date(a.hdxpengeluaransparepart_tanggal) BETWEEN '$aa' AND '$bb' ORDER BY a.hdxpengeluaransparepart_tanggal ASC
		");
		$query->execute();
		return $query;
	}
        
			public function tampilDataKendaraanEdit($num) {
		$view = $this->conn->prepare("select * from tblhdxkendaraan where id_hdxkendaraan='$num'
										");
		$view->execute();
		return $view;
	}
public function delete($id) {
		$delete = $this->conn->prepare("delete from tblhdxkendaraan where id_hdxkendaraan = '$id';
  delete from tblhdxkendaraan_history where id_kendaraan_hdx = '$id';
  ");
		$delete->execute();

	}
		public function cekid() {
		$sql = $this->conn->prepare("select * from tblhdxkendaraan ORDER BY id_hdxkendaraan DESC limit 1");
		$sql->execute();
		return $sql;
	}
	
	public function saveKendaraan($dataKendaraan) {
		$id=$dataKendaraan[':id'];
		$nama=$dataKendaraan[':nama'];
		$kategori=$dataKendaraan[':kategori'];
		$tahun=$dataKendaraan[':tahun'];
		$norangka=$dataKendaraan[':norangka'];
		$nomesin=$dataKendaraan[':nomesin'];
		$save = $this->conn->prepare("insert into tblhdxkendaraan (id_hdxkendaraan, hdxnama_kendaraan, tahun_hdx, norangka_hdx, nomesin_hdx, kategori_hdx) 
										values ('$id','$nama','$tahun','$norangka','$nomesin','$kategori') ;
		insert into tblhdxkendaraan_history (id_kendaraan_hdx,namakendaraan_historyhdx,stat_hdx )
										values ('$id','$nama', '1');	  
	");
		$save->execute();
	}
						public function tampilDataKendaraanHistory($num) {
		$view = $this->conn->prepare("select * from tblhdxkendaraan_history where id_kendaraan_hdx ='$num'
										");
		$view->execute();
		return $view;
	}
				public function tampilKendaraanDetail($num) {
		$view = $this->conn->prepare("select * from tblhdxkendaraan where id_hdxkendaraan='$num'
										");
		$view->execute();
		return $view;
	}
		public function editKendaraanPlus($editKendaraan) {
        $id=$editKendaraan[':id'];
		$nama=$editKendaraan[':nama'];
		$kategori=$editKendaraan[':kategori'];
		$tahun=$editKendaraan[':tahun'];
		$norangka=$editKendaraan[':norangka'];
		$nomesin=$editKendaraan[':nomesin'];
		$edit = $this->conn->prepare("
		update tblhdxkendaraan_history  set  stat_hdx='0' where id_kendaraan_hdx='$id';
		update tblhdxkendaraan set
		hdxnama_kendaraan ='$nama', tahun_hdx='$tahun', norangka_hdx='$norangka', nomesin_hdx='$nomesin', kategori_hdx='$kategori' where id_hdxkendaraan ='$id' ;
		insert into tblhdxkendaraan_history (id_kendaraan_hdx,namakendaraan_historyhdx,stat_hdx )
										values ('$id','$nama', '1');
		");
										
		$edit->execute();
                return $edit;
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

		public function editKendaraan($editKendaraan) {
        $id=$editKendaraan[':id'];
		$nama=$editKendaraan[':nama'];
		$kategori=$editKendaraan[':kategori'];
		$tahun=$editKendaraan[':tahun'];
		$norangka=$editKendaraan[':norangka'];
		$nomesin=$editKendaraan[':nomesin'];
		$edit = $this->conn->prepare("
		
		update tblhdxkendaraan set
		tahun_hdx='$tahun', norangka_hdx='$norangka', nomesin_hdx='$nomesin', kategori_hdx='$kategori' where id_hdxkendaraan='$id' ;");
										
		$edit->execute();
                return $edit;
	}

	
        
  

}





  
 ?>