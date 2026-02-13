@extends("layouts.app")
@section("content")
    <div class="container mt-5">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Date de dépôt</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $d)
                    <tr>
                        <td>{{$d["titre"]}}</td>
                        <td>{{$d["description"]}}</td>
                        <td>{{$d["type"]}}</td>
                        <td>{{$d["statut"]}}</td>
                        <td>{{$d["date_depo"]}}</td>
                        <td>{{$d["montant"]}}</td>
                        <td>
                            <a href="{{route('documents.show', $d['id'])}}" class="btn btn-sm btn-info">Voir</a>
                            <a href="{{route('documents.edit', $d['id'])}}" class="btn btn-sm btn-warning">Modifier</a>
                            <a href="{{route('documents.destroy', $d['id'])}}" class="btn btn-sm btn-danger">Supprimer</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucun document trouvé</td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
@endsection
<div class="container mt-5">
    <div class="mb-3">
        <a href="{{route('documents.create')}}" class="btn btn-primary">Ajouter un nouveau document</a>
    </div>
    <table class="table table-striped table-hover">