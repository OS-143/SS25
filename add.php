<?php

$x = new DOMDocument();
$x->load("cricket.xml");

$root = $x->documentElement;

$t = $x->createElement("Team");
$t->setAttribute("country","India");

$p = $x->createElement("player","Virat");
$r = $x->createElement("runs","12000");
$w = $x->createElement("wicket","5");

$t->appendChild($p);
$t->appendChild($r);
$t->appendChild($w);

$root->appendChild($t);

$x->save("cricket.xml");

echo "Data Added";

?>