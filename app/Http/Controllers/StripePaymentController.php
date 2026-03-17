<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe; 
use Stripe\Checkout\Session;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Log;
use App\Models\Donation;
use App\Models\Sponsor;
use App\Models\Parents;
use App\Models\School;


class StripePaymentController extends Controller
{
    public function checkout(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $sessionId = $request->get('session_id');
        if($sessionId == ''){
            return redirect($request->session()->all()['_previous']['url'])->with('status', 'Payment was canceled.');
        }
        $session = Session::retrieve($sessionId);
        $paymentIntentId = $session->payment_intent;
        
        if($request->get('type') == 'registration'){
            $parent = Parents::where('payment_id', $sessionId)->first();
            // dd($parent);

            $parent->update(['payment_id' => $paymentIntentId, 'status' => 'paid']);
            if ($request->query('success')) {
                $email = $parent->email;
                $password = $parent->password;
                $school = School::find($parent->school_id);
                return view('frontend/auto-login',compact('school','email', 'password'));
            }
        }else if($request->get('type') == 'donation'){
            $donation = Donation::where('payment_id', $sessionId);
            $donation->update(['payment_id' => $paymentIntentId, 'status' => 'paid']);
        }else if($request->get('type') == 'sponsor'){
            $sponsor = Sponsor::where('payment_id', $sessionId);
            $sponsor->update(['payment_id' => $paymentIntentId]);
        }

        if ($request->query('success')) {
            return redirect('/login')->with('status', 'Payment successful! Thank you for your donation.');
        } elseif ($request->query('canceled')) {
            return redirect($request->session()->all()['_previous']['url'])->with('status', 'Payment was canceled.');
        }
    }

    public function payment(Request $request)
    {
        
        Stripe::setApiKey(config('services.stripe.secret'));
        
        if($request->payment_type == 'registration'){ 
            $parent = Parents::findOrFail($request->parent_id);
        }else if($request->payment_type == 'donation'){ 
            $donation = Donation::findOrFail($request->donation_id);
        }else if($request->payment_type == 'sponsor'){
            $sponsor = Sponsor::findOrFail($request->sponsor_id);
        }
        // dd($parent);


        $session = Session::create([
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $request->campaign_name, // e.g., "School Fundraiser"
                    ],
                    'unit_amount' => $request->total_amount * 100, // $10
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('checkout') . '?success=true&type='.$request->payment_type.'&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout') . '?canceled=true', 
             
        ]);
        // dd($session);

        if($request->payment_type == 'registration'){
            $parent->payment_id = $session->id;
            if($parent->save()){
                return redirect($session->url)->with('status', 'Redirecting to payment page...');
            } 
        }else if($request->payment_type == 'donation'){
            $donation->payment_id = $session->id;
            if($donation->save()){
                return redirect($session->url)->with('status', 'Redirecting to payment page...');
            } // Save the session ID to the donation record
        }else if($request->payment_type == 'sponsor'){
            $sponsor->payment_id = $session->id;
            if($sponsor->save()){
                return redirect($session->url)->with('status', 'Redirecting to payment page...');
            } // Save the session ID to the donation record
        }

        return redirect($session->url);
    }

    public function webhook(Request $request)
    {
        // dd($request);
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $secret);

            if ($event->type == 'checkout.session.completed') {
                $session = $event->data->object;
                // handle successful payment here
                Log::info("Payment successful: ", (array)$session);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error("Webhook error: " . $e->getMessage());
            return response()->json(['error' => 'Webhook Error'], 400);
        }
    }
}
