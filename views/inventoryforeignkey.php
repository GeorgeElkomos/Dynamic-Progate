<?php
include_once "shared.php";
class InventoryForeignKeyView {
private function __construct() { }
	public static function Message(string $Message) {
		echo "$Message<br>";
	}
	public static function ChangeLocation(string $Location) {
		echo (" <script> location.replace('$Location'); </script>");
	}
	public static function GetInfo() {
		$Info = new InventoryForeignKey();
		if(isset($_REQUEST["Id"])) $Info->setId($_REQUEST["Id"]);
		if(isset($_REQUEST["InventoryValueId"])) $Info->setInventoryValueId($_REQUEST["InventoryValueId"]);
		if(isset($_REQUEST["Value"])) $Info->setValue($_REQUEST["Value"]);
		return $Info;
	}
	public static function Index(InventoryForeignKey $Info, $AllInfo) {
		HTML::Header('InventoryForeignKey');
		$Table = new Table("InventoryForeignKey");
		$Row = new Row();
		$Row->Attach(new Data("Id"));
		$Row->Attach(new Data("InventoryValueId"));
		$Row->Attach(new Data("Value"));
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
				$Row->Attach(new Data($Data->getValue()));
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
		HTML::Header('InventoryForeignKey');
		$Form = new Form();
		$Form->setTitle('Add InventoryForeignKey');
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
		$Form->Attach(new Text("Value","Value","text"));
		$Form->Attach(new Submit("Submit", "Add"));
		$Form->DisplayForm();
		echo '<a href=index.php>InventoryForeignKey</a><br>';
		HTML::Footer();
		if ($Form->InfoIsTaken()) {
			$Info = new InventoryForeignKey();
			$Info->setInventoryValueId($_REQUEST["InventoryValueId"]);
			$Info->setValue($_REQUEST["Value"]);
			return $Info;
		}
		return null;
	}
	public static function Update(InventoryForeignKey $OldInfo, $ActionFile) {
		HTML::Header('InventoryForeignKey');
		$Form = new Form();
		$Form->setTitle('Update InventoryForeignKey '.$OldInfo->getId());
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
		$Form->Attach(new Text("Value", "Value", "text", $OldInfo->getValue()));
		$Form->Attach(new Submit("Submit", "Update"));
		$Form->DisplayForm();
		echo '<a href=index.php>InventoryForeignKey</a><br>';
		HTML::Footer();
		if($Form->InfoIsTaken()) {
			$Info = new InventoryForeignKey();
			$Info->setId($OldInfo->getId());
			$Info->setInventoryValueId($_REQUEST["InventoryValueId"]);
			$Info->setValue($_REQUEST["Value"]);
			return $Info;
		}
		return null;
	}
}
