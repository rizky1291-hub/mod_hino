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
		$sql = $this->conn->prepare("select * from tblkendaraan_ul ORDER BY shift_ul ASC");
		$sql->execute();
		return $sql;
	}
		public function cekid() {
		$sql = $this->conn->prepare("select * from tblkendaraan_ul ORDER BY id_kendaraan_ul DESC limit 1");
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
		$delete = $this->conn->prepare("delete from tblhdxkendaraan where id_hdxkendaraan = '$id'");
		$delete->execute();

	}
					public function tampilKendaraanDetail($num) {
		$view = $this->conn->prepare("select * from tblkendaraan_ul where id_kendaraan_ul='$num'
										");
		$view->execute();
		return $view;
	}
							public function tampilDataKendaraanHistory($num) {
		$view = $this->conn->prepare("select * from tblkendaraanul_history where id_kendaraan_ul ='$num'
										");
		$view->execute();
		return $view;
	}
	public function saveKendaraan($dataKendaraan) {
	     $id=$dataKendaraan[':id'];
		$nama=$dataKendaraan[':nama'];
		$tahun=$dataKendaraan[':tahun'];
		$norangka=$dataKendaraan[':norangka'];
		$nomesin=$dataKendaraan[':nomesin'];
		$shift=$dataKendaraan[':shift'];
		$save = $this->conn->prepare("insert into tblkendaraan_ul (id_kendaraan_ul,nama_kendaraan_ul, shift_ul, tahun_ul, norangka_ul, nomesin_ul ) 
										values ('$id','$nama', '$shift', '$tahun','$norangka','$nomesin');
									insert into tblkendaraanul_history (id_kendaraan_ul,namakendaraan_ul,stat_ul )
										values ('$id','$nama', '1');	
										");
		$save->execute();
	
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
		$tahun=$editKendaraan[':tahun'];
		$norangka=$editKendaraan[':norangka'];
		$nomesin=$editKendaraan[':nomesin'];
			$shift=$editKendaraan[':shift'];
		$edit = $this->conn->prepare("
		
		update tblkendaraan_ul set
		shift_ul='$shift', tahun_ul='$tahun', norangka_ul='$norangka', nomesin_ul='$nomesin' where id_kendaraan_ul='$id' ;");
										
		$edit->execute();
                return $edit;
	}
		public function editKendaraanPlus($editKendaraan) {
        $id=$editKendaraan[':id'];
		$nama=$editKendaraan[':nama'];
		$tahun=$editKendaraan[':tahun'];
		$norangka=$editKendaraan[':norangka'];
		$nomesin=$editKendaraan[':nomesin'];
		$edit = $this->conn->prepare("
		update tblkendaraanul_history  set  stat_ul='0' where id_kendaraan_ul='$id';
		update tblkendaraan_ul set
		nama_kendaraan_ul ='$nama', tahun_ul='$tahun', norangka_ul='$norangka', nomesin_ul='$nomesin' where id_kendaraan_ul ='$id' ;
	insert into tblkendaraanul_history (id_kendaraan_ul,namakendaraan_ul,stat_ul )
										values ('$id','$nama', '1');
		");
										
		$edit->execute();
            return $edit;
	}
	
        
  

}





  
 ?>