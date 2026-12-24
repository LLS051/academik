<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\CertificateList;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CertificateController extends Controller
{
    /**
     * Show the student's certificates.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('student/Certificates', [
            'certificates' => CertificateList::forStudent($request->user()),
        ]);
    }
}
