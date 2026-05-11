<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>LaraStart - Laravel API Starter Kit</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed-variant": "#3f465c",
                        "on-tertiary-container": "#ffd2be",
                        "secondary-container": "#dae2fd",
                        "tertiary-container": "#a44100",
                        "tertiary-fixed-dim": "#ffb695",
                        "surface-container-lowest": "#ffffff",
                        "surface-bright": "#f7f9fb",
                        "on-error-container": "#93000a",
                        "on-primary-fixed-variant": "#3323cc",
                        "secondary-fixed": "#dae2fd",
                        "tertiary-fixed": "#ffdbcc",
                        "on-tertiary-fixed": "#351000",
                        "inverse-primary": "#c3c0ff",
                        "tertiary": "#7e3000",
                        "on-surface-variant": "#464555",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "primary-container": "#4f46e5",
                        "inverse-on-surface": "#eff1f3",
                        "on-secondary": "#ffffff",
                        "on-surface": "#191c1e",
                        "surface": "#f7f9fb",
                        "on-tertiary-fixed-variant": "#7b2f00",
                        "on-primary-container": "#dad7ff",
                        "outline-variant": "#c7c4d8",
                        "error": "#ba1a1a",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-fixed": "#131b2e",
                        "error-container": "#ffdad6",
                        "primary-fixed": "#e2dfff",
                        "outline": "#777587",
                        "surface-container": "#eceef0",
                        "background": "#f7f9fb",
                        "secondary": "#565e74",
                        "inverse-surface": "#2d3133",
                        "on-background": "#191c1e",
                        "on-error": "#ffffff",
                        "on-secondary-container": "#5c647a",
                        "primary-fixed-dim": "#c3c0ff",
                        "surface-dim": "#d8dadc",
                        "primary": "#3525cd",
                        "surface-tint": "#4d44e3",
                        "on-primary": "#ffffff",
                        "surface-container-high": "#e6e8ea",
                        "surface-container-low": "#f2f4f6",
                        "on-primary-fixed": "#0f0069",
                        "secondary-fixed-dim": "#bec6e0"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "lg": "2.5rem",
                        "md": "1.5rem",
                        "xl": "4rem",
                        "sm": "1rem",
                        "base": "4px",
                        "gutter": "24px",
                        "container-max": "1280px",
                        "xs": "0.5rem"
                    },
                    "fontFamily": {
                        "h3": ["Inter"],
                        "body-md": ["Inter"],
                        "label-caps": ["Inter"],
                        "h1": ["Inter"],
                        "code-block": ["JetBrains Mono"],
                        "h2": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "h3": ["24px", {"lineHeight": "1.4", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "h1": ["36px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "code-block": ["14px", {"lineHeight": "1.7", "fontWeight": "400"}],
                        "h2": ["30px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        body {
            background-color: #f7f9fb;
            color: #191c1e;
            -webkit-font-smoothing: antialiased;
        }
        .code-container {
            background: #0F172A;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
    </style>
</head>
<body class="font-body-md text-body-md selection:bg-primary-fixed selection:text-on-primary-fixed">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 bg-surface/80 dark:bg-surface-dim/80 backdrop-blur-md border-b border-outline-variant dark:border-outline shadow-sm">
<nav class="flex justify-between items-center h-16 px-md md:px-lg max-w-container-max mx-auto">
<div class="flex items-center gap-2">
<span class="font-h3 text-h3 font-bold text-primary dark:text-primary-fixed-dim tracking-tight">LaraStart</span>
</div>
<div class="hidden md:flex items-center gap-8">
<a class="text-primary dark:text-primary-fixed-dim font-semibold border-b-2 border-primary dark:border-primary-fixed-dim pb-1 font-body-md text-body-md" href="#">Features</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Documentation</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Benchmarks</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">GitHub</a>
</div>
<div class="flex items-center gap-4">
<button class="bg-primary-container text-on-primary-container px-6 py-2 rounded-lg font-semibold active:scale-95 transition-all duration-200 hover:shadow-md">
                    Get Started
                </button>
</div>
</nav>
</header>
<main class="pt-24">
<!-- Hero Section -->
<section class="max-w-container-max mx-auto px-md md:px-lg py-xl grid md:grid-cols-2 gap-12 items-center">
<div class="flex flex-col gap-6">
<span class="inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-[12px] font-bold tracking-wider uppercase w-fit">
<span class="material-symbols-outlined text-[16px]">verified</span> v2.4.0 Now Available
                </span>
<h1 class="font-h1 text-[48px] md:text-[64px] leading-tight text-on-surface tracking-tight">
                    Build Production-Ready <span class="text-primary">APIs in Minutes.</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl">
                    A comprehensive Laravel starter kit with built-in authentication, API versioning, and best-in-class documentation. Open-source and ready for production workflows.
                </p>
<div class="flex flex-wrap gap-4 mt-4">
<button class="bg-primary hover:bg-primary-container text-white px-8 py-4 rounded-lg font-bold shadow-sm hover:shadow-md transition-all flex items-center gap-2">
                        View Documentation
                        <span class="material-symbols-outlined">arrow_forward</span>
</button>
<button class="border border-outline-variant hover:bg-surface-container text-on-surface px-8 py-4 rounded-lg font-bold transition-all flex items-center gap-2">
<span class="material-symbols-outlined">star</span> Star on GitHub
                    </button>
</div>
</div>
<div class="relative group">
<div class="absolute -inset-4 bg-primary/10 rounded-[2rem] blur-2xl group-hover:bg-primary/20 transition-all duration-500"></div>
<div class="relative code-container overflow-hidden border border-white/10">
<div class="flex items-center gap-2 px-4 py-3 bg-white/5 border-b border-white/10">
<div class="flex gap-1.5">
<div class="w-3 h-3 rounded-full bg-error/40"></div>
<div class="w-3 h-3 rounded-full bg-secondary-container/40"></div>
<div class="w-3 h-3 rounded-full bg-primary/40"></div>
</div>
<span class="text-white/40 text-xs font-code-block ml-4">Terminal — zsh</span>
</div>
<div class="p-6 font-code-block text-code-block">
<div class="flex gap-4">
<span class="text-primary-fixed-dim">$</span>
<span class="text-white">composer create-project larastart/laravel-api-starter my-api</span>
</div>
<div class="mt-4 text-white/60 space-y-1">
<p>Creating "my-api" project...</p>
<p class="text-tertiary-fixed-dim">Installing laravel/laravel (v10.x.x)...</p>
<p class="text-primary-fixed-dim">Loading composer repositories with package information</p>
<p>Updating dependencies...</p>
<p class="text-on-primary-container">Package larastart/core installed successfully!</p>
<p class="animate-pulse inline-block w-2 h-5 bg-primary ml-1 translate-y-1"></p>
</div>
</div>
</div>
</div>
</section>
<!-- Features Grid -->
<section class="bg-surface-container-low py-xl">
<div class="max-w-container-max mx-auto px-md md:px-lg">
<div class="text-center mb-16">
<h2 class="font-h2 text-h2 mb-4">Enterprise-grade by default</h2>
<p class="text-on-surface-variant max-w-2xl mx-auto">Skip the boilerplate and focus on your business logic. We've pre-configured the most critical parts of your API infrastructure.</p>
</div>
<div class="grid md:grid-cols-3 gap-8">
<!-- Feature 1 -->
<div class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="w-12 h-12 bg-primary-fixed rounded-lg flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]" data-weight="fill">shield_person</span>
</div>
<h3 class="font-h3 text-h3 mb-3">Fast Auth</h3>
<p class="text-on-surface-variant leading-relaxed">
                            Pre-configured Sanctum &amp; Fortify setup for secure token-based and session authentication right out of the box.
                        </p>
</div>
<!-- Feature 2 -->
<div class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="w-12 h-12 bg-secondary-fixed rounded-lg flex items-center justify-center text-secondary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]" data-weight="fill">schema</span>
</div>
<h3 class="font-h3 text-h3 mb-3">API Versioning</h3>
<p class="text-on-surface-variant leading-relaxed">
                            Automated route versioning and transformers to ensure your API evolves without breaking client applications.
                        </p>
</div>
<!-- Feature 3 -->
<div class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all duration-300 group">
<div class="w-12 h-12 bg-tertiary-fixed rounded-lg flex items-center justify-center text-tertiary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]" data-weight="fill">code_blocks</span>
</div>
<h3 class="font-h3 text-h3 mb-3">Developer Experience</h3>
<p class="text-on-surface-variant leading-relaxed">
                            Built-in Swagger UI and PHPUnit tests. Write beautiful documentation and robust tests from day one.
                        </p>
</div>
</div>
</div>
</section>
<!-- Quick Start Section -->
<section class="py-xl">
<div class="max-w-container-max mx-auto px-md md:px-lg">
<div class="bg-inverse-surface rounded-[2rem] p-lg md:p-xl flex flex-col items-center text-center">
<h2 class="font-h2 text-h2 text-inverse-on-surface mb-6">Ready to launch your project?</h2>
<p class="text-outline-variant max-w-lg mb-10">Run the command below to scaffold a new LaraStart project. It includes everything you need to start building.</p>
<div class="w-full max-w-2xl bg-black/40 backdrop-blur rounded-xl p-6 border border-white/10 flex items-center justify-between group">
<code class="font-code-block text-primary-fixed-dim text-lg">
                            composer create-project larastart/laravel-api-starter my-api
                        </code>
<button class="text-white/40 hover:text-white transition-colors">
<span class="material-symbols-outlined">content_copy</span>
</button>
</div>
<div class="flex gap-8 mt-12 overflow-x-auto w-full justify-center opacity-60">
<div class="flex items-center gap-2 text-inverse-on-surface font-label-caps">
<span class="material-symbols-outlined text-[20px]">check_circle</span> Laravel 10+
                        </div>
<div class="flex items-center gap-2 text-inverse-on-surface font-label-caps">
<span class="material-symbols-outlined text-[20px]">check_circle</span> PHP 8.2+
                        </div>
<div class="flex items-center gap-2 text-inverse-on-surface font-label-caps">
<span class="material-symbols-outlined text-[20px]">check_circle</span> Docker Ready
                        </div>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-surface-container-lowest border-t border-outline-variant w-full py-xl">
<div class="flex flex-col md:flex-row justify-between items-center gap-md px-md md:px-lg max-w-container-max mx-auto">
<div class="flex flex-col gap-2 items-center md:items-start">
<span class="font-h3 text-h3 font-bold text-primary dark:text-primary-fixed-dim">LaraStart</span>
<p class="text-on-surface-variant font-body-md text-body-md">
                    © 2024 Laravel API Starter. Open-source under MIT License.
                </p>
</div>
<div class="flex flex-wrap justify-center gap-6">
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Documentation</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Source Code</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Roadmap</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Discord</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed-dim transition-colors font-body-md text-body-md" href="#">Twitter</a>
</div>
</div>
</footer>
</body></html>