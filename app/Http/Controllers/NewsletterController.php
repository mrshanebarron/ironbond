<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        DB::table('newsletter_subscribers')->updateOrInsert(
            ['email' => $validated['email']],
            [...$validated, 'updated_at' => now(), 'created_at' => now()],
        );

        return back()->with('newsletter_success', 'Welcome to the IronBond community.');
    }
}
