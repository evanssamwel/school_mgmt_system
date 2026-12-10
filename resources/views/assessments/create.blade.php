@extends('layouts.app')

@section('content')
    <div class="page-view">
        <div class="flex flex-wrap items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500">Record evidence of learner progress</p>
                <h2 class="text-gray-700 uppercase font-bold">New CBE Assessment</h2>
            </div>
            <a href="{{ route('assessments.index') }}" class="bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 rounded">Back to progress</a>
        </div>

        <div class="max-w-3xl rounded bg-white px-6 py-8 shadow-sm">
            <form action="{{ route('assessments.store') }}" method="POST">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="class_id" class="mb-1 block text-sm font-semibold text-gray-700">Class</label>
                        <select id="class_id" name="class_id" required class="w-full rounded border border-gray-300 bg-white px-3 py-2">
                            <option value="">Select class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" {{ (string) $selectedClassId === (string) $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="student_id" class="mb-1 block text-sm font-semibold text-gray-700">Learner</label>
                        <select id="student_id" name="student_id" required class="w-full rounded border border-gray-300 bg-white px-3 py-2">
                            <option value="">Select learner</option>
                            @foreach ($classes as $class)
                                @foreach ($class->students as $student)
                                    <option value="{{ $student->id }}" data-class-id="{{ $class->id }}" {{ (string) old('student_id') === (string) $student->id ? 'selected' : '' }}>
                                        {{ $student->user->name }} — {{ $class->class_name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                        @error('student_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="subject_id" class="mb-1 block text-sm font-semibold text-gray-700">Subject</label>
                        <select id="subject_id" name="subject_id" required class="w-full rounded border border-gray-300 bg-white px-3 py-2">
                            <option value="">Select subject</option>
                            @foreach ($subjects as $subjectOption)
                                <option value="{{ $subjectOption['subject']->id }}" data-class-ids="{{ implode(',', $subjectOption['class_ids']) }}" {{ (string) old('subject_id') === (string) $subjectOption['subject']->id ? 'selected' : '' }}>
                                    {{ $subjectOption['subject']->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="school_year" class="mb-1 block text-sm font-semibold text-gray-700">School year</label>
                        <input id="school_year" name="school_year" type="number" min="2020" max="{{ date('Y') + 5 }}" required value="{{ old('school_year', date('Y')) }}" class="w-full rounded border border-gray-300 px-3 py-2">
                        @error('school_year') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="term" class="mb-1 block text-sm font-semibold text-gray-700">Term</label>
                        <select id="term" name="term" required class="w-full rounded border border-gray-300 bg-white px-3 py-2">
                            @foreach (['Term 1', 'Term 2', 'Term 3'] as $term)
                                <option value="{{ $term }}" {{ old('term', 'Term 1') === $term ? 'selected' : '' }}>{{ $term }}</option>
                            @endforeach
                        </select>
                        @error('term') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="assessment_date" class="mb-1 block text-sm font-semibold text-gray-700">Assessment date</label>
                        <input id="assessment_date" name="assessment_date" type="date" required value="{{ old('assessment_date', date('Y-m-d')) }}" class="w-full rounded border border-gray-300 px-3 py-2">
                        @error('assessment_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="strand" class="mb-1 block text-sm font-semibold text-gray-700">Learning area / strand</label>
                        <input id="strand" name="strand" required maxlength="255" value="{{ old('strand') }}" class="w-full rounded border border-gray-300 px-3 py-2">
                        @error('strand') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="achievement_level" class="mb-1 block text-sm font-semibold text-gray-700">Achievement level</label>
                        <select id="achievement_level" name="achievement_level" required class="w-full rounded border border-gray-300 bg-white px-3 py-2">
                            @foreach ([
                                'below' => 'Below Expectations',
                                'approaching' => 'Approaching Expectations',
                                'meeting' => 'Meeting Expectations',
                                'exceeding' => 'Exceeding Expectations',
                            ] as $value => $label)
                                <option value="{{ $value }}" {{ old('achievement_level') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('achievement_level') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="learning_outcome" class="mb-1 block text-sm font-semibold text-gray-700">Competency / learning outcome</label>
                        <input id="learning_outcome" name="learning_outcome" required maxlength="255" value="{{ old('learning_outcome') }}" class="w-full rounded border border-gray-300 px-3 py-2">
                        @error('learning_outcome') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="evidence" class="mb-1 block text-sm font-semibold text-gray-700">Evidence / teacher observation</label>
                        <textarea id="evidence" name="evidence" rows="4" maxlength="5000" class="w-full rounded border border-gray-300 px-3 py-2">{{ old('evidence') }}</textarea>
                        @error('evidence') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="next_steps" class="mb-1 block text-sm font-semibold text-gray-700">Next learning steps</label>
                        <textarea id="next_steps" name="next_steps" rows="4" maxlength="5000" class="w-full rounded border border-gray-300 px-3 py-2">{{ old('next_steps') }}</textarea>
                        @error('next_steps') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="button-primary mt-6">Save learning progress</button>
                <p class="mt-3 text-xs text-gray-500">Use the achievement level selected by your school; this record is not an official KNEC submission.</p>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var classSelect = document.getElementById('class_id');
            var studentSelect = document.getElementById('student_id');
            var subjectSelect = document.getElementById('subject_id');

            function filterOptionsByClass(selectElement) {
                var selectedClassId = classSelect.value;

                Array.prototype.forEach.call(selectElement.options, function (option) {
                    if (!option.value) {
                        return;
                    }

                    var subjectClassIds = option.getAttribute('data-class-ids');
                    var isAvailable = subjectClassIds
                        ? subjectClassIds.split(',').indexOf(selectedClassId) !== -1
                        : option.getAttribute('data-class-id') === selectedClassId;
                    option.hidden = !isAvailable;
                    option.disabled = !isAvailable;

                    if (!isAvailable && option.selected) {
                        selectElement.value = '';
                    }
                });
            }

            classSelect.addEventListener('change', function () {
                filterOptionsByClass(studentSelect);
                filterOptionsByClass(subjectSelect);
            });

            filterOptionsByClass(studentSelect);
            filterOptionsByClass(subjectSelect);
        })();
    </script>
@endpush
