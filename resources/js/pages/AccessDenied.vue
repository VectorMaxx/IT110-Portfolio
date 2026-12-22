<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { home } from '@/routes';
</script>

<template>
    <Head title="Access denied" />

    <div class="flex flex-1 flex-col p-4 md:p-6">
        <Heading
            title="You can't open this page"
            description="Only the portfolio owner can manage projects. To continue, log out and sign in with the owner account."
        />
        <div>
            <Button variant="outline" as-child>
                <Link :href="home()">View portfolio</Link>
            </Button>
        </div>
    </div>
</template>
