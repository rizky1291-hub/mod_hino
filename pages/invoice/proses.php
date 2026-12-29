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
						public function viewIdInvoice() {
		$view = $this->conn->prepare("SELECT max(id_invhdx   ) as id_invhdx  FROM tblinv_hdx
										");
		$view->execute();
		return $view;
	}
							public function viewId($period) {
		$view = $this->conn->prepare("SELECT max(no_inv) as no_inv  FROM tblinv_hdx WHERE periode_inv='$period'
										");
		$view->execute();
		return $view;
	}
							public function viewppn() {
		$view = $this->conn->prepare("SELECT * FROM ppn WHERE id_ppn='1'
										");
		$view->execute();
		return $view;
	}
							public function viewpph() {
		$view = $this->conn->prepare("SELECT * FROM pph WHERE id_pph='1'
										");
		$view->execute();
		return $view;
	}
								public function dataPembayaranInv($id) {
		$view = $this->conn->prepare("SELECT * FROM tblinvpembayaran_hdx WHERE id_invhdx='$id'
										");
		$view->execute();
		return $view;
	}
			public function dataInvoice($aa, $bb) {

                $query = $this->conn->prepare("select * from tblinv_hdx
                WHERE date(tgl_inv) BETWEEN '$aa' AND '$bb' order by no_inv ASC
		");
		$query->execute();
		return $query;
	}
				public function dataInvoiceBL() {

                $query = $this->conn->prepare("select * from tblinv_hdx
                WHERE status_inv='1'  order by tgl_inv ASC
		");
		$query->execute();
		return $query;
	}
					public function dataInvoiceL() {

                $query = $this->conn->prepare("select * from tblinv_hdx
                WHERE status_inv='2'  order by tgl_inv ASC
		");
		$query->execute();
		return $query;
	}
			public function idMax($id) {
		$view = $this->conn->prepare("SELECT count(id_pembayaran) as id_pembayaran FROM tblinvpembayaran_hdx WHERE id_invhdx='$id'
										");
		$view->execute();
		return $view;
	}
		public function saveBayar($dataBayar) {
			$id=$dataBayar[':id'];
		$pembayaranke=$dataBayar[':pembayaranke'];
		$grandtotal=$dataBayar[':grandtotal'];
		$sudahterbayar=$dataBayar[':sudahterbayar'];
		$sisahutang=$dataBayar[':sisahutang'];
		$tanggal=$dataBayar[':tanggal'];
		$nominal=$dataBayar[':nominal'];
		$totalpiutang=$dataBayar[':totalpiutang'];
		$save = $this->conn->prepare("insert into tblinvpembayaran_hdx (pembayaran_ke, id_invhdx, tanggal_bayar,  nominal_bayar) 
										values ( '$pembayaranke', '$id', '$tanggal',  '$nominal');
		update tblinv_hdx set 
		terbayar_inv = '$totalpiutang'
		where id_invhdx='$id';");
		$save->execute();
		
	}
		public function saveLunas($dataLunas) {
			$id=$dataLunas[':id'];
		$save = $this->conn->prepare("
		update tblinv_hdx set 
		status_inv = '2'
		where id_invhdx='$id';");
		$save->execute();
		
	}
				public function dataInvoiceYear($y) {

                $query = $this->conn->prepare("select * from tblinv_hdx
                WHERE YEAR(tgl_inv)='$y' GROUP BY periode_inv ORDER BY tgl_inv ASC;
		");
		$query->execute();
		return $query;
	}
					public function dataInvoiceMonth($periode) {

                $query = $this->conn->prepare("select * from tblinv_hdx
                WHERE periode_inv='$periode'  ORDER BY tgl_inv ASC;
		");
		$query->execute();
		return $query;
	}
						public function tampilMasterRaw() {

                $query = $this->conn->prepare("select * from hdx_datamasterkwitansi_rawsum
                WHERE stat_rawsum='';
		");
		$query->execute();
		return $query;
	}
						public function sumInvoiceMonth($periode) {

                $query = $this->conn->prepare("select tgl_inv, SUM(totalvolume_inv) as totalvolume_inv, SUM(jumlah_inv) as jumlah_inv, SUM(nominalppn_inv) as nominalppn_inv,
                SUM(nominalpph_inv) as nominalpph_inv, SUM(grandtotal_inv) as grandtotal_inv, SUM(diterima_inv) as diterima_inv
                from tblinv_hdx
                WHERE periode_inv='$periode'  ORDER BY tgl_inv ASC;
		");
		$query->execute();
		return $query;
	}
				public function transaksiInvoice($id) {

                $query = $this->conn->prepare("select * from tblinv_hdx
                WHERE id_invhdx='$id'
		");
		$query->execute();
		return $query;
	}
					public function dataInvDetail($id) {

                $query = $this->conn->prepare("select * from tblinvdetail_hdx
                WHERE id_invhdx='$id'
		");
		$query->execute();
		return $query;
	}
						public function dataRincianPengiriman($id) {

                $query = $this->conn->prepare("select * from tblinvpengiriman_hdx
                WHERE id_detailinv='$id'
		");
		$query->execute();
		return $query;
	}
							public function dataRincianBahanbakar($id) {

                $query = $this->conn->prepare("select * from tblinvbhnbakar_hdx
                WHERE id_invhdx='$id'
		");
		$query->execute();
		return $query;
	}
							public function dataRangkumanPengiriman($id) {

                $query = $this->conn->prepare("select nositb_inv,pks_inv,tongkang_inv,nokontrak_inv, SUM(nettoblk_inv) as nettoblk_inv, harga_inv  from tblinvpengiriman_hdx
                WHERE id_detailinv='$id' group by nositb_inv
		");
		$query->execute();
		return $query;
	}
								public function dataRangkumanBahanbakar($id) {

                $query = $this->conn->prepare("select nositb_bahanbakar, tanggal_bahanbakar, SUM(solar_bahanbakar) as solar_bahanbakar  from tblinvbhnbakar_hdx
                WHERE id_invhdx='$id' group by id_invhdx
		");
		$query->execute();
		return $query;
	}
							public function dataPeriodePengirimanawal($id) {

                $query = $this->conn->prepare("select * from tblinvpengiriman_hdx
                WHERE id_detailinv='$id' order by tglblk_inv ASC LIMIT 1
		");
		$query->execute();
		return $query;
	}
								public function totalSolar($id) {

                $query = $this->conn->prepare("select *   from tblinvdetail_hdx
                WHERE id_invhdx='$id'
		");
		$query->execute();
		return $query;
	}
								public function dataPeriodePengirimanakhir($id) {

                $query = $this->conn->prepare("select * from tblinvpengiriman_hdx
                WHERE id_detailinv='$id' order by tglblk_inv DESC LIMIT 1
		");
		$query->execute();
		return $query;
	}
				public function saveInvoice($dataInvoice) {
				   $ppn=$dataInvoice[':ppn'];
				    $pph=$dataInvoice[':pph'];
	            	$id=$dataInvoice[':id'];
	            	$noinvoice=$dataInvoice[':noinvoice'];
	            	$tanggal=$dataInvoice[':tanggal'];
	            	$tujuan=$dataInvoice[':tujuan'];
	            	$penerima=$dataInvoice[':penerima'];
	            	$lokasitujuan=$dataInvoice[':lokasitujuan'];
	            	$nofaktur=$dataInvoice[':nofaktur'];
					$keterangan=$dataInvoice[':keterangan'];
						$period=$dataInvoice[':period'];
		$save = $this->conn->prepare("insert into  tblinv_hdx (id_invhdx , no_inv, tgl_inv,pttujuan_inv,penerima_inv,lokasitujuan_inv,ppn_inv,pph_inv, keterangan_inv,faktur_inv,status_inv, periode_inv)
		values ('$id',  '$noinvoice', '$tanggal', '$tujuan','$penerima','$lokasitujuan','$ppn','$pph','$keterangan','$nofaktur','0', '$period'); 
		
		");
		$save->execute();
		
	}
					public function updateInvoice($dataInvoice) {
				   
	            	$id=$dataInvoice[':id'];
	            	$grandvolume=$dataInvoice[':grandvolume'];
	            	$grandbbm=$dataInvoice[':grandbbm'];
						$grandhargabbm=$dataInvoice[':grandhargabbm'];
						$grandtothargabbm=$dataInvoice[':grandtothargabbm'];
	            	$grandjumlah=$dataInvoice[':grandjumlah'];
	            	$grandppn=$dataInvoice[':grandppn'];
	            	$grandtotal=$dataInvoice[':grandtotal'];
	            		$grandpph=$dataInvoice[':grandpph'];
	            	$diterima=$dataInvoice[':diterima'];
	            
		$save = $this->conn->prepare("
		
		UPDATE tblinv_hdx SET totalvolume_inv='$grandvolume',jumlah_inv='$grandjumlah',nominalppn_inv='$grandppn',nominalpph_inv='$grandpph',grandtotal_inv='$grandtotal',diterima_inv='$diterima',pemakaianbbm_inv='$grandbbm', hargabbm_inv='$grandhargabbm', tothargabbm_inv='$grandtothargabbm', status_inv='1'  where id_invhdx='$id';     
		
		");
		$save->execute();
		
	}
						public function updateInvoice2($dataInvoice2) {
				   $id=$dataInvoice2[':id'];
				   $noinvoice=$dataInvoice2[':noinvoice'];
	            	$tanggal=$dataInvoice2[':tanggal'];
	            	$tujuan=$dataInvoice2[':tujuan'];
	            	$penerima=$dataInvoice2[':penerima'];
	            	$lokasitujuan=$dataInvoice2[':lokasitujuan'];
	            	$nofaktur=$dataInvoice2[':nofaktur'];
					$keterangan=$dataInvoice2[':keterangan'];
					$hitungan=$dataInvoice2[':hitungan'];
				
	            
		$save = $this->conn->prepare("
		
		UPDATE tblinv_hdx SET no_inv='$noinvoice', tgl_inv='$tanggal',pttujuan_inv='$tujuan',penerima_inv='$penerima',lokasitujuan_inv='$lokasitujuan',keterangan_inv='$keterangan',faktur_inv='$nofaktur',hitungan='$hitungan' where id_invhdx='$id';     
		
		");
		$save->execute();
		
	}
					public function prosesUploadInvoice($dataExcel) {
					 $ppn=$dataExcel[':ppn'];
					  $pph=$dataExcel[':pph'];
				   $noinv=$dataExcel[':noinv'];
				    $nofaktur=$dataExcel[':nofaktur'];
				    $nofaktur2=$dataExcel[':nofaktur2'];
	            	$pttujuan=$dataExcel[':pttujuan'];
	            	$tanggal=$dataExcel[':tanggal'];
	            		$periode=$dataExcel[':periode'];
	            
		$save = $this->conn->prepare("insert into  tblinv_hdx ( no_inv, tgl_inv,pttujuan_inv,ppn_inv,pph_inv,faktur_inv,status_inv, periode_inv)
		values ('$noinv', '$tanggal', '$pttujuan','$ppn','$pph','$nofaktur-$nofaktur2','0', '$periode'); 
		
		");
		$save->execute();
		
	}	
    public function saveTambah($dataTambah) {
        $id = $dataTambah[':id'];
         $pilihsitb = $dataTambah[':pilihsitb'];
			$pks= $dataTambah[':pks'];
			$ke = $dataTambah[':ke'];
			$nokontrak = $dataTambah[':nokontrak'];
			$nosipb = $dataTambah[':nosipb'];
			$volume = $dataTambah[':volume'];
			$harga = $dataTambah[':harga'];
			$totbbm = $dataTambah[':totbbm'];
			$hargabbm = $dataTambah[':hargabbm'];
			$tglblkawal = $dataTambah[':tglblkawal'];
			$tglblkahir= $dataTambah[':tglblkakhir'];
			$jumlah=$volume*$harga;
			
		$save = $this->conn->prepare("insert into tblinvdetail_hdx (id_invhdx,id_sipb,periodeawal_inv, periodeakhir_inv, pks_inv, tujuan_inv, nokontrak_inv,nosipb_inv,volume_inv,harga_inv,jumlah_inv, totalbbm_inv, tothargabbm_inv) 
										values ('$id','$pilihsitb','$tglblkawal','$tglblkahir','$pks', '$ke', '$nokontrak', '$nosipb', '$volume','$harga','$jumlah','$totbbm','$hargabbm')");
		$save->execute();
	}
		public function deleteItem($id) {
		$delete = $this->conn->prepare("delete from tblinvdetail_hdx where id_detailinv = '$id'");
			$delete->execute();
	}
							public function viewProfile() {
		$view = $this->conn->prepare("SELECT * FROM tblprofile  
										");
		$view->execute();
		return $view;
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
						public function tujuanPT() {
                $query = $this->conn->prepare("select * FROM tblpt");
		$query->execute();
		return $query;
	}
			public function prosesUploadPengiriman($dataExcel) {
    $id=$dataExcel[':id'];
  	 $nosipb=$dataExcel[':nosipb'];
    $namasupir=$dataExcel[':namasupir'];
 	 $nopolisi=$dataExcel[':nopolisi'];
 	 $tanggal=$dataExcel[':tanggal'];
 	 $notiket=$dataExcel[':notiket'];
 	 $netto=$dataExcel[':netto'];
$pks=$dataExcel[':pks'];
$tongkang=$dataExcel[':tongkang'];
$nokontrak=$dataExcel[':nokontrak'];
$harga=$dataExcel[':harga'];
		$save = $this->conn->prepare("INSERT INTO tblinvpengiriman_hdx (id_detailinv,nositb_inv,namasupir_inv, nopolisi_inv, tglblk_inv, notiket_inv,nettoblk_inv,pks_inv,tongkang_inv,nokontrak_inv,harga_inv) VALUES 
                                                                 ('$id','$nosipb', '$namasupir', '$nopolisi', '$tanggal', '$notiket','$netto','$pks','$tongkang','$nokontrak','$harga');
");

		$save->execute();
		
	}
	
	public function prosesUploadBahanbakar($dataExcel) {
    $id=$dataExcel[':id'];
  	 $nosipb=$dataExcel[':nosipb'];
  	 $tanggal=$dataExcel[':tanggal'];
 	 $notiket=$dataExcel[':notiket'];
    $namasopir=$dataExcel[':namasopir'];
 	 $nopolisi=$dataExcel[':nopolisi'];
 	 $solar=$dataExcel[':solar'];
		$save = $this->conn->prepare("INSERT INTO tblinvbhnbakar_hdx (id_invhdx,nositb_bahanbakar,tanggal_bahanbakar,notiket_bahanbakar, namasopir_bahanbakar, nopolisi_bahanbakar, solar_bahanbakar) VALUES 
                                                                 ('$id','$nosipb', '$tanggal', '$notiket','$namasopir', '$nopolisi', '$solar');
                                                        
                                                                 
");

		$save->execute();

	}
		public function prosesUploadBayar($dataExcelBayar) {
    $inv=$dataExcelBayar[':inv'];
    $sipb=$dataExcelBayar[':sipb'];
    $tahun=$dataExcelBayar[':tahun'];
  	 $pengurang=$dataExcelBayar[':pengurang'];
  	 $bayar=$dataExcelBayar[':bayar'];
 	 $totalbayar=$dataExcelBayar[':totalbayar'];
    $tanggal=$dataExcelBayar[':tanggal'];
		$save = $this->conn->prepare("INSERT INTO tblinvpembayaran_upload (tahun,noinvoice,sipb,pengurang,nominalbayar,totalbayar, tglbayar) VALUES 
                                                                 ('$tahun','$inv','$sipb','$pengurang', '$bayar', '$totalbayar','$tanggal');
                                                        
                                                                 
");

		$save->execute();
		
	}
		public function saveProsesPembayaran($prosespembayaran) {
		    $year=$prosespembayaran[':year'];
		    $id_invhdx=$prosespembayaran[':id_invhdx'];
            $noinvoice=$prosespembayaran[':noinvoice'];
		    $pengurang=$prosespembayaran[':pengurang'];
			$nominalbayar=$prosespembayaran[':nominalbayar'];
			$totalbayar=$prosespembayaran[':totalbayar'];
			$no_inv=$prosespembayaran[':no_inv'];
			$diterima_inv=$prosespembayaran[':diterima_inv'];
			$tglbayar=$prosespembayaran[':tglbayar'];
		$save = $this->conn->prepare("
                UPDATE tblinv_hdx SET terbayar_inv='$nominalbayar', status_inv='2', tgllunas_inv='$tglbayar'
				WHERE no_inv='$noinvoice' AND YEAR(tgl_inv)='$year';  
				
				INSERT INTO tblinvpembayaran_hdx (pembayaran_ke,id_invhdx,tanggal_bayar,nominal_bayar) VALUES 
                                                  ('1','$id_invhdx','$tglbayar', '$nominalbayar');
                                                  
                TRUNCATE TABLE tblinvpembayaran_upload;
");

		$save->execute();
	
	}
		public function dataPembayaranUpload($year) {
                $query = $this->conn->prepare("SELECT * FROM tblinvpembayaran_upload 
JOIN tblinv_hdx ON tblinvpembayaran_upload.noinvoice = tblinv_hdx.no_inv
WHERE YEAR(tblinv_hdx.tgl_inv)='$year'");
		$query->execute();
		return $query;
	}
			public function dataPembayaranNS($year) {
                $query = $this->conn->prepare("SELECT * FROM tblinvpembayaran_upload
");
		$query->execute();
		return $query;
	}
				public function dataCek($inv,$year) {
                $query = $this->conn->prepare("SELECT COUNT(no_inv) AS COUNT FROM tblinv_hdx WHERE no_inv='$inv' AND YEAR(tgl_inv)='$year'
");
		$query->execute();
		return $query;
	}

		public function saveUpdate($dataUpdate) {
    $id=$dataUpdate[':id']; 
    $nositb_bahanbakar=$dataUpdate[':nositb_bahanbakar'];
  	 $totalbahanbakar=$dataUpdate[':totalbahanbakar'];
  	 
		$save = $this->conn->prepare("	UPDATE tblinvdetail_hdx SET totalbbm_inv='$totalbahanbakar' where nosipb_inv='$nositb_bahanbakar';                     
                                                                 
");

		$save->execute();
		
	}
}

 ?>