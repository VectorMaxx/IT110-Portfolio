<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { dashboard, home } from '@/routes';
import { index as projectsIndex } from '@/routes/projects';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

defineProps<{
    projectCount: number;
    latestProjects: Project[];
}>();

const user = computed(() => usePage().props.auth.user);
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col p-4 md:p-6">
        <template v-if="user.is_owner">
            <Heading
                :title="`Welcome, ${user.name}`"
                :description="
                    projectCount === 1
                        ? 'Your portfolio shows 1 project.'
                        : `Your portfolio shows ${projectCount} projects.`
                "
            />

            <div class="flex flex-wrap gap-2">
                <Button as-child>
                    <Link :href="projectsIndex()">Manage projects</Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="home()">View portfolio</Link>
                </Button>
            </div>

            <section v-if="latestProjects.length > 0" class="mt-10">
                <h2 class="font-medium">Latest projects</h2>
                <ul class="mt-3 divide-y rounded-lg border">
                    <li
                        v-for="project in latestProjects"
                        :key="project.id"
                        class="flex flex-wrap justify-between gap-x-6 gap-y-1 px-4 py-3"
                    >
                        <span class="min-w-0 break-words">{{
                            project.title
                        }}</span>
                        <span class="text-sm text-muted-foreground">{{
                            project.category
                        }}</span>
                    </li>
                </ul>
            </section>
        </template>

        <template v-else>
            <Heading
                title="This account can't manage projects"
                description="Only the portfolio owner can add, edit or delete projects."
            />
            <div>
                <Button variant="outline" as-child>
                    <Link :href="home()">View portfolio</Link>
                </Button>
            </div>
        </template>
    </div>
</template>
