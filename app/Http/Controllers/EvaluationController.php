<?php

namespace App\Http\Controllers;

use App\Http\Requests\EvaluationStoreRequest;
use App\Models\Apartment;
use App\Models\Evaluation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(EvaluationStoreRequest $request, $apartment_id)
    {

        $this->authorize($apartment_id);

        $user = Auth::user();

        if (!$user) {
            return response()->json(["message" => "user not found"], 404);
        }


        try {
            $evaluations = Evaluation::create([
                "rating" => $request["rating"],
                "comment" => $request["comment"],
                'apartment_id' => $apartment_id,
                'user_id' => $user->id
            ]);

            return response()->json(["message" => "the  evaluations has been created", "rating" =>  $evaluations], 201);
        } catch (\Exception $e) {
            return response()->json(["message" => "error internal server field to create an evaluation"], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $evaluations = Evaluation::where('apartment_id', $id)->paginate(10);

            $total_rating = Evaluation::where('apartment_id', $id)->avg('rating');

            if ($evaluations->isEmpty())
                return response()->json(["message" => "there is no evaluations until now"], 200);

            return response()->json(["message" => "evaluations has been found", "evaluations" => $evaluations, "total_rating" => $total_rating], 200);
        } catch (\Exception $e) {
            return response()->json(["message" => "internal server" , "error"=>$e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     */

    public function update(EvaluationStoreRequest $request, $apartment_id , $evaluation_id)
    {

        $this->authorize($apartment_id);

        try {
            $evaluations = Evaluation::find($evaluation_id);
            if (!$evaluations)
                return response()->json(["message" => "evaluations has been not founding"], 404);
            $evaluations->update([
                "rating" => $request["rating"],
                "comment" => $request["comment"],
            ]);
            return response()->json(["message" => "the evaluations has been updated", "evaluations" => $evaluations], 200);
        } catch (\Exception $e) {
            return response()->json(["message" => "field to updated the evaluation internal server"], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($apartment_id,$evaluation_id)
    {
        $this->authorize($apartment_id);

        try {
            $evaluation = Evaluation::find($evaluation_id);
            if (!$evaluation)
                return response()->json(["message" => "evaluation has been not founding"], 404);

            $evaluation->delete();
            return response()->json(["message" => "the evaluation has been deleted"], 200);
        } catch (\Exception $e) {
            return response()->json(["message" => "the evaluation has been deleted"], 500);
        }
    }

    public function authorize($apartment_id)
    {

        try {
            $is_booking = Auth::user()->bookings()->where('apartment_id',$apartment_id)->where('status', "confirmed")->exists();
            if (!$is_booking)
                abort( response()->json(["message" => "you are not booking for this apartment to booking it"], 403));
        } catch (\Exception $e) {
            return response()->json(["message" => "internal server"], 500);
        }
    }
}
