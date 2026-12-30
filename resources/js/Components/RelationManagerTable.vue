<script setup>
import { provide, reactive, ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import CellValue from './CellValue.vue';
import FormRenderer from './FormRenderer.vue';
import Modal from './Modal.vue';
import ConfirmDialog from './ConfirmDialog.vue';
import { flattenFields, isFileField } from '../support/flattenFields';

const props = defineProps({ relation: Object, base: String });
const { t } = useI18n();
const endpoint = `${props.base}/relations/${props.relation.key}`;

// Relation forms have their own picker endpoint: the fields belong to the
// relation manager's form, not to the parent resource's.
provide('saddleOptionsBase', `${endpoint}/options`);

const failed = ref(false);

async function getJson(url) {
    failed.value = false;
    try {
        const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
        if (res.ok) return await res.json();
    } catch {
        // Offline or not JSON: reported the same way as a refused request.
    }
    failed.value = true;

    return null;
}

// The page ships the first page of rows; later pages come from the relation's
// own endpoint, so paging one relation leaves its siblings alone.
const rows = ref(props.relation.rows);
let request = 0;

async function goTo(page) {
    const current = ++request;
    const data = await getJson(`${endpoint}?page=${page}`);
    if (data === null || current !== request) return;
    // Deleting the last row of the last page leaves that page empty.
    if (!data.rows.data.length && page > data.rows.last_page) return goTo(data.rows.last_page);
    rows.value = data.rows;
}

// A create, edit or delete reloads the page props, which hold page one again.
// Stay on the page the user was looking at.
watch(() => props.relation.rows, (fresh) => {
    const page = rows.value.current_page;
    if (page > 1) return goTo(page);
    request++;
    rows.value = fresh;
});

const editing = ref(null); // null | 'create' | record id
const editingTitle = ref('');
const deleting = ref(null);

// The create schema is delivered with the page; the edit schema is fetched per
// record (so bound values and per-record field metadata are correct). Both
// share the same field NAMES, so one form object drives both.
const fields = ref(props.relation.createForm);
const leaves = () => flattenFields(fields.value);

const blank = Object.fromEntries(
    flattenFields(props.relation.createForm).map((f) => [f.name, isFileField(f) ? null : f.value]),
);
const form = useForm({ ...blank });

const touchedFiles = reactive(new Set());
form.__touchFile = (name) => touchedFiles.add(name);
// See Edit.vue: Inertia sends FormData once a File is present and does not spoof
// the verb, and PHP only parses multipart on POST. Update has to go out as a
// POST carrying _method or the request arrives empty.
const isUploading = () => leaves().some((f) => isFileField(f) && form[f.name] instanceof File);

form.transform((data) => {
    const out = { ...data };
    for (const f of leaves()) {
        if (isFileField(f) && out[f.name] === null && !touchedFiles.has(f.name)) delete out[f.name];
    }
    if (editing.value !== 'create' && isUploading()) {
        out._method = 'put';
    }
    return out;
});

function load(schema) {
    fields.value = schema;
    touchedFiles.clear();
    for (const f of flattenFields(schema)) form[f.name] = isFileField(f) ? null : f.value;
    form.clearErrors();
}

function startCreate() {
    load(props.relation.createForm);
    editing.value = 'create';
}

async function startEdit(row) {
    const data = await getJson(`${endpoint}/${row.id}/edit`);
    if (data === null) return;
    load(data.fields);
    editingTitle.value = data.record.title;
    editing.value = row.id;
}

function submit() {
    const opts = { preserveScroll: true, onSuccess: () => (editing.value = null) };

    if (editing.value === 'create') {
        form.post(endpoint, opts);

        return;
    }

    const url = `${endpoint}/${editing.value}`;

    isUploading() ? form.post(url, opts) : form.put(url, opts);
}

function destroy() {
    router.delete(`${endpoint}/${deleting.value.id}`, {
        preserveScroll: true,
        onFinish: () => (deleting.value = null),
    });
}
</script>

<template>
    <section class="rounded-xl border border-line p-5">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="text-sm font-semibold">{{ relation.label }}</h3>
            <button
                v-if="relation.canCreate"
                type="button"
                class="rounded-lg bg-accent px-3 py-1.5 text-xs font-medium text-white"
                @click="startCreate"
            >{{ t('actions.create', { resource: relation.singularLabel.toLowerCase() }) }}</button>
        </div>

        <p v-if="failed" role="alert" class="mb-3 text-xs text-accent">{{ t('errors.load') }}</p>

        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line text-left text-xs text-ink-3">
                    <th v-for="col in relation.columns" :key="col.name" class="px-2 py-2">{{ col.label }}</th>
                    <th class="px-2 py-2"></th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="row in rows.data" :key="row.id" class="border-b border-line/60">
                    <td v-for="col in relation.columns" :key="col.name" class="px-2 py-2"><CellValue :column="col" :value="row.cells[col.name]" /></td>
                    <td class="whitespace-nowrap px-2 py-2 text-right">
                        <button v-if="row.can.update" type="button" class="text-ink-2 hover:text-ink" @click="startEdit(row)">{{ t('rows.edit') }}</button>
                        <button v-if="row.can.delete" type="button" class="ml-3 text-accent" @click="deleting = row">{{ t('rows.delete') }}</button>
                    </td>
                </tr>
                <tr v-if="rows.data.length === 0">
                    <td :colspan="relation.columns.length + 1" class="px-2 py-4 text-center text-ink-3">{{ t('index.empty') }}</td>
                </tr>
            </tbody>
        </table>
        </div>

        <div v-if="rows.last_page > 1" class="mt-3 flex items-center justify-between text-xs text-ink-3">
            <span>{{ rows.from }}&#x2013;{{ rows.to }} / {{ rows.total }}</span>
            <div class="flex gap-1">
                <button
                    type="button"
                    class="rounded border border-line bg-bg px-2 py-1 disabled:opacity-40"
                    :aria-label="t('pagination.previous')"
                    :disabled="rows.current_page <= 1"
                    @click="goTo(rows.current_page - 1)"
                >&#x2039;</button>
                <button
                    type="button"
                    class="rounded border border-line bg-bg px-2 py-1 disabled:opacity-40"
                    :aria-label="t('pagination.next')"
                    :disabled="rows.current_page >= rows.last_page"
                    @click="goTo(rows.current_page + 1)"
                >&#x203A;</button>
            </div>
        </div>

        <Modal
            v-if="editing !== null"
            :title="editing === 'create' ? t('actions.create', { resource: relation.singularLabel.toLowerCase() }) : t('actions.edit_record', { title: editingTitle })"
            @close="editing = null"
        >
            <form @submit.prevent="submit">
                <FormRenderer :fields="fields" :form="form" />
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-5 w-full rounded-lg bg-accent px-4 py-2 text-sm font-medium text-white disabled:opacity-60"
                >{{ t('actions.save') }}</button>
            </form>
        </Modal>

        <ConfirmDialog v-if="deleting" :title="t('confirm.delete', { title: deleting.title })" @confirm="destroy" @cancel="deleting = null" />
    </section>
</template>
