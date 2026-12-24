<?php

namespace App\Http\Controllers\Student;

use App\Enums\CertificateStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\UpdatePhoneRequest;
use App\Models\Certificate;
use App\Support\NationalId;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Show the student's profile.
     */
    public function show(Request $request): Response
    {
        return Inertia::render('student/Profile', [
            'profile' => [
                ...$request->user()->only(['name', 'email', 'phone']),
                'nationalId' => NationalId::format($request->user()->national_id),
                'registeredAt' => $request->user()->created_at?->setTimezone(Certificate::TIME_ZONE)->toDateString(),
            ],
            'coursesCount' => $request->user()->availableCourses()->count(),
            'certificatesCount' => $request->user()->certificates()->where('status', CertificateStatus::Issued)->count(),
        ]);
    }

    /**
     * Update the student's phone. The academy manages the rest of the data.
     */
    public function update(UpdatePhoneRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se actualizó tu teléfono.']);

        return to_route('student.profile');
    }
}
