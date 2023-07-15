<?php 
$jsFiles = [
    'js/jquery-3.1.1.min.js', 
    'js/jquery-ui.min.js', 
    'js/jquery-migrate-3.0.0.min.js', 
    'js/jquery-migrate-1.4.1.min.js', 
    'js/jquery.form.min.js', 
    'datatables/datatables.min.js', 
    'js/bootstrap.min.js', 
    'js/jquery-mask-1.3.1.js', 
    'editable/js/bootstrap-editable.min.js', 
    'js/jquery.tablednd.0.7.js', 
    'js/chosen/chosen.jquery.min.js', 
    'js/sel/sel.js', 
    'js/jquery.confirm.min.js', 
    'bootstrap-toggle/js/bootstrap-toggle.min.js', 
    'tagsinput/bootstrap-tagsinput.js', 
    'validation/jquery.validate.min.js'
];
$buffer = '';
foreach( $jsFiles as $cssFile ) 
{
    $buffer .= file_get_contents($cssFile);
}
$buffer = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $buffer);
$buffer = str_replace(': ', ':', $buffer);
ob_start('ob_gzhandler');
header('Cache-Control: public');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 86400) . ' GMT');
header('Content-type: text/javascript');
echo $buffer;
