<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Enterprises;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'enterprise_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 1. CREATE ENTERPRISE
      $name = $request->enterprise_name;
$baseSlug = Str::slug($name);

// find existing slugs starting with same base
$existingSlugs = Enterprises::where('slug', 'like', $baseSlug . '%')
    ->pluck('slug')
    ->toArray();

$slug = $baseSlug;

if (in_array($slug, $existingSlugs)) {
    $count = 2;

    while (in_array($baseSlug . '-' . $count, $existingSlugs)) {
        $count++;
    }

    $slug = $baseSlug . '-' . $count;
}

// 1. CREATE ENTERPRISE
$enterprise = Enterprises::create([
    'name' => $name,
    'slug' => $slug,
]);

        // 2. CREATE USER
        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'enterprise_id' => $enterprise->id,
            'group_id' => 2,
        ]);

        // 3. SEND EMAIL VERIFICATION
        event(new Registered($user));

        // 4. LOGIN USER
        Auth::login($user);

        return redirect(route('dashboard', false));
    }
}