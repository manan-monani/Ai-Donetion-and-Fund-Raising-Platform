```
<script setup lang="ts">
import SelectInput from '@/Components/Common/SelectInput.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { update } from '@/routes/admin/business/settings';
import { useForm } from '@inertiajs/vue3';
import { Clock, CreditCard, DollarSign, Globe, Landmark, MapPin, Plus, Save, Search, Settings, Trash2, Wallet } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    settings: {
        currency_symbol: string;
        currency_code: string;
        timezone: string;
        country: string;
        language: string;
        stripe_enabled: boolean;
        stripe_environment: string;
        stripe_public_key: string;
        stripe_secret_key: string;
        paypal_enabled: boolean;
        paypal_environment: string;
        paypal_client_id: string;
        paypal_client_secret: string;
        bank_enabled: boolean;
        bank_name: string;
        bank_account_name: string;
        bank_account_number: string;
        bank_swift_code: string;
        bank_routing_number: string;
        bank_instructions: string;
        bank_accounts: Array<{
            bank_name: string;
            account_name: string;
            account_number: string;
            swift_code: string;
            routing_number: string;
            instructions: string;
        }>;
    };
}>();

const toBoolean = (value: unknown) => value === true || value === 1 || value === '1' || value === 'true';

const form = useForm({
    currency_symbol: props.settings.currency_symbol,
    currency_code: props.settings.currency_code,
    timezone: props.settings.timezone,
    country: props.settings.country,
    language: props.settings.language,
    stripe_enabled: toBoolean(props.settings.stripe_enabled),
    stripe_environment: props.settings.stripe_environment,
    stripe_public_key: props.settings.stripe_public_key,
    stripe_secret_key: props.settings.stripe_secret_key,
    paypal_enabled: toBoolean(props.settings.paypal_enabled),
    paypal_environment: props.settings.paypal_environment,
    paypal_client_id: props.settings.paypal_client_id,
    paypal_client_secret: props.settings.paypal_client_secret,
    bank_enabled: toBoolean(props.settings.bank_enabled),
    bank_name: props.settings.bank_name,
    bank_account_name: props.settings.bank_account_name,
    bank_account_number: props.settings.bank_account_number,
    bank_swift_code: props.settings.bank_swift_code,
    bank_routing_number: props.settings.bank_routing_number,
    bank_instructions: props.settings.bank_instructions,
    bank_accounts:
        props.settings.bank_accounts && props.settings.bank_accounts.length > 0
            ? props.settings.bank_accounts
            : props.settings.bank_name
              ? [
                    {
                        bank_name: props.settings.bank_name,
                        account_name: props.settings.bank_account_name,
                        account_number: props.settings.bank_account_number,
                        swift_code: props.settings.bank_swift_code,
                        routing_number: props.settings.bank_routing_number,
                        instructions: props.settings.bank_instructions,
                    },
                ]
              : [],
});

const addBankAccount = () => {
    form.bank_accounts.push({
        bank_name: '',
        account_name: '',
        account_number: '',
        swift_code: '',
        routing_number: '',
        instructions: '',
    });
};

const removeBankAccount = (index: number) => {
    form.bank_accounts.splice(index, 1);
};

const languages = [
    { code: 'en', name: 'English' },
    { code: 'ar', name: 'Arabic' },
];

const paypalEnvironments = [
    { value: 'sandbox', label: 'Sandbox' },
    { value: 'live', label: 'Live' },
];

const stripeEnvironments = [
    { value: 'test', label: 'Sandbox / Test' },
    { value: 'live', label: 'Live' },
];

const submit = () => {
    form.post(update.url(), {
        preserveScroll: true,
        onSuccess: () => {
            // Form will be reset with new values from server
        },
    });
};

// Search states
const currencySearch = ref('');
const timezoneSearch = ref('');
const countrySearch = ref('');

// Common timezones list with regions
const timezones = [
    'UTC',
    'America/New_York',
    'America/Chicago',
    'America/Denver',
    'America/Los_Angeles',
    'America/Toronto',
    'America/Mexico_City',
    'America/Sao_Paulo',
    'America/Argentina/Buenos_Aires',
    'Europe/London',
    'Europe/Paris',
    'Europe/Berlin',
    'Europe/Rome',
    'Europe/Moscow',
    'Europe/Istanbul',
    'Africa/Cairo',
    'Africa/Johannesburg',
    'Asia/Dubai',
    'Asia/Karachi',
    'Asia/Kolkata',
    'Asia/Dhaka',
    'Asia/Bangkok',
    'Asia/Singapore',
    'Asia/Hong_Kong',
    'Asia/Tokyo',
    'Asia/Seoul',
    'Asia/Shanghai',
    'Australia/Sydney',
    'Australia/Melbourne',
    'Pacific/Auckland',
    'Pacific/Fiji',
];

// Get current time and UTC offset for a timezone
const getTimezoneInfo = (timezone: string) => {
    try {
        const now = new Date();

        // Get formatted time
        const timeFormatter = new Intl.DateTimeFormat('en-US', {
            timeZone: timezone,
            hour: '2-digit',
            minute: '2-digit',
            hour12: true,
        });
        const time = timeFormatter.format(now);

        // Calculate UTC offset
        const utcDate = new Date(now.toLocaleString('en-US', { timeZone: 'UTC' }));
        const tzDate = new Date(now.toLocaleString('en-US', { timeZone: timezone }));
        const offsetMinutes = (tzDate.getTime() - utcDate.getTime()) / (1000 * 60);
        const offsetHours = offsetMinutes / 60;

        // Format offset as UTC+X or UTC-X
        const offsetSign = offsetHours >= 0 ? '+' : '';
        const offset = `UTC${offsetSign}${offsetHours}`;

        return { time, offset };
    } catch (e) {
        return { time: '', offset: 'UTC' };
    }
};

// Filtered timezones based on search
const filteredTimezones = computed(() => {
    if (!timezoneSearch.value) return timezones;
    const search = timezoneSearch.value.toLowerCase();
    return timezones.filter((tz) => tz.toLowerCase().includes(search));
});

// Common countries list
const countries = [
    'Afghanistan',
    'Albania',
    'Algeria',
    'Argentina',
    'Australia',
    'Austria',
    'Bangladesh',
    'Belgium',
    'Brazil',
    'Canada',
    'China',
    'Colombia',
    'Denmark',
    'Egypt',
    'Finland',
    'France',
    'Germany',
    'Greece',
    'India',
    'Indonesia',
    'Iran',
    'Iraq',
    'Ireland',
    'Italy',
    'Japan',
    'Kenya',
    'Malaysia',
    'Mexico',
    'Netherlands',
    'New Zealand',
    'Nigeria',
    'Norway',
    'Pakistan',
    'Philippines',
    'Poland',
    'Portugal',
    'Russia',
    'Saudi Arabia',
    'Singapore',
    'South Africa',
    'South Korea',
    'Spain',
    'Sweden',
    'Switzerland',
    'Thailand',
    'Turkey',
    'Ukraine',
    'United Arab Emirates',
    'United Kingdom',
    'United States',
    'Vietnam',
];

// Filtered countries based on search
const filteredCountries = computed(() => {
    if (!countrySearch.value) return countries;
    const search = countrySearch.value.toLowerCase();
    return countries.filter((country) => country.toLowerCase().includes(search));
});

const currencyExamples = [
    { symbol: '$', name: 'US Dollar', search: 'usd dollar' },
    { symbol: '€', name: 'Euro', search: 'eur euro' },
    { symbol: '£', name: 'British Pound', search: 'gbp pound sterling' },
    { symbol: '¥', name: 'Japanese Yen / Chinese Yuan', search: 'jpy cny yen yuan' },
    { symbol: '₹', name: 'Indian Rupee', search: 'inr rupee' },
    { symbol: '৳', name: 'Bangladeshi Taka', search: 'bdt taka' },
    { symbol: 'R$', name: 'Brazilian Real', search: 'brl real' },
    { symbol: '₽', name: 'Russian Ruble', search: 'rub ruble' },
    { symbol: 'A$', name: 'Australian Dollar', search: 'aud australian' },
    { symbol: 'C$', name: 'Canadian Dollar', search: 'cad canadian' },
    { symbol: '₱', name: 'Philippine Peso', search: 'php peso' },
    { symbol: '₩', name: 'South Korean Won', search: 'krw won' },
    { symbol: 'CHF', name: 'Swiss Franc', search: 'chf franc' },
    { symbol: 'kr', name: 'Swedish Krona', search: 'sek krona' },
];

// Filtered currencies based on search
const filteredCurrencies = computed(() => {
    if (!currencySearch.value) return currencyExamples;
    const search = currencySearch.value.toLowerCase();
    return currencyExamples.filter(
        (currency) =>
            currency.symbol.toLowerCase().includes(search) ||
            currency.name.toLowerCase().includes(search) ||
            currency.search.toLowerCase().includes(search),
    );
});
</script>

<template>
    <AdminLayout>
        <div class="mx-auto max-w-4xl">
            <!-- Header -->
            <div class="mb-6">
                <div class="mb-2 flex items-center gap-3">
                    <div class="rounded-lg bg-primary-50 p-2 dark:bg-primary-900/20">
                        <Settings class="h-6 w-6 text-primary-600 dark:text-primary-400" />
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ __('Business Logic') }}
                    </h1>
                </div>
                <p class="text-gray-600 dark:text-gray-400">
                    {{ __('Configure your business currency, timezone, and location settings.') }}
                </p>
            </div>

            <!-- Settings Form -->
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <form @submit.prevent="submit" class="space-y-6 p-6">
                    <!-- General Error Alert -->
                    <div
                        v-if="Object.keys(form.errors).length > 0"
                        class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900/30 dark:bg-red-900/20"
                    >
                        <div class="flex items-center gap-2 text-sm font-bold text-red-600 dark:text-red-400">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-100 dark:bg-red-800">!</span>
                            {{ __('Please fix the following errors:') }}
                        </div>
                        <ul class="mt-2 list-inside list-disc text-xs text-red-500 dark:text-red-400">
                            <li v-for="(error, key) in form.errors" :key="key">{{ error }}</li>
                        </ul>
                    </div>
                    <!-- Language Selection -->
                    <div>
                        <label for="language" class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <Globe class="h-4 w-4" />
                            {{ __('System Language') }}
                        </label>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <button
                                v-for="lang in languages"
                                :key="lang.code"
                                type="button"
                                @click="form.language = lang.code"
                                class="flex items-center justify-between rounded-lg border px-4 py-3 transition-all"
                                :class="
                                    form.language === lang.code
                                        ? 'border-primary-500 bg-primary-50 shadow-md ring-1 ring-primary-500 dark:bg-primary-900/20'
                                        : 'border-gray-200 bg-white hover:border-primary-300 dark:border-gray-600 dark:bg-gray-800 dark:hover:border-primary-700'
                                "
                            >
                                <span class="font-medium text-gray-900 dark:text-white">{{ lang.name }}</span>
                                <div v-if="form.language === lang.code" class="h-2 w-2 rounded-full bg-primary-600"></div>
                            </button>
                        </div>
                        <p v-if="form.errors.language" class="mt-2 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.language }}
                        </p>
                    </div>

                    <!-- Currency Symbol with Search -->
                    <div>
                        <label for="currency_symbol" class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <DollarSign class="h-4 w-4" />
                            {{ __('Currency Symbol') }}
                        </label>

                        <!-- Search Input -->
                        <div class="relative mb-3">
                            <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <input
                                v-model="currencySearch"
                                type="text"
                                placeholder="Search currency (e.g., USD, Euro, Taka)..."
                                class="w-full rounded-lg border border-gray-300 py-2.5 pr-4 pl-10 text-sm focus:ring-2 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>

                        <!-- Currency Grid -->
                        <div
                            class="max-h-64 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-700/50"
                        >
                            <div v-if="filteredCurrencies.length > 0" class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <button
                                    v-for="currency in filteredCurrencies"
                                    :key="currency.symbol"
                                    type="button"
                                    @click="
                                        form.currency_symbol = currency.symbol;
                                        currencySearch = '';
                                    "
                                    class="flex items-center gap-3 rounded-lg border bg-white px-4 py-3 text-left transition-all dark:bg-gray-800"
                                    :class="
                                        form.currency_symbol === currency.symbol
                                            ? 'border-primary-500 bg-primary-50 shadow-md dark:bg-primary-900/20'
                                            : 'border-gray-200 hover:border-primary-300 hover:bg-primary-50/50 dark:border-gray-600 dark:hover:border-primary-700 dark:hover:bg-primary-900/10'
                                    "
                                >
                                    <span class="min-w-10 text-2xl font-bold text-primary-600 dark:text-primary-400">{{ currency.symbol }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ currency.name }}</div>
                                    </div>
                                </button>
                            </div>
                            <div v-else class="py-8 text-center text-gray-500 dark:text-gray-400">
                                <Search class="mx-auto mb-2 h-8 w-8 opacity-50" />
                                <p class="text-sm">No currencies found</p>
                            </div>
                        </div>

                        <p v-if="form.errors.currency_symbol" class="mt-2 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.currency_symbol }}
                        </p>
                    </div>

                    <!-- Currency Code -->
                    <div>
                        <label for="currency_code" class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <DollarSign class="h-4 w-4" />
                            {{ __('Currency Code') }}
                        </label>
                        <input
                            v-model="form.currency_code"
                            type="text"
                            maxlength="3"
                            placeholder="USD"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm tracking-widest uppercase focus:ring-2 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Use ISO 4217 codes like USD, EUR, or BDT.</p>
                        <p v-if="form.errors.currency_code" class="mt-2 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.currency_code }}
                        </p>
                    </div>

                    <!-- Timezone with Search and Time Display -->
                    <div>
                        <label for="timezone" class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <Globe class="h-4 w-4" />
                            {{ __('Timezone') }}
                        </label>

                        <!-- Search Input -->
                        <div class="relative mb-3">
                            <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <input
                                v-model="timezoneSearch"
                                type="text"
                                placeholder="Search timezone (e.g., Dhaka, New York, Tokyo)..."
                                class="w-full rounded-lg border border-gray-300 py-2.5 pr-4 pl-10 text-sm focus:ring-2 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>

                        <!-- Timezone List -->
                        <div class="max-h-80 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-600 dark:bg-gray-700/50">
                            <div v-if="filteredTimezones.length > 0" class="divide-y divide-gray-200 dark:divide-gray-600">
                                <button
                                    v-for="tz in filteredTimezones"
                                    :key="tz"
                                    type="button"
                                    @click="
                                        form.timezone = tz;
                                        timezoneSearch = '';
                                    "
                                    class="flex w-full items-center justify-between px-4 py-3 text-left transition-colors"
                                    :class="
                                        form.timezone === tz
                                            ? 'border-l-4 border-primary-500 bg-primary-50 dark:bg-primary-900/20'
                                            : 'hover:bg-white dark:hover:bg-gray-800'
                                    "
                                >
                                    <div class="min-w-0 flex-1 pr-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ tz }}</div>
                                        <div class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ getTimezoneInfo(tz).offset }}</div>
                                    </div>
                                    <div
                                        class="flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-1.5 font-mono text-xs whitespace-nowrap text-gray-600 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400"
                                    >
                                        <Clock class="h-3 w-3" />
                                        {{ getTimezoneInfo(tz).time }}
                                    </div>
                                </button>
                            </div>
                            <div v-else class="py-8 text-center text-gray-500 dark:text-gray-400">
                                <Search class="mx-auto mb-2 h-8 w-8 opacity-50" />
                                <p class="text-sm">No timezones found</p>
                            </div>
                        </div>

                        <p v-if="form.errors.timezone" class="mt-2 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.timezone }}
                        </p>
                    </div>

                    <!-- Country with Search -->
                    <div>
                        <label for="country" class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            <MapPin class="h-4 w-4" />
                            {{ __('Country') }}
                        </label>

                        <!-- Search Input -->
                        <div class="relative mb-3">
                            <Search class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <input
                                v-model="countrySearch"
                                type="text"
                                placeholder="Search country..."
                                class="w-full rounded-lg border border-gray-300 py-2.5 pr-4 pl-10 text-sm focus:ring-2 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>

                        <!-- Country List -->
                        <div class="max-h-64 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-600 dark:bg-gray-700/50">
                            <div v-if="filteredCountries.length > 0" class="divide-y divide-gray-200 dark:divide-gray-600">
                                <button
                                    v-for="country in filteredCountries"
                                    :key="country"
                                    type="button"
                                    @click="
                                        form.country = country;
                                        countrySearch = '';
                                    "
                                    class="w-full px-4 py-3 text-left text-sm transition-colors"
                                    :class="
                                        form.country === country
                                            ? 'border-l-4 border-primary-500 bg-primary-50 font-semibold text-primary-700 dark:bg-primary-900/20 dark:text-primary-300'
                                            : 'text-gray-700 hover:bg-white dark:text-gray-300 dark:hover:bg-gray-800'
                                    "
                                >
                                    {{ country }}
                                </button>
                            </div>
                            <div v-else class="py-8 text-center text-gray-500 dark:text-gray-400">
                                <Search class="mx-auto mb-2 h-8 w-8 opacity-50" />
                                <p class="text-sm">No countries found</p>
                            </div>
                        </div>

                        <p v-if="form.errors.country" class="mt-2 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.country }}
                        </p>
                    </div>

                    <!-- Payment Gateways -->
                    <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Payment Gateways</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Configure Stripe, PayPal, and manual bank transfers.</p>
                        </div>

                        <div class="space-y-6">
                            <!-- Stripe -->
                            <div class="rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-600">
                                            <CreditCard class="h-6 w-6" />
                                        </div>
                                        <div>
                                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Stripe Integration</h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Manage global card payment processing via Stripe.</p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        role="switch"
                                        :aria-checked="form.stripe_enabled"
                                        @click="form.stripe_enabled = !form.stripe_enabled"
                                        class="relative inline-flex h-6 w-12 items-center rounded-full transition-colors"
                                        :class="form.stripe_enabled ? 'bg-primary-600' : 'bg-gray-200'"
                                    >
                                        <span class="sr-only">Toggle Stripe</span>
                                        <span
                                            class="inline-block h-5 w-5 transform rounded-full bg-white transition"
                                            :class="form.stripe_enabled ? 'translate-x-6' : 'translate-x-1'"
                                        ></span>
                                    </button>
                                </div>
                                <div class="border-t border-gray-100 dark:border-gray-700"></div>
                                <div v-if="form.stripe_enabled" class="space-y-4 p-6 pt-5">
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase"
                                                >Stripe Publishable Key</label
                                            >
                                            <input
                                                v-model="form.stripe_public_key"
                                                type="text"
                                                class="mt-2 w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900/40 dark:text-white"
                                                placeholder="pk_test_..."
                                            />
                                            <p v-if="form.errors.stripe_public_key" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                                {{ form.errors.stripe_public_key }}
                                            </p>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Stripe Secret Key</label>
                                            <input
                                                v-model="form.stripe_secret_key"
                                                type="password"
                                                class="mt-2 w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900/40 dark:text-white"
                                                placeholder="sk_test_..."
                                            />
                                            <p v-if="form.errors.stripe_secret_key" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                                {{ form.errors.stripe_secret_key }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Environment Mode</label>
                                            <SelectInput v-model="form.stripe_environment" :options="stripeEnvironments" class="mt-2" />
                                            <p v-if="form.errors.stripe_environment" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                                {{ form.errors.stripe_environment }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- PayPal -->
                            <div class="rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                                            <Wallet class="h-6 w-6" />
                                        </div>
                                        <div>
                                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">PayPal Integration</h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                Accept payments via PayPal accounts and credit cards.
                                            </p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        role="switch"
                                        :aria-checked="form.paypal_enabled"
                                        @click="form.paypal_enabled = !form.paypal_enabled"
                                        class="relative inline-flex h-6 w-12 items-center rounded-full transition-colors"
                                        :class="form.paypal_enabled ? 'bg-indigo-600' : 'bg-gray-200'"
                                    >
                                        <span class="sr-only">Toggle PayPal</span>
                                        <span
                                            class="inline-block h-5 w-5 transform rounded-full bg-white transition"
                                            :class="form.paypal_enabled ? 'translate-x-6' : 'translate-x-1'"
                                        ></span>
                                    </button>
                                </div>
                                <div class="border-t border-gray-100 dark:border-gray-700"></div>
                                <div v-if="form.paypal_enabled" class="space-y-4 p-6 pt-5">
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Client ID</label>
                                            <input
                                                v-model="form.paypal_client_id"
                                                type="text"
                                                class="mt-2 w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900/40 dark:text-white"
                                                placeholder="PayPal client ID"
                                            />
                                            <p v-if="form.errors.paypal_client_id" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                                {{ form.errors.paypal_client_id }}
                                            </p>
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Client Secret</label>
                                            <input
                                                v-model="form.paypal_client_secret"
                                                type="password"
                                                class="mt-2 w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900/40 dark:text-white"
                                                placeholder="PayPal client secret"
                                            />
                                            <p v-if="form.errors.paypal_client_secret" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                                {{ form.errors.paypal_client_secret }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Environment Mode</label>
                                            <SelectInput v-model="form.paypal_environment" :options="paypalEnvironments" class="mt-2" />
                                            <p v-if="form.errors.paypal_environment" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                                {{ form.errors.paypal_environment }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank -->
                            <div class="rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                <div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                                            <Landmark class="h-6 w-6" />
                                        </div>
                                        <div>
                                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Bank Transfer</h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">Manual verification with bank details.</p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        role="switch"
                                        :aria-checked="form.bank_enabled"
                                        @click="form.bank_enabled = !form.bank_enabled"
                                        class="relative inline-flex h-6 w-12 items-center rounded-full transition-colors"
                                        :class="form.bank_enabled ? 'bg-amber-500' : 'bg-gray-200'"
                                    >
                                        <span class="sr-only">Toggle Bank Transfer</span>
                                        <span
                                            class="inline-block h-5 w-5 transform rounded-full bg-white transition"
                                            :class="form.bank_enabled ? 'translate-x-6' : 'translate-x-1'"
                                        ></span>
                                    </button>
                                </div>
                                <div class="border-t border-gray-100 dark:border-gray-700"></div>
                                <div v-if="form.bank_enabled" class="space-y-4 p-6 pt-5">
                                    <!-- Existing Single Bank (Deprecated but preserved for migration if needed) -->
                                    <div
                                        v-if="form.bank_accounts.length === 0"
                                        class="rounded-2xl border-2 border-dashed border-gray-200 py-6 text-center dark:border-gray-700"
                                    >
                                        <p class="mb-4 text-sm text-gray-500">No bank accounts added yet.</p>
                                        <button
                                            type="button"
                                            @click="addBankAccount"
                                            class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2 text-sm font-bold text-white transition-all hover:bg-amber-600"
                                        >
                                            <Plus class="h-4 w-4" />
                                            Add Your First Bank Account
                                        </button>
                                    </div>

                                    <!-- Multiple Bank Accounts -->
                                    <div v-else class="space-y-6">
                                        <div
                                            v-for="(account, index) in form.bank_accounts"
                                            :key="index"
                                            class="relative rounded-2xl border border-gray-100 bg-gray-50/50 p-6 dark:border-gray-700 dark:bg-gray-900/20"
                                        >
                                            <button
                                                type="button"
                                                @click="removeBankAccount(index)"
                                                class="absolute top-4 right-4 p-2 text-gray-400 transition-colors hover:text-red-500"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>

                                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Bank Name</label>
                                                    <input
                                                        v-model="account.bank_name"
                                                        type="text"
                                                        class="mt-2 w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                        placeholder="e.g. Chase Bank"
                                                    />
                                                    <p
                                                        v-if="form.errors[`bank_accounts.${index}.bank_name`]"
                                                        class="mt-1 text-xs text-red-600 dark:text-red-400"
                                                    >
                                                        {{ form.errors[`bank_accounts.${index}.bank_name`] }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">Account Name</label>
                                                    <input
                                                        v-model="account.account_name"
                                                        type="text"
                                                        class="mt-2 w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                        placeholder="Account holder name"
                                                    />
                                                    <p
                                                        v-if="form.errors[`bank_accounts.${index}.account_name`]"
                                                        class="mt-1 text-xs text-red-600 dark:text-red-400"
                                                    >
                                                        {{ form.errors[`bank_accounts.${index}.account_name`] }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase"
                                                        >Account Number</label
                                                    >
                                                    <input
                                                        v-model="account.account_number"
                                                        type="text"
                                                        class="mt-2 w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                        placeholder="Account number"
                                                    />
                                                    <p
                                                        v-if="form.errors[`bank_accounts.${index}.account_number`]"
                                                        class="mt-1 text-xs text-red-600 dark:text-red-400"
                                                    >
                                                        {{ form.errors[`bank_accounts.${index}.account_number`] }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase"
                                                        >Routing / Sort Code</label
                                                    >
                                                    <input
                                                        v-model="account.routing_number"
                                                        type="text"
                                                        class="mt-2 w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                        placeholder="Routing number"
                                                    />
                                                </div>
                                            </div>
                                            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">SWIFT / BIC</label>
                                                    <input
                                                        v-model="account.swift_code"
                                                        type="text"
                                                        class="mt-2 w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                        placeholder="SWIFT/BIC"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="text-[10px] font-bold tracking-widest text-gray-400 uppercase"
                                                        >Transfer Instructions</label
                                                    >
                                                    <textarea
                                                        v-model="account.instructions"
                                                        rows="2"
                                                        class="mt-2 w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm focus:ring-2 focus:ring-amber-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                                        placeholder="Any extra info for donors"
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <button
                                            type="button"
                                            @click="addBankAccount"
                                            class="group flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-200 py-4 text-gray-400 transition-all hover:border-amber-500 hover:text-amber-500 dark:border-gray-700"
                                        >
                                            <Plus class="h-5 w-5 transition-transform group-hover:scale-110" />
                                            <span class="font-bold">Add Another Bank Account</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end border-t border-gray-200 pt-4 dark:border-gray-700">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex items-center gap-2 rounded-lg bg-primary-600 px-6 py-2.5 font-medium text-white shadow-lg shadow-primary-500/30 transition-colors hover:bg-primary-700 disabled:bg-gray-400 disabled:shadow-none"
                        >
                            <Save v-if="!form.processing" class="h-4 w-4" />
                            <Settings v-else class="h-4 w-4 animate-spin" />
                            {{ form.processing ? __('Saving...') : __('Save Settings') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
