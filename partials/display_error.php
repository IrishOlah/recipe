<?php
// We turned on error display so we can see runtime errors directly in the browser.
// This includes warnings, notices, and fatal errors, which is very helpful while developing.
ini_set('display_errors', 1);

// We also enabled startup error display in case something goes wrong
// while PHP is loading or configuring, since these errors are hidden by default.
ini_set('display_startup_errors', 1);

// This setting shows all types of PHP errors so nothing important is missed,
// including warnings, notices, deprecated messages, strict messages, and fatal errors.
error_reporting(E_ALL);
