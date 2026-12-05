<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\userprofile;
use App\Models\GroupMenuHd;
use App\Models\UserGroupMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;


class userprofileController extends Controller
{
    public function index(Request $request)
    {
        $query = UserProfile::query();
        if ($request->filled('search'))
            {
                $search = $request->search;
                $query->where('name','like',"%{search}%");
            }
        $user = $query->orderby('id','desc')
                    ->paginate(25)
                    ->withquerystring();
        
        return view('administration.UserProfile.index', compact('user'));

    }
    
    public function create()
    {
        $query = GroupMenuHd::query();
        $GroupMenu = $query->orderBy('gm_name','asc')
                        ->where('is_active',1)
                        ->paginate(25)
                        ->withquerystring();
        return view('administration.UserProfile.create', compact('GroupMenu'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $tableStatus = DB::select("SHOW TABLE STATUS LIKE 'users'");
        $nextId      = $tableStatus[0]->Auto_increment ?? 1;
        $prefix   = date('ym') . '/USR/'; // Menghasilkan "2611/AST/"
        $sequence = str_pad($nextId, 6, '0', STR_PAD_LEFT); // Menghasilkan "000001"

        $validated['user_code'] = $prefix . $sequence;
        $validated['password']  = Hash::make($validated['password']);
        $validated['name'] = $request->name;
        $validated['email'] = $request->email;
        $validated['is_active'] = $request->input('is_active', 1);
        $validated['created_by'] = Auth::id(); 

        $user = userprofile::create($validated);

        // 3. Simpan daftar Group Menu yang dicentang (jika ada)
        if (!empty($validated['selected_menus'])) {
        // OPSI B: Jika ingin insert manual ke model detail (misal: UserGroupMenu)
        foreach ($validated['selected_menus'] as $menuId) {
            UserGroupMenu::create([
                'user_id'       => $user->id,
                'group_menu_id' => $menuId,
                'created_by'    => Auth::id(),
                ]);
            }        
        }
        return redirect()->route('administration.UserProfile.index')->with('success', 'User berhasil ditambahkan.');

    }            

    public function edit($id)
    {
        $user = UserProfile::findOrFail($id);

        return view('administration.UserProfile.edit', compact('user'));
    }

    
    public function update(Request $request, UserProfile $user)
    {
        // $request->user()->fill($request->validated());

        // if ($request->user()->isDirty('email')) {
        //     $request->user()->email_verified_at = null;
        // }

        // $request->user()->save();

        $validated = $request->validate([
            'user_name'      => 'required|string|max:50|unique:user,user_name,' . $user->id,
            'password'       => 'required|string|max:100',
            'email'          => 'required|string|max:50',
            'is_active'      => 'required|boolean',
        ]);

        $user->update($validated);



        return view('administration.UserProfile.edit',compact('user'));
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
