
<?php
	global $wp;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");

	$option='';
	if(isset($_POST['option'])){
		$option=get_option($_POST['option']);
	}
	echo $option;
