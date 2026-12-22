import { defaultConfig } from '@formkit/vue';

// Styles for each part of a FormKit input, matched to the starter kit's inputs.
const sectionClasses: Record<string, string> = {
    outer: 'group/field grid gap-2',
    wrapper: 'grid gap-2',
    label: 'text-sm leading-none font-medium select-none',
    input: 'w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-2 text-base shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50 group-data-errors/field:border-red-600 group-data-invalid/field:border-red-600 md:text-sm dark:bg-input/30 dark:group-data-invalid/field:border-red-500 dark:group-data-errors/field:border-red-500',
    option: 'bg-background text-foreground',
    help: 'text-sm text-muted-foreground',
    messages: 'grid gap-1',
    message: 'text-sm text-red-600 dark:text-red-400',
};

export const formKitConfig = defaultConfig({
    config: {
        rootClasses: (section: string): Record<string, boolean> => ({
            [`formkit-${section}`]: true,
            [sectionClasses[section] ?? '']: section in sectionClasses,
        }),
    },
});
