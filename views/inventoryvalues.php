<?php
include_once "shared.php";
class InventoryValuesView {
private function __construct() { }
	public static function Message(string $Message) {
		echo "$Message<br>";
	}
	public static function ChangeLocation(string $Location) {
		echo (" <script> location.replace('$Location'); </script>");
	}
	public static function GetInfo() {
		$Info = new InventoryValues();
		if(isset($_REQUEST["Id"])) $Info->setId($_REQUEST["Id"]);
		if(isset($_REQUEST["InventoryTypeId"])) $Info->setInventoryTypeId($_REQUEST["InventoryTypeId"]);
		if(isset($_REQUEST["Name"])) $Info->setName($_REQUEST["Name"]);
		if(isset($_REQUEST["Type"])) $Info->setType($_REQUEST["Type"]);
		return $Info;
	}
	public static function Index(InventoryValues $Info, $AllInfo) {
		HTML::Header('InventoryValues');
		$Table = new Table("InventoryValues");
		$Row = new Row();
		$Row->Attach(new Data("Id"));
		$Row->Attach(new Data("InventoryTypeId"));
		$Row->Attach(new Data("Name"));
		$Row->Attach(new Data("Type"));
		$Row->Attach(new Data("Update"));
		$Row->Attach(new Data("Delete"));
		$Table->Attach($Row);
		if ($AllInfo!=false) {
			foreach ($AllInfo as $Data) {
				$Row = new Row();
				$Row->Attach(new Data($Data->getId()));
				$Cell = new InventoryType();
				$Cell->setId($Data->getInventoryTypeId());
				$Display = InventoryTypeManger::GetAll($Cell)[0]->getId();
				$Row->Attach(new Data($Display,"../inventorytype/index.php?Id=".$Data->getInventoryTypeId()));
				$Row->Attach(new Data($Data->getName()));
				$Row->Attach(new Data($Data->getType()));
				$Row->Attach(new Data("Update", "update.php?Id=".$Data->getId()));
				$Row->Attach(new Data("Delete", "delete.php?Id=".$Data->getId()));
				$Table->Attach($Row);
			}
		}
		$Table->Display();
		echo '<a href=create.php>Add</a>';
		HTML::Footer();
	}
	public static function Create($ActionFile) {
		HTML::Header('InventoryValues');
		$Form = new Form();
		$Form->setTitle('Add InventoryValues');
		$Form->setActionFile($ActionFile);
		$Select = new Select("InventoryTypeId");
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
		$Form->Attach(new Text("Name","Name","text"));
		$Form->Attach(new Text("Type","Type","text"));
		$Form->Attach(new Submit("Submit", "Add"));
		$Form->DisplayForm();
		echo '<a href=index.php>InventoryValues</a><br>';
		HTML::Footer();
		if ($Form->InfoIsTaken()) {
			$Info = new InventoryValues();
			$Info->setInventoryTypeId($_REQUEST["InventoryTypeId"]);
			$Info->setName($_REQUEST["Name"]);
			$Info->setType($_REQUEST["Type"]);
			return $Info;
		}
		return null;
	}
	public static function Update(InventoryValues $OldInfo, $ActionFile) {
		HTML::Header('InventoryValues');
		$Form = new Form();
		$Form->setTitle('Update InventoryValues '.$OldInfo->getId());
		$Form->setActionFile($ActionFile);
		$Select = new Select("InventoryTypeId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryTypeManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($OldInfo->getInventoryTypeId() == $Data->getId()) array_push($Text, $Data->getId() . "~");
				else array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Form->Attach(new Text("Name", "Name", "text", $OldInfo->getName()));
		$Form->Attach(new Text("Type", "Type", "text", $OldInfo->getType()));
		$Form->Attach(new Submit("Submit", "Update"));
		$Form->DisplayForm();
		echo '<a href=index.php>InventoryValues</a><br>';
		HTML::Footer();
		if($Form->InfoIsTaken()) {
			$Info = new InventoryValues();
			$Info->setId($OldInfo->getId());
			$Info->setInventoryTypeId($_REQUEST["InventoryTypeId"]);
			$Info->setName($_REQUEST["Name"]);
			$Info->setType($_REQUEST["Type"]);
			return $Info;
		}
		return null;
	}
}
