<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class PropertyController extends Controller
{
    // Get all properties
    public function index(): JsonResponse
    {
        try {
            $properties = Property::all();
            Log::info('Properties retrieved successfully');
            return (new ApiResource(true, 'List of Properties', $properties))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve properties', ['error' => $e->getMessage()]);
            return (new ApiResource(false, 'Failed to retrieve properties', null))->response()->setStatusCode(500);
        }
    }

    // Create a new property
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'merchant_id' => 'required|exists:merchants,id',
                'name' => 'required|string|max:255',
                'address' => 'required|string',
                'city' => 'required|string|max:100',
                'postal_code' => 'required|string|max:20',
                'property_type' => 'required|string|max:50',
                'total_units' => 'required|integer|min:0',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'contact_phone' => 'required|string|max:20',
                'contact_email' => 'required|email|max:255',
                'status' => 'required|in:active,inactive,maintenance'
            ]);

            if ($validator->fails()) {
                Log::warning('Property creation validation failed', ['errors' => $validator->errors(), 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $propertyData = $validator->validated();
            $propertyData['id'] = Str::uuid7();

            $property = Property::create($propertyData);
            Log::info('Property created successfully', ['id' => $property->id]);
            return (new ApiResource(true, 'Property Created Successfully', $property))->response();
        } catch (\Exception $e) {
            Log::error('Property creation failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Property Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    // Get a specific property
    public function show($id): JsonResponse
    {
        try {
            $property = Property::findOrFail($id);
            Log::info('Property retrieved successfully', ['id' => $id]);
            return (new ApiResource(true, 'Property Details', $property))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve property', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Property Not Found', null))->response()->setStatusCode(404);
        }
    }

    // Update a property
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $property = Property::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'merchant_id' => 'sometimes|exists:merchants,id',
                'name' => 'sometimes|string|max:255',
                'address' => 'sometimes|string',
                'city' => 'sometimes|string|max:100',
                'postal_code' => 'sometimes|string|max:20',
                'property_type' => 'sometimes|string|max:50',
                'total_units' => 'sometimes|integer|min:0',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'contact_phone' => 'sometimes|string|max:20',
                'contact_email' => 'sometimes|email|max:255',
                'status' => 'sometimes|in:active,inactive,maintenance'
            ]);

            if ($validator->fails()) {
                Log::warning('Property update validation failed', ['errors' => $validator->errors(), 'id' => $id, 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $property->update($validator->validated());
            Log::info('Property updated successfully', ['id' => $id]);
            return (new ApiResource(true, 'Property Updated Successfully', $property))->response();
        } catch (\Exception $e) {
            Log::error('Property update failed', ['id' => $id, 'error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Property Update Failed', null))->response()->setStatusCode(500);
        }
    }

    // Delete a property
    public function destroy($id): JsonResponse
    {
        try {
            $property = Property::findOrFail($id);
            $property->delete();
            Log::info('Property deleted successfully', ['id' => $id]);
            return (new ApiResource(true, 'Property Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Property deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Property Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
