<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import ProjectForm from '@/components/projects/ProjectForm.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { destroy, index } from '@/routes/projects';
import type { Project } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: index() }],
    },
});

defineProps<{
    projects: Project[];
    categories: string[];
}>();

// Add and Edit share one dialog. `selected` is null when adding.
const formOpen = ref(false);
const deleteOpen = ref(false);
const deleting = ref(false);
const selected = ref<Project | null>(null);

function openForm(project: Project | null): void {
    selected.value = project;
    formOpen.value = true;
}

function openDelete(project: Project): void {
    selected.value = project;
    deleteOpen.value = true;
}

function deleteProject(): void {
    if (!selected.value) {
        return;
    }

    router.delete(destroy.url(selected.value.id), {
        preserveScroll: true,
        onStart: () => (deleting.value = true),
        onSuccess: () => (deleteOpen.value = false),
        onFinish: () => (deleting.value = false),
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-1 flex-col p-4 md:p-6">
        <div class="flex flex-wrap items-start justify-between gap-x-6">
            <Heading
                title="Manage Projects"
                description="Changes here appear on your public portfolio."
            />
            <Button class="mb-8" @click="openForm(null)">
                <Plus aria-hidden="true" />
                Add project
            </Button>
        </div>

        <div
            v-if="projects.length === 0"
            class="rounded-lg border border-dashed px-6 py-12 text-center"
        >
            <p class="font-medium">You haven't added any projects yet.</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Add your first one and it will show on your portfolio.
            </p>
        </div>

        <ul v-else class="divide-y rounded-lg border">
            <li
                v-for="project in projects"
                :key="project.id"
                class="flex flex-col gap-4 p-4 sm:flex-row sm:items-start sm:justify-between sm:gap-8"
            >
                <div class="min-w-0">
                    <h2 class="font-medium break-words">{{ project.title }}</h2>
                    <p class="mt-0.5 text-sm text-muted-foreground">
                        {{
                            [project.category, project.technologies]
                                .filter(Boolean)
                                .join(', ')
                        }}
                    </p>
                    <p class="mt-2 line-clamp-2 max-w-prose text-sm">
                        {{ project.description }}
                    </p>
                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-2 block truncate text-sm text-primary underline-offset-4 hover:underline"
                        >{{ project.project_url }}</a
                    >
                </div>

                <div class="flex shrink-0 gap-2">
                    <Button
                        variant="outline"
                        size="sm"
                        :aria-label="`Edit ${project.title}`"
                        @click="openForm(project)"
                    >
                        <Pencil aria-hidden="true" />
                        Edit
                    </Button>
                    <Button
                        variant="outline"
                        size="sm"
                        :aria-label="`Delete ${project.title}`"
                        @click="openDelete(project)"
                    >
                        <Trash2 aria-hidden="true" />
                        Delete
                    </Button>
                </div>
            </li>
        </ul>
    </div>

    <Dialog v-model:open="formOpen">
        <DialogContent class="max-h-[90dvh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle>
                    {{ selected ? 'Edit project' : 'Add project' }}
                </DialogTitle>
                <DialogDescription>
                    Visitors will see these details on your portfolio.
                </DialogDescription>
            </DialogHeader>

            <ProjectForm
                :project="selected"
                :categories="categories"
                @saved="formOpen = false"
                @cancel="formOpen = false"
            />
        </DialogContent>
    </Dialog>

    <Dialog v-model:open="deleteOpen">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Delete this project?</DialogTitle>
                <DialogDescription class="break-words">
                    "{{ selected?.title }}" will be removed from your portfolio.
                    You can't undo this.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2">
                <Button variant="secondary" @click="deleteOpen = false">
                    Cancel
                </Button>
                <Button
                    variant="destructive"
                    :disabled="deleting"
                    @click="deleteProject"
                >
                    Delete project
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
