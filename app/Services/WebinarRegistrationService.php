<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WebinarRegistrationService
{
    /**
     * @param  array{name: string, email: string, phone: string, institution: string}  $data
     *
     * @throws ValidationException
     */
    public function register(Webinar $webinar, array $data): Registration
    {
        $email = Str::lower(trim($data['email']));

        try {
            return DB::transaction(function () use ($webinar, $data, $email) {
                $lockedWebinar = Webinar::query()
                    ->whereKey($webinar->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if (now()->greaterThan($lockedWebinar->registration_deadline)) {
                    throw ValidationException::withMessages([
                        'registration' => 'Pendaftaran ditolak karena batas waktu pendaftaran sudah lewat.',
                    ]);
                }

                $alreadyRegistered = $lockedWebinar->registrations()
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->exists();

                if ($alreadyRegistered) {
                    throw ValidationException::withMessages([
                        'email' => 'Email ini sudah terdaftar pada webinar ini.',
                    ]);
                }

                if ($lockedWebinar->registrations()->count() >= $lockedWebinar->quota) {
                    throw ValidationException::withMessages([
                        'registration' => 'Pendaftaran ditolak karena kuota webinar sudah penuh.',
                    ]);
                }

                return $lockedWebinar->registrations()->create([
                    'name' => $data['name'],
                    'email' => $email,
                    'phone' => $data['phone'],
                    'institution' => $data['institution'],
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada webinar ini.',
            ]);
        }
    }
}
