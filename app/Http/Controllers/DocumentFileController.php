<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class DocumentFileController extends Controller
{
    /**
     * Serve the private file of a document to the people allowed to see it.
     */
    public function __invoke(Request $request, Document $document): BinaryFileResponse
    {
        Gate::authorize('view', $document);

        $disk = Storage::disk(Document::DISK);

        abort_if($document->file_path === null || $disk->missing($document->file_path), 404);

        $fileName = Str::slug($document->name).'.'.pathinfo($document->file_path, PATHINFO_EXTENSION);
        $opensInBrowser = $document->file_type->opensInBrowser() && ! $request->boolean('download');

        return response()
            ->file($disk->path($document->file_path), [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ])
            ->setContentDisposition(
                $opensInBrowser ? ResponseHeaderBag::DISPOSITION_INLINE : ResponseHeaderBag::DISPOSITION_ATTACHMENT,
                $fileName,
            );
    }
}
