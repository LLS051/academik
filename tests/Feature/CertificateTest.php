<?php

use App\Enums\CertificateStatus;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->course = Course::factory()->create(['name' => 'Cameo y Cricut']);
    $this->student = User::factory()->hasAttached($this->course, ['progress' => 100])->create(['name' => 'Ana Núñez']);
});

function issueCertificate(Course $course, User $student): Certificate
{
    return Certificate::factory()->for($course)->for($student, 'student')->create();
}

test('staff authorize a certificate with the date of the day in Managua', function (string $role) {
    $this->travelTo('2026-12-21 03:30:00');
    $staff = User::factory()->{$role}()->create();

    $this->actingAs($staff)
        ->post(route('admin.certificates.store'), ['course' => $this->course->slug, 'student' => $this->student->id])
        ->assertRedirect(route('admin.certificates.index'));

    $certificate = $this->student->certificates()->sole();

    expect($certificate->status)->toBe(CertificateStatus::Issued)
        ->and($certificate->issued_at->toDateString())->toBe('2026-12-20')
        ->and($certificate->issued_by)->toBe($staff->id)
        ->and($certificate->student_name)->toBe('Ana Núñez')
        ->and($certificate->course_name)->toBe('Cameo y Cricut');
})->with(['admin', 'superAdmin']);

test('the certificate uses the name the course has for certificates', function () {
    $this->course->update(['certificate_name' => 'Workshop básico de sublimación y estampado textil']);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.certificates.store'), ['course' => $this->course->slug, 'student' => $this->student->id]);

    expect($this->student->certificates()->sole()->course_name)->toBe('Workshop básico de sublimación y estampado textil');
});

test('students cannot authorize or revoke certificates', function () {
    $certificate = issueCertificate($this->course, User::factory()->create());

    $this->actingAs($this->student)
        ->post(route('admin.certificates.store'), ['course' => $this->course->slug, 'student' => $this->student->id]);
    $this->patch(route('admin.certificates.revoke', $certificate));
    $this->get(route('admin.certificates.preview', ['course' => $this->course->slug, 'student' => $this->student->id]))->assertRedirect();

    expect($this->student->certificates()->count())->toBe(0)
        ->and($certificate->refresh()->status)->toBe(CertificateStatus::Issued);
});

test('a certificate requires the student to be enrolled in the course', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.certificates.store'), ['course' => $this->course->slug, 'student' => User::factory()->create()->id])
        ->assertSessionHasErrors('student');

    expect(Certificate::query()->count())->toBe(0);
});

test('authorizing twice keeps the original date', function () {
    $certificate = issueCertificate($this->course, $this->student);
    $certificate->update(['issued_at' => '2026-01-15']);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('admin.certificates.store'), ['course' => $this->course->slug, 'student' => $this->student->id]);

    expect($this->student->certificates()->sole()->issued_at->toDateString())->toBe('2026-01-15');
});

test('a student downloads their authorized certificate', function () {
    $certificate = issueCertificate($this->course, $this->student);

    $pdf = $this->actingAs($this->student)->get(route('certificates.file', $certificate))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');
    $image = $this->get(route('certificates.file', ['certificate' => $certificate, 'image' => 1]))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');

    expect($pdf->getContent())->toStartWith('%PDF-')
        ->and(getimagesizefromstring($image->getContent())[1])->toBe(1240);
});

test('a student cannot open the certificate of someone else', function () {
    $certificate = issueCertificate($this->course, User::factory()->create());

    $this->actingAs($this->student)->get(route('certificates.file', $certificate))->assertNotFound();
});

test('a revoked certificate stops being available to the student', function () {
    $certificate = issueCertificate($this->course, $this->student);

    $this->actingAs(User::factory()->admin()->create())->patch(route('admin.certificates.revoke', $certificate))->assertRedirect();

    $this->actingAs($this->student)->get(route('certificates.file', $certificate))->assertNotFound();
});

test('a course without a certificate waits for authorization in the student portal', function () {
    Course::factory()->create();

    $this->actingAs($this->student)->get(route('student.certificates'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('certificates', 1)
            ->where('certificates.0.status', 'pending')
            ->where('certificates.0.courseSlug', $this->course->slug),
        );
});

test('staff see the students without a certificate and preview it', function () {
    $this->actingAs(User::factory()->admin()->create())->get(route('admin.certificates.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('certificates', 1)
            ->where('certificates.0.status', 'pending'),
        );

    $this->get(route('admin.certificates.preview', ['course' => $this->course->slug, 'student' => $this->student->id]))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');
});
