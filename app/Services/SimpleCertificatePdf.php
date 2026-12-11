<?php
namespace App\Services;
use App\Models\Certificate;
class SimpleCertificatePdf {
    public static function make(Certificate $c): string {
        $name=self::clean($c->user->name); $course=self::clean($c->course->title); $code=self::clean($c->certificate_code); $date=$c->issued_at->format('F j, Y');
        $lines=[['KotobaNest',26,240,700],['Certificate of Completion',22,165,650],["This certifies that",12,250,590],[$name,20,220,545],["successfully completed",12,245,505],[$course,18,190,460],["Final score: {$c->final_score}%",12,245,410],["Issued: {$date}",11,245,375],["Certificate ID: {$code}",10,220,340]];
        $stream="0.10 0.13 0.25 rg\n40 40 515 720 re S\n";
        foreach($lines as [$text,$size,$x,$y]){$stream.="BT /F1 {$size} Tf {$x} {$y} Td (".self::esc($text).") Tj ET\n";}
        $objects=[];
        $objects[]="<< /Type /Catalog /Pages 2 0 R >>";
        $objects[]="<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[]="<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>";
        $objects[]="<< /Length ".strlen($stream)." >>\nstream\n{$stream}endstream";
        $objects[]="<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";
        $pdf="%PDF-1.4\n";$offsets=[0];
        foreach($objects as $i=>$obj){$offsets[]=strlen($pdf);$n=$i+1;$pdf.="{$n} 0 obj\n{$obj}\nendobj\n";}
        $xref=strlen($pdf);$pdf.="xref\n0 ".(count($objects)+1)."\n0000000000 65535 f \n";foreach(array_slice($offsets,1) as $o)$pdf.=sprintf("%010d 00000 n \n",$o);$pdf.="trailer << /Size ".(count($objects)+1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF"; return $pdf;
    }
    private static function esc($s){return str_replace(['\\','(',')'],['\\\\','\\(','\\)'],$s);} private static function clean($s){return preg_replace('/[^\x20-\x7E]/','',$s) ?: 'KotobaNest Learner';}
}
