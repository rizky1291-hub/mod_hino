<?
include('../../config/koneksi.php'); 
include('../../lib/xlsfunction.php'); 
include("proses.php");
$db=new proses();

?>
<?
$id = $_GET['num'];
$a = $_GET['a'];
$b = $_GET['b'];


//pengaturan nama file
$namaFile = "provinsi.xls";
//pengaturan judul data
$judul = "DAFTAR PROVINSI";
//baris berapa header tabel di tulis
$tablehead = 2;
//baris berapa data mulai di tulis
$tablebody = 3;
//no urut data
$nourut = 1;
 
//penulisan header
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0,pre-check=0");
header("Content-Type: application/force-download");
header("Content-Type: application/octet-stream");
header("Content-Type: application/download");
header("Content-Disposition: attachment;filename=".$namaFile."");
header("Content-Transfer-Encoding: binary ");
 
 
xlsBOF();
 
xlsWriteLabel(0,0,$judul);  
 
$kolomhead = 0;
xlsWriteLabel($tablehead,$kolomhead++,"NO URUT");              
xlsWriteLabel($tablehead,$kolomhead++,"NAMA CUSTOMER");             
xlsWriteLabel($tablehead,$kolomhead++,"NO FAKTUR");
 
foreach($db->viewDataOrderDetailL($id, $a, $b) as $dsn){
								
								$grandtotal +=$dsn['harga_invoice'];
								
$kolombody = 0;
 
//gunakan xlsWriteNumber untuk penulisan nomor dan xlsWriteLabel untuk penulisan string
xlsWriteNumber($tablebody,$kolombody++,$nourut);
xlsWriteLabel($tablebody,$kolombody++,$dsn['nama_customer']);
xlsWriteLabel($tablebody,$kolombody++,$dsn['no_faktur']);

$idorder=$dsn['idorder_mrkt'];
foreach($db->tampilDetailPiutang($idorder) as $ds){
xlsWriteLabel($tablebody,$kolombody++,$ds['nama_barang']);
							  ?>
                              <br />
                              <?
}
							 
 
$tablebody++;
$nourut++;
}
 
xlsEOF();
exit();
?>