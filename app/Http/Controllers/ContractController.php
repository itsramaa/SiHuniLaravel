<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class ContractController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $contracts = Contract::all();
            Log::info('Contracts retrieved successfully');
            return (new ApiResource(true, 'List of Contracts', $contracts))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve contracts', ['error' => $e->getMessage()]);
            return (new ApiResource(false, 'Failed to retrieve contracts', null))->response()->setStatusCode(500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'tenant_id' => 'required|exists:tenants,id',
                'room_id' => 'required|exists:rooms,id',
                'property_id' => 'required|exists:properties,id',
                'contract_number' => 'required|unique:contracts,contract_number',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',
                'duration_months' => 'required|integer|min:1',
                'monthly_rent_agreed' => 'required|numeric|min:0',
                'deposit_amount' => 'required|numeric|min:0',
                'admin_fee' => 'required|numeric|min:0',
                'contract_file_url' => 'nullable|url',
                'digital_signature_status' => 'nullable|in:pending,signed,rejected',
                'signed_at' => 'nullable|date',
                'status' => 'nullable|in:active,inactive,terminated'
            ]);

            if ($validator->fails()) {
                Log::warning('Contract creation validation failed', [
                    'errors' => $validator->errors(),
                    'input' => $request->all(),
                ]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $contract = Contract::create([
                'id' => Str::uuid7(),
                ...$validator->validated()
            ]);

            Log::info('Contract created successfully', ['id' => $contract->id]);
            return (new ApiResource(true, 'Contract Created Successfully', $contract))->response();
        } catch (\Exception $e) {
            Log::error('Contract creation failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Contract Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $contract = Contract::findOrFail($id);
            Log::info('Contract retrieved successfully', ['id' => $id]);
            return (new ApiResource(true, 'Contract Details', $contract))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve contract', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Contract Not Found', null))->response()->setStatusCode(404);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $contract = Contract::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'tenant_id' => 'sometimes|exists:tenants,id',
                'room_id' => 'sometimes|exists:rooms,id',
                'property_id' => 'sometimes|exists:properties,id',
                'contract_number' => 'sometimes|unique:contracts,contract_number,' . $id,
                'start_date' => 'sometimes|date',
                'end_date' => 'sometimes|date|after:start_date',
                'duration_months' => 'sometimes|integer|min:1',
                'monthly_rent_agreed' => 'sometimes|numeric|min:0',
                'deposit_amount' => 'sometimes|numeric|min:0',
                'admin_fee' => 'sometimes|numeric|min:0',
                'contract_file_url' => 'nullable|url',
                'digital_signature_status' => 'sometimes|in:pending,signed,rejected',
                'signed_at' => 'nullable|date',
                'status' => 'sometimes|in:active,inactive,terminated'
            ]);

            if ($validator->fails()) {
                Log::warning('Contract update validation failed', [
                    'errors' => $validator->errors(),
                    'id' => $id,
                    'input' => $request->all(),
                ]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $contract->update($validator->validated());
            Log::info('Contract updated successfully', ['id' => $id]);
            return (new ApiResource(true, 'Contract Updated Successfully', $contract))->response();
        } catch (\Exception $e) {
            Log::error('Contract update failed', ['id' => $id, 'error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Contract Update Failed', null))->response()->setStatusCode(500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $contract = Contract::findOrFail($id);
            $contract->delete();
            Log::info('Contract deleted successfully', ['id' => $id]);
            return (new ApiResource(true, 'Contract Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Contract deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Contract Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
