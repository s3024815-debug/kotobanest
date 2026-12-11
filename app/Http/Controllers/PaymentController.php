<?php
namespace App\Http\Controllers;
use App\Models\Course;use App\Models\CourseEnrollment;use App\Models\Payment;use App\Services\LocalizedPrice;use Illuminate\Http\Request;use Illuminate\Support\Facades\Http;
class PaymentController extends Controller {
 public function checkout(Request $request,Course $course){
   abort_unless($course->is_published,404);$currency=LocalizedPrice::currency(auth()->user(),$request->query('currency'));$displayPrice=LocalizedPrice::display($course,$currency);
   return view('payments.checkout',compact('course','currency','displayPrice'));
 }
 public function create(Request $request,Course $course){
   abort_unless($course->is_premium && $course->price_jpy>0,422);
   $secret=config('services.stripe.secret') ?: env('STRIPE_SECRET');
   if(!$secret)return back()->with('error','Stripe is not configured. Add STRIPE_SECRET in the hosting environment.');
   $displayCurrency=LocalizedPrice::currency(auth()->user(),$request->input('currency'));
   $currency=LocalizedPrice::stripeCurrency($displayCurrency);
   $amount=LocalizedPrice::stripeAmount($course,$currency);
   $payload=[
     'mode'=>'payment','success_url'=>route('payments.success',$course).'?session_id={CHECKOUT_SESSION_ID}','cancel_url'=>route('payments.checkout',$course),
     'customer_email'=>auth()->user()->email,'metadata[user_id]'=>auth()->id(),'metadata[course_id]'=>$course->id,
     'line_items[0][quantity]'=>1,'line_items[0][price_data][currency]'=>strtolower($currency),'line_items[0][price_data][unit_amount]'=>$amount,
     'line_items[0][price_data][product_data][name]'=>$course->title,
   ];
   $response=Http::withBasicAuth($secret,'')->asForm()->post('https://api.stripe.com/v1/checkout/sessions',$payload);
   if(!$response->successful())return back()->with('error','Stripe checkout could not be created: '.($response->json('error.message')??'Unknown error'));
   $session=$response->json();
   Payment::updateOrCreate(['provider_reference'=>$session['id']],['user_id'=>auth()->id(),'course_id'=>$course->id,'provider'=>'stripe','currency'=>$currency,'amount'=>$amount,'status'=>'pending','meta'=>array_merge($session,['display_currency'=>$displayCurrency])]);
   return redirect()->away($session['url']);
 }
 public function success(Request $request,Course $course){
   $sessionId=$request->query('session_id');$secret=config('services.stripe.secret') ?: env('STRIPE_SECRET');abort_unless($sessionId&&$secret,404);
   $response=Http::withBasicAuth($secret,'')->get('https://api.stripe.com/v1/checkout/sessions/'.$sessionId);abort_unless($response->successful(),422);
   $session=$response->json();abort_unless(($session['payment_status']??null)==='paid' && (int)($session['metadata']['user_id']??0)===auth()->id() && (int)($session['metadata']['course_id']??0)===$course->id,403);
   Payment::where('provider_reference',$sessionId)->update(['status'=>'paid','paid_at'=>now(),'meta'=>$session]);
   CourseEnrollment::firstOrCreate(['user_id'=>auth()->id(),'course_id'=>$course->id],['enrolled_at'=>now()]);auth()->user()->update(['active_course_id'=>$course->id,'current_jlpt'=>$course->level]);
   return redirect()->route('courses.show',$course)->with('success','Payment confirmed. Your course is unlocked.');
 }
 public function webhook(Request $request){
   $secret=env('STRIPE_WEBHOOK_SECRET'); if(!$secret)return response('Webhook secret missing',500);
   $payload=$request->getContent();$sig=$request->header('Stripe-Signature','');$parts=[];foreach(explode(',',$sig) as $piece){[$k,$v]=array_pad(explode('=',$piece,2),2,null);if($k&&$v)$parts[$k][]=$v;}
   $timestamp=(int)($parts['t'][0]??0);$signatures=$parts['v1']??[];if(!$timestamp||abs(time()-$timestamp)>300)return response('Invalid timestamp',400);
   $expected=hash_hmac('sha256',$timestamp.'.'.$payload,$secret);$valid=false;foreach($signatures as $candidate){if(hash_equals($expected,$candidate)){$valid=true;break;}}if(!$valid)return response('Invalid signature',400);
   $event=json_decode($payload,true);if(($event['type']??'')==='checkout.session.completed'){$session=$event['data']['object']??[];$userId=(int)($session['metadata']['user_id']??0);$courseId=(int)($session['metadata']['course_id']??0);if($userId&&$courseId&&($session['payment_status']??'')==='paid'){$payment=Payment::updateOrCreate(['provider_reference'=>$session['id']],[ 'user_id'=>$userId,'course_id'=>$courseId,'provider'=>'stripe','currency'=>strtoupper($session['currency']??'JPY'),'amount'=>(int)($session['amount_total']??0),'status'=>'paid','meta'=>$session,'paid_at'=>now() ]);CourseEnrollment::firstOrCreate(['user_id'=>$userId,'course_id'=>$courseId],['enrolled_at'=>now()]);$user=\App\Models\User::find($userId);$course=Course::find($courseId);if($user&&$course&&!$user->active_course_id)$user->update(['active_course_id'=>$courseId,'current_jlpt'=>$course->level]);}}
   return response('ok',200);
 }

}
