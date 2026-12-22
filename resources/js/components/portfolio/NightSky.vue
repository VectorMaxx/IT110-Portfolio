<script setup lang="ts">
import { useResizeObserver } from '@vueuse/core';
import { ref } from 'vue';
import { drawNightSky } from '@/lib/nightSky';

const canvas = ref<HTMLCanvasElement | null>(null);

// Draw when the page opens, and again whenever its size changes.
useResizeObserver(canvas, () => {
    const hero = document.getElementById('home');

    if (canvas.value && hero) {
        drawNightSky(canvas.value, hero.offsetTop + hero.offsetHeight);
    }
});
</script>

<template>
    <canvas
        ref="canvas"
        class="pointer-events-none absolute inset-0 -z-10 size-full"
        aria-hidden="true"
    ></canvas>
</template>
