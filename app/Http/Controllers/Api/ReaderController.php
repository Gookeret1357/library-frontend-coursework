<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReaderResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;

final class ReaderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ReaderResource::collection(User::where('role', 'reader')->get());
    }

    public function store(Request $request): ReaderResource
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => \App\Enums\UserRole::Reader,
        ]);

        return new ReaderResource($user);
    }

    public function show(User $reader): ReaderResource
    {
        return new ReaderResource($reader);
    }

    public function update(Request $request, User $reader): ReaderResource
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $reader->id,
        ]);

        $reader->update($validated);
        return new ReaderResource($reader);
    }

    public function destroy(User $reader): JsonResponse
    {
        $reader->delete();
        return response()->json(null, 204);
    }
}
