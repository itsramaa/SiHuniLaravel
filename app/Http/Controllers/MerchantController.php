<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class MerchantController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $merchants = Merchant::all();
            
            Log::info('Merchants retrieved successfully');
            
            return (new ApiResource(true, 'List of Merchants', $merchants))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve merchants', [
                'error' => $e->getMessage()
            ]);
            
            return (new ApiResource(false, 'Failed to retrieve merchants', null))->response()->setStatusCode(500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
                'subscription_id' => 'nullable|exists:subscriptions,id',
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|unique:merchants,slug',
                'email' => 'required|email|unique:merchants,email',
                'phone' => 'required|string|max:20',
                'business_type' => 'required|string|max:100',
                'tax_id' => 'nullable|string|max:50',
                'address' => 'nullable|string',
                'country_code' => 'nullable|string|max:10',
                'timezone' => 'nullable|string|max:50',
                'logo_url' => 'nullable|url',
                'is_verified' => 'nullable|boolean',
                'settings' => 'nullable|array'
            ]);

            if ($validator->fails()) {
                Log::warning('Merchant creation validation failed', [
                    'errors' => $validator->errors(),
                    'input' => $request->all()
                ]);
                
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $merchantData = $validator->validated();
            $merchantData['id'] = Str::uuid7();
            $merchantData['slug'] = $merchantData['slug'] ?? Str::slug($merchantData['name']);

            $merchant = Merchant::create($merchantData);

            Log::info('Merchant created successfully', [
                'merchant_id' => $merchant->id,
                'name' => $merchant->name
            ]);

            return (new ApiResource(true, 'Merchant Created Successfully', $merchant))->response();
        } catch (\Exception $e) {
            Log::error('Merchant creation failed', [
                'error' => $e->getMessage(),
                'input' => $request->all()
            ]);
            
            return (new ApiResource(false, 'Merchant Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $merchant = Merchant::findOrFail($id);
            
            Log::info('Merchant retrieved successfully', [
                'merchant_id' => $merchant->id
            ]);
            
            return (new ApiResource(true, 'Merchant Details', $merchant))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve merchant', [
                'merchant_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return (new ApiResource(false, 'Merchant Not Found', null))->response()->setStatusCode(404);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $merchant = Merchant::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'user_id' => 'sometimes|exists:users,id',
                'subscription_id' => 'nullable|exists:subscriptions,id',
                'name' => 'sometimes|string|max:255',
                'slug' => 'nullable|string|unique:merchants,slug,' . $id,
                'email' => 'sometimes|email|unique:merchants,email,' . $id,
                'phone' => 'sometimes|string|max:20',
                'business_type' => 'sometimes|string|max:100',
                'tax_id' => 'nullable|string|max:50',
                'address' => 'nullable|string',
                'country_code' => 'nullable|string|max:10',
                'timezone' => 'nullable|string|max:50',
                'logo_url' => 'nullable|url',
                'is_verified' => 'nullable|boolean',
                'settings' => 'nullable|array'
            ]);

            if ($validator->fails()) {
                Log::warning('Merchant update validation failed', [
                    'errors' => $validator->errors(),
                    'merchant_id' => $id,
                    'input' => $request->all()
                ]);
                
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $merchantData = $validator->validated();
            if (isset($merchantData['name']) && !isset($merchantData['slug'])) {
                $merchantData['slug'] = Str::slug($merchantData['name']);
            }

            $merchant->update($merchantData);

            Log::info('Merchant updated successfully', [
                'merchant_id' => $merchant->id,
                'name' => $merchant->name
            ]);

            return (new ApiResource(true, 'Merchant Updated Successfully', $merchant))->response();
        } catch (\Exception $e) {
            Log::error('Merchant update failed', [
                'merchant_id' => $id,
                'error' => $e->getMessage(),
                'input' => $request->all()
            ]);
            
            return (new ApiResource(false, 'Merchant Update Failed', null))->response()->setStatusCode(500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $merchant = Merchant::findOrFail($id);
            $merchant->delete();

            Log::info('Merchant deleted successfully', [
                'merchant_id' => $id
            ]);

            return (new ApiResource(true, 'Merchant Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Merchant deletion failed', [
                'merchant_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return (new ApiResource(false, 'Merchant Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
