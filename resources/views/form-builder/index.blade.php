<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Builder</title>

    {{-- Google Fonts: Syne (display) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- SortableJS --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        ink: '#0F0E17',
                        canvas: '#F7F6F2',
                        muted: '#9A98A8',
                        accent: '#5B4CF5',
                        'accent-light': '#EAE8FE',
                        'accent-mid': '#7C6EF8',
                        surface: '#FFFFFF',
                        border: '#E4E2EC',
                        danger: '#E5484D',
                        success: '#2A9D5C',
                    },
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #F7F6F2; }
        h1, h2, h3, .font-display { font-family: 'Syne', sans-serif; }

        /* Drag ghost styling */
        .sortable-ghost {
            opacity: 0.35;
            background: #EAE8FE !important;
            border: 2px dashed #5B4CF5 !important;
            border-radius: 10px;
        }
        .sortable-chosen {
            box-shadow: 0 8px 30px rgba(91, 76, 245, 0.18);
        }
        .sortable-drag {
            opacity: 1 !important;
        }

        /* Canvas drag-over highlight */
        .drag-over-active {
            border-color: #5B4CF5 !important;
            background: #EAE8FE !important;
            box-shadow: 0 0 0 3px rgba(91,76,245,0.15);
        }

        /* Scrollbar styling for panels */
        .custom-scroll::-webkit-scrollbar { width: 5px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #E4E2EC; border-radius: 99px; }

        /* Field card animation */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0);    }
        }
        .field-card-enter { animation: slideIn 0.2s ease forwards; }

        /* Toast animation */
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(100%); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .toast-enter { animation: toastIn 0.3s ease forwards; }

        /* Palette tile hover */
        .palette-tile {
            transition: all 0.15s ease;
            cursor: grab;
            user-select: none;
        }
        .palette-tile:hover {
            background: #EAE8FE;
            border-color: #5B4CF5;
            color: #5B4CF5;
            transform: translateY(-1px);
        }
        .palette-tile:active { cursor: grabbing; }

        /* Input focus ring */
        .fb-input:focus {
            outline: none;
            border-color: #5B4CF5;
            box-shadow: 0 0 0 3px rgba(91, 76, 245, 0.12);
        }

        /* Toggle switch */
        .toggle-track {
            transition: background 0.2s;
        }
        .toggle-thumb {
            transition: transform 0.2s;
        }
    </style>
</head>

<body
    x-data="formBuilder()"
    x-init="initSortable()"
    @keydown.ctrl.z.window="undo()"
    @keydown.ctrl.y.window="redo()"
    class="min-h-screen bg-canvas"
>

{{-- ═══════════════════════════════════════════════
     TOP HEADER BAR
═══════════════════════════════════════════════ --}}
<header class="bg-surface border-b border-border sticky top-0 z-30">
    <div class="max-w-[1400px] mx-auto px-6 py-3 flex items-center gap-4">

        {{-- Logo / Brand --}}
        <div class="flex items-center gap-2 mr-4">
            <div class="w-8 h-8 rounded-lg bg-accent flex items-center justify-center flex-shrink-0">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <rect x="1" y="1" width="6" height="6" rx="1.5" fill="white"/>
                    <rect x="9" y="1" width="6" height="3" rx="1.5" fill="white" opacity="0.6"/>
                    <rect x="9" y="6" width="6" height="1.5" rx="0.75" fill="white" opacity="0.4"/>
                    <rect x="1" y="9" width="14" height="2.5" rx="1.25" fill="white" opacity="0.5"/>
                    <rect x="1" y="13" width="9" height="2" rx="1" fill="white" opacity="0.35"/>
                </svg>
            </div>
            <span class="font-display font-700 text-ink text-[15px] hidden sm:block">FormCraft</span>
        </div>

        {{-- Form Title Input --}}
        <div class="flex-1 max-w-md">
            <div class="relative">
                <input
                    type="text"
                    x-model="formTitle"
                    maxlength="200"
                    placeholder="Untitled Form"
                    class="fb-input w-full bg-canvas border border-border rounded-lg px-3 py-1.5 text-sm font-display font-600 text-ink placeholder-muted transition-all pr-16"
                    style="font-family:'Syne',sans-serif;"
                />
                <span
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted tabular-nums"
                    x-text="formTitle.length + '/200'"
                ></span>
            </div>
            {{-- Submission URL --}}
            <div class="flex items-center gap-1 mt-0.5 ml-1">
                <svg width="10" height="10" viewBox="0 0 10 10" fill="none" class="text-muted flex-shrink-0">
                    <path d="M1 5h8M5 1l4 4-4 4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-[10px] text-muted font-mono" x-text="submissionUrl"></span>
            </div>
        </div>

        {{-- Tab Bar --}}
        <div class="flex items-center gap-1 bg-canvas border border-border rounded-lg p-1 ml-auto">
            <button
                @click="activeMainTab = 'editor'"
                :class="activeMainTab === 'editor' ? 'bg-surface text-ink shadow-sm' : 'text-muted hover:text-ink'"
                class="px-4 py-1.5 rounded-md text-xs font-600 transition-all"
                style="font-family:'DM Sans',sans-serif; font-weight:600;"
            >Form Editor</button>
            <button
                @click="activeMainTab = 'settings'"
                :class="activeMainTab === 'settings' ? 'bg-surface text-ink shadow-sm' : 'text-muted hover:text-ink'"
                class="px-4 py-1.5 rounded-md text-xs font-600 transition-all"
                style="font-family:'DM Sans',sans-serif; font-weight:600;"
            >Settings</button>
            <button
                @click="previewMode = !previewMode"
                :class="previewMode ? 'bg-accent text-white shadow-sm' : 'text-muted hover:text-ink'"
                class="px-4 py-1.5 rounded-md text-xs font-600 transition-all flex items-center gap-1.5"
                style="font-family:'DM Sans',sans-serif; font-weight:600;"
            >
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M1 6s2-4 5-4 5 4 5 4-2 4-5 4-5-4-5-4z" stroke="currentColor" stroke-width="1.2"/>
                    <circle cx="6" cy="6" r="1.5" stroke="currentColor" stroke-width="1.2"/>
                </svg>
                Preview
            </button>
        </div>

        {{-- Undo / Redo --}}
        <div class="flex items-center gap-1">
            <button
                @click="undo()"
                :disabled="historyIndex <= 0"
                :class="historyIndex <= 0 ? 'opacity-30 cursor-not-allowed' : 'hover:bg-canvas hover:text-ink'"
                class="w-8 h-8 rounded-lg flex items-center justify-center text-muted transition-all"
                title="Undo (Ctrl+Z)"
            >
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M2 5H9a4 4 0 010 8H5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M2 5L5 2M2 5L5 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button
                @click="redo()"
                :disabled="historyIndex >= history.length - 1"
                :class="historyIndex >= history.length - 1 ? 'opacity-30 cursor-not-allowed' : 'hover:bg-canvas hover:text-ink'"
                class="w-8 h-8 rounded-lg flex items-center justify-center text-muted transition-all"
                title="Redo (Ctrl+Y)"
            >
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M12 5H5a4 4 0 000 8h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M12 5L9 2M12 5L9 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
</header>

{{-- ═══════════════════════════════════════════════
     SETTINGS TAB (placeholder)
═══════════════════════════════════════════════ --}}
<div x-show="activeMainTab === 'settings'" class="max-w-[600px] mx-auto px-6 py-16 text-center">
    <div class="w-16 h-16 bg-accent-light rounded-2xl flex items-center justify-center mx-auto mb-4">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#5B4CF5" stroke-width="1.8">
            <circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/>
        </svg>
    </div>
    <h2 class="font-display text-xl font-700 text-ink mb-2">Settings</h2>
    <p class="text-sm text-muted">Form settings panel coming soon. Switch back to Form Editor to build your form.</p>
</div>

{{-- ═══════════════════════════════════════════════
     MAIN EDITOR LAYOUT (two columns)
═══════════════════════════════════════════════ --}}
<main
    x-show="activeMainTab === 'editor'"
    class="max-w-[1400px] mx-auto px-6 py-5 flex gap-5"
    style="min-height: calc(100vh - 64px);"
>

    {{-- ─────────────────────────────────────────────
         LEFT COLUMN: Drop Canvas
    ───────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0" style="min-width: 0;">

        {{-- Canvas header --}}
        <div class="flex items-center justify-between mb-3">
            <div>
                <h1 class="font-display font-700 text-ink text-lg">Canvas</h1>
                <p class="text-xs text-muted mt-0.5" x-text="fields.length + ' field' + (fields.length !== 1 ? 's' : '') + ' placed'"></p>
            </div>
            <button
                x-show="fields.length > 0"
                @click="clearAll()"
                class="text-xs text-muted hover:text-danger transition-colors flex items-center gap-1"
            >
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M2 3h8M4 3V2h4v1M5 5.5v3M7 5.5v3M3 3l.5 7h5L9 3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
                Clear all
            </button>
        </div>

        {{-- Preview Mode --}}
        <div x-show="previewMode" class="bg-surface border border-border rounded-2xl p-8 mb-4 shadow-sm">
            <h3 class="font-display font-700 text-ink text-base mb-1" x-text="formTitle || 'Untitled Form'"></h3>
            <p class="text-xs text-muted mb-6" x-text="'Submits to: ' + submissionUrl"></p>

            <template x-for="field in fields" :key="field.id">
                <div class="mb-5">
                    <x-form-fields.preview-field />
                    <div x-html="renderPreviewField(field)"></div>
                </div>
            </template>

            <template x-if="fields.length === 0">
                <p class="text-sm text-muted text-center py-8">No fields added yet. Switch back to editor to add fields.</p>
            </template>
        </div>

        {{-- Drop Canvas --}}
        <div
            x-show="!previewMode"
            id="drop-canvas"
            class="flex-1 border-2 border-dashed border-border rounded-2xl bg-surface transition-all duration-200 custom-scroll overflow-y-auto relative"
            style="min-height: 520px;"
            @dragover.prevent="canvasDragOver = true"
            @dragleave="canvasDragOver = false"
            @drop="canvasDragOver = false"
            :class="{ 'drag-over-active': canvasDragOver }"
        >
            {{-- Empty state --}}
            <div
                x-show="fields.length === 0"
                class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none"
            >
                <div class="w-20 h-20 bg-accent-light rounded-2xl flex items-center justify-center mb-4">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                        <rect x="4" y="8" width="28" height="5" rx="2.5" fill="#5B4CF5" opacity="0.3"/>
                        <rect x="4" y="16" width="28" height="5" rx="2.5" fill="#5B4CF5" opacity="0.5"/>
                        <rect x="4" y="24" width="16" height="5" rx="2.5" fill="#5B4CF5" opacity="0.7"/>
                        <circle cx="28" cy="26.5" r="5" fill="#5B4CF5"/>
                        <path d="M25.5 26.5h5M28 24v5" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <p class="text-sm font-600 text-ink mb-1" style="font-family:'DM Sans',sans-serif;font-weight:600;">Drag elements from the right panel to build your form →</p>
                <p class="text-xs text-muted">Or click any field tile to add it instantly</p>
            </div>

            {{-- Field Cards --}}
            <div id="canvas-fields" class="p-4 space-y-2.5">
                <template x-for="(field, index) in fields" :key="field.id">
                    <div
                        class="field-card-enter group relative bg-surface border border-border rounded-xl p-4 transition-all hover:border-accent/40 hover:shadow-sm"
                        :class="{ 'border-accent ring-2 ring-accent/20 shadow-sm': selectedFieldId === field.id }"
                        :data-id="field.id"
                    >
                        {{-- Top row: drag handle + field type badge + actions --}}
                        <div class="flex items-center gap-2 mb-3">
                            {{-- Drag handle --}}
                            <div class="drag-handle cursor-grab active:cursor-grabbing text-muted hover:text-accent flex-shrink-0 touch-none" title="Drag to reorder">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                    <circle cx="4" cy="3" r="1.2" fill="currentColor"/>
                                    <circle cx="4" cy="7" r="1.2" fill="currentColor"/>
                                    <circle cx="4" cy="11" r="1.2" fill="currentColor"/>
                                    <circle cx="10" cy="3" r="1.2" fill="currentColor"/>
                                    <circle cx="10" cy="7" r="1.2" fill="currentColor"/>
                                    <circle cx="10" cy="11" r="1.2" fill="currentColor"/>
                                </svg>
                            </div>

                            {{-- Field type badge --}}
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-600 bg-accent-light text-accent" style="font-weight:600;">
                                <span x-text="getFieldIcon(field.type)"></span>
                                <span x-text="getFieldLabel(field.type)"></span>
                            </span>

                            {{-- Required badge --}}
                            <span x-show="field.required" class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-600 bg-red-50 text-danger" style="font-weight:600;">Required</span>

                            {{-- Spacer --}}
                            <div class="flex-1"></div>

                            {{-- Action icons --}}
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                {{-- Edit --}}
                                <button
                                    @click="selectField(field.id)"
                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-muted hover:text-accent hover:bg-accent-light transition-all"
                                    title="Edit field"
                                >
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                                        <path d="M9.5 1.5l2 2L4 11H2V9L9.5 1.5z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                {{-- Duplicate --}}
                                <button
                                    @click="duplicateField(field.id)"
                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-muted hover:text-success hover:bg-green-50 transition-all"
                                    title="Duplicate field"
                                >
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                                        <rect x="1" y="4" width="7" height="8" rx="1.5" stroke="currentColor" stroke-width="1.3"/>
                                        <path d="M4 4V3a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1h-1" stroke="currentColor" stroke-width="1.3"/>
                                    </svg>
                                </button>
                                {{-- Delete --}}
                                <button
                                    @click="confirmDelete(field.id)"
                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-muted hover:text-danger hover:bg-red-50 transition-all"
                                    title="Delete field"
                                >
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                                        <path d="M2 3.5h9M5 3.5V2.5h3v1M4 3.5l.5 7h4l.5-7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Field preview rendering --}}
                        <div class="pointer-events-none" x-html="renderFieldPreview(field)"></div>

                        {{-- Delete confirmation overlay --}}
                        <div
                            x-show="deleteConfirmId === field.id"
                            class="absolute inset-0 bg-white/95 rounded-xl flex items-center justify-center gap-3 border-2 border-danger/30"
                            @click.stop
                        >
                            <span class="text-sm text-ink font-500">Delete this field?</span>
                            <button @click="deleteField(field.id)" class="px-3 py-1.5 rounded-lg bg-danger text-white text-xs font-600 hover:bg-red-600 transition-colors" style="font-weight:600;">Delete</button>
                            <button @click="deleteConfirmId = null" class="px-3 py-1.5 rounded-lg border border-border text-xs font-600 hover:bg-canvas transition-colors" style="font-weight:600;">Cancel</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ─── Footer Actions ─── --}}
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-border">
            <button
                @click="cancelForm()"
                class="px-5 py-2.5 rounded-xl border-2 border-border text-sm font-600 text-muted hover:border-ink hover:text-ink transition-all"
                style="font-weight:600;"
            >Cancel</button>

            <div class="flex items-center gap-3">
                <span class="text-xs text-muted" x-show="fields.length > 0" x-text="fields.length + ' field' + (fields.length !== 1 ? 's' : '')"></span>
                <button
                    @click="exportJSON()"
                    class="px-6 py-2.5 rounded-xl bg-accent text-white text-sm font-600 hover:bg-accent-mid active:scale-95 transition-all shadow-sm flex items-center gap-2"
                    style="font-weight:600;"
                >
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M7 1v8M4 6l3 3 3-3M2 10v2a1 1 0 001 1h8a1 1 0 001-1v-2" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Next — Export JSON
                </button>
            </div>
        </div>
    </div>

    {{-- ─────────────────────────────────────────────
         RIGHT COLUMN: Field Palette / Options Panel
    ───────────────────────────────────────────── --}}
    <div class="w-[300px] flex-shrink-0 flex flex-col" style="min-width:280px; max-width:320px; position:sticky; top:72px; max-height:calc(100vh - 80px); overflow-y:auto;" class="custom-scroll">

        {{-- Panel tab bar --}}
        <div class="flex items-center gap-1 bg-surface border border-border rounded-xl p-1 mb-3">
            <button
                @click="activePanelTab = 'palette'"
                :class="activePanelTab === 'palette' ? 'bg-accent text-white shadow-sm' : 'text-muted hover:text-ink'"
                class="flex-1 py-1.5 rounded-lg text-xs font-600 transition-all flex items-center justify-center gap-1.5"
                style="font-weight:600;"
            >
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <rect x="1" y="1" width="4" height="4" rx="1" stroke="currentColor" stroke-width="1.2"/>
                    <rect x="7" y="1" width="4" height="4" rx="1" stroke="currentColor" stroke-width="1.2"/>
                    <rect x="1" y="7" width="4" height="4" rx="1" stroke="currentColor" stroke-width="1.2"/>
                    <rect x="7" y="7" width="4" height="4" rx="1" stroke="currentColor" stroke-width="1.2"/>
                </svg>
                Add Fields
            </button>
            <button
                @click="activePanelTab = 'options'"
                :class="activePanelTab === 'options' ? 'bg-accent text-white shadow-sm' : 'text-muted hover:text-ink'"
                class="flex-1 py-1.5 rounded-lg text-xs font-600 transition-all flex items-center justify-center gap-1.5"
                style="font-weight:600;"
            >
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M1 3h10M1 6h10M1 9h6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                    <circle cx="9.5" cy="9" r="1.5" stroke="currentColor" stroke-width="1.2"/>
                </svg>
                Field Options
            </button>
        </div>

        {{-- ══ ADD FIELDS PANEL ══ --}}
        <div x-show="activePanelTab === 'palette'" class="flex-1 bg-surface border border-border rounded-2xl overflow-y-auto flex flex-col custom-scroll">

            {{-- Section: Input Fields --}}
            <div class="p-3 border-b border-border">
                <p class="text-[10px] font-600 text-muted uppercase tracking-widest mb-2" style="font-weight:600;">Input Fields</p>
                <div id="palette-fields" class="grid grid-cols-2 gap-1.5">
                    @foreach ([
                        ['type' => 'text',     'icon' => 'T',  'label' => 'Text Input'],
                        ['type' => 'textarea', 'icon' => '¶',  'label' => 'Text Area'],
                        ['type' => 'number',   'icon' => '#',  'label' => 'Number'],
                        ['type' => 'email',    'icon' => '@',  'label' => 'Email'],
                        ['type' => 'phone',    'icon' => '☎',  'label' => 'Phone'],
                        ['type' => 'dropdown', 'icon' => '▾',  'label' => 'Dropdown'],
                        ['type' => 'radio',    'icon' => '◉',  'label' => 'Radio'],
                        ['type' => 'checkbox', 'icon' => '☑',  'label' => 'Checkboxes'],
                        ['type' => 'date',     'icon' => '📅', 'label' => 'Date Picker'],
                        ['type' => 'file',     'icon' => '⬆',  'label' => 'File Upload'],
                    ] as $field)
                    <div
                        class="palette-tile border border-border rounded-lg px-2.5 py-2 flex items-center gap-2 text-xs text-ink bg-canvas"
                        data-type="{{ $field['type'] }}"
                        @click="addFieldFromClick('{{ $field['type'] }}')"
                        title="Drag or click to add"
                    >
                        <span class="text-sm flex-shrink-0 w-5 text-center">{{ $field['icon'] }}</span>
                        <span class="font-500 leading-tight" style="font-weight:500;">{{ $field['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Section: Layout Fields --}}
            <div class="p-3 border-b border-border">
                <p class="text-[10px] font-600 text-muted uppercase tracking-widest mb-2" style="font-weight:600;">Layout</p>
                <div id="palette-layout" class="grid grid-cols-2 gap-1.5">
                    @foreach ([
                        ['type' => 'title',      'icon' => 'H1', 'label' => 'Title'],
                        ['type' => 'description','icon' => '≡',  'label' => 'Description'],
                        ['type' => 'newline',    'icon' => '↵',  'label' => 'New Line'],
                        ['type' => 'pagebreak',  'icon' => '⊟',  'label' => 'Page Break'],
                        ['type' => 'hidden',     'icon' => '◌',  'label' => 'Hidden Field'],
                    ] as $field)
                    <div
                        class="palette-tile border border-border rounded-lg px-2.5 py-2 flex items-center gap-2 text-xs text-ink bg-canvas"
                        data-type="{{ $field['type'] }}"
                        @click="addFieldFromClick('{{ $field['type'] }}')"
                        title="Drag or click to add"
                    >
                        <span class="text-xs font-700 flex-shrink-0 w-5 text-center text-accent" style="font-weight:700;">{{ $field['icon'] }}</span>
                        <span class="font-500 leading-tight" style="font-weight:500;">{{ $field['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Section: Location Fields --}}
            <div class="p-3">
                <p class="text-[10px] font-600 text-muted uppercase tracking-widest mb-2" style="font-weight:600;">Location</p>
                <div id="palette-location" class="grid grid-cols-2 gap-1.5">
                    @foreach ([
                        ['type' => 'state',         'icon' => '📍', 'label' => 'State'],
                        ['type' => 'city',           'icon' => '🏙', 'label' => 'City'],
                        ['type' => 'state_city',     'icon' => '🗺', 'label' => 'State & City'],
                    ] as $field)
                    <div
                        class="palette-tile border border-border rounded-lg px-2.5 py-2 flex items-center gap-2 text-xs text-ink bg-canvas"
                        data-type="{{ $field['type'] }}"
                        @click="addFieldFromClick('{{ $field['type'] }}')"
                        title="Drag or click to add"
                    >
                        <span class="text-sm flex-shrink-0 w-5 text-center">{{ $field['icon'] }}</span>
                        <span class="font-500 leading-tight" style="font-weight:500;">{{ $field['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ══ FIELD OPTIONS PANEL ══ --}}
        <div x-show="activePanelTab === 'options'" class="flex-1 bg-surface border border-border rounded-2xl flex flex-col overflow-hidden">

            {{-- No field selected state --}}
            <div x-show="!selectedFieldId" class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                <div class="w-14 h-14 rounded-xl bg-accent-light flex items-center justify-center mb-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#5B4CF5" stroke-width="1.8">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <p class="text-sm font-600 text-ink mb-1" style="font-weight:600;">No field selected</p>
                <p class="text-xs text-muted">Click the edit icon on a field to configure it here</p>
            </div>

            {{-- Field options form --}}
            <div x-show="selectedFieldId && selectedField" class="flex-1 flex flex-col overflow-hidden">

                {{-- Options header --}}
                <div class="p-4 border-b border-border flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-600 text-muted uppercase tracking-widest" style="font-weight:600;">Editing</p>
                        <p class="text-sm font-700 text-ink" style="font-family:'Syne',sans-serif;font-weight:700;" x-text="getFieldLabel(selectedField?.type)"></p>
                    </div>
                    <button
                        @click="selectedFieldId = null"
                        class="w-7 h-7 rounded-lg flex items-center justify-center text-muted hover:text-ink hover:bg-canvas transition-all"
                    >
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M2 2l8 8M10 2L2 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                {{-- Scrollable options --}}
                <div class="flex-1 overflow-y-auto custom-scroll p-4 space-y-4">

                    {{-- Label --}}
                    <div>
                        <label class="block text-[11px] font-600 text-muted uppercase tracking-wide mb-1.5" style="font-weight:600;">Label</label>
                        <input
                            type="text"
                            x-model="selectedField.label"
                            class="fb-input w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas transition-all"
                            placeholder="Field label"
                        />
                    </div>

                    {{-- Placeholder (for text-like fields) --}}
                    <div x-show="['text','textarea','number','email','phone'].includes(selectedField?.type)">
                        <label class="block text-[11px] font-600 text-muted uppercase tracking-wide mb-1.5" style="font-weight:600;">Placeholder</label>
                        <input
                            type="text"
                            x-model="selectedField.placeholder"
                            class="fb-input w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas transition-all"
                            placeholder="Placeholder text..."
                        />
                    </div>

                    {{-- Default Value --}}
                    <div x-show="['text','number','email','hidden'].includes(selectedField?.type)">
                        <label class="block text-[11px] font-600 text-muted uppercase tracking-wide mb-1.5" style="font-weight:600;">Default Value</label>
                        <input
                            type="text"
                            x-model="selectedField.defaultValue"
                            class="fb-input w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas transition-all"
                            placeholder="Default value..."
                        />
                    </div>

                    {{-- Min/Max Characters (text, textarea) --}}
                    <div x-show="['text','textarea'].includes(selectedField?.type)">
                        <label class="block text-[11px] font-600 text-muted uppercase tracking-wide mb-1.5" style="font-weight:600;">Character Limits</label>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <p class="text-xs text-muted mb-1">Min chars</p>
                                <input
                                    type="number"
                                    x-model.number="selectedField.minChars"
                                    min="0"
                                    class="fb-input w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas transition-all"
                                    placeholder="0"
                                />
                            </div>
                            <div>
                                <p class="text-xs text-muted mb-1">Max chars</p>
                                <input
                                    type="number"
                                    x-model.number="selectedField.maxChars"
                                    min="0"
                                    class="fb-input w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas transition-all"
                                    placeholder="∞"
                                />
                            </div>
                        </div>
                    </div>

                    {{-- Options list (dropdown, radio, checkbox) --}}
                    <div x-show="['dropdown','radio','checkbox'].includes(selectedField?.type)">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-[11px] font-600 text-muted uppercase tracking-wide" style="font-weight:600;">Options</label>
                            <button
                                @click="addOption()"
                                class="text-[10px] font-600 text-accent hover:text-accent-mid flex items-center gap-1 transition-colors"
                                style="font-weight:600;"
                            >
                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
                                    <path d="M5 1v8M1 5h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                                Add option
                            </button>
                        </div>
                        <div class="space-y-1.5">
                            <template x-for="(option, idx) in (selectedField?.options || [])" :key="idx">
                                <div class="flex items-center gap-2">
                                    <span class="w-5 h-5 rounded flex items-center justify-center bg-canvas border border-border flex-shrink-0 text-[10px] text-muted" x-text="idx + 1"></span>
                                    <input
                                        type="text"
                                        x-model="selectedField.options[idx]"
                                        class="fb-input flex-1 border border-border rounded-lg px-2.5 py-1.5 text-sm text-ink bg-canvas transition-all"
                                        :placeholder="'Option ' + (idx + 1)"
                                    />
                                    <button
                                        @click="removeOption(idx)"
                                        class="w-6 h-6 rounded flex items-center justify-center text-muted hover:text-danger hover:bg-red-50 transition-all flex-shrink-0"
                                    >
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none">
                                            <path d="M2 2l6 6M8 2L2 8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Required toggle --}}
                    <div class="flex items-center justify-between py-2 border-t border-border">
                        <div>
                            <p class="text-sm font-500 text-ink" style="font-weight:500;">Required</p>
                            <p class="text-xs text-muted">Field must be filled</p>
                        </div>
                        <button
                            @click="selectedField.required = !selectedField.required"
                            class="relative w-10 h-5.5 rounded-full toggle-track flex-shrink-0"
                            :class="selectedField?.required ? 'bg-accent' : 'bg-border'"
                            style="height:22px; width:40px;"
                        >
                            <span
                                class="absolute top-0.5 left-0.5 w-[18px] h-[18px] rounded-full bg-white shadow-sm toggle-thumb"
                                :class="selectedField?.required ? 'translate-x-[18px]' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- CSS Class --}}
                    <div>
                        <label class="block text-[11px] font-600 text-muted uppercase tracking-wide mb-1.5" style="font-weight:600;">CSS Class</label>
                        <input
                            type="text"
                            x-model="selectedField.cssClass"
                            class="fb-input w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas transition-all font-mono"
                            placeholder="e.g. custom-input"
                        />
                    </div>

                    {{-- Remove element --}}
                    <div class="pt-2 border-t border-border">
                        <button
                            @click="confirmDelete(selectedField.id); selectedFieldId = null; activePanelTab = 'palette'"
                            class="w-full py-2 rounded-lg border-2 border-danger/30 text-danger text-xs font-600 hover:bg-red-50 hover:border-danger transition-all flex items-center justify-center gap-2"
                            style="font-weight:600;"
                        >
                            <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                                <path d="M2 3.5h9M5 3.5V2.5h3v1M4 3.5l.5 7h4l.5-7" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                            </svg>
                            Remove Element
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- ═══════════════════════════════════════════════
     JSON EXPORT MODAL
═══════════════════════════════════════════════ --}}
<div
    x-show="showJsonModal"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-ink/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
    @click.self="showJsonModal = false"
>
    <div
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="bg-surface rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col max-h-[85vh]"
    >
        {{-- Modal header --}}
        <div class="flex items-center justify-between p-5 border-b border-border">
            <div>
                <h3 class="font-display font-700 text-ink text-base">Form JSON Schema</h3>
                <p class="text-xs text-muted mt-0.5" x-text="fields.length + ' fields exported'"></p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    @click="copyJSON()"
                    class="px-4 py-1.5 rounded-lg border border-border text-xs font-600 text-ink hover:bg-canvas transition-all flex items-center gap-1.5"
                    style="font-weight:600;"
                >
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <rect x="1" y="4" width="7" height="8" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                        <path d="M4 4V3a1 1 0 011-1h5a1 1 0 011 1v6a1 1 0 01-1 1H9" stroke="currentColor" stroke-width="1.2"/>
                    </svg>
                    <span x-text="jsonCopied ? 'Copied!' : 'Copy'"></span>
                </button>
                <button
                    @click="showJsonModal = false"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-muted hover:text-ink hover:bg-canvas transition-all"
                >
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M2 2l10 10M12 2L2 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- JSON content --}}
        <div class="flex-1 overflow-y-auto custom-scroll p-5">
            <pre class="text-xs font-mono text-ink bg-canvas rounded-xl p-4 overflow-x-auto whitespace-pre leading-relaxed" x-text="jsonOutput"></pre>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════
     TOAST NOTIFICATION
═══════════════════════════════════════════════ --}}
<div
    x-show="toast.show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-x-full"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-full"
    class="fixed top-5 right-5 z-50 flex items-center gap-3 bg-ink text-white px-4 py-3 rounded-xl shadow-xl"
>
    <span class="text-sm" x-text="toast.message"></span>
</div>

{{-- ═══════════════════════════════════════════════
     ALPINE.JS COMPONENT
═══════════════════════════════════════════════ --}}
<script>
function formBuilder() {
    return {
        // ── Core state ──────────────────────────────────────────
        formTitle: '',
        submissionUrl: '/forms/submit',
        fields: [],
        activeMainTab: 'editor',
        activePanelTab: 'palette',
        selectedFieldId: null,
        canvasDragOver: false,
        previewMode: false,
        deleteConfirmId: null,

        // JSON modal
        showJsonModal: false,
        jsonOutput: '',
        jsonCopied: false,

        // Toast
        toast: { show: false, message: '' },

        // Undo/Redo
        history: [],
        historyIndex: -1,
        isHistoryAction: false,

        // ── Computed ─────────────────────────────────────────────
        get selectedField() {
            if (!this.selectedFieldId) return null;
            return this.fields.find(f => f.id === this.selectedFieldId) || null;
        },

        // ── Init ─────────────────────────────────────────────────
        init() {
            // Load from localStorage if available
            const saved = localStorage.getItem('formcraft_state');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    this.formTitle = parsed.formTitle || '';
                    this.fields = parsed.fields || [];
                    if (this.fields.length > 0) {
                        this.showToast('✓ Previous session restored');
                    }
                } catch(e) {}
            }
            this.saveToHistory();

            // Watch for changes to persist
            this.$watch('fields', () => {
                if (!this.isHistoryAction) this.saveToHistory();
                this.persistToStorage();
            }, { deep: true });

            this.$watch('formTitle', () => this.persistToStorage());
        },

        persistToStorage() {
            localStorage.setItem('formcraft_state', JSON.stringify({
                formTitle: this.formTitle,
                fields: this.fields
            }));
        },

        // ── Sortable init ─────────────────────────────────────────
        initSortable() {
            this.$nextTick(() => {
                const canvas  = document.getElementById('canvas-fields');
                if (!canvas) return;

                // Shared palette config — applied to all three palette sections
                const paletteConfig = {
                    group: { name: 'fields', pull: 'clone', put: false },
                    sort: false,
                    animation: 120,
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    dragClass: 'sortable-drag',
                    onStart: () => { this.canvasDragOver = false; },
                };

                // Initialize Sortable on all three palette sections
                ['palette-fields', 'palette-layout', 'palette-location'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) Sortable.create(el, paletteConfig);
                });

                // Canvas → accept + reorder
                Sortable.create(canvas, {
                    group: { name: 'fields', pull: false, put: true },
                    animation: 150,
                    handle: '.drag-handle',
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    dragClass: 'sortable-drag',

                    onAdd: (evt) => {
                        // A palette tile was dropped
                        const type = evt.item.dataset.type;
                        const newIndex = evt.newIndex;

                        // Remove the DOM element Sortable inserted (Alpine manages DOM)
                        evt.item.parentNode.removeChild(evt.item);

                        // Add field at correct position
                        const field = this.createField(type);
                        this.fields.splice(newIndex, 0, field);
                        this.canvasDragOver = false;
                        this.showToast(`✓ ${this.getFieldLabel(type)} added`);
                    },

                    onUpdate: (evt) => {
                        // Revert SortableJS DOM move — Alpine x-for re-renders from state
                        const parent = evt.from;
                        if (evt.newIndex < evt.oldIndex) {
                            parent.insertBefore(evt.item, parent.children[evt.oldIndex + 1] || null);
                        } else {
                            parent.insertBefore(evt.item, parent.children[evt.oldIndex]);
                        }
                        // Now update state; Alpine will re-render correctly
                        const movedField = this.fields.splice(evt.oldIndex, 1)[0];
                        this.fields.splice(evt.newIndex, 0, movedField);
                    },

                    onOver: () => { this.canvasDragOver = true; },
                    onLeave: () => { this.canvasDragOver = false; },
                });
            });
        },

        // ── Field factory ─────────────────────────────────────────
        createField(type) {
            const field = {
                id: 'field_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6),
                type,
                label: this.getFieldLabel(type),
                placeholder: '',
                required: false,
                cssClass: '',
                defaultValue: '',
                minChars: null,
                maxChars: null,
                options: [],
            };
            // Set sensible defaults per type
            const placeholderMap = {
                text: 'Enter text...',
                textarea: 'Enter your message...',
                number: 'Enter a number...',
                email: 'you@example.com',
                phone: '+91 00000 00000',
            };
            if (placeholderMap[type]) field.placeholder = placeholderMap[type];
            if (['dropdown','radio','checkbox'].includes(type)) {
                field.options = ['Option 1', 'Option 2', 'Option 3'];
            }
            return field;
        },

        addFieldFromClick(type) {
            const field = this.createField(type);
            this.fields.push(field);
            this.showToast(`✓ ${this.getFieldLabel(type)} added`);
            // Auto-open options
            this.selectedFieldId = field.id;
            this.activePanelTab = 'options';
        },

        // ── Field actions ─────────────────────────────────────────
        selectField(id) {
            this.selectedFieldId = id;
            this.activePanelTab = 'options';
        },

        duplicateField(id) {
            const idx = this.fields.findIndex(f => f.id === id);
            if (idx === -1) return;
            const clone = JSON.parse(JSON.stringify(this.fields[idx]));
            clone.id = 'field_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
            clone.label += ' (copy)';
            this.fields.splice(idx + 1, 0, clone);
            this.showToast('✓ Field duplicated');
        },

        confirmDelete(id) {
            this.deleteConfirmId = id;
        },

        deleteField(id) {
            this.fields = this.fields.filter(f => f.id !== id);
            if (this.selectedFieldId === id) this.selectedFieldId = null;
            this.deleteConfirmId = null;
            this.showToast('✓ Field removed');
        },

        clearAll() {
            if (!confirm('Clear all fields from the canvas?')) return;
            this.fields = [];
            this.selectedFieldId = null;
            this.showToast('Canvas cleared');
        },

        cancelForm() {
            if (!confirm('Discard all changes and start over?')) return;
            this.fields = [];
            this.formTitle = '';
            this.selectedFieldId = null;
            localStorage.removeItem('formcraft_state');
            this.showToast('Form reset');
        },

        // Options list helpers
        addOption() {
            if (!this.selectedField) return;
            if (!this.selectedField.options) this.selectedField.options = [];
            this.selectedField.options.push('Option ' + (this.selectedField.options.length + 1));
        },
        removeOption(idx) {
            if (!this.selectedField) return;
            this.selectedField.options.splice(idx, 1);
        },

        // ── Export JSON ───────────────────────────────────────────
        exportJSON() {
            const schema = {
                title: this.formTitle || 'Untitled Form',
                submissionUrl: this.submissionUrl,
                createdAt: new Date().toISOString(),
                fields: this.fields.map(f => {
                    const out = {
                        id: f.id,
                        type: f.type,
                        label: f.label,
                        required: f.required,
                        cssClass: f.cssClass || '',
                    };
                    if (f.placeholder)   out.placeholder  = f.placeholder;
                    if (f.defaultValue)  out.defaultValue = f.defaultValue;
                    if (f.minChars != null && f.minChars !== '') out.minChars = f.minChars;
                    if (f.maxChars != null && f.maxChars !== '') out.maxChars = f.maxChars;
                    if (f.options && f.options.length > 0) out.options = f.options;
                    return out;
                })
            };
            this.jsonOutput = JSON.stringify(schema, null, 2);
            this.showJsonModal = true;
            console.log('Form JSON Schema:', schema);
        },

        copyJSON() {
            navigator.clipboard.writeText(this.jsonOutput).then(() => {
                this.jsonCopied = true;
                setTimeout(() => { this.jsonCopied = false; }, 2000);
            });
        },

        // ── Undo / Redo ───────────────────────────────────────────
        saveToHistory() {
            const snapshot = JSON.stringify(this.fields);
            // Trim future history
            this.history = this.history.slice(0, this.historyIndex + 1);
            this.history.push(snapshot);
            if (this.history.length > 50) this.history.shift();
            this.historyIndex = this.history.length - 1;
        },

        undo() {
            if (this.historyIndex <= 0) return;
            this.historyIndex--;
            this.isHistoryAction = true;
            this.fields = JSON.parse(this.history[this.historyIndex]);
            this.$nextTick(() => { this.isHistoryAction = false; });
            this.showToast('↩ Undo');
        },

        redo() {
            if (this.historyIndex >= this.history.length - 1) return;
            this.historyIndex++;
            this.isHistoryAction = true;
            this.fields = JSON.parse(this.history[this.historyIndex]);
            this.$nextTick(() => { this.isHistoryAction = false; });
            this.showToast('↪ Redo');
        },

        // ── Toast ─────────────────────────────────────────────────
        showToast(message) {
            this.toast.message = message;
            this.toast.show = true;
            setTimeout(() => { this.toast.show = false; }, 2500);
        },

        // ── Field metadata ────────────────────────────────────────
        getFieldLabel(type) {
            const labels = {
                text: 'Text Input', textarea: 'Text Area', number: 'Number Input',
                email: 'Email Input', phone: 'Phone Input', dropdown: 'Dropdown',
                radio: 'Radio Buttons', checkbox: 'Checkboxes', date: 'Date Picker',
                file: 'File Upload', title: 'Title', description: 'Description',
                newline: 'New Line', pagebreak: 'Page Break', hidden: 'Hidden Field',
                state: 'State', city: 'City', state_city: 'State & City',
            };
            return labels[type] || type;
        },

        getFieldIcon(type) {
            const icons = {
                text: 'T', textarea: '¶', number: '#', email: '@', phone: '☎',
                dropdown: '▾', radio: '◉', checkbox: '☑', date: '📅', file: '⬆',
                title: 'H1', description: '≡', newline: '↵', pagebreak: '⊟',
                hidden: '◌', state: '📍', city: '🏙', state_city: '🗺',
            };
            return icons[type] || '□';
        },

        // ── Field preview render (canvas) ─────────────────────────
        renderFieldPreview(field) {
            const labelHtml = `<label class="block text-xs font-600 text-gray-700 mb-1.5" style="font-weight:600;">${this.escHtml(field.label)}${field.required ? ' <span class="text-red-500">*</span>' : ''}</label>`;
            const baseInput = `border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-400 bg-gray-50 w-full`;

            switch (field.type) {
                case 'text':
                case 'email':
                case 'phone':
                    return `${labelHtml}<div class="${baseInput}">${this.escHtml(field.placeholder || 'Text input...')}</div>`;

                case 'number':
                    return `${labelHtml}<div class="${baseInput}">${this.escHtml(field.placeholder || 'Number input...')}</div>`;

                case 'textarea':
                    return `${labelHtml}<div class="${baseInput} h-16 flex items-start pt-2">${this.escHtml(field.placeholder || 'Text area...')}</div>`;

                case 'dropdown':
                    return `${labelHtml}<div class="${baseInput} flex items-center justify-between"><span>${field.options?.[0] || 'Select an option...'}</span><span class="text-gray-300">▾</span></div>`;

                case 'radio': {
                    const opts = (field.options || ['Option 1','Option 2']).slice(0,3);
                    const items = opts.map(o => `<div class="flex items-center gap-2"><div class="w-3.5 h-3.5 rounded-full border-2 border-gray-300 bg-white flex-shrink-0"></div><span class="text-sm text-gray-500">${this.escHtml(o)}</span></div>`).join('');
                    return `${labelHtml}<div class="space-y-1.5">${items}</div>`;
                }

                case 'checkbox': {
                    const opts = (field.options || ['Option 1','Option 2']).slice(0,3);
                    const items = opts.map(o => `<div class="flex items-center gap-2"><div class="w-3.5 h-3.5 rounded border-2 border-gray-300 bg-white flex-shrink-0"></div><span class="text-sm text-gray-500">${this.escHtml(o)}</span></div>`).join('');
                    return `${labelHtml}<div class="space-y-1.5">${items}</div>`;
                }

                case 'date':
                    return `${labelHtml}<div class="${baseInput} flex items-center justify-between"><span class="text-gray-400">mm / dd / yyyy</span><span class="text-gray-300">📅</span></div>`;

                case 'file':
                    return `${labelHtml}<div class="border-2 border-dashed border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-400 text-center bg-gray-50">⬆ Click or drag to upload</div>`;

                case 'title':
                    return `<h2 class="text-base font-700 text-ink" style="font-family:'Syne',sans-serif;font-weight:700;">${this.escHtml(field.label)}</h2>`;

                case 'description':
                    return `<p class="text-sm text-gray-500">${this.escHtml(field.label)}</p>`;

                case 'newline':
                    return `<div class="flex items-center gap-2"><hr class="flex-1 border-dashed border-gray-200"/><span class="text-xs text-gray-400 flex-shrink-0">New Line</span><hr class="flex-1 border-dashed border-gray-200"/></div>`;

                case 'pagebreak':
                    return `<div class="flex items-center gap-2"><hr class="flex-1 border-gray-300"/><span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full flex-shrink-0">Page Break</span><hr class="flex-1 border-gray-300"/></div>`;

                case 'hidden':
                    return `<div class="flex items-center gap-2 py-1"><span class="text-xs bg-yellow-50 text-yellow-700 border border-yellow-200 px-2 py-1 rounded-lg">Hidden field: <strong>${this.escHtml(field.label)}</strong></span></div>`;

                case 'state':
                    return `${labelHtml}<div class="${baseInput} flex items-center justify-between"><span>Select state...</span><span class="text-gray-300">▾</span></div>`;

                case 'city':
                    return `${labelHtml}<div class="${baseInput} flex items-center justify-between"><span>Select city...</span><span class="text-gray-300">▾</span></div>`;

                case 'state_city':
                    return `${labelHtml}<div class="grid grid-cols-2 gap-2">
                        <div class="${baseInput} flex items-center justify-between"><span>State</span><span class="text-gray-300">▾</span></div>
                        <div class="${baseInput} flex items-center justify-between"><span>City</span><span class="text-gray-300">▾</span></div>
                    </div>`;

                default:
                    return `${labelHtml}<div class="${baseInput}">${this.escHtml(field.type)} field</div>`;
            }
        },

        // ── Preview mode render ───────────────────────────────────
        renderPreviewField(field) {
            const labelHtml = `<label class="block text-sm font-600 text-ink mb-1.5" style="font-weight:600;">${this.escHtml(field.label)}${field.required ? ' <span class="text-red-500">*</span>' : ''}</label>`;
            const inputClass = `w-full border border-border rounded-lg px-3 py-2 text-sm text-ink bg-canvas focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/10 ${field.cssClass}`;

            switch (field.type) {
                case 'text':
                case 'email':
                case 'phone':
                    return `${labelHtml}<input type="${field.type}" class="${inputClass}" placeholder="${this.escHtml(field.placeholder)}" value="${this.escHtml(field.defaultValue || '')}" />`;
                case 'number':
                    return `${labelHtml}<input type="number" class="${inputClass}" placeholder="${this.escHtml(field.placeholder)}" />`;
                case 'textarea':
                    return `${labelHtml}<textarea class="${inputClass} resize-none h-24" placeholder="${this.escHtml(field.placeholder)}"></textarea>`;
                case 'dropdown':
                    const opts = (field.options || []).map(o => `<option>${this.escHtml(o)}</option>`).join('');
                    return `${labelHtml}<select class="${inputClass}"><option value="">Select...</option>${opts}</select>`;
                case 'radio': {
                    const items = (field.options || []).map(o => `<label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${field.id}" class="accent-accent"/><span class="text-sm text-ink">${this.escHtml(o)}</span></label>`).join('');
                    return `${labelHtml}<div class="space-y-2">${items}</div>`;
                }
                case 'checkbox': {
                    const items = (field.options || []).map(o => `<label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" class="accent-accent"/><span class="text-sm text-ink">${this.escHtml(o)}</span></label>`).join('');
                    return `${labelHtml}<div class="space-y-2">${items}</div>`;
                }
                case 'date':
                    return `${labelHtml}<input type="date" class="${inputClass}" />`;
                case 'file':
                    return `${labelHtml}<input type="file" class="w-full text-sm text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-accent-light file:text-accent file:font-600 hover:file:bg-accent hover:file:text-white file:transition-all file:cursor-pointer" />`;
                case 'title':
                    return `<h2 class="text-xl font-display font-700 text-ink">${this.escHtml(field.label)}</h2>`;
                case 'description':
                    return `<p class="text-sm text-muted">${this.escHtml(field.label)}</p>`;
                case 'newline':
                    return `<div class="py-1"></div>`;
                case 'pagebreak':
                    return `<hr class="border-border my-4"/>`;
                case 'hidden':
                    return `<input type="hidden" name="${field.id}" value="${this.escHtml(field.defaultValue || '')}" />`;
                case 'state':
                    return `${labelHtml}<select class="${inputClass}"><option value="">Select State</option><option>Maharashtra</option><option>Delhi</option><option>Karnataka</option><option>Tamil Nadu</option><option>Uttar Pradesh</option></select>`;
                case 'city':
                    return `${labelHtml}<select class="${inputClass}"><option value="">Select City</option><option>Mumbai</option><option>Delhi</option><option>Bangalore</option><option>Chennai</option><option>Farrukhabad</option></select>`;
                case 'state_city':
                    return `${labelHtml}<div class="grid grid-cols-2 gap-3">
                        <select class="${inputClass}"><option value="">Select State</option><option>Maharashtra</option><option>Delhi</option><option>Karnataka</option></select>
                        <select class="${inputClass}"><option value="">Select City</option><option>Mumbai</option><option>Delhi</option><option>Bangalore</option></select>
                    </div>`;
                default:
                    return `${labelHtml}<input type="text" class="${inputClass}" placeholder="${field.type} field" />`;
            }
        },

        escHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        },
    };
}
</script>

</body>
</html>
