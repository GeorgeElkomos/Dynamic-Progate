<?php
include_once "shared.php";
class InventoryView
{
	private function __construct()
	{
	}
	public static function Message(string $Message)
	{
		echo "$Message<br>";
	}
	public static function ChangeLocation(string $Location)
	{
		echo (" <script> location.replace('$Location'); </script>");
	}
	public static function GetInfo()
	{
		$Info = new Inventory();
		if (isset($_REQUEST["Id"])) $Info->setId(Encryption::Decrypt($_REQUEST["Id"]));
		if (isset($_REQUEST["TypeId"])) $Info->setTypeId(Encryption::Decrypt($_REQUEST["TypeId"]));
		if (isset($_REQUEST["Stock"])) $Info->setStock(Encryption::Decrypt($_REQUEST["Stock"]));
		if (isset($_REQUEST["StoreNumber"])) $Info->setStoreNumber(Encryption::Decrypt($_REQUEST["StoreNumber"]));
		return $Info;
	}
	public static function Index(Inventory $Info, $AllInfo)
	{
		HTML::Header('Inventory');
		$Table = new Table("Inventory");
		$Row = new Row();
		$Row->Attach(new Data("Id"));
		$Row->Attach(new Data("TypeId"));
		$Row->Attach(new Data("Stock"));
		$Row->Attach(new Data("StoreNumber"));
		$Row->Attach(new Data("Update"));
		$Row->Attach(new Data("Delete"));
		$Table->Attach($Row);
		if ($AllInfo != false) {
			foreach ($AllInfo as $Data) {
				$Row = new Row();
				$Row->Attach(new Data($Data->getId()));
				$Cell = new InventoryType();
				$Cell->setId($Data->getTypeId());
				$Display = InventoryTypeManger::GetAll($Cell)[0]->getId();
				$Row->Attach(new Data($Display, "../inventorytype/index.php?Id=" . $Data->getTypeId()));
				$Row->Attach(new Data($Data->getStock()));
				$Row->Attach(new Data($Data->getStoreNumber()));
				$Row->Attach(new Data("Update", "update.php?Id=" . $Data->getId()));
				$Row->Attach(new Data("Delete", "delete.php?Id=" . $Data->getId()));
				$Table->Attach($Row);
			}
		}
		$Table->Display();
		echo '<a href=create.php>Add</a>';
		HTML::Footer();
	}
	public static function Create($ActionFile)
	{
		HTML::Header('Inventory');
		$Form = new Form();
		$Form->setTitle('Add Inventory');
		$Form->setActionFile($ActionFile);
		$Select = new Select("TypeId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryTypeManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Form->Attach(new Text("Stock", "Stock", "number"));
		$Form->Attach(new Text("StoreNumber", "StoreNumber", "number"));
		$Form->Attach(new Submit("Submit", "Add"));
		$Form->DisplayForm();
		echo '<a href=index.php>Inventory</a><br>';
		HTML::Footer();
		if ($Form->InfoIsTaken()) {
			$Info = new Inventory();
			$Info->setTypeId($_REQUEST["TypeId"]);
			$Info->setStock($_REQUEST["Stock"]);
			$Info->setStoreNumber($_REQUEST["StoreNumber"]);
			return $Info;
		}
		return null;
	}
	public static function Update(Inventory $OldInfo, $ActionFile)
	{
		HTML::Header('Inventory');
		$Form = new Form();
		$Form->setTitle('Update Inventory ' . $OldInfo->getId());
		$Form->setActionFile($ActionFile);
		$Select = new Select("TypeId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryTypeManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($OldInfo->getTypeId() == $Data->getId()) array_push($Text, $Data->getId() . "~");
				else array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Form->Attach(new Text("Stock", "Stock", "number", $OldInfo->getStock()));
		$Form->Attach(new Text("StoreNumber", "StoreNumber", "number", $OldInfo->getStoreNumber()));
		$Form->Attach(new Submit("Submit", "Update"));
		$Form->DisplayForm();
		echo '<a href=index.php>Inventory</a><br>';
		HTML::Footer();
		if ($Form->InfoIsTaken()) {
			$Info = new Inventory();
			$Info->setId($OldInfo->getId());
			$Info->setTypeId($_REQUEST["TypeId"]);
			$Info->setStock($_REQUEST["Stock"]);
			$Info->setStoreNumber($_REQUEST["StoreNumber"]);
			return $Info;
		}
		return null;
	}
}
