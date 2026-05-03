<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $favorite = Favorite::All();
        return response()->json(["favorite" => $favorite, "message" => "get all favority"], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $favorite = Favorite::create($request->all());
        return response()->json(["message" => "favorite has been created", "favorite" => $favorite], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Favorite $favorite, $id)
    {
        $favorite = Favorite::find($id);

        if (!$favorite)
            return response()->json(["message" => "the favorite number {$id} has been not founde it"], 404);


        return response()->json(["message" => "the favorite number {$id} has been founde it", "favorite" => $favorite], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Favorite $favorite, $id)
    {
        $favorite = Favorite::find($id);

        if (!$favorite)
            return response()->json(["message" => "the favorite number {$id} has been not found it"], 404);

        $favorite->update($request->all());
        return response()->json(["message" => "the favorite number {$id} has been updated", "favorite" => $favorite], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Favorite $favorite, $id)
    {
        $favorite = Favorite::find($id);

        if (!$favorite)
            return response()->json(["message" => "the favorite number {$id} has been not found it"], 404);

        $favorite->delete();
        return response()->json(["message" => "the favorite number {$id} has been deleted", "favorite" => $favorite], 200);

    }
}
