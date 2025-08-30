<?php
include_once "inventorydata.php";
include_once "dbmanger.php";
include_once "inventorytype.php";
class Inventory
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
	private $TypeId = 0;
	function getTypeId()
	{
		return $this->TypeId;
	}
	function setTypeId($TypeId)
	{
		$this->TypeId = floatval($TypeId);
	}
	private $Stock = 0;
	function getStock()
	{
		return $this->Stock;
	}
	public $StockIsZero = false;
	function setStock($Stock)
	{
		if ($Stock == 0) {
			$this->StockIsZero = true;
		}
		$this->Stock = floatval($Stock);
	}
	private $StoreNumber = 0;
	function getStoreNumber()
	{
		return $this->StoreNumber;
	}
	function setStoreNumber($StoreNumber)
	{
		$this->StoreNumber = floatval($StoreNumber);
	}
	public function __construct($Id = null, $TypeId = null, $Stock = null, $StoreNumber = null)
	{
		if ($Id != null) $this->setId($Id);
		if ($TypeId != null) $this->setTypeId($TypeId);
		if ($Stock != null) $this->setStock($Stock);
		if ($StoreNumber != null) $this->setStoreNumber($StoreNumber);
	}
	public function Equals(Inventory $var)
	{
		if ($this->Id != $var->getId()) return false;
		if ($this->TypeId != $var->getTypeId()) return false;
		if ($this->Stock != $var->getStock()) return false;
		if ($this->StoreNumber != $var->getStoreNumber()) return false;
		return true;
	}
	public function AllIsSet()
	{
		if ($this->TypeId == 0) return false;
		if ($this->StoreNumber == 0) return false;
		return true;
	}
}
class InventoryManger
{
	private function __construct()
	{
	}
	public static function Add(Inventory $Info)
	{
		if (!$Info->AllIsSet()) return false;
		if (!InventoryTypeManger::GetById($Info->getTypeId())) return false;
		$AllData = InventoryManger::GetAll();
		$LastId = 0;
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
				$LastId = $Data->getId();
			}
		}
		$Table = new TableManger("Inventory");
		$Insert = new InsertStatment();
		$Insert->Attach("null");
		$Insert->Attach($Info->getTypeId());
		$Insert->Attach($Info->getStock());
		$Insert->Attach($Info->getStoreNumber());
		$Table->Insert($Insert);
		return true;
	}
	public static function Update(int $Id, Inventory $Info)
	{
		$OldData = InventoryManger::GetById($Id);
		if (!$OldData) return false;
		$Condition = new Condition("Id", $Id);
		$Set = new SetStatment();
		if ($Info->getTypeId() != 0) $Set->Attach("TypeId", $Info->getTypeId());
		else $Info->setTypeId($OldData->getTypeId());
		if ($Info->getStock() != 0) $Set->Attach("Stock", $Info->getStock());
		else if ($Info->StockIsZero) $Set->Attach("Stock", $Info->getStock());
		else $Info->setStock($OldData->getStock());
		if ($Info->getStoreNumber() != 0) $Set->Attach("StoreNumber", $Info->getStoreNumber());
		else $Info->setStoreNumber($OldData->getStoreNumber());
		if (!InventoryTypeManger::GetById($Info->getTypeId())) return false;
		$AllData = InventoryManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($Info->Equals($Data)) return false;
			}
		}
		$Table = new TableManger("Inventory");
		$Table->Update($Condition, $Set);
		return true;
	}
	/**
	 * @return Inventory[]
	 */
	public static function GetAll(Inventory $Info = null)
	{
		$Result = [];
		$Condition = new Condition();
		if ($Info != null) {
			if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
			if ($Info->getTypeId() != 0) $Condition->Attach("TypeId", $Info->getTypeId());
			if ($Info->getStock() != 0) $Condition->Attach("Stock", $Info->getStock());
			if ($Info->getStoreNumber() != 0) $Condition->Attach("StoreNumber", $Info->getStoreNumber());
		}
		$Table = new TableManger("Inventory");
		$AllData = $Table->GetAll($Condition);
		if (count($AllData) == 0) return false;
		foreach ($AllData as $Row) {
			array_push($Result, new Inventory($Row["Id"], $Row["TypeId"], $Row["Stock"], $Row["StoreNumber"]));
		}
		return $Result;
	}
	/**
	 * @return Inventory
	 */
	public static function GetById(int $Id)
	{
		$AllData = InventoryManger::GetAll(new Inventory($Id));
		if ($AllData == false) return false;
		return $AllData[0];
	}
	public static function Delete(Inventory $Info)
	{
		if (!InventoryManger::GetAll($Info)) return false;
		$Condition = new Condition();
		if ($Info->getId() != 0) $Condition->Attach("Id", $Info->getId());
		if ($Info->getTypeId() != 0) $Condition->Attach("TypeId", $Info->getTypeId());
		if ($Info->getStock() != 0) $Condition->Attach("Stock", $Info->getStock());
		if ($Info->getStoreNumber() != 0) $Condition->Attach("StoreNumber", $Info->getStoreNumber());
		$Table = new TableManger("Inventory");
		$Data = new InventoryData();
		$Data->setInventoryId($Info->getId());
		$AllData = InventoryDataManger::GetAll($Data);
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				InventoryDataManger::Delete(new InventoryData($Data->getId()));
			}
		}
		$Table->Delete($Condition);
		return true;
	}
}
