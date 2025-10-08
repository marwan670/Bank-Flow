<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bank;
use App\Models\User;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(request('trashed') == 'yes'){
            $users = User::with('bank')->withTrashed()->get();
        }else{
            $users = User::with('bank')->get();
        }
        
        return view('user.index', compact('users'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $banks = Bank::all();
        return view('user.create', compact('banks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'image' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bank_id' => 'required|exists:banks,id',
        ]);

        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name =  $request->name;
        $user->email =  $request->email;
        $user->password =  $request->password;
        $user->image = $request->file('image')->store('UserImage', 'public');
        $user->bank_id =  $request->bank_id;
        $user->save();

        return redirect()->route('users.index')->with('success', 'تم إضافة المستخدم بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.  {{ route('users.update') }}
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $banks = Bank::all(); 
        return view('user.edit', compact('user', 'banks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'required|string|min:6',
            'image' => 'sometimes|nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bank_id' => 'required|exists:banks,id',
        ]);

        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::findOrFail($id);

        $user->name =  $request->name;
        $user->email =  $request->email;
        $user->password =  $request->password;

        if($request->hasFile('image')){
            
            if($user->image && Storage::disk('public')->exists($user->image)){
                Storage::disk('public')->delete($user->image);
            }

            $user->image = $request->file('image')->store('UserImage', 'public'); 
        } else {
            unset($user->image);
        }

        $user->bank_id =  $request->bank_id;
        $user->save();

        return redirect()->route('users.index')->with('success', 'تم تعديل المستخدم بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح.');
    }

    public function forceDelete(string $id)
    {
        $user = User::findOrFail($id);
        $user->forceDelete();
        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم بنجاح.');
    }

    public function restore(string $id)
    {
        $user = User::findOrFail($id);
        $user->restore();
        return redirect()->route('users.index')->with('success', 'تم اعادة المستخدم بنجاح.');
    }
}
