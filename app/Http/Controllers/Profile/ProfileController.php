<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Http\Request;
class ProfileController extends Controller
{
 
    public function show(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load([
                'profile',
                'skills'
            ])
        ]);
    }

  
    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();

        //  تحديث بيانات user الأساسية (إذا عندك fields مثل name)
        $user->update(
            collect($request->validated())
                ->only(['name', 'email'])
                ->toArray()
        );

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            collect($request->validated())
                ->only(['bio', 'hourly_rate', 'phone', 'availability', 'portfolio_links'])
                ->toArray()
        );

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->load(['profile', 'skills'])
        ]);
    }
}