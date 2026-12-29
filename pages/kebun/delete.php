<?php
include("prosestransaksikebun.php");
$db=new proses();

$id = $_POST['id'];

$db->deleteTransaksiItem($id);