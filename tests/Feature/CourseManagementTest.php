<?php

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use App\Models\Course;
use App\Models\Document;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake(Document::DISK);
    $this->course = Course::factory()->create();
    $this->admin = User::factory()->admin()->create();
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function documentPayload(Course $course, array $overrides = []): array
{
    return [
        'name' => 'Guía de tazas',
        'course' => $course->slug,
        'category' => 'Guía',
        'status' => 'published',
        'file' => UploadedFile::fake()->create('guia.pdf', 200, 'application/pdf'),
        ...$overrides,
    ];
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function coursePayload(array $overrides = []): array
{
    return [
        'name' => 'Fotografía de producto',
        'certificateName' => '',
        'description' => 'Fotos que venden con el celular.',
        'category' => 'Marketing',
        'status' => 'published',
        'instructor' => 'Ana Núñez',
        'durationHours' => '12',
        'cover' => null,
        'removeCover' => '0',
        ...$overrides,
    ];
}

test('an admin creates a course with its photo', function () {
    Storage::fake('public');

    $this->actingAs($this->admin)
        ->post(route('admin.courses.store'), coursePayload(['cover' => UploadedFile::fake()->image('foto.jpg', 1600, 670)]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.courses.show', 'fotografia-de-producto'));

    $course = Course::query()->where('slug', 'fotografia-de-producto')->sole();

    expect($course->status)->toBe(PublicationStatus::Published)
        ->and($course->duration_hours)->toBe(12)
        ->and($course->nameOnCertificate())->toBe('Fotografía de producto')
        ->and($course->coverImage())->toBe('/storage/'.$course->cover_path);
    Storage::disk('public')->assertExists($course->cover_path);
});

test('courses with a similar name get different addresses', function () {
    Course::factory()->create(['name' => 'Otro', 'slug' => 'fotografia-de-producto']);

    $this->actingAs($this->admin)->post(route('admin.courses.store'), coursePayload());

    expect(Course::query()->where('name', 'Fotografía de producto')->sole()->slug)->toBe('fotografia-de-producto-2');
});

test('editing a course keeps its address, students and documents', function () {
    $student = User::factory()->hasAttached($this->course, ['progress' => 40])->create();
    Document::factory()->for($this->course)->create();
    $slug = $this->course->slug;

    $this->actingAs($this->admin)
        ->put(route('admin.courses.update', $this->course), coursePayload(['certificateName' => 'Taller de fotografía']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.courses.show', $slug));

    $this->course->refresh();

    expect($this->course->name)->toBe('Fotografía de producto')
        ->and($this->course->slug)->toBe($slug)
        ->and($this->course->nameOnCertificate())->toBe('Taller de fotografía')
        ->and($this->course->documents()->count())->toBe(1)
        ->and($student->courses()->sole()->getRelation('pivot')->progress)->toBe(40);
});

test('replacing or removing the photo deletes the previous file', function () {
    Storage::fake('public');
    $this->actingAs($this->admin);
    $save = function (array $overrides): ?string {
        $this->put(route('admin.courses.update', $this->course), coursePayload($overrides))->assertSessionHasNoErrors();

        return $this->course->refresh()->cover_path;
    };

    $first = $save(['cover' => UploadedFile::fake()->image('a.png')]);
    expect($save([]))->toBe($first);

    $second = $save(['cover' => UploadedFile::fake()->image('b.png')]);
    Storage::disk('public')->assertMissing($first)->assertExists($second);

    expect($save(['removeCover' => '1']))->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('invalid course data is rejected', function (string $field, mixed $value) {
    Course::factory()->create(['name' => 'Curso existente']);

    $this->actingAs($this->admin)
        ->post(route('admin.courses.store'), coursePayload([$field => value($value)]))
        ->assertSessionHasErrors($field);
})->with([
    'missing name' => ['name', ' '],
    'repeated name' => ['name', 'Curso existente'],
    'short description' => ['description', 'Corta'],
    'no hours' => ['durationHours', '0'],
    'unknown status' => ['status', 'oculto'],
    'cover that is not a photo' => ['cover', fn () => UploadedFile::fake()->create('virus.php', 10, 'text/x-php')],
]);

test('a course back to draft disappears from the student portal', function () {
    $student = User::factory()->hasAttached($this->course)->create();
    $this->actingAs($this->admin)->put(route('admin.courses.update', $this->course), coursePayload(['status' => 'draft']));

    $this->actingAs($student)->get(route('student.courses.show', $this->course))->assertNotFound();
});

test('a student cannot create or edit courses', function () {
    $this->actingAs(User::factory()->create());
    $name = $this->course->name;

    $this->post(route('admin.courses.store'), coursePayload());
    $this->put(route('admin.courses.update', $this->course), coursePayload());

    expect(Course::query()->pluck('name')->all())->toBe([$name]);
});

test('an admin uploads a document to the private folder of the course', function () {
    $this->actingAs($this->admin)->post(route('admin.documents.store'), documentPayload($this->course))
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $document = $this->course->documents()->sole();

    expect($document->file_type)->toBe(DocumentType::Pdf)
        ->and($document->status)->toBe(PublicationStatus::Published)
        ->and($document->file_path)->toStartWith("documents/{$this->course->id}/");
    Storage::disk(Document::DISK)->assertExists($document->file_path);
});

test('invalid uploads are rejected', function (string $field, mixed $value) {
    $this->actingAs($this->admin)
        ->post(route('admin.documents.store'), documentPayload($this->course, [$field => value($value)]))
        ->assertSessionHasErrors($field);

    expect(Document::query()->count())->toBe(0);
})->with([
    'missing file' => ['file', null],
    'web page' => ['file', fn () => UploadedFile::fake()->create('pagina.html', 10, 'text/html')],
    'disguised web page' => ['file', fn () => UploadedFile::fake()->create('pagina.pdf', 10, 'text/html')],
    'too large' => ['file', fn () => UploadedFile::fake()->create('guia.pdf', 60 * 1024, 'application/pdf')],
    'unknown course' => ['course', 'curso-inexistente'],
    'unknown category' => ['category', 'Otra'],
    'short name' => ['name', 'ab'],
]);

test('an admin archives a document', function () {
    $document = Document::factory()->for($this->course)->create();

    $this->actingAs($this->admin)->patch(route('admin.documents.update', $document), ['status' => 'archived'])->assertRedirect();

    expect($document->refresh()->status)->toBe(PublicationStatus::Archived);
});

test('an admin edits a document and keeps its file', function () {
    $document = Document::factory()->for($this->course)->withFile()->create();
    $otherCourse = Course::factory()->create();

    $this->actingAs($this->admin)->patch(route('admin.documents.update', $document), [
        'name' => 'Guía corregida',
        'course' => $otherCourse->slug,
        'category' => 'Manual',
        'status' => 'draft',
    ])->assertSessionHasNoErrors();

    expect($document->fresh()->only(['name', 'course_id', 'category', 'status', 'file_path']))->toBe([
        'name' => 'Guía corregida',
        'course_id' => $otherCourse->id,
        'category' => 'Manual',
        'status' => PublicationStatus::Draft,
        'file_path' => $document->file_path,
    ]);
    Storage::disk(Document::DISK)->assertExists($document->file_path);
});

test('replacing the file of a document deletes the previous one', function () {
    $document = Document::factory()->for($this->course)->withFile()->create(['is_sample' => true]);

    $this->actingAs($this->admin)
        ->patch(route('admin.documents.update', $document), ['file' => UploadedFile::fake()->image('corte.png')])
        ->assertSessionHasNoErrors();

    $updated = $document->fresh();
    expect($updated->file_type)->toBe(DocumentType::Image)->and($updated->is_sample)->toBeFalse();
    Storage::disk(Document::DISK)->assertExists($updated->file_path)->assertMissing($document->file_path);
});

test('a rejected replacement keeps the current file', function () {
    $document = Document::factory()->for($this->course)->withFile()->create();

    $this->actingAs($this->admin)
        ->patch(route('admin.documents.update', $document), ['file' => UploadedFile::fake()->create('virus.exe', 10)])
        ->assertSessionHasErrors('file');

    expect($document->fresh()->file_path)->toBe($document->file_path);
    Storage::disk(Document::DISK)->assertExists($document->file_path);
});

test('an admin deletes a document and its file', function () {
    $document = Document::factory()->for($this->course)->withFile()->create();

    $this->actingAs($this->admin)->delete(route('admin.documents.destroy', $document))->assertRedirect();

    $this->assertModelMissing($document);
    Storage::disk(Document::DISK)->assertMissing($document->file_path);
});

test('an admin adds and removes a student', function () {
    $student = User::factory()->create();

    $this->actingAs($this->admin)->get(route('admin.courses.show', $this->course))
        ->assertInertia(fn (Assert $page) => $page->has('students', 0)->where('availableStudents.0.id', $student->id));

    $this->post(route('admin.courses.students.store', $this->course), ['student' => $student->id])->assertRedirect();
    expect($this->course->students()->pluck('users.id')->all())->toBe([$student->id]);

    $this->delete(route('admin.courses.students.destroy', [$this->course, $student]))->assertRedirect();
    expect($this->course->students()->count())->toBe(0);
});

test('adding a student twice keeps their progress', function () {
    $student = User::factory()->hasAttached($this->course, ['progress' => 40])->create();

    $this->actingAs($this->admin)->post(route('admin.courses.students.store', $this->course), ['student' => $student->id]);

    expect($student->courses()->sole()->getRelation('pivot')->progress)->toBe(40);
});

test('staff accounts cannot be enrolled', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.courses.students.store', $this->course), ['student' => $this->admin->id])
        ->assertSessionHasErrors('student');
});

test('students cannot manage documents or enrollments', function () {
    $student = User::factory()->create();
    $document = Document::factory()->for($this->course)->create();
    $this->actingAs($student);

    $this->post(route('admin.documents.store'), documentPayload($this->course));
    $this->patch(route('admin.documents.update', $document), ['status' => 'archived']);
    $this->delete(route('admin.documents.destroy', $document));
    $this->post(route('admin.courses.students.store', $this->course), ['student' => $student->id]);

    expect(Document::query()->count())->toBe(1)
        ->and($document->refresh()->status)->toBe(PublicationStatus::Published)
        ->and($student->courses()->count())->toBe(0);
});

test('seeding again does not undo changes made by an admin', function () {
    $this->seed(CourseSeeder::class);
    $course = Course::query()->where('slug', 'cameo-y-cricut')->sole();
    $course->update(['name' => 'Corte con Cricut']);
    $documentsCount = Document::query()->count();

    $this->seed(CourseSeeder::class);

    expect($course->refresh()->name)->toBe('Corte con Cricut')
        ->and(Document::query()->count())->toBe($documentsCount);
});
