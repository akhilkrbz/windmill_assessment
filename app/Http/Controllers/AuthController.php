<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSubscriptionRequest;
use App\Models\Plans;
use App\Models\Subscriptions;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //Check login credentials
    public function loginValidate(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            // Authentication passed...
            return redirect()->intended('subscriptions');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }


    //List of subscriptions
    public function subscriptions()
    {
        try {
            $subs = Subscriptions::where('user_id', auth()->user()->id)->with('user')->get();
            return view('subscriptions', ['subs' => $subs]);
        } catch (\Throwable $th) {
            return back()->withErrors([
                'error' => 'Unable to load subscription form.',
                'message' => $th->getMessage(),
            ]);
        }
    }

    //new user Subscription
    public function newSubscription()
    {
        try {
            $plans = Plans::where('is_active', true)->get();
            return view('new_subscription', ['plans' => $plans]);
        } catch (\Throwable $th) {
            return back()->withErrors([
                'error' => 'Unable to load subscription form.',
                'message' => $th->getMessage(),
            ]);
        }
        
    }


    //Create new subscription
    public function createSubscription(CreateSubscriptionRequest $request)
    {
        try {
            $validated = $request->validated();

            $subscription = auth()->user()->subscriptions()->create([
                'plan_id'   => $validated['plan_id'],
                'status'    => $validated['status'],
                'type'      => $validated['type'],
                'started_at'=> now(),
                'trial_end_at' => now()->addDays(7), // 7-day free trial
                'ended_at'  => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('subscriptions')->with('success', 'Subscription created successfully! You are now on a 7-day free trial.');

        } catch (\Throwable $th) {
           return back()->withErrors([
                'error' => 'Unable to create subscription.',
                'message' => $th->getMessage(),
            ]);
        }
    }

    //Cancel subscription
    public function cancelSubscription($id)
    {
        try {
            $subscription = Subscriptions::where('id', $id)
                ->where('user_id', auth()->user()->id)
                ->firstOrFail();
            $subscription->status = 'cancelled';
            $subscription->ended_at = now();
            $subscription->save();  
            return redirect()->route('subscriptions')->with('success', 'Subscription cancelled successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors([
                'error' => 'Unable to cancel subscription.',
                'message' => $th->getMessage(),
            ]);
        }
    }


    //logout
    public function logout()
    {
        auth()->logout();
        return redirect('/login');
    }
}
