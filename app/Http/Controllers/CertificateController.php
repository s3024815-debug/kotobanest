<?php
namespace App\Http\Controllers;
use App\Models\Certificate; use App\Services\SimpleCertificatePdf; use Illuminate\Http\Response;
class CertificateController extends Controller {
 public function index(){ $certificates=Certificate::with('course')->where('user_id',auth()->id())->latest('issued_at')->get(); return view('certificates.index',compact('certificates')); }
 public function show(Certificate $certificate){abort_unless($certificate->user_id===auth()->id(),403);$certificate->load('user','course');return view('certificates.show',compact('certificate'));}
 public function download(Certificate $certificate): Response {abort_unless($certificate->user_id===auth()->id(),403);$certificate->load('user','course');$pdf=SimpleCertificatePdf::make($certificate);return response($pdf,200,['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="KotobaNest-'.$certificate->certificate_code.'.pdf"']);}
 public function verify(string $code){$certificate=Certificate::with('user','course')->where('certificate_code',$code)->firstOrFail();return view('certificates.verify',compact('certificate'));}
}
