<?php

namespace App\Services;
use App\Exceptions\UserException;
use App\Models\Manga;
use Exception;
use Illuminate\Database\QueryException;

class MangaService
{
    public function getListManga()
    {
        try {
            $liste = Manga::query()
                ->select('manga.*', 'genre.lib_genre', 'dessinateur.nom_dessinateur', 'scenariste.nom_scenariste')
                ->join('genre', 'genre.id_genre', '=', 'manga.id_genre')
                ->join('dessinateur', 'dessinateur.id_dessinateur', '=', 'manga.id_dessinateur')
                ->join('scenariste', 'scenariste.id_scenariste', '=', 'manga.id_scenariste')
                ->orderBy('manga.id_manga', 'DESC')
                ->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'accéder à la base de données.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveManga(Manga $manga)
    {
        try {
            $manga->save();
        } catch (QueryException $exception) {
            if (!$manga->id_genre) {
                $userMessage = 'Vous devez sélectionner un genre';
            } else if (!$manga->id_dessinateur) {
                $userMessage = 'Vous devez sélectionner un dessinateur';
            } else if (!$manga->id_scenariste) {
                $userMessage = 'Vous devez sélectionner un scénariste';
            } else if (!$manga->couverture) {
                $userMessage = 'Vous devez sélectionner une image de couverture';
            } else {
                $userMessage = 'Impossible de mettre à jour la base de données.';
            }

            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getManga($id)
    {
        try {
            $manga = Manga::query()->find($id);
            return $manga;
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'accéder à la base de données.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

public function deleteManga($id)
{
    try {
        $manga = Manga::find($id);
        if  ($manga) {
            $manga->delete();
        } else {
            throw new UserException("le manga avec l'ID $id est introuvable.");
        }
    } catch (QueryException $exception) {
        throw new UserException("Impossible d'accéder à la base de données.", $exception-›getMessage(), $exception-›getCode());
    }

}

}
