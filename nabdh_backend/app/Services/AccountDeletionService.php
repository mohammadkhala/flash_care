<?php

namespace App\Services;

use App\Models\PatientDocument;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Permanently deletes a user account and its data.
 * Used by the in-app "delete account" (API) and the public /delete-account web page
 * (required by Google Play), so both behave the same.
 */
class AccountDeletionService
{
    public function delete(User $user): void
    {
        DB::transaction(function () use ($user) {
            if ($user->isTherapist()) {
                $therapist = $user->therapist;
                if ($therapist) {
                    $therapist->educations()->delete();
                    $therapist->certifications()->delete();
                    $therapist->languages()->delete();
                    $therapist->documents->each->deleteFile();
                    $therapist->documents()->delete();
                    $therapist->schedules()->delete();
                    $therapist->unavailabilities()->delete();
                    $therapist->clinics()->delete();
                    $therapist->reels()->delete();
                    $therapist->delete();
                }
            } elseif ($patient = $user->patient) {
                // Rows cascade with the patient; the uploaded files do not.
                PatientDocument::where('patient_id', $patient->id)->get()
                    ->each(function (PatientDocument $doc) {
                        if ($doc->file_url) {
                            $path = str_replace(Storage::disk('public')->url(''), '', $doc->file_url);
                            Storage::disk('public')->delete($path);
                        }
                    });
                $patient->delete();
            }

            $user->tokens()->delete();
            $user->delete();
        });
    }
}
