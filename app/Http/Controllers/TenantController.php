<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class TenantController extends Controller
{
    // Get all tenants
    public function index(): JsonResponse
    {
        try {
            $tenants = Tenant::all();
            Log::info('Tenants retrieved successfully');
            return (new ApiResource(true, 'List of Tenants', $tenants))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve tenants', ['error' => $e->getMessage()]);
            return (new ApiResource(false, 'Failed to retrieve tenants', null))->response()->setStatusCode(500);
        }
    }

    // Create a new tenant
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'merchant_id' => 'required|exists:merchants,id',
                'user_id' => 'required|exists:users,id',
                'full_name' => 'required|string|max:255',
                'id_card_number' => 'required|string|unique:tenants,id_card_number',
                'id_card_photo_url' => 'nullable|url',
                'date_of_birth' => 'required|date',
                'gender' => 'required|in:male,female,other',
                'occupation' => 'nullable|string|max:100',
                'emergency_contact_name' => 'required|string|max:255',
                'emergency_contact_phone' => 'required|string|max:20',
                'emergency_contact_relation' => 'required|string|max:50',
                'status' => 'required|in:active,inactive',
                'address' => 'required|string',
                'city' => 'required|string|max:100',
                'country' => 'required|string|max:100',
                'postal_code' => 'required|string|max:20'
            ]);

            if ($validator->fails()) {
                Log::warning('Tenant creation validation failed', ['errors' => $validator->errors(), 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $tenantData = $validator->validated();
            $tenantData['id'] = Str::uuid7();

            $tenant = Tenant::create($tenantData);
            Log::info('Tenant created successfully', ['id' => $tenant->id]);
            return (new ApiResource(true, 'Tenant Created Successfully', $tenant))->response();
        } catch (\Exception $e) {
            Log::error('Tenant creation failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Tenant Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    // Get a specific tenant
    public function show($id): JsonResponse
    {
        try {
            $tenant = Tenant::findOrFail($id);
            Log::info('Tenant retrieved successfully', ['id' => $id]);
            return (new ApiResource(true, 'Tenant Details', $tenant))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve tenant', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Tenant Not Found', null))->response()->setStatusCode(404);
        }
    }

    // Update a tenant
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $tenant = Tenant::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'merchant_id' => 'sometimes|exists:merchants,id',
                'user_id' => 'sometimes|exists:users,id',
                'full_name' => 'sometimes|string|max:255',
                'id_card_number' => 'sometimes|string|unique:tenants,id_card_number,'.$id,
                'id_card_photo_url' => 'nullable|url',
                'date_of_birth' => 'sometimes|date',
                'gender' => 'sometimes|in:male,female,other',
                'occupation' => 'nullable|string|max:100',
                'emergency_contact_name' => 'sometimes|string|max:255',
                'emergency_contact_phone' => 'sometimes|string|max:20',
                'emergency_contact_relation' => 'sometimes|string|max:50',
                'status' => 'sometimes|in:active,inactive',
                'address' => 'sometimes|string',
                'city' => 'sometimes|string|max:100',
                'country' => 'sometimes|string|max:100',
                'postal_code' => 'sometimes|string|max:20'
            ]);

            if ($validator->fails()) {
                Log::warning('Tenant update validation failed', ['errors' => $validator->errors(), 'id' => $id, 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $tenant->update($validator->validated());
            Log::info('Tenant updated successfully', ['id' => $id]);
            return (new ApiResource(true, 'Tenant Updated Successfully', $tenant))->response();
        } catch (\Exception $e) {
            Log::error('Tenant update failed', ['id' => $id, 'error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Tenant Update Failed', null))->response()->setStatusCode(500);
        }
    }

    // Delete a tenant
    public function destroy($id): JsonResponse
    {
        try {
            $tenant = Tenant::findOrFail($id);
            $tenant->delete();
            Log::info('Tenant deleted successfully', ['id' => $id]);
            return (new ApiResource(true, 'Tenant Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Tenant deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Tenant Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
