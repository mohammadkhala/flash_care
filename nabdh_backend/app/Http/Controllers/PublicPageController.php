<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\User;
use App\Services\AccountDeletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Public web pages the app stores need as URLs:
 * privacy policy, terms (content edited in the admin "Pages" section) and account deletion.
 */
class PublicPageController extends Controller
{
    public function page(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('public.page', compact('page'));
    }

    public function deleteAccountForm(): View
    {
        return view('public.delete-account');
    }

    public function deleteAccount(Request $request, AccountDeletionService $deletion): RedirectResponse
    {
        $data = $request->validate([
            'type'               => 'required|in:patient,therapist',
            'phone_country_code' => ['required', 'string', 'regex:/^\+[1-9]\d{0,3}$/'],
            'phone'              => 'required|string|max:20',
            'password'           => 'required|string',
            'confirm'            => 'accepted',
        ]);

        $user = User::wherePhone($data['phone_country_code'], $data['phone'])
            ->where('type', $data['type'])
            ->whereNotNull('password')
            ->get()
            ->first(fn (User $u) => Hash::check($data['password'], $u->password));

        if (!$user) {
            return back()->withInput($request->except('password'))
                ->withErrors(['phone' => 'رقم الهاتف أو كلمة المرور غير صحيحة — Wrong phone number or password']);
        }

        $deletion->delete($user);

        return redirect()->route('delete-account')->with('deleted', true);
    }
}
