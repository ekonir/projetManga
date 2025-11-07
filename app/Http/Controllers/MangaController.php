<?php

namespace App\Http\Controllers;

use App\Services\DessinateurService;
use App\Services\GenreService;
use App\Services\MangaService;
use App\Services\ScenaristeService;

use Exception;
use Illuminate\Http\Request;
use App\Models\Manga;


class MangaController extends Controller
{
   public function listMangas() {
       try {
           $service = new MangaService();
           $mangas = $service->getListManga();
           foreach ($mangas as $manga) {
               if (!file_exists('assets\\images\\' . $manga->couverture)) {
                   $manga->couverture = 'erreur.png';
               }
           }
           return view('listMangas', compact('mangas'));
       } catch (Exception $exception) {
           return view('error', compact('exception'));
       }
   }

   public function addManga()
   {
       try {
           $manga = new Manga();

           $service = new GenreService();
           $genres = $service->getListGenres();
           $service = new DessinateurService();
           $dessinateurs= $service->getListDessinateur();
           $service = new ScenaristeService();
           $scenaristes = $service->getListScenariste();


           return view('formManga', compact('manga','genres','dessinateurs','scenaristes'));

       } catch(Exception $exception) {
           return view('error', compact('exception'));
       }
   }

    public function validManga(Request $request)
    {
        try {
            $id = $request->input('id');
            $service = new MangaService();
            if ($id) {
                $manga = $service -> getManga($id);
            } else {
                $manga = new Manga();
            }

            $manga->titre = $request->input('titre');
            $manga->id_genre = $request->input('genre');
            $manga->id_dessinateur = $request->input('dessinateur');
            $manga->id_scenariste = $request->input('scenariste');
            $manga->prix = $request->input('prix');

            $couv = $request->file('couv');
            if ($couv) {
                $manga->couverture = $couv->getClientOriginalName();
                $couv->move(public_path('assets/images'), $manga->couverture);
            }

            $service->saveManga($manga);
            return redirect(route('listMangas'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function editManga($id)
    {
        try {
            $service = new MangaService();
            $manga = $service->getManga($id);

            $service = new GenreService();
            $genres = $service->getListGenres();
            $service = new DessinateurService();
            $dessinateurs= $service->getListDessinateur();
            $service = new ScenaristeService();
            $scenaristes = $service->getListScenariste();


            return view('formManga', compact('manga','genres','dessinateurs','scenaristes'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function removeManga(int $id)
    {
        try {
            $service = new MangaService();
            $service->deleteManga($id);
            return redirect()->route('listMangas')->with('success', 'Manga supprimé avec succès.');
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }





}
