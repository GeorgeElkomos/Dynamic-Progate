<?php
include_once "dbmanger.php";
include_once "inventoryvalues.php";
include_once "inventory.php";
class InventoryData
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
	private $InventoryId = 0;
	function getInventoryId()
	{
		return $this->InventoryId;
	}
	function setInventoryId($InventoryId)
	{
		$this->InventoryId = floatval($InventoryId);
	}
	private $Data = "";
	function getData()
	{
		return $this->Data;
	}
	function setData($Data)
	{
		$this->Data = $Data;
	}
	public function __construct($Id = null, $InventoryValueId = null, $InventoryId = null, $Data = null)
	{
		if ($Id != null) $this->setId($Id);
		if ($InventoryValueId != null) $this->setInventoryValueId($InventoryValueId);
		if ($InventoryId != null) $this->setInventoryId($InventoryId);
		if ($Data != null) $this->setData($Data);
	}
	public function Equals(InventoryData $var)
	{
		if ($this->Id != $var->getId()) return false;
		if ($this->InventoryValueId != $var->getInventoryValueId()) return false;
		if ($this->InventoryId != $var->getInventoryId()) return false;
		if ($this->Data != $var->getData()) return false;
		return true;
	}
	public function AllIsSet()
	{
		if ($this->InventoryValueId == 0) return false;
		if ($this->InventoryId == 0) return false;
		if ($this->Data == "") return false;
		return true;
	}
}
class InventoryDataManger
{
	private function __construct()
	{
	}
	public static function Add(InventoryData $Info)
	{
		if (!$Info->AllIsSet()) return false;
		if (!InventoryValuesManger::GetById($Info->getInventoryValueId())) return false;
		if (!InventoryManger::GetById($Info->getInventoryId())) return false;
		$AllData = InventoryDataManger::GetAll();
		$LastId = 0;
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
				$LastId = $Data->getId();
			}
		}
		$Table = new TableManger(TableName: "InventoryData");
		$Insert = new InsertStatment();
		$Insert->Attach('null');
		$Insert->Attach($Info->getInventoryValueId());
		$Insert->Attach($Info->getInventoryId());
		$Insert->Attach($Info->getData());
		$Table->Insert($Insert);
		return true;
	}
	public static function Update(int $Id, InventoryData $Info)
	{
		$OldData = InventoryDataManger::GetById($Id);
		if (!$OldData) return false;
		$Condition = new Condition("Id", $Id);
		$Set = new SetStatment();
		if ($Info->getInventoryValueId() != 0) $Set->Attach("InventoryValueId", $Info->getInventoryValueId());
		else $Info->setInventoryValueId($OldData->getInventoryValueId());
		if ($Info->getInventoryId() != 0) $Set->Attach("InventoryId", $Info->getInventoryId());
		else $Info->setInventoryId($OldData->getInventoryId());
		if ($Info->getData() != "") $Set->Attach("Data", $Info->getData());
		else $Info->setData($OldData->getData());
		if (!InventoryValuesManger::GetById($Info->getInventoryValueId())) return false;
		if (!InventoryManger::GetById($Info->getInventoryId())) return false;
		$AllData = InventoryDataManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("InventoryData");
		$Table->Update($Condition, $Set);
		return true;
	}
	/**
	 * @return InventoryData[]
	 */
	public static function GetAll(InventoryData $Info = null)
	{
		$Result = [];
		$Condition = new Condition();
		if ($Info != null) {
			if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
			if ($Info->getInventoryValueId() != 0) $Condition->Attach("InventoryValueId", $Info->getInventoryValueId());
			if ($Info->getInventoryId() != 0) $Condition->Attach("InventoryId", $Info->getInventoryId());
			if ($Info->getData() != "") $Condition->Attach("Data", $Info->getData());
		}
		$Table = new TableManger("InventoryData");
		$AllData = $Table->GetAll($Condition);
		if (count($AllData) == 0) return false;
		foreach ($AllData as $Row) {
			array_push($Result, new InventoryData($Row["Id"], $Row["InventoryValueId"], $Row["InventoryId"], $Row["Data"]));
		}
		return $Result;
	}
	/**
	 * @return InventoryData
	 */
	public static function GetById(int $Id)
	{
		$AllData = InventoryDataManger::GetAll(new InventoryData($Id));
		if ($AllData == false) return false;
		return $AllData[0];
	}
	public static function Delete(InventoryData $Info)
	{
		if (!InventoryDataManger::GetAll($Info)) return false;
		$Condition = new Condition();
		if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
		if ($Info->getInventoryValueId() != 0) $Condition->Attach("InventoryValueId", $Info->getInventoryValueId());
		if ($Info->getInventoryId() != 0) $Condition->Attach("InventoryId", $Info->getInventoryId());
		if ($Info->getData() != "") $Condition->Attach("Data", $Info->getData());
		$Table = new TableManger("InventoryData");
		$Table->Delete($Condition);
		return true;
	}
}
