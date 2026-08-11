<?php


require_once("dompdf/dompdf_config.inc.php");

$html =
  '<html><body>'.
  '<table width=800 border=1>'.
   '<tr><td width=200>Test</td><td width=500>Test</td></tr>'.
   '<tr><td colspan=2></td></tr>'.
   '<tr><td colspan=2></td></tr>'.
   '<tr><td colspan=2></td></tr>'.
   '<tr><td colspan=2></td></tr>'.
   '<tr><td colspan=2></td></tr>'.
  '</table'.
  '</body></html>';

$dompdf = new DOMPDF();
$dompdf->load_html($html);
$dompdf->render();
$dompdf->stream('laporan.pdf');

?>