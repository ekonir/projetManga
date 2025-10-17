@extends("layout.master")

@section('content')
    <form method="POST" action=" ">
        {{ csrf_field() }}
        <input type="hidden" name="id" value="{{$manga -> id_manga}}">

        <h1> @if($manga -> id_manga) Fish @else Ajout @endif d'un Manga</h1>

        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Titre : </label>
                <div class="col-md-6">
                    <input type="text" name="titre" value="{{$manga->id_manga}}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Genre : </label>
                <div class="col-md-6">
                    <select class="form-select" name="genre">
                        <option value="" disabled selected>Sélectionnez un genre</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id_genre }}">
                                {{ $genre->lib_genre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Dessinateur : </label>
                <div class="col-md-6">
                    <select class="form-select" name="dessinateur">
                        <option value="" disabled selected>Sélectionnez un dessinateur</option>
                        @foreach($dessinateurs as $dessinateur)
                            <option value="{{ $dessinateur->id_dessinateur }}">
                                {{ $dessinateur->nom_dessinateur }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">scenariste : </label>
                <div class="col-md-6">
                    <select class="form-select" name="scenariste">
                        <option value="" disabled selected>Sélectionnez un scenariste</option>
                        @foreach($scenaristes as $scenariste)
                            <option value="{{ $scenariste->id_scenariste }}">
                                {{ $scenariste->nom_scenariste }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Prix : </label>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="prix" value="" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Couverture : </label>
                <div class="col-md-6">
                    <input type="hidden" name="MAX_FILE_SIZE" value="204800">
                    <input type="file" accept="image/*" name="couv" class="form-control">
                </div>
            </div>

            <hr>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary" action="{{route('validManga')}}">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{ route('listManga') }}'; ">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
