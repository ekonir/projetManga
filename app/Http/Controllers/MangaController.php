<?php

namespace App\Http\Controllers;

use App\Services\DessinateurService;
use App\Services\GenreService;
use App\Services\MangaService;

use App\Services\ScenaristeService;
use Exception;
use Illuminate\Http\Request;
use App\Models\Manga;
use App\Models\Dessinateur;
use App\Models\Scenariste;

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
           $dessinateur= $service->getListDessinateur();
           $service = new ScenaristeService();
           $Scenariste = $service->getListScenariste();


           return view('formManga', compact('manga','genres'));

       } catch(Exception $exception) {
           return view('error', compact('exception'));
       }


   }
}
