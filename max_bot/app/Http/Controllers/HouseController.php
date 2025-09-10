<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

use App\Models\House;
use App\Data\StatesData;
use App\Services\ImgBBUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HouseController extends Controller
{
    protected $imageUploadService;

    public function __construct(ImgBBUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agent = Auth::guard('agent')->user();
        $houses =     $houses = House::where('agent_user_id', $agent->id)->latest()->get();

        
        return view('agent.houses.index', compact('houses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $states = StatesData::getAllStates();
        return view('agent.houses.create', compact('states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'property_type' => 'required|string',
            'agent_fee' => 'required|numeric',
            'caution_fee' => 'required|numeric',
            'rent' => 'required|numeric',
            'agreement_fee' => 'required|numeric',
            'upfront' => 'required|string',
            'description' => 'required|string',
            'images' => 'required|array|min:3',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            'state' => 'required|string',
            'lga' => 'required|string',
            'area' => 'required|string',
            'contact' => 'required|string',
        ]);

        // Upload images to ImgBB
        $imageUploadResult = $this->imageUploadService->uploadMultipleImages($request->file('images'));

        // Check if we have enough successful uploads
        if ($imageUploadResult['success_count'] < 3) {
            $errorMessage = "Failed to upload required images. ";
            $errorMessage .= "Uploaded: {$imageUploadResult['success_count']}, ";
            $errorMessage .= "Failed: {$imageUploadResult['error_count']}";
            
            if (!empty($imageUploadResult['errors'])) {
                $errorMessage .= " Errors: " . implode(', ', array_column($imageUploadResult['errors'], 'error'));
            }

            return back()->withInput()->withErrors(['images' => $errorMessage]);
        }

        $total = $request->agent_fee + $request->caution_fee + $request->rent + $request->agreement_fee;

        $priceData = [
            'agent fee' => number_format($request->agent_fee),
            'cution fee' => number_format($request->caution_fee),
            'rent' => number_format($request->rent),
            'agreement fee' => number_format($request->agreement_fee),
            'upfront' => $request->upfront,
            'total ' => number_format($total),
        ];

        // Extract just the URLs for storage (keeping it simple for Telegram bot)
        $imageUrls = array_column($imageUploadResult['uploaded'], 'url');

        try {
            House::create([
                'agent_id' => 'ooo',
                'property_type' => $request->property_type,
                'price' => $priceData,
                'description' => $request->description,
                'images' => $imageUrls, // Store ImgBB URLs directly
                'state' => $request->state,
                'lga' => $request->lga,
                'area' => $request->area,
                'available' => false,
                'contact' => $request->contact,
                'approved' => false,
                'agent_user_id' => Auth::guard('agent')->id(),
            ]);

            Log::info('House created successfully with ImgBB images', [
                'images_uploaded' => $imageUploadResult['success_count'],
                'agent_id' => Auth::guard('agent')->id()
            ]);

            return redirect()->route('agent.dashboard')->with('success', 'House posted successfully! Images uploaded to cloud storage. Waiting for approval.');

        } catch (\Exception $e) {
            Log::error('Failed to create house after image upload', [
                'error' => $e->getMessage(),
                'agent_id' => Auth::guard('agent')->id()
            ]);

            return back()->withInput()->withErrors(['general' => 'Failed to save house details. Please try again.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(House $house)
    {
        // Check if the house belongs to the current agent
        if ($house->agent_user_id !== Auth::guard('agent')->id()) {
            abort(403);
        }

        return view('agent.houses.show', compact('house'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(House $house)
    {
        // Check if the house belongs to the current agent
        if ($house->agent_user_id !== Auth::guard('agent')->id()) {
            abort(403);
        }

        $states = StatesData::getAllStates();
        return view('agent.houses.edit', compact('house', 'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, House $house)
    {
        // Check if the house belongs to the current agent
        if ($house->agent_user_id !== Auth::guard('agent')->id()) {
            abort(403);
        }

        $request->validate([
            'property_type' => 'required|string',
            'agent_fee' => 'required|numeric',
            'caution_fee' => 'required|numeric',
            'rent' => 'required|numeric',
            'agreement_fee' => 'required|numeric',
            'upfront' => 'required|string',
            'description' => 'required|string',
            'images' => 'nullable|array|min:3',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            'state' => 'required|string',
            'lga' => 'required|string',
            'area' => 'required|string',
            'contact' => 'required|string',
        ]);

        $total = $request->agent_fee + $request->caution_fee + $request->rent + $request->agreement_fee;

        $priceData = [
            'agent fee' => number_format($request->agent_fee),
            'cution fee' => number_format($request->caution_fee),
            'rent' => number_format($request->rent),
            'agreement fee' => number_format($request->agreement_fee),
            'upfront' => $request->upfront,
            'total ' => number_format($total),
        ];

        // Handle image uploads
        $imageUrls = $house->images; // Keep existing images by default

        if ($request->hasFile('images')) {
            // Upload new images to ImgBB
            $imageUploadResult = $this->imageUploadService->uploadMultipleImages($request->file('images'));

            // Check if we have enough successful uploads
            if ($imageUploadResult['success_count'] < 3) {
                $errorMessage = "Failed to upload required images. ";
                $errorMessage .= "Uploaded: {$imageUploadResult['success_count']}, ";
                $errorMessage .= "Failed: {$imageUploadResult['error_count']}";
                
                return back()->withInput()->withErrors(['images' => $errorMessage]);
            }

            // Note: We can't delete old ImgBB images without delete URLs
            // In a real app, you'd want to store delete URLs too
            
            // Use new images
            $imageUrls = array_column($imageUploadResult['uploaded'], 'url');

            Log::info('House images updated', [
                'house_id' => $house->id,
                'new_images_count' => count($imageUrls)
            ]);
        }

        try {
            $house->update([
                'agent_id' => 'ooo',
                'property_type' => $request->property_type,
                'price' => $priceData,
                'description' => $request->description,
                'images' => $imageUrls,
                'state' => $request->state,
                'lga' => $request->lga,
                'area' => $request->area,
                'contact' => $request->contact,
                'approved' => false, // Reset approval status when edited
            ]);

            return redirect()->route('agent.dashboard')->with('success', 'House updated successfully! Waiting for re-approval.');

        } catch (\Exception $e) {
            Log::error('Failed to update house', [
                'house_id' => $house->id,
                'error' => $e->getMessage()
            ]);

            return back()->withInput()->withErrors(['general' => 'Failed to update house. Please try again.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(House $house)
    {
        // Check if the house belongs to the current agent
        if ($house->agent_user_id !== Auth::guard('agent')->id()) {
            abort(403);
        }

        // Note: ImgBB images can't be deleted via API without delete URLs
        // In a production app, you'd want to store delete URLs and use them here
        
        $house->delete();

        Log::info('House deleted', ['house_id' => $house->id]);

        return redirect()->route('agent.dashboard')->with('success', 'House deleted successfully!');
    }

    /**
     * Get LGAs for a state (AJAX)
     */
    public function getLgas($state)
    {
        $lgas = StatesData::getLgasByState($state);
        return response()->json($lgas);
    }


    /**
 * Toggle house availability.
 */
public function toggleAvailability(House $house)
{
    // Check if the house belongs to the current agent
    if ($house->agent_user_id !== Auth::guard('agent')->id()) {
        abort(403);
    }

    // Only allow toggling if house is approved
    if (!$house->approved) {
        return back()->with('error', 'Cannot change availability of unapproved house.');
    }

    $house->update([
        'available' => !$house->available
    ]);

    $status = $house->available ? 'available' : 'unavailable';
    return back()->with('success', "House marked as {$status} successfully!");
}


    /**
     * Get areas for a state and LGA (AJAX)
     */
    public function getAreas($state, $lga)
    {
        $areas = StatesData::getAreasByLga($state, $lga);
        return response()->json($areas);
    }
}