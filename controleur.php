<?php

if($identifiant_hook == "hookHeader1"){
	
	if (@file_exists('./admin_access_area.php')){
		$adm = 1;
	} else{
		$adm = 0;
	}

	$areaId = isset($_GET['area']) ? filter_var($_GET['area'], FILTER_VALIDATE_INT) : false;
	if($adm == 0 && $areaId !== false && $areaId > 0){
		include_once "xml.class.php";
		XML::Generation($areaId);
	}


}


?>