<script setup lang="ts">
import { skills } from '@/data/profile';
</script>

<template>
    <section id="skills" class="scroll-mt-20">
        <h2 class="text-3xl font-semibold tracking-tight">Skills</h2>

        <ul class="mt-6 divide-y border-y">
            <li v-for="skill in skills" :key="skill" class="py-5 text-lg">
                {{ skill }}
            </li>
        </ul>
    </section>
</template>
