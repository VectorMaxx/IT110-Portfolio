<script setup lang="ts">
import { useId } from 'vue';

// A decorative drawing for each project category.
defineProps<{
    category: string;
}>();

const id = useId();
</script>

<template>
    <svg
        viewBox="0 0 320 150"
        class="w-full rounded-lg border border-glow/25"
        :class="{
            'text-[#c4a6ff]': category === 'UI/UX Design',
            'text-[#ffb15c]': category === 'Game',
            'text-[#7ccbff]': !['UI/UX Design', 'Game'].includes(category),
        }"
        fill="none"
        stroke="currentColor"
        stroke-width="1.4"
        stroke-linejoin="round"
        stroke-linecap="round"
        aria-hidden="true"
    >
        <defs>
            <radialGradient :id="`${id}-light`">
                <stop
                    offset="0"
                    stop-color="currentColor"
                    stop-opacity="0.75"
                />
                <stop
                    offset="0.35"
                    stop-color="currentColor"
                    stop-opacity="0.22"
                />
                <stop offset="1" stop-color="currentColor" stop-opacity="0" />
            </radialGradient>
            <linearGradient :id="`${id}-screen`" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#0f3f96" />
                <stop offset="1" stop-color="#051233" />
            </linearGradient>
        </defs>

        <rect width="320" height="150" fill="#040f29" stroke="none" />

        <!-- Game: a corridor with light at the end -->
        <template v-if="category === 'Game'">
            <ellipse
                cx="160"
                cy="72"
                rx="135"
                ry="85"
                :fill="`url(#${id}-light)`"
                stroke="none"
            />
            <g stroke="#6db7ff" stroke-opacity="0.75">
                <path
                    d="M0 -20 132 54M320 -20 188 54M0 172 132 92M320 172 188 92"
                />
                <path
                    d="M60 172 144 92M125 172 154 92M195 172 166 92M260 172 176 92"
                    stroke-opacity="0.4"
                />
                <path
                    d="M22 142H298M56 120H264M90 104H230"
                    stroke-opacity="0.35"
                />
                <path d="M72 128V20M248 128V20" />
                <path d="M99 112V35M221 112V35M118 101V46M202 101V46" />
            </g>
            <rect
                x="132"
                y="54"
                width="56"
                height="38"
                fill="#fff1d6"
                fill-opacity="0.85"
                stroke="none"
            />
            <path
                d="M160 40v-16M182 48l12-14M138 48l-12-14M196 72h22M124 72h-22"
                stroke-opacity="0.8"
            />
            <!-- The player, walking toward the light -->
            <path
                d="M155 71a5 5 0 1 1 10 0 5 5 0 0 1-10 0M152 98l1-17q7-6 14 0l1 17"
                fill="#0a1734"
                stroke="#0a1734"
            />
            <g fill="currentColor" stroke="none">
                <circle cx="86" cy="60" r="2.5" />
                <circle cx="234" cy="60" r="2.5" />
                <circle cx="53" cy="52" r="3.2" />
                <circle cx="267" cy="52" r="3.2" />
            </g>
        </template>

        <!-- UI/UX Design: a page layout and a curve being drawn -->
        <template v-else-if="category === 'UI/UX Design'">
            <ellipse
                cx="160"
                cy="40"
                rx="190"
                ry="95"
                :fill="`url(#${id}-light)`"
                stroke="none"
            />
            <g :fill="`url(#${id}-screen)`">
                <rect x="46" y="22" width="134" height="106" rx="6" />
                <rect x="222" y="40" width="50" height="88" rx="7" />
            </g>
            <g stroke-opacity="0.65">
                <path d="M46 38H180M56 30h16M136 30h8M150 30h8M164 30h8" />
                <path d="M58 52h50M58 61h36M58 70h42" />
                <rect x="58" y="78" width="26" height="9" rx="4.5" />
                <rect x="122" y="50" width="46" height="37" rx="3" />
                <path d="m122 80 14-13 10 9 7-6 15 14" />
                <rect x="58" y="97" width="32" height="21" rx="3" />
                <rect x="97" y="97" width="32" height="21" rx="3" />
                <rect x="136" y="97" width="32" height="21" rx="3" />
                <rect x="230" y="52" width="34" height="26" rx="3" />
                <path d="M230 87h34M230 95h24M230 103h29M242 121h10" />
            </g>
            <path
                d="M30 118C96 142 128 8 200 44s54 88 102 26"
                stroke="#8be9ff"
                stroke-width="2"
            />
            <path d="M152 20 248 68" stroke="#8be9ff" stroke-opacity="0.7" />
            <g fill="#040f29" stroke="#8be9ff">
                <rect x="196" y="40" width="8" height="8" />
                <circle cx="152" cy="20" r="3.5" />
                <circle cx="248" cy="68" r="3.5" />
                <rect x="26" y="114" width="8" height="8" />
                <rect x="298" y="66" width="8" height="8" />
            </g>
        </template>

        <!-- Mobile App: three phones -->
        <template v-else-if="category === 'Mobile App'">
            <ellipse
                cx="160"
                cy="80"
                rx="140"
                ry="80"
                :fill="`url(#${id}-light)`"
                stroke="none"
            />
            <g :fill="`url(#${id}-screen)`">
                <rect x="78" y="36" width="50" height="92" rx="8" />
                <rect x="192" y="36" width="50" height="92" rx="8" />
                <rect x="129" y="18" width="62" height="116" rx="10" />
            </g>
            <g stroke-opacity="0.65">
                <path d="M86 50h26M86 60h34M86 70h30M86 80h34M200 50h34" />
                <rect x="200" y="60" width="34" height="24" rx="3" />
                <path d="M200 94h34M200 103h22M152 26h16M139 74h42M139 83h30" />
                <rect x="139" y="36" width="42" height="29" rx="4" />
                <rect x="139" y="94" width="18" height="18" rx="4" />
                <rect x="163" y="94" width="18" height="18" rx="4" />
                <path d="M152 126h16" />
            </g>
        </template>

        <!-- Web App and Desktop App: a screen, with a tablet and phone for web -->
        <template
            v-else-if="category === 'Web App' || category === 'Desktop App'"
        >
            <ellipse
                cx="160"
                cy="70"
                rx="150"
                ry="80"
                :fill="`url(#${id}-light)`"
                stroke="none"
            />
            <rect
                x="86"
                y="16"
                width="148"
                height="92"
                rx="6"
                :fill="`url(#${id}-screen)`"
            />
            <path d="M150 108v14M170 108v14M130 124h60" />
            <g stroke-opacity="0.65">
                <path d="M86 32H234M96 24h2M103 24h2M110 24h2M124 24h72" />
                <path d="M98 45h52M98 54h38" />
                <rect x="98" y="62" width="28" height="10" rx="5" />
                <rect x="172" y="42" width="50" height="30" rx="3" />
                <rect x="98" y="81" width="36" height="17" rx="3" />
                <rect x="142" y="81" width="36" height="17" rx="3" />
                <rect x="186" y="81" width="36" height="17" rx="3" />
            </g>
            <template v-if="category === 'Web App'">
                <g :fill="`url(#${id}-screen)`">
                    <rect x="40" y="54" width="60" height="78" rx="6" />
                    <rect x="224" y="62" width="40" height="70" rx="7" />
                </g>
                <g stroke-opacity="0.65">
                    <rect x="48" y="63" width="44" height="24" rx="3" />
                    <path d="M48 96h44M48 104h30M48 112h38M48 120h22" />
                    <path d="M232 73h24M232 82h17" />
                    <rect x="232" y="90" width="24" height="17" rx="3" />
                    <path d="M232 115h24M240 125h8" />
                </g>
            </template>
        </template>

        <!-- Anything else: linked points of light -->
        <template v-else>
            <ellipse
                cx="160"
                cy="75"
                rx="150"
                ry="80"
                :fill="`url(#${id}-light)`"
                stroke="none"
            />
            <path
                d="M52 96 98 48 160 75 214 32 268 66 222 112 160 75 112 116 52 96M98 48 214 32M112 116l110-4"
                stroke-opacity="0.6"
            />
            <g :fill="`url(#${id}-screen)`">
                <circle cx="160" cy="75" r="13" />
                <circle cx="98" cy="48" r="7" />
                <circle cx="214" cy="32" r="7" />
                <circle cx="222" cy="112" r="7" />
                <circle cx="112" cy="116" r="7" />
                <circle cx="52" cy="96" r="5" />
                <circle cx="268" cy="66" r="5" />
            </g>
        </template>
    </svg>
</template>
