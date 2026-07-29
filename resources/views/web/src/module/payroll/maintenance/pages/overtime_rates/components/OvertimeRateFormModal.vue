<template>
    <Modal v-model:show="isModalVisible" dialogClass="max-w-lg transition-all duration-300 ease-in-out">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center">
                    <i class="fa fa-clock text-cyan-600 dark:text-cyan-400 text-sm"></i>
                </div>
                <span>{{ isEdit ? 'Edit Overtime Rate' : 'Create Overtime Rate' }}</span>
            </h3>
            <button type="button" @click="isModalVisible = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <i class="fa fa-times text-sm"></i>
            </button>
        </div>

        <form @submit.prevent="handleSubmit" class="px-6 py-6 space-y-4 text-left">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- OT Code -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                        OT Code <span class="text-rose-500">*</span>
                    </label>
                    <input
                        v-model="form.code"
                        type="text"
                        required
                        placeholder="e.g. OT01"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all font-mono"
                    />
                </div>

                <!-- Rate Multiplier -->
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                        Rate Multiplier <span class="text-rose-500">*</span>
                    </label>
                    <input
                        v-model="form.rate"
                        type="text"
                        required
                        placeholder="e.g. 1.25"
                        @keypress="onRateKeypress"
                        @input="onRateInput"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all font-mono"
                    />
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                    Description <span class="text-rose-500">*</span>
                </label>
                <input
                    v-model="form.desc"
                    type="text"
                    required
                    placeholder="e.g. Regular Overtime (125%)"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-900 dark:text-white outline-none focus:ring-1 focus:ring-cyan-500 transition-all"
                />
            </div>

            <!-- Transaction Class -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                    Transaction Class
                </label>
                <CSelect
                    v-model="form.tclass"
                    :options="transactionClasses || []"
                    placeholder="Select Transaction Class"
                    :searchable="true"
                    :clearable="true"
                />
            </div>

            <!-- Chart of Account -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                    Chart of Account
                </label>
                <CSelect
                    v-model="form.coadesc"
                    :options="coaList || []"
                    placeholder="Select Chart of Account"
                    :searchable="true"
                    :clearable="true"
                />
            </div>

            <!-- Status -->
            <div class="space-y-1.5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">
                    Status <span class="text-rose-500">*</span>
                </label>
                <CSelect
                    v-model="form.status"
                    :options="statusOptions"
                    placeholder="Select Status"
                    :searchable="false"
                />
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
                <button type="button" @click="isModalVisible = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                    Cancel
                </button>
                <button
                    type="submit"
                    :disabled="isLoadingState"
                    class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 shadow-md shadow-cyan-600/20 transition-all flex items-center gap-2 disabled:opacity-60 cursor-pointer"
                >
                    <i v-if="isLoadingState" class="fa fa-spinner animate-spin"></i>
                    <span>{{ isLoadingState ? 'Saving...' : (isEdit ? 'Update Rate' : 'Create Rate') }}</span>
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { OvertimeRateItem, OvertimeRateFormData, OptionItem } from '../types/types.overtime_rates';

const props = defineProps<{
    show: boolean;
    item?: OvertimeRateItem | null;
    transactionClasses?: OptionItem[];
    coaList?: OptionItem[];
    isSaving?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:show', val: boolean): void;
    (e: 'save', formData: OvertimeRateFormData): void;
}>();

const statusOptions = [
    { id: 1, text: 'Active' },
    { id: 0, text: 'Disabled' }
];

const isSubmitting = ref(false);
const isLoadingState = computed(() => isSubmitting.value || !!props.isSaving);

const isModalVisible = computed({
    get: () => props.show,
    set: (val) => emit('update:show', val)
});

const isEdit = computed(() => !!props.item?.id);

const form = ref<OvertimeRateFormData>({
    id: null,
    code: '',
    desc: '',
    rate: '',
    tclass: '',
    coadesc: '',
    status: 1
});

watch(() => props.show, (newVal) => {
    if (newVal) {
        if (props.item) {
            form.value = {
                id: props.item.id || null,
                code: props.item.code || '',
                desc: props.item.desc || '',
                rate: props.item.rate || '',
                tclass: props.item.idclass ?? props.item.tclass ?? '',
                coadesc: props.item.coaids ?? props.item.coadesc ?? '',
                status: props.item.status ?? 1
            };
        } else {
            form.value = {
                id: null,
                code: '',
                desc: '',
                rate: '',
                tclass: '',
                coadesc: '',
                status: 1
            };
        }
    }
});

function onRateKeypress(event: KeyboardEvent) {
    const char = event.key;
    if (event.ctrlKey || event.metaKey || char.length > 1) return;
    
    if (!/[0-9.]/.test(char)) {
        event.preventDefault();
        return;
    }

    const input = event.target as HTMLInputElement;
    if (char === '.' && input.value.includes('.')) {
        event.preventDefault();
    }
}

function onRateInput(event: Event) {
    const target = event.target as HTMLInputElement;
    let val = target.value.replace(/[^0-9.]/g, '');
    const parts = val.split('.');
    if (parts.length > 2) {
        val = parts[0] + '.' + parts.slice(1).join('');
    }
    form.value.rate = val;
}

async function handleSubmit() {
    isSubmitting.value = true;
    try {
        emit('save', { ...form.value });
    } finally {
        isSubmitting.value = false;
    }
}
</script>
