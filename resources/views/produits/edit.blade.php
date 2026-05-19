@extends('layout.app')
@section('content')
    <h1>Modifier un produit</h1>
    @if ($errors->any())
        <div class='alert alert-danger'>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach

            </ul>
        </div>
    @endif
    <form action="{{url('produits/'.$produit->id)}}" method="post">
        @csrf
        @method('PATCH')
        <div class='form-group mb-3'>
            <label for="name">Nom du produit</label>
            <input type="text" value="{{ $produit->name}}"  class="form-control" name="name" placeholder="Entrer le nom du produit" id="name">
        </div>


        <div class='form-group mb-3'>
            <label for="quantity">Quantité</label>
            <input type="number"  value="{{ $produit->quantity}}"  class="form-control" name="quantity" placeholder="Quantité" id="quantity">
        </div>
                <div class='form-group mb-3'>
            <label for="unit_price">Prix unitaire du produit</label>
            <input type="number"  value="{{ $produit->unit_price}}"  class="form-control" name="unit_price" step="0.01" placeholder="Entrer le prix unitaire du produit" id="unit_price">
        </div>


        <div class='form-group mb-3'>
            <label for="description">Description</label>
            <textarea name="description"  value="{{ $produit->description}}"  class="form-control"  placeholder="Description" id="description" rows="10">{{ $produit->description}}</textarea>
        </div>

<button type="submit" class="btn btn-primary">Enrégistrer</button>

    </form>

    <script> 
    const quantite = document.getElementById('quantity'); 
    const prixUnitaire = document.getElementById('price_unit'); 
    const prixTotal = document.getElementById('price'); 
 
    function calculerPrixTotal() { 
        const qte = parseFloat(quantite.value) || 0; 
        const prix = parseFloat(prixUnitaire.value) || 0; 
 
        prixTotal.value = qte * prix; 
    } 
 
    quantite.addEventListener('input', calculerPrixTotal); 
    prixUnitaire.addEventListener('input', calculerPrixTotal); 
</script>

    @endsection