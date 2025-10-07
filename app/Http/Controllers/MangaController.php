<?php

use App\Services\MangaService;
use Exception;
use Illuminate\Http\Request;

class MangaController extends Controller
{
   public function listManga() {
       try {
           $service = new MangaService();
           $mangas = $service->getlistMangas();
           foreach ($mangas as $manga) {
               if (!file_exists('assets\\images\\' . $manga->couverture)) {
                   $manga->couverture = 'erreur.png';
               }
           }
           return view('listManga', compact('mangas'));
       } catch (Exception $exception) {
           return view('error', compact('exception'));
       }
   }
}
