<script setup>
import { useI18n } from 'vue-i18n';

// One renderer for a table cell, shared by the resource index and the relation
// tables, so a mark means the same thing in both. Kept as a single root per
// branch: the caller owns the <td>.
defineProps({ column: Object, value: null });

const { t } = useI18n();

const badgeStyles = {
    accent: 'bg-accent/10 text-accent',
    ink: 'bg-ink text-bg',
    muted: 'bg-surface-2 text-ink-2',
};

function badgeClass(column, value) {
    return badgeStyles[column.colors?.[value]] ?? badgeStyles.muted;
}
</script>

<template>
    <span
        v-if="column.type === 'badge' && value != null"
        :class="['inline-flex rounded-full px-2 py-0.5 text-[0.72rem] font-medium', badgeClass(column, value)]"
    >{{ value }}</span>
    <svg
        v-else-if="column.type === 'boolean' && value"
        role="img" :aria-label="t('booleans.yes')"
        viewBox="0 0 24 24" class="h-4 w-4 text-accent" fill="none" stroke="currentColor" stroke-width="2.4"
    ><path d="m20 6-11 11-5-5" /></svg>
    <svg
        v-else-if="column.type === 'boolean' && value != null"
        role="img" :aria-label="t('booleans.no')"
        viewBox="0 0 24 24" class="h-4 w-4 text-ink-3" fill="none" stroke="currentColor" stroke-width="2.4"
    ><path d="M18 6 6 18M6 6l12 12" /></svg>
    <span v-else-if="column.type === 'boolean'" :aria-label="t('booleans.unknown')" class="text-ink-3">&mdash;</span>
    <component
        v-else-if="column.type === 'custom'"
        :is="column.tag"
        :value.prop="value"
        :column.prop="column"
    />
    <template v-else>{{ value }}</template>
</template>
