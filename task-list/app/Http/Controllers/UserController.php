<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->get();

        return view('users', compact('users'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|min:5|max:10',
            'email' => 'required|email|unique:users,email|min:5|max:20',
            'password' => 'required|min:5|max:10'
        ]);

        $user_name = $_POST['name'];
        $user_email = $_POST['email'];
        $user_password = bcrypt($_POST['password']);

        DB::table('users')->insert([
            'name' => $user_name,
            'email' => $user_email,
            'password' => $user_password
        ]);

        return redirect()->back();
    }

    public function destroy($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect()->back();
    }

    public function edit($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        $users = DB::table('users')->get();

        return view('users', compact('user', 'users'));
    }

    public function update(Request $request)
    {
        $id = $_POST['id'];

        $request->validate([
            'name' => 'required|min:5|max:10',
            'email' => 'required|email|min:5|max:20|unique:users,email,' . $id
        ]);

        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email']
        ];

        if ($_POST['password'] != '') {
            $request->validate([
                'password' => 'min:5|max:10'
            ]);

            $data['password'] = bcrypt($_POST['password']);
        }

        DB::table('users')->where('id', '=', $id)->update($data);
        return redirect('users');
    }
}
