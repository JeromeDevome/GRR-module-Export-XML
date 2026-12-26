<?php

/**
 * xml.class.php
 * Permet l'exportation des ressources au format ics
 * Dernière modification : $Date: 2023-01-29 17:00$
 * @author    JeromeB
 * @copyright Copyright 2003-2018 Team DEVOME - JeromeB
 * @link      http://www.gnu.org/licenses/licenses.html
 *
 * Module sous licence
 *
 * Code licence : 74a2caebedf707ae091745198a9d47ed
 */

class XML{

	/* Echappe les caracteres speciaux (& < >) pour que le fichier XML soit valide */
	private static function Texte($s) {
		return htmlspecialchars((string) $s, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED, 'UTF-8');
	}


	public static function Generation ($domaine, $ressource = 0) {

		$areaId = filter_var($domaine, FILTER_VALIDATE_INT);
		if ($areaId === false || $areaId < 1)
			return false;

		// Sans jeton prive, le nom du fichier serait devinable
		$token = (string) Settings::get("tokenprivee");
		if ($token == '')
		{
			error_log("XML export failed: tokenprivee is empty");
			return false;
		}

		$exportDir = dirname(__DIR__, 3).DIRECTORY_SEPARATOR."export";
		if (!is_dir($exportDir) && !@mkdir($exportDir, 0755, true) && !is_dir($exportDir))
		{
			error_log("XML export failed: unable to create directory ".$exportDir);
			return false;
		}

		$temp = time();
		$result = grr_sql_query("SELECT * FROM ".TABLE_PREFIX."_entry WHERE end_time > ?;", "i", array($temp));
		if (!$result)
		{
			error_log("XML export failed: unable to query reservations");
			return false;
		}
		
		$export = "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\n"; 
		$export.="<RESERVATIONS>";
		$export.="<versionModule>1.0</versionModule>";
		
		while($row = mysqli_fetch_array($result)){
		
		
			$beneficiaire = grr_sql_query("SELECT * FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?;", "s", array($row['beneficiaire']));
			if (!$beneficiaire)
			{
				error_log("XML export failed: unable to query reservation beneficiary");
				return false;
			}
			$beneficiaire = mysqli_fetch_array($beneficiaire);
		
			$salle = grr_sql_query("SELECT * FROM ".TABLE_PREFIX."_room WHERE id = ? LIMIT 1;", "i", array((int) $row['room_id']));
			if (!$salle)
			{
				error_log("XML export failed: unable to query reservation room");
				return false;
			}
			$salle = mysqli_fetch_array($salle);
		
				$export.="<RESERVATION>";
		
					$groupe = $row['beneficiaire'];
					$nom = $beneficiaire['nom'] ?? '';
					$prenom = $beneficiaire['prenom'] ?? '';
					$arrive = date('d/m/Y', $row['start_time']).' '.date('H:i', $row['start_time']);
					$depart = date('d/m/Y', $row['end_time']).' '.date('H:i', $row['end_time']);
		
					$export.="<groupe>".self::Texte($groupe)."</groupe>";
					$export.="<ressource>".self::Texte($salle['room_name'] ?? '')."</ressource>";
					$export.="<description>".self::Texte($row['description'])."</description>";
					$export.="<nom>".self::Texte($nom)."</nom>";
					$export.="<prenom>".self::Texte($prenom)."</prenom>";
					$export.="<arrivee>{$arrive}</arrivee>";
					$export.="<depart>{$depart}</depart>";
		
				$export.="</RESERVATION>";
			
		}
		$export.="</RESERVATIONS>";
		
		//file_put_contents("export.xml", $export);
		//echo "<a href='export.xml' target='_blank'>Export database as XML</a>";
		$cleFichier = hash('ripemd128',TABLE_PREFIX.$token);

		$txt_file = $exportDir.DIRECTORY_SEPARATOR."export".TABLE_PREFIX.$cleFichier.".xml";
		if (file_put_contents($txt_file, $export, LOCK_EX) === false)
		{
			error_log("XML export failed: unable to write file ".$txt_file);
			return false;
		}

		return true;
	}


}

?>