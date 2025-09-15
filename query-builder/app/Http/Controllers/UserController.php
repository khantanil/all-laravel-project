<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{

    public function showUser()
    {
        // $users = DB::table('users')->get();

        $users = DB::table('users')->paginate(10);

        // $users = DB::table('users')->where('age','>',20)->get();

        // $users = DB::table('users')
        //             ->where('age','>',20)
        //             ->orWhere('city','Goa')
        //             ->get();

        // $users = DB::table('users')
        //             ->select('city')
        //             ->distict()
        //             ->get();

        // $users = DB::table('users')
        //             ->whereBetween('age',[20,23])
        //             ->get();

        // $users = DB::table('users')
        //             ->latest()
        //             ->first();

        //  $users = DB::table('users')
        //             ->limit(3)
        //             ->offset(2)
        //             ->get();

        // return $users;

        // dd($users);
        // dump($users);

        return view('allusers', ['data' => $users]);
    }


    public function showSingleUser($id)
    {
        $user = DB::table('users')->where('id', $id)->get();
        return view('singleuser', ['data' => $user]);
    }


    public function addUser(Request $req)
    {
        // return $req;
        try {
            $user = DB::table('users')->insert([
                'name'       => $req->name,
                'email'      => $req->email,
                'age'        => $req->age,
                'city'       => $req->city,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            if ($user) {
                return redirect()->route('showUser')->with('success', 'User added successfully!');
            } else {
                return redirect()->back()->with('error', 'Error in adding user...');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            // Check for duplicate entry error code (MySQL: 23000)
            if ($e->getCode() == 23000) {
                echo "<h3>Duplicate entry. User already exists...</h3>";
            } else {
                echo "<h3>Database error: " . $e->getMessage() . "</h3>";
            }
        }
    }


    public function updateUser(Request $req, $id)
    {
        $updated = DB::table('users')->where('id', $id)->update([
            'name'  => $req->name,
            'email' => $req->email,
            'age'   => $req->age,
            'city'  => $req->city,
            'updated_at' => now()
        ]);

        if ($updated) {
            return redirect()->route('showUser')->with('success', 'User updated successfully!');
        } else {
            return redirect()->back()->with('error', 'No changes made or update failed.');
        }
    }



    public function deleteUser($id)
    {
        $user = DB::table('users')->where('id', $id)->delete();
        if ($user) {
            return redirect()->route('showUser');
        }
    }
}
