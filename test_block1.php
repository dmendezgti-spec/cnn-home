<?php
require('wp-load.php');
require_once('_includes/versions/v1/functions_template_home_v2.php');
$t = new templateBlogHome();
$out = $t->bloque_1([['titulo' => 'test']], 'desktop', ['section' => false]);
if (stripos($out, 'Daniel') !== false) {
    echo "\n\nYES IT IS IN THE OUTPUT!\n";
}
else {
    echo "\n\nNO Daniel NOT FOUND in output string!\n";
}
