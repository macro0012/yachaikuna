<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('newsletter', ['email' => ['required', 'email:rfc', 'max:255']]);
        NewsletterSubscription::firstOrCreate(['email' => strtolower($validated['email'])]);

        return redirect()->route('home')->with('status', 'Gracias. Te avisaremos cuando haya nuevas clases.');
    }
}
