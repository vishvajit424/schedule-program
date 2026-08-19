<x-common.component-card title="Add New Session">

    <form action="{{ route('sessions.store') }}" method="POST">
        @csrf

        <div x-data="{ activeTab: 'details' }">

            {{-- =========================
                TABS
            ========================== --}}
            <div class="mb-6 border-b border-gray-200 dark:border-gray-700">

                <nav class="flex gap-6 overflow-x-auto">

                    {{-- Session Details --}}
                    <button
                        type="button"
                        @click="activeTab = 'details'"
                        :class="activeTab === 'details'
                            ? 'border-brand-500 text-brand-500'
                            : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="whitespace-nowrap border-b-2 px-1 pb-3 text-sm font-medium transition">
                        Session Details
                    </button>

                    {{-- Speakers --}}
                    <button
                        type="button"
                        @click="activeTab = 'speakers'"
                        :class="activeTab === 'speakers'
                            ? 'border-brand-500 text-brand-500'
                            : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="whitespace-nowrap border-b-2 px-1 pb-3 text-sm font-medium transition">
                        Speakers
                    </button>

                    {{-- Chairpersons --}}
                    <button
                        type="button"
                        @click="activeTab = 'chairpersons'"
                        :class="activeTab === 'chairpersons'
                            ? 'border-brand-500 text-brand-500'
                            : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="whitespace-nowrap border-b-2 px-1 pb-3 text-sm font-medium transition">
                        Chairpersons
                    </button>

                    {{-- Abstract --}}
                    <button
                        type="button"
                        @click="activeTab = 'abstract'"
                        :class="activeTab === 'abstract'
                            ? 'border-brand-500 text-brand-500'
                            : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="whitespace-nowrap border-b-2 px-1 pb-3 text-sm font-medium transition">
                        Abstract
                    </button>

                    {{-- Settings --}}
                    <button
                        type="button"
                        @click="activeTab = 'settings'"
                        :class="activeTab === 'settings'
                            ? 'border-brand-500 text-brand-500'
                            : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="whitespace-nowrap border-b-2 px-1 pb-3 text-sm font-medium transition">
                        Settings
                    </button>

                </nav>

            </div>


            {{-- =====================================================
                SESSION DETAILS
            ====================================================== --}}
            <div x-show="activeTab === 'details'" x-cloak>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Session Title --}}
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Session Title <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            placeholder="Enter session title"
                            value="{{ old('title') }}"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        />
                    </div>


                    {{-- Session Type --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Session Type <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="session_type_id"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <option value="">Select Session Type</option>
                            <option value="symposium">Symposium</option>
                            <option value="panel">Panel Discussion</option>
                            <option value="workshop">Workshop</option>
                            <option value="lecture">Lecture</option>
                            <option value="wet_lab">Wet Lab</option>
                            <option value="quiz">Quiz</option>
                            <option value="award">Award Session</option>
                            <option value="other">Other</option>

                        </select>
                    </div>


                    {{-- Track --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Track
                        </label>

                        <select
                            name="track_id"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <option value="">Select Track</option>

                            @foreach($tracks ?? [] as $track)
                                <option value="{{ $track->id }}">
                                    {{ $track->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- Organization --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Organization / Society
                        </label>

                        <select
                            name="organization_id"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <option value="">Select Organization</option>

                            @foreach($organizations ?? [] as $organization)
                                <option value="{{ $organization->id }}">
                                    {{ $organization->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- Hall --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Hall <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="hall_id"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

                            <option value="">Select Hall</option>

                            @foreach($halls ?? [] as $hall)
                                <option value="{{ $hall->id }}">
                                    {{ $hall->hall_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- Date --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Date <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="date"
                            name="session_date"
                            value="{{ old('session_date') }}"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>


                    {{-- Start Time --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Start Time <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            name="start_time"
                            value="{{ old('start_time') }}"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>


                    {{-- End Time --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            End Time <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            name="end_time"
                            value="{{ old('end_time') }}"
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>


                    {{-- Description --}}
                    <div class="md:col-span-2">

                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Description / Overview
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            placeholder="Enter session description..."
                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        >{{ old('description') }}</textarea>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                SPEAKERS
            ====================================================== --}}
            <div x-show="activeTab === 'speakers'" x-cloak>

                <div class="mb-5 flex items-center justify-between">

                    <div>
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white">
                            Session Speakers
                        </h3>

                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Add speakers and presentations for this session.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4"/>
                        </svg>

                        Add Speaker

                    </button>

                </div>


                {{-- Speaker Row --}}
                <div class="space-y-4">

                    <div class="rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">

                            {{-- Speaker --}}
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Speaker
                                </label>

                                <select
                                    name="speakers[0][speaker_id]"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                                    <option value="">Select Speaker</option>

                                    @foreach($speakers ?? [] as $speaker)
                                        <option value="{{ $speaker->id }}">
                                            {{ $speaker->display_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>


                            {{-- Presentation Title --}}
                            <div class="lg:col-span-2">

                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Presentation Title
                                </label>

                                <input
                                    type="text"
                                    name="speakers[0][presentation_title]"
                                    placeholder="Enter presentation title"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 placeholder:text-gray-400 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                />

                            </div>


                            {{-- Order --}}
                            <div>

                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Order
                                </label>

                                <input
                                    type="number"
                                    name="speakers[0][presentation_order]"
                                    value="1"
                                    min="1"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                                />

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                CHAIRPERSONS
            ====================================================== --}}
            <div x-show="activeTab === 'chairpersons'" x-cloak>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                    {{-- Chairman --}}
                    <div class="rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            Chairman
                        </h4>

                        <select
                            name="chairpersons[chairman][]"
                            multiple
                            class="h-36 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            @foreach($speakers ?? [] as $speaker)
                                <option value="{{ $speaker->id }}">
                                    {{ $speaker->display_name }}
                                </option>
                            @endforeach

                        </select>

                        <p class="mt-2 text-xs text-gray-500">
                            Multiple chairpersons can be selected.
                        </p>

                    </div>


                    {{-- Co-Chairman --}}
                    <div class="rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            Co-Chairman
                        </h4>

                        <select
                            name="chairpersons[co_chairman][]"
                            multiple
                            class="h-36 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            @foreach($speakers ?? [] as $speaker)
                                <option value="{{ $speaker->id }}">
                                    {{ $speaker->display_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>


                    {{-- Convenor --}}
                    <div class="rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            Convenor
                        </h4>

                        <select
                            name="chairpersons[convenor][]"
                            multiple
                            class="h-36 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            @foreach($speakers ?? [] as $speaker)
                                <option value="{{ $speaker->id }}">
                                    {{ $speaker->display_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>


                    {{-- Co-Convenor --}}
                    <div class="rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            Co-Convenor
                        </h4>

                        <select
                            name="chairpersons[co_convenor][]"
                            multiple
                            class="h-36 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            @foreach($speakers ?? [] as $speaker)
                                <option value="{{ $speaker->id }}">
                                    {{ $speaker->display_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>


                    {{-- Moderator --}}
                    <div class="rounded-xl border border-gray-200 p-5 dark:border-gray-700 lg:col-span-2">

                        <h4 class="mb-4 text-sm font-semibold text-gray-800 dark:text-white">
                            Moderator
                        </h4>

                        <select
                            name="chairpersons[moderator][]"
                            multiple
                            class="h-36 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            @foreach($speakers ?? [] as $speaker)
                                <option value="{{ $speaker->id }}">
                                    {{ $speaker->display_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                ABSTRACT
            ====================================================== --}}
            <div x-show="activeTab === 'abstract'" x-cloak>

                <div class="space-y-5">

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Abstract
                        </label>

                        <textarea
                            name="abstract"
                            rows="10"
                            placeholder="Enter session abstract..."
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >{{ old('abstract') }}</textarea>
                    </div>


                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Learning Objectives
                        </label>

                        <textarea
                            name="learning_objectives"
                            rows="6"
                            placeholder="Enter learning objectives..."
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >{{ old('learning_objectives') }}</textarea>
                    </div>

                </div>

            </div>


            {{-- =====================================================
                SETTINGS
            ====================================================== --}}
            <div x-show="activeTab === 'settings'" x-cloak>

                <div class="space-y-5">

                    {{-- Status --}}
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">
                                Publish Session
                            </h4>

                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Make this session visible on the conference programme.
                            </p>
                        </div>

                        <label class="relative inline-flex cursor-pointer items-center">

                            <input
                                type="checkbox"
                                name="status"
                                value="published"
                                class="peer sr-only"
                            >

                            <div class="h-6 w-11 rounded-full bg-gray-200 peer-checked:bg-brand-500 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all peer-checked:after:translate-x-full peer-checked:after:border-white">
                            </div>

                        </label>

                    </div>


                    {{-- Featured --}}
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">
                                Featured Session
                            </h4>

                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Highlight this session on the programme.
                            </p>
                        </div>

                        <input
                            type="checkbox"
                            name="featured"
                            value="1"
                            class="h-5 w-5 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                        />

                    </div>


                    {{-- Registration Required --}}
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 p-5 dark:border-gray-700">

                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">
                                Registration Required
                            </h4>

                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Require delegates to register for this session.
                            </p>
                        </div>

                        <input
                            type="checkbox"
                            name="registration_required"
                            value="1"
                            class="h-5 w-5 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                        />

                    </div>


                    {{-- Display Order --}}
                    <div>

                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Display Order
                        </label>

                        <input
                            type="number"
                            name="display_order"
                            value="0"
                            min="0"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        />

                    </div>

                </div>

            </div>


            {{-- =====================================================
                FORM ACTIONS
            ====================================================== --}}
            <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-700">

                <a
                    href="{{ route('sessions') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-600 focus:outline-none focus:ring-3 focus:ring-brand-500/20">
                    Save Session
                </button>

            </div>

        </div>

    </form>

</x-common.component-card>