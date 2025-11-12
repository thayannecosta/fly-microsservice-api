<?php


namespace App\Services;


use App\Repositories\Contracts\TripsRepositoryInterface;
use App\Models\Trip;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


class TripService
{
    public function __construct(protected TripsRepositoryInterface $repo) {}


    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repo->all($filters, $perPage);
    }


    public function create(array $data): Trip
    {
        if (!empty($data['end_at']) && strtotime($data['end_at']) <= strtotime($data['start_at'])) {
            throw new \InvalidArgumentException('end_at must be after start_at');
        }
        if (auth('api')->check()) {
            $data['user_id'] = auth('api')->id();
        }
        return $this->repo->create($data);
    }
    


    public function show(int $id): ?Trip
    {
        return $this->repo->find($id);
    }


    public function update(int $id, array $data): Trip
    {
        if (!empty($data['end_at']) && !empty($data['start_at']) && strtotime($data['end_at']) <= strtotime($data['start_at'])) {
            throw new \InvalidArgumentException('end_at must be after start_at');
        }


        if (isset($data['price'])) {
            $data['price'] = round((float) $data['price'], 2);
        }


        return $this->repo->update($id, $data);
    }


    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }
}