<?php
function IncludePath($Path) {
    if(file_exists($Path)) include_once "$Path";
    else if(file_exists("../".$Path)) include_once "../". $Path;
    else if (file_exists("../../" . $Path)) include_once "../../" . $Path;
}


?>