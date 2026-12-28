--TEST--
calls into and out of pcov.directory
--SKIPIF--
<?php if (!extension_loaded("pcov")) print "skip"; ?>
--INI--
pcov.enabled = 1
pcov.directory = {PWD}/inside
--FILE--
<?php
require __DIR__ . "/inside/015.inc";

function outside($n) {
	return inside($n);
}

\pcov\start();
var_dump(inside_calls("outside"));
\pcov\stop();

foreach (\pcov\collect() as $file => $lines) {
	$ran = array_keys(array_filter($lines, function ($hits) { return $hits > 0; }));
	sort($ran);
	echo basename($file), ": ", implode(",", $ran), "\n";
}
?>
--EXPECT--
int(42)
015.inc: 3,7,9
