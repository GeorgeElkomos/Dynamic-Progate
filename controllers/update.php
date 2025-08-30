<?php
include_once "../models/inventorytype.php";
include_once "../models/inventory.php";
include_once "../models/inventorydata.php";
include_once "../models/inventoryforeignkey.php";
include_once "../models/inventoryvalues.php";
include_once "../views/inventory.php";
$Info = InventoryView::GetInfo();
if ($Info->getId() == 0) InventoryView::ChangeLocation('index.php');
$Info = InventoryManger::GetById($Info->getId());
$Type = InventoryTypeManger::GetById($Info->getTypeId());
$Values = InventoryValuesManger::GetAll(new InventoryValues(null, $Type->getId()));
$Form = new Form();
$Form->setActionFile('#');
$Form->setTitle("Update #" . $Info->getId());
if ($Values != false) {
	foreach ($Values as $Value) {
		$OldData = InventoryDataManger::GetAll(new InventoryData(null, $Value->getId(), $Info->getId()));
		if ($OldData != false) {
			$OldData = $OldData[0]->getData();
		} else {
			$OldData = "";
		}
		$Input = null;
		if ($Value->getType() == "Text") $Input = new Text($Value->getName(), $Value->getName(), "NULL", $OldData);
		else if ($Value->getType() == "Number") $Input = new Text($Value->getName(), $Value->getName(), "number", $OldData);
		else if ($Value->getType() == "Date") $Input = new Text($Value->getName(), $Value->getName(), "Date", $OldData);
		else if ($Value->getType() == "Time") $Input = new Text($Value->getName(), $Value->getName(), "Time", $OldData);
		else if ($Value->getType() == "DateTime") $Input = new Text($Value->getName(), $Value->getName(), "DateTime", $OldData);
		else { // "Values"
			$Text = [];
			$vals = [];
			$Data = InventoryForeignKeyManger::GetAll(new InventoryForeignKey(null, $Value->getId()));
			if ($Data != false) {
				foreach ($Data as $v) {
					if (intval($OldData) == $v->getId()) array_push($Text, $v->getValue() . '~');
					else array_push($Text, $v->getValue());
					array_push($vals, $v->getId());
				}
			}
			$Input = new Select($Value->getName(), $Text, "NULL", $vals);
		}
		$Form->Attach($Input);
	}
}
$Form->Attach(new Text("Stock", "Stock", "number", $Info->getStock()));
$Form->Attach(new Text("StoreNumber", "Store Number", "number", $Info->getStoreNumber()));
$Form->Attach(new Submit("Submit", "Update " . $Type->getName()));
HTML::Header("Inventory (" . $Type->getName() . ")");
$Form->DisplayForm();
?>

<?php
HTML::Footer();
if (isset($_POST) && count($_POST) > 0) {
	$Stock = 0;
	$StoreNumber = 0;
	if (isset($_POST["Stock"])) $Stock = $_POST["Stock"];
	if (isset($_POST["StoreNumber"])) $StoreNumber = $_POST["StoreNumber"];
	InventoryManger::Update($Info->getId(), new Inventory(null, null, $Stock, $StoreNumber));
	foreach ($Values as $Value) {
		if (isset($_POST[$Value->getName()])) {
			$Id = InventoryDataManger::GetAll(new InventoryData(null, $Value->getId(), $Info->getId()));
			if ($Id != false) {
				$Id = $Id[count($Id) - 1]->getId();
				InventoryDataManger::Update($Id, new InventoryData(null, null, null, $_POST[$Value->getName()]));
			} else {
				InventoryDataManger::Add(new InventoryData(null, $Value->getId(), $Info->getId(), $_POST[$Value->getName()]));
			}
		}
	}
	InventoryView::ChangeLocation("data.php?Id=" . Encryption::Encrypt($Type->getId()));
}
