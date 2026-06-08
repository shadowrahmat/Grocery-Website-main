<template>
  <AdminLayout title="Media Library">
    <Head title="Media Library" />

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-xl sm:text-2xl font-bold text-slate-900">Media Library</h1>
        <p class="text-sm text-slate-400 mt-0.5">{{ media.length }} file{{ media.length !== 1 ? 's' : '' }}</p>
      </div>
      <button
        @click="$refs.fileInput.click()"
        class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
        </svg>
        Upload Files
        <input ref="fileInput" type="file" class="hidden" accept="image/*,video/*,.pdf,.svg" multiple @change="handleUpload" />
      </button>
    </div>

    <!-- Dropzone -->
    <div
      class="border-2 border-dashed rounded-2xl p-10 text-center mb-6 cursor-pointer transition-all duration-200"
      :class="isDragging ? 'border-emerald-400 bg-emerald-50/60 scale-[0.995]' : 'border-stone-200 bg-white hover:border-stone-300 hover:bg-stone-50/60'"
      @dragover.prevent="isDragging = true"
      @dragleave.prevent="isDragging = false"
      @drop.prevent="handleDrop"
      @click="$refs.fileInput.click()"
    >
      <div class="flex flex-col items-center gap-3 pointer-events-none select-none">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-colors" :class="isDragging ? 'bg-emerald-100' : 'bg-stone-100'">
          <svg class="w-7 h-7 transition-colors" :class="isDragging ? 'text-emerald-500' : 'text-stone-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
          </svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-slate-700">
            Drop files here, or <span class="text-emerald-600">click to browse</span>
          </p>
          <p class="text-xs text-stone-400 mt-1">Images, PDFs, SVG — max 5 MB each</p>
        </div>
      </div>
    </div>

    <!-- Upload Progress -->
    <Transition name="slide-down">
      <div v-if="uploading" class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 mb-6">
        <div class="w-4 h-4 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin shrink-0"></div>
        <p class="text-sm font-medium text-emerald-700">Uploading {{ pendingCount }} file{{ pendingCount !== 1 ? 's' : '' }}…</p>
      </div>
    </Transition>

    <!-- Media Grid -->
    <div v-if="media.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
      <div
        v-for="file in media"
        :key="file.name"
        class="group relative bg-white rounded-xl border border-stone-200 overflow-hidden cursor-pointer hover:border-emerald-300 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
        @click="copyUrl(file.url)"
      >
        <!-- Thumbnail -->
        <div class="aspect-square bg-stone-50 relative overflow-hidden">
          <img
            v-if="isImage(file.extension)"
            :src="file.url"
            :alt="file.name"
            class="w-full h-full object-cover"
            loading="lazy"
          />
          <div v-else class="w-full h-full flex flex-col items-center justify-center gap-1">
            <svg class="w-9 h-9 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <span class="text-xs font-bold text-stone-400 uppercase">{{ file.extension }}</span>
          </div>

          <!-- Hover Overlay -->
          <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/50 transition-all duration-200 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
            <button
              class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-md hover:bg-stone-50 transition-colors"
              title="Copy URL"
              @click.stop="copyUrl(file.url)"
            >
              <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
              </svg>
            </button>
            <a
              :href="file.url"
              target="_blank"
              class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-md hover:bg-stone-50 transition-colors"
              title="Open in new tab"
              @click.stop
            >
              <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
              </svg>
            </a>
            <button
              class="w-8 h-8 bg-rose-500 rounded-lg flex items-center justify-center shadow-md hover:bg-rose-600 transition-colors"
              title="Delete"
              @click.stop="confirmDelete(file)"
            >
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Info -->
        <div class="p-2.5">
          <p class="text-xs font-medium text-slate-700 truncate leading-tight" :title="file.name">{{ file.name }}</p>
          <p class="text-xs text-stone-400 mt-0.5">{{ formatSize(file.size) }}</p>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="bg-white rounded-2xl border border-stone-200 py-20 text-center">
      <div class="w-16 h-16 bg-stone-100 rounded-2xl mx-auto flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
      </div>
      <h3 class="font-semibold text-slate-700 mb-1">No files uploaded yet</h3>
      <p class="text-sm text-stone-400">Drag and drop images above to get started</p>
    </div>

    <!-- Toast -->
    <Teleport to="body">
      <Transition name="toast">
        <div v-if="toastMsg" class="fixed bottom-6 right-6 z-50 flex items-center gap-2.5 bg-slate-900 text-white text-sm font-medium px-4 py-3 rounded-2xl shadow-xl">
          <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
          </svg>
          {{ toastMsg }}
        </div>
      </Transition>
    </Teleport>

    <!-- Delete Confirm Modal -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="deleteTarget" class="fixed inset-0 z-50 flex items-center justify-center p-4">
          <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="deleteTarget = null" />
          <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="w-12 h-12 bg-rose-100 rounded-2xl mx-auto flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
              </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900 text-center">Delete File?</h3>
            <p class="text-sm text-slate-500 text-center mt-1 mb-6 break-all">
              "<span class="font-medium text-slate-700">{{ deleteTarget.name }}</span>" will be permanently removed.
            </p>
            <div class="flex gap-3">
              <button @click="deleteTarget = null" class="flex-1 px-4 py-2.5 rounded-xl border border-stone-200 text-sm font-semibold text-slate-700 hover:bg-stone-50 transition-colors">
                Cancel
              </button>
              <button @click="deleteFile" class="flex-1 px-4 py-2.5 rounded-xl bg-rose-500 text-white text-sm font-semibold hover:bg-rose-600 transition-colors">
                Delete
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ media: Array });

const isDragging = ref(false);
const uploading = ref(false);
const pendingCount = ref(0);
const toastMsg = ref('');
const deleteTarget = ref(null);
let toastTimer = null;

function showToast(msg) {
  toastMsg.value = msg;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => { toastMsg.value = ''; }, 3000);
}

const imageExtensions = new Set(['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'avif', 'bmp']);

function isImage(ext) {
  return imageExtensions.has(ext?.toLowerCase());
}

function formatSize(bytes) {
  if (!bytes) return '0 B';
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / 1048576).toFixed(1) + ' MB';
}

async function copyUrl(url) {
  try {
    await navigator.clipboard.writeText(url);
    showToast('URL copied to clipboard!');
  } catch {
    showToast('Press Ctrl+C to copy.');
  }
}

function handleDrop(e) {
  isDragging.value = false;
  const files = Array.from(e.dataTransfer.files);
  if (files.length) uploadFiles(files);
}

function handleUpload(e) {
  const files = Array.from(e.target.files);
  if (files.length) uploadFiles(files);
  e.target.value = '';
}

function uploadFiles(files) {
  uploading.value = true;
  pendingCount.value = files.length;
  let done = 0;

  files.forEach(file => {
    const data = new FormData();
    data.append('file', file);

    router.post('/admin/media', data, {
      forceFormData: true,
      preserveScroll: true,
      onSuccess: () => {
        done++;
        if (done === files.length) {
          uploading.value = false;
          showToast(`${files.length} file${files.length !== 1 ? 's' : ''} uploaded successfully!`);
        }
      },
      onError: () => {
        done++;
        if (done === files.length) uploading.value = false;
        showToast('Upload failed. Check file type and size.');
      },
    });
  });
}

function confirmDelete(file) {
  deleteTarget.value = file;
}

function deleteFile() {
  if (!deleteTarget.value) return;
  router.delete(`/admin/media/${encodeURIComponent(deleteTarget.value.name)}`, {
    preserveScroll: true,
    onSuccess: () => {
      showToast('File deleted.');
      deleteTarget.value = null;
    },
  });
}
</script>

<style scoped>
.slide-down-enter-active, .slide-down-leave-active { transition: all 0.2s ease; }
.slide-down-enter-from { opacity: 0; transform: translateY(-8px); }
.slide-down-leave-to { opacity: 0; transform: translateY(-8px); }

.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from { opacity: 0; transform: translateY(10px) scale(0.95); }
.toast-leave-to { opacity: 0; transform: translateY(10px) scale(0.95); }

.modal-enter-active, .modal-leave-active { transition: all 0.2s ease; }
.modal-enter-from { opacity: 0; }
.modal-leave-to { opacity: 0; }
.modal-enter-from .relative, .modal-leave-to .relative { transform: scale(0.95); }
</style>
