<?php
include_once "../views/shared.php";
include_once "../models/inventorytype.php";
HTML::Header("Inventory");
?>
<div class="row" style="margin: 10px;">
    <?php
    $Types = InventoryTypeManger::GetAll();
    if ($Types != false) {
        $i = 0;
        $Colors = ["bg-info", "bg-success", "bg-warning", "bg-danger"];
        foreach ($Types as $Type) {
            $i++;
    ?>
            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box <?php echo $Colors[$i % 4] ?>">
                    <div class="inner">
                        <div class="row">
                            <h3 class="col-10"><?php echo $Type->getName() ?></h3>
                            <div class="col-2">
                                <a href="./inventorytype/update.php?Id=<?php echo Encryption::Encrypt($Type->getId()) ?>" class="btn btn-success btn-sm">
                                    <i class="fas fas fa-pencil-alt"></i>
                                </a>
                                <a href="./inventorytype/delete.php?Id=<?php echo Encryption::Encrypt($Type->getId()) ?>" class="btn btn-danger btn-sm">
                                    <i class="fas fas fa-trash"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                    <a href="./data.php?Id=<?php echo Encryption::Encrypt($Type->getId()); ?>" class="small-box-footer">
                        More info <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
    <?php
        }
    }

    ?>
    <div class="col-lg-3 col-6">
        <!-- small card -->
        <div class="small-box">
            <div class="inner">
                <h3>
                    <a href="inventorytype/create.php" class="small-box-footer">
                        <i class="fas fa-plus"></i>
                    </a>
                </h3>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>
</div>
<?php
HTML::Footer();
