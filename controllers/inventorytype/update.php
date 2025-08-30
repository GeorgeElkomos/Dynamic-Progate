<?php
include_once "../../models/inventorytype.php";
include_once "../../views/inventorytype.php";
$Info = InventoryTypeView::GetInfo();
if ($Info->getId() == 0) {
	InventoryTypeView::ChangeLocation('index.php');
	exit;
}
$OldInfo = InventoryTypeManger::GetById($Info->getId());
$AllValues = InventoryValuesManger::GetAll(new InventoryValues(null, $OldInfo->getId()));
$ValueNames = [];
$ValueTypes = [];
$Values = [];
$ValueIds = [];
if ($AllValues != false) {
	foreach ($AllValues as $Value) {
		array_push($ValueIds, $Value->getId());
		array_push($ValueNames, $Value->getName());
		array_push($ValueTypes, $Value->getType());
		$Array = [];
		$v = InventoryForeignKeyManger::GetAll(new InventoryForeignKey(null, $Value->getId()));
		if ($v != false) {
			foreach ($v as $s) {
				array_push($Array, $s->getValue());
			}
		} else {
			$Array = [""];
		}
		array_push($Values, $Array);
	}
} else {
	$ValueNames = [""];
	$ValueTypes = [""];
	$Values = [[""]];
}
InventoryTypeView::Update('#', $OldInfo->getName(), $ValueIds, $ValueNames, $ValueTypes, $Values);
if (isset($_POST) && count($_POST) > 0) {
	if (isset($_POST["Ids"])) $NewIds = $_POST["Ids"];
	if (isset($_POST["Name"])) $NewName = $_POST["Name"];
	if (isset($_POST["ValueName"])) $NewValueName = $_POST["ValueName"];
	if (isset($_POST["ValueType"])) $NewValueType = $_POST["ValueType"];
	if (isset($_POST["Values"])) $NewValues = $_POST["Values"];
	for ($i=0; $i < count($NewValues); $i++) { 
		for ($j=0; $j < count($NewValues[$i]); $j++) { 
			$NewValues[$i][$j] = str_replace('&nbsp;', '', $NewValues[$i][$j]);
		}
	}
	if ($OldInfo->getName() != $NewName) InventoryTypeManger::Update($OldInfo->getId(), new InventoryType(null, $NewName));
	// Delete Value
	for ($i = 0; $i < count($ValueIds); $i++) {
		$IsIn = false;
		for ($j = 0; $j < count($NewIds); $j++) {
			if ($ValueIds[$i] == intval($NewIds[$j])) {
				$IsIn = true;
				break;
			}
		}
		if ($IsIn == false) {
			InventoryValuesManger::Delete(new InventoryValues($ValueIds[$i]));
		}
	}
	// New Value
	for ($i = 0; $i < count($NewIds); $i++) {
		$IsIn = false;
		for ($j = 0; $j < count($ValueIds); $j++) {
			if (intval($NewIds[$i]) == $ValueIds[$j]) {
				$IsIn = true;
				break;
			}
		}
		if ($IsIn == false || $NewIds[$i] == 'null') {
			if (!InventoryValuesManger::Add(new InventoryValues(null, $OldInfo->getId(), $NewValueName[$i], $NewValueType[$i]))) continue;
			if ($NewValueType[$i] == "Values" || $NewValueType[$i] == "Calculated") {
				$Id = InventoryValuesManger::GetAll(new InventoryValues(null, $OldInfo->getId(), $NewValueName[$i], $NewValueType[$i]));
				$Id = $Id[count($Id) - 1]->getId();
				for ($j = 0; $j < count($NewValues[$i]); $j++) {
					if ($NewValueType[$i] == "Calculated") {
						$String = str_replace('"', "'", $NewValues[$i][$j]);
						$String = str_replace("<span style='color: red' contenteditable='false'>", '', $String);
						$String = str_replace('</span>', '', $String);
						InventoryForeignKeyManger::Add(new InventoryForeignKey(null, $Id, $String));
					}
				}
			}
		}
	}
	// Update Value
	for ($i = 0; $i < count($NewIds); $i++) {
		$IsIn = false;
		$Oldi = -1;
		for ($j = 0; $j < count($ValueIds); $j++) {
			if (intval($NewIds[$i]) == $ValueIds[$j]) {
				$IsIn = true;
				$Oldi = $j;
				break;
			}
		}
		if ($IsIn == true) {
			if ($NewValueName[$i] != $ValueNames[$Oldi]) { // Update Name
				InventoryValuesManger::Update($NewIds[$i], new InventoryValues(null, null, $NewValueName[$i]));
			}
			if ($NewValueType[$i] != $ValueTypes[$Oldi]) { // Update Type
				if ($ValueTypes[$Oldi] == "Values" || $ValueTypes[$Oldi] == "Calculated") {
					InventoryForeignKeyManger::Delete(new InventoryForeignKey(null, $NewIds[$i]));
				}
				InventoryValuesManger::Update($NewIds[$i], new InventoryValues(null, null, null, $NewValueType[$i]));
			}
			//Update Values
			if ($NewValueType[$i] == "Values" || $NewValueType[$i] == "Calculated") {
				// Add 
				for ($j = 0; $j < count($NewValues[$i]); $j++) {
					$IsIn = false;
					for ($k = 0; $k < count($Values[$Oldi]); $k++) {
						if ($NewValues[$i][$j] == $Values[$Oldi][$k]) {
							$IsIn = true;
						}
					}
					if ($IsIn == false) {
						if ($NewValueType[$i] == "Calculated") {
							$String = str_replace('"', "'", $NewValues[$i][$j]);
							$String = str_replace("<span style='color: red' contenteditable='false'>", '', $String);
							$String = str_replace('</span>', '', $String);
							InventoryForeignKeyManger::Add(new InventoryForeignKey(null, $NewIds[$i], $String));
						} else InventoryForeignKeyManger::Add(new InventoryForeignKey(null, $NewIds[$i], $NewValues[$i][$j]));
					}
				}
				// Delete
				for ($j = 0; $j < count($Values[$Oldi]); $j++) {
					$IsIn = false;
					for ($k = 0; $k < count($NewValues[$i]); $k++) {
						if ($NewValueType[$i] != "Calculated") {
							if ($Values[$Oldi][$j] == $NewValues[$i][$k]) {
								$IsIn = true;
							}
						} else {
							$String = str_replace('"', "'", $NewValues[$i][$k]);
							$String = str_replace("<span style='color: red' contenteditable='false'>", '', $String);
							$String = str_replace('</span>', '', $String);
							if ($Values[$Oldi][$j] == $String) {
								$IsIn = true;
							}
						}
					}
					if ($IsIn == false) {
						InventoryForeignKeyManger::Delete(new InventoryForeignKey(null, $ValueIds[$Oldi], $Values[$Oldi][$j]));
					}
				}
			}
		}
	}
	InventoryTypeView::ChangeLocation("../index.php");
}
