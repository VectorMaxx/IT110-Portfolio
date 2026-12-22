<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AboutSection from '@/components/portfolio/AboutSection.vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import HeroSection from '@/components/portfolio/HeroSection.vue';
import NightSky from '@/components/portfolio/NightSky.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import SiteHeader from '@/components/portfolio/SiteHeader.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import { profile } from '@/data/profile';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="Portfolio">
        <meta name="description" :content="profile.bio" />
    </Head>

    <div class="portfolio relative isolate overflow-hidden">
        <NightSky />
        <SiteHeader />

        <main>
            <HeroSection />

            <div
                class="mx-auto grid max-w-7xl grid-cols-1 gap-20 px-5 pb-24 sm:px-8 md:gap-28"
            >
                <ProjectsSection :projects="projects" />
                <AboutSection />
                <SkillsSection />
                <ContactSection />
            </div>
        </main>

        <footer class="border-t border-glow/20">
            <div
                class="mx-auto flex max-w-7xl flex-wrap justify-between gap-4 px-5 py-8 text-sm text-space-muted sm:px-8"
            >
                <p>{{ profile.name }}, {{ new Date().getFullYear() }}</p>
                <a href="#home" class="underline-offset-4 hover:underline"
                    >Back to top</a
                >
            </div>
        </footer>
    </div>
</template>
