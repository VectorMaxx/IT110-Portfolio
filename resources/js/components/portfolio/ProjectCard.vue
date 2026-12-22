<script setup lang="ts">
import { ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import ProjectArt from '@/components/portfolio/ProjectArt.vue';
import type { Project } from '@/types';

const props = defineProps<{
    project: Project;
}>();

// The category, then each technology: "PHP, MySQL" becomes two tags.
const tags = computed(() => [
    props.project.category,
    ...(props.project.technologies ?? '')
        .split(',')
        .map((technology) => technology.trim())
        .filter((technology) => technology !== ''),
]);
</script>

<template>
    <article class="space-panel flex h-full flex-col p-4">
        <ProjectArt :category="project.category" />

        <h3 class="mt-4 text-center text-xl font-medium break-words">
            {{ project.title }}
        </h3>
        <p
            class="mt-3 px-1 leading-relaxed break-words whitespace-pre-line text-space-muted"
        >
            {{ project.description }}
        </p>

        <ul class="mt-5 mb-6 flex flex-wrap justify-center gap-2">
            <li
                v-for="tag in tags"
                :key="tag"
                class="max-w-full rounded-md border border-glow/25 bg-glow/10 px-3.5 py-1 text-sm break-words"
            >
                {{ tag }}
            </li>
        </ul>

        <p v-if="project.project_url" class="mt-auto pb-1 text-center">
            <a
                :href="project.project_url"
                target="_blank"
                rel="noopener noreferrer"
                class="space-button space-button-bright space-button-small"
            >
                View Project
                <span class="sr-only">: {{ project.title }}</span>
                <ChevronRight class="size-4" aria-hidden="true" />
            </a>
        </p>
    </article>
</template>
