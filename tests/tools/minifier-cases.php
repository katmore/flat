<?php
// Emit the shared regression cases for the JavaScript execution check.
require '/opt/flat-test/bootstrap.php';
$cases = array_merge(
    \flat\test\Unit\Vendor\JsMinifierTest::commentPrograms(),
    \flat\test\Unit\Vendor\JsMinifierTest::modernPrograms()
);
foreach ($cases as $case) {
    echo json_encode([
        'source' => $case[0],
        'minified' => \flat\vendor\tedious\JShrink\minifier::minify($case[0]),
        'expected' => $case[2],
    ], JSON_THROW_ON_ERROR), "\n";
}
