<?php

namespace App\Http\Controllers\Admin;

use App\services\UserService;
use Image ;
use App\Models\User;
use App\Traits\ImagesTrait;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class UserController extends Controller
{

    use ImagesTrait;
    private $userservice ;

    public function __construct(UserService $userservice){
        $this->userservice = $userservice;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = $this->userservice->retrieve();
        return view('dashboard.users.index' , compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        if($request->password == $request->passwordConfirm){
            $this->userservice->store($data);
            return  $this->userservice->returnback()->with("success" , "تم إضافة مستخدم جديد بنجاح ");
        }else{
            return  $this->userservice->returnback()->with("fail" , "كلمة المرور غير متطابقة ");
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {        
        $data = $request->all();
        if($request->password == $request->passwordConfirm){
            $this->userservice->update($id , $data);
            return  $this->userservice->returnback()->with("success" , "تم تعديل المستخدم بنجاح ");
        }else{
            return  $this->userservice->returnback()->with("fail" , "كلمة المرور غير متطابقة ");
        }
    }

    /** 
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->userservice->destroy($id);
        return  $this->userservice->returnback()->with("fail" , "تم حذف مستخدم بنجاح ");
    }
}
