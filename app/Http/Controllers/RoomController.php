<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class RoomController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $rooms = Room::all();
            Log::info('Rooms retrieved successfully');
            return (new ApiResource(true, 'List of Rooms', $rooms))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve rooms', ['error' => $e->getMessage()]);
            return (new ApiResource(false, 'Failed to retrieve rooms', null))->response()->setStatusCode(500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'property_id' => 'required|exists:properties,id',
                'room_number' => 'required|string|max:50',
                'floor_number' => 'required|integer|min:0',
                'room_type' => 'required|string|max:100',
                'capacity' => 'required|integer|min:1',
                'size_sqm' => 'required|numeric|min:0',
                'monthly_rent' => 'required|numeric|min:0',
                'deposit_amount' => 'required|numeric|min:0',
                'facilities' => 'nullable|array',
                'occupancy_status' => 'nullable|in:vacant,occupied,maintenance',
                'last_occupied_date' => 'nullable|date'
            ]);

            if ($validator->fails()) {
                Log::warning('Room creation validation failed', ['errors' => $validator->errors(), 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $roomData = $validator->validated();
            $roomData['id'] = Str::uuid7();

            $room = Room::create($roomData);
            Log::info('Room created successfully', ['id' => $room->id]);
            return (new ApiResource(true, 'Room Created Successfully', $room))->response();
        } catch (\Exception $e) {
            Log::error('Room creation failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Room Creation Failed', null))->response()->setStatusCode(500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $room = Room::findOrFail($id);
            Log::info('Room retrieved successfully', ['id' => $id]);
            return (new ApiResource(true, 'Room Details', $room))->response();
        } catch (\Exception $e) {
            Log::error('Failed to retrieve room', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Room Not Found', null))->response()->setStatusCode(404);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $room = Room::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'property_id' => 'sometimes|exists:properties,id',
                'room_number' => 'sometimes|string|max:50',
                'floor_number' => 'sometimes|integer|min:0',
                'room_type' => 'sometimes|string|max:100',
                'capacity' => 'sometimes|integer|min:1',
                'size_sqm' => 'sometimes|numeric|min:0',
                'monthly_rent' => 'sometimes|numeric|min:0',
                'deposit_amount' => 'sometimes|numeric|min:0',
                'facilities' => 'nullable|array',
                'occupancy_status' => 'sometimes|in:vacant,occupied,maintenance',
                'last_occupied_date' => 'nullable|date'
            ]);

            if ($validator->fails()) {
                Log::warning('Room update validation failed', ['errors' => $validator->errors(), 'id' => $id, 'input' => $request->all()]);
                return (new ApiResource(false, 'Validation Error', $validator->errors()))->response()->setStatusCode(422);
            }

            $room->update($validator->validated());
            Log::info('Room updated successfully', ['id' => $id]);
            return (new ApiResource(true, 'Room Updated Successfully', $room))->response();
        } catch (\Exception $e) {
            Log::error('Room update failed', ['id' => $id, 'error' => $e->getMessage(), 'input' => $request->all()]);
            return (new ApiResource(false, 'Room Update Failed', null))->response()->setStatusCode(500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $room = Room::findOrFail($id);
            $room->delete();
            Log::info('Room deleted successfully', ['id' => $id]);
            return (new ApiResource(true, 'Room Deleted Successfully', null))->response();
        } catch (\Exception $e) {
            Log::error('Room deletion failed', ['id' => $id, 'error' => $e->getMessage()]);
            return (new ApiResource(false, 'Room Deletion Failed', null))->response()->setStatusCode(500);
        }
    }
}
