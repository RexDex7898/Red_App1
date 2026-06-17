<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::with('image')
            ->orderBy('name')
            ->get()
            ->map(fn ($user) => $this->formatUser($user));

        return response()->json($users, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_url' => 'nullable|string|max:500',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make('contacto123'),
        ]);

        $imageUrl = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $imageUrl = url(Storage::url($path));
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->image_url;
        }

        if ($imageUrl) {
            $user->image()->create([
                'url' => $imageUrl,
            ]);
        }

        return response()->json($this->formatUser($user->load('image')), 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json($this->formatUser($user->load('image')), 200);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_url' => 'nullable|string|max:500',
        ]);

        $user->update([
            'name' => $validated['name'] ?? $user->name,
            'email' => array_key_exists('email', $validated) ? $validated['email'] : $user->email,
            'phone' => array_key_exists('phone', $validated) ? $validated['phone'] : $user->phone,
        ]);

        $imageUrl = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $imageUrl = url(Storage::url($path));
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->image_url;
        }

        if ($imageUrl) {
            $user->image()->updateOrCreate(
                ['imageable_id' => $user->id, 'imageable_type' => User::class],
                ['url' => $imageUrl]
            );
        }

        return response()->json($this->formatUser($user->load('image')), 200);
    }

    public function destroy(User $user): JsonResponse
    {
        $user->image()->delete();
        $user->delete();

        return response()->json(null, 204);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email ?? '',
            'phone' => $user->phone ?? '',
            'foto' => $user->image?->url,
            'image_url' => $user->image?->url,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];
    }
}