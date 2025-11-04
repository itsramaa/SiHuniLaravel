<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\ApiResource;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    // Get all invoices
    public function index(): JsonResponse
    {
        try {
            $invoices = Invoice::all();
            Log::info('Invoices retrieved successfully');
            return (new ApiResource(true, 'List of Invoices', $invoices))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve invoices', ['error' => $e->getMessage()]);
            return (new ApiResource(false, 'Failed to retrieve invoices', null))->response()->setStatusCode(500);
        }
    }

    // Create a new invoice
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'invoice_number' => 'required|unique:invoices,invoice_number',
                'tenant_id' => 'required|exists:tenants,id',
                'contract_id' => 'required|exists:contracts,id',
                'property_id' => 'required|exists:properties,id',
                'billing_period_start' => 'required|date',
                'billing_period_end' => 'required|date|after:billing_period_start',
                'issue_date' => 'required|date',
                'due_date' => 'required|date|after:issue_date',
                'rent_amount' => 'required|numeric|min:0',
                'utility_amount' => 'numeric|min:0',
                'other_charges' => 'numeric|min:0',
                'late_fee' => 'numeric|min:0',
                'discount_amount' => 'numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
                'paid_amount' => 'numeric|min:0',
                'status' => 'in:pending,paid,overdue',
                'payment_method' => 'string',
                'paid_at' => 'date|nullable',
                'notes' => 'string|nullable'
            ]);
            if ($validator->fails()) {
                Log::warning('Invoice creation validation failed', ['errors' => $validator->errors(), 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $invoice = Invoice::create($validator->validated());
            Log::info('Invoice created successfully', ['id' => $invoice->id]);
            return (new ApiResource(true, 'Invoice Created Successfully', $invoice))->response();
        } catch (\Exception $e) {
            Log::error('Invoice creation failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Invoice Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    // Get a specific invoice
    public function show($id): JsonResponse
    {
        try {
            $invoice = Invoice::findOrFail($id);
            Log::info('Invoice retrieved successfully', ['id' => $id]);
            return (new ApiResource(true, 'Invoice Details', $invoice))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve invoice', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Invoice Not Found', null))->response()->setStatusCode(404);
        }
    }

    // Update an existing invoice
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $invoice = Invoice::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'invoice_number' => 'sometimes|required|unique:invoices,invoice_number,' . $id,
                'tenant_id' => 'sometimes|required|exists:tenants,id',
                'contract_id' => 'sometimes|required|exists:contracts,id',
                'property_id' => 'sometimes|required|exists:properties,id',
                'billing_period_start' => 'sometimes|required|date',
                'billing_period_end' => 'sometimes|required|date|after:billing_period_start',
                'issue_date' => 'sometimes|required|date',
                'due_date' => 'sometimes|required|date|after:issue_date',
                'rent_amount' => 'sometimes|required|numeric|min:0',
                'utility_amount' => 'sometimes|numeric|min:0',
                'other_charges' => 'sometimes|numeric|min:0',
                'late_fee' => 'sometimes|numeric|min:0',
                'discount_amount' => 'sometimes|numeric|min:0',
                'total_amount' => 'sometimes|required|numeric|min:0',
                'paid_amount' => 'sometimes|numeric|min:0',
                'status' => 'sometimes|in:pending,paid,overdue',
                'payment_method' => 'sometimes|string',
                'paid_at' => 'sometimes|date|nullable',
                'notes' => 'sometimes|string|nullable'
            ]);
            if ($validator->fails()) {
                Log::warning('Invoice update validation failed', ['errors' => $validator->errors(), 'input' => $request->all(), 'id' => $id]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $invoice->update($validator->validated());
            Log::info('Invoice updated successfully', ['id' => $id]);
            return (new ApiResource(true, 'Invoice Updated Successfully', $invoice))->response();
        } catch (\Exception $e) {
            Log::error('Invoice update failed', ['id' => $id, 'error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Invoice Update Failed', null))->response()->setStatusCode(500);
        }
    }

    // Delete an invoice
    public function destroy($id): JsonResponse
    {
        try {
            $invoice = Invoice::findOrFail($id);
            $invoice->delete();
            Log::info('Invoice deleted successfully', ['id' => $id]);
            return (new ApiResource(true, 'Invoice Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Invoice deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Invoice Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
