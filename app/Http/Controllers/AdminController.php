<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Users;
use App\Models\Abonne;
use App\Models\Agenda;
use App\Models\Ouvrages;
use App\Models\Actualite;
use App\Models\Carrousel;
use App\Models\Categories;
use App\Models\Collections;
use Darryldecode\Cart\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['login_admin','conect_user']]);
    }

    public function register_admin(Request $request)
    {

         //dd($request->all());
        $request->validate([
            'name' =>'required',
            'fname' =>'required',
            'role_id' =>'required',
            'email' =>'required|email|unique:users',
            'password' =>'required|min:5|max:12',
        ]);

        $user= new User();
        $user->name=$request->name;
        $user->fname=$request->fname;
        $user->role_id=$request->role_id;
        $user->email=$request->email;
        $user->password= password_hash($request->password, PASSWORD_DEFAULT);
        $user->types= "admin";
        $user->rfk = $this->generateRfk();
        $res = $user->save();

         //dd($user);die();

        if ($res)
        {
            Alert::success('Votre compte a été créer. Avec success')->autoClose(8000);
            return redirect()->back();
        }
        else
        {
         return back()->with('fail','Votre inscription a echoué!');
        }
    }

    public function conect_user(Request $request)
    {

        //dd($request->all()); die();
        //$user_password = User::where('email', $request->email)->value("password");
        //dd($user_password); die();

        //dd($userIsFound); die();
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){

            $user_password = User::where('email', $request->email)->value("password");
            $checkUserPassword = password_verify($request->password, $user_password) ;

            //dd($user_password);die();

            if(!$checkUserPassword){
                return 405;
            }else{
                $get_user_type = User::where('email', $request->email)->value("types");

                if($get_user_type == "admin")
                {
                    return redirect()->route('admin');
                }
                elseif($get_user_type == "frontend")
                {
                    return redirect()->route('admin');
                }
                else{
                    return toast('email ou mot de passe incorrecte');
                }
            }

        }else{

            // dd('ok');die();
            toast('email ou mot de passe incorrecte');
            return back();
        }

    }

    public function logout_admin()
    {
        Auth::logout();
        return back()->with('fail','deconnexion effectué');
    }

    public function index()
    {
        $nombre_abonne = Abonne::count();
        $nombre_ouvrage = Ouvrages::count();

        $oeuvre = DB::table('ouvrages')->join('categories', 'ouvrages.category_id', '=', 'categories.id')->get();
        return view('pages.admin.index', compact('oeuvre','nombre_abonne','nombre_ouvrage'));
    }

    public function login_admin()
    {
        return view('pages.admin.login.login_admin');
    }

    // public function authentification(Request $request)
    // {
    //     if(Auth::attempt([ $request->email, $request->password])):

    //         $user_password = Users::where('email',$request->email)->value("password");
    //         $checkUserPassword = password_verify($request->password, $user_password) ;

    //         if(!$checkUserPassword):
    //             return back()->with('error','Mot de passe incorrect');

    //         else:
    //             $get_user_role = DB::table('users')->join('roles', 'users.role_id', '=', 'roles.id')
    //             ->where('users.email',$request->email)->value('roles.role');
    //             if($get_user_role == "admin" || $get_user_role == "super_administrateur"):
    //                 session()->put('role',$get_user_role);
    //                 return back()->with('success','le votre mail est correct');

    //             else:
    //                 return back()->with('error','Veuillez réessayer');
    //             endif;
    //         endif;
    //     else:
    //         return false;
    //     endif;
    // }

    //utilisateur

    public function form_utilisateur()
    {
        $role = DB::table('roles')->get();
        return view('pages.admin.utilisateur.form_utilisateur', compact('role'));
    }

    // public function add_utilisateur(Request $request)
    // {
    //     if(empty($request->full_name)):
    //         return back()->with('error','le champ nom est obligatoire');

    //     endif;
    //     if(empty($request->role_id)):
    //         return back()->with('error','le champ rôle est obligatoire');

    //     endif;
    //     if(empty($request->email)):
    //         return back()->with('error','le champ email est obligatoire');

    //     endif;
    //     if(empty($request->password)):
    //         return back()->with('error','le champ mot de passe est obligatoire');

    //     endif;

    //     $request->validate([
    //         'full_name' =>'required',
    //         'email' =>'required',
    //         'password' =>'required',
    //         'role_id' =>'required',
    //     ]);

    //     $user = new Users();
    //     $user->full_name = $request->full_name;
    //     $user->email = $request->email;
    //     $user->password = password_hash($request->password, PASSWORD_DEFAULT);
    //     $user->role_id = $request->role_id;
    //     $user->rfk = $this->generateRfk();
    //     //dd($user); die();
    //     if($user->save()){
    //         return back()->with('success','Administrateur ajouté avec success');
    //     }
    //     else{
    //         return back()->with('error','veuillez réessayer');
    //     }

    // }

    public function utilisateur_liste()
    {
        $user =DB::table('users')->join('roles', 'users.role_id', '=', 'roles.id')->get();
        return view('pages.admin.utilisateur.utilisateur_liste', compact('user'));
    }

    // public function update_utilisateur(Request $request)
    // {
    //     if(isset($id)):

    //         $user = Users::where('id',$id)->first();

    //         $user->name = $request->name;
    //         $user->email = $request->email;
    //         $user->password = $request->password;
    //         $user->rôle = $request->rôle;
    //         $user->date = $request->date;
    //         //dd($item); die();
    //         if($user->save()):
    //             return redirect()->route('utilisateur_liste');
    //              else:
    //             return back();
    //         endif;
    //     endif;

    // }

    public function edit_utilisateur($id)
    {
        $user = DB::table('users')->where('id',$id)->first();
        //dd($item); die();
       return view('pages.admin.utilisateur.edit_utilisateur', compact('user'));

    }

    public function delete_utilisateur($id)
    {
        DB::table('users')->where('id',$id)->delete();
        return back();
    }

    public function activateur($id)
    {
        if(isset($id)):

            $statut = DB::table('users')->where('id',$id)->update([
                ''
            ]);

            if(!$statut):
                return false;
            else:
                return true;
            endif;
        endif;
    }

    //agenda
    public function form_agenda()
    {
            return view('pages.admin.agenda.form_agenda');
    }

    public function add_agenda(Request $request)
    {
        if(empty($request->titre_event)):
            return back()->with('error','le champ titre est obligatoire');

        endif;
        if(empty($request->date_event)):
            return back()->with('error','le champ date est obligatoire');

        endif;
        if(empty($request->lieu_event)):
            return back()->with('error','le champ lieu est obligatoire');

        endif;

        $request->validate([
            'titre_event' =>'required',
            'date_event' =>'required',
            'lieu_event' =>'required',

        ]);

        $agenda = new Agenda();
        $agenda->titre_event = $request->titre_event;
        $agenda->date_event = $request->date_event;
        $agenda->lieu_event = $request->lieu_event;
        $agenda->rfk = $this->generateRfk();
        //dd($agenda); die();

        if($request->hasFile('visuel_event')):
            $file = $request->file('visuel_event');
            $extension =  $file->getClientOriginalExtension();
            $filename ="visuel".time(). '.'.$extension;
            if($filename):
                $file->move('media/visuel', $filename);
            else:
                return back()->with('error','La photo non enregistré');
            endif;
            $path = "media/visuel/";
            $agenda->visuel_event = URL::to('').'/'.$path.$filename;

        endif;


        if($agenda->save()){
            return back()->with('success','Administrateur ajouté avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }
    }

    public function agenda_liste()
    {
        $list = DB::table('agendas')->get();
        //dd($list); die();
        return view('pages.admin.agenda.liste_agenda' ,compact('list'));
    }

    public function update_agenda(Request $request, $id)
    {
        if(isset($id)):
            $agenda = Agenda::where('id',$id)->first();

            $agenda->titre_event = $request->titre_event;
            $agenda->date_event = $request->date_event;
            $agenda->lieu_event = $request->lieu_event;

            //dd($agenda); die();

            if($request->hasFile('visuel_event')):
                $file = $request->file('visuel_event');
                $extension =  $file->getClientOriginalExtension();
                $filename ="visuel".time(). '.'.$extension;
                if($filename):
                    $file->move('media/visuel', $filename);
                else:
                    return back()->with('error','La photo de couverture non enregistré');
                endif;
                $path = "media/visuel/";
                $agenda->visuel_event = URL::to('').'/'.$path.$filename;
            endif;

            // dd($agenda); die();
            if($agenda->save()):
                return redirect()->route('agenda_liste');
                 else:
                return back();
            endif;
        endif;
    }

    public function edit_agenda($id)
    {
        $item = DB::table('agendas')->where('id',$id)->first();
        //dd($item); die();
       return view('pages.admin.agenda.edit_agenda', compact('item'));
    }

    public function delete_agenda($id)
    {
        DB::table('agendas')->where('id',$id)->delete();
        return back();
    }
     //category

    public function category_liste()
    {
        $list = DB::table('categories')
        ->paginate(10);
        //dd($list); die();
        return view('pages.admin.category.category_liste' ,compact('list'));
    }

    public function form_category()
    {
        return view('pages.admin.category.form_category');
    }

    public function add_category(Request $request)
    {

        if(empty($request->category)):
            return back()->with('error','le champ catalogue est obligatoire');

        endif;

        $request->validate([
            'category' =>'required'
        ]);

        $add = new Categories();
        $add->category = $request->category;
        $add->rfk = $this->generateRfk();

        //dd($add); die();
        if($add->save()){
            return back()->with('success','Catalogue ajouté avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }
    }

    public function edit_category($id)
    {
        $item = DB::table('categories')->where('id',$id)->first();
         //dd($item); die();
        return view('pages.admin.category.edit_category', compact('item'));
    }

    public function category_update(Request $request,$id)
    {
        if(isset($id)):

            $item = Categories::where('id',$id)->first();

            $item->category = $request->category;

            //dd($item); die();
            if($item->save()):
                return redirect()->route('category_liste');
                 else:
                return back();
            endif;
        endif;

    }

    public function category_delete($id)
    {
        DB::table('categories')->where('id',$id)->delete();
        return back();

    }

    protected function generateRfk()
    {
        $lenght= 100;
        $keys = substr(str_shuffle(
            str_repeat($x = 'abcdefghijklmnopqrstuvwxyz1234567890', ceil($lenght / strlen($x)))
        ), 3, $lenght);

        return $keys;
    }

    //fin catagorie
    //ouvrage
    public function form_ouvrage()
    {
        $category = DB::table('categories')->get();
        return view('pages.admin.produit.form_ouvrage', compact('category'));
    }

    public function ouvrage_liste()
    {
        $list = DB::table('ouvrages')
        ->join('categories', 'ouvrages.category_id', '=', 'categories.id')
        ->select('categories.*','ouvrages.*')
        ->paginate(5);

        // dd($list); die();
        return view('pages.admin.produit.ouvrage_liste', compact('list'));
    }

    public function add_ouvrage(Request $request)
    {
        // dd($request->all()); die();
        if(empty($request->name_auteur)):
            return back()->with('error','le champ nom est obligatoire');

        endif;
        if(empty($request->ftechnique)):

            return back()->with('error','le champ fiche technique est obligatoire');
        endif;
        if(empty($request->prixbase)):

            return back()-> with('error','le champ prix de base est obligatoire');
        endif;
        if(empty($request->prixbas)):
            return back()->with('error','le champ prix bas est obligatoire');

        endif;
        if(empty($request->category_id)):
            return back()->with( 'error','le champ categorie est obligatoire');

        endif;
        if(empty($request->titre)):
            return back()->with('error','le champ titre est obligatoire' );

        endif;
        if(empty($request->resume)):
            return back()->with('error','le champ résumé est obligatoire' );

        endif;
        if(empty($request->bioauteur)):
            return back()->with('error','le champ biographie de l"auteur est obligatoire' );

        endif;
        if(empty($request->an)):
            return back()->with('error','le champ Année de sortie est obligatoire' );

        endif;
        if(empty($request->edit)):
            return back()->with('error','le champ editeur est obligatoire' );

        endif;
        if(empty($request->bioauteur)):
            return back()->with('error','le champ biographie de l"auteur est obligatoire' );

        endif;


        $add = new Ouvrages();
        $add->name_auteur = $request->name_auteur;
        $add->ftechnique = $request->ftechnique;
        $add->prixbase = $request->prixbase;
        $add->prixbas = $request->prixbas;
        $add->category_id = $request->category_id;
        $add->titre = $request->titre;
        $add->resume = $request->resume;
        $add->an = $request->an;
        $add->edit = $request->edit;
        $add->bioauteur = $request->bioauteur;
        $add->rfk = $this->generateRfk();


        if($request->hasFile('couverture1')):
            $file = $request->file('couverture1');
            $extension =  $file->getClientOriginalExtension();
            $filename ="couverte1".time(). '.'.$extension;
            if($filename):
                $img = Image::make($file->getRealPath());
                $img->resize(1450, 2048);
                $file->move('media/couverte1', $filename);
            else:
                return back()->with('error','La photo de couverture non enregistré');
            endif;
            $path = "media/couverte1/";
            $add->couverture1 = URL::to('').'/'.$path.$filename;

        endif;

        if($request->hasFile('couverture2')):
            $file = $request->file('couverture2');
            $extension =  $file->getClientOriginalExtension();
            $filename ="couverte".time(). '.'.$extension;
            if($filename):
                $img = Image::make($file->getRealPath());
                $img->resize(1450, 2048);
                $file->move('media/couverte', $filename);
            else:
                return back()->with('error','La photo de couverture2 non enregistré');
            endif;
            $path = "media/couverte/";
            $add->couverture2 = URL::to('').'/'.$path.$filename;
        endif;


        if($request->hasFile('oeuvre_pdf')):
            $file = $request->file('oeuvre_pdf');
            $extension =  $file->getClientOriginalExtension();
            $filename ="pdf".time(). '.'.$extension;
            if($filename):
                $file->move('media/pdf', $filename);
            else:
                return back()->with('error','ouvrage non enregistré');
            endif;
            $path = "media/pdf/";
            $add->oeuvre_pdf = URL::to('').'/'.$path.$filename;
        endif;



        if($add->save())
        {
            return back()->with('success','Ouvrage ajouté avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }


    }

    public function edit_ouvrage($rfk)
    {

        $item = DB::table('ouvrages')->where('rfk',$rfk)->first();
        //dd($item);die();
        return view('pages.admin.produit.edit_ouvrage', compact('item'));
    }

    public function update_ouvrage(Request $request,$rfk)
    {

        // dd($request->all()); die();


        if(isset($rfk)):

            // if(empty($request->name_auteur)):
            //     return back()->with('error','le champ nom de l\'auteur est obligatoire');
    
            // endif;
            // if(empty($request->ftechnique)):
            //     return back()->with('error','le champ fiche technique est obligatoire');
    
            // endif;
            // if(empty($request->prixbase)):
            //     return back()->with('error','le champ prix  est obligatoire');
    
            // endif;
            // if(empty($request->prixbas)):
            //     return back()->with('error','le champ prix promo  est obligatoire');
    
            // endif;
            // if(empty($request->titre)):
            //     return back()->with('error','le champ titre  est obligatoire');
    
            // endif;
            // if(empty($request->resume)):
            //     return back()->with('error','le champ résumé  est obligatoire');
    
            // endif;
            // if(empty($request->bioauteur)):
            //     return back()->with('error','le champ BIOGRAPHIE DE L\'AUTEUR  est obligatoire');
    
            // endif;
            // if(empty($request->edit)):
            //     return back()->with('error','le champ editeur  est obligatoire');
    
            // endif;
            // if(empty($request->an)):
            //     return back()->with('error','le champ année de sortie est obligatoire');
    
            // endif;
            // if(empty($request->couverture1)):
            //     return back()->with('error','le champ couverture   est obligatoire');
    
            // endif;
            // if(empty($request->couverture2)):
            //     return back()->with('error','le champ couverture   est obligatoire');
            // endif;
            
            $item = Ouvrages::where('rfk',$rfk)->first();

            $item->name_auteur = $request->name_auteur;
            $item->ftechnique = $request->ftechnique;
            $item->prixbase = $request->prixbase;
            $item->prixbas = $request->prixbas;
            $item->categorie = $request->categorie;
            $item->titre = $request->titre;
            $item->resume = $request->resume;
            $item->an = $request->an;
            $item->edit = $request->edit;
            $item->bioauteur = $request->bioauteur;
            //dd($item); die();

            if($request->hasFile('couverture1')):
                $file = $request->file('couverture1');
                $extension =  $file->getClientOriginalExtension();
                $filename ="couverte1".time(). '.'.$extension;
                if($filename):
                    $file->move('media/couverte1', $filename);
                else:
                    return back()->with('error','La photo de couverture non enregistré');
                endif;
                $path = "media/couverte1/";
                $item->couverture1 = URL::to('').'/'.$path.$filename;
            endif;

            if($request->hasFile('couverture2')):
                $file = $request->file('couverture2');
                $extension =  $file->getClientOriginalExtension();
                $filename ="couverte".time(). '.'.$extension;
                if($filename):
                    $file->move('media/couverte', $filename);
                else:
                    return back()->with('error','La photo de couverture2 non enregistré');
                endif;
                $path = "media/couverte/";
                $item->couverture2 = URL::to('').'/'.$path.$filename;
            endif;


            if($request->hasFile('oeuvre_pdf')):
                $file = $request->file('oeuvre_pdf');
                $extension =  $file->getClientOriginalExtension();
                $filename ="pdf".time(). '.'.$extension;
                if($filename):
                    $file->move('media/pdf', $filename);
                else:
                    return back()->with('error','ouvrage non enregistré');
                endif;
                $path = "media/pdf/";
                $item->oeuvre_pdf = URL::to('').'/'.$path.$filename;
            endif;
            // dd($item); die();
            if($item->save()):
                return redirect()->route('ouvrage_liste');
                 else:
                return back();
            endif;
        endif;
    }

    public function delete_ouvrage($rfk)
    {
        DB::table('ouvrages')->where('rfk',$rfk)->delete();
        return back();

    }

    public function ouvrage_ready($rfk)
    {
        $item = DB::table('ouvrages')->where('rfk',$rfk)->first();
        return view('pages.admin.produit.ouvrage_ready', compact('item'));
    }

    // collection
    public function form_collection()
    {
        $category = DB::table('categories')->get();
        return view('pages.admin.collections.form_collection', compact('category'));
    }

    public function collection_liste()
    {
        $collection = DB::table('collections')
        ->join('categories', 'collections.category_id', '=', 'categories.id')
        ->select('categories.*','collections.*')
        ->paginate(5);

        // dd($list); die();
        return view('pages.admin.collections.collection_liste', compact('collection'));
    }

    public function add_collection(Request $request)
    {
        // dd($request->all()); die();
        if(empty($request->name_auteur)):
            return back()->with('error','le champ nom est obligatoire');

        endif;
        if(empty($request->ftechnique)):

            return back()->with('error','le champ fiche technique est obligatoire');
        endif;
        if(empty($request->prixbase)):

            return back()-> with('error','le champ prix de base est obligatoire');
        endif;
        if(empty($request->prixbas)):
            return back()->with('error','le champ prix bas est obligatoire');

        endif;
        if(empty($request->category_id)):
            return back()->with( 'error','le champ categorie est obligatoire');

        endif;
        if(empty($request->titre)):
            return back()->with('error','le champ titre est obligatoire' );

        endif;
        if(empty($request->resume)):
            return back()->with('error','le champ résumé est obligatoire' );

        endif;
        if(empty($request->an)):
            return back()->with('error','le champ année de sortie est obligatoire' );

        endif;
        if(empty($request->edit)):
            return back()->with('error','le champ editeur est obligatoire' );

        endif;
        if(empty($request->bioauteur)):
            return back()->with('error','le champ biographie de l"auteur est obligatoire' );

        endif;

        $add = new Collections();
        $add->name_auteur = $request->name_auteur;
        $add->ftechnique = $request->ftechnique;
        $add->prixbase = $request->prixbase;
        $add->prixbas = $request->prixbas;
        $add->category_id = $request->category_id;
        $add->titre = $request->titre;
        $add->resume = $request->resume;
        $add->edit = $request->edit;
        $add->an = $request->an;
        $add->bioauteur = $request->bioauteur;
        $add->rfk = $this->generateRfk();


        if($request->hasFile('couverture1')):
            $file = $request->file('couverture1');
            $extension =  $file->getClientOriginalExtension();
            $filename ="couverte1".time(). '.'.$extension;
            if($filename):
                $img = Image::make($file->getRealPath());
                $img->resize(1450, 2048);
                $file->move('media/couverte1', $filename);
            else:
                return back()->with('error','La photo de couverture non enregistré');
            endif;
            $path = "media/couverte1/";
            $add->couverture1 = URL::to('').'/'.$path.$filename;

        endif;

        if($request->hasFile('couverture2')):
            $file = $request->file('couverture2');
            $extension =  $file->getClientOriginalExtension();
            $filename ="couverte".time(). '.'.$extension;
            if($filename):
                $img = Image::make($file->getRealPath());
                $img->resize(1450, 2048);
                $file->move('media/couverte', $filename);
            else:
                return back()->with('error','La photo de couverture2 non enregistré');
            endif;
            $path = "media/couverte/";
            $add->couverture2 = URL::to('').'/'.$path.$filename;
        endif;


        if($request->hasFile('oeuvre_pdf')):
            $file = $request->file('oeuvre_pdf');
            $extension =  $file->getClientOriginalExtension();
            $filename ="pdf".time(). '.'.$extension;
            if($filename):
                $file->move('media/pdf', $filename);
            else:
                return back()->with('error','collection non enregistré');
            endif;
            $path = "media/pdf/";
            $add->oeuvre_pdf = URL::to('').'/'.$path.$filename;
        endif;



        if($add->save())
        {
            return back()->with('success','Ouvrage ajouté avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }


    }

    public function edit_collection($id)
    {
        $item = DB::table('collections')->where('id',$id)->first();
        return view('pages.admin.collections.edit_collection', compact('item'));
    }

    public function update_collection(Request $request,$rfk)
    {

        // dd($request->all()); die();
        
        if(isset($rfk)):

            if(empty($request->name_auteur)):
                return back()->with('error','le champ nom de l\'auteur est obligatoire');
    
            endif;
            if(empty($request->ftechnique)):
                return back()->with('error','le champ fiche technique est obligatoire');
    
            endif;
            if(empty($request->prixbase)):
                return back()->with('error','le champ prix est obligatoire');
    
            endif;
            if(empty($request->prixbas)):
                return back()->with('error','le champ prix promo est obligatoire');
    
            endif;
            if(empty($request->titre)):
                return back()->with('error','le champ titre est obligatoire');
    
            endif;
            if(empty($request->resume)):
                return back()->with('error','le champ résumé est obligatoire');
    
            endif;
            if(empty($request->bioauteur)):
                return back()->with('error','le champ BIOGRAPHIE DE L\'AUTEUR est obligatoire');
    
            endif;
            if(empty($request->oeuvre_pdf)):
                return back()->with('error','le champ pdf est obligatoire');
    
            endif;
            if(empty($request->couverture1)):
                return back()->with('error','le champ couverture  est obligatoire');
    
            endif;
            if(empty($request->an)):
                return back()->with('error','le champ année de sortie  est obligatoire');
    
            endif;
            if(empty($request->edit)):
                return back()->with('error','le champ editeur  est obligatoire');
    
            endif;
            if(empty($request->couverture2)):
                return back()->with('error','le champ couverture  est obligatoire');
    
            endif;

            
            $item = Collections::where('rfk',$rfk)->first();

            $item->name_auteur = $request->name_auteur;
            $item->ftechnique = $request->ftechnique;
            $item->prixbase = $request->prixbase;
            $item->prixbas = $request->prixbas;
            $item->titre = $request->titre;
            $item->resume = $request->resume;
            $item->an = $request->an;
            $item->edit = $request->edit;
            $item->bioauteur = $request->bioauteur;
            //dd($item); die();

            if($request->hasFile('couverture1')):
                $file = $request->file('couverture1');
                $extension =  $file->getClientOriginalExtension();
                $filename ="couverte1".time(). '.'.$extension;
                if($filename):
                    $file->move('media/couverte1', $filename);
                else:
                    return back()->with('error','La photo de couverture non enregistré');
                endif;
                $path = "media/couverte1/";
                $item->couverture1 = URL::to('').'/'.$path.$filename;
            endif;

            if($request->hasFile('couverture2')):
                $file = $request->file('couverture2');
                $extension =  $file->getClientOriginalExtension();
                $filename ="couverte".time(). '.'.$extension;
                if($filename):
                    $file->move('media/couverte', $filename);
                else:
                    return back()->with('error','La photo de couverture2 non enregistré');
                endif;
                $path = "media/couverte/";
                $item->couverture2 = URL::to('').'/'.$path.$filename;
            endif;


            if($request->hasFile('oeuvre_pdf')):
                $file = $request->file('oeuvre_pdf');
                $extension =  $file->getClientOriginalExtension();
                $filename ="pdf".time(). '.'.$extension;
                if($filename):
                    $file->move('media/pdf', $filename);
                else:
                    return back()->with('error','collection non enregistré');
                endif;
                $path = "media/pdf/";
                $item->oeuvre_pdf = URL::to('').'/'.$path.$filename;
            endif;
            // dd($item); die();
            if($item->save()):
                return redirect()->route('collection_liste');
                 else:
                return back();
            endif;
        endif;
    }

    public function delete_collection($id)
    {
        DB::table('collections')->where('id',$id)->delete();
        return back();

    }

    public function collection_ready($id)
    {
        $item = DB::table('ouvrages')->where('id',$id)->first();
        return view('pages.admin.collections.collection_ready', compact('item'));
    }

    public function comande_client()
    {
        $commande = DB::table('comandes')
        ->orderByDesc('titre')
        ->paginate(10);
        return view('pages.admin.produit.comande', compact('commande'));
    }

    //actuallity

    public function form_actualite()
    {
        return view('pages.admin.actualités.form_actualite');
    }

    public function actualite_liste()
    {
        $list = DB::table('actualites')
        ->paginate(2);
        //dd($list); die();
        return view('pages.admin.actualités.actualite_liste', compact('list'));
    }

    public function add_actualite(Request $request)
    {

        if(empty($request->titre_actualite)):
            return back()->with('error','le champ nom est obligatoire');

        endif;
        if(empty($request->image_actualite)):
            return back()->with('error','le champ biographie de l"auteur est obligatoire' );

        endif;
        if(empty($request->description)):
            return back()->with('error','le champ biographie de l"auteur est obligatoire' );

        endif;

        $add = new Actualite();
        $add->titre_actualite = $request->titre_actualite;
        $add->description = $request->description;
        $add->rfk = $this->generateRfk();


        if($request->hasFile('image_actualite')):
            $file = $request->file('image_actualite');
            $extension =  $file->getClientOriginalExtension();
            $filename ="imageactuality".time(). '.'.$extension;
            if($filename):

            $file->move('media/imageactuality', $filename);
            else:
                return back()->with('error','La photo de couverture non enregistré');
            endif;
            $path = "media/imageactuality/";
            $add->image_actualite = URL::to('').'/'.$path.$filename;
        endif;

        //dd($add); die();

        if($add->save())
        {
            return back()->with('success','Actualité ajouté avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }

    }

    public function edit_actualite($id)
    {
        $item = DB::table('actualites')->where('id',$id)->first();
        return view('pages.admin.actualités.edit_actualite', compact('item'));
    }

    public function update_actualite(Request $request,$id)
    {
        if(isset($id)):
            $item = Actualite::where('id',$id)->first();

            if($request->hasFile('image_actualite')):
                $file = $request->file('image_actualite');
                $extension =  $file->getClientOriginalExtension();
                $filename ="imageactuality".time(). '.'.$extension;
                if($filename):

                    $file->move('media/imageactuality', $filename);
                else:
                    return back()->with('error','La photo de couverture non enregistré');
                endif;
                $path = "media/imageactuality/";

                $item->image_actualite = URL::to('').'/'.$path.$filename;
            endif;

            $item->titre_actualite = $request->titre_actualite;
            $item->description = $request->description;
            //dd($item); die();
            if($item->save()):
                return redirect()->route('actualite_liste');
                 else:
                return back();
            endif;
        endif;
    }

    public function delete_actualite($id)
    {
        DB::table('actualites')->where('id',$id)->delete();
        return back();

    }

    public function actualite_ready($id)
    {
        $item = DB::table('actualites')->where('id',$id)->first();
        return view('pages.admin.actualités.actualite_ready', compact('item'));
    }

    //carrousel

    public function form_carrousel()
    {
        return view('pages.admin.carrousel.form_carrousel');
    }

    public function add_carrousel(request $request) {

        if(empty($request->carrousel)):
            return back()->with('error','le champ carrousel obligatoire');

        endif;

        $add = new Carrousel();
        $add->rfk = $this->generateRfk();

        if($request->hasFile('carrousel')):
            $file = $request->file('carrousel');
            $extension =  $file->getClientOriginalExtension();
            $filename ="slide".time(). '.'.$extension;
            if($filename):
                $file->move('media/slide', $filename);
            else:
                return back()->with('error','Visuel pas enregistré');
            endif;
            $path = "media/slide/";
            $add->carrousel = URL::to('').'/'.$path.$filename;
        endif;
        //dd($add);die();

        if($add->save())
        {
            return back()->with('success','Visuel ajouter avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }
    }

    public function carrousel_list()
    {
        $slide = DB::table('carrousels')->get();

        return view('pages.admin.carrousel.carrousel_list', compact('slide'));
    }

    public function delete_carrousel($id)
    {
        DB::table('carrousels')->where('id',$id)->delete();
        return back();

    }

    //Abonnee
    public function form_abonne()
    {
        return view('pages.admin.abonne.form_abonne');
    }

    public function add_abonne(request $request) {

        if(empty($request->abonne)):
            return back()->with('error','le champ carrousel obligatoire');

        endif;

        $add = new Abonne();
        $add->abonne = $request->abonne;
        $add->rfk = $this->generateRfk();


        //dd($add);die();

        if($add->save())
        {
            return back()->with('success','Abonné ajouter avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }
    }

    public function abonne_list()
    {
        $abonne = DB::table('abonnes')->get();
        return view('pages.admin.abonne.list_abonne', compact('abonne',));
    }


    public function abonne_delete($id)
    {
        DB::table('abonnes')->where('id',$id)->delete();
        return back();

    }


    // être edité
    public function auteur_edite()
    {
        $edit = DB::table('edites')->get();

        return view('pages.admin.edite.auteur_edite', compact('edit'));
    }

    public function auteur_ready($rfk)
    {
        $edit = DB::table('edites')
        ->where('rfk', $rfk)
        ->first();
        //dd($rfk);die();
        return view('pages.admin.edite.auteur_ready', compact('edit'));

    }

    public function delete_auteur($id)
    {
        DB::table('edites')->where('id',$id)->delete();
        return back();

    }



}

