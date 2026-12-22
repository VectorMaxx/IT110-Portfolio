<script setup lang="ts">
import SectionHeading from '@/components/portfolio/SectionHeading.vue';
import { skills } from '@/data/profile';
</script>

<template>
    <section id="skills" class="scroll-mt-8">
        <SectionHeading>Skills</SectionHeading>

        <ul class="mt-9 flex flex-wrap justify-center gap-4">
            <li
                v-for="skill in skills"
                :key="skill"
                class="space-panel w-full px-8 py-5 text-center text-lg sm:w-60"
            >
                {{ skill }}
            </li>
        </ul>
    </section>
</template>
