<script setup lang="ts">
import type { FormKitNode } from '@formkit/core';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { store, update } from '@/routes/projects';
import type { Project, ProjectInput } from '@/types';

const props = defineProps<{
    // The project being edited, or null when adding a new one.
    project: Project | null;
    categories: string[];
}>();

const emit = defineEmits<{
    saved: [];
    cancel: [];
}>();

const initialValues: ProjectInput = {
    title: props.project?.title ?? '',
    description: props.project?.description ?? '',
    category: props.project?.category ?? '',
    project_url: props.project?.project_url ?? '',
    technologies: props.project?.technologies ?? '',
};

const saving = ref(false);

// Send the form to Laravel.
function submit(data: ProjectInput, form?: FormKitNode): void {
    const options = {
        preserveScroll: true,
        onStart: () => (saving.value = true),
        onSuccess: () => emit('saved'),
        // Show Laravel's validation messages under the matching fields.
        onError: (errors: Record<string, string>) =>
            form?.setErrors([], errors),
        onFinish: () => (saving.value = false),
    };

    if (props.project) {
        router.put(update.url(props.project.id), data, options);
    } else {
        router.post(store.url(), data, options);
    }
}
</script>

<template>
    <FormKit
        type="form"
        :value="initialValues"
        :actions="false"
        :incomplete-message="false"
        form-class="grid gap-5"
        novalidate
        @submit="submit"
    >
        <FormKit
            type="text"
            name="title"
            label="Title"
            validation="required|length:0,255"
            :validation-messages="{
                required: 'Please enter a project title.',
                length: 'Please keep the title under 256 characters.',
            }"
        />
        <FormKit
            type="textarea"
            name="description"
            label="Description"
            rows="4"
            validation="required|length:0,2000"
            :validation-messages="{
                required: 'Please describe the project.',
                length: 'Please keep the description to 2,000 characters.',
            }"
        />
        <FormKit
            type="select"
            name="category"
            label="Category"
            placeholder="Choose a category"
            :options="categories"
            validation="required"
            :validation-messages="{ required: 'Please choose a category.' }"
        />
        <FormKit
            type="url"
            name="project_url"
            label="Project link"
            help="Optional. A live site or repository, starting with https://"
            validation="url"
            :validation-messages="{
                url: 'Please enter a full link that starts with http:// or https://.',
            }"
        />
        <FormKit
            type="text"
            name="technologies"
            label="Technologies"
            help="Optional. Separate them with commas, like PHP, MySQL"
            validation="length:0,255"
            :validation-messages="{
                length: 'Please keep the technologies under 256 characters.',
            }"
        />

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <Button type="button" variant="secondary" @click="emit('cancel')">
                Cancel
            </Button>
            <Button type="submit" :disabled="saving">
                {{ project ? 'Save changes' : 'Add project' }}
            </Button>
        </div>
    </FormKit>
</template>
