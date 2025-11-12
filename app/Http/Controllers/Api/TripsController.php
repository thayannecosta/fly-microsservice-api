<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TripService;
use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;
use App\Http\Resources\TripResource;


class TripsController extends Controller
{
    public function __construct(protected TripService $service) {}


    public function index(Request $request)
    {
        $filters = $request->only(['origin', 'destination', 'user_id']);
        $perPage = (int) $request->get('per_page', 15);


        $trips = $this->service->list($filters, $perPage);
        return TripResource::collection($trips);
    }


    public function store(StoreTripRequest $request)
    {
        $authUser = auth('api')->user();
        if(!$authUser) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $trip = $this->service->create($request->validated());
        return (new TripResource($trip))->response()->setStatusCode(201);
    }

    public function show($id)
    {
        $trip = $this->service->show((int) $id);
        if (!$trip) return response()->json(['message' => 'Not found'], 404);
        return new TripResource($trip);
    }


    public function update(UpdateTripRequest $request, $id)
    {
        $trip = $this->service->update((int) $id, $request->validated());
        return new TripResource($trip);
    }


    public function destroy($id)
    {
        $this->service->delete((int) $id);
        return response()->json(['message' => 'Deleted'], 204);
    }
}