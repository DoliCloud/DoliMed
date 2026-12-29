<?php
/* Copyright (C) 2011 Laurent Destailleur  <eldy@users.sourceforge.net>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 * or see http://www.gnu.org/
 */

/**
 *      \file       htdocs/cabinetmed/class/cabinetmedcons.class.php
 *      \ingroup    cabinetmed
 *      \brief      Class is CRUD class file for consultations (Create/Read/Update/Delete)
 */

// Put here all includes required by your class file
require_once DOL_DOCUMENT_ROOT."/core/class/commonobject.class.php";
//require_once(DOL_DOCUMENT_ROOT."/societe/class/societe.class.php");
//require_once(DOL_DOCUMENT_ROOT."/product/class/product.class.php");


/**
 * Class of a consultation
 */
class CabinetmedCons extends CommonObject
{
	public $db;							//!< To store db handler
	public $error;							//!< To return error code (or message)
	public $errors=array();				//!< To return several error codes (or messages)

	public $element = 'cabinetmed_cons';			//!< Id that identify managed objects
	public $element_for_permission = 'cabinetmed';

	public $table_element = 'cabinetmed_cons';	//!< Name of table without prefix where object is stored

	public $ismultientitymanaged = 1;	// 0=No test on entity, 1=Test with field entity, 2=Test with link by societe

	public $id;
	public $ref;

	public $num_cheque;
	public $bank;


	// BEGIN MODULEBUILDER PROPERTIES
	/**
	 * @inheritdoc
	 * Array with all fields and their property. Do not use it as a static var. It may be modified by constructor.
	 */
	public $fields = array(
		"rowid" => array("type" => "integer", "label" => "TechnicalID", "picto" => "fa-file", "enabled" => "1", 'position' => 10, 'notnull' => 1, "visible" => "-1",),
		"entity" => array("type" => "integer", "label" => "Entity", "picto" => "fa-file", "enabled" => "1", 'position' => 15, 'notnull' => 1, "visible" => "-2", "default" => "1", "index" => "1",),
		"fk_soc" => array("type" => "integer:Societe:societe/class/societe.class.php", "label" => "ThirdParty", "picto" => "company", "enabled" => "1", 'position' => 20, 'notnull' => 0, "visible" => "-1", "css" => "maxwidth500 widthcentpercentminusxx", "csslist" => "tdoverflowmax150",),
		"datecons" => array("type" => "date", "label" => "Date", "picto" => "company", "enabled" => "1", 'position' => 25, 'notnull' => 1, "visible" => "-1",),
		"typepriseencharge" => array("type" => "varchar(8)", "label" => "TypePriseEnCharge", "picto" => "company", "enabled" => "1", 'position' => 30, 'notnull' => 0, "visible" => "-1",),
		"motifconsprinc" => array("type" => "varchar(64)", "label" => "MotifPrincipal", "picto" => "company", "enabled" => "1", 'position' => 35, 'notnull' => 0, "visible" => "-1",),
		"diaglesprinc" => array("type" => "varchar(64)", "label" => "DiagLesPrincipal", "picto" => "company", "enabled" => "1", 'position' => 40, 'notnull' => 0, "visible" => "-1",),
		"motifconssec" => array("type" => "text", "label" => "MotifSecondaires", "picto" => "company", "enabled" => "1", 'position' => 45, 'notnull' => 0, "visible" => "-1",),
		"diaglessec" => array("type" => "text", "label" => "DiagLesSecondaires", "picto" => "company", "enabled" => "1", 'position' => 50, 'notnull' => 0, "visible" => "-1",),
		"hdm" => array("type" => "text", "label" => "Hdm", "picto" => "company", "enabled" => "1", 'position' => 55, 'notnull' => 0, "visible" => "-1",),
		"examenclinique" => array("type" => "text", "label" => "Examenclinique", "picto" => "company", "enabled" => "1", 'position' => 60, 'notnull' => 0, "visible" => "-1",),
		"examenprescrit" => array("type" => "text", "label" => "Examenprescrit", "picto" => "company", "enabled" => "1", 'position' => 65, 'notnull' => 0, "visible" => "-1",),
		"traitementprescrit" => array("type" => "text", "label" => "TreatmentSugested", "picto" => "company", "enabled" => "1", 'position' => 70, 'notnull' => 0, "visible" => "-1",),
		"comment" => array("type" => "text", "label" => "Comment", "picto" => "company", "enabled" => "1", 'position' => 75, 'notnull' => 0, "visible" => "-1",),
		"typevisit" => array("type" => "varchar(8)", "label" => "TypeVisite", "picto" => "company", "enabled" => "1", 'position' => 80, 'notnull' => 1, "visible" => "-1",),
		"infiltration" => array("type" => "varchar(255)", "label" => "Infiltration", "picto" => "company", "enabled" => "1", 'position' => 85, 'notnull' => 0, "visible" => "-1",),
		"codageccam" => array("type" => "varchar(16)", "label" => "CodageCCAM", "picto" => "company", "enabled" => "1", 'position' => 90, 'notnull' => 0, "visible" => "-1",),
		"montant_cheque" => array("type" => "double(24,8)", "label" => "MontantCheque", "picto" => "company", "enabled" => "1", 'position' => 95, 'notnull' => 0, "visible" => "-1",),
		"montant_espece" => array("type" => "double(24,8)", "label" => "MontantEspece", "picto" => "company", "enabled" => "1", 'position' => 100, 'notnull' => 0, "visible" => "-1",),
		"montant_carte" => array("type" => "double(24,8)", "label" => "MontantCarte", "picto" => "company", "enabled" => "1", 'position' => 105, 'notnull' => 0, "visible" => "-1",),
		"montant_tiers" => array("type" => "double(24,8)", "label" => "MontantTiers", "picto" => "company", "enabled" => "1", 'position' => 110, 'notnull' => 0, "visible" => "-1",),
		"banque" => array("type" => "varchar(128)", "label" => "Banque", "picto" => "company", "enabled" => "1", 'position' => 115, 'notnull' => 0, "visible" => "-1",),
		"date_c" => array("type" => "datetime", "label" => "DateCreation", "picto" => "company", "enabled" => "1", 'position' => 120, 'notnull' => 1, "visible" => "-1",),
		"tms" => array("type" => "timestamp", "label" => "DateModification", "picto" => "company", "enabled" => "1", 'position' => 125, 'notnull' => 0, "visible" => "-1",),
		"fk_user" => array("type" => "integer:User:user/class/user.class.php", "label" => "CareGiver", "picto" => "company", "enabled" => "1", 'position' => 130, 'notnull' => 0, "visible" => "-1", "css" => "maxwidth500 widthcentpercentminusxx", "csslist" => "tdoverflowmax150",),
		"fk_user_creation" => array("type" => "integer:User:user/class/user.class.php", "label" => "UserCreation", "picto" => "company", "enabled" => "1", 'position' => 135, 'notnull' => 0, "visible" => "-1", "css" => "maxwidth500 widthcentpercentminusxx", "csslist" => "tdoverflowmax150",),
		"fk_user_m" => array("type" => "integer:User:user/class/user.class.php", "label" => "UserModification", "picto" => "company", "enabled" => "1", 'position' => 140, 'notnull' => 0, "visible" => "-1", "css" => "maxwidth500 widthcentpercentminusxx", "csslist" => "tdoverflowmax150",),
		"fk_agenda" => array("type" => "integer", "label" => "IDAgenda", "picto" => "company", "enabled" => "1", 'position' => 145, 'notnull' => 0, "visible" => "-1", "css" => "maxwidth500 widthcentpercentminusxx",),
	);
	public $rowid;
	public $entity;
	public $fk_soc;
	public $datecons;
	public $typepriseencharge;
	public $motifconsprinc;
	public $diaglesprinc;
	public $motifconssec;
	public $diaglessec;
	public $hdm;
	public $examenclinique;
	public $examenprescrit;
	public $traitementprescrit;
	public $comment;
	public $typevisit = 'CS';
	public $infiltration;
	public $banque;
	public $date_c;
	public $tms;
	public $fk_user;
	public $fk_user_creation;
	public $fk_user_m;
	public $fk_agenda;
	// END MODULEBUILDER PROPERTIES
	public $date_m;


	/**
	 *	Constructor
	 *
	 *  @param	DoliDB	$db		Database handler
	 */
	public function __construct($db)
	{
		$this->db = $db;
	}


	/**
	 *      Create object into database
	 *
	 *      @param	User	$user        	User that create
	 *      @param 	int		$notrigger	    0=launch triggers after, 1=disable triggers
	 *      @return int         			<0 if KO, Id of created object if OK
	 */
	public function create($user, $notrigger = 0)
	{
		$error=0;

		$now=dol_now();

		// Clean parameters
		if (isset($this->fk_soc)) $this->fk_soc=trim($this->fk_soc);
		if (isset($this->typepriseencharge)) $this->typepriseencharge=trim($this->typepriseencharge);
		if (isset($this->motifconsprinc)) $this->motifconsprinc=trim($this->motifconsprinc);
		if (isset($this->diaglesprinc)) $this->diagles=trim($this->diaglesprinc);
		if (isset($this->motifconssec)) $this->motifconssec=trim($this->motifconssec);
		if (isset($this->diaglessec)) $this->diaglessec=trim($this->diaglessec);
		if (isset($this->hdm)) $this->hdm=trim($this->hdm);
		if (isset($this->examenclinique)) $this->examenclinique=trim($this->examenclinique);
		if (isset($this->examenprescrit)) $this->examenprescrit=trim($this->examenprescrit);
		if (isset($this->traitementprescrit)) $this->traitementprescrit=trim($this->traitementprescrit);
		if (isset($this->comment)) $this->comment=trim($this->comment);
		if (isset($this->typevisit)) $this->typevisit=trim($this->typevisit);
		if (isset($this->infiltration)) $this->infiltration=trim($this->infiltration);
		if (isset($this->codageccam)) $this->codageccam=trim($this->codageccam);
		if (isset($this->montant_cheque)) $this->montant_cheque=trim($this->montant_cheque);
		if (isset($this->montant_espece)) $this->montant_espece=trim($this->montant_espece);
		if (isset($this->montant_carte)) $this->montant_carte=trim($this->montant_carte);
		if (isset($this->montant_tiers)) $this->montant_tiers=trim($this->montant_tiers);
		if (isset($this->banque)) $this->banque=trim($this->banque);


		// Check parameters
		// Put here code to add control on parameters values

		if (!isset($this->entity)) {
			$this->entity = 1;
		}

		// Insert request
		$sql = "INSERT INTO ".MAIN_DB_PREFIX."cabinetmed_cons(";
		$sql.= "entity,";
		$sql.= "fk_soc,";
		$sql.= "fk_user,";
		$sql.= "datecons,";
		$sql.= "date_c,";
		$sql.= "typepriseencharge,";
		$sql.= "motifconsprinc,";
		$sql.= "diaglesprinc,";
		$sql.= "motifconssec,";
		$sql.= "diaglessec,";
		$sql.= "hdm,";
		$sql.= "examenclinique,";
		$sql.= "examenprescrit,";
		$sql.= "traitementprescrit,";
		$sql.= "comment,";
		$sql.= "typevisit,";
		$sql.= "infiltration,";
		$sql.= "codageccam,";
		$sql.= "montant_cheque,";
		$sql.= "montant_espece,";
		$sql.= "montant_carte,";
		$sql.= "montant_tiers,";
		$sql.= "banque,";
		$sql.= "fk_agenda,";
		$sql.= "fk_user_creation";
		$sql.= ") VALUES (";
		$sql.= " ".((int) $this->entity).",";
		$sql.= " ".(! isset($this->fk_soc)?'NULL':"'".$this->fk_soc."'").",";
		$sql.= " ".((int) $user->id).",";
		$sql.= " ".(! isset($this->datecons) || dol_strlen($this->datecons)==0?'NULL':"'".$this->db->idate($this->datecons))."',";
		$sql.= " '".$this->db->idate($now)."',";
		$sql.= " ".(! isset($this->typepriseencharge)?'NULL':"'".$this->db->escape($this->typepriseencharge)."'").",";
		$sql.= " ".(! isset($this->motifconsprinc)?'NULL':"'".$this->db->escape($this->motifconsprinc)."'").",";
		$sql.= " ".(! isset($this->diaglesprinc)?'NULL':"'".$this->db->escape($this->diaglesprinc)."'").",";
		$sql.= " ".(! isset($this->motifconssec)?'NULL':"'".$this->db->escape($this->motifconssec)."'").",";
		$sql.= " ".(! isset($this->diaglessec)?'NULL':"'".$this->db->escape($this->diaglessec)."'").",";
		$sql.= " ".(! isset($this->hdm)?'NULL':"'".$this->db->escape($this->hdm)."'").",";
		$sql.= " ".(! isset($this->examenclinique)?'NULL':"'".$this->db->escape($this->examenclinique)."'").",";
		$sql.= " ".(! isset($this->examenprescrit)?'NULL':"'".$this->db->escape($this->examenprescrit)."'").",";
		$sql.= " ".(! isset($this->traitementprescrit)?'NULL':"'".$this->db->escape($this->traitementprescrit)."'").",";
		$sql.= " ".(! isset($this->comment)?'NULL':"'".$this->db->escape($this->comment)."'").",";
		$sql.= " ".(! isset($this->typevisit)?'NULL':"'".$this->db->escape($this->typevisit)."'").",";
		$sql.= " ".(! isset($this->infiltration)?'NULL':"'".$this->db->escape($this->infiltration)."'").",";
		$sql.= " ".(! isset($this->codageccam)?'NULL':"'".$this->db->escape($this->codageccam)."'").",";
		$sql.= " ".(! isset($this->montant_cheque)?'NULL':"'".$this->montant_cheque."'").",";
		$sql.= " ".(! isset($this->montant_espece)?'NULL':"'".$this->montant_espece."'").",";
		$sql.= " ".(! isset($this->montant_carte)?'NULL':"'".$this->montant_carte."'").",";
		$sql.= " ".(! isset($this->montant_tiers)?'NULL':"'".$this->montant_tiers."'").",";
		$sql.= " ".(! isset($this->banque)?'NULL':"'".$this->db->escape($this->banque)."'").",";
		$sql.= " ".(empty($this->fk_agenda)?'NULL':"'".$this->db->escape($this->fk_agenda)."'").",";
		$sql.= " ".(empty($this->fk_user_creation)?$user->id:"'".$this->db->escape($this->fk_user_creation)."'")."";
		$sql.= ")";

		$this->db->begin();

		dol_syslog(get_class($this)."::create", LOG_DEBUG);
		$resql=$this->db->query($sql);
		if (! $resql) { $error++; $this->errors[]="Error ".$this->db->lasterror(); }

		if (! $error) {
			$this->id = $this->db->last_insert_id(MAIN_DB_PREFIX."cabinetmed_cons");

			$result=$this->insertExtraFields();
			if ($result < 0) $error++;

			if (! $error && ! $notrigger) {
				// Uncomment this and change MYOBJECT to your own tag if you
				// want this action call a trigger.

				if (!$error && !$notrigger) {
					// Call trigger
					$result = $this->call_trigger('CABINETMED_OUTCOME_CREATE', $user);
					if ($result < 0) $error++;
					// End call triggers
				}
			}
		}

		// Commit or rollback
		if ($error) {
			foreach ($this->errors as $errmsg) {
				dol_syslog(get_class($this)."::create ".$errmsg, LOG_ERR);
				$this->error.=($this->error?', '.$errmsg:$errmsg);
			}
			$this->db->rollback();
			return -1*$error;
		} else {
			$this->db->commit();
			return $this->id;
		}
	}


	/**
	 *    Load object in memory from database
	 *
	 *    @param	int		$id         Id object
	 *    @return   int 				<0 if KO, >0 if OK
	 */
	public function fetch($id)
	{
		$sql = "SELECT";
		$sql.= " t.rowid,";
		$sql.= " t.entity,";
		$sql.= " t.fk_soc,";
		$sql.= " t.fk_user,";
		$sql.= " t.datecons,";
		$sql.= " t.typepriseencharge,";
		$sql.= " t.motifconsprinc,";
		$sql.= " t.diaglesprinc,";
		$sql.= " t.motifconssec,";
		$sql.= " t.diaglessec,";
		$sql.= " t.hdm,";
		$sql.= " t.examenclinique,";
		$sql.= " t.examenprescrit,";
		$sql.= " t.traitementprescrit,";
		$sql.= " t.comment,";
		$sql.= " t.typevisit,";
		$sql.= " t.infiltration,";
		$sql.= " t.codageccam,";
		$sql.= " t.montant_cheque,";
		$sql.= " t.montant_espece,";
		$sql.= " t.montant_carte,";
		$sql.= " t.montant_tiers,";
		$sql.= " t.banque,";
		$sql.= " t.fk_agenda,";
		$sql.= " t.date_c,";
		$sql.= " t.tms as date_m,";
		$sql.= " b.num_chq";
		$sql.= " FROM ".MAIN_DB_PREFIX."cabinetmed_cons as t";
		$sql.= " LEFT JOIN ".MAIN_DB_PREFIX."bank_url as bu ON bu.url_id = t.rowid AND bu.type='consultation'";
		$sql.= " LEFT JOIN ".MAIN_DB_PREFIX."bank as b ON b.rowid = bu.fk_bank";
		$sql.= " WHERE t.rowid = ".((int) $id);

		dol_syslog(get_class($this)."::fetch", LOG_DEBUG);
		$resql=$this->db->query($sql);
		if ($resql) {
			if ($this->db->num_rows($resql)) {
				$obj = $this->db->fetch_object($resql);

				$this->id    = $obj->rowid;
				$this->entity = (int) $obj->entity;

				$this->fk_soc = $obj->fk_soc;
				$this->fk_user = $obj->fk_user;
				$this->datecons = $this->db->jdate($obj->datecons);
				$this->typepriseencharge = $obj->typepriseencharge;
				$this->motifconsprinc = $obj->motifconsprinc;
				$this->diaglesprinc = $obj->diaglesprinc;
				$this->motifconssec = $obj->motifconssec;
				$this->diaglessec = $obj->diaglessec;
				$this->hdm = $obj->hdm;
				$this->examenclinique = $obj->examenclinique;
				$this->examenprescrit = $obj->examenprescrit;
				$this->traitementprescrit = $obj->traitementprescrit;
				$this->comment = $obj->comment;
				$this->typevisit = $obj->typevisit;
				$this->infiltration = $obj->infiltration;
				$this->codageccam = $obj->codageccam;
				$this->montant_cheque = $obj->montant_cheque;
				$this->montant_espece = $obj->montant_espece;
				$this->montant_carte = $obj->montant_carte;
				$this->montant_tiers = $obj->montant_tiers;
				$this->banque = $obj->banque;
				$this->fk_agenda = $obj->fk_agenda;
				$this->date_c = $this->db->jdate($obj->date_c);
				$this->date_m = $this->db->jdate($obj->date_m);
				$this->num_cheque = $obj->num_chq;

				// Retreive all extrafield
				// fetch optionals attributes and labels
				$this->fetch_optionals();
			}
			$this->db->free($resql);

			return 1;
		} else {
			$this->error="Error ".$this->db->lasterror();
			dol_syslog(get_class($this)."::fetch ".$this->error, LOG_ERR);
			return -1;
		}
	}

	/**
	 *    Load bank informations of payments if exists for consult
	 *
	 *    @return     int         <0 if KO, >0 if OK
	 */
	public function fetchBankId()
	{
		$this->bank=array();

		// Search if there is some bank lines

		$sql = "SELECT b.rowid, b.rappro, b.fk_account, b.fk_type, b.num_chq FROM ".MAIN_DB_PREFIX."bank_url as bu, ".MAIN_DB_PREFIX."bank as b";
		$sql.= " WHERE bu.url_id = ".$this->id." AND bu.type = 'consultation'";
		$sql.= " AND bu.fk_bank = b.rowid";
		dol_syslog(get_class($this)."::fetchBankId", LOG_DEBUG);
		$resql=$this->db->query($sql);
		if ($resql) {
			$num=$this->db->num_rows($resql);
			$i=0;
			while ($i < $num) {
				$obj=$this->db->fetch_object($resql);
				if ($obj) {
					$this->bank[$obj->fk_type]['bank_id']=$obj->rowid;
					$this->bank[$obj->fk_type]['rappro']=$obj->rappro;
					$this->bank[$obj->fk_type]['account_id']=$obj->fk_account;
					if ($obj->fk_type == 'CHQ') $this->num_cheque=$obj->num_chq;
				}
				$i++;
			}
			return 1;
		} else {
			$this->error=$this->db->lasterror();
			return -1;
		}
	}


	/**
	 *      Update database
	 *
	 *      @param	User	$user        	User that modify
	 *      @param  int		$notrigger	    0=launch triggers after, 1=disable triggers
	 *      @return int         			<0 if KO, >0 if OK
	 */
	public function update($user = null, $notrigger = 0)
	{
		$error=0;

		// Clean parameters

		if (isset($this->fk_soc)) $this->fk_soc=trim($this->fk_soc);
		if (isset($this->typepriseencharge)) $this->typepriseencharge=trim($this->typepriseencharge);
		if (isset($this->motifconsprinc)) $this->motifconsprinc=trim($this->motifconsprinc);
		if (isset($this->diaglesprinc)) $this->diaglesprinc=trim($this->diaglesprinc);
		if (isset($this->motifconssec)) $this->motifconssec=trim($this->motifconssec);
		if (isset($this->diaglessec)) $this->diaglessec=trim($this->diaglessec);
		if (isset($this->hdm)) $this->hdm=trim($this->hdm);
		if (isset($this->examenclinique)) $this->examenclinique=trim($this->examenclinique);
		if (isset($this->examenprescrit)) $this->examenprescrit=trim($this->examenprescrit);
		if (isset($this->traitementprescrit)) $this->traitementprescrit=trim($this->traitementprescrit);
		if (isset($this->comment)) $this->comment=trim($this->comment);
		if (isset($this->typevisit)) $this->typevisit=trim($this->typevisit);
		if (isset($this->infiltration)) $this->infiltration=trim($this->infiltration);
		if (isset($this->codageccam)) $this->codageccam=trim($this->codageccam);
		if (isset($this->montant_cheque)) $this->montant_cheque=trim($this->montant_cheque);
		if (isset($this->montant_espece)) $this->montant_espece=trim($this->montant_espece);
		if (isset($this->montant_carte)) $this->montant_carte=trim($this->montant_carte);
		if (isset($this->montant_tiers)) $this->montant_tiers=trim($this->montant_tiers);
		if (isset($this->banque)) $this->banque=trim($this->banque);


		// Check parameters
		// Put here code to add control on parameters values

		// Update request
		$sql = "UPDATE ".MAIN_DB_PREFIX."cabinetmed_cons SET";
		if (!empty($this->entity)) {
			$sql.= " entity=".((int) $this->entity).",";
		}
		$sql.= " fk_soc=".(isset($this->fk_soc)?$this->fk_soc:"null").",";
		$sql.= " datecons=".(dol_strlen($this->datecons)!=0 ? "'".$this->db->idate($this->datecons)."'" : 'null').",";
		$sql.= " typepriseencharge=".(isset($this->typepriseencharge)?"'".$this->db->escape($this->typepriseencharge)."'":"null").",";
		$sql.= " motifconsprinc=".(isset($this->motifconsprinc)?"'".$this->db->escape($this->motifconsprinc)."'":"null").",";
		$sql.= " diaglesprinc=".(isset($this->diaglesprinc)?"'".$this->db->escape($this->diaglesprinc)."'":"null").",";
		$sql.= " motifconssec=".(isset($this->motifconssec)?"'".$this->db->escape($this->motifconssec)."'":"null").",";
		$sql.= " diaglessec=".(isset($this->diaglessec)?"'".$this->db->escape($this->diaglessec)."'":"null").",";
		$sql.= " hdm=".(isset($this->hdm)?"'".$this->db->escape($this->hdm)."'":"null").",";
		$sql.= " examenclinique=".(isset($this->examenclinique)?"'".$this->db->escape($this->examenclinique)."'":"null").",";
		$sql.= " examenprescrit=".(isset($this->examenprescrit)?"'".$this->db->escape($this->examenprescrit)."'":"null").",";
		$sql.= " traitementprescrit=".(isset($this->traitementprescrit)?"'".$this->db->escape($this->traitementprescrit)."'":"null").",";
		$sql.= " comment=".(isset($this->comment)?"'".$this->db->escape($this->comment)."'":"null").",";
		$sql.= " typevisit=".(isset($this->typevisit)?"'".$this->db->escape($this->typevisit)."'":"null").",";
		$sql.= " infiltration=".(isset($this->infiltration)?"'".$this->db->escape($this->infiltration)."'":"null").",";
		$sql.= " codageccam=".(isset($this->codageccam)?"'".$this->db->escape($this->codageccam)."'":"null").",";
		$sql.= " montant_cheque=".(isset($this->montant_cheque)?$this->montant_cheque:"null").",";
		$sql.= " montant_espece=".(isset($this->montant_espece)?$this->montant_espece:"null").",";
		$sql.= " montant_carte=".(isset($this->montant_carte)?$this->montant_carte:"null").",";
		$sql.= " montant_tiers=".(isset($this->montant_tiers)?$this->montant_tiers:"null").",";
		$sql.= " banque=".(isset($this->banque)?"'".$this->db->escape($this->banque)."'":"null").",";
		$sql.= " fk_agenda=".((! empty($this->fk_agenda))?"'".$this->db->escape($this->fk_agenda)."'":"null")."";
		// date_c must not be edited by an update
		// tms is modified automatically

		$sql.= " WHERE rowid=".((int) $this->id);

		$this->db->begin();

		dol_syslog(get_class($this)."::update", LOG_DEBUG);
		$resql = $this->db->query($sql);
		if (! $resql) { $error++; $this->errors[]="Error ".$this->db->lasterror(); }

		if (! $error) {
			$result=$this->insertExtraFields();
			if ($result < 0) {
				$error++;
			}
		}

		// Commit or rollback
		if ($error) {
			foreach ($this->errors as $errmsg) {
				dol_syslog(get_class($this)."::update ".$errmsg, LOG_ERR);
				$this->error.=($this->error?', '.$errmsg:$errmsg);
			}
			$this->db->rollback();
			return -1*$error;
		} else {
			$this->db->commit();
			return 1;
		}
	}


	/**
	 *   Delete object in database
	 *
	 *	 @param      User	$user        	User that delete
	 *   @param      int	$notrigger	    0=launch triggers after, 1=disable triggers
	 *	 @return	 int					<0 if KO, >0 if OK
	 */
	public function delete($user, $notrigger = 0)
	{
		$error=0;

		$this->db->begin();

		// Search if there are bank lines
		$bid=0;
		$sql = "SELECT b.rowid FROM ".MAIN_DB_PREFIX."bank_url as bu, ".MAIN_DB_PREFIX."bank as b";
		$sql.= " WHERE bu.url_id = ".((int) $this->id)." AND type = 'consultation'";
		$sql.= " AND bu.fk_bank = b.rowid";
		dol_syslog($sql);
		$resql=$this->db->query($sql);
		if ($resql) {
			while ($obj = $this->db->fetch_object($resql)) {
				$bid=$obj->rowid;
				if (!$bid) {
					continue;
				}
				$bankaccountline = new AccountLine($this->db);
				$result = $bankaccountline->fetch($bid);
				if ($result <= 0) {
					$error++;
					$this->error = $bankaccountline->error;
					break;
				}
				$result = $bankaccountline->delete($user);
				if ($result <= 0) {
					$error++;
					$this->error = $bankaccountline->error;
					break;
				}
			}
			$this->db->free($resql);
		} else {
			$error++;
			$this->error = $this->db->lasterror();
		}

		if (!$error) {
			$sql = "DELETE FROM ".MAIN_DB_PREFIX."cabinetmed_cons";
			$sql.= " WHERE rowid=".((int) $this->id);

			dol_syslog(get_class($this)."::delete sql=".$sql);
			$resql = $this->db->query($sql);
			if (! $resql) { $error++; $this->errors[]="Error ".$this->db->lasterror(); }
		}

		// Commit or rollback
		if ($error) {
			foreach ($this->errors as $errmsg) {
				dol_syslog(get_class($this)."::delete ".$errmsg, LOG_ERR);
				$this->error.=($this->error?', '.$errmsg:$errmsg);
			}
			$this->db->rollback();
			return -1*$error;
		} else {
			$this->db->commit();
			return 1;
		}
	}



	/**
	 *	Load an object from its id and create a new one in database
	 *
	 *	@param		int		$fromid     	Id of object to clone
	 * 	@return		int						New id of clone
	 */
	public function createFromClone($fromid)
	{
		global $user;

		$error=0;

		$object=new CabinetmedCons($this->db);

		$this->db->begin();

		// Load source object
		$object->fetch($fromid);
		$object->id=0;
		$object->statut=0;
		$object->status=0;

		// Clear fields
		// ...

		// Create clone
		$result=$object->create($user);

		// Other options
		if ($result < 0) {
			$this->error=$object->error;
			$error++;
		}

		if (! $error) {
		}

		// End
		if (! $error) {
			$this->db->commit();
			return $object->id;
		} else {
			$this->db->rollback();
			return -1;
		}
	}


	/**
	 *	Initialise object with example values
	 *	id must be 0 if object instance is a specimen.
	 *
	 *	 @return	void
	 */
	public function initAsSpecimen()
	{
		$this->id=0;

		$now=dol_now();

		$this->fk_soc='1';
		$this->datecons=$now;
		$this->typepriseencharge='CMU';
		$this->motifconsprinc='AAAPRINC';
		$this->diaglesprinc='AAAPRINC';
		$this->motifconssec='AAASEC';
		$this->diaglessec='AAASEC';
		$this->examenclinique='Examen clinique';
		$this->examenprescrit='Examen prescrit';
		$this->traitementprescrit='Traitement prescrit';
		$this->comment='Commentaire';
		$this->typevisit='CCAM';
		$this->infiltration='Genou';
		$this->codageccam='NZLB001';
		$this->montant_cheque='50';
		$this->montant_espece='';
		$this->montant_carte='';
		$this->montant_tiers='';
		$this->banque='Crédit agricol';
		$this->fk_agenda=0;
		$this->date_c=$now-3600*24;
		$this->date_m=$now;
	}


	/**
	 *      Return a link on thirdparty (with picto)
	 *
	 *      @param	int		$withpicto      Inclut le picto dans le lien (0=No picto, 1=Inclut le picto dans le lien, 2=Picto seul)
	 *      @param  string	$more           Add more param on url
	 *      @return string          		String with URL
	 */
	public function getNomUrl($withpicto = 0, $more = '')
	{
		global $langs;

		$result='';
		$lien=$lienfin='';

		$lien = '<a href="'.dol_buildpath('/cabinetmed/consultations.php', 1).'?socid='.$this->fk_soc.'&id='.$this->id.'&action=edit&token='.newToken();
		if ($more) $lien.=$more;
		// Add type of canvas
		$lien.=(!empty($this->canvas)?'&amp;canvas='.$this->canvas:'').'">';
		$lienfin='</a>';

		if ($withpicto) $result.=($lien.img_object($langs->trans("Consultation").': '.sprintf('%08d', $this->id), 'briefcase-medical').$lienfin);
		if ($withpicto && $withpicto != 2) $result.=' ';
		$result.=$lien.sprintf('%08d', $this->id).$lienfin;

		return $result;
	}


	/**
	 *   Charge indicateurs this->nb de tableau de bord
	 *
	 *   @return     int         <0 si ko, >0 si ok
	 */
	public function loadStateBoard()
	{
		global $conf;

		$this->nb=array();

		$sql = "SELECT count(c.rowid) as nb";
		$sql.= " FROM ".MAIN_DB_PREFIX."cabinetmed_cons as c";
		$sql.= " WHERE c.entity IN (".getEntity('cabinetmed_cons').")";

		$resql = $this->db->query($sql);
		if ($resql) {
			while ($obj = $this->db->fetch_object($resql)) {
				$this->nb["Cabinetmedcons"] = $obj->nb;
			}

			$this->db->free($resql);

			$sql2 = "SELECT count(rowid) as nb";
			$sql2 .= " FROM ".MAIN_DB_PREFIX."societe as s WHERE s.canvas = 'patient@cabinetmed'";
			$sql2 .= " AND s.entity IN (".getEntity('societe').")";

			$resql2 = $this->db->query($sql2);
			if ($resql2) {
				while ($obj = $this->db->fetch_object($resql2)) {
					$this->nb["Patients"] = $obj->nb;
				}
			} else {
				dol_print_error($this->db);
				$this->error = $this->db->lasterror();
				return -1;
			}

			$this->db->free($resql2);
			return 1;
		} else {
			dol_print_error($this->db);
			$this->error = $this->db->lasterror();
			return -1;
		}
	}


	/**
	 *	Return status label of Order
	 *
	 *	@param      int		$mode       0=libelle long, 1=libelle court, 2=Picto + Libelle court, 3=Picto, 4=Picto + Libelle long, 5=Libelle court + Picto
	 *	@return     string      		Libelle
	 */
	public function getLibStatut($mode)
	{
		return $this->LibStatut(1, $mode);
	}

	// phpcs:disable PEAR.NamingConventions.ValidFunctionName.ScopeNotCamelCaps
	/**
	 *	Return label of status
	 *
	 *	@param		int		$statut      	  Id statut
	 *	@param      int		$mode        	  0=libelle long, 1=libelle court, 2=Picto + Libelle court, 3=Picto, 4=Picto + Libelle long, 5=Libelle court + Picto
	 *  @return     string					  Label of status
	 */
	public function LibStatut($statut, $mode)
	{
		// phpcs:enable
		return '';
	}
}
