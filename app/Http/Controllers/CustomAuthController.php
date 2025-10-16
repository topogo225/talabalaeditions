<?php

namespace App\Http\Controllers;

use App\Mail\confirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Hash as FacadesHash;
use Illuminate\Support\Facades\Validator;

class CustomAuthController extends Controller
{

    public function login_front()
    {

        $category = DB::table('categories')->get();
        return view('pages.front.auth.login', compact('category'));
    }

    public function login_user(Request $request)
    {
        
		
		$validate = Validator::make($request->all(),[
            'email' =>'required|email',
            'password' =>'required',
        ]);


        if($validate->fails()):
            
            Alert::success('Le email ou le mot de passe incorrecte');
            return back();
        endif;

            //dd($request->all());

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password]))
        {
                $user = User::where('email','=', $request->email)->first();

            if ($user){
                if(Hash::check($request->password,$user->password)){
                    $request->session()->put('loginId',$user->id);
                    return redirect()->route('compte_client');
                }
                else{
                    return back()->with('fail','mot de passe incorrecte');
                }
            }else{
                return back()->with('fail','le email est incorrecte');
            }
        }
        else{
            Alert::success('Le email ou le mot de passe incorrecte');
            return back();
        }

    }

    public function goto_panier(Request $request) {

        $validate = Validator::make($request->all(),[
            'email' =>'required|email',
            'password' =>'required',
        ]);


        if($validate->fails()):
            
            Alert::success('Le email ou le mot de passe incorrecte');
            return back();
        endif;
		

            //dd($request->all());

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password]))
        {
                $user = User::where('email','=', $request->email)->first();

            if ($user){
                if(Hash::check($request->password,$user->password)){
                    $request->session()->put('loginId',$user->id);
                    return redirect()->route('list_panier',$user->rfk);
                }
                else{
                    return back()->with('fail','mot de passe incorrecte');
                }
            }else{
                return back()->with('fail','le email est incorrecte');
            }
        }
        else{
            
            Alert::success('Le email ou le mot de passe incorrecte');
            return back();
        }
    }

    public function register()
    {
        $category = DB::table('categories')->get();
        return view('pages.front.auth.register', compact('category'));
    }

    public function register_user(Request $request)
    {
        $request->validate([
            'name' =>'required',
            'fname' =>'required',
            'email' =>'required|email|unique:users',
            'password' =>'required|min:5|max:12',
        ]);
        $user= new User();
        $user->name=$request->name;
        $user->fname=$request->fname;
        $user->email=$request->email;
        $user->password= Hash::make($request->password);
        $user->types= "frontend";
        $user->rfk = $this->generateRfk();
        //dd($user);die();
        $res = $user->save();
        if ($res)
        {
            //Mail::to($user->email)->send(new confirmation($user));

            Alert::success('Votre compte a été créer. Avec success. Merci de continuer votre paiement.')->autoClose(8000);
            return redirect()->route('list_panier',$user->rfk);
        }
        else
        {
         return back()->with('fail','Votre inscription a echoué!');
        }


    }

    protected function generateRfk()
    {
        $lenght= 100;
        $keys = substr(str_shuffle(
            str_repeat($x = 'abcdefghijklmnopqrstuvwxyz1234567890', ceil($lenght / strlen($x)))
        ), 3, $lenght);

        return $keys;
    }

}
