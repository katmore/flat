<?php
// Install before autoloading/discovery: PHPUnit's per-test handler starts later.
if (error_reporting() !== E_ALL) {
    throw new RuntimeException('The test harness requires E_ALL');
}
set_error_handler(static function ($severity, $message, $file, $line) {
    // Respect only PHP's current mask (the asset realpath exception in AGENTS.md).
    // The harness itself never changes that mask or filters a diagnostic.
    if (!(error_reporting() & $severity)) return false;
    throw new ErrorException($message, 0, $severity, $file, $line);
});
