<script setup lang="ts">
import SectionHeading from '@/components/portfolio/SectionHeading.vue';
import { profile } from '@/data/profile';
</script>

<template>
    <section id="about" class="scroll-mt-8">
        <SectionHeading>About Me</SectionHeading>

        <div
            class="space-panel mx-auto mt-9 flex max-w-3xl flex-col items-center gap-6 p-6 text-center sm:flex-row sm:gap-10 sm:p-8 sm:text-left"
        >
            <img
                :src="profile.photo"
                alt=""
                width="160"
                height="160"
                class="size-40 shrink-0 rounded-xl object-cover ring-1 ring-glow/50"
            />
            <div>
                <h3 class="text-2xl font-medium">{{ profile.name }}</h3>
                <p
                    class="mt-3 text-lg leading-relaxed text-pretty text-space-muted"
                >
                    {{ profile.bio }}
                </p>
            </div>
        </div>
    </section>
</template>
