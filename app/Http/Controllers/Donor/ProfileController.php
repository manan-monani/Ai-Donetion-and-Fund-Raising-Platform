<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Donor\UpdateProfileRequest;
use App\Services\UserService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function edit(Request $request)
    {
        return Inertia::render('Donor/Pages/Profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $this->userService->update($request->user(), $request->validated());

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
