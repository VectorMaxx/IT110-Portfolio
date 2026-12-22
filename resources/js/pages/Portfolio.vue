<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import ProfileSection from '@/components/portfolio/ProfileSection.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import { profile } from '@/data/profile';
import { dashboard, login } from '@/routes';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="Portfolio">
        <meta name="description" :content="profile.bio" />
    </Head>

    <header class="bg-hero text-hero-foreground">
        <div
            class="mx-auto flex max-w-5xl items-center justify-between gap-6 px-5 py-5 sm:px-8"
        >
            <nav aria-label="Portfolio sections" class="flex gap-6">
                <a
                    href="#skills"
                    class="py-1 underline-offset-4 hover:underline"
                    >Skills</a
                >
                <a
                    href="#projects"
                    class="py-1 underline-offset-4 hover:underline"
                    >Projects</a
                >
            </nav>

            <Link
                :href="$page.props.auth.user ? dashboard() : login()"
                class="py-1 underline-offset-4 hover:underline"
            >
                {{ $page.props.auth.user ? 'Dashboard' : 'Sign in' }}
            </Link>
        </div>
    </header>

    <main>
        <ProfileSection />

        <div class="mx-auto grid max-w-5xl gap-16 px-5 py-16 sm:px-8 md:gap-24">
            <SkillsSection />
            <ProjectsSection :projects="projects" />
        </div>
    </main>

    <footer class="border-t">
        <p
            class="mx-auto max-w-5xl px-5 py-8 text-sm text-muted-foreground sm:px-8"
        >
            {{ profile.name }}, {{ new Date().getFullYear() }}
        </p>
    </footer>
</template>
