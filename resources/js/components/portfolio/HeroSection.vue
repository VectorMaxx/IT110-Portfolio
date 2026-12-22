<script setup lang="ts">
import { ChevronRight } from '@lucide/vue';
import { profile, skills } from '@/data/profile';

const skillList = new Intl.ListFormat('en').format(skills);
</script>

<template>
    <section
        id="home"
        class="mx-auto max-w-5xl px-5 pt-14 pb-56 text-center sm:px-8 sm:pt-20 lg:pb-60"
    >
        <h1
            class="text-4xl leading-tight font-medium text-balance break-words sm:text-5xl lg:text-6xl"
        >
            Hi, I'm
            <span
                class="bg-linear-to-r from-[#45a3ff] to-glow-bright bg-clip-text text-transparent drop-shadow-[0_0_18px_rgb(61_155_255/0.45)]"
                >{{ profile.name }}</span
            >
        </h1>
        <p
            v-if="profile.role"
            class="mt-4 text-2xl font-light tracking-wide sm:text-3xl"
        >
            {{ profile.role }}
        </p>
        <p class="mt-6 text-lg text-balance text-space-muted sm:text-xl">
            {{ skillList }}
        </p>

        <p class="mt-9 flex flex-col justify-center gap-4 sm:flex-row sm:gap-5">
            <a href="#projects" class="space-button space-button-bright">
                View Projects
                <ChevronRight class="size-5" aria-hidden="true" />
            </a>
            <a href="#contact" class="space-button">Contact Me</a>
        </p>
    </section>
</template>
