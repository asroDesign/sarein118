<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UserStoreRequest;
use App\Models\City;
use App\Models\Province;
use App\Models\User;
use App\Notifications\SMSNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $users=User::where('id','!=',Auth::id())->orderBy('id','DESC')->paginate();
//        $paginatedLinks = paginationLinks($users);
        return Inertia::render('Dashboard/Users/UsersList',[
            'users' => $users,
        ]);
    }
    public function create()
    {
        $statuses = [
            ['id' => 'active', 'name' => 'تایید شده'],
            ['id' => 'InActive', 'name' => 'ثبت شده'],
//            ['id' => 2, 'name' => 'معلق'],
        ];
        $provinces=Province::orderBy('title','ASC')->select('id','title')->get();
        $cities=City::orderBy('title','ASC')->select('id','title','province_id')->get();
        return Inertia::render('Dashboard/Users/CreateUser', [
            'provinces'  => $provinces,
            'cities'     => $cities,
            'statuses'   => $statuses,
            'role'       => User::userLevel()
            ]);
    }
    public function store(UserStoreRequest $request)
    {
        $user=new User($request->all());
        $user->password=Hash::make($request['password']);
        $user->save();
        if ($user && $request['role']=='consultant')
        {
            $message=sprintf('%s :عزیز اطلاعات شما شامل \n نام کاربری %s :و رمز %s در سامانه املاک مسعود ثبت گردید. %s',
                $user->fullName,$user->mobile,$request['password'],url('login'));
            $user->notify(new SMSNotification($user->mobile,$message));
        }
        if (empty(strpos($request->url(),'userShopRegister')))
        {
            session()->flash('success','ثبت کاربر با موفقیت انجام شد');
            return redirect()->route('dashboard.users.list');
        }
        \Illuminate\Support\Facades\Auth::guard()->login($user);
        return response()->json([
            'status'=>200,
            'msg'=>'حساب کاربری با موفقیت فعال شد',
            'token'=>Auth::user()->createToken('shopProject')->accessToken,
            'user' => Auth::user()
        ]);
    }
    public function view(Request $request)
    {
        $userId = $request->route('id');

        $user = User::find($userId);
        if (is_null($user)) throw new NotFoundHttpException('اطلاعات کاربر مورد نظر یافت نشد.');
        $statuses = [
            ['id' => 'active', 'name' => 'تایید شده'],
            ['id' => 'InActive', 'name' => 'ثبت شده'],
//            ['id' => 2, 'name' => 'معلق'],
        ];
        $provinces=Province::orderBy('title','ASC')->select('id','title')->get();
        $cities=City::orderBy('title','ASC')->select('id','title','province_id')->get();
        return Inertia::render('Dashboard/Users/EditUser', [
            'selectedUser' =>$user,
            'provinces' => $provinces,
            'cities'     => $cities,
            'statuses' => $statuses,
            'role'       => User::userLevel()
        ]);
    }

    public function update(Request $request)
    {
        $userId = $request->route('id');

        $user = User::find($userId);
        if (is_null($user)) throw new NotFoundHttpException('اطلاعات کاربر مورد نظر یافت نشد.');
        if ($request['password'] && !empty($request['password']))
        {
            $user->password=Hash::make($request['password']);
        }
        $user->fill($request->except(['password']));
        $user->save();
        session()->flash('success','ویرایش کاربر با موفقیت انجام شد');
        return redirect()->route('dashboard.users.list');
    }

    public function destroy(Request $request)
    {
        $userId = $request->route('id');

        $user = User::find($userId);
        if (is_null($user)) throw new NotFoundHttpException('اطلاعات کاربر مورد نظر یافت نشد.');
        $user->delete();

        return redirect()->route('dashboard.users.list');
    }

}
