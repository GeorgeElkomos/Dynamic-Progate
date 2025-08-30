<?php
include_once "shared.php";
class InventoryTypeView
{
	private function __construct()
	{
	}
	public static function Message(string $Message)
	{
		echo "$Message<br>";
	}
	public static function ChangeLocation(string $Location)
	{
		echo (" <script> location.replace('$Location'); </script>");
	}
	public static function GetInfo()
	{
		$Info = new InventoryType();
		if (isset($_REQUEST["Id"])) $Info->setId(Encryption::Decrypt($_REQUEST["Id"]));
		if (isset($_REQUEST["Name"])) $Info->setName(Encryption::Decrypt($_REQUEST["Name"]));
		return $Info;
	}
	public static function Index(InventoryType $Info, $AllInfo)
	{
		HTML::Header('InventoryType');
		$Table = new Table("InventoryType");
		$Row = new Row();
		$Row->Attach(new Data("Id"));
		$Row->Attach(new Data("Name"));
		$Row->Attach(new Data("Update"));
		$Row->Attach(new Data("Delete"));
		$Table->Attach($Row);
		if ($AllInfo != false) {
			foreach ($AllInfo as $Data) {
				$Row = new Row();
				$Row->Attach(new Data($Data->getId()));
				$Row->Attach(new Data($Data->getName()));
				$Row->Attach(new Data("Update", "update.php?Id=" . $Data->getId()));
				$Row->Attach(new Data("Delete", "delete.php?Id=" . $Data->getId()));
				$Table->Attach($Row);
			}
		}
		$Table->Display();
		echo '<a href=create.php>Add</a>';
		HTML::Footer();
	}
	// public static function Create($ActionFile)
	// {
	// 	HTML::Header('InventoryType');
	// 	$Form = new Form();
	// 	$Form->setTitle('Add InventoryType');
	// 	$Form->setActionFile($ActionFile);
	// 	$Form->Attach(new Text("Name", "Name", "text"));
	// 	$Form->Attach(new Submit("Submit", "Add"));
	// 	$Form->DisplayForm();
	// 	echo '<a href=index.php>InventoryType</a><br>';
	// 	HTML::Footer();
	// 	if ($Form->InfoIsTaken()) {
	// 		$Info = new InventoryType();
	// 		$Info->setName($_REQUEST["Name"]);
	// 		return $Info;
	// 	}
	// 	return null;
	// }

	private static function CreateForm($ActionFile, $Name = "", $ValueIds = [], $ValueName = [""], $ValueType = [""], $Values = [[""]])
	{
?>
		<form method="post" action="<?php echo $ActionFile ?>" id="TheMyFrom">
			<div style="width:MAX; margin:10px;">
				<div class="card card-primary">
					<div class="card-header">
						<h3 class="card-title">Type Name</h3>
					</div>
					<div class="card-body">
						<?php
						$TextName = new Text("Name", "Name", null, $Name);
						$TextName->Display();
						?>
					</div>
				</div>
			</div>
			<?php
			for ($i = 0; $i < count($ValueName); $i++) {
			?>
				<div style="width:MAX; margin:10px;" id="Value<?php echo ($i + 1) ?>" class="TheMainValueData">
					<input type="hidden" name="Ids[]" value='<?php echo $ValueIds[$i] ?>'>
					<div class="card card-primary">
						<div class="card-header">
							<h3 class="card-title">Value <?php echo ($i + 1) ?></h3>
							<button style="float:right;" class="btn btn-danger" type='button' onclick="RemoveValue(this)">Remove Value</button>
						</div>
						<div class="card-body">
							<table>
								<tbody>
									<tr>
										<td class="col-2">
											<div class="form-group">
												<label for="ValueName">Value Name</label>
												<input type="text" value="<?php echo $ValueName[$i]; ?>" class="form-control" placeholder="Value Name" name="ValueName[]">
											</div>
										</td>
										<td class="col-3">
											<div class="form-group">
												<label>Value Type</label>
												<select onchange="OnSelectChange(this);" name="ValueType[]" class="form-control MySelectType" style="width: 100%;">
													<option value="Text" <?php if ($ValueType[$i] == "Text") echo "selected" ?>>Text</option>
													<option value="Number" <?php if ($ValueType[$i] == "Number") echo "selected" ?>>Number</option>
													<option value="Date" <?php if ($ValueType[$i] == "Date") echo "selected" ?>>Date</option>
													<option value="Time" <?php if ($ValueType[$i] == "Time") echo "selected" ?>>Time</option>
													<option value="DateTime" <?php if ($ValueType[$i] == "DateTime") echo "selected" ?>>DateTime</option>
													<option value="Values" <?php if ($ValueType[$i] == "Values") echo "selected" ?>>Values</option>
													<option value="Calculated" <?php if ($ValueType[$i] == "Calculated") echo "selected" ?>>Calculated</option>
												</select>
											</div>
										</td>
										<td class="col-4">
											<div class="form-group">
												<label for="Values">Values</label>
												<input type="Text" <?php if ($ValueType[$i] != "Values") echo "readonly" ?> value="<?php echo $Values[$i][0]; ?>" class="form-control Values" placeholder="Value" name="Values[<?php echo $i ?>][]">
											</div>
										</td>
										<td class="col-2 MyButton">
											<div class="form-group">
												<button class="btn btn-primary" <?php if ($ValueType[$i] != "Values") echo "disabled" ?> type='button' onclick="AddText(this)">Add Value</button>
											</div>
										</td>
										<td class="col-5 MyCalculation">
											<div class="form-group">
												<label for="Values">Equation</label>
												<div oninput="CopyContent(this);" contenteditable style="padding: 3px;border-color: gray;border-radius: 5px; border-style: solid; border-width: 1px;"><?php $String = $Values[$i][0];
																																																		$String = str_replace("{", "<span style='color: red' contenteditable='false'>{", $String);
																																																		$String = str_replace('}', '}</span>', $String);
																																																		echo $String;
																																																		?></div>
												<input type="hidden" name="Values[<?php echo $i ?>][]" value="<?php $String = $Values[$i][0];
																												$String = str_replace("{", "<span style='color: red' contenteditable='false'>{", $String);
																												$String = str_replace('}', '}</span>', $String);
																												echo $String;
																												?>">
											</div>
										</td>
										<td class="col-2 MyCalculation">
											<div class="form-group">
												<select class="form-control MySelectCalculation" style="width: 100%;" onchange="SelectCalculation(this);">
													<option value="none" selected disabled hidden>Select an Option</option>
													<option value="Stock">Stock</option>
												</select>
											</div>
										</td>
									</tr>
									<?php
									for ($j = 1; $j < count($Values[$i]); $j++) {
									?>
										<tr>
											<td class="col-2"></td>
											<td class="col-3"></td>
											<td class="col-4">
												<div class="form-group"><input type="Text" value="<?php echo $Values[$i][$j]; ?>" class="form-control Values" placeholder="Value" name="Values[<?php echo $i ?>][]"></div>
											</td>
											<td><button class="btn btn-danger" type="button" onclick="RemoveRow(this)">Remove</button> </td>
										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			<?php
			}
			?>

			<center>
				<div class="row" id="MyMainButton" style="margin:10px;">
					<button type="submit" class="btn btn-primary col-7" style="margin:10px;">Submit</button>
					<button class="btn btn-secondary col-4" style="margin:10px;" type='button' onclick="AddValue()">Add Value</button>
				</div>
			</center>
		</form>
		<script>
			function CopyContent(e) {
				e.nextElementSibling.value = e.innerHTML;
			}

			function setEndOfContenteditable(contentEditableElement) {
				var range, selection;
				if (document.createRange) //Firefox, Chrome, Opera, Safari, IE 9+
				{
					range = document.createRange(); //Create a range (a range is a like the selection but invisible)
					range.selectNodeContents(contentEditableElement); //Select the entire contents of the element with the range
					range.collapse(false); //collapse the range to the end point. false means collapse to end rather than the start
					selection = window.getSelection(); //get the selection object (allows you to change selection)
					selection.removeAllRanges(); //remove any selections already made
					selection.addRange(range); //make the range you have just created the visible selection
				} else if (document.selection) //IE 8 and lower
				{
					range = document.body.createTextRange(); //Create a range (a range is a like the selection but invisible)
					range.moveToElementText(contentEditableElement); //Select the entire contents of the element with the range
					range.collapse(false); //collapse the range to the end point. false means collapse to end rather than the start
					range.select(); //Select the range (make it the visible selection
				}
			}

			function elementContainsSelection(el) {
				var sel;
				if (window.getSelection) {
					sel = window.getSelection();
					if (sel.rangeCount > 0) {
						for (var i = 0; i < sel.rangeCount; ++i) {
							if (!isOrContains(sel.getRangeAt(i).commonAncestorContainer, el)) {
								return false;
							}
						}
						return true;
					}
				} else if ((sel = document.selection) && sel.type != "Control") {
					return isOrContains(sel.createRange().parentElement(), el);
				}
				return false;
			}

			function isOrContains(node, container) {
				while (node) {
					if (node === container) {
						return true;
					}
					node = node.parentNode;
				}
				return false;
			}

			function pasteHtmlAtCaret(html, el) {
				var sel, range;
				if (window.getSelection) {
					// IE9 and non-IE
					sel = window.getSelection();
					if (elementContainsSelection(el)) {
						if (sel.getRangeAt && sel.rangeCount) {
							range = sel.getRangeAt(0);
							range.deleteContents();

							// Range.createContextualFragment() would be useful here but is
							// non-standard and not supported in all browsers (IE9, for one)
							var el = document.createElement("div");
							el.innerHTML = html;
							var frag = document.createDocumentFragment(),
								node, lastNode;
							while ((node = el.firstChild)) {
								lastNode = frag.appendChild(node);
							}
							range.insertNode(frag);

							// Preserve the selection
							if (lastNode) {
								range = range.cloneRange();
								range.setStartAfter(lastNode);
								range.collapse(false);
								sel.removeAllRanges();
								sel.addRange(range);
							}
						} else if (document.selection && document.selection.type != "Control") {
							// IE < 9
							document.selection.createRange().pasteHTML(html);
						}
					} else {
						setEndOfContenteditable(el);
						pasteHtmlAtCaret(html, el);
					}
				}

			}


			function SelectCalculation(D) {
				// D.parentNode.parentNode.parentNode.children[4].children[0].children[1].value += "{" + D.value + "}";
				pasteHtmlAtCaret("<span style='color: red' contenteditable='false'>{" + D.value + "}</span>", D.parentNode.parentNode.parentNode.children[4].children[0].children[1]);
				D.parentNode.parentNode.parentNode.children[4].children[0].children[2].value = D.parentNode.parentNode.parentNode.children[4].children[0].children[1].innerHTML;
				D.selectedIndex = 0;
			}

			function RemoveRow(D) {
				D.parentNode.parentNode.remove();
			}

			function RemoveValue(D) {
				D.parentNode.parentNode.parentNode.remove();
			}

			function AddText(D) {
				Table = D.parentNode.parentNode.parentNode.parentNode;
				Name = Table.children[0].children[2].children[0].children[1].name;
				Table.insertAdjacentHTML('beforeend', '<tr><td class = "col-2"></td><td class = "col-3" ></td><td class = "col-4" ><div class = "form-group" ><input type = "Text" value = "" class = "form-control Values" placeholder = "Value" name = "' + Name + '" ></div> </td><td><button class="btn btn-danger" type="button" onclick="RemoveRow(this)">Remove</button> </td> </tr>');
			}
			MainDivValue = document.getElementById("Value1").cloneNode(true);
			MainDivValue.id = "";

			function AddValue() {
				Count++;
				New = MainDivValue.cloneNode(true);
				New.id = "Value" + Count;
				New.children[0].value = 'null';
				New.childNodes[3].childNodes[1].childNodes[1].innerHTML = "Value " + Count;
				New.children[1].children[1].children[0].children[0].children[0].children[2].children[0].children[1].name = "Values[" + (Count - 1) + "][]";
				New.children[1].children[1].children[0].children[0].children[0].children[0].children[0].children[1].value = "";
				New.children[1].children[1].children[0].children[0].children[0].children[1].children[0].children[1].selectedIndex = 0;
				New.children[1].children[1].children[0].children[0].children[0].children[4].children[0].children[2].name = "Values[" + (Count - 1) + "][]";
				New.children[1].children[1].children[0].children[0].children[0].children[4].children[0].children[1].innerHTML = "";
				e = New.children[1].children[1].children[0].children[0].children[0].children[1].children[0].children[1];
				Table = e.parentNode.parentNode.parentNode.parentNode;
				vs = Table.getElementsByClassName("Values");
				for (let i = 1; i < vs.length; i++) {
					const v = vs[i];
					v.parentNode.parentNode.parentNode.remove()
					i--;
				}
				vs[0].value = "";
				vs[0].readOnly = true;
				v = Table.getElementsByClassName("MyButton")[0];
				v.childNodes[1].childNodes[1].disabled = true;
				b = document.getElementById("MyMainButton");
				b.parentNode.insertBefore(New, b);
				MySelectType = document.getElementsByClassName("MySelectType");
				for (let i = 0; i < MySelectType.length; i++) {
					const element = MySelectType[i];
					OnSelectChange(element);
				}
			}
			Count = <?php echo count($ValueName) ?>;

			function OnSelectChange(e) {
				if (e.value == "Values") {
					Table = e.parentNode.parentNode.parentNode.parentNode;
					vs = Table.getElementsByClassName("Values");
					for (let i = 0; i < vs.length; i++) {
						const v = vs[i];
						v.readOnly = false;
						v.parentNode.parentNode.hidden = false;
					}
					v = Table.getElementsByClassName("MyButton")[0];
					v.childNodes[1].childNodes[1].disabled = false;
					v.hidden = false
				} else {
					Table = e.parentNode.parentNode.parentNode.parentNode;
					vs = Table.getElementsByClassName("Values");
					for (let i = 1; i < vs.length; i++) {
						const v = vs[i];
						v.parentNode.parentNode.parentNode.remove()
						i--;
					}
					vs[0].value = "";
					vs[0].readOnly = true;
					vs[0].parentNode.parentNode.hidden = true;
					v = Table.getElementsByClassName("MyButton")[0];
					v.childNodes[1].childNodes[1].disabled = true;
					v.hidden = true;
				}
				if (e.value == "Calculated") {
					Table = e.parentNode.parentNode.parentNode;
					vs = Table.getElementsByClassName("MyCalculation");
					for (let i = 0; i < vs.length; i++) {
						const element = vs[i];
						element.hidden = false;
					}
				} else {
					Table = e.parentNode.parentNode.parentNode;
					vs = Table.getElementsByClassName("MyCalculation");
					for (let i = 0; i < vs.length; i++) {
						const element = vs[i];
						element.hidden = true;
					}
				}
				vs = document.getElementsByClassName("MySelectType");
				Numbers = [];
				for (let i = 0; i < vs.length; i++) {
					const element = vs[i];
					if (element.value == "Number") {
						Numbers.push(element.parentNode.parentNode.parentNode.children[0].children[0].children[1].value);
					}
				}
				vs = document.getElementsByClassName("MySelectCalculation");
				for (let i = 0; i < vs.length; i++) {
					const element = vs[i];
					element.innerHTML = "<option value='none' selected disabled hidden>Select an Option</option><option value='Stock'>Stock</option>";
					for (let i = 0; i < Numbers.length; i++) {
						const num = Numbers[i];
						element.innerHTML += "<option value=" + num + ">" + num + "</option>";
					}
				}
			}
			MySelectType = document.getElementsByClassName("MySelectType");
			for (let i = 0; i < MySelectType.length; i++) {
				const element = MySelectType[i];
				OnSelectChange(element);
			}
		</script>
<?php
	}
	public static function Create($ActionFile)
	{
		HTML::Header('Create Inventory Type');
		self::CreateForm($ActionFile);
		HTML::Footer();
	}
	public static function Update($ActionFile, $Name, $ValueIds = [], $ValueName = [""], $ValueType = [""], $Values = [[""]])
	{
		HTML::Header('Update Inventory Type');
		self::CreateForm($ActionFile, $Name, $ValueIds, $ValueName, $ValueType, $Values);
		HTML::Footer();
	}
}
