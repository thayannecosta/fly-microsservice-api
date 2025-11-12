<?php
namespace App\Repositories\Contracts;   
use App\Models\Trip;

interface TripsRepositoryInterface
{
    public function all(array $filters = [], int $perPage = 15);
    public function find(int $id): ?Trip;
    public function create(array $data): Trip;
    public function update(int $id, array $data): Trip;
    public function delete(int $id): bool;
}
