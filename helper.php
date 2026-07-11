<?php
$language = isset($_GET["lang"])?$_GET["lang"]:"eng";
$lang_path = "languages/".$language.".json";
$lang_obj = null;
if (file_exists($lang_path)) {
    $lang_obj = file_get_contents($lang_path);
    $lang_obj = json_decode($lang_obj,true);
}


function __($text){
    global $lang_obj;
    echo isset($lang_obj[$text]) ? $lang_obj[$text] : $text;
}

function textDirection(){
    global $language;
    $rtl = ["urdu","arabic"];
    echo in_array($language,$rtl)?"rtl":"ltr";
}