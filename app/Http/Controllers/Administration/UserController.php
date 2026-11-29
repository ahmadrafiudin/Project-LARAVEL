<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        if ($request->filled('search'))
            {
                $search = $request->search;
                $query->where('user_name','like',"%{search}%");
            }
        $user = $query->orderby('id','desc')
                    ->paginate(25)
                    ->withoutquerystring();
        
        return view('administtration.user.index', compact('user'));

    }
    
    public function create()
    {

        return view('administration.create');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('administration.edit', compact('user'));
    }

    
    public function update(Request $request, User $user)
    {
        // $request->user()->fill($request->validated());

        // if ($request->user()->isDirty('email')) {
        //     $request->user()->email_verified_at = null;
        // }

        // $request->user()->save();

        $validated = $request->validate([
            'user_name'      => 'required|string|max:50|unique:user,user_name,' . $user->id,
            'password'       => 'required|string|max:100',
            'email'          => 'required|integer',
            'parent_menu_id' => 'nullable|exists:menu,id',
            'route'          => 'nullable|string|max:100',
            'action'         => 'nullable|string|max:100',
            'is_active'      => 'required|boolean',
        ]);

        $user->update($validated);



        return view('administration.edit',compact('user'));
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
