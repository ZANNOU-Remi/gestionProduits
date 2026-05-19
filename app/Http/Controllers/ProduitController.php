<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
$produits = Produit::all(); 
return view('produits.index', compact('produits'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('produits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request-> validate([
            'name'=>'required',
            'quantity'=>'required',
            'unit_price'=>'required',
            'description'=>'required',
          ]);  
          $price=$request->quantity*$request->unit_price;
       $produit= new Produit();
       $produit->name= $request->input('name');
       $produit->quantity= $request->input('quantity');
       $produit->unit_price= $request->input('unit_price');
        $produit->price = $price;
       $produit->description= $request->input('description');

      $produit->save();
        return redirect('/produits')->with('success', 'Produit ajouté avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit, $id)
    {
       $produit1= Produit::find($id);
       return view('produits.show',['produit'=>$produit1]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit, $id)
    {
        $produit =Produit::findOrFail($id);
        return view('produits.edit', compact('produit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id )
    {
               $request-> validate([
            'name'=>'required',
            'quantity'=>'required',
            'unit_price'=>'required',
            'description'=>'required',
          ]);  
            $price=$request->quantity*$request->unit_price;

          $produit1= Produit::findOrFail($id);
       $produit1->name= $request->get('name');
       $produit1->quantity= $request->get('quantity');
       $produit1->unit_price= $request->get('unit_price');
        $produit1->price = $price;
       $produit1->description= $request->get('description');

      $produit1->update();
        return redirect('/produits')->with('success', 'Produit modifié avec succès');
    }
    

    /**
     * Remove the specified resource from storage.
     */
      public function destroy(string $id)
    {
             $prod= Produit::findOrFail($id);
        $prod->delete();
                return redirect('/produits')->with('success', 'Produit supprimé avec succès');

    }
}
