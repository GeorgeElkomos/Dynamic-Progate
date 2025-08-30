<?php
use ChrisKonnertz\StringCalc\StringCalc;
include_once "../models/inventorytype.php";
include_once "../models/inventory.php";
include_once "../models/inventorydata.php";
include_once "../models/inventoryforeignkey.php";
include_once "../models/inventoryvalues.php";
include_once "../views/inventorytype.php";
$Info = InventoryTypeView::GetInfo();
$Values = [];
$DataId = 0;
if (isset($_GET["DataId"])) {
    $DataId = Encryption::Decrypt($_GET["DataId"]);
} else if ($Info->getId() == 0) InventoryTypeView::ChangeLocation('index.php');
$Info = InventoryTypeManger::GetById($Info->getId());
$AllData = InventoryManger::GetAll(new Inventory($DataId, $Info->getId()));
if ($DataId != 0) {
    if ($AllData != false) {
        $Values = InventoryValuesManger::GetAll(new InventoryValues(null, $AllData[0]->getTypeId()));
    }
} else $Values = InventoryValuesManger::GetAll(new InventoryValues(null, $Info->getId()));
$Table = new Table($Info->getName());
$Head = new Row(new Data("#"));
if ($Values != false) {
    foreach ($Values as $Value) {
        $Head->Attach(new Data($Value->getName()));
    }
}
$Head->Attach(new Data("Stock"));
$Head->Attach(new Data("Store Number"));
$Head->Attach(new Data("Update"));
$Head->Attach(new Data("Delete"));
$Table->Attach($Head);
if ($AllData != false) {
    foreach ($AllData as $data) {
        $Row = new Row(new Data($data->getId()));
        if ($Values != false) {
            foreach ($Values as $Value) {
                $Data = InventoryDataManger::GetAll(new InventoryData(null, $Value->getId(), $data->getId()));
                if ($Value->getType() == "Calculated") {
                    $Equation = InventoryForeignKeyManger::GetAll(new InventoryForeignKey(null, $Value->getId()));
                    if ($Equation == false) {
                        $Row->Attach(new Data("Error in Equation"));
                    } else {
                        $Equation = $Equation[0]->getValue();
                        preg_match_all("*{[^}]+}*", $Equation, $Result, PREG_PATTERN_ORDER);
                        for ($i = 0; $i < count($Result[0]); $i++) {
                            $x = str_replace('{', '', $Result[0][$i]);
                            $Name = str_replace('}', '', $x);
                            if ($Name == "Stock") {
                                $Equation = str_replace($Result[0][$i], $data->getStock(), $Equation);
                            } else {
                                foreach ($Values as $k) {
                                    if ($k->getName() == $Name) {
                                        $number = InventoryDataManger::GetAll(new InventoryData(null, $k->getId(), $data->getId()));
                                        if ($number != false) {
                                            $number = $number[0]->getData();
                                            $Equation = str_replace($Result[0][$i], $number, $Equation);
                                        }
                                    }
                                }
                            }
                        }
                        try {
                            $c = new StringCalc();
                            $Row->Attach(new Data($c->calculate($Equation)));
                        } catch (\Throwable $th) {
                            $Row->Attach(new Data("Error in Equation"));
                        }
                    }
                } else if ($Value->getType() == "Values") {
                    if ($Data != false) {
                        $String = InventoryForeignKeyManger::GetById(intval($Data[0]->getData()));
                        $Row->Attach(new Data($String->getValue()));
                    } else {
                        $Row->Attach(new Data(""));
                    }
                } else {
                    if ($Data != false) {
                        $Row->Attach(new Data($Data[0]->getData()));
                    } else {
                        $Row->Attach(new Data(""));
                    }
                }
            }
        }
        $Row->Attach(new Data($data->getStock()));
        $Row->Attach(new Data($data->getStoreNumber()));
        $Row->Attach(new Data("Update", "update.php?Id=" . $data->getId()));
        $Row->Attach(new Data("Delete", "delete.php?Id=" . $data->getId()));
        $Table->Attach($Row);
    }
}


HTML::Header("Inventory (" . $Info->getName() . ")");
$Table->Display();
?>
<a href="./create.php?Id=<?php echo Encryption::Encrypt($Info->getId()); ?>">
    <button type="button" class="btn btn-primary" style="margin:10px;"><i class="fas fa-plus"></i></button>
</a>
<?php
HTML::Footer();
