<script setup lang="ts">
import { ArrowUpRight } from '@lucide/vue';
import type { Project } from '@/types';

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <section id="projects" class="scroll-mt-20">
        <h2 class="text-3xl font-semibold tracking-tight">Projects</h2>

        <p v-if="projects.length === 0" class="mt-6 text-muted-foreground">
            No projects here yet. Please check back soon.
        </p>

        <ul v-else class="mt-6 divide-y border-y">
            <li
                v-for="project in projects"
                :key="project.id"
                class="grid gap-2 py-7 md:grid-cols-[10rem_1fr_auto] md:gap-8"
            >
                <p class="text-muted-foreground">{{ project.category }}</p>

                <div class="min-w-0">
                    <h3 class="text-xl font-semibold break-words">
                        {{ project.title }}
                    </h3>
                    <p
                        class="mt-2 max-w-prose leading-relaxed break-words whitespace-pre-line text-muted-foreground"
                    >
                        {{ project.description }}
                    </p>
                </div>

                <a
                    v-if="project.project_url"
                    :href="project.project_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 self-start py-1 font-medium text-primary underline-offset-4 hover:underline"
                >
                    Open project
                    <span class="sr-only">: {{ project.title }}</span>
                    <ArrowUpRight class="size-4" aria-hidden="true" />
                </a>
            </li>
        </ul>
    </section>
</template>
