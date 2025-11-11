<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\DashboardImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $activities = Activity::orderBy('created_at', 'desc')->take(20)->get();
        $dashboardImages = DashboardImage::all()->keyBy('position');
        return view('home.dashboard.index', compact('activities', 'dashboardImages'));
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'position' => 'required|integer|between:1,3',
        ]);

        $image = $request->file('image');
        $path = $image->store('dashboard_images', 'public');

        // Delete existing image for this position if exists
        $existingImage = DashboardImage::where('position', $request->position)->first();
        if ($existingImage) {
            Storage::disk('public')->delete($existingImage->image_path);
            $existingImage->update(['image_path' => $path]);
        } else {
            DashboardImage::create([
                'image_path' => $path,
                'position' => $request->position,
            ]);
        }

        return response()->json(['success' => true, 'path' => $path, 'sweetalert' => 'success']);
    }
}
