<?php
include_once "inventoryvalues.php";
include_once "inventory.php";
include_once "dbmanger.php";
class InventoryType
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
	private $Name = "";
	function getName()
	{
		return $this->Name;
	}
	function setName($Name)
	{
		$this->Name = $Name;
	}
	public function __construct($Id = null, $Name = null)
	{
		if ($Id != null) $this->setId($Id);
		if ($Name != null) $this->setName($Name);
	}
	public function Equals(InventoryType $var)
	{
		if ($this->Name != $var->getName()) return false;
		return true;
	}
	public function AllIsSet()
	{
		if ($this->Name == "") return false;
		return true;
	}
}
class InventoryTypeManger
{
	private function __construct()
	{
	}
	public static function Add(InventoryType $Info)
	{
		if (!$Info->AllIsSet()) return false;
		$AllData = InventoryTypeManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Data->Equals($Info)) return false;
			}
		}
		$Table = new TableManger("InventoryType");
		$Insert = new InsertStatment();
		$Insert->Attach('null');
		$Insert->Attach($Info->getName());
		$Table->Insert($Insert);
		return true;
	}
	public static function Update(int $Id, InventoryType $Info)
	{
		$OldData = InventoryTypeManger::GetById($Id);
		if (!$OldData) return false;
		$Condition = new Condition("Id", $Id);
		$Set = new SetStatment();
		if ($Info->getName() != "") $Set->Attach("Name", $Info->getName());
		else $Info->setName($OldData->getName());
		$AllData = InventoryTypeManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("InventoryType");
		$Table->Update($Condition, $Set);
		return true;
	}
	/**
	 * @return InventoryType[]
	 */
	public static function GetAll(InventoryType $Info = null)
	{
		$Result = [];
		$Condition = new Condition();
		if ($Info != null) {
			if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
			if ($Info->getName() != "") $Condition->Attach("Name", $Info->getName());
		}
		$Table = new TableManger("InventoryType");
		$AllData = $Table->GetAll($Condition);
		if (count($AllData) == 0) return false;
		foreach ($AllData as $Row) {
			array_push($Result, new InventoryType($Row["Id"], $Row["Name"]));
		}
		return $Result;
	}
	/**
	 * @return InventoryType
	 */
	public static function GetById(int $Id)
	{
		$AllData = InventoryTypeManger::GetAll(new InventoryType($Id));
		if ($AllData == false) return false;
		return $AllData[0];
	}
	public static function Delete(InventoryType $Info)
	{
		if (!InventoryTypeManger::GetAll($Info)) return false;
		$Condition = new Condition();
		if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
		if ($Info->getName() != "") $Condition->Attach("Name", $Info->getName());
		$Table = new TableManger("InventoryType");
		$Data = new Inventory();
		$Data->setTypeId($Info->getId());
		$AllData = InventoryManger::GetAll($Data);
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				InventoryManger::Delete(new Inventory($Data->getId()));
			}
		}
		$Data = new InventoryValues();
		$Data->setInventoryTypeId($Info->getId());
		$AllData = InventoryValuesManger::GetAll($Data);
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				InventoryValuesManger::Delete(new InventoryValues($Data->getId()));
			}
		}
		$Table->Delete($Condition);
		return true;
	}
}
