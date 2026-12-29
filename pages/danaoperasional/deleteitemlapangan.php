<?php
include("proseslapangan.php");
$db=new proses();

$id = $_POST['id'];

$db->deleteOperasionalItemlapangan($id);