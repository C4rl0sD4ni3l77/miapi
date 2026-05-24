<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BasketballMatch;
use Illuminate\Http\Request;

class BasketballMatchController extends Controller
{
    public function index()
    {
        return response()->json(
            BasketballMatch::all()
        );
    }

    public function store(
    Request $request
){

    try {

        $imagePath = null;

        if(
            $request->hasFile(
                'image'
            )
        ){

            $imagePath =
            $request
            ->file(
                'image'
            )
            ->store(
                'matches',
                'public'
            );

        }

        $match =
        BasketballMatch::create([

            'title'=>
            $request->title,

            'description'=>
            $request->description,

            'location_name'=>
            $request->location_name,

            'latitude'=>
            $request->latitude,

            'longitude'=>
            $request->longitude,

            'image'=>
            $imagePath,

            'match_date'=>
            now()->toDateString(),

            'match_time'=>
            now()->format(
                'H:i:s'
            ),

            'max_players'=>
            $request->max_players,

            'current_players'=>
            1,

            'level'=>
            'Intermedio',

            'status'=>
            'Abierto',

            'creator_id'=>
            1

        ]);

        return response()
        ->json(
            $match
        );

    }

    catch(
        \Exception $e
    ){

        return response()
        ->json([

            'error'=>
            $e->getMessage()

        ],500);

    }

}

}

