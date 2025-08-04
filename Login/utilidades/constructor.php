<?php
include ('menu.php');
$principales = array('login');

function atras($fileName){
	if ($fileName=='login') {
		return '';
		}else{
			return '../../';
		}
}

function menu($fileName, $cd)	{
	menuRoot($cd, $fileName);
	
	}
?>