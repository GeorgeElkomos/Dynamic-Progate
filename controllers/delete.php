<?php
include_once "../models/inventory.php";
include_once "../views/inventory.php";
$Info = InventoryView::GetInfo();
if ($Info->getId() == 0) {
    InventoryView::ChangeLocation('index.php');
    exit;
}
$Info = InventoryManger::GetById($Info->getId());
$Type = $Info->getTypeId();
InventoryManger::Delete($Info);
InventoryView::ChangeLocation('data.php?Id=' . Encryption::Encrypt($Type));
