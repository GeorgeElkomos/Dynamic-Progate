<?php
class ForeignKey
{
    public $TableName;
    public $FieldName;
    public $ViewField;
    public function __construct(string $TableName, string $FieldName, string $ViewField)
    {
        $this->TableName = $TableName;
        $this->FieldName = $FieldName;
        $this->ViewField = $ViewField;
    }
}
class Field
{
    public $Name = "";
    public $IsString = false;
    public $IsDate = "";
    public $ForeignKey = null;
    public function __construct(string $Name, string $Type, ForeignKey $foreignKey = null)
    {
        $this->Name = $Name;
        $this->ForeignKey = $foreignKey;
        $Type = strtoupper($Type);
        if ($Type != "INT" && $Type != "FLOAT") $this->IsString = true;
        if ($Type == "DATE" || $Type == "TIME" || $Type == "DATETIME") {
            $this->IsDate = strtolower($Type);
            if ($this->IsDate == "datetime") $this->IsDate .= "-local";
            $this->IsString = true;
        } else $this->IsDate = "text";
    }
}
class Builder
{
    public $Fields = [];
    public $TableName = "";
    private $Code = "";
    private $Manger;
    public function __construct(string $TableName)
    {
        $this->TableName = $TableName;
        $this->Attach("Id", "int");
    }
    public function Attach(string $FieldName, string $Type, ForeignKey $FK = null)
    {
        $Field = new Field($FieldName, $Type, $FK);
        array_push($this->Fields, $Field);
    }
    private function AddLine(string $String)
    {
        $c1 = substr_count($this->Code, "{");
        $c1 -= substr_count($this->Code, "}");
        $c1 -= substr_count($String, "}");
        for ($i = 0; $i < $c1; $i++) {
            $this->Code .= "\t";
        }
        $this->Code .= $String . "\r\n";
    }
    private function GenerateSetAndGet(Field $Field)
    {
        if (!$Field->IsString) $this->AddLine("private $" . $Field->Name . " = 0;");
        else $this->AddLine("private $" . $Field->Name . " = \"\";");
        $this->AddLine("function get" . $Field->Name . "() {");
        $this->AddLine("return $" . "this->" . $Field->Name . ";");
        $this->AddLine("}");
        $this->AddLine("function set" . $Field->Name . "($" . $Field->Name . ") {");
        $String = "$" . "this->" . $Field->Name . " = ";
        if (!$Field->IsString) $String .= "floatval($" . $Field->Name . ")";
        else $String .= "$" . $Field->Name;
        $String .= ";";
        $this->AddLine($String);
        $this->AddLine("}");
    }
    private function GenerateConstructor()
    {
        $String = "public function __construct(";
        foreach ($this->Fields as $Field) {
            $String .= "$" . $Field->Name . "=null,";
        }
        $String = substr_replace($String, "", -1);
        $String .= ") {";
        $this->AddLine($String);
        foreach ($this->Fields as $Field) {
            $this->AddLine("if($" . $Field->Name . "!=null) $" . "this->set" . $Field->Name . "($" . $Field->Name . ");");
        }
        $this->AddLine("}");
    }
    private function GenerateFunctions()
    {
        $this->AddLine("public function Equals(" . $this->TableName . " $" . "var) {");
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                $this->AddLine("if($" . "this->" . $Field->Name . "!=$" . "var->get" . $Field->Name . "()) return false;");
            }
        }
        $this->AddLine("return true;");
        $this->AddLine("}");
        $this->AddLine("public function AllIsSet() {");
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                $String = "if($" . "this->" . $Field->Name . " == ";
                if ($Field->IsString) $String .= "\"\")";
                else $String .= "0)";
                $String .= " return false;";
                $this->AddLine($String);
            }
        }
        $this->AddLine("return true;");
        $this->AddLine("}");
    }
    private function GenerateMainClass()
    {
        $this->AddLine("class $this->TableName");
        $this->AddLine("{");
        foreach ($this->Fields as $Field) {
            $this->GenerateSetAndGet($Field);
        }
        $this->GenerateConstructor();
        $this->GenerateFunctions();
        $this->AddLine("}");
    }
    private function GenerateAddFunction()
    {
        $this->AddLine("public static function Add(" . $this->TableName . " $" . "Info) {");
        $this->AddLine("if(!$" . "Info->AllIsSet()) return false;");
        foreach ($this->Fields as $Field) {
            if ($Field->ForeignKey != null) {
                $TableName = $Field->ForeignKey->TableName;
                $FieldName = $Field->ForeignKey->FieldName;
                $this->AddLine("if(!$TableName" . "Manger::GetById($" . "Info->get" . $Field->Name . "())) return false;");
            }
        }
        $this->AddLine("$" . "AllData = $this->Manger::GetAll();");
        $this->AddLine("$" . "LastId = 0;");
        $this->AddLine("if($" . "AllData != false) {");
        $this->AddLine("foreach ($" . "AllData as $" . "Data) {");
        $this->AddLine("if($" . "Info->Equals($" . "Data)) return false;");
        $this->AddLine("$" . "LastId = $" . "Data->getId();");
        $this->AddLine("}");
        $this->AddLine("}");
        $this->AddLine("$" . "Table = new TableManger(\"" . $this->TableName . "\");");
        $this->AddLine("$" . "Insert = new InsertStatment();");
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                $this->AddLine("$" . "Insert->Attach($" . "Info->get" . $Field->Name . "());");
            } else {
                $this->AddLine("$" . "Insert->Attach('null');");
            }
        }
        $this->AddLine("$" . "Table->Insert($" . "Insert);");
        $this->AddLine("return true;");
        $this->AddLine("}");
    }
    private function GenerateUpdateFunction()
    {
        $this->AddLine("public static function Update(int $" . "Id," . $this->TableName . " $" . "Info) {");
        $this->AddLine("$" . "OldData = " . $this->Manger . "::GetById($" . "Id);");
        $this->AddLine("if(!$" . "OldData) return false;");
        $this->AddLine("$" . "Condition = new Condition(\"Id\", $" . "Id);");
        $this->AddLine("$" . "Set = new SetStatment();");
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                $String = "";
                if ($Field->IsString) $String .= "if($" . "Info->get" . $Field->Name . "()!=\"\") ";
                else $String .= "if($" . "Info->get" . $Field->Name . "()!=0) ";
                $String .= "$" . "Set->Attach(\"" . $Field->Name . "\", $" . "Info->get" . $Field->Name . "());";
                $this->AddLine($String);
                $this->AddLine("else $" . "Info->set" . $Field->Name . "($" . "OldData->get" . $Field->Name . "());");
            }
        }
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                if ($Field->ForeignKey != null) {
                    $TableName = $Field->ForeignKey->TableName;
                    $FieldName = $Field->ForeignKey->FieldName;
                    $this->AddLine("if(!" . $TableName . "Manger::GetById($" . "Info->get" . $Field->Name . "())) return false;");
                }
            }
        }
        $this->AddLine("$" . "AllData = " . $this->Manger . "::GetAll();");
        $this->AddLine("if($" . "AllData != false) {");
        $this->AddLine("foreach ($" . "AllData as $" . "Data) {");
        $this->AddLine("if($" . "Info->Equals($" . "Data)) return false;");
        $this->AddLine("}");
        $this->AddLine("}");
        $this->AddLine("$" . "Table = new TableManger(\"" . $this->TableName . "\");");
        $this->AddLine("$" . "Table->Update($" . "Condition, $" . "Set);");
        $this->AddLine("return true;");
        $this->AddLine("}");
    }
    private function GenerateGetAllFunction()
    {
        $this->AddLine("/**");
        $this->AddLine("* @return " . $this->TableName . "[]");
        $this->AddLine("*/");
        $this->AddLine("public static function GetAll(" . $this->TableName . " $" . "Info = null) {");
        $this->AddLine("$" . "Result = [];");
        $this->AddLine("$" . "Condition = new Condition();");
        $this->AddLine("if($" . "Info != null) {");
        foreach ($this->Fields as $Field) {
            $String = "";
            $String .= "if ($" . "Info->get" . $Field->Name . "() != ";
            if ($Field->IsString) $String .= "\"\") ";
            else $String .= "0) ";
            $String .= "$" . "Condition->Attach(\"" . $Field->Name . "\", $" . "Info->get" . $Field->Name . "());";
            $this->AddLine($String);
        }
        $this->AddLine("}");
        $this->AddLine("$" . "Table = new TableManger(\"" . $this->TableName . "\");");
        $this->AddLine("$" . "AllData = $" . "Table->GetAll($" . "Condition);");
        $this->AddLine("if (count($" . "AllData) == 0) return false;");
        $this->AddLine("foreach ($" . "AllData as $" . "Row) {");
        $String = "array_push($" . "Result, new " . $this->TableName . "(";
        foreach ($this->Fields as $Field) {
            $String .= "$" . "Row[\"" . $Field->Name . "\"], ";
        }
        $String = substr_replace($String, "", -1);
        $String = substr_replace($String, "", -1);
        $String .= "));";
        $this->AddLine($String);
        $this->AddLine("}");
        $this->AddLine("return $" . "Result;");
        $this->AddLine("}");
    }
    private function GenerateGetByIdFunction()
    {
        $this->AddLine("/**");
        $this->AddLine("* @return " . $this->TableName);
        $this->AddLine("*/");
        $this->AddLine("public static function GetById(int $" . "Id) {");
        $this->AddLine("$" . "AllData = " . $this->Manger . "::GetAll(new " . $this->TableName . "($" . "Id));");
        $this->AddLine("if ($" . "AllData == false) return false;");
        $this->AddLine("return $" . "AllData[0];");
        $this->AddLine("}");
    }
    private function GenerateDeleteFunction()
    {
        $this->AddLine("public static function Delete(" . $this->TableName . " $" . "Info) {");
        $this->AddLine("if(!" . $this->Manger . "::GetAll($" . "Info)) return false;");
        $this->AddLine("$" . "Condition = new Condition();");
        foreach ($this->Fields as $Field) {
            $String = "";
            $String .= "if ($" . "Info->get" . $Field->Name . "() != ";
            if ($Field->IsString) $String .= "\"\") ";
            else $String .= "0) ";
            $String .= "$" . "Condition->Attach(\"" . $Field->Name . "\", $" . "Info->get" . $Field->Name . "());";
            $this->AddLine($String);
        }
        $this->AddLine("$" . "Table = new TableManger(\"" . $this->TableName . "\");");
        $this->AddLine("$" . "Table->Delete($" . "Condition);");
        $this->AddLine("return true;");
        $this->AddLine("}");
    }
    private function GenerateMangerClass()
    {
        $this->Manger = $this->TableName . "Manger";
        $this->AddLine("class " . $this->Manger . " {");
        $this->AddLine("private function __construct() { }");
        $this->GenerateAddFunction();
        $this->GenerateUpdateFunction();
        $this->GenerateGetAllFunction();
        $this->GenerateGetByIdFunction();
        $this->GenerateDeleteFunction();
        $this->AddLine("}");
    }
    private function UpdateForeignKeyTable(Field $Field)
    {
        $this->AddLine("include_once \"" . strtolower($Field->ForeignKey->TableName) . ".php\";");
        $AllContent = file_get_contents("models/" . strtolower($Field->ForeignKey->TableName) . ".php");
        $OldString = "$" . "Table->Delete($" . "Condition);";
        $NewString  = "$" . "Data = new " . $this->TableName . "();";
        $NewString .= "\r\n\t\t$" . "Data->set" . $Field->Name . "($" . "Info->get" . $Field->ForeignKey->FieldName . "());";
        $NewString .= "\r\n\t\t$" . "AllData = " . $this->TableName . "Manger::GetAll($" . "Data);";
        $NewString .= "\r\n\t\tif($" . "AllData!=false) {";
        $NewString .= "\r\n\t\t\tforeach($" . "AllData as $" . "Data) {";
        $NewString .= "\r\n\t\t\t\t" . $this->TableName . "Manger::Delete(new " . $this->TableName . "($" . "Data->getId()));";
        $NewString .= "\r\n\t\t\t}";
        $NewString .= "\r\n\t\t}";
        $NewString .= "\r\n\t\t" . $OldString;
        $AllContent = str_replace($OldString, $NewString, $AllContent);
        $OldString = "<?php";
        $NewString = "<?php\r\ninclude_once \"" . strtolower($this->TableName) . ".php\";";
        $AllContent = str_replace($OldString, $NewString, $AllContent);
        file_put_contents("models/" . strtolower($Field->ForeignKey->TableName) . ".php", $AllContent);
    }
    public function GenerateCRUD()
    {
        if (file_exists("models/" . strtolower($this->TableName) . ".php")) return;
        $this->AddLine("<?php");
        $this->AddLine("include_once \"dbmanger.php\";");
        foreach ($this->Fields as $Field) {
            if ($Field->ForeignKey != null) {
                $this->UpdateForeignKeyTable($Field);
            }
        }
        $this->GenerateMainClass();
        $this->GenerateMangerClass();
        $File = fopen("models/" . strtolower($this->TableName) . ".php", "w");
        fwrite($File, $this->Code);
        fclose($File);
        $this->Code = "";
    }
    public function GenerateViewClass()
    {
        $this->AddLine("class $this->TableName" . "View {");
        $this->AddLine("private function __construct() { }");
        $this->AddLine("public static function Message(string $" . "Message) {");
        $this->AddLine(("echo \"$" . "Message<br>\";"));
        $this->AddLine("}");
        $this->AddLine("public static function ChangeLocation(string $" . "Location) {");
        $this->AddLine("echo (\" <script> location.replace('$" . "Location'); </script>\");");
        $this->AddLine("}");
        $this->AddLine("public static function GetInfo() {");
        $this->AddLine("$" . "Info = new " . $this->TableName . "();");
        foreach ($this->Fields as $Field) {
            $this->AddLine("if(isset($" . "_REQUEST[\"$Field->Name\"])) $" . "Info->set$Field->Name(Encryption::Decrypt($" . "_REQUEST[\"$Field->Name\"]));");
        }
        $this->AddLine("return $" . "Info;");
        $this->AddLine("}");
        $this->GenerateIndexView();
        $this->GenerateCreateView();
        $this->GenerateUpdateView();
        $this->AddLine("}");
    }
    public function GenerateIndexView()
    {
        $this->AddLine("public static function Index($this->TableName $" . "Info, $" . "AllInfo) {");
        $this->AddLine("HTML::Header('$this->TableName');");
        $this->AddLine("$" . "Table = new Table(\"$this->TableName\");");
        $this->AddLine("$" . "Row = new Row();");
        foreach ($this->Fields as $Field) {
            $this->AddLine("$" . "Row->Attach(new Data(\"$Field->Name\"));");
        }
        $this->AddLine("$" . "Row->Attach(new Data(\"Update\"));");
        $this->AddLine("$" . "Row->Attach(new Data(\"Delete\"));");
        $this->AddLine("$" . "Table->Attach($" . "Row);");
        $this->AddLine("if ($" . "AllInfo!=false) {");
        $this->AddLine("foreach ($" . "AllInfo as $" . "Data) {");
        $this->AddLine("$" . "Row = new Row();");
        foreach ($this->Fields as $Field) {
            if ($Field->ForeignKey == null) $this->AddLine("$" . "Row->Attach(new Data($" . "Data->get$Field->Name()));");
            else {
                $FolderName = strtolower($Field->ForeignKey->TableName);
                $FieldName = $Field->ForeignKey->FieldName;
                $this->AddLine("$" . "Cell = new " . $Field->ForeignKey->TableName . "();");
                $this->AddLine("$" . "Cell->set$FieldName($" . "Data->get$Field->Name());");
                $this->AddLine("$" . "Display = " . $Field->ForeignKey->TableName . "Manger::GetAll($" . "Cell)[0]->get" . $Field->ForeignKey->ViewField . "();");
                $this->AddLine("$" . "Row->Attach(new Data($" . "Display,\"../$FolderName/index.php?$FieldName=\".$" . "Data->get$Field->Name()));");
            }
        }
        $this->AddLine("$" . "Row->Attach(new Data(\"Update\", \"update.php?Id=\".$" . "Data->getId()));");
        $this->AddLine("$" . "Row->Attach(new Data(\"Delete\", \"delete.php?Id=\".$" . "Data->getId()));");
        $this->AddLine("$" . "Table->Attach($" . "Row);");
        $this->AddLine("}");
        $this->AddLine("}");
        $this->AddLine("$" . "Table->Display();");
        $this->AddLine("echo '<a href=create.php>Add</a>';");
        $this->AddLine("HTML::Footer();");
        $this->AddLine("}");
    }
    public function GenerateCreateView()
    {
        $this->AddLine("public static function Create($" . "ActionFile) {");
        $this->AddLine("HTML::Header('$this->TableName');");
        $this->AddLine("$" . "Form = new Form();");
        $this->AddLine("$" . "Form->setTitle('Add $this->TableName');");
        $this->AddLine("$" . "Form->setActionFile($" . "ActionFile);");
        foreach ($this->Fields as $Field) {
            if ($Field->ForeignKey == null) {
                if ($Field->Name != "Id") {
                    if ($Field->IsString) $this->AddLine("$" . "Form->Attach(new Text(\"$Field->Name\",\"$Field->Name\",\"$Field->IsDate\"));");
                    else $this->AddLine("$" . "Form->Attach(new Text(\"$Field->Name\",\"$Field->Name\",\"number\"));");
                }
            } else {
                $this->AddLine("$" . "Select = new Select(\"$Field->Name\");");
                $this->AddLine("$" . "Text = [\"Non\"];");
                $this->AddLine("$" . "Values = [0];");
                $this->AddLine("$" . "AllData = " . $Field->ForeignKey->TableName . "Manger::GetAll();");
                $this->AddLine("if ($" . "AllData != false) {");
                $this->AddLine("foreach ($" . "AllData as $" . "Data) {");
                $this->AddLine("array_push($" . "Text, $" . "Data->get" . $Field->ForeignKey->ViewField . "());");
                $this->AddLine("array_push($" . "Values, $" . "Data->get" . $Field->ForeignKey->FieldName . "());");
                $this->AddLine("}");
                $this->AddLine("}");
                $this->AddLine("$" . "Select->setText($" . "Text);");
                $this->AddLine("$" . "Select->setValue($" . "Values);");
                $this->AddLine("$" . "Form->Attach($" . "Select);");
            }
        }
        $this->AddLine("$" . "Form->Attach(new Submit(\"Submit\", \"Add\"));");
        $this->AddLine("$" . "Form->DisplayForm();");
        $this->AddLine("echo '<a href=index.php>$this->TableName</a><br>';");
        $this->AddLine("HTML::Footer();");
        $this->AddLine("if ($" . "Form->InfoIsTaken()) {");
        $this->AddLine("$" . "Info = new $this->TableName();");
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                $this->AddLine("$" . "Info->set$Field->Name($" . "_REQUEST[\"$Field->Name\"]);");
            }
        }
        $this->AddLine("return $" . "Info;");
        $this->AddLine("}");
        $this->AddLine("return null;");
        $this->AddLine("}");
    }
    public function GenerateUpdateView()
    {
        $this->AddLine("public static function Update($this->TableName $" . "OldInfo, $" . "ActionFile) {");
        $this->AddLine("HTML::Header('$this->TableName');");
        $this->AddLine("$" . "Form = new Form();");
        $this->AddLine("$" . "Form->setTitle('Update $this->TableName '.$" . "OldInfo->getId());");
        $this->AddLine("$" . "Form->setActionFile($" . "ActionFile);");
        foreach ($this->Fields as $Field) {

            if ($Field->ForeignKey == null) {
                if ($Field->Name != "Id") {
                    if ($Field->IsString) {
                        $this->AddLine("$" . "Form->Attach(new Text(\"$Field->Name\", \"$Field->Name\", \"$Field->IsDate\", $" . "OldInfo->get$Field->Name()));");
                    } else {
                        $this->AddLine("$" . "Form->Attach(new Text(\"$Field->Name\", \"$Field->Name\", \"number\", $" . "OldInfo->get$Field->Name()));");
                    }
                }
            } else {
                $this->AddLine("$" . "Select = new Select(\"$Field->Name\");");
                $this->AddLine("$" . "Text = [\"Non\"];");
                $this->AddLine("$" . "Values = [0];");
                $this->AddLine("$" . "AllData = " . $Field->ForeignKey->TableName . "Manger::GetAll();");
                $this->AddLine("if ($" . "AllData != false) {");
                $this->AddLine("foreach ($" . "AllData as $" . "Data) {");
                $this->AddLine("if ($" . "OldInfo->get" . $Field->Name . "() == $" . "Data->get" . $Field->ForeignKey->FieldName . "()) array_push($" . "Text, $" . "Data->get" . $Field->ForeignKey->ViewField . "() . \"~\");");
                $this->AddLine("else array_push($" . "Text, $" . "Data->get" . $Field->ForeignKey->ViewField . "());");
                $this->AddLine("array_push($" . "Values, $" . "Data->get" . $Field->ForeignKey->FieldName . "());");
                $this->AddLine("}");
                $this->AddLine("}");
                $this->AddLine("$" . "Select->setText($" . "Text);");
                $this->AddLine("$" . "Select->setValue($" . "Values);");
                $this->AddLine("$" . "Form->Attach($" . "Select);");
            }
        }
        $this->AddLine("$" . "Form->Attach(new Submit(\"Submit\", \"Update\"));");
        $this->AddLine("$" . "Form->DisplayForm();");
        $this->AddLine("echo '<a href=index.php>$this->TableName</a><br>';");
        $this->AddLine("HTML::Footer();");
        $this->AddLine("if($" . "Form->InfoIsTaken()) {");
        $this->AddLine("$" . "Info = new $this->TableName();");
        $this->AddLine("$" . "Info->setId($" . "OldInfo->getId());");
        foreach ($this->Fields as $Field) {
            if ($Field->Name != "Id") {
                $this->AddLine("$" . "Info->set$Field->Name($" . "_REQUEST[\"$Field->Name\"]);");
            }
        }
        $this->AddLine("return $" . "Info;");
        $this->AddLine("}");
        $this->AddLine("return null;");
        $this->AddLine("}");
    }
    public function GenerateView()
    {
        if (file_exists("views/" . strtolower($this->TableName) . ".php")) return;
        $this->AddLine("<?php");
        $this->AddLine("include_once \"shared.php\";");
        $this->GenerateViewClass();
        $File = fopen("views/" . strtolower($this->TableName) . ".php", "w");
        fwrite($File, $this->Code);
        fclose($File);
        $this->Code = "";
    }
    public function GenerateAddController()
    {
        $this->AddLine("<?php");
        $FileName = strtolower($this->TableName);
        $this->AddLine("include_once \"../../models/$FileName.php\";");
        $this->AddLine("include_once \"../../views/$FileName.php\";");
        $this->AddLine("$" . "Info = $this->TableName" . "View::Create('#');");
        $this->AddLine("if ($" . "Info != null) {");
        $this->AddLine("if ($this->TableName" . "Manger::Add($" . "Info)) $this->TableName" . "View::ChangeLocation('index.php');");
        $this->AddLine("else $this->TableName" . "View::Message('Invalid Values');");
        $this->AddLine("}");
    }
    public function GenerateUpdateController()
    {
        $this->AddLine("<?php");
        $FileName = strtolower($this->TableName);
        $this->AddLine("include_once \"../../models/$FileName.php\";");
        $this->AddLine("include_once \"../../views/$FileName.php\";");
        $this->AddLine("$" . "Info = $this->TableName" . "View::GetInfo();");
        $this->AddLine("if($" . "Info->getId() == 0) { $this->TableName" . "View::ChangeLocation('index.php'); exit; }");
        $this->AddLine("$" . "OldInfo = $this->TableName" . "Manger::GetById($" . "Info->getId());");
        $this->AddLine("$" . "NewInfo = $this->TableName" . "View::Update($" . "OldInfo, '#');");
        $this->AddLine("if ($" . "NewInfo != null) {");
        $this->AddLine("if ($this->TableName" . "Manger::Update($" . "Info->getId(), $" . "NewInfo)) $this->TableName" . "View::ChangeLocation('index.php');");
        $this->AddLine("else $this->TableName" . "View::Message('Invalid Values');");
        $this->AddLine("}");
    }
    public function GenerateDeleteController()
    {
        $this->AddLine("<?php");
        $FileName = strtolower($this->TableName);
        $this->AddLine("include_once \"../../models/$FileName.php\";");
        $this->AddLine("include_once \"../../views/$FileName.php\";");
        $this->AddLine("$" . "Info = $this->TableName" . "View::GetInfo();");
        $this->AddLine("if($" . "Info->getId() == 0) { $this->TableName" . "View::ChangeLocation('index.php'); exit; }");
        $this->AddLine("$this->TableName" . "Manger::Delete($" . "Info);");
        $this->AddLine("$this->TableName" . "View::ChangeLocation('index.php');");
    }
    public function GenerateIndexController()
    {
        $this->AddLine("<?php");
        $FileName = strtolower($this->TableName);
        $this->AddLine("include_once \"../../models/$FileName.php\";");
        $this->AddLine("include_once \"../../views/$FileName.php\";");
        $this->AddLine("$" . "Info = $this->TableName" . "View::GetInfo();");
        $this->AddLine("$" . "Data = $this->TableName" . "Manger::GetAll($" . "Info);");
        $this->AddLine("$this->TableName" . "View::Index($" . "Info, $" . "Data);");
    }
    public function GenerateController()
    {
        $FolderName = strtolower($this->TableName);
        if (file_exists("controllers/$FolderName")) return;
        mkdir("controllers/$FolderName");
        $this->GenerateAddController();
        $File = fopen("controllers/$FolderName/create.php", 'w');
        fwrite($File, $this->Code);
        fclose($File);
        $this->Code = "";
        $this->GenerateUpdateController();
        $File = fopen("controllers/$FolderName/update.php", 'w');
        fwrite($File, $this->Code);
        fclose($File);
        $this->Code = "";
        $this->GenerateDeleteController();
        $File = fopen("controllers/$FolderName/delete.php", 'w');
        fwrite($File, $this->Code);
        fclose($File);
        $this->Code = "";
        $this->GenerateIndexController();
        $File = fopen("controllers/$FolderName/index.php", 'w');
        fwrite($File, $this->Code);
        fclose($File);
        $this->Code = "";
    }
    public function GenerateMVC()
    {
        $this->GenerateCRUD();
        $this->GenerateView();
        $this->GenerateController();
    }
}
