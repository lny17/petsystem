<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = $this->currentUser();
        $userId = $user->getKey();

        if ($user->isAdmin() || $user->isStaff()) {
            $pets = Pet::with('user')->latest()->paginate(12);
        } else {
            $pets = Pet::where('user_id', $userId)->latest()->paginate(12);
        }

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $user = $this->currentUser();
        $userId = $user->getKey();

        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'type'               => 'required|in:dog,cat,bird,other',
            'breed'              => 'required|string|max:255',
            'age'                => 'required|integer|min:0|max:99',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'medical_conditions' => 'nullable|string|max:2000',
        ]);

        $data            = $validated;
        $data['user_id'] = $userId;

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/pets'))) {
                mkdir(public_path('images/pets'), 0755, true);
            }

            $image->move(public_path('images/pets'), $imageName);
            $data['image'] = 'images/pets/' . $imageName;
        }

        Pet::create($data);

        return redirect()
            ->route('pets.index')
            ->with('success', 'Pet profile created successfully!');
    }

    public function show(Pet $pet)
    {
        $this->authorizeAccess($pet);

        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        $this->authorizeAccess($pet);

        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        $this->authorizeAccess($pet);

        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'type'               => 'required|in:dog,cat,bird,other',
            'breed'              => 'required|string|max:255',
            'age'                => 'required|integer|min:0|max:99',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'medical_conditions' => 'nullable|string|max:2000',
        ]);

        $data = $validated;

        if ($request->hasFile('image')) {
            // Delete old image
            $petImage = $pet->getAttribute('image');

            if (is_string($petImage) && $petImage !== '' && file_exists(public_path($petImage))) {
                @unlink(public_path($petImage));
            }

            $image     = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/pets'))) {
                mkdir(public_path('images/pets'), 0755, true);
            }

            $image->move(public_path('images/pets'), $imageName);
            $data['image'] = 'images/pets/' . $imageName;
        }

        $pet->update($data);

        return redirect()
            ->route('pets.show', $pet)
            ->with('success', 'Pet profile updated successfully!');
    }

    public function destroy(Pet $pet)
    {
        $this->authorizeAccess($pet);
        $pet->delete(); // PetObserver handles image deletion

        return redirect()
            ->route('pets.index')
            ->with('success', 'Pet profile deleted successfully.');
    }

    protected function authorizeAccess(Pet $pet): void
    {
        $user = $this->currentUser();
        $userId = $user->getKey();
        $petUserId = (int) $pet->getAttribute('user_id');

        if (
            !$user->isAdmin() &&
            !$user->isStaff() &&
            $petUserId !== $userId
        ) {
            abort(403, 'You do not have access to this pet profile.');
        }
    }
}
