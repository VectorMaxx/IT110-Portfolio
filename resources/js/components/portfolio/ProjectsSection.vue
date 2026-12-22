<script setup lang="ts">
import ProjectCard from '@/components/portfolio/ProjectCard.vue';
import SectionHeading from '@/components/portfolio/SectionHeading.vue';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <section id="projects" class="scroll-mt-8">
        <SectionHeading>Featured Projects</SectionHeading>

        <p
            v-if="projects.length === 0"
            class="mt-8 text-center text-space-muted"
        >
            No projects here yet. Please check back soon.
        </p>

        <ul v-else class="mt-9 flex flex-wrap justify-center gap-5">
            <li
                v-for="project in projects"
                :key="project.id"
                class="w-full sm:w-[calc(50%-0.625rem)] lg:w-[calc(33.333%-0.834rem)]"
                :class="{ 'xl:w-[calc(25%-0.9375rem)]': projects.length > 3 }"
            >
                <ProjectCard :project="project" />
            </li>
        </ul>
    </section>
</template>
