<?php
include("proses.php");
$db=new proses();

$id = $_POST['id'];

              
foreach($db->tampilMasterKwitansiedit($id) as $dsn){


	     $dataImp = array(
    ':idsitb_raw'=>$dsn['idsitb_raw'],
	':no_sitb_raw'=>$dsn['no_sitb_raw'],
':periodekerja_raw'=>$dsn['periodekerja_raw'],
':periodekerja_awal_raw'=>$dsn['periodekerja_awal_raw'],
':periodekerja_akhir_raw'=>$dsn['periodekerja_akhir_raw'],
':pksasal_raw'=>$dsn['pksasal_raw'],
':tujuan_raw'=>$dsn['tujuan_raw'],
':namatongkang_raw'=>$dsn['namatongkang_raw'],
':tanggal_raw'=>$dsn['tanggal_raw'],
':namasopir_raw'=>$dsn['namasopir_raw'],
':kode_kendaraan_raw'=>$dsn['kode_kendaraan_raw'],
':nopolisi_raw'=>$dsn['nopolisi_raw'],
':ritase_raw'=>$dsn['ritase_raw'],
':timbangannetto_raw'=>$dsn['timbangannetto_raw'],
':hargasatuan_raw'=>$dsn['hargasatuan_raw'],
':pendapatankotor_raw'=>$dsn['pendapatankotor_raw'],
':pks_raw'=>$dsn['pks_raw'],
':hargapks_raw'=>$dsn['hargapks_raw'],
':grandtotalbbm_raw'=>$dsn['grandtotalbbm_raw'],
':bbmtunai_raw'=>$dsn['bbmtunai_raw'],
':pribadi_raw'=>$dsn['pribadi_raw'],
':pendapatanbersih_raw'=>$dsn['pendapatanbersih_raw'],
':shift_raw'=>$dsn['shift_raw'],
':pengali_raw'=>$dsn['pengali_raw']
      
					);
        $save = $db->prosesreedit($dataImp);       
	 }