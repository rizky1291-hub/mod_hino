<?php
include("proses.php");
$db=new proses();

$id = $_POST['ID'];

$db->updateLunas($id);