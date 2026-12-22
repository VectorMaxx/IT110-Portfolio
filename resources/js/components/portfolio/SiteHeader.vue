<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Menu, UserRound, X } from '@lucide/vue';
import { ref } from 'vue';
import { profile } from '@/data/profile';
import { dashboard, login } from '@/routes';

const links = [
    { label: 'Home', href: '#home' },
    { label: 'About Me', href: '#about' },
    { label: 'Projects', href: '#projects' },
    { label: 'Skills', href: '#skills' },
    { label: 'Contact', href: '#contact' },
];

const menuOpen = ref(false);
</script>

<template>
    <header
        class="relative z-10 mx-auto flex max-w-7xl items-center gap-4 px-5 py-6 sm:px-8 md:justify-end md:gap-8"
    >
        <button
            type="button"
            class="-ml-2 rounded-lg p-2 md:hidden"
            :aria-expanded="menuOpen"
            aria-controls="portfolio-menu"
            @click="menuOpen = !menuOpen"
        >
            <X v-if="menuOpen" class="size-6" aria-hidden="true" />
            <Menu v-else class="size-6" aria-hidden="true" />
            <span class="sr-only">Menu</span>
        </button>

        <nav
            id="portfolio-menu"
            aria-label="Portfolio sections"
            class="absolute inset-x-5 top-full rounded-xl border border-glow/30 bg-space-panel p-2 md:static md:block md:border-0 md:bg-transparent md:p-0"
            :class="{ hidden: !menuOpen }"
        >
            <ul class="flex flex-col md:flex-row md:gap-6 lg:gap-10">
                <li v-for="(link, index) in links" :key="link.href">
                    <a
                        :href="link.href"
                        class="nav-link"
                        :class="{ 'nav-link-current': index === 0 }"
                        @click="menuOpen = false"
                        >{{ link.label }}</a
                    >
                </li>
            </ul>
        </nav>

        <Link
            :href="$page.props.auth.user ? dashboard() : login()"
            :title="$page.props.auth.user ? 'Dashboard' : 'Sign in'"
            class="ml-auto rounded-lg p-2 text-space-muted transition-colors hover:text-space-text md:ml-0"
        >
            <UserRound class="size-5 fill-current" aria-hidden="true" />
            <span class="sr-only">{{
                $page.props.auth.user ? 'Dashboard' : 'Sign in'
            }}</span>
        </Link>

        <img
            :src="profile.photo"
            :alt="profile.name"
            width="56"
            height="56"
            class="size-12 rounded-full object-cover ring-2 ring-glow/70 ring-offset-2 ring-offset-space md:size-14"
        />
    </header>
</template>
