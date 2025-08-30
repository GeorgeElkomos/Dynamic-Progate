<?php
include_once "dbmanger.php";
include_once "inventoryvalues.php";
class InventoryForeignKey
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
	private $InventoryValueId = 0;
	function getInventoryValueId()
	{
		return $this->InventoryValueId;
	}
	function setInventoryValueId($InventoryValueId)
	{
		$this->InventoryValueId = floatval($InventoryValueId);
	}
	private $Value = "";
	function getValue()
	{
		return $this->Value;
	}
	function setValue($Value)
	{
		$this->Value = $Value;
	}
	public function __construct($Id = null, $InventoryValueId = null, $Value = null)
	{
		if ($Id != null) $this->setId($Id);
		if ($InventoryValueId != null) $this->setInventoryValueId($InventoryValueId);
		if ($Value != null) $this->setValue($Value);
	}
	public function Equals(InventoryForeignKey $var)
	{
		if ($this->Id != $var->getId()) return false;
		if ($this->InventoryValueId != $var->getInventoryValueId()) return false;
		if ($this->Value != $var->getValue()) return false;
		return true;
	}
	public function AllIsSet()
	{
		if ($this->InventoryValueId == 0) return false;
		if ($this->Value == "") return false;
		return true;
	}
}
class InventoryForeignKeyManger
{
	private function __construct()
	{
	}
	public static function Add(InventoryForeignKey $Info)
	{
		if (!$Info->AllIsSet()) return false;
		if (!InventoryValuesManger::GetById($Info->getInventoryValueId())) return false;
		$AllData = InventoryForeignKeyManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("InventoryForeignKey");
		$Insert = new InsertStatment();
		$Insert->Attach('null');
		$Insert->Attach($Info->getInventoryValueId());
		$Insert->Attach($Info->getValue());
		$Table->Insert($Insert);
		return true;
	}
	public static function Update(int $Id, InventoryForeignKey $Info)
	{
		$OldData = InventoryForeignKeyManger::GetById($Id);
		if (!$OldData) return false;
		$Condition = new Condition("Id", $Id);
		$Set = new SetStatment();
		if ($Info->getInventoryValueId() != 0) $Set->Attach("InventoryValueId", $Info->getInventoryValueId());
		else $Info->setInventoryValueId($OldData->getInventoryValueId());
		if ($Info->getValue() != "") $Set->Attach("Value", $Info->getValue());
		else $Info->setValue($OldData->getValue());
		if (!InventoryValuesManger::GetById($Info->getInventoryValueId())) return false;
		$AllData = InventoryForeignKeyManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("InventoryForeignKey");
		$Table->Update($Condition, $Set);
		return true;
	}
	/**
	 * @return InventoryForeignKey[]
	 */
	public static function GetAll(InventoryForeignKey $Info = null)
	{
		$Result = [];
		$Condition = new Condition();
		if ($Info != null) {
			if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
			if ($Info->getInventoryValueId() != 0) $Condition->Attach("InventoryValueId", $Info->getInventoryValueId());
			if ($Info->getValue() != "") $Condition->Attach("Value", $Info->getValue());
		}
		$Table = new TableManger("InventoryForeignKey");
		$AllData = $Table->GetAll($Condition);
		if (count($AllData) == 0) return false;
		foreach ($AllData as $Row) {
			array_push($Result, new InventoryForeignKey($Row["Id"], $Row["InventoryValueId"], $Row["Value"]));
		}
		return $Result;
	}
	/**
	 * @return InventoryForeignKey
	 */
	public static function GetById(int $Id)
	{ 
		$AllData = InventoryForeignKeyManger::GetAll(new InventoryForeignKey($Id));
		if ($AllData == false) return false;
		return $AllData[0];
	}
	public static function Delete(InventoryForeignKey $Info)
	{
		if (!InventoryForeignKeyManger::GetAll($Info)) return false;
		$Condition = new Condition();
		if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
		if ($Info->getInventoryValueId() != 0) $Condition->Attach("InventoryValueId", $Info->getInventoryValueId());
		if ($Info->getValue() != "") $Condition->Attach("Value", $Info->getValue());
		$Table = new TableManger("InventoryForeignKey");
		$Table->Delete($Condition);
		return true;
	}
}
