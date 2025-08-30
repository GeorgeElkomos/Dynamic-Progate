<?php
include_once "shared.php";
class InventoryDataView {
private function __construct() { }
	public static function Message(string $Message) {
		echo "$Message<br>";
	}
	public static function ChangeLocation(string $Location) {
		echo (" <script> location.replace('$Location'); </script>");
	}
	public static function GetInfo() {
		$Info = new InventoryData();
		if(isset($_REQUEST["Id"])) $Info->setId($_REQUEST["Id"]);
		if(isset($_REQUEST["InventoryValueId"])) $Info->setInventoryValueId($_REQUEST["InventoryValueId"]);
		if(isset($_REQUEST["InventoryId"])) $Info->setInventoryId($_REQUEST["InventoryId"]);
		if(isset($_REQUEST["Data"])) $Info->setData($_REQUEST["Data"]);
		return $Info;
	}
	public static function Index(InventoryData $Info, $AllInfo) {
		HTML::Header('InventoryData');
		$Table = new Table("InventoryData");
		$Row = new Row();
		$Row->Attach(new Data("Id"));
		$Row->Attach(new Data("InventoryValueId"));
		$Row->Attach(new Data("InventoryId"));
		$Row->Attach(new Data("Data"));
		$Row->Attach(new Data("Update"));
		$Row->Attach(new Data("Delete"));
		$Table->Attach($Row);
		if ($AllInfo!=false) {
			foreach ($AllInfo as $Data) {
				$Row = new Row();
				$Row->Attach(new Data($Data->getId()));
				$Cell = new InventoryValues();
				$Cell->setId($Data->getInventoryValueId());
				$Display = InventoryValuesManger::GetAll($Cell)[0]->getId();
				$Row->Attach(new Data($Display,"../inventoryvalues/index.php?Id=".$Data->getInventoryValueId()));
				$Cell = new Inventory();
				$Cell->setId($Data->getInventoryId());
				$Display = InventoryManger::GetAll($Cell)[0]->getId();
				$Row->Attach(new Data($Display,"../inventory/index.php?Id=".$Data->getInventoryId()));
				$Row->Attach(new Data($Data->getData()));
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
		HTML::Header('InventoryData');
		$Form = new Form();
		$Form->setTitle('Add InventoryData');
		$Form->setActionFile($ActionFile);
		$Select = new Select("InventoryValueId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryValuesManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Select = new Select("InventoryId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Form->Attach(new Text("Data","Data","text"));
		$Form->Attach(new Submit("Submit", "Add"));
		$Form->DisplayForm();
		echo '<a href=index.php>InventoryData</a><br>';
		HTML::Footer();
		if ($Form->InfoIsTaken()) {
			$Info = new InventoryData();
			$Info->setInventoryValueId($_REQUEST["InventoryValueId"]);
			$Info->setInventoryId($_REQUEST["InventoryId"]);
			$Info->setData($_REQUEST["Data"]);
			return $Info;
		}
		return null;
	}
	public static function Update(InventoryData $OldInfo, $ActionFile) {
		HTML::Header('InventoryData');
		$Form = new Form();
		$Form->setTitle('Update InventoryData '.$OldInfo->getId());
		$Form->setActionFile($ActionFile);
		$Select = new Select("InventoryValueId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryValuesManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($OldInfo->getInventoryValueId() == $Data->getId()) array_push($Text, $Data->getId() . "~");
				else array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Select = new Select("InventoryId");
		$Text = ["Non"];
		$Values = [0];
		$AllData = InventoryManger::GetAll();
		if ($AllData != false) {
			foreach ($AllData as $Data) {
				if ($OldInfo->getInventoryId() == $Data->getId()) array_push($Text, $Data->getId() . "~");
				else array_push($Text, $Data->getId());
				array_push($Values, $Data->getId());
			}
		}
		$Select->setText($Text);
		$Select->setValue($Values);
		$Form->Attach($Select);
		$Form->Attach(new Text("Data", "Data", "text", $OldInfo->getData()));
		$Form->Attach(new Submit("Submit", "Update"));
		$Form->DisplayForm();
		echo '<a href=index.php>InventoryData</a><br>';
		HTML::Footer();
		if($Form->InfoIsTaken()) {
			$Info = new InventoryData();
			$Info->setId($OldInfo->getId());
			$Info->setInventoryValueId($_REQUEST["InventoryValueId"]);
			$Info->setInventoryId($_REQUEST["InventoryId"]);
			$Info->setData($_REQUEST["Data"]);
			return $Info;
		}
		return null;
	}
}
