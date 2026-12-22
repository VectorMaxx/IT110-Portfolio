<template>
    <h2
        class="flex items-center justify-center gap-4 text-2xl font-light tracking-[0.08em] whitespace-nowrap sm:gap-6 sm:text-3xl"
    >
        <span
            class="relative h-px w-8 bg-linear-to-r from-transparent to-glow sm:w-32"
            aria-hidden="true"
        >
            <span
                class="absolute -top-0.5 right-0 size-1.25 rounded-full bg-glow-bright shadow-[0_0_10px_2px_var(--color-glow)]"
            ></span>
        </span>
        <slot />
        <span
            class="relative h-px w-8 bg-linear-to-l from-transparent to-glow sm:w-32"
            aria-hidden="true"
        >
            <span
                class="absolute -top-0.5 left-0 size-1.25 rounded-full bg-glow-bright shadow-[0_0_10px_2px_var(--color-glow)]"
            ></span>
        </span>
    </h2>
</template>
