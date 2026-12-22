<script setup lang="ts">
import { ChevronRight } from '@lucide/vue';
import SectionHeading from '@/components/portfolio/SectionHeading.vue';
import { profile } from '@/data/profile';
</script>

<template>
    <section id="contact" class="scroll-mt-8 text-center">
        <SectionHeading>Contact</SectionHeading>

        <p class="mt-6 text-lg text-space-muted">
            {{
                profile.email
                    ? 'Send me an email or find me on GitHub.'
                    : 'You can find me on GitHub.'
            }}
        </p>
        <p class="mt-7 flex flex-col justify-center gap-4 sm:flex-row sm:gap-5">
            <a
                v-if="profile.email"
                :href="`mailto:${profile.email}`"
                class="space-button space-button-bright"
                >Email Me</a
            >
            <a
                :href="profile.github"
                target="_blank"
                rel="noopener noreferrer"
                class="space-button"
                :class="{ 'space-button-bright': !profile.email }"
            >
                Open GitHub
                <ChevronRight class="size-5" aria-hidden="true" />
            </a>
        </p>
    </section>
</template>
