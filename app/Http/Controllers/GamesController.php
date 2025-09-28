<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Videogame;
use App\Models\Category;
use App\Http\Requests\storeVideogame;


class GamesController extends Controller
{
    public function index(){
        //$videogames = ['Fifa 22', 'NBA 22', 'Mario Kart', 'Super Mario'];
        $videogames= Videogame::all();
        return view('index',['games'=>$videogames]);}



    public function create(){
    $categoria=Category::all();
    return view ('create',['categorias'=>$categoria]);}


    public function help($name_game, $categoria = null){
    $date=now();
    return view('show', [
        'nameVideogame' => $name_game,
        'categoryGame' => $categoria,
        'fecha' => $date]);
}



public function storeVideogame(storeVideogame $request){


      //  $game = new Videogame();
        //$game->name = $request->name;
       // $game->category_id = $request->category_id;
        //$game->save();

        // Redirigir con mensaje de éxito
       // return redirect()->route('games');
       Videogame::create($request->all());

        return redirect()->route('games');

}


public function view($game_id)
{
    $game = Videogame::find($game_id); // usa findOrFail para lanzar 404 si no existe
    $categorias = Category::all();

    return view('update', [
        'categorias' => $categorias,
        'game'       => $game,
    ]);
}

public function updateVideogame(Request $request)
    {
        $request->validate([
           'name_game'=>'required|min:5'
        ]);
        $game = Videogame::find($request ->game_id);
        $game->name        = $request->name_game;
        $game->category_id = $request->categoria_id;
        $game->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('games');
    }

    public function delete ($game_id){
        $game = Videogame::find($game_id);
        $game->delete();
                return redirect()->route('games');

    }
}
