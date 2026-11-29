<script setup>
import AdminLayout from "@/Layouts/Admin/AdminLayout.vue";
import EmptyState from "@/Components/Admin/EmptyState.vue";
import { router, usePage } from "@inertiajs/vue3";
import { computed, reactive, ref } from "vue";
import { useEscapeClose } from "@/composables/useEscapeClose";
import { useFocusTrap } from "@/composables/useFocusTrap";
import { confirmDialog } from "@/composables/useConfirmDialog";

const props = defineProps({
    examples: Array,
    pageText: Object,
    mockups: Array,
});

const page = usePage();
const errors = computed(() => Object.values(page.props.errors || {}));
const showForm = ref(false);
const editingId = ref(null);
const modalRef = ref(null);

useEscapeClose(() => (showForm.value = false));
useFocusTrap(showForm, modalRef);

// Lists are edited as one item per line, written as "kiri | kanan".
const toLines = (text) => text.split("\n").map((line) => line.trim()).filter(Boolean);
const toRows = (text, keys) =>
    toLines(text).map((line) => {
        const parts = line.split("|");
        return Object.fromEntries(
            keys.map((key, i) => [key, (i === keys.length - 1 ? parts.slice(i).join("|") : parts[i] || "").trim()]),
        );
    });
const fromRows = (rows, keys) => (rows || []).map((row) => keys.map((key) => row[key]).join(" | ")).join("\n");

// Every text field of one concept page, in the order the page shows them.
const pairLists = {
    steps: ["title", "text"],
    features: ["title", "text"],
    faqs: ["question", "answer"],
};
const exampleFields = [
    { key: "title", label: "Judul halaman (H1)", rows: 0 },
    { key: "category", label: "Kategori (tulis sama persis agar masuk kelompok yang sama)", rows: 0 },
    { key: "keyword", label: "Target kata kunci (unik)", rows: 0 },
    { key: "seo_title", label: "Judul SEO (maks. 47 karakter, \" | ExodineWeb\" ditambahkan otomatis)", rows: 0 },
    { key: "seo_description", label: "Deskripsi SEO (maks. 160 karakter)", rows: 2 },
    { key: "card_summary", label: "Ringkasan di kartu", rows: 2 },
    { key: "about", label: "Apa ini (2 kalimat)", rows: 3 },
    { key: "problem", label: "Masalah yang diselesaikan (1 kalimat)", rows: 2 },
    { key: "steps", label: "Cara kerja, 3 baris: Langkah | Penjelasan", rows: 4 },
    { key: "features", label: "Fitur utama, 4–5 baris: Nama fitur | Penjelasan rinci", rows: 10 },
    { key: "suitable_for", label: "Cocok untuk siapa", rows: 2 },
    { key: "faqs", label: "Pertanyaan umum, 3 baris: Pertanyaan | Jawaban", rows: 5 },
];
const blank = Object.fromEntries([...exampleFields.map((field) => [field.key, ""]), ["mockup", ""]]);
const form = reactive({ ...blank });

const text = reactive({
    title: props.pageText?.title || "",
    subtitle: props.pageText?.subtitle || "",
    seo_title: props.pageText?.content?.seo_title || "",
    seo_description: props.pageText?.content?.seo_description || "",
    costs: fromRows(props.pageText?.content?.costs, ["title", "text"]),
});

function openCreate() {
    editingId.value = null;
    Object.assign(form, blank);
    showForm.value = true;
}

function openEdit(item) {
    editingId.value = item.id;
    for (const key of Object.keys(blank)) {
        form[key] = pairLists[key] ? fromRows(item[key], pairLists[key]) : item[key] || "";
    }
    showForm.value = true;
}

function submit() {
    const data = { ...form, mockup: form.mockup || null };
    for (const [key, keys] of Object.entries(pairLists)) {
        data[key] = toRows(form[key], keys);
    }
    const options = { preserveScroll: true, onSuccess: () => (showForm.value = false) };

    if (editingId.value) {
        router.put(route("admin.software-examples.update", editingId.value), data, options);
    } else {
        router.post(route("admin.software-examples.store"), data, options);
    }
}

function move(index, target) {
    if (target < 0 || target >= props.examples.length) return;
    const ids = props.examples.map((item) => item.id);
    const [id] = ids.splice(index, 1);
    ids.splice(target, 0, id);
    router.post(route("admin.software-examples.reorder"), { order: ids }, { preserveScroll: true });
}

function toggle(item) {
    router.patch(route("admin.software-examples.toggle-publish", item.id), {}, { preserveScroll: true });
}

async function destroyItem(item) {
    if (await confirmDialog({ message: `Hapus contoh "${item.title}"?`, confirmLabel: "Hapus", danger: true })) {
        router.delete(route("admin.software-examples.destroy", item.id), { preserveScroll: true });
    }
}

async function togglePage() {
    const publishing = !props.pageText.is_visible;
    const message = publishing
        ? "Terbitkan halaman contoh? Halaman akan bisa dibuka dan ditemukan semua orang."
        : "Kembalikan halaman contoh menjadi draf? Pengunjung tidak bisa membukanya lagi.";

    if (await confirmDialog({ message, confirmLabel: publishing ? "Terbitkan" : "Jadikan draf" })) {
        router.patch(route("admin.software-examples.page.toggle-publish"), {}, { preserveScroll: true });
    }
}

function saveText() {
    router.put(
        route("admin.software-examples.page.update"),
        {
            title: text.title,
            subtitle: text.subtitle,
            content: {
                seo_title: text.seo_title,
                seo_description: text.seo_description,
                costs: toRows(text.costs, ["title", "text"]),
            },
        },
        { preserveScroll: true },
    );
}

const textFields = [
    { key: "title", label: "Judul halaman daftar" },
    { key: "subtitle", label: "Kalimat di bawah judul" },
    { key: "seo_title", label: "Judul SEO (maks. 47 karakter)" },
    { key: "seo_description", label: "Deskripsi SEO (maks. 160 karakter)" },
];
</script>

<template>
    <AdminLayout>
        <template #header>Contoh Sistem</template>

        <div v-if="page.props.flash?.success" class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded">
            {{ page.props.flash.success }}
        </div>
        <ul v-if="errors.length" class="mb-4 bg-red-100 text-red-800 px-4 py-2 rounded text-sm" role="alert">
            <li v-for="error in errors" :key="error">{{ error }}</li>
        </ul>

        <div v-if="pageText" class="mb-4 bg-white rounded-lg shadow px-5 py-4 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-gray-700">
                Status halaman:
                <strong>{{ pageText.is_visible ? "Terbit" : "Draf (hanya admin yang bisa melihat)" }}</strong>
            </p>
            <div class="flex items-center gap-4">
                <a :href="route('software-examples')" target="_blank" rel="noopener" class="text-sm text-brand-600 hover:underline">Lihat halaman</a>
                <button @click="togglePage" class="bg-brand-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-brand-700">
                    {{ pageText.is_visible ? "Jadikan draf" : "Terbitkan" }}
                </button>
            </div>
        </div>

        <button @click="openCreate" class="mb-4 bg-brand-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-brand-700">
            + Tambah contoh
        </button>

        <div class="bg-white rounded-lg shadow divide-y">
            <EmptyState v-if="!examples.length" message="Belum ada contoh." />
            <div v-for="(item, i) in examples" :key="item.id" class="flex flex-wrap items-start justify-between px-5 py-4 gap-4">
                <div class="flex-1 min-w-[16rem]">
                    <p class="font-medium text-gray-900">
                        {{ i + 1 }}. {{ item.title }}
                        <span v-if="i === 0" class="ml-2 text-xs bg-brand-100 text-brand-700 px-2 py-0.5 rounded-full">Nomor 1 di halaman</span>
                    </p>
                    <span class="inline-block mt-1 text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ item.category }}</span>
                    <p class="text-sm text-gray-500 mt-1">{{ item.card_summary }}</p>
                    <a :href="route('software-examples.show', item.slug)" target="_blank" rel="noopener" class="text-xs text-brand-600 hover:underline">/contoh-sistem/{{ item.slug }}</a>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button v-if="i > 0" @click="move(i, 0)" class="text-sm text-brand-600 hover:underline">Jadikan nomor 1</button>
                    <button @click="move(i, i - 1)" :disabled="i === 0" class="text-sm text-gray-600 disabled:opacity-30" :aria-label="`Naikkan ${item.title}`">&uarr;</button>
                    <button @click="move(i, i + 1)" :disabled="i === examples.length - 1" class="text-sm text-gray-600 disabled:opacity-30" :aria-label="`Turunkan ${item.title}`">&darr;</button>
                    <button
                        @click="toggle(item)"
                        :class="item.is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                        class="text-xs font-medium px-3 py-1 rounded-full"
                    >
                        {{ item.is_published ? "Tampil" : "Disembunyikan" }}
                    </button>
                    <button @click="openEdit(item)" class="text-sm text-brand-600 hover:underline">Edit</button>
                    <button @click="destroyItem(item)" class="text-sm text-red-600 hover:underline">Hapus</button>
                </div>
            </div>
        </div>

        <form v-if="pageText" @submit.prevent="saveText" class="mt-6 bg-white rounded-lg shadow p-5 space-y-4">
            <h2 class="text-lg font-semibold">Teks halaman daftar</h2>
            <label v-for="field in textFields" :key="field.key" class="block">
                <span class="block text-sm font-medium mb-1">{{ field.label }}</span>
                <input v-model="text[field.key]" type="text" class="w-full border rounded-md px-3 py-2 text-sm" />
            </label>
            <label class="block">
                <span class="block text-sm font-medium mb-1">Biaya lain yang mungkin berlaku, tampil di setiap contoh. Satu baris: Nama biaya | Penjelasan (kosongkan untuk menyembunyikan)</span>
                <textarea v-model="text.costs" rows="5" class="w-full border rounded-md px-3 py-2 text-sm"></textarea>
            </label>
            <button type="submit" class="bg-brand-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-brand-700">Simpan teks halaman</button>
        </form>

        <div v-if="showForm" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4" @click.self="showForm = false">
            <div ref="modalRef" role="dialog" aria-modal="true" aria-labelledby="example-form-title" class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6">
                <h2 id="example-form-title" class="text-lg font-semibold mb-4">{{ editingId ? "Edit" : "Tambah" }} contoh</h2>
                <ul v-if="errors.length" class="mb-3 text-red-700 text-sm" role="alert">
                    <li v-for="error in errors" :key="error">{{ error }}</li>
                </ul>
                <form @submit.prevent="submit" class="space-y-3">
                    <label v-for="field in exampleFields" :key="field.key" class="block">
                        <span class="block text-sm font-medium mb-1">{{ field.label }}</span>
                        <textarea v-if="field.rows" v-model="form[field.key]" required :rows="field.rows" class="w-full border rounded-md px-3 py-2 text-sm"></textarea>
                        <input v-else v-model="form[field.key]" type="text" required class="w-full border rounded-md px-3 py-2 text-sm" />
                    </label>
                    <label class="block">
                        <span class="block text-sm font-medium mb-1">Ilustrasi tampilan</span>
                        <select v-model="form.mockup" class="w-full border rounded-md px-3 py-2 text-sm">
                            <option value="">Tanpa ilustrasi</option>
                            <option v-for="mockup in mockups" :key="mockup" :value="mockup">{{ mockup }}</option>
                        </select>
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="showForm = false" class="px-4 py-2 text-sm text-gray-600">Batal</button>
                        <button type="submit" class="bg-brand-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-brand-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
