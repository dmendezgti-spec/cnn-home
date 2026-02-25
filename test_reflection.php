<?php
require('wp-load.php');
require_once('_includes/versions/v1/functions_template_home_v2.php');
$ref = new ReflectionClass('templateBlogHome');
echo "\n\nCLASS LOADED FROM: " . $ref->getFileName() . "\n\n";
