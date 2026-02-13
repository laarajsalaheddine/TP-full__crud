

@extends("layouts.app")
@section("content")

<form action="{{ route('documents.update', $document['id'])}}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="text" name="reference" value="{{$document['reference']}}">
    <input type="text" name="titre" value="{{$document['titre']}}">
    <input type="text" name="description" value="{{$document['description']}}">
    <select name="type" id="" value="{{$document['type']}}">
        <option value="facture" {{$document['type'] =="facture" ? "selected" : ""}} >facture</option>
        <option value="contrat" {{$document['type'] =="contrat" ? "selected" : ""}} >contrat</option>
        <option value="rapport" {{$document['type'] =="rapport" ? "selected" : ""}} >Rapport</option>
        <option value="autre" {{$document['type'] =="autre" ? "selected" : ""}} >Autre</option>
    </select>

    <input type="file" name="fichier"  id="">
    <select name="statut" id="" value="{{$document['statut']}}">
        <option value="en_attente" {{$document['statut'] =="en_attente" ? "selected" : ""}} >en_attente</option>
        <option value="valide" {{$document['statut'] =="valide" ? "selected" : ""}} >valide</option>
        <option value="rejete" {{$document['statut'] =="rejete" ? "selected" : ""}} >rejete</option>
    </select>
     <input type="date" name="date_depo" value="{{$document["date_depo"]}}" id="">
    <input type="text" name="montant" value="{{$document["montant"]}}">
    <input type="checkbox" name="est_actif" id="" {{ $document["est_actif" ]? "checked" : "" }} >
    <button type="submit">Envoyer</button>



</form>


@endsection