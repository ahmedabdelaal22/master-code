<?php

namespace App\Services;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Collection;

class VendorService
{
    public function getAll(): Collection
    {
        return Vendor::all();
    }

    public function create(array $data): Vendor
    {
        return Vendor::create($data);
    }

    public function update(Vendor $vendor, array $data): bool
    {
        return $vendor->update($data);
    }

    public function delete(Vendor $vendor): ?bool
    {
        return $vendor->delete();
    }
}
