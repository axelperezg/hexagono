{{--
    Landing page for Hexágono Communication Intelligence.

    Single Blade view (no SPA) rendered at the "/" route (routes/web.php).
    Sections, top to bottom: header, hero, quiénes somos, servicios,
    metodología, contacto, footer. Styled with Tailwind CSS using the brand
    palette in resources/css/app.css (hex-navy, hex-cyan, hex-black), with a
    light/dark theme. Progressively enhanced with vanilla JS
    (resources/js/landing.js) for the theme toggle, scroll reveals, the
    mobile nav and the no-reload contact form.

    The contact form still works with JavaScript disabled: it posts to
    route('contact.store') and this same view re-renders with $errors / the
    "success" flash message.
--}}
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO --}}
    <title>Hexágono Communication Intelligence — Investigación y evaluación estratégica de la comunicación</title>
    <meta name="description" content="Medimos, diagnosticamos y evaluamos la comunicación de instituciones públicas, organizaciones y empresas para que cada mensaje se decida con datos.">
    <meta name="robots" content="index, follow">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Hexágono Communication Intelligence">
    <meta property="og:title" content="Hexágono Communication Intelligence — Evidencia rigurosa para decisiones que importan">
    <meta property="og:description" content="Diagnóstico de comunicación, estudios pre-test y post-test de campañas e investigación de opinión para instituciones públicas, organizaciones y empresas.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    {{-- Applies the saved (or system) theme before first paint; toggled in resources/js/landing.js --}}
    <script>
        if (localStorage.getItem('theme') === 'dark' || (! localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/landing.js'])
</head>
<body class="bg-white font-sans text-hex-black antialiased selection:bg-hex-cyan selection:text-hex-black dark:bg-hex-black dark:text-white/80">
    @php
        $navigationLinks = [
            ['label' => 'Inicio', 'href' => '#inicio'],
            ['label' => 'Nosotros', 'href' => '#nosotros'],
            ['label' => 'Servicios', 'href' => '#servicios'],
            ['label' => 'Metodología', 'href' => '#metodologia'],
            ['label' => 'Contacto', 'href' => '#contacto'],
        ];

        $values = [
            ['icon' => 'red', 'title' => 'Inteligencia', 'text' => 'Convertimos datos en lectura estratégica: no solo qué pasó, sino qué significa y qué conviene hacer.'],
            ['icon' => 'objetivo', 'title' => 'Precisión', 'text' => 'Diseñamos cada estudio con el método adecuado para responder la pregunta correcta.'],
            ['icon' => 'escudo', 'title' => 'Confianza', 'text' => 'Trabajamos con rigor, confidencialidad y transparencia en cada etapa del proceso.'],
        ];

        $studies = [
            ['icon' => 'lupa', 'title' => 'Diagnóstico de comunicación', 'text' => 'Evaluamos cómo comunica tu organización, qué percibe tu público y dónde están las brechas entre lo que se dice y lo que se entiende.'],
            ['icon' => 'checklist', 'title' => 'Estudios PRE TEST', 'text' => 'Probamos campañas, mensajes y piezas antes de su lanzamiento para anticipar comprensión, recordación y reacciones del público objetivo.'],
            ['icon' => 'crecimiento', 'title' => 'Estudios POST TEST', 'text' => 'Medimos el desempeño de una campaña ya difundida: alcance, recordación, comprensión del mensaje y efectos en la percepción.'],
            ['icon' => 'conversacion', 'title' => 'Investigación de opinión', 'text' => 'Estudios cuantitativos y cualitativos para conocer la opinión pública y la de audiencias específicas sobre temas, actores e instituciones.'],
        ];

        $methodologySteps = [
            ['title' => 'Planteamiento', 'text' => 'Definimos el objetivo de comunicación y la decisión que el estudio debe informar.'],
            ['title' => 'Diseño metodológico', 'text' => 'Definimos enfoque, instrumentos, muestra y la técnica más adecuada para cada pregunta.'],
            ['title' => 'Levantamiento y análisis', 'text' => 'Recolectamos la información con control de calidad y la analizamos con rigor estadístico.'],
            ['title' => 'Informe y recomendaciones', 'text' => 'Entregamos hallazgos claros, visuales y accionables para la toma de decisiones.'],
        ];

        $fieldClasses = 'w-full rounded-md border border-hex-navy/25 bg-white px-3 py-2.5 text-sm text-hex-black outline-none transition focus:border-hex-cyan focus:ring-2 focus:ring-hex-cyan/30 dark:border-hex-navy dark:bg-hex-black dark:text-white';
    @endphp

    {{-- ============================== HEADER ============================== --}}
    <header class="sticky top-0 z-50 border-b border-hex-navy/10 bg-white/90 backdrop-blur dark:border-hex-navy/50 dark:bg-hex-black/90">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-3">
            <a href="#inicio" class="shrink-0">
                <img src="{{ asset('images/brand/hexagono-logo.png') }}" alt="Hexágono Communication Intelligence" class="h-10 w-auto dark:hidden">
                <img src="{{ asset('images/brand/hexagono-logo-claro.png') }}" alt="Hexágono Communication Intelligence" class="hidden h-10 w-auto dark:block">
            </a>

            <nav aria-label="Principal" class="hidden items-center gap-8 text-sm font-medium text-hex-black/70 lg:flex dark:text-white/80">
                @foreach ($navigationLinks as $link)
                    <a href="{{ $link['href'] }}" class="transition hover:text-hex-navy dark:hover:text-hex-cyan">{{ $link['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 sm:gap-4">
                <a href="#contacto" class="hidden text-sm font-semibold text-hex-navy transition hover:text-hex-cyan sm:inline dark:text-hex-cyan dark:hover:text-white">
                    Agenda una asesoría
                </a>

                <button type="button" data-theme-toggle class="rounded-full p-2 text-hex-black/55 transition hover:bg-hex-navy/10 hover:text-hex-navy dark:text-white/65 dark:hover:bg-hex-navy/40 dark:hover:text-hex-cyan" aria-label="Cambiar entre modo claro y oscuro">
                    {{-- Luna: se muestra en modo claro --}}
                    <svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                    </svg>
                    {{-- Sol: se muestra en modo oscuro --}}
                    <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                    </svg>
                </button>

                <button
                    type="button"
                    id="mobile-nav-toggle"
                    class="rounded-full p-2 text-hex-black/70 transition hover:bg-hex-navy/10 lg:hidden dark:text-white/80 dark:hover:bg-hex-navy/40"
                    aria-controls="mobile-nav-panel"
                    aria-expanded="false"
                    aria-label="Abrir menú"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile nav panel, toggled by resources/js/landing.js --}}
        <div id="mobile-nav-panel" class="hidden border-t border-hex-navy/10 px-6 py-4 lg:hidden dark:border-hex-navy/50">
            <nav aria-label="Principal (móvil)" class="flex flex-col gap-3 text-sm font-medium text-hex-black/70 dark:text-white/80">
                @foreach ($navigationLinks as $link)
                    <a href="{{ $link['href'] }}" class="hover:text-hex-navy dark:hover:text-hex-cyan">{{ $link['label'] }}</a>
                @endforeach
                <a href="{{ route('pixelart') }}" class="hover:text-hex-navy dark:hover:text-hex-cyan">Versión pixel art</a>
            </nav>
        </div>
    </header>

    <main>
        {{-- ============================== HERO ============================== --}}
        <section id="inicio" class="relative overflow-hidden">
            <svg class="pointer-events-none absolute inset-y-0 right-0 hidden h-full w-1/2 text-hex-navy/15 [mask-image:linear-gradient(to_left,black,transparent)] lg:block dark:text-hex-navy/60" aria-hidden="true">
                <defs>
                    <pattern id="hex-grid" width="69.28" height="120" patternUnits="userSpaceOnUse">
                        <path d="M34.64 -40 69.28 -20 69.28 20 34.64 40 0 20 0 -20Z M34.64 80 69.28 100 69.28 140 34.64 160 0 140 0 100Z M0 20 34.64 40 34.64 80 0 100 -34.64 80 -34.64 40Z M69.28 20 103.92 40 103.92 80 69.28 100 34.64 80 34.64 40Z" fill="none" stroke="currentColor" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hex-grid)" />
            </svg>

            <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:py-24">
                <div>
                    <p class="text-sm font-semibold text-hex-cyan">Investigación y evaluación estratégica de la comunicación</p>

                    <h1 class="mt-5 text-4xl leading-tight font-semibold tracking-tight text-hex-navy sm:text-5xl dark:text-white">
                        Evidencia rigurosa para decisiones que importan.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-hex-black/70 dark:text-white/65">
                        Medimos, diagnosticamos y evaluamos la comunicación de instituciones públicas, organizaciones
                        y empresas para que cada mensaje se decida con datos.
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-6">
                        <a href="#servicios" class="font-semibold text-hex-black/70 transition hover:text-hex-navy dark:text-white/80 dark:hover:text-hex-cyan">
                            Conoce nuestros servicios
                        </a>
                        <a href="#contacto" class="rounded-full border-2 border-hex-navy px-6 py-2.5 font-semibold text-hex-navy transition hover:bg-hex-navy hover:text-white dark:border-hex-cyan dark:text-hex-cyan dark:hover:bg-hex-cyan dark:hover:text-hex-black">
                            Contáctanos
                        </a>
                    </div>
                </div>

                <div class="relative mx-auto aspect-square w-full max-w-md">
                    <img src="{{ asset('images/brand/hexagono-isologo-solido.png') }}" alt="Isologo de Hexágono" class="absolute inset-[12%] size-[76%] object-contain">

                    <img src="{{ asset('images/brand/hexagono-isologo-solido.png') }}" alt="" class="absolute top-[2%] right-0 w-[16%]">
                    <img src="{{ asset('images/brand/hexagono-isologo-solido.png') }}" alt="" class="absolute bottom-[4%] left-[2%] w-[14%]">

                    @foreach (['top-[6%] left-[4%] w-[15%] text-hex-cyan', 'right-[2%] bottom-[8%] w-[13%] text-hex-black/30 dark:text-white/30'] as $outlineCubeClasses)
                        <svg viewBox="0 0 64 64" class="absolute {{ $outlineCubeClasses }}" aria-hidden="true">
                            <path d="M32 3 57 17.5v29L32 61 7 46.5v-29Z M7 17.5 32 32l25-14.5 M32 32v29" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                        </svg>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============================== QUIÉNES SOMOS ============================== --}}
        <section id="nosotros" class="scroll-mt-20 bg-hex-navy/5 py-20 dark:bg-hex-navy/20">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-2">
                <div class="reveal">
                    <p class="text-sm font-semibold text-hex-cyan">Quiénes somos</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-hex-navy dark:text-white">Inteligencia aplicada a la comunicación</h2>
                    <p class="mt-6 leading-relaxed text-hex-black/70 dark:text-white/65">
                        Hexágono es una firma especializada en investigación de la comunicación. Combinamos métodos
                        cuantitativos y cualitativos con lectura estratégica para que instituciones, organizaciones y
                        empresas sepan qué funciona, qué no y por qué.
                    </p>
                    <p class="mt-4 leading-relaxed text-hex-black/70 dark:text-white/65">
                        Acompañamos cada proyecto desde la pregunta inicial hasta la recomendación final, con
                        resultados presentados de forma clara y útil para decidir.
                    </p>
                </div>

                <ul class="reveal flex flex-col gap-6">
                    @foreach ($values as $value)
                        <li class="flex gap-4">
                            <img src="{{ asset('images/icons/'.$value['icon'].'.png') }}" alt="" class="size-12 shrink-0">
                            <div>
                                <h3 class="font-semibold text-hex-navy dark:text-white">{{ $value['title'] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-hex-black/70 dark:text-white/65">{{ $value['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ============================== SERVICIOS ============================== --}}
        <section id="servicios" class="scroll-mt-20 py-20">
            <div class="mx-auto max-w-6xl px-6">
                <p class="text-sm font-semibold text-hex-cyan">Servicios</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-hex-navy dark:text-white">Estudios para cada etapa de tu comunicación</h2>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($studies as $study)
                        <article class="reveal rounded-xl border border-hex-navy/15 border-t-4 border-t-hex-cyan bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-hex-navy/50 dark:border-t-hex-cyan dark:bg-hex-navy/20">
                            <img src="{{ asset('images/icons/'.$study['icon'].'.png') }}" alt="" class="size-14">
                            <h3 class="mt-5 text-lg font-semibold text-hex-navy dark:text-white">{{ $study['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-hex-black/70 dark:text-white/65">{{ $study['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============================== METODOLOGÍA ============================== --}}
        {{-- Siempre oscura, en modo claro y oscuro: azul marino al 20% sobre negro --}}
        <section id="metodologia" class="scroll-mt-20 bg-hex-black text-white/80">
            <div class="bg-hex-navy/20 py-20">
                <div class="mx-auto max-w-6xl px-6">
                    <p class="text-sm font-semibold text-hex-cyan">Metodología</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-white">Un proceso claro, de la pregunta a la decisión</h2>

                    <ol class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($methodologySteps as $step)
                            <li class="reveal">
                                <span class="inline-block rounded-full border border-hex-cyan px-4 py-1 text-xs font-semibold text-hex-cyan">Paso {{ $loop->iteration }}</span>
                                <h3 class="mt-4 text-lg font-semibold text-white">{{ $step['title'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $step['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>

                    <p class="mt-14 flex items-center gap-3 border-t border-hex-navy/50 pt-8 text-white/65">
                        <img src="{{ asset('images/brand/hexagono-isologo-solido.png') }}" alt="" class="size-8 shrink-0">
                        <span>
                            <span class="block font-semibold text-white">¿Por qué HEXÁGONO?</span>
                            <span class="block">Rigor metodológico, lectura estratégica y resultados presentados con claridad.</span>
                        </span>
                    </p>
                </div>
            </div>
        </section>

        {{-- ============================== CONTACTO ============================== --}}
        <section id="contacto" class="scroll-mt-20 py-20">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-[2fr_3fr]">
                <div class="reveal">
                    <p class="text-sm font-semibold text-hex-cyan">Contacto</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-hex-navy dark:text-white">Hablemos de tu próximo estudio</h2>
                    <p class="mt-4 leading-relaxed text-hex-black/70 dark:text-white/65">
                        Cuéntanos qué necesitas medir o evaluar y te propondremos el enfoque más adecuado.
                    </p>

                    <dl class="mt-8 grid grid-cols-[auto_1fr] gap-x-6 gap-y-3 text-sm">
                        <dt class="font-semibold text-hex-navy dark:text-white">Correo</dt>
                        <dd><a href="mailto:comercial@hexagono-ci.com" class="text-hex-black/70 transition hover:text-hex-navy dark:text-white/65 dark:hover:text-hex-cyan">comercial@hexagono-ci.com</a></dd>
                        <dt class="font-semibold text-hex-navy dark:text-white">Ubicación</dt>
                        <dd class="text-hex-black/70 dark:text-white/65">Ciudad de México, México</dd>
                    </dl>
                </div>

                <div class="reveal">
                    {{-- Non-JS fallback: flashed on a normal (non-fetch) redirect back --}}
                    @if (session('success'))
                        <div role="status" class="mb-6 rounded-md border border-hex-cyan/40 bg-hex-cyan/10 px-4 py-3 text-sm text-hex-navy dark:text-hex-cyan">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- JS-driven status box, populated by resources/js/landing.js --}}
                    <div
                        id="contact-form-status"
                        role="status"
                        aria-live="polite"
                        data-success-class="text-hex-navy dark:text-hex-cyan border-hex-cyan/40 bg-hex-cyan/10"
                        data-error-class="text-red-600 dark:text-red-400 border-red-400/40 bg-red-500/5"
                        class="mb-6 hidden rounded-md border px-4 py-3 text-sm"
                    ></div>

                    <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="rounded-xl border border-hex-navy/15 bg-white p-6 shadow-sm dark:border-hex-navy/50 dark:bg-hex-navy/20" novalidate>
                        @csrf

                        {{--
                            Anti-spam signals, checked by
                            StoreContactMessageRequest::looksLikeSpam():
                            a honeypot field real visitors never see or
                            fill, and an encrypted render timestamp
                            proving the page was actually loaded (a bot
                            posting straight to /contacto has neither).
                            A tripped submission gets the normal success
                            response but is never persisted.
                        --}}
                        <div class="absolute top-auto -left-[9999px]" aria-hidden="true">
                            <label for="website">Sitio web</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <input type="hidden" name="rendered_at" value="{{ encrypt(now()->timestamp) }}">

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-contact-field name="name" label="Nombre" required autocomplete="name" placeholder="Tu nombre" />
                            <x-contact-field name="institution" label="Organización" autocomplete="organization" placeholder="Institución o empresa" />
                            <x-contact-field name="email" label="Correo electrónico" type="email" required autocomplete="email" placeholder="nombre@correo.com" />
                            <x-contact-field name="phone" label="Teléfono (opcional)" type="tel" autocomplete="tel" />

                            <div class="sm:col-span-2">
                                <label for="study_type" class="mb-2 block text-sm font-medium text-hex-navy dark:text-white/90">
                                    Tipo de estudio <span class="text-hex-cyan" aria-hidden="true">*</span>
                                </label>
                                <select id="study_type" name="study_type" required aria-describedby="study_type-error" class="{{ $fieldClasses }}">
                                    <option value="" disabled {{ old('study_type') ? '' : 'selected' }}>Selecciona una opción</option>
                                    @foreach (\App\Enums\StudyType::cases() as $studyType)
                                        <option value="{{ $studyType->value }}" @selected(old('study_type') === $studyType->value)>
                                            {{ $studyType->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <p id="study_type-error" data-error-for="study_type" class="mt-1.5 text-xs text-red-600 dark:text-red-400 {{ $errors->has('study_type') ? '' : 'hidden' }}">
                                    {{ $errors->first('study_type') }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="message" class="mb-2 block text-sm font-medium text-hex-navy dark:text-white/90">
                                    Mensaje <span class="text-hex-cyan" aria-hidden="true">*</span>
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    required
                                    maxlength="2000"
                                    placeholder="Cuéntanos brevemente tu proyecto"
                                    aria-describedby="message-error"
                                    class="{{ $fieldClasses }} placeholder:text-hex-black/40 dark:placeholder:text-white/40"
                                >{{ old('message') }}</textarea>
                                <p id="message-error" data-error-for="message" class="mt-1.5 text-xs text-red-600 dark:text-red-400 {{ $errors->has('message') ? '' : 'hidden' }}">
                                    {{ $errors->first('message') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-4">
                            <button
                                type="submit"
                                class="rounded-full bg-hex-navy px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-hex-navy-dark disabled:cursor-not-allowed disabled:opacity-60 dark:bg-hex-cyan dark:text-hex-black dark:hover:bg-white"
                            >
                                Enviar mensaje
                            </button>
                            <span class="text-xs text-hex-black/55 dark:text-white/50">Respondemos en un plazo breve.</span>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- ============================== FOOTER ============================== --}}
    <footer class="border-t border-hex-navy/15 bg-hex-navy/5 dark:border-hex-navy/50 dark:bg-hex-navy/20">
        <div class="mx-auto flex max-w-6xl flex-col gap-8 px-6 py-10 md:flex-row md:items-end md:justify-between">
            <div>
                <img src="{{ asset('images/brand/hexagono-logo.png') }}" alt="Hexágono Communication Intelligence" class="h-10 w-auto dark:hidden">
                <img src="{{ asset('images/brand/hexagono-logo-claro.png') }}" alt="Hexágono Communication Intelligence" class="hidden h-10 w-auto dark:block">
                <p class="mt-3 text-sm text-hex-black/55 dark:text-white/50">Evidencia rigurosa para decisiones que importan.</p>
            </div>

            <div class="flex flex-col gap-3 md:items-end">
                <nav aria-label="Secundaria" class="flex flex-wrap gap-6 text-sm text-hex-black/70 dark:text-white/65">
                    @foreach (array_slice($navigationLinks, 1) as $link)
                        <a href="{{ $link['href'] }}" class="transition hover:text-hex-navy dark:hover:text-hex-cyan">{{ $link['label'] }}</a>
                    @endforeach
                    <a href="{{ route('pixelart') }}" class="transition hover:text-hex-navy dark:hover:text-hex-cyan">Pixel art</a>
                </nav>
                <p class="text-xs text-hex-black/55 dark:text-white/50">&copy; {{ now()->year }} Hexágono Communication Intelligence. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>
