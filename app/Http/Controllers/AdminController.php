<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }
    public function postJobs(){
        return view('admin.post-job');
    }

    public function candidate(){
        $user = User::all();
        return view('admin.candidate',['data'=>$user]);
    }

    public function deleteUser($id){
        $res = User::where('id',$id)->delete();
        if($res){
            return back()->withMessage('User record deleted.');
            // with(['message'=>'user record deleted']);
        }
        return back()->withMessage('No record found.');
    }

    public function editUser(Request $req,$id){
        $data = User::find($id);
        if($req->isMethod('post')){
            $req->validate([
                'name'=>'required',
                'email'=>'required|email',
                'mobile'=>'required',
                'role'=>'required',
                'status'=>'required'
            ]);
            $data->name = $req->name;
            $data->email = $req->email;
            $data->mobile = $req->mobile;
            $data->role = $req->role;
            $data->status = $req->status;
            $data->save();
            return back()->withMessage('User data updated.');
        }else{
            return view('admin.update-candidate',['data'=>$data]);
        }
    }
}
