<?php
include_once "inventoryforeignkey.php";
include_once "inventorydata.php";
include_once "dbmanger.php";
include_once "inventorytype.php";
class InventoryValues
{
	private $Id = 0;
	function getId()
	{
		return $this->Id;
	}
	function setId($Id)
	{
		$this->Id = floatval($Id);
	}
	private $InventoryTypeId = 0;
	function getInventoryTypeId()
	{
		return $this->InventoryTypeId;
	}
	function setInventoryTypeId($InventoryTypeId)
	{
		$this->InventoryTypeId = floatval($InventoryTypeId);
	}
	private $Name = "";
	function getName()
	{
		return $this->Name;
	}
	function setName($Name)
	{
		$this->Name = $Name;
	}
	private $Type = "";
	function getType()
	{
		return $this->Type;
	}
	function setType($Type)
	{
		$this->Type = $Type;
	}
	public function __construct($Id = null, $InventoryTypeId = null, $Name = null, $Type = null)
	{
		if ($Id != null) $this->setId($Id);
		if ($InventoryTypeId != null) $this->setInventoryTypeId($InventoryTypeId);
		if ($Name != null) $this->setName($Name);
		if ($Type != null) $this->setType($Type);
	}
	public function Equals(InventoryValues $var)
	{
		if ($this->Id != $var->getId()) return false;
		if ($this->InventoryTypeId != $var->getInventoryTypeId()) return false;
		if ($this->Name != $var->getName()) return false;
		if ($this->Type != $var->getType()) return false;
		return true;
	}
	public function AllIsSet()
	{
		if ($this->InventoryTypeId == 0) return false;
		if ($this->Name == "") return false;
		if ($this->Type == "") return false;
		return true;
	}
}
class InventoryValuesManger
{
	private function __construct()
	{
	}
	public static function Add(InventoryValues $Info)
	{
		if (!$Info->AllIsSet()) return false;
		if (!InventoryTypeManger::GetById($Info->getInventoryTypeId())) return false;
		$AllData = InventoryValuesManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("InventoryValues");
		$Insert = new InsertStatment();
		$Insert->Attach(ColumnName: 'null');
		$Insert->Attach(ColumnName: $Info->getInventoryTypeId());
		$Insert->Attach($Info->getName());
		$Insert->Attach($Info->getType());
		$Table->Insert($Insert);
		return true;
	}
	public static function Update(int $Id, InventoryValues $Info)
	{
		$OldData = InventoryValuesManger::GetById($Id);
		if (!$OldData) return false;
		$Condition = new Condition("Id", $Id);
		$Set = new SetStatment();
		if ($Info->getInventoryTypeId() != 0) $Set->Attach("InventoryTypeId", $Info->getInventoryTypeId());
		else $Info->setInventoryTypeId($OldData->getInventoryTypeId());
		if ($Info->getName() != "") $Set->Attach("Name", $Info->getName());
		else $Info->setName($OldData->getName());
		if ($Info->getType() != "") $Set->Attach("Type", $Info->getType());
		else $Info->setType($OldData->getType());
		if (!InventoryTypeManger::GetById($Info->getInventoryTypeId())) return false;
		$AllData = InventoryValuesManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("InventoryValues");
		$Table->Update($Condition, $Set);
		return true;
	}
	/**
	 * @return InventoryValues[]
	 */
	public static function GetAll(InventoryValues $Info = null)
	{
		$Result = [];
		$Condition = new Condition();
		if ($Info != null) {
			if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
			if ($Info->getInventoryTypeId() != 0) $Condition->Attach("InventoryTypeId", $Info->getInventoryTypeId());
			if ($Info->getName() != "") $Condition->Attach("Name", $Info->getName());
			if ($Info->getType() != "") $Condition->Attach("Type", $Info->getType());
		}
		$Table = new TableManger("InventoryValues");
		$AllData = $Table->GetAll($Condition);
		if (count($AllData) == 0) return false;
		foreach ($AllData as $Row) {
			array_push($Result, new InventoryValues($Row["Id"], $Row["InventoryTypeId"], $Row["Name"], $Row["Type"]));
		}
		return $Result;
	}
	/**
	 * @return InventoryValues
	 */
	public static function GetById(int $Id)
	{
		$AllData = InventoryValuesManger::GetAll(new InventoryValues($Id));
		if ($AllData == false) return false;
		return $AllData[0];
	}
	public static function Delete(InventoryValues $Info)
	{
		if (!InventoryValuesManger::GetAll($Info)) return false;
		$Condition = new Condition();
		if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
		if ($Info->getInventoryTypeId() != 0) $Condition->Attach("InventoryTypeId", $Info->getInventoryTypeId());
		if ($Info->getName() != "") $Condition->Attach("Name", $Info->getName());
		if ($Info->getType() != "") $Condition->Attach("Type", $Info->getType());
		$Table = new TableManger("InventoryValues");
		$Data = new InventoryData();
		$Data->setInventoryValueId($Info->getId());
		$AllData = InventoryDataManger::GetAll($Data);
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				InventoryDataManger::Delete(new InventoryData($Data->getId()));
			}
		}
		$Data = new InventoryForeignKey();
		$Data->setInventoryValueId($Info->getId());
		$AllData = InventoryForeignKeyManger::GetAll($Data);
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				InventoryForeignKeyManger::Delete(new InventoryForeignKey($Data->getId()));
			}
		}
		$Table->Delete($Condition);
		return true;
	}
}
