<?php

namespace App\Observers;

use App\Models\Pet;

class PetObserver
{
    /**
     * Delete the pet's image file from disk when the pet is deleted.
     */
    public function deleting(Pet $pet): void
    {
        if ($pet->image) {
            $path = public_path($pet->image);

            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }
}
