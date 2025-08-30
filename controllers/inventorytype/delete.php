<?php
include_once "../../models/inventorytype.php";
include_once "../../views/inventorytype.php";
$Info = InventoryTypeView::GetInfo();
if($Info->getId() == 0) { InventoryTypeView::ChangeLocation('index.php'); exit; }
InventoryTypeManger::Delete($Info);
InventoryTypeView::ChangeLocation('../index.php');
