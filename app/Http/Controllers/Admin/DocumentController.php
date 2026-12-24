<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDocumentRequest;
use App\Http\Requests\Admin\UpdateDocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Models\Course;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    /**
     * Show the document management table.
     */
    public function index(): Response
    {
        return Inertia::render('admin/documents/Index', [
            'documents' => DocumentResource::collection(Document::query()->with('course')->latest('updated_at')->latest('id')->get())->resolve(),
            'courses' => Course::query()->orderBy('id')->pluck('name', 'slug'),
            'categories' => Document::CATEGORIES,
        ]);
    }

    /**
     * Store a document in the private folder of its course.
     */
    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $course = Course::query()->where('slug', $request->validated('course'))->firstOrFail();

        $course->documents()->create([
            ...$request->safe()->only(['name', 'category', 'status']),
            ...$this->storeFile($request->file('file'), $course),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se subió \"{$request->validated('name')}\" a {$course->name}."]);

        return back();
    }

    /**
     * Update a document, replacing its file when a new one is sent.
     */
    public function update(UpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        $previousPath = $document->file_path;

        $document->fill($request->safe()->only(['name', 'category', 'status']));

        if ($request->has('course')) {
            $document->course()->associate(Course::query()->where('slug', $request->validated('course'))->firstOrFail());
        }

        if ($request->hasFile('file')) {
            $document->fill($this->storeFile($request->file('file'), $document->course));
            $document->is_sample = false;
        }

        $document->save();

        if ($previousPath !== null && $previousPath !== $document->file_path) {
            Storage::disk(Document::DISK)->delete($previousPath);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se actualizó \"{$document->name}\"."]);

        return back();
    }

    /**
     * Delete a document and its file.
     */
    public function destroy(Document $document): RedirectResponse
    {
        $document->delete();

        if ($document->file_path !== null) {
            Storage::disk(Document::DISK)->delete($document->file_path);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se eliminó \"{$document->name}\"."]);

        return back();
    }

    /**
     * Store a file in the private folder of the course.
     *
     * @return array{file_type: DocumentType, file_path: string, size_bytes: int}
     */
    private function storeFile(UploadedFile $file, Course $course): array
    {
        $path = $file->store("documents/{$course->id}", Document::DISK);

        abort_if($path === false, 500);

        return [
            'file_type' => DocumentType::fromExtension($file->extension()),
            'file_path' => $path,
            'size_bytes' => (int) $file->getSize(),
        ];
    }
}
