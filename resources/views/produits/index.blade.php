@extends('layout.app')
@section('content')

<div class='row'>
    <div class='col-lg-11'>
        <h2 class='btn btn-secondary '>Liste des Produits</h2>
    </div>
    <div class='col-lg-1'>
        <a class='btn btn-success' href="{{url('produits/create')}}">Ajouter</a>
    </div>
</div>
@if($message= Session::get('success'))
    <div class='alert alert-success'>
{{ $message }}
    </div>
    @endif

    <table class='table table-bordered'>
        <tr>
            <th>N°</th>
           <th>Name</th>
           <th>Quantity</th>
           <th>Unit Price</th> 
           <th>Price</th> 
           <th>Description</th> 
        </tr>
        @foreach ($produits as $index=>$produit)
            <tr>
                
                <td>{{$index+1}}</td>
                <td>{{$produit->name}}</td>
                <td>{{$produit->quantity}} </td>
                <td>{{$produit->unit_price}} FCFA</td>
                <td>{{$produit->price}} FCFA</td>
                <td>{{$produit->description}}</td>
                <td>
<form action="{{ url('produits/'.$produit->id)}}" method="POST">

@csrf
@method('DELETE')
    <a class='btn btn-info' href="{{url('produits/' . $produit->id)}}">Voir</a>
    <a class='btn btn-primary' href="{{url('produits/' . $produit->id.'/edit')}}">Modifier</a>
    <button type="submit" class='btn btn-danger'>Supprimer</button>

</form>

</td>
            </tr>

        @endforeach
    </table>
    @endsection