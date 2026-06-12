<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;




class mediacontroller extends Controller
{
   public function media(Request $request)
   {
     $query = Media::query();

     $medias = $query->latest()->paginate(12);

     return view('gallery.media',compact('medias'));
   }

}
