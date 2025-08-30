<?php
include_once "../models/inventorytype.php";
include_once "../models/inventory.php";
include_once "../models/inventorydata.php";
include_once "../models/inventoryforeignkey.php";
include_once "../models/inventoryvalues.php";
include_once "../views/inventorytype.php";
$Info = InventoryTypeView::GetInfo();
if ($Info->getId() == 0) InventoryTypeView::ChangeLocation('index.php');
$Info = InventoryTypeManger::GetById($Info->getId());
$Values = InventoryValuesManger::GetAll(new InventoryValues(null, $Info->getId()));
$Form = new Form();
$Form->setActionFile('#');
$Form->setTitle("Create " . $Info->getName());
if ($Values != false) {
	foreach ($Values as $Value) {
		$Input = null;
		if ($Value->getType() == "Text") $Input = new Text($Value->getName(), $Value->getName());
		else if ($Value->getType() == "Number") $Input = new Text($Value->getName(), $Value->getName(), "number");
		else if ($Value->getType() == "Date") $Input = new Text($Value->getName(), $Value->getName(), "Date");
		else if ($Value->getType() == "Time") $Input = new Text($Value->getName(), $Value->getName(), "Time");
		else if ($Value->getType() == "DateTime") $Input = new Text($Value->getName(), $Value->getName(), "DateTime");
		else if ($Value->getType() == "Values") { // "Values"
			$Text = [];
			$vals = [];
			$Data = InventoryForeignKeyManger::GetAll(new InventoryForeignKey(null, $Value->getId()));
			if ($Data != false) {
				foreach ($Data as $v) {
					array_push($Text, $v->getValue());
					array_push($vals, $v->getId());
				}
			}
			$Input = new Select($Value->getName(), $Text, "NULL", $vals);
		}
		if ($Input != null) {
			$Form->Attach($Input);
		}
	}
}
$Form->Attach(new Text("Stock", "Stock", "number"));
$Form->Attach(new Text("StoreNumber", "Store Number", "number"));
$Form->Attach(new Submit("Submit", "Add " . $Info->getName()));
HTML::Header("Inventory (" . $Info->getName() . ")");
$Form->DisplayForm();
HTML::Footer();
if (isset($_POST) && count($_POST) > 0) {
	$Stock = 0;
	$StoreNumber = 0;
	if (isset($_POST["Stock"])) $Stock = $_POST["Stock"];
	if (isset($_POST["StoreNumber"])) $StoreNumber = $_POST["StoreNumber"];
	InventoryManger::Add(new Inventory(null, $Info->getId(), $Stock, $StoreNumber));
	$Id = InventoryManger::GetAll(new Inventory(null, $Info->getId(), $Stock, $StoreNumber));
	$Id = $Id[count($Id) - 1]->getId();
	foreach ($Values as $Value) {
		if (isset($_POST[$Value->getName()])) {
			InventoryDataManger::Add(new InventoryData(null, $Value->getId(), $Id, $_POST[$Value->getName()]));
		}
	}
	InventoryTypeView::ChangeLocation("data.php?Id=" . Encryption::Encrypt($Info->getId()));
}
