<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CertificateStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCertificateRequest;
use App\Models\Certificate;
use App\Models\Course;
use App\Support\CertificateList;
use App\Support\CertificateRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class CertificateController extends Controller
{
    /**
     * Show the certificates and the students waiting for one.
     */
    public function index(): Response
    {
        return Inertia::render('admin/certificates/Index', [
            'certificates' => CertificateList::forStaff(),
            'courses' => Course::query()->orderBy('id')->pluck('name', 'slug'),
        ]);
    }

    /**
     * Show how the certificate of a student would look if issued today.
     */
    public function preview(StoreCertificateRequest $request, CertificateRenderer $renderer): HttpResponse
    {
        $course = $request->course();

        return response($renderer->image($course->slug, $request->student()->name, $course->nameOnCertificate(), Carbon::now(Certificate::TIME_ZONE)), 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * Authorize the certificate of a student with today's date.
     */
    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        $course = $request->course();
        $student = $request->student();
        $certificate = Certificate::query()->firstOrNew(['course_id' => $course->id, 'user_id' => $student->id]);

        if ($certificate->exists && $certificate->status === CertificateStatus::Issued) {
            Inertia::flash('toast', ['type' => 'info', 'message' => "El certificado de {$student->name} ya estaba autorizado."]);

            return to_route('admin.certificates.index');
        }

        $certificate->fill([
            'issued_by' => $request->user()->id,
            'student_name' => $student->name,
            'course_name' => $course->nameOnCertificate(),
            'status' => CertificateStatus::Issued,
            'issued_at' => Carbon::now(Certificate::TIME_ZONE)->toDateString(),
        ])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se autorizó el certificado de {$student->name}."]);

        return to_route('admin.certificates.index');
    }

    /**
     * Withdraw a certificate, so the student can no longer open it.
     */
    public function revoke(Certificate $certificate): RedirectResponse
    {
        $certificate->update(['status' => CertificateStatus::Revoked]);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se revocó el certificado de {$certificate->student_name}."]);

        return to_route('admin.certificates.index');
    }
}
