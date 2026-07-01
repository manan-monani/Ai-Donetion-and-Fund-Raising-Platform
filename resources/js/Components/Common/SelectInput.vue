<script setup>
import { Check, ChevronDown, Search } from 'lucide-vue-next';
import { computed, nextTick, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    modelValue: {
        type: [String, Number, Boolean, Object, null],
        default: null,
    },
    options: {
        type: Array,
        required: true,
        // Array of { label: String, value: Any, disabled: Boolean }
    },
    placeholder: {
        type: String,
        default: 'Select an option',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    error: {
        type: Boolean,
        default: false,
    },
    searchable: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue', 'change']);

const isOpen = ref(false);
const containerRef = ref(null);
const triggerRef = ref(null);
const searchInputRef = ref(null);
const searchQuery = ref('');

// Position of the teleported dropdown
const dropdownStyle = ref({});

const updatePosition = () => {
    if (!triggerRef.value) return;
    const rect = triggerRef.value.getBoundingClientRect();
    dropdownStyle.value = {
        position: 'fixed',
        top: `${rect.bottom + 4}px`,
        left: `${rect.left}px`,
        width: `${rect.width}px`,
        zIndex: 9999,
    };
};

const toggle = () => {
    if (props.disabled) return;
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        searchQuery.value = '';
        nextTick(() => {
            updatePosition();
            if (props.searchable && searchInputRef.value) {
                searchInputRef.value.focus();
            }
        });
    }
};

const selectOption = (option) => {
    if (option.disabled) return;
    emit('update:modelValue', option.value);
    emit('change', option.value);
    isOpen.value = false;
};

const filteredOptions = computed(() => {
    if (!props.searchable || !searchQuery.value) return props.options;
    const query = searchQuery.value.toLowerCase();
    return props.options.filter((opt) => String(opt.label).toLowerCase().includes(query));
});

const selectedOption = computed(() => {
    return props.options.find((opt) => opt.value === props.modelValue);
});

const closeOnOutsideClick = (e) => {
    if (isOpen.value && containerRef.value && !containerRef.value.contains(e.target)) {
        isOpen.value = false;
    }
};

// Keep position in sync while open
const onScroll = () => {
    if (isOpen.value) updatePosition();
};
const onResize = () => {
    if (isOpen.value) updatePosition();
};

onMounted(() => {
    document.addEventListener('click', closeOnOutsideClick);
    window.addEventListener('scroll', onScroll, true);
    window.addEventListener('resize', onResize);
});

onUnmounted(() => {
    document.removeEventListener('click', closeOnOutsideClick);
    window.removeEventListener('scroll', onScroll, true);
    window.removeEventListener('resize', onResize);
});
</script>

<template>
    <div class="relative w-full" ref="containerRef">
        <button
            ref="triggerRef"
            type="button"
            @click="toggle"
            :disabled="disabled"
            class="flex w-full items-center justify-between rounded-2xl border px-4 py-2.5 text-sm font-medium transition-all focus:ring-4 focus:ring-brand-500/10 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
            :class="[
                error
                    ? 'border-red-500 bg-red-50/50 text-slate-900 focus:border-red-500 focus:ring-red-500/20 dark:bg-slate-900/50 dark:text-white'
                    : 'border-slate-200 bg-slate-50 text-slate-900 focus:border-brand-500 dark:border-slate-700 dark:bg-slate-900/50 dark:text-white',
                isOpen ? 'border-brand-500 ring-4 ring-brand-500/10' : '',
            ]"
        >
            <span :class="{ 'text-slate-400 dark:text-slate-500': !selectedOption }">
                {{ selectedOption ? selectedOption.label : placeholder }}
            </span>
            <ChevronDown class="h-4 w-4 opacity-50 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" />
        </button>

        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-100 ease-out"
                enter-from-class="transform scale-95 opacity-0"
                enter-to-class="transform scale-100 opacity-100"
                leave-active-class="transition duration-75 ease-in"
                leave-from-class="transform scale-100 opacity-100"
                leave-to-class="transform scale-95 opacity-0"
            >
                <div
                    v-if="isOpen"
                    :style="dropdownStyle"
                    class="rounded-2xl border border-slate-200 bg-white p-1 shadow-xl dark:border-slate-700 dark:bg-slate-800"
                >
                    <div v-if="searchable" class="border-b border-slate-100 p-2 dark:border-slate-700/50">
                        <div class="relative">
                            <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" />
                            <input
                                ref="searchInputRef"
                                v-model="searchQuery"
                                type="text"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pr-3 pl-9 text-sm focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 focus:outline-none dark:border-slate-700 dark:bg-slate-900/50 dark:text-white"
                                placeholder="Search..."
                                @click.stop
                                @keydown.stop
                            />
                        </div>
                    </div>
                    <ul
                        class="scrollbar-thin scrollbar-track-transparent scrollbar-thumb-slate-200 dark:scrollbar-thumb-slate-700 max-h-60 overflow-auto py-1 text-sm outline-none"
                        tabindex="-1"
                    >
                        <li
                            v-for="(option, index) in filteredOptions"
                            :key="index"
                            @click="selectOption(option)"
                            class="relative flex cursor-pointer items-center rounded-xl py-2.5 pr-9 pl-3 transition-colors outline-none select-none"
                            :class="[
                                option.disabled
                                    ? 'cursor-not-allowed opacity-50'
                                    : 'hover:bg-slate-100 focus:bg-slate-100 dark:hover:bg-slate-700 dark:focus:bg-slate-700',
                                modelValue === option.value
                                    ? 'bg-brand-50 font-bold text-brand-900 dark:bg-brand-900/20 dark:text-brand-100'
                                    : 'text-slate-700 dark:text-slate-300',
                            ]"
                        >
                            <span class="block truncate font-medium">{{ option.label }}</span>

                            <span
                                v-if="modelValue === option.value"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-brand-600 dark:text-brand-400"
                            >
                                <Check class="h-4 w-4" aria-hidden="true" />
                            </span>
                        </li>
                        <div v-if="filteredOptions.length === 0" class="py-4 text-center text-sm text-slate-500">No options found.</div>
                    </ul>
                </div>
            </Transition>
        </Teleport>
    </div>
</template>
