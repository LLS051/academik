<?php

use App\Support\Demo\DemoCertificates;
use App\Support\Demo\DemoCourses;
use App\Support\Demo\DemoDocuments;
use App\Support\Demo\DemoMaterials;
use App\Support\Demo\DemoProviders;
use App\Support\Demo\DemoRoles;
use App\Support\Demo\DemoUsers;

test('every document belongs to an existing course', function () {
    $courseSlugs = array_column(DemoCourses::records(), 'slug');

    expect(array_column(DemoDocuments::records(), 'courseSlug'))->each->toBeIn($courseSlugs);
});

test('every material is supplied by an existing provider', function () {
    $providerSlugs = array_column(DemoProviders::all(), 'slug');

    expect(array_column(DemoMaterials::all(), 'providerSlug'))->each->toBeIn($providerSlugs);
});

test('every certificate belongs to an existing course and student', function () {
    $courseSlugs = array_column(DemoCourses::records(), 'slug');
    $studentNames = array_column(
        array_filter(DemoUsers::all(), fn (array $user) => $user['role'] === 'user'),
        'name',
    );

    foreach (DemoCertificates::all() as $certificate) {
        expect($certificate['courseSlug'])->toBeIn($courseSlugs)
            ->and($certificate['studentName'])->toBeIn($studentNames);
    }
});

test('derived counters match the underlying records', function () {
    $materialsPerProvider = array_count_values(array_column(DemoMaterials::all(), 'providerSlug'));
    $usersPerRole = array_count_values(array_column(DemoUsers::all(), 'role'));

    foreach (DemoProviders::all() as $provider) {
        expect($provider['materialsCount'])->toBe($materialsPerProvider[$provider['slug']] ?? 0);
    }

    foreach (DemoRoles::all() as $role) {
        expect($role['usersCount'])->toBe($usersPerRole[$role['key']] ?? 0);
    }
});

test('every role defines permissions for every module', function () {
    $moduleKeys = array_column(DemoRoles::modules(), 'key');

    foreach (DemoRoles::all() as $role) {
        expect(array_keys($role['permissions']))->toEqualCanonicalizing($moduleKeys);
    }
});
