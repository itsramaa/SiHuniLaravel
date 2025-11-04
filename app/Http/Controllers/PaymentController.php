<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $payments = Payment::all();
            Log::info('Payments retrieved successfully');
            return (new ApiResource(true, 'List of Payments', $payments))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve payments', ['error' => $e->getMessage()]);
            return (new ApiResource(false, 'Failed to retrieve payments', null))->response()->setStatusCode(500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'invoice_id' => 'required|exists:invoices,id',
                'tenant_id' => 'required|exists:tenants,id',
                'payment_method' => 'required|string',
                'amount' => 'required|numeric|min:0',
                'payment_gateway_id' => 'nullable|string',
                'payment_gateway_reference' => 'nullable|string',
                'payment_status' => 'required|in:pending,completed,failed',
                'paid_at' => 'nullable|date',
                'verification_method' => 'nullable|string',
                'verified_by' => 'nullable|exists:users,id',
                'verified_at' => 'nullable|date',
                'receipt_url' => 'nullable|url',
                'notes' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                Log::warning('Payment creation validation failed', [
                    'errors' => $validator->errors(),
                    'input' => $request->all(),
                ]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $payment = Payment::create([
                'id' => Str::uuid7(),
                ...$validator->validated()
            ]);

            Log::info('Payment created successfully', ['id' => $payment->id]);
            return (new ApiResource(true, 'Payment Created Successfully', $payment))->response();
        } catch (\Exception $e) {
            Log::error('Payment creation failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Payment Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $payment = Payment::findOrFail($id);
            Log::info('Payment retrieved successfully', ['id' => $id]);
            return (new ApiResource(true, 'Payment Details', $payment))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve payment', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Payment Not Found', null))->response()->setStatusCode(404);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $payment = Payment::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'invoice_id' => 'sometimes|exists:invoices,id',
                'tenant_id' => 'sometimes|exists:tenants,id',
                'payment_method' => 'sometimes|string',
                'amount' => 'sometimes|numeric|min:0',
                'payment_gateway_id' => 'nullable|string',
                'payment_gateway_reference' => 'nullable|string',
                'payment_status' => 'sometimes|in:pending,completed,failed',
                'paid_at' => 'nullable|date',
                'verification_method' => 'nullable|string',
                'verified_by' => 'nullable|exists:users,id',
                'verified_at' => 'nullable|date',
                'receipt_url' => 'nullable|url',
                'notes' => 'sometimes|string'
            ]);

            if ($validator->fails()) {
                Log::warning('Payment update validation failed', [
                    'errors' => $validator->errors(),
                    'id' => $id,
                    'input' => $request->all(),
                ]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $payment->update($validator->validated());
            Log::info('Payment updated successfully', ['id' => $id]);
            return (new ApiResource(true, 'Payment Updated Successfully', $payment))->response();
        } catch (\Exception $e) {
            Log::error('Payment update failed', ['id' => $id, 'error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Payment Update Failed', null))->response()->setStatusCode(500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $payment = Payment::findOrFail($id);
            $payment->delete();
            Log::info('Payment deleted successfully', ['id' => $id]);
            return (new ApiResource(true, 'Payment Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Payment deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Payment Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
