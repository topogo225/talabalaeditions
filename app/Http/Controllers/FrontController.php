<?php

namespace App\Http\Controllers;

use App\Models\Edite;
use App\Models\Abonne;
use App\Models\Comande;
use App\Models\Ouvrages;
use App\Models\Collections;
use Barryvdh\DomPDF\PDF;
use App\Models\Transations;
use Darryldecode\Cart\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\email;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Contracts\Mail\Mailable;
use RealRashid\SweetAlert\Facades\Alert;

class FrontController extends Controller
{



    public function index()
    {
        $ouvrage = Ouvrages::all();
        $detaille = DB::table('ouvrages')->get();
        $img = DB::table('actualites')->paginate(10);
        $category = DB::table('categories')->get();
        $slide = DB::table('carrousels')->get();

        $list = DB::table('ouvrages')->join('categories', 'ouvrages.category_id', '=', 'categories.id')
        ->select('categories.*','ouvrages.*')
        ->get();

        $collection = DB::table('collections')->join('categories', 'collections.category_id', '=', 'categories.id')
        ->select('categories.*','collections.*')
        ->get();
        //dd($collection); die();
        //dd(Route::currentRouteName()); die();

        return view('pages.front.frontend',compact('list', 'img','category','ouvrage','slide','collection','detaille'));

    }

    // public function search(Request $request){
    //         $recherche = trim($request->get('q'));
    //         $post = post::Ouvrage()
    //         ->where('is_published', true)
    //         ->orderBy('created_at DESC')
    //         ->get();

    //         $categories = Category::all();

    //     $tags = Tag::all();

    //     $recent_posts = Post::query()
    //         ->where('is_published', true)
    //         ->orderBy('created_at', 'desc')
    //         ->take(5)
    //         ->get();

    //     return view('search', [
    //         'key' => $key,
    //         'posts' => $posts,
    //         'categories' => $categories,
    //         'tags' => $tags,
    //         'recent_posts' => $recent_posts
    //     ]);
    // }

    public function nouvelle_edition()
    {
        $collection = DB::table('collections')
        ->paginate(5);
        
        $category = DB::table('categories')->get();
    
        //dd($list); die();
        return view('pages.front.categorie.nouvelle',compact('collection','category'));
    }

    //Ouvrage
    public function detaille_ouvrage($rfk)
    {
        $category = DB::table('categories')->get();
      
        $detaille = DB::table('ouvrages')->join('categories', 'ouvrages.category_id', '=', 'categories.id')
        ->select('categories.*','ouvrages.*')
        ->where('ouvrages.rfk',$rfk)->first();
        //dd($rfk); die();
        $same_book = DB::table('ouvrages')
        ->join('categories', 'ouvrages.category_id', '=', 'categories.id')
        ->select('categories.*','ouvrages.*')
        ->where('category_id', $detaille->category_id)->get();

        //dd($same_book); die();
        return view('pages.front.oeuvre.detaille_ouvrage', compact('detaille','category','same_book'));
    }

    //actualité
    public function actualite()
    {
        $list = DB::table('actualites')->paginate(10);
        $category = DB::table('categories')->get();

        //dd($list); die();
        return view('pages.front.Actualite.actualite', compact('list','category'));
    }

    public function detaille_actualite($rfk)
    {

        $category = DB::table('categories')->get();

        $img = DB::table('actualites')
        ->where('actualites.rfk', $rfk)->first();

        $other_actualite = DB::table('actualites')
        ->limit(5)
        ->orderByDesc('created_at')
        ->get();

        //dd($rfk); die();
       return view('pages.front.actualite.detaille_actualite',compact('img','category','other_actualite'));
    }

    //description

    public function description()
    {
        $category = DB::table('categories')->get();
        return view('pages.front.description', compact('category'));
    }

    //agenda_auteur

    public function agenda()
    {
        $list = DB::table('agendas')->paginate(10);
        $category = DB::table('categories')->get();

        return view('pages.front.auteur.agenda', compact('list','category'));
    }

    public function auteur_liste()
    {
        $category = DB::table('categories')->get();

        $auteur = DB::table('ouvrages')
        ->select('name_auteur')
        ->groupBy('name_auteur')
        ->paginate(10);
        //dd($auteur); die();
        return view('pages.front.auteur.auteur_liste', compact('auteur','category'));
    }

    public function description_auteur($auteur)
    {
        $category = DB::table('categories')->get();
        $description_auteur = DB::table('ouvrages')
        ->select('bioauteur','name_auteur')
        ->where('name_auteur',$auteur)
        ->first();
        //dd($description_auteur); die();
        return view('pages.front.auteur.description_auteur', compact('description_auteur','category'));
    }

    public function etre_edite()
    {
        $category = DB::table('categories')->get();

        return view('pages.front.clients.être_edite', compact('category'));
    }

    public function coeur()
    {
        $category = DB::table('categories')->get();

        return view('pages.front.coeur', compact('category'));
    }

    //categorie
    public function category($rfk)
    {
        $category = DB::table('categories')->get();

        $get_category_id = DB::table('categories')->where('rfk', $rfk)->value('id');
        $list = DB::table('ouvrages')->join('categories', 'ouvrages.category_id', '=', 'categories.id')
        ->select('categories.*','ouvrages.*')
        ->where('ouvrages.category_id', $get_category_id)
        ->paginate(10);
        //dd($list); die();
        return view('pages.front.categorie.category', compact('list','category'));
    }

    public function categories()
    {
        $categorie = DB::table('categories')->paginate(10);
        $category = DB::table('categories')->get();

        return view('pages.admin.category.category_liste',compact('categorie','category'));
    }

    //contact
    public function contact()
    {
        $category = DB::table('categories')->get();

        return view('pages.front.contact', compact('category'));
    }

    //panier


    public function collection_add_panier($id)
    {
        $quantite = 1;

        $collection = Collections::findOrFail($id);
        
        //dd($ouvrage); die();
        
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
            $quantite = $cart[$id]['quantity'];
            $cart[$id]['total'] =  $cart[$id]['prix']*$quantite;
        }
        else{
             $cart[$id] = [
                'id' => $collection->id,
                'titre' => $collection->titre,
                'prix' => $collection->prixbas,
                'total' => (int) $collection->prixbas*$quantite,
                'couverture1' => $collection->couverture1,
                'quantity' => $quantite
             ];
        }

        session()->put('cart',$cart);
        Alert::success('Le produit a été ajouté dans le panier');
        return redirect()->back();
    }
    public function add_panier($id)
    {
        $quantite = 1;

        $ouvrage = Ouvrages::findOrFail($id);
        
        //dd($ouvrage); die();
        
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
            $quantite = $cart[$id]['quantity'];
            $cart[$id]['total'] =  $cart[$id]['prix']*$quantite;
        }
        else{
             $cart[$id] = [
                'id' => $ouvrage->id,
                'titre' => $ouvrage->titre,
                'prix' => $ouvrage->prixbas,
                'total' => (int) $ouvrage->prixbas*$quantite,
                'couverture1' => $ouvrage->couverture1,
                'quantity' => $quantite
             ];
        }

        session()->put('cart',$cart);
        Alert::success('Le produit a été ajouté dans le panier');
        return redirect()->back();
    }

    public function list_panier($rfk)
    {
        $category = DB::table('categories')->get();
        // dd($cartItems);
        //dd(Route::url()->previous()); die();
        return view('pages.front.cart.list_panier',compact('category'));
    }

    public function cart_remove(Request $request)
    {
        if($request->id)
        {
            $cart = session()->get('cart');
            if(isset($cart[$request->id]))
            {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
        }
        Alert::success('Le produit a été supprimer du panier');
        return redirect()->back();
    }

    public function delete_in_cart( $id )
    {
        if($id)
        {
            $cart = session()->get('cart');
            if(isset($cart[$id]))
            {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        Alert::success('Le produit a été supprimer du panier');
        return redirect()->back();
    }

    //pay
    public function commande(Request $request, $rfk)
    {
        $request->validate([
            'statut_commande' =>'required',
        ]);

        $cart = session()->get('cart');

        $session_value = time();
       // $current_params = Route::current()->parameters();
       $user_email = DB::table('users')->where('rfk',$rfk)->value('email');
        foreach($cart as $product):
            //dd($product);die();
            $comande = new Comande();
            $comande->product_id = $product['id'];
            $comande->couverture1 = $product['couverture1'];
            $comande->titre = $product['titre'];
            $comande->prix = $product['prix'];
            $comande->quantity = $product['quantity'];
            $comande->user_email = $user_email;
            $comande->total = $product['total'];
            $comande->statut_commande = $request->statut_commande;
            $comande->session = $session_value;
            $comande->rfk = $this->generateRfk();
            $comande->save();
        endforeach;

        return redirect()->route('payement', [$session_value,$rfk]);
        //dd($demandeur); die();

    }

    public function payement($session,$rfk)
    {

        $cart = session()->get('cart');
        $total = 0;
        $product_id = [];

        foreach($cart as $product):
            $total += $product['total'];
            array_push($product_id, $product['id']);
        endforeach;

        //dd($total,implode(',',$product_id)); die();

        $user_email = DB::table('users')->where('rfk',$rfk)->value('email');

        $products = implode(',',$product_id);

        $custum_name = $user_email;
        $montant = $total;
        $items_id = $products;
        $session_data = $session;
        $document = "ACHAT DE OUVRAGE";
        return view('pages.front.pay',compact(
           'document',
            'items_id',
            'montant',
            'custum_name',
            'session_data',
        ));
    }

    public function payment_feedback(Request $request)
    {


        $update_transation = DB::table('comandes')->where('session',$request->session)
        ->update(['payement'=>1]);

        if($update_transation):

            $add_transation = new Transations();
            $add_transation->transation_id = $request->transation_id;
            $add_transation->montant = $request->montant;
            $add_transation->operateur_id = $request->operateur_id;
            $add_transation->status_payment = $request->status_payment;
            $add_transation->moyen_payment = $request->moyen_payment;
            $add_transation->author = $request->author;
            $add_transation->payment_date = $request->payment_date;
            $add_transation->product_id = $request->product_id;

            $add_transation->save();
            return true;
        endif;

    }

    //client
    public function compte_client(Request $request)
    {

        session()->put('cart',null);
        $category = DB::table('categories')->get();

        

        $product_id = DB::table('comandes')->select('product_id')
        ->where('user_email', Auth::user()->email)
        ->where('payement',1)
        ->pluck('product_id');

        $mon_ouvrage = DB::table('ouvrages')
        ->whereIn('id', $product_id)
        ->get();


        // dd($mon_ouvrage); die();
        return view('pages.front.clients.compte_client', compact('mon_ouvrage','category'));
    }

    public function logout_front()
    {
        Session()->flush();
        Auth::logout();
        return back()->with('fail','deconnexion effectué');
    }

    protected function generateRfk()
    {
        $lenght= 100;
        $keys = substr(str_shuffle(
            str_repeat($x = 'abcdefghijklmnopqrstuvwxyz1234567890', ceil($lenght / strlen($x)))
        ), 3, $lenght);

        return $keys;
    }

    //etre edite
    public function auteur_add(Request $request)
    {
        //dd($request->all()); die();
        if(empty($request->name_editeur)):
            return back()->with('error','le champ nom est obligatoire');

        endif;
        if(empty($request->prenoms_editeur)):

            return back()->with('error','le champ Prénoms est obligatoire');
        endif;
        if(empty($request->pseudonyme)):

            return back()-> with('error','le champ Pseudonyme est obligatoire');
        endif;
        if(empty($request->email)):
            return back()->with('error','le champ E-mail est obligatoire');

        endif;
        if(empty($request->phone)):
            return back()->with( 'error','le champ telephone est obligatoire');
        endif;
        if(empty($request->titre_ouvrage)):
            return back()->with('error','le champ Titre ouvrage est obligatoire' );

        endif;
        if(empty($request->nature)):
            return back()->with('error','le champ Nature est obligatoire' );

        endif;
        if(empty($request->manuscrit)):
            return back()->with('error','le champ Manuscrit est obligatoire' );

        endif;
        if(empty($request->resume)):
            return back()->with('error','le champ Resumé est obligatoire' );

        endif;
        if(empty($request->presentation)):
            return back()->with('error','le champ Presentation est obligatoire' );

        endif;


        $add = new Edite();
        $add->name_editeur = $request->name_editeur;
        $add->prenoms_editeur = $request->prenoms_editeur;
        $add->pseudonyme = $request->pseudonyme;
        $add->email = $request->email;
        $add->phone = $request->phone;
        $add->titre_ouvrage = $request->titre_ouvrage;
        $add->nature = $request->nature;
        $add->rfk = $this->generateRfk();


        if($request->hasFile('manuscrit')):
            $file = $request->file('manuscrit');
            $extension =  $file->getClientOriginalExtension();
            $filename ="manuscr".time(). '.'.$extension;
            if($filename):
                $file->move('media/manuscr', $filename);
            else:
                return back()->with('error','Le manuscrit non enregistré');
            endif;
            $path = "media/manuscr/";
            $add->manuscrit = URL::to('').'/'.$path.$filename;

        endif;

        if($request->hasFile('resume')):
            $file = $request->file('resume');
            $extension =  $file->getClientOriginalExtension();
            $filename ="resum".time(). '.'.$extension;
            if($filename):
                $file->move('media/resum', $filename);
            else:
                return back()->with('error','Le Résumé non enregistré');
            endif;
            $path = "media/resum/";
            $add->resume = URL::to('').'/'.$path.$filename;
        endif;


        if($request->hasFile('presentation')):
            $file = $request->file('presentation');
            $extension =  $file->getClientOriginalExtension();
            $filename ="present".time(). '.'.$extension;
            if($filename):
                $file->move('media/present', $filename);
            else:
                return back()->with('error','presentation non enregistré');
            endif;
            $path = "media/present/";
            $add->presentation = URL::to('').'/'.$path.$filename;
        endif;
        //  dd($add);die();


        if($add->save())
        {
            return back()->with('success','Ouvrage ajouté avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }


    }

    //generate_pdf
    public function view($rfk)
    {

        $ouvrage_info = DB::table('ouvrages')
        ->where('rfk', $rfk)
        ->first();
        // dd($ouvrage_info);die();
        return view('pages.front.lecteur.view',compact('ouvrage_info'));
    }

    public function add_contact(Request $request)
    {

        if(empty($request->lname)):
            return back()->with('error','le champ Nom est obligatoire');

        endif;
        if(empty($request->fname)):
            return back()->with('error','le champ Prénoms est obligatoire' );

        endif;
        if(empty($request->abonne)):
            return back()->with('error','le champ Email est obligatoire' );

        endif;
        if(empty($request->phone)):
            return back()->with('error','le champ Téléphone est obligatoire' );

        endif;
        if(empty($request->message)):
            return back()->with('error','le champ Message est obligatoire' );

        endif;

        $add = new Abonne();
        $add->lname = $request->lname;
        $add->fname = $request->fname;
        $add->abonne = $request->abonne;
        $add->phone = $request->phone;
        $add->message = $request->message;
        $add->rfk = $this->generateRfk();
        //dd($add);die();
        if($add->save())
        {
            return back()->with('success','Votre contact a été envoyer avec success');
        }
        else{
            return back()->with('error','veuillez réessayer');
        }
    }

}
