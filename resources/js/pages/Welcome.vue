<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);
</script>

<template>
    <Head title="Welcome to TaskFlow">
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin="anonymous"
        />
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
            rel="stylesheet"
        />
    </Head>
    <div
        class="min-h-screen overflow-hidden bg-[#030303] font-sans text-slate-300 selection:bg-indigo-500/30"
        style="font-family: 'Inter', sans-serif"
    >
        <!-- Background Gradients -->
        <div
            class="pointer-events-none absolute top-0 right-0 left-0 -z-10 h-screen overflow-hidden"
        >
            <div
                class="absolute top-[-20%] left-[-10%] h-[50vw] w-[50vw] rounded-full bg-indigo-600/10 blur-[120px]"
            ></div>
            <div
                class="absolute top-[10%] right-[-10%] h-[60vw] w-[60vw] rounded-full bg-fuchsia-600/10 blur-[120px]"
            ></div>
            <div
                class="absolute bottom-[-10%] left-[20%] h-[40vw] w-[40vw] rounded-full bg-blue-600/10 blur-[120px]"
            ></div>
        </div>

        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <!-- Navigation -->
            <header class="flex items-center justify-between py-6">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-purple-500 to-fuchsia-500 shadow-[0_0_20px_rgba(99,102,241,0.4)]"
                    >
                        <svg
                            class="h-5 w-5 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2.5"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white"
                        >TaskFlow</span
                    >
                </div>
                <nav class="flex items-center gap-6">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        class="text-sm font-medium text-slate-300 transition-colors hover:text-white"
                    >
                        Dashboard
                    </Link>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="hidden text-sm font-medium text-slate-300 transition-colors hover:text-white sm:block"
                        >
                            Log in
                        </Link>
                        <Link
                            v-if="canRegister"
                            :href="register()"
                            class="rounded-full bg-white/10 px-5 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-white/20 backdrop-blur-md transition-all ring-inset hover:bg-white/20"
                        >
                            Sign up
                        </Link>
                    </template>
                </nav>
            </header>

            <!-- Hero Section -->
            <main class="mt-20 flex flex-col items-center text-center sm:mt-32">
                <div
                    class="mb-8 inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-4 py-2 text-sm font-medium text-indigo-300 shadow-sm backdrop-blur-md transition-all hover:bg-indigo-500/20"
                >
                    <span class="relative flex h-2 w-2">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-400 opacity-75"
                        ></span>
                        <span
                            class="relative inline-flex h-2 w-2 rounded-full bg-indigo-500"
                        ></span>
                    </span>
                    TaskFlow 2.0 is now available
                </div>

                <h1
                    class="mb-8 max-w-4xl text-5xl font-extrabold tracking-tight text-white sm:text-7xl lg:text-8xl"
                    style="line-height: 1.1"
                >
                    The magical way to
                    <span
                        class="animate-gradient-x bg-gradient-to-r from-indigo-400 via-fuchsia-400 to-rose-400 bg-clip-text text-transparent"
                        >get things done</span
                    >
                </h1>

                <p
                    class="mb-12 max-w-2xl text-lg leading-relaxed font-medium text-slate-400 sm:text-xl"
                >
                    Meet the new standard for modern software teams. Streamline
                    issues, sprints, and product roadmaps in one beautiful,
                    lightning-fast workspace.
                </p>

                <div class="flex flex-col items-center gap-4 sm:flex-row">
                    <Link
                        :href="register()"
                        class="group relative inline-flex items-center justify-center gap-2 overflow-hidden rounded-full bg-white px-8 py-4 text-sm font-semibold text-black shadow-[0_0_40px_-10px_rgba(255,255,255,0.3)] transition-all duration-300 hover:scale-105 hover:shadow-[0_0_60px_-15px_rgba(255,255,255,0.5)]"
                    >
                        <span>Start for free</span>
                        <svg
                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"
                            />
                        </svg>
                    </Link>
                    <a
                        href="#features"
                        class="group flex items-center gap-2 rounded-full bg-white/5 px-8 py-4 text-sm font-semibold text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.1)] ring-1 ring-white/10 backdrop-blur-sm transition-all duration-200 ring-inset hover:bg-white/10"
                    >
                        View features
                    </a>
                </div>

                <!-- Product Mockup Card -->
                <div
                    class="group relative mt-24 w-full max-w-5xl sm:mt-32"
                    style="perspective: 1000px"
                >
                    <!-- Glow behind mockup -->
                    <div
                        class="absolute -inset-1 rounded-3xl bg-gradient-to-b from-indigo-500/30 to-fuchsia-500/0 opacity-50 blur-2xl transition duration-700 group-hover:from-indigo-500/40 group-hover:to-fuchsia-500/20 group-hover:opacity-100"
                    ></div>

                    <div
                        class="relative transform-gpu overflow-hidden rounded-[2rem] border border-white/10 bg-[#0A0A0A] shadow-[0_0_50px_-12px_rgba(0,0,0,1)] ring-1 ring-white/5 transition-transform duration-700 ease-out sm:hover:-translate-y-4 sm:hover:rotate-x-2 sm:hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,1)]"
                    >
                        <!-- Mockup Top Bar -->
                        <div
                            class="flex h-14 items-center border-b border-white/5 bg-white/[0.02] px-6 backdrop-blur-md"
                        >
                            <div class="flex gap-2">
                                <div
                                    class="h-3 w-3 rounded-full bg-rose-500/80 shadow-[0_0_8px_rgba(244,63,94,0.6)]"
                                ></div>
                                <div
                                    class="h-3 w-3 rounded-full bg-amber-500/80 shadow-[0_0_8px_rgba(245,158,11,0.6)]"
                                ></div>
                                <div
                                    class="h-3 w-3 rounded-full bg-emerald-500/80 shadow-[0_0_8px_rgba(16,185,129,0.6)]"
                                ></div>
                            </div>
                            <div
                                class="mx-auto flex w-64 items-center justify-center gap-2 rounded-lg border border-white/5 bg-black/50 px-4 py-1.5 text-xs font-medium text-slate-400 shadow-inner"
                            >
                                <svg
                                    class="h-4 w-4 text-slate-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    />
                                </svg>
                                Search tasks...
                            </div>
                            <div class="w-16"></div>
                        </div>

                        <!-- Mockup Content -->
                        <div
                            class="relative flex h-[500px] flex-col gap-10 bg-gradient-to-br from-[#0F0F11] to-[#050505] p-6 text-left sm:p-10 md:flex-row"
                        >
                            <!-- Subtle grid background -->
                            <div
                                class="pointer-events-none absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz48L3N2Zz4=')] opacity-50"
                            ></div>

                            <!-- Mockup Sidebar -->
                            <div
                                class="relative z-10 hidden w-64 space-y-8 border-r border-white/5 pr-6 md:block"
                            >
                                <div>
                                    <div
                                        class="mb-4 text-xs font-semibold tracking-widest text-slate-500 uppercase"
                                    >
                                        Workspace
                                    </div>
                                    <div class="space-y-1">
                                        <div
                                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-indigo-500/20 bg-indigo-500/10 px-3 py-2 text-sm font-medium text-indigo-400 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                                                />
                                            </svg>
                                            Inbox
                                            <span
                                                class="ml-auto flex h-5 w-5 items-center justify-center rounded bg-indigo-500/20 text-[10px] text-indigo-300"
                                                >3</span
                                            >
                                        </div>
                                        <div
                                            class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition-colors hover:bg-white/5 hover:text-white"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                            Today
                                        </div>
                                        <div
                                            class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition-colors hover:bg-white/5 hover:text-white"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
                                                />
                                            </svg>
                                            Upcoming
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div
                                        class="mb-4 flex items-center justify-between text-xs font-semibold tracking-widest text-slate-500 uppercase"
                                    >
                                        Projects
                                        <svg
                                            class="h-3.5 w-3.5 cursor-pointer hover:text-white"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 4v16m8-8H4"
                                            />
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <div
                                            class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition-colors hover:bg-white/5 hover:text-white"
                                        >
                                            <div
                                                class="h-2.5 w-2.5 rounded-full bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.6)]"
                                            ></div>
                                            Design System
                                        </div>
                                        <div
                                            class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition-colors hover:bg-white/5 hover:text-white"
                                        >
                                            <div
                                                class="h-2.5 w-2.5 rounded-full bg-fuchsia-500 shadow-[0_0_8px_rgba(217,70,239,0.6)]"
                                            ></div>
                                            Launch V2
                                        </div>
                                        <div
                                            class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition-colors hover:bg-white/5 hover:text-white"
                                        >
                                            <div
                                                class="h-2.5 w-2.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.6)]"
                                            ></div>
                                            Marketing Assets
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Mockup Main Content -->
                            <div class="relative z-10 flex flex-1 flex-col">
                                <div
                                    class="mb-8 flex items-center justify-between border-b border-white/5 pb-4"
                                >
                                    <h3
                                        class="flex items-center gap-3 text-2xl font-bold text-white"
                                    >
                                        Inbox
                                        <span
                                            class="rounded bg-white/10 px-2 py-0.5 text-xs font-medium text-slate-300"
                                            >3 tasks</span
                                        >
                                    </h3>
                                    <div class="flex items-center gap-2">
                                        <div class="flex -space-x-2">
                                            <img
                                                class="h-7 w-7 rounded-full border-2 border-[#0F0F11]"
                                                src="https://i.pravatar.cc/150?u=a04258114e29026702d"
                                                alt=""
                                            />
                                            <img
                                                class="h-7 w-7 rounded-full border-2 border-[#0F0F11]"
                                                src="https://i.pravatar.cc/150?u=a042581f4e29026704d"
                                                alt=""
                                            />
                                        </div>
                                        <button
                                            class="ml-2 rounded-md bg-white/5 p-1.5 text-slate-400 transition-colors hover:bg-white/10 hover:text-white"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 4v16m8-8H4"
                                                />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div
                                    class="custom-scrollbar space-y-3 overflow-y-auto pr-2"
                                >
                                    <div
                                        class="group/task flex cursor-pointer items-start gap-4 rounded-xl border border-white/5 bg-white/3 p-4 transition-all hover:border-white/20 hover:bg-white/6 hover:shadow-lg hover:shadow-black/50"
                                    >
                                        <div
                                            class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-white/20 bg-black/20 text-transparent transition-colors hover:border-indigo-500 hover:text-indigo-500"
                                        >
                                            <svg
                                                class="h-3.5 w-3.5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="3"
                                                    d="M5 13l4 4L19 7"
                                                />
                                            </svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div
                                                class="truncate text-base font-semibold text-slate-200 transition-colors group-hover/task:text-indigo-400"
                                            >
                                                Review component architectural
                                                patterns
                                            </div>
                                            <div
                                                class="mt-2.5 flex items-center gap-3 text-xs text-slate-500"
                                            >
                                                <span
                                                    class="blur-0 flex items-center gap-1 rounded border border-rose-500/30 bg-rose-500/10 px-2 py-0.5 font-medium text-rose-400"
                                                >
                                                    <div
                                                        class="h-1.5 w-1.5 rounded-full bg-rose-400"
                                                    ></div>
                                                    High
                                                </span>
                                                <span
                                                    class="flex items-center gap-1 transition-colors hover:text-slate-300"
                                                >
                                                    <svg
                                                        class="h-3.5 w-3.5"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                                                        />
                                                    </svg>
                                                    Engineering
                                                </span>
                                                <span
                                                    class="ml-auto font-medium text-slate-400"
                                                    >Today</span
                                                >
                                            </div>
                                        </div>
                                        <img
                                            class="h-6 w-6 rounded-full border border-white/10 opacity-0 transition-opacity group-hover/task:opacity-100"
                                            src="https://i.pravatar.cc/150?u=a042581f4e29026704d"
                                            alt=""
                                        />
                                    </div>

                                    <div
                                        class="group/task flex cursor-pointer items-start gap-4 rounded-xl border border-white/5 bg-white/3 p-4 transition-all hover:border-white/20 hover:bg-white/6 hover:shadow-lg hover:shadow-black/50"
                                    >
                                        <div
                                            class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-white/20 bg-black/20 text-transparent transition-colors hover:border-indigo-500 hover:text-indigo-500"
                                        >
                                            <svg
                                                class="h-3.5 w-3.5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="3"
                                                    d="M5 13l4 4L19 7"
                                                />
                                            </svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div
                                                class="truncate text-base font-semibold text-slate-200 transition-colors group-hover/task:text-white"
                                            >
                                                Finalize marketing assets for
                                                landing page
                                            </div>
                                            <div
                                                class="mt-2.5 flex items-center gap-3 text-xs text-slate-500"
                                            >
                                                <span
                                                    class="blur-0 flex items-center gap-1 rounded border border-amber-500/30 bg-amber-500/10 px-2 py-0.5 font-medium text-amber-500"
                                                >
                                                    <div
                                                        class="h-1.5 w-1.5 rounded-full bg-amber-400"
                                                    ></div>
                                                    Medium
                                                </span>
                                                <span
                                                    class="flex items-center gap-1 transition-colors hover:text-slate-300"
                                                >
                                                    <svg
                                                        class="h-3.5 w-3.5"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                                                        />
                                                    </svg>
                                                    Marketing
                                                </span>
                                                <span
                                                    class="ml-auto text-slate-500"
                                                    >Tomorrow</span
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="group/task relative flex items-start gap-4 rounded-xl border border-indigo-500/30 bg-indigo-500/5 p-4 shadow-[0_0_15px_rgba(99,102,241,0.1)]"
                                    >
                                        <div
                                            class="absolute top-1/2 -left-px h-8 w-[2px] -translate-y-1/2 rounded-r bg-indigo-500 shadow-[0_0_8px_rgba(99,102,241,0.8)]"
                                        ></div>
                                        <div
                                            class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-md border border-indigo-500 bg-indigo-500 text-white shadow-[0_0_10px_rgba(99,102,241,0.5)]"
                                        >
                                            <svg
                                                class="h-3.5 w-3.5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="3"
                                                    d="M5 13l4 4L19 7"
                                                />
                                            </svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div
                                                class="truncate text-base font-semibold text-slate-400 line-through"
                                            >
                                                Standup meeting with the team
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features Grid -->
                <div id="features" class="relative z-10 mt-40 w-full text-left">
                    <div class="mb-20 text-center">
                        <div
                            class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/5 bg-white/[0.02] px-3 py-1 text-xs font-semibold tracking-widest text-slate-400 uppercase backdrop-blur-md"
                        >
                            Features
                        </div>
                        <h2
                            class="mb-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl"
                        >
                            Everything you need.<br />
                            <span class="text-slate-500"
                                >Nothing you don't.</span
                            >
                        </h2>
                        <p class="mx-auto max-w-2xl text-lg text-slate-400">
                            A carefully curated set of tools designed to keep
                            you in the flow state. Built for speed,
                            keyboard-first, and beautifully simple.
                        </p>
                    </div>

                    <div
                        class="grid auto-rows-[300px] grid-cols-1 gap-6 md:grid-cols-12"
                    >
                        <!-- Card 1 (Large) -->
                        <div
                            class="group relative flex flex-col justify-end overflow-hidden rounded-3xl border border-white/10 bg-[#0A0A0A] p-8 transition-all hover:border-indigo-500/30 hover:shadow-[0_0_30px_-5px_rgba(99,102,241,0.2)] md:col-span-8"
                        >
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                            ></div>

                            <!-- Visual element -->
                            <div
                                class="absolute -top-10 -right-10 flex h-64 w-80 rotate-12 flex-col gap-3 rounded-2xl border border-white/5 bg-white/[0.02] p-4 shadow-2xl backdrop-blur-xl transition-transform duration-700 group-hover:-translate-x-4 group-hover:translate-y-4"
                            >
                                <div
                                    class="h-2 w-1/3 rounded bg-white/10"
                                ></div>
                                <div
                                    class="flex h-10 w-full items-center rounded-lg border border-indigo-500/30 bg-indigo-500/20 px-4"
                                >
                                    <div
                                        class="h-2.5 w-1/2 rounded bg-indigo-400"
                                    ></div>
                                </div>
                                <div
                                    class="flex h-10 w-full items-center rounded-lg border border-white/5 bg-white/5 px-4"
                                >
                                    <div
                                        class="h-2 w-2/3 rounded bg-white/20"
                                    ></div>
                                </div>
                            </div>

                            <div class="relative z-10 max-w-md">
                                <div
                                    class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-indigo-500/20 bg-indigo-500/10 text-indigo-400"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"
                                        />
                                    </svg>
                                </div>
                                <h3
                                    class="mb-2 text-2xl font-bold text-white transition-colors group-hover:text-indigo-400"
                                >
                                    Lightning Fast
                                </h3>
                                <p class="leading-relaxed text-slate-400">
                                    Built on a modern stack, TaskFlow responds
                                    instantly. No spinners, no waiting. Just
                                    pure productivity designed for keyboard
                                    warriors.
                                </p>
                            </div>
                        </div>

                        <!-- Card 2 (Small) -->
                        <div
                            class="group relative flex flex-col justify-end overflow-hidden rounded-3xl border border-white/10 bg-[#0A0A0A] p-8 transition-all hover:border-fuchsia-500/30 hover:shadow-[0_0_30px_-5px_rgba(217,70,239,0.2)] md:col-span-4"
                        >
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-fuchsia-500/10 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                            ></div>

                            <div
                                class="absolute -top-4 -right-4 text-fuchsia-500/5 transition-transform duration-500 group-hover:scale-110 group-hover:text-fuchsia-500/10"
                            >
                                <svg
                                    class="h-48 w-48"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                    />
                                </svg>
                            </div>

                            <div class="relative z-10">
                                <div
                                    class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-fuchsia-500/20 bg-fuchsia-500/10 text-fuchsia-400"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                        />
                                    </svg>
                                </div>
                                <h3
                                    class="mb-2 text-xl font-bold text-white transition-colors group-hover:text-fuchsia-400"
                                >
                                    Multi-player
                                </h3>
                                <p
                                    class="text-sm leading-relaxed text-slate-400"
                                >
                                    Collaborate in real-time with your team. See
                                    changes as they happen.
                                </p>
                            </div>
                        </div>

                        <!-- Card 3 (Small) -->
                        <div
                            class="group relative flex flex-col justify-end overflow-hidden rounded-3xl border border-white/10 bg-[#0A0A0A] p-8 transition-all hover:border-emerald-500/30 hover:shadow-[0_0_30px_-5px_rgba(16,185,129,0.2)] md:col-span-4"
                        >
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                            ></div>

                            <div
                                class="absolute -top-4 -right-4 text-emerald-500/5 transition-transform duration-500 group-hover:scale-110 group-hover:text-emerald-500/10"
                            >
                                <svg
                                    class="h-48 w-48"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                    />
                                </svg>
                            </div>

                            <div class="relative z-10">
                                <div
                                    class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-emerald-400"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                        />
                                    </svg>
                                </div>
                                <h3
                                    class="mb-2 text-xl font-bold text-white transition-colors group-hover:text-emerald-400"
                                >
                                    Secure by default
                                </h3>
                                <p
                                    class="text-sm leading-relaxed text-slate-400"
                                >
                                    Enterprise-grade security built directly
                                    into the core platform.
                                </p>
                            </div>
                        </div>

                        <!-- Card 4 (Large) -->
                        <div
                            class="group relative flex flex-col justify-end overflow-hidden rounded-3xl border border-white/10 bg-[#0A0A0A] p-8 transition-all hover:border-rose-500/30 hover:shadow-[0_0_30px_-5px_rgba(244,63,94,0.2)] md:col-span-8"
                        >
                            <div
                                class="absolute inset-0 bg-gradient-to-tl from-rose-500/10 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                            ></div>

                            <!-- Visual element -->
                            <div
                                class="absolute -top-8 -right-8 flex h-64 w-80 -rotate-6 items-center justify-center rounded-2xl border border-white/5 bg-[#141414] p-6 shadow-2xl transition-transform duration-700 group-hover:-translate-x-2 group-hover:translate-y-2"
                            >
                                <div
                                    class="relative flex h-full w-full items-center justify-center rounded-xl border border-white/10 bg-gradient-to-br from-rose-500/5 to-transparent"
                                >
                                    <div
                                        class="absolute inset-0 flex items-center justify-center"
                                    >
                                        <div
                                            class="h-24 w-24 animate-[spin_10s_linear_infinite] rounded-full border border-rose-500/30"
                                        ></div>
                                        <div
                                            class="absolute h-16 w-16 animate-[spin_7s_linear_infinite_reverse] rounded-full border border-rose-500/20"
                                        ></div>
                                    </div>
                                    <svg
                                        class="h-10 w-10 text-rose-500/50"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1"
                                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"
                                        />
                                    </svg>
                                </div>
                            </div>

                            <div class="relative z-10 max-w-md">
                                <div
                                    class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-rose-500/20 bg-rose-500/10 text-rose-400"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"
                                        />
                                    </svg>
                                </div>
                                <h3
                                    class="mb-2 text-2xl font-bold text-white transition-colors group-hover:text-rose-400"
                                >
                                    Smart Workflows
                                </h3>
                                <p class="leading-relaxed text-slate-400">
                                    Automate your routine. Let TaskFlow handle
                                    the organization so you can focus on
                                    executing the work with AI-powered
                                    suggestions.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer
                class="mt-32 flex flex-col items-center border-t border-white/10 py-12 text-center text-sm text-slate-500"
            >
                <p>&copy; 2026 TaskFlow Inc. All rights reserved.</p>
            </footer>
        </div>
    </div>
</template>
