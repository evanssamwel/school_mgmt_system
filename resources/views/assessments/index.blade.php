@extends('layouts.app')

@section('content')
    <div class="page-view">
        <div class="flex flex-wrap items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500">School-based competency records</p>
                <h2 class="text-gray-700 uppercase font-bold">CBE Learning Progress</h2>
            </div>
            <a href="{{ route('assessments.create') }}" class="button-primary">Record progress</a>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded bg-green-100 px-4 py-3 text-green-800" role="status">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto rounded bg-white shadow-sm">
            <table class="w-full min-w-full">
                <thead>
                    <tr class="bg-gray-100 text-left text-sm text-gray-600">
                        <th class="px-4 py-3">Learner</th>
                        <th class="px-4 py-3">Class / Subject</th>
                        <th class="px-4 py-3">Term</th>
                        <th class="px-4 py-3">Competency</th>
                        <th class="px-4 py-3">Progress</th>
                        <th class="px-4 py-3">Recorded by</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assessments as $assessment)
                        <tr class="border-t border-gray-200 text-sm text-gray-700">
                            <td class="px-4 py-3">
                                <strong>{{ $assessment->student->user->name }}</strong>
                                <div class="text-xs text-gray-500">{{ $assessment->assessment_date->format('M j, Y') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ optional($assessment->class)->class_name ?? 'Former class' }}</div>
                                <div class="text-xs text-gray-500">{{ optional($assessment->subject)->name ?? 'Former subject' }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $assessment->term }}, {{ $assessment->school_year }}</td>
                            <td class="px-4 py-3">
                                <strong>{{ $assessment->strand }}</strong>
                                <div>{{ $assessment->learning_outcome }}</div>
                            </td>
                            <td class="px-4 py-3">
                                {{ [
                                    'below' => 'Below Expectations',
                                    'approaching' => 'Approaching Expectations',
                                    'meeting' => 'Meeting Expectations',
                                    'exceeding' => 'Exceeding Expectations',
                                ][$assessment->achievement_level] }}
                            </td>
                            <td class="px-4 py-3">{{ optional($assessment->recorder)->name ?? 'Former staff member' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                No learning progress has been recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $assessments->links() }}</div>
        <p class="mt-4 text-xs text-gray-500">These are school-entered records and are not submitted to the KNEC portal.</p>
    </div>
@endsection
