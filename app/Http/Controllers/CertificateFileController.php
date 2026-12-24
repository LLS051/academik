<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Support\CertificateRenderer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CertificateFileController extends Controller
{
    /**
     * Serve a certificate as a PDF, or as an image to show it on screen.
     */
    public function __invoke(Request $request, Certificate $certificate, CertificateRenderer $renderer): Response
    {
        Gate::authorize('view', $certificate);

        $details = [$certificate->course->slug, $certificate->student_name, $certificate->course_name, $certificate->issued_at, $certificate->student->is_demo];
        $headers = ['Cache-Control' => 'private, no-store'];

        if ($request->boolean('image')) {
            return response($renderer->image(...$details), 200, [...$headers, 'Content-Type' => 'image/jpeg']);
        }

        $fileName = Str::slug("certificado {$certificate->student_name} {$certificate->course_name}").'.pdf';

        return response($renderer->pdf(...$details), 200, [
            ...$headers,
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
