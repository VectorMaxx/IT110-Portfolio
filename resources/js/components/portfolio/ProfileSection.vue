<script setup lang="ts">
import { profile } from '@/data/profile';
</script>

<template>
    <section class="-mt-px bg-hero text-hero-foreground">
        <div
            class="mx-auto grid max-w-5xl gap-8 px-5 py-16 sm:px-8 md:py-24 lg:grid-cols-[1.2fr_1fr] lg:items-end lg:gap-16"
        >
            <div>
                <h1
                    class="text-5xl leading-[0.95] font-semibold tracking-tight text-balance break-words sm:text-6xl lg:text-7xl"
                >
                    {{ profile.name }}
                </h1>
                <p v-if="profile.role" class="mt-5 text-lg text-hero-muted">
                    {{ profile.role }}
                </p>
            </div>

            <div>
                <p class="max-w-prose text-lg leading-relaxed text-pretty">
                    {{ profile.bio }}
                </p>
                <p
                    v-if="profile.email || profile.github"
                    class="mt-6 flex flex-wrap gap-x-6 gap-y-2 font-medium"
                >
                    <a
                        v-if="profile.email"
                        :href="`mailto:${profile.email}`"
                        class="underline decoration-hero-muted underline-offset-4 hover:decoration-current"
                        >Email me</a
                    >
                    <a
                        v-if="profile.github"
                        :href="profile.github"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="underline decoration-hero-muted underline-offset-4 hover:decoration-current"
                        >GitHub</a
                    >
                </p>
            </div>
        </div>
    </section>
</template>
