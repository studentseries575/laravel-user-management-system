<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserRegistration;

class UserController extends Controller
{
    public function index()
    {
        $users = UserRegistration::all();
        return view('index', compact('users'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $req)
    {
        $imageName = null;

        if ($req->hasFile('photo')) {
            $imageName = time().'.'.$req->photo->extension();
            $req->photo->move(public_path('uploads'), $imageName);
        }

        UserRegistration::create([
            'name'=>$req->name,
            'email'=>$req->email,
            'cnic'=>$req->cnic,
            'telephone'=>$req->telephone,
            'comments'=>$req->comments,
            'photo'=>$imageName
        ]);

        return redirect('/');
    }

    public function edit($id)
    {
        $user = UserRegistration::find($id);
        return view('update', compact('user'));
    }

    public function update(Request $req, $id)
    {
        $user = UserRegistration::find($id);

        if ($req->hasFile('photo')) {
            $imageName = time().'.'.$req->photo->extension();
            $req->photo->move(public_path('uploads'), $imageName);
            $user->photo = $imageName;
        }

        $user->name = $req->name;
        $user->email = $req->email;
        $user->cnic = $req->cnic;
        $user->telephone = $req->telephone;
        $user->comments = $req->comments;

        $user->save();

        return redirect('/');
    }

    public function delete($id)
    {
        UserRegistration::destroy($id);
        return redirect('/');
    }

    public function search(Request $req)
{
    $search = $req->search;

    $users = UserRegistration::where('email', 'like', "%$search%")->get();

    return view('index', compact('users'));
}
}