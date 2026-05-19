@extends('layout.app')
@section('content')
    <h1>Afficher détail d'un produit</h1>
    <table class="table table-bordered">
    <tr>
        <th>name</th>
        <td>{{ $produit->name}}</td>
    </tr> 
        <tr>
        <th>quantity</th>
        <td>{{ $produit->quantity}}</td>
    </tr>
    <tr>
        <th>unit_price</th>
        <td>{{ $produit->unit_price}}</td>
    </tr>
    <tr>
        <th>price</th>
        <td>{{ $produit->price}}</td>
    </tr>
        <tr>
        <th>description</th>
        <td>{{ $produit->description}}  DH</td>
    </tr>

</table>
@endsection