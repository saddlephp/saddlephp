<script setup>
import { useI18n } from 'vue-i18n';
import { useTheme } from '../support/useTheme';

const { t } = useI18n();

const { mode, setMode } = useTheme();
const options = [
    { value: 'light', label: t('theme.light') },
    { value: 'dark', label: t('theme.dark') },
    { value: 'system', label: t('theme.system') },
];
</script>

<template>
    <div class="flex gap-1 rounded-lg border border-line-2 p-0.5 text-xs">
        <button
            v-for="o in options"
            :key="o.value"
            type="button"
            class="flex-1 rounded-md px-2 py-1 transition"
            :class="mode === o.value ? 'bg-ink text-bg' : 'text-ink-2 hover:bg-surface-2'"
            @click="setMode(o.value)"
        >{{ o.label }}</button>
    </div>
</template>
