<?php
function inside($n) {
	return $n * 2;
}

function inside_calls($back) {
	$a = $back(20);

	return $a + 2;
}
