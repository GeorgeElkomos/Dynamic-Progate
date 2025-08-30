<?php
include_once "../../models/inventorytype.php";
include_once "../../views/inventorytype.php";
InventoryTypeView::Create('#');
if (isset($_POST) && count($_POST) > 0) {
    $Name = "";
    $ValueName = "";
    $ValueType = "";
    $Values = "";
    if (isset($_POST["Name"])) $Name = $_POST["Name"];
    if (isset($_POST["ValueName"])) $ValueName = $_POST["ValueName"];
    if (isset($_POST["ValueType"])) $ValueType = $_POST["ValueType"];
    if (isset($_POST["Values"])) $Values = $_POST["Values"];
    for ($i = 0; $i < count($Values); $i++) {
        for ($j = 0; $j < count($Values[$i]); $j++) {
            $Values[$i][$j] = str_replace('&nbsp;', '', $Values[$i][$j]);
        }
    }
    if (!InventoryTypeManger::Add(new InventoryType(null, $Name))) exit();
    $TypeId = InventoryTypeManger::GetAll(new InventoryType(null, $Name));
    $TypeId = $TypeId[count($TypeId) - 1]->getId();
    for ($i = 0; $i < count($ValueName); $i++) {
        if (!InventoryValuesManger::Add(new InventoryValues(null, $TypeId, $ValueName[$i], $ValueType[$i]))) continue;
        if ($ValueType[$i] == "Values") {
            $Id = InventoryValuesManger::GetAll(new InventoryValues(null, $TypeId, $ValueName[$i], $ValueType[$i]));
            $Id = $Id[count($Id) - 1]->getId();
            for ($j = 0; $j < count($Values[$i]); $j++) {
                InventoryForeignKeyManger::Add(new InventoryForeignKey(null, $Id, $Values[$i][$j]));
            }
        } else if ($ValueType[$i] == "Calculated") {
            $Id = InventoryValuesManger::GetAll(new InventoryValues(null, $TypeId, $ValueName[$i], $ValueType[$i]));
            $Id = $Id[count($Id) - 1]->getId();
            for ($j = 0; $j < count($Values[$i]); $j++) {
                $String = str_replace('"', "'", $Values[$i][$j]);
                $String = str_replace("<span style='color: red' contenteditable='false'>", '', $String);
                $String = str_replace('</span>', '', $String);
                InventoryForeignKeyManger::Add(new InventoryForeignKey(null, $Id, $String));
            }
        }
    }
    InventoryTypeView::ChangeLocation("../index.php");
}
