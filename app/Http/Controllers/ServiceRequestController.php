<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ServiceRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate the request
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Store the service request
            $service = Service::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message,
                'status' => 'pending'
            ]);

            // Optional: Send email notification
            // Mail::to('admin@yourdomain.com')->send(new NewServiceRequest($service));

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال طلب الخدمة بنجاح! سنتواصل معك قريباً.',
                'data' => $service
            ], 200);

        } catch (\Exception $e) {
            Log::error('Service request error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.'
            ], 500);
        }
    }
}
