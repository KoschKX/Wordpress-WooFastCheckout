<?php
	global $wp;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");

	$status_file = plugin_dir_path( __FILE__ ) . 'generation_status.html';

	if (file_exists($status_file)){
		echo file_get_contents($status_file);
	}else{
		echo false;
	}
