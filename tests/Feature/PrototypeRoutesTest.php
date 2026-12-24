<?php

use App\Enums\DemoExperience;
use App\Models\User;
use App\Support\Terms;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

function demoStudent(): User
{
    $student = User::query()->where('email', DemoExperience::Student->profile()['email'])->sole();
    $student->termsAcceptances()->firstOrCreate(['version' => Terms::VERSION]);

    return $student;
}

function userForArea(string $routeName): User
{
    return Str::startsWith($routeName, 'admin.')
        ? User::factory()->admin()->create()
        : demoStudent();
}

test('academy screens are reachable by users of their area', function (string $routeName, array $parameters, string $component) {
    $this->actingAs(userForArea($routeName))->get(route($routeName, $parameters))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    'admin dashboard' => ['admin.dashboard', [], 'admin/Dashboard'],
    'admin users' => ['admin.users.index', [], 'admin/users/Index'],
    'admin roles' => ['admin.roles.index', [], 'admin/roles/Index'],
    'admin courses' => ['admin.courses.index', [], 'admin/courses/Index'],
    'admin course detail' => ['admin.courses.show', ['course' => 'diseno-grafico-para-sublimacion'], 'admin/courses/Show'],
    'admin documents' => ['admin.documents.index', [], 'admin/documents/Index'],
    'admin certificates' => ['admin.certificates.index', [], 'admin/certificates/Index'],
    'admin calculator' => ['admin.calculator', [], 'admin/Calculator'],
    'admin materials' => ['admin.materials.index', [], 'admin/materials/Index'],
    'admin providers' => ['admin.providers.index', [], 'admin/providers/Index'],
    'admin provider detail' => ['admin.providers.show', ['provider' => 'papeleria-central'], 'admin/providers/Show'],
    'admin settings' => ['admin.settings', [], 'admin/Settings'],
    'admin profile' => ['admin.profile', [], 'admin/Profile'],
    'student dashboard' => ['student.dashboard', [], 'student/Dashboard'],
    'student courses' => ['student.courses.index', [], 'student/courses/Index'],
    'student course detail' => ['student.courses.show', ['course' => 'diseno-grafico-para-sublimacion'], 'student/courses/Show'],
    'student documentation' => ['student.documentation', [], 'student/Documentation'],
    'student certificates' => ['student.certificates', [], 'student/Certificates'],
    'student calculator' => ['student.calculator', [], 'student/Calculator'],
    'student temperatures' => ['student.temperatures', [], 'student/Temperatures'],
    'student materials' => ['student.materials', [], 'student/Materials'],
    'student providers' => ['student.providers', [], 'student/Providers'],
    'student terms' => ['student.terms.show', [], 'student/Terms'],
    'student profile' => ['student.profile', [], 'student/Profile'],
]);

test('detail screens are not found for unknown records', function (string $routeName, array $parameters) {
    $this->actingAs(userForArea($routeName))->get(route($routeName, $parameters))->assertNotFound();
})->with([
    'admin course' => ['admin.courses.show', ['course' => 'curso-inexistente']],
    'admin provider' => ['admin.providers.show', ['provider' => 'proveedor-inexistente']],
    'student course' => ['student.courses.show', ['course' => 'curso-inexistente']],
]);

test('course detail lists only the documents of that course', function () {
    $this->actingAs(userForArea('admin.courses.show'))->get(route('admin.courses.show', 'cameo-y-cricut'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('course.name', 'Cameo y Cricut')
            ->where('course.documentsCount', 5)
            ->has('documents', 5)
            ->where('documents', fn ($documents) => collect($documents)->every(fn (array $document) => $document['courseSlug'] === 'cameo-y-cricut')),
        );
});

test('students only see published documents', function () {
    $this->actingAs(userForArea('student.documentation'))->get(route('student.documentation'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('documents', 19)
            ->where('documents', fn ($documents) => collect($documents)->every(fn (array $document) => $document['status'] === 'published')),
        );
});

test('admin dashboard summarizes the demo data', function () {
    $this->actingAs(userForArea('admin.dashboard'))->get(route('admin.dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('stats', [
                'students' => 1,
                'activeStudents' => 1,
                'courses' => 4,
                'publishedCourses' => 4,
                'documents' => 22,
                'publishedDocuments' => 19,
                'providers' => 10,
                'materials' => 20,
            ])
            ->has('activity', 7),
        );
});

test('calculators start in córdobas with the demo exchange rate', function (string $routeName) {
    $this->actingAs(userForArea($routeName))->get(route($routeName))
        ->assertInertia(fn (Assert $page) => $page
            ->where('settings', [
                'defaultCurrency' => 'NIO',
                'exchangeRate' => 36.62,
                'defaultMarginPercentage' => 50,
            ]),
        );
})->with(['admin.calculator', 'student.calculator']);

test('the student home features the first course until one is opened', function () {
    $this->actingAs(demoStudent())
        ->get(route('student.dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('courses', 4)
            ->where('continueCourse.slug', 'sublimacion-y-dtf'),
        );
});

test('the student home continues the last opened course', function () {
    $this->actingAs(demoStudent());
    $this->get(route('student.courses.show', 'marketing-para-emprendedores'))->assertOk();

    $this->get(route('student.dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('continueCourse.slug', 'marketing-para-emprendedores'));
});
