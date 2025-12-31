<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Services\VendorService;

use App\Http\Resources\VendorResource;

class VendorController extends Controller
{
    public function __construct(protected VendorService $vendorService)
    {
    }

    public function index()
    {
        $vendors = $this->vendorService->getAll();
        return $this->successResponse(VendorResource::collection($vendors));
    }

    public function store(StoreVendorRequest $request)
    {
        $vendor = $this->vendorService->create($request->validated());
        return $this->successResponse(new VendorResource($vendor), 'Vendor created successfully', 201);
    }

    public function show(Vendor $vendor)
    {
        return $this->successResponse(new VendorResource($vendor));
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor)
    {
        $this->vendorService->update($vendor, $request->validated());
        return $this->successResponse(new VendorResource($vendor), 'Vendor updated successfully');
    }

    public function destroy(Vendor $vendor)
    {
        $this->vendorService->delete($vendor);
        return $this->successResponse([], 'Vendor deleted successfully');
    }
}
