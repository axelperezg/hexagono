<?php

use App\Enums\StudyType;

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});

test('landing page shows the commercial contact email and no phone number', function () {
    $response = $this->get(route('home'));

    $response->assertSee('comercial@hexagono-ci.com');
    $response->assertDontSee('+52 (55) 0000 0000');
});

test('landing page links to the pixel art edition', function () {
    $response = $this->get(route('home'));

    $response->assertSee(route('pixelart'), escape: false);
});

test('landing page shows its sections in order', function () {
    $response = $this->get(route('home'));

    $response->assertSeeInOrder([
        'Evidencia rigurosa para decisiones que importan.',
        'Inteligencia aplicada a la comunicación',
        'Estudios para cada etapa de tu comunicación',
        'Diagnóstico de comunicación',
        'Estudios PRE TEST',
        'Estudios POST TEST',
        'Investigación de opinión',
        'Un proceso claro, de la pregunta a la decisión',
        'Hablemos de tu próximo estudio',
    ]);
});

test('landing page includes the working contact form with its anti-spam fields', function () {
    $response = $this->get(route('home'));

    $response->assertSee(route('contact.store'), escape: false);
    $response->assertSee('name="website"', escape: false);
    $response->assertSee('name="rendered_at"', escape: false);

    foreach (StudyType::cases() as $studyType) {
        $response->assertSee('value="'.$studyType->value.'"', escape: false);
    }
});

test('landing page offers a light and dark theme toggle', function () {
    $response = $this->get(route('home'));

    $response->assertSee('data-theme-toggle', escape: false);
});
