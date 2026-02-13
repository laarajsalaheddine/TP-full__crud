



@extends("layoutd.app")
@section("content")


<div>
    <p>{{$document['titre']}}</p>
    <p>{{$document['descriotion']}}</p>
    <p>{{$document['reference']}}</p>
    <p>{{$document['date_depo']}}</p>
    <p>{{$document['status']}}</p>
    <p>{{$document['montant']}}</p>
</div>




@endsection