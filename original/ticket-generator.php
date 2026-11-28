<?php

// Original excerpt from wp-content/mu-plugins/kis-ticket-generator.php.
function kis_ticket_order_pdf($order){
    kis_ticket_load_pdf_libs();$pdf=new TCPDF('P','mm','A4',true,'UTF-8',false);
    $pdf->SetCreator('Klassik in Stetten e.V.');$pdf->SetAuthor('Klassik in Stetten e.V.');$pdf->setPrintHeader(false);$pdf->setPrintFooter(false);$pdf->SetMargins(12,12,12);$pdf->SetAutoPageBreak(false,0);$pdf->SetTitle('Digitales Abo');
    $red=[157,31,47];$season=(string)($order['season']??'');
    foreach((array)($order['ticket_ids']??[]) as $id){
        $pdf->AddPage();$pdf->SetFillColor(248,244,238);$pdf->Rect(12,12,186,273,'F');
        $pdf->SetTextColor(...$red);$pdf->SetFont('dejavusans','B',21);$pdf->SetXY(22,25);$pdf->Cell(166,10,'KLASSIK IN STETTEN',0,1,'C');
        $pdf->SetTextColor(31,29,27);$pdf->SetFont('dejavusans','B',16);$pdf->SetXY(22,52);$pdf->Cell(166,8,'Abo Saison 26/27',0,1,'C');
        $pdf->SetFont('dejavusans','',11);$pdf->SetXY(22,68);$pdf->Cell(166,6,(string)($order['name']??''),0,1,'C');$pdf->SetDrawColor(...$red);$pdf->Line(35,80,175,80);
        $pdf->SetFont('dejavusans','B',12);$pdf->SetXY(25,87);$pdf->MultiCell(160,6,(string)($order['detail']??'Abo Saison 26/27 · 6 Konzerte zum Preis von 5'),0,'C');
        kis_ticket_draw_season_collage($pdf,$season,30,106,150,62);
        $pdf->SetFont('dejavusans','B',13);$pdf->SetXY(25,177);$pdf->Cell(160,7,'Abo-Einlass-ID: '.$id,0,1,'C');
        $pdf->SetFont('dejavusans','',8);$pdf->SetXY(30,192);$pdf->MultiCell(150,5,'Dieses Abo bitte am Smartphone vorzeigen oder selbst ausdrucken. Es ist für alle sechs Konzerte der Saison gültig.',0,'C');
        kis_ticket_draw_logo_row($pdf,$season,30,242,150,12,6);
    }
    $tmp=wp_tempnam('kis-digital-abo');$file=$tmp.'.pdf';@unlink($tmp);$pdf->Output($file,'F');return $file;
}
