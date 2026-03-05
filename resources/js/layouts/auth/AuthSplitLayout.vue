<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

const page = usePage();
const name = page.props.name;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative grid min-h-screen grid-cols-1 overflow-hidden bg-[#030303] font-sans text-slate-300 selection:bg-indigo-500/30 lg:grid-cols-2"
        style="font-family: 'Inter', sans-serif"
    >
        <!-- Left Side: Branding / Showcase -->
        <div
            class="relative hidden flex-col justify-between overflow-hidden border-r border-white/5 bg-[#0a0a0a] p-12 lg:flex"
        >
            <!-- Background Gradients -->
            <div
                class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            >
                <div
                    class="absolute top-[-10%] left-[-20%] h-[60vw] w-[60vw] rounded-full bg-indigo-600/10 blur-[120px]"
                ></div>
                <div
                    class="absolute right-[-10%] bottom-[-10%] h-[40vw] w-[40vw] rounded-full bg-fuchsia-600/10 blur-[120px]"
                ></div>
            </div>

            <!-- Logo -->
            <Link
                :href="home()"
                class="relative z-10 flex w-fit items-center gap-3 transition-opacity hover:opacity-80"
            >
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 via-purple-500 to-fuchsia-500 shadow-[0_0_20px_rgba(99,102,241,0.4)]"
                >
                    <AppLogoIcon class="size-5 fill-current text-white" />
                </div>
                <span class="text-xl font-bold tracking-tight text-white">{{
                    name || 'TaskFlow'
                }}</span>
            </Link>

            <!-- Testimonial/Showcase Area -->
            <div class="relative z-10 mb-12 max-w-lg">
                <div class="mb-8">
                    <svg
                        class="mb-6 h-10 w-10 text-indigo-500/50"
                        fill="currentColor"
                        viewBox="0 0 32 32"
                        aria-hidden="true"
                    >
                        <path
                            d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"
                        />
                    </svg>
                    <p class="text-3xl leading-tight font-medium text-white">
                        "This platform completely transformed how our team
                        works. By far the most intuitive and lightning-fast
                        issue tracker we've ever used."
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5 p-1"
                    >
                        <img
                            class="h-full w-full rounded-full object-cover"
                            src="https://i.pravatar.cc/150?u=a042581f4e29026704d"
                            alt="Avatar"
                        />
                    </div>
                    <div>
                        <div class="font-semibold text-white">Alex Chen</div>
                        <div class="text-sm text-slate-400">
                            VP of Engineering, Startup Inc
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Auth Form -->
        <div class="relative flex flex-col justify-center p-8 sm:p-12 lg:p-16">
            <div
                class="pointer-events-none absolute top-0 right-0 -z-10 h-full w-[30vw] overflow-hidden bg-linear-to-l from-indigo-500/2 to-transparent"
            ></div>

            <div
                class="relative z-10 mx-auto w-full max-w-sm sm:max-w-md lg:max-w-[420px]"
            >
                <!-- Mobile Logo -->
                <Link
                    :href="home()"
                    class="mb-12 flex w-fit items-center gap-3 transition-opacity hover:opacity-80 lg:hidden"
                >
                    <div
                        class="flex h-8 w-8 items-center justify-center rounded-xl bg-linear-to-br from-indigo-500 via-purple-500 to-fuchsia-500 shadow-[0_0_15px_rgba(99,102,241,0.3)]"
                    >
                        <AppLogoIcon class="size-4 fill-current text-white" />
                    </div>
                    <span class="text-lg font-bold tracking-tight text-white">{{
                        name || 'TaskFlow'
                    }}</span>
                </Link>

                <div class="mb-8 flex flex-col space-y-3 text-left">
                    <h1
                        v-if="title"
                        class="text-3xl font-semibold tracking-tight text-white"
                    >
                        {{ title }}
                    </h1>
                    <p v-if="description" class="text-base text-slate-400">
                        {{ description }}
                    </p>
                </div>

                <!-- Form Slot content wrapper with customized styling targets -->
                <div
                    class="[&>form]:space-y-5 [&>form>button]:w-full [&>form>button]:bg-white [&>form>button]:font-semibold [&>form>button]:text-black [&>form>button]:hover:bg-slate-200 [&>form>div>input]:border-white/10 [&>form>div>input]:bg-white/3 [&>form>div>input]:text-white [&>form>div>input:focus]:border-indigo-500 [&>form>div>input:focus]:ring-indigo-500/20 [&>form>div>label]:font-medium [&>form>div>label]:text-slate-300"
                >
                    <slot />
                </div>

                <p class="mt-8 text-center text-sm text-slate-500">
                    By proceeding, you agree to our
                    <a
                        href="#"
                        class="underline underline-offset-4 transition-colors hover:text-white"
                        >Terms of Service</a
                    >
                    and
                    <a
                        href="#"
                        class="underline underline-offset-4 transition-colors hover:text-white"
                        >Privacy Policy</a
                    >.
                </p>
            </div>
        </div>
    </div>
</template>
