<?php
class Cell
{
    public $ColumnName = "";
    public $IsString = false;
    public $Value;
    public $GraterThan = 0;
    /**
     * Create a New Inistance of Database Cell
     * @param string $ColumnName The name of the Column.
     * @param string|int|float|double $Value The Value of the Column.
     * @param int $GraterThan If Grater than {1}, If Smaller than {-1}, else {0}.
     */
    public function __construct(string $ColumnName, $Value, $GraterThan = 0)
    {
        $this->ColumnName = $ColumnName;
        $this->Value = $Value;
        $this->GraterThan = $GraterThan;
        if (is_string($Value)) {
            $this->IsString = true;
        }
    }
}
class InsertStatment
{
    public $sql = [];
    /**
     * Create a New Insert Statment
     * @param string|array $ColumnName The name of the Column(s).
     * @param string|int|float|double|array $Value The Value(s) of the Column(s).
     */
    public function __construct($ColumnName = null, $Value = null)
    {
        if ($ColumnName == null) return;
        if (is_string($ColumnName)) $this->Attach($ColumnName, $Value);
        if (is_array($ColumnName)) {
            for ($i = 0; $i < count($ColumnName); $i++) {
                $this->Attach($ColumnName[$i], $Value[$i]);
            }
        }
    }
    /**
     * Add in Insert Statment new Value
     * @param string $ColumnName The name of the Column.
     * @param string|int|float|double $Value The Value of the Column.
     */
    public function Attach($ColumnName, $NewValue)
    {
        array_push($this->sql, new Cell($ColumnName, $NewValue));
    }
    /**
     * Generate the Insert Statment
     */
    public function GenerateInsertStatment()
    {
        if (count($this->sql) == 0) return null;
        $Line = "(";
        for ($i = 0; $i < count($this->sql); $i++) {
            $Line .= $this->sql[$i]->ColumnName;
            if ($i < count($this->sql) - 1) $Line .= ", ";
        }
        $Line .= ") values (";
        for ($i = 0; $i < count($this->sql); $i++) {
            if ($this->sql[$i]->IsString) $Line .= "'" . $this->sql[$i]->Value . "'";
            else $Line .= "" . $this->sql[$i]->Value;
            if ($i < count($this->sql) - 1) $Line .= ", ";
        }
        $Line .= ")";
        return $Line;
    }
}
class Condition
{
    public $condition = [];
    /**
     * Create a New Databse Condition
     * @param string|array $columnName The name of the Column(s).
     * @param string|int|float|double|array $NewValue The Value(s) of the Column(s).
     * @param int|array $GraterThan If Grater than {1}, If Smaller than {-1}, else {0}.
     */
    public function __construct($columnName = null, $NewValue = null, $GraterThan = 0)
    {
        if ($columnName == null) return;
        if (is_string($columnName)) $this->Attach($columnName, $NewValue, $GraterThan);
        if (is_array($columnName)) {
            for ($i = 0; $i < count($columnName); $i++) {
                $this->Attach($columnName[$i], $NewValue[$i], $GraterThan[$i]);
            }
        }
    }
    /**
     * Add in Condition new Value
     * @param string $ColumnName The name of the Column.
     * @param string|int|float|double $NewValue The Value of the Column.
     * @param int $GraterThan If Grater than {1}, If Smaller than {-1}, else {0}.
     */
    public function Attach($ColumnName, $NewValue, $GraterThan = 0)
    {
        array_push($this->condition, new Cell($ColumnName, $NewValue, $GraterThan));
    }
    /**
     * Generate the Condition
     */
    public function GenerateCondition()
    {
        if (count($this->condition) == 0) return null;
        $Line = "";
        for ($i = 0; $i < count($this->condition); $i++) {
            $Line .= $this->condition[$i]->ColumnName;
            if ($this->condition[$i]->IsString) $Line .= " Like '%" . $this->condition[$i]->Value . "%'";
            else if ($this->condition[$i]->GraterThan != 0) {
                if ($this->condition[$i]->GraterThan > 0) $Line .= ' > ' . $this->condition[$i]->Value;
                else $Line .= ' < ' . $this->condition[$i]->Value;
            } else $Line .= "= " . $this->condition[$i]->Value;
            if ($i < count($this->condition) - 1) $Line .= " and ";
        }
        return $Line;
    }
}
class SetStatment
{
    public $Set = [];
    /**
     * Create a New Set Statment
     * @param string|array $columnName The name of the Column(s).
     * @param string|int|float|double|array $NewValue The Value(s) of the Column(s).
     */
    public function __construct($columnName = null, $NewValue = null)
    {
        if ($columnName == null) return;
        if (is_string($columnName)) $this->Attach($columnName, $NewValue);
        if (is_array($columnName)) {
            for ($i = 0; $i < count($columnName); $i++) {
                $this->Attach($columnName[$i], $NewValue[$i]);
            }
        }
    }
    /**
     * Add in Set statment new Value
     * @param string $ColumnName The name of the Column.
     * @param string|int|float|double $NewValue The Value of the Column.
     */
    public function Attach($ColumnName, $NewValue)
    {
        array_push($this->Set, new Cell($ColumnName, $NewValue));
    }
    /**
     * Generate the Set statment
     */
    public function GenerateSet()
    {
        if (count($this->Set) == 0) return null;
        $Line = "";
        for ($i = 0; $i < count($this->Set); $i++) {
            $Line .= $this->Set[$i]->ColumnName . "=";
            if ($this->Set[$i]->IsString) $Line .= "'" . $this->Set[$i]->Value . "'";
            else $Line .= "" . $this->Set[$i]->Value;
            if ($i < count($this->Set) - 1) $Line .= ", ";
        }
        return $Line;
    }
}
class TableManger
{
    private $TableName = "";
    private $SqlConnection;
    /**
     * Create New Inistance of Table Manger
     * ******Please Ensure the Database Name******
     * @param string $TableName The name of the Table.
     */
    public function __construct($TableName)
    {
        $this->TableName = $TableName;
        $this->SqlConnection = new mysqli("localhost", "root", "", "flexable_progate");
    }
    /**
     * To Execute A Custom SQL statement
     * ******Please Ensure the Database Name******
     * @param string $SQL The SQL statement.
     */
    public static function ExecuteSQL($SQL)
    {
        if ($SQL == "") return;
        $SqlConnection = new mysqli("localhost", "root", "", "flexable_progate");
        $Data = $SqlConnection->query($SQL);
        if ($Data instanceof mysqli_result) {
            $Array = [];
            while ($row = $Data->fetch_assoc()) {
                array_push($Array, $row);
            }
            return $Array;
        } else return $Data;
    }
    /**
     * To Get Information from the Table
     * @param Condition $var The Condition of the Filter.
     * @param int $Limit Limit the Results
     * @return array 2D Array of strings The Returned Data You want
     */
    public function GetAll(Condition $var = null, int $Limit = 0)
    {
        $Condition = "";
        if ($var != null && count($var->condition) != 0) $Condition = $var->GenerateCondition();
        if ($Condition == "") $SqlStatement = "Select * From " . $this->TableName;
        else $SqlStatement = "Select * From " . $this->TableName . " Where " . $Condition;
        if ($Limit != 0) $SqlStatement .= " Limit " . $Limit;
        $Data = $this->SqlConnection->query($SqlStatement);
        $Array = [];
        while ($row = $Data->fetch_assoc()) {
            array_push($Array, $row);
        }
        return $Array;
    }
    /**
     * To Insert Data to the Table
     * @param InsertStatment $var The Insert Statement.
     */
    public function Insert(InsertStatment $var)
    {
        $Data = $var->GenerateInsertStatment();
        $SqlStatement = "Insert Into " . $this->TableName . " " . $Data;
        $this->SqlConnection->query($SqlStatement);
    }
    /**
     * To Delete Information from the Table
     * @param Condition $var The Condition of the Filter.
     */
    public function Delete(Condition $var = null)
    {
        $Condition = "";
        if ($var != null && count($var->condition) != 0) $Condition = $var->GenerateCondition();
        if ($Condition == "") $SqlStatement = "Delete From " . $this->TableName;
        else $SqlStatement = "Delete From " . $this->TableName . " Where " . $Condition;
        $this->SqlConnection->query($SqlStatement);
    }
    /**
     * To Update Information from the Table
     * @param Condition $Condition The Condition of the Filter.
     * @param SetStatment $Set The Set Statement you want to Update.
     */
    public function Update(Condition $Condition, SetStatment $Set)
    {
        $con = $Condition->GenerateCondition();
        $set = $Set->GenerateSet();
        $SqlStatement = "Update " . $this->TableName . " Set " . $set . " Where " . $con;
        $this->SqlConnection->query($SqlStatement);
    }
}


// $test = new TableManger("School");

// Insert Data into the Table School
// Insert Into School (Name, Age, Level) values ('George', 20, 3)
// $test->Insert(new InsertStatment(["Name", "Age", "Level"], ["George", 20, 3]));


// Update Data from Table School
// Update School Set Age=21, Level=4 Where Name Like '%George%'
// $test->Update(new Condition("Name", "George"), new SetStatment(["Age", "Level"], [21, 4]));

// Delete Data from table School where Name = "George" and Age > 21
// Delete From School Where Name Like '%George%' and Age > 21
// $test->Delete(new Condition(["Name", "Age"], ["George", 21], [0, 1]));

// get All Data from Table School
// Select * From School Where Age < 20
// $test->GetAll(new Condition("Age", 20, -1)); // Result 2D Array of the Data returned
