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
public function viewId() {
		$view = $this->conn->prepare("SELECT max(id_message) as id_message FROM tblmessage
										");
		$view->execute();
		return $view;
	}
	public function viewIdReply() {
		$view = $this->conn->prepare("SELECT max(id_reply) as id_reply FROM tblmessage
										");
		$view->execute();
		return $view;
	}
	public function saveUpload($dataUpload) {
$idreply=$dataUpload[':idreply'];
					$id=$dataUpload[':id'] ; 
					$filename=$dataUpload[':filename'];
					$url=$dataUpload[':url'] ; 
					$tgl_upload=$dataUpload[':tgl_upload'] ;
		$upload = $this->conn->prepare("insert into tblphotomessage (id_reply, id_message, filename, url, date_upload) 
										values ('$idreply', '$id', '$filename', '$url', '$tgl_upload')");
		$upload->execute($dataUpload);
	}
	public function tampilDataMessage($session_id) {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tblmessage a
				JOIN tblkaryawan b ON b.id_karyawan=a.id_karyawan 
				WHERE a.id_karyawan=$session_id
				order by a.date_sent");
		$query->execute();
		return $query;
	}
	public function tampilDataMessageInbox($session_id) {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tblmessage a
				JOIN tblkaryawan b ON b.id_karyawan=a.id_karyawan 
				WHERE a.sent_to=$session_id
				order by a.date_sent");
		$query->execute();
		return $query;
	}
	public function tampilDataMessageReply($num) {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from tblmessage a
				JOIN tblkaryawan b ON b.id_karyawan=a.id_karyawan 
				WHERE a.id_message='$num' AND a.id_reply<>''
				order by a.date_sent ASC");
		$query->execute();
		return $query;
	}
	public function tampilDataPenerima($sent_to) {
		//$query = $this->conn->prepare("select * from tbluser");
                $query = $this->conn->prepare("select * from  tblkaryawan WHERE id_karyawan='$sent_to';");
		$query->execute();
		return $query;
	}
	public function tampilDataKaryawan() {
		$sql = $this->conn->prepare("select * from tblkaryawan a 
		JOIN tbljobtitle c ON c.id_job_title=a.id_job_title
		ORDER BY a.fullname ASC");
		$sql->execute();
		return $sql;
	}
	public function viewMessage($num) {
		$sql = $this->conn->prepare("select * from tblmessage a 
		JOIN tblkaryawan b ON b.id_karyawan=a.id_karyawan 
		WHERE a.id_message='$num' AND a.id_reply=''");
		$sql->execute();
		return $sql;
	}
	public function viewMessagePenerima($num) {
		$sql = $this->conn->prepare("select * from tblmessage a 
		JOIN tblkaryawan b ON b.id_karyawan=a.sent_to 
		WHERE a.id_message='$num' AND a.id_reply=''");
		$sql->execute();
		return $sql;
	}
	public function viewMessagePhoto($num) {
		$sql = $this->conn->prepare("select * from tblphotomessage
		WHERE id_message='$num' AND id_reply=''");
		$sql->execute();
		return $sql;
	}
	public function viewMessagePhotoReply($num, $idreply) {
		$sql = $this->conn->prepare("select * from tblphotomessage
		WHERE id_reply='$idreply'");
		$sql->execute();
		return $sql;
	}

	       public function jobTitleName($id) {
		$job = $this->conn->prepare("select a.id_job_title, a.nama_job_title from tbljobtitle a where a.id_job_title = ".$id);
		$job->execute();
                $data = $job->fetch();
		return $data['nama_job_title'];
	}
	public function sentMessage($dataMessage) {
		$save = $this->conn->prepare("insert into tblmessage (id_message, id_karyawan, sent_to, date_sent, subject, text) 
										values (:id, :idpengirim, :sent_to, :date, :subject, :editor) ");
		$save->execute($dataMessage);
		return $this->conn->lastInsertId();
	}
		public function sentMessageReply($dataMessage) {
			$idreply=$dataMessage[':idreply'];
					$id=$dataMessage[':id'] ; 
					$idpengirim=$dataMessage[':idpengirim'];
					$sent_to=$dataMessage[':sent_to'];
					$date=$dataMessage[':date'] ; 
					$editor=$dataMessage[':editor'] ;
					$subject=$dataMessage[':subject'] ;
		$save = $this->conn->prepare("insert into tblmessage (id_message, id_reply, id_karyawan, sent_to, date_sent, subject, text) 
										values ('$id', '$idreply',  '$idpengirim', '$sent_to', '$date', '$subject', '$editor');
									");
		$save->execute($dataMessage);
		return $this->conn->lastInsertId();
	}
	public function updateStatus($dataStatus) {
		$num=$dataStatus[':num'];
					$session_id=$dataStatus[':session_id'] ; 
		$save = $this->conn->prepare("
									UPDATE tblmessage set status_read='1' WHERE id_message='$num' AND sent_to='$session_id';  ");
		$save->execute($dataStatus);
		return $this->conn->lastInsertId();
	}

}