@extends('layout.master')

@section('content')

    <h1></h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Couverture</th>
            <th>ID</th>
            <th>Titre</th>
            <th>Genre</th>
            <th>Dessinateur</th>
            <th>Scenariste</th>
            <th>Prix</th>
            <th><i class="bi bi-pencil"></i></th>
            <th><i class="bi bi-trash3"></i></th>

        </tr>
        </thead>
        @foreach($mangas as $manga)
            <tr>
                <td>
                    @if(file_exists(public_path('assets/images/'. $manga->couverture)))
                        <img src="{{asset('assets/images/'. $manga->couverture)}}" alt="Couverture"
                             style="height:150px;">
                    @else
                        <img src="{{asset('assets/images/erreur.png')}}" alt="Image Manquante" style="height:150px;">
                @endif

                <td>{{ $manga->id_manga }}</td>
                <td>{{ $manga->titre }}</td>
                <td>{{ $manga->lib_genre }}</td>
                <td>{{ $manga->nom_dessinateur }}</td>
                <td>{{ $manga->nom_scenariste }}</td>
                <td>{{ $manga->prix }}</td>
                </td>

                <td>
                    <a href="{{url('/')}}"><i class="bi bi-pencil"></i></a>
                </td>
                <td>
                    <a onclick="return confirm('Supprimer ce manga ?')"
                       href="{{ route('editManga',$manga->id_manga) }}"><i class="bi bi-trash3"></i></a>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
