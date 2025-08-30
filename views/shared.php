<?php
require(__DIR__ . "/../vendor/autoload.php");
if (file_exists("../models/Encryption.php")) include_once "../models/Encryption.php";
else if (file_exists("../../models/Encryption.php")) include_once "../../models/Encryption.php";
else if (file_exists("models/Encryption.php")) include_once "models/Encryption.php";
class Data
{
    public string $Text = "";
    public string $Link = "";
    public function __construct(string $Text, string $Link = "")
    {
        $this->Text = $Text;
        $this->Link = $Link;
    }
}
class Row
{
    public array $Cells = [];
    public int $Count = 0;
    public function __construct(Data $var = null)
    {
        if ($var != null) $this->Attach($var);
    }
    public function Attach(Data $var)
    {
        array_push($this->Cells, $var);
        $this->Count++;
    }
}
class Link
{
    private $ViewString = "";
    private $Link = "";
    public function __construct(string $ViewString, string $Link)
    {
        $this->ViewString = $ViewString;
        $this->Link = $Link;
    }
    public function DisplayLink()
    {
        $IsVariable = false;
        $IsValue = false;
        $Value = "";
        $Pos = -1;
        for ($i = 0; $i < strlen($this->Link); $i++) {
            if ($this->Link[$i] == '?' || $this->Link[$i] == '&') {
                $IsVariable = true;
                if ($IsValue) {
                    $NewValue = Encryption::Encrypt($Value);
                    $this->Link = str_replace($Value, $NewValue, $this->Link, $Pos);
                    $IsValue = false;
                    $Value = "";
                }
            }
            if ($IsValue) {
                $Pos = $i;
                $Value .= $this->Link[$i];
            }
            if ($IsVariable) {
                if ($this->Link[$i] == '=') {
                    $IsVariable = false;
                    $IsValue = true;
                }
            }
        }
        if ($IsValue) {
            $NewValue = Encryption::Encrypt($Value);
            $this->Link = str_replace($Value, $NewValue, $this->Link);
            $IsValue = false;
            $Value = "";
        }
        echo "<a href=$this->Link>$this->ViewString</a>";
    }
    public function getNewLink()
    {
        $IsVariable = false;
        $IsValue = false;
        $Value = "";
        $Pos = -1;
        $NewLink = "";
        for ($i = 0; $i < strlen($this->Link); $i++) {
            if ($this->Link[$i] == '?' || $this->Link[$i] == '&') {
                $IsVariable = true;
                if ($IsValue) {
                    $NewValue = Encryption::Encrypt($Value);
                    $NewLink = str_replace($Value, $NewValue, $this->Link, $Pos);
                    $IsValue = false;
                    $Value = "";
                }
            }
            if ($IsValue) {
                $Pos = $i;
                $Value .= $this->Link[$i];
            }
            if ($IsVariable) {
                if ($this->Link[$i] == '=') {
                    $IsVariable = false;
                    $IsValue = true;
                }
            }
        }
        if ($IsValue) {
            $NewValue = Encryption::Encrypt($Value);
            $NewLink = str_replace($Value, $NewValue, $this->Link);
            $IsValue = false;
            $Value = "";
        }
        return $NewLink;
    }
}
class Table
{
    public array $Rows = [];
    public string $Name = "";
    public function __construct(string $Name, Row $var = null)
    {
        $this->Name = $Name;
        if ($var != null) $this->Attach($var);
    }
    public function Attach(Row $var)
    {
        array_push($this->Rows, $var);
    }
    public function Display(bool $First = false)
    {
?>
        <div style="padding:10px">
            <?php
            echo '<table id="example1" class="table table-bordered">';
            for ($i = 0; $i < count($this->Rows); $i++) {
                if ($i == 0) {
                    echo "<thead>";
                } else if ($i == 1) {
                    echo "<tbody>";
                }
                echo "<tr>";
                $Row = $this->Rows[$i];
                foreach ($Row->Cells as $Cell) {
                    $flag = false;
                    if ($i == 0) {
                        echo "<th>";
                    } else {
                        echo "<td>";
                    }
                    if ($Cell->Link != "") {
                        $flag = true;
                        $Link = new Link("", $Cell->Link);
                        $Link = $Link->getNewLink();
                        if ($Cell->Text == "Update" && strpos($Cell->Link, "update.php") !== false) {
                            echo '<a class="btn btn-info btn-sm" href="' . $Link . '">
<i class="fas fa-pencil-alt">
</i>';
                        } else if ($Cell->Text == "Delete" && strpos($Cell->Link, "delete.php") !== false) {
                            echo '<a class="btn btn-danger btn-sm" href="' . $Link . '">
<i class="fas fa-trash">
</i>';
                        } else {
                            echo '<a href="' . $Link . '">';
                        }
                    }
                    echo $Cell->Text;
                    if ($flag) {
                        echo "</a>";
                    }
                    if ($i == 0) {
                        echo "</th>";
                    } else {
                        echo "</td>";
                    }
                }
                echo "</tr>";
                if ($i == 0) {
                    echo "</thead>";
                } else if ($i == count($this->Rows) - 1 && count($this->Rows) > 1) {
                    echo "</body>";
                }
            }
            echo "</table>";
            ?>
        </div>
        <?php
    }
}
abstract class IDisplayInput
{
    protected $Name;
    protected $Type;
    protected $Text;
    protected $Value;
    protected $disabled = false;
    public function __construct($Name = "NULL", $Text = "NULL", $Type = "NULL", $Value = null, $disabled = false)
    {
        if ($Name == "NULL") {
            $this->Name = "NULL";
            $this->Type = "NULL";
            $this->Text = "NULL";
            $this->disabled = false;
        } else {
            $this->Name = $Name;
            $this->Type = $Type;
            $this->Text = $Text;
            if ($Value == null) unset($Value);
            else $this->Value = $Value;
            $this->disabled = $disabled;
        }
    }
    public abstract function Display();
    function getName()
    {
        return $this->Name;
    }
    function setName($Name): self
    {
        $this->Name = $Name;
        return $this;
    }
    function getType()
    {
        return $this->Type;
    }
    function setType($Type): self
    {
        $this->Type = $Type;
        return $this;
    }
    function AllIsSet()
    {
        if ($this->Name != "NULL" && $this->Type != "NULL" && $this->Text != "NULL") return 1;
        return 0;
    }
    function getText()
    {
        return $this->Text;
    }
    function setText($Text): self
    {
        $this->Text = $Text;
        return $this;
    }
    function getValue()
    {
        return $this->Value;
    }
    function setValue($Value): self
    {
        $this->Value = $Value;
        return $this;
    }
    function setdisabled()
    {
        $this->disabled = true;
    }
    function getdisabled()
    {
        return $this->disabled;
    }
}
class Submit extends IDisplayInput
{
    public function __construct($Name = "NULL", $Text = "NULL", $Type = "NULL", $Value = null, $disabled = false)
    {
        if ($Name == "NULL") {
            $this->Name = "NULL";
            $this->Type = "NULL";
            $this->Text = "NULL";
            $this->disabled = false;
        } else {
            $this->Name = $Name;
            $this->Type = $Type;
            $this->Text = $Text;
            if ($Value == null) unset($Value);
            else $this->Value = $Value;
            $this->disabled = $disabled;
        }
        $this->Type = "submit";
    }
    function Display()
    {
        if (isset($this->Name) && isset($this->Text)) { ?>
            <div class="card-footer">
                <button type="submit" name="<?php echo $this->Name ?>" <?php if ($this->disabled) echo 'disabled'; ?> class="btn btn-primary"><?php echo $this->Text ?></button>
            </div>
        <?php    }
    }
}
class Select extends IDisplayInput
{
    function Display()
    {
        $this->setType("select");
        ?>
        <div class="form-group">
            <label><?php echo $this->Name ?></label>
            <select id="<?php echo $this->Name ?>" name="<?php echo $this->Name ?>" <?php if ($this->disabled) echo 'disabled'; ?> class="form-control select2" style="width: 100%;">
                <?php
                for ($i = 0; $i < count($this->Value); $i++) {
                    $Array = explode("~", $this->Text[$i]);
                    if (count($Array) == 1) {
                ?>
                        <option value=<?php echo $this->Value[$i] ?>><?php echo $this->Text[$i] ?></option>
                    <?php
                    } else {
                    ?>
                        <option value=<?php echo $this->Value[$i] ?> selected="selected"><?php echo $Array[0] ?></option>
                <?php
                    }
                }
                ?>
            </select>
        </div>
    <?php }
}
class CheckBox extends IDisplayInput
{
    public function Display()
    { ?>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="<?php echo $this->Name ?>" <?php if ($this->disabled) echo 'disabled'; ?>>
            <label class="form-check-label" for="<?php echo $this->Name ?>"><?php echo  $this->Text ?></label>
        </div>
        <?php }
}
class Text extends IDisplayInput
{
    public function Display()
    {
        if (strtoupper($this->Type) != "HIDDEN") {
        ?>
            <div class="form-group">
                <label for="<?php echo $this->Name ?>"><?php echo $this->Text; ?></label>
                <input type="<?php echo $this->Type ?>" <?php if ($this->disabled) echo 'readonly '; ?> value="<?php echo $this->Value ?>" class="form-control" id="<?php echo $this->Name ?>" placeholder="<?php echo $this->Text ?>" <?php if ($this->Type == "number") echo " step=\"0.1\"" ?> name="<?php echo $this->Name ?>">
            </div>
        <?php } else {
        ?><input type="<?php echo $this->Type ?>" <?php if ($this->disabled) echo 'disabled'; ?> value="<?php echo $this->Value ?>" class="form-control" id="<?php echo $this->Name ?>" placeholder="<?php echo $this->Text ?>" <?php if ($this->Type == "number") echo " step=\"0.1\"" ?> name="<?php echo $this->Name ?>">
        <?php
        }
    }
}
class TextArea extends IDisplayInput
{
    public function Display()
    {
        ?>
        <div class="form-group">
            <label for="<?php echo $this->Name ?>"><?php echo $this->Text; ?></label>
            <textarea <?php if ($this->disabled) echo 'disabled'; ?> id="<?php echo $this->Name ?>" class="form-control" name="<?php echo $this->Name ?>"><?php echo $this->Value ?></textarea>
        </div>
    <?php
    }
}
// Form aggregate array Inputs
class Form
{
    private $Title;
    private $ActionFile;
    private $Inputs;
    public function __construct()
    {
        $this->Title = "NULL";
        $this->ActionFile = "NULL";
        $this->Inputs = array();
    }
    public function AllIsSet()
    {
        if ($this->Title == "NULL") return 0;
        if ($this->ActionFile == "NULL") return 0;
        if (count($this->Inputs) == 0) return 0;
        return 1;
    }
    public function Attach(IDisplayInput $var)
    {
        array_push($this->Inputs, $var);
    }
    public function DisplayForm()
    {
        if ($this->AllIsSet() == 0) return 0;
    ?>
        <div style="width:MAX; margin:10px; position: sticky; top:50px;">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><?php echo $this->Title ?></h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form method="post" action="<?php echo $this->ActionFile ?>">
                    <div class="card-body">
                        <?php
                        $flag = false;
                        $InRow = false;
                        foreach ($this->Inputs as $Input) {
                            if ($Input->getType() == "submit" && $flag == false) {
                                echo "</div>";
                                $flag = true;
                            }
                            $Input->Display();
                        }
                        if ($flag == false) {
                        ?>
                    </div>
                <?php
                        }
                ?>
                </form>
            </div>
        </div>
    <?php
    }
    public function InfoIsTaken()
    {
        for ($i = 0; $i < count($this->Inputs); $i++) {
            if ($this->Inputs[$i]->getType() == "submit") {
                if (isset($_POST[$this->Inputs[$i]->getName()])) {
                    return $this->Inputs[$i]->getName();
                }
            }
        }
        return false;
    }
    function getTitle()
    {
        return $this->Title;
    }
    function setTitle($Title): self
    {
        $this->Title = $Title;
        return $this;
    }
    function getActionFile()
    {
        return $this->ActionFile;
    }
    function setActionFile($ActionFile): self
    {
        $this->ActionFile = $ActionFile;
        return $this;
    }
}
function CheckMenu($Path, $AllMenus)
{
    foreach ($AllMenus as $Menu) {
        if ($Menu->getFolderPath() == $Path) return true;
    }
}
function GetLink($Link)
{
    if (file_exists($Link)) return "$Link";
    else if (file_exists("../$Link")) return "../$Link";
    else if (file_exists("../../$Link")) return "../../$Link";
}
class HTML
{
    public static function Header($Title)
    { ?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Progate Management System</title>
            <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap.min.css">

            <!-- Google Font: Source Sans Pro -->
            <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
            <!-- Font Awesome -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/fontawesome-free/css/all.min.css") ?>">
            <!-- Ionicons -->
            <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
            <!-- Tempusdominus Bootstrap 4 -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css") ?>">
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/select2/css/select2.min.css"); ?>">
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css"); ?>">
            <!-- iCheck -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/icheck-bootstrap/icheck-bootstrap.min.css") ?>">
            <!-- JQVMap -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/jqvmap/jqvmap.min.css") ?>">
            <!-- Theme style -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/dist/css/adminlte.min.css") ?>">
            <!-- overlayScrollbars -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css") ?>">
            <!-- Daterange picker -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/daterangepicker/daterangepicker.css") ?>">
            <!-- summernote -->
            <link rel="stylesheet" href="<?php echo GetLink("Template/plugins/summernote/summernote-bs4.min.css") ?>">
        </head>

        <body class="hold-transition sidebar-mini layout-fixed">
            <div class="wrapper">

                <!-- Preloader -->
                <div class="preloader flex-column justify-content-center align-items-center">
                    <img class="animation__shake" src='<?php echo GetLink("Template/dist/img/AdminLTELogo.png"); ?>' alt="AdminLTELogo" height="60" width="60">
                </div>

                <!-- Navbar -->
                <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                    <!-- Left navbar links -->
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                        </li>
                        <li class="nav-item d-none d-sm-inline-block">
                            <a href="<?php echo GetLink("profile/index.php"); ?>" class="nav-link">Home</a>
                        </li>
                        <li class="nav-item d-none d-sm-inline-block">
                            <a href="<?php echo GetLink("Login/logout.php"); ?>" class="nav-link">Logout</a>
                        </li>
                    </ul>
                    <!-- Right navbar links -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Notifications Dropdown Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link" data-toggle="dropdown" href="#">
                                <i class="far fa-bell"></i>
                                <span class="badge badge-warning navbar-badge"></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                <span class="dropdown-item dropdown-header">
                                </span>
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item">
                                    <i class="fas fa-envelope mr-2"></i>
                                    <span class="float-right text-muted text-sm"></span>
                                </a>
                                <div class="dropdown-divider"></div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                                <i class="fas fa-expand-arrows-alt"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.navbar -->

                <!-- Main Sidebar Container -->
                <aside class="main-sidebar sidebar-dark-primary elevation-4">
                    <!-- Brand Logo -->
                    <a href="#" class="brand-link">
                        <img src='<?php echo GetLink("Template/dist/img/AdminLTELogo.png") ?>' alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
                        <span class="brand-text font-weight-light">Progate</span>
                    </a>

                    <!-- Sidebar -->
                    <div class="sidebar">
                        <!-- Sidebar user panel (optional) -->
                        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                            <div class="image">
                                <img src='<?php echo GetLink("Template/dist/img/user2-160x160.jpg") ?>' class="img-circle elevation-2" alt="User Image">
                            </div>
                            <div class="info">
                                <a href="<?php echo GetLink("profile/index.php") ?>" class="d-block"></a>
                            </div>
                        </div>

                        <!-- SidebarSearch Form -->
                        <div class="form-inline">
                            <div class="input-group" data-widget="sidebar-search">
                                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                                <div class="input-group-append">
                                    <button class="btn btn-sidebar">
                                        <i class="fas fa-search fa-fw"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar Menu -->
                        <nav class="mt-2">
                            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                                <!-- Add icons to the links using the .nav-icon class
with font-awesome or any other icon font library -->
                                <li class="nav-header">Main Menu</li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-copy"></i>
                                        <p>
                                            Admin Information
                                            <i class="fas fa-angle-left right"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item">
                                            <a href="<?php echo GetLink("controllers/index.php") ?>" class="nav-link">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>Inventory</p>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>Logs</p>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <!-- /.sidebar-menu -->
                    </div>
                    <!-- /.sidebar -->
                </aside>

                <!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Content Header (Page header) -->
                    <div class="content-header">
                        <div class="container-fluid">
                            <div class="row mb-2">
                                <div class="col-sm-6">
                                    <h1 class="m-0"><?php echo $Title; ?></h1>
                                </div><!-- /.col -->
                                <div class="col-sm-6">
                                    <ol class="breadcrumb float-sm-right">
                                        <li class="breadcrumb-item"><a href="<?php echo GetLink("profile/index.php") ?>">Home</a></li>
                                        <li class="breadcrumb-item active"><?php echo $Title; ?></li>
                                    </ol>
                                </div><!-- /.col -->
                            </div><!-- /.row -->
                        </div><!-- /.container-fluid -->
                    </div>
                    <!-- /.content-header -->
                <?php
            }
            static public function Footer()
            { ?>
                </div>
                <!-- /.content-wrapper -->

                <!-- Control Sidebar -->
                <aside class="control-sidebar control-sidebar-dark">
                    <!-- Control sidebar content goes here -->
                </aside>
                <!-- /.control-sidebar -->
            </div>
            <!-- ./wrapper -->
            <!-- jQuery -->
            <script src="<?php echo GetLink("Template/plugins/jquery/jquery.min.js"); ?>"></script>
            <!-- jQuery UI 1.11.4 -->
            <script src="<?php echo GetLink("Template/plugins/jquery-ui/jquery-ui.min.js"); ?>"></script>
            <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
            <script>
                $.widget.bridge('uibutton', $.ui.button)
            </script>
            <script src="<?php echo GetLink("Template/plugins/select2/js/select2.full.min.js"); ?>"></script>
            <!-- Bootstrap 4 -->
            <script src="<?php echo GetLink("Template/plugins/bootstrap/js/bootstrap.bundle.min.js"); ?>"></script>
            <!-- ChartJS -->
            <script src="<?php echo GetLink("Template/plugins/chart.js/Chart.min.js"); ?>"></script>
            <!-- Sparkline -->
            <script src="<?php echo GetLink("Template/plugins/sparklines/sparkline.js"); ?>"></script>
            <!-- JQVMap -->
            <script src="<?php echo GetLink("Template/plugins/jqvmap/jquery.vmap.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/jqvmap/maps/jquery.vmap.usa.js"); ?>"></script>
            <!-- jQuery Knob Chart -->
            <script src="<?php echo GetLink("Template/plugins/jquery-knob/jquery.knob.min.js"); ?>"></script>
            <!-- daterangepicker -->
            <script src="<?php echo GetLink("Template/plugins/moment/moment.min.js"); ?>"></script>
            <script src="<?php echo GetLink("plugins/daterangepicker/daterangepicker.js"); ?>"></script>
            <!-- Tempusdominus Bootstrap 4 -->
            <script src="<?php echo GetLink("Template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"); ?>"></script>
            <!-- Summernote -->
            <script src="<?php echo GetLink("Template/plugins/summernote/summernote-bs4.min.js"); ?>"></script>
            <!-- overlayScrollbars -->
            <script src="<?php echo GetLink("Template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"); ?>"></script>
            <!-- AdminLTE App -->
            <script src="<?php echo GetLink("Template/dist/js/adminlte.js"); ?>"></script>
            <!-- AdminLTE for demo purposes -->
            <script src="<?php echo GetLink("Template/dist/js/demo.js"); ?>"></script>
            <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
            <script src="<?php echo GetLink("Template/dist/js/pages/dashboard.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/flot/jquery.flot.js"); ?>"></script>
            <!-- DataTables  & Plugins -->
            <script src="<?php echo GetLink("Template/plugins/datatables/jquery.dataTables.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-responsive/js/dataTables.responsive.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-buttons/js/dataTables.buttons.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/jszip/jszip.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/pdfmake/pdfmake.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/pdfmake/vfs_fonts.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-buttons/js/buttons.html5.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-buttons/js/buttons.print.min.js"); ?>"></script>
            <script src="<?php echo GetLink("Template/plugins/datatables-buttons/js/buttons.colVis.min.js"); ?>"></script>
            <script>
                $(function() {
                    //Initialize Select2 Elements
                    $('.select2').select2()
                    //Initialize Select2 Elements
                    $('.select2bs4').select2({
                        theme: 'bootstrap4'
                    })
                    var Table = $("#example1").DataTable({
                        "responsive": true,
                        "lengthChange": false,
                        "autoWidth": false,
                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                })
            </script>
        </body>

        </html>
    <?php
            }
            public static function HomePage()
            {
    ?>
        <h1>Hello World</h1>
<?php
            }
        }
?>

<?php
$Path = "functions.php";
if (file_exists($Path)) include_once "$Path";
else if (file_exists("../" . $Path)) include_once "../" . $Path;
else if (file_exists("../../" . $Path)) include_once "../../" . $Path;
