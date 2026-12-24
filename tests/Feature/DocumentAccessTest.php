<?php

use App\Enums\PublicationStatus;
use App\Models\Course;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake(Document::DISK);
    $this->course = Course::factory()->create();
    $this->student = User::factory()->hasAttached($this->course)->create();
});

test('a student opens the file of a course they are enrolled in', function () {
    $document = Document::factory()->for($this->course)->withFile('%PDF-1.4 guía')->create(['name' => 'Guía de tazas']);

    $response = $this->actingAs($this->student)->get(route('documents.file', $document))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect($response->headers->get('Content-Disposition'))->toStartWith('inline')->toContain('guia-de-tazas.pdf')
        ->and($response->streamedContent())->toBe('%PDF-1.4 guía');

    $download = $this->get(route('documents.file', ['document' => $document, 'download' => 1]));

    expect($download->headers->get('Content-Disposition'))->toStartWith('attachment');
});

test('a student cannot open the file of a course they are not enrolled in', function () {
    $document = Document::factory()->withFile()->create();

    $this->actingAs($this->student)->get(route('documents.file', $document))->assertNotFound();
});

test('a student loses access to the files when removed from the course', function () {
    $document = Document::factory()->for($this->course)->withFile()->create();
    $this->course->students()->detach($this->student);

    $this->actingAs($this->student)->get(route('documents.file', $document))->assertNotFound();
});

test('a student cannot open unpublished documents of their course', function (PublicationStatus $status) {
    $document = Document::factory()->for($this->course)->withFile()->create(['status' => $status]);

    $this->actingAs($this->student)->get(route('documents.file', $document))->assertNotFound();
})->with([PublicationStatus::Draft, PublicationStatus::Archived]);

test('a student cannot open documents of an unpublished course', function () {
    $course = Course::factory()->draft()->hasAttached($this->student, relationship: 'students')->create();
    $document = Document::factory()->for($course)->withFile()->create();

    $this->actingAs($this->student)->get(route('documents.file', $document))->assertNotFound();
    $this->get(route('student.courses.show', $course))->assertNotFound();
});

test('guests are sent to the login screen instead of the file', function () {
    $document = Document::factory()->for($this->course)->withFile()->create();

    $this->get(route('documents.file', $document))->assertRedirect(route('login'));
});

test('staff open any document, even drafts', function (string $role) {
    $document = Document::factory()->withFile()->create(['status' => PublicationStatus::Draft]);

    $this->actingAs(User::factory()->{$role}()->create())->get(route('documents.file', $document))->assertOk();
})->with(['admin', 'superAdmin']);

test('a document without a file is not found', function () {
    $document = Document::factory()->for($this->course)->create();

    $this->actingAs($this->student)->get(route('documents.file', $document))->assertNotFound();
});

test('the library lists only published documents of the enrolled courses', function () {
    $visible = Document::factory()->for($this->course)->create();
    Document::factory()->for($this->course)->create(['status' => PublicationStatus::Draft]);
    Document::factory()->create();

    $this->actingAs($this->student)->get(route('student.documentation'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('documents', 1)
            ->where('documents.0.id', $visible->id)
            ->where('courses', [$this->course->slug => $this->course->name]),
        );
});

test('a student only reaches the courses they are enrolled in', function () {
    $otherCourse = Course::factory()->create();

    $this->actingAs($this->student)->get(route('student.courses.index'))
        ->assertInertia(fn (Assert $page) => $page->has('courses', 1)->where('courses.0.slug', $this->course->slug));
    $this->get(route('student.courses.show', $this->course))->assertOk();
    $this->get(route('student.courses.show', $otherCourse))->assertNotFound();
});

test('a student without courses sees an empty home', function () {
    $this->actingAs(User::factory()->create())->get(route('student.dashboard'))
        ->assertInertia(fn (Assert $page) => $page->has('courses', 0)->where('continueCourse', null)->where('certificatesCount', 0));
});
