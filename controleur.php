<?php
// Pas d'appel direct du fichier : il est inclus par Hook::Appel()
if (!function_exists('grr_sql_query'))
	exit;

if($identifiant_hook == "hookHeader1"){
	
	if (@file_exists('./admin_access_area.php')){
		$adm = 1;
	} else{
		$adm = 0;
	}

	$areaId = isset($_GET['area']) ? filter_var($_GET['area'], FILTER_VALIDATE_INT) : false;
	if($adm == 0 && $areaId !== false && $areaId > 0){
		include_once __DIR__."/xml.class.php";
		XML::Generation($areaId);
	}


}elseif($identifiant_hook == "hookEditRoom1"){

	// Le fichier contient les reservations de toutes les ressources : lien reserve aux administrateurs generaux
	$roomId = isset($_GET['room']) ? filter_var($_GET['room'], FILTER_VALIDATE_INT) : false;
	if($roomId !== false && $roomId > 0 && SecuAccess::UserLevel(getUserName(), -1) >= 6){
		$grrUrl = rtrim((string) Settings::get("grr_url"), '/');
		$token = (string) Settings::get("tokenprivee");
		if($grrUrl == '' || $token == '')
			$lien = "Renseignez l'URL de GRR dans la configuration générale";
		else
			$lien = $grrUrl."/export/export".TABLE_PREFIX.hash('ripemd128',TABLE_PREFIX.$token).".xml";

		$CtnHook['hookEditRoom1'] .= "<h3>Module XML</h3>\n";
		$CtnHook['hookEditRoom1'] .= "<table><tr>";
		$CtnHook['hookEditRoom1'] .= "<td width='250'>Lien du fichier XML (toutes les ressources) </td>";
		$CtnHook['hookEditRoom1'] .= "<td> ".htmlspecialchars($lien, ENT_QUOTES, 'UTF-8')."</td>\n";
		$CtnHook['hookEditRoom1'] .= "</tr></table>";
	}

}


?>