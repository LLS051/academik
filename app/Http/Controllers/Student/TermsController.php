<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\AcceptTermsRequest;
use App\Http\Requests\Student\UpdateConsentsRequest;
use App\Models\TermsAcceptance;
use App\Support\Terms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TermsController extends Controller
{
    /**
     * Show the terms the student accepted and their optional authorizations.
     */
    public function show(Request $request): Response
    {
        $acceptance = $this->currentAcceptance($request);

        return Inertia::render('student/Terms', [
            'html' => Terms::html(),
            'acceptedAt' => $acceptance->created_at->toIso8601String(),
            'consents' => [
                'sharesDataWithProviders' => $acceptance->shares_data_with_providers,
                'allowsImageUse' => $acceptance->allows_image_use,
                'wantsPromotions' => $acceptance->wants_promotions,
            ],
        ]);
    }

    /**
     * Record that the student accepts the current terms.
     */
    public function store(AcceptTermsRequest $request): RedirectResponse
    {
        $request->user()->termsAcceptances()->updateOrCreate(['version' => Terms::VERSION], $request->consents());

        Inertia::flash('toast', ['type' => 'success', 'message' => '¡Listo! Ya podés usar tu portal.']);

        return to_route('student.dashboard');
    }

    /**
     * Change the optional authorizations.
     */
    public function update(UpdateConsentsRequest $request): RedirectResponse
    {
        $this->currentAcceptance($request)->update($request->consents());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se guardaron tus autorizaciones.']);

        return to_route('student.terms.show');
    }

    private function currentAcceptance(Request $request): TermsAcceptance
    {
        return $request->user()->termsAcceptances()->where('version', Terms::VERSION)->firstOrFail();
    }
}
