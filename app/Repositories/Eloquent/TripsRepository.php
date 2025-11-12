<?php
namespace App\Repositories\Eloquent;


use App\Models\Trip;
use App\Repositories\Contracts\TripsRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


class TripsRepository implements TripsRepositoryInterface
{
    public function __construct(protected Trip $model) {}


    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();


        if (!empty($filters['origin'])) {
            $query->where('origin', 'like', "%{$filters['origin']}%");
        }


        if (!empty($filters['destination'])) {
            $query->where('destination', 'like', "%{$filters['destination']}%");
        }


        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }


        return $query->orderBy('start_at', 'desc')->paginate($perPage);
    }


    public function find(int $id): ?Trip
    {
        return $this->model->find($id);
    }


    public function create(array $data): Trip
    {
        return $this->model->create($data);
    }


    public function update(int $id, array $data): Trip
    {
        $trip = $this->find($id);
        if (!$trip) throw new \InvalidArgumentException('Trip not found');


        $trip->update($data);
        return $trip;
    }


    public function delete(int $id): bool
    {
        $trip = $this->find($id);
        if (!$trip) return false;
        return (bool) $trip->delete();
    }
}