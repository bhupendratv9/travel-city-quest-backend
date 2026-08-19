@extends('layouts.master')

@section('content')

<div class="grid grid-cols-12 gap-6">

    {{-- ===================================================== --}}
    {{-- HEADER --}}
    {{-- ===================================================== --}}
    <div class="col-span-12">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8">

            <h1 class="text-3xl font-bold text-on-surface">
                Bulk Upload Questions
            </h1>

            <p class="text-on-surface-variant mt-2">
                Upload Excel files and automatically translate questions into all supported languages.
            </p>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- SUCCESS / ERROR --}}
    {{-- ===================================================== --}}
    @if(session('success'))
    <div class="col-span-12">

        <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-3xl p-5">
            {{ session('success') }}
        </div>

    </div>
    @endif

    @if(session('error'))
    <div class="col-span-12">

        <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-3xl p-5">
            {{ session('error') }}
        </div>

    </div>
    @endif
   @if(session('upload_errors'))
    <div class="col-span-12">
        <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-3xl p-5">
            <h3 class="font-bold mb-3">
                Upload Validation Errors
            </h3>

            <ul class="list-disc pl-5 space-y-1 max-h-96 overflow-y-auto">
                @foreach(session('upload_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
@if($errors->any())
<div class="col-span-12">
    <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-3xl p-5">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

    {{-- ===================================================== --}}
    {{-- UPLOAD FORM --}}
    {{-- ===================================================== --}}
    <div class="col-span-12 lg:col-span-8">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8">

            <form
                id="bulkUploadForm"
                action="{{ route('question.bulk-upload') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <h2 class="text-xl font-bold text-on-surface mb-6">
                    Excel Upload
                </h2>

                {{-- Upload Area --}}
                <label
                    for="excel-file"
                    class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-outline-variant rounded-3xl bg-surface-container-lowest cursor-pointer hover:border-primary transition">

                    <span class="material-symbols-outlined text-6xl text-primary mb-4">
                        upload_file
                    </span>

                    <p class="text-lg font-semibold text-on-surface">
                        Choose Excel File
                    </p>

                    <p class="text-sm text-on-surface-variant mt-2">
                        Supported formats: XLSX, XLS
                    </p>

                    <input
                        type="file"
                        id="excel-file"
                        name="file"
                        accept=".xlsx,.xls"
                        class="hidden"
                        required>

                </label>

                <div
                    id="file-name"
                    class="hidden mt-4 bg-primary/10 text-primary rounded-2xl px-5 py-4">
                </div>

                {{-- Translate --}}
                <div class="mt-8">

                    <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200">

                        <p class="text-blue-700 font-medium">
                            After upload completes, translations will automatically start in the background.
                        </p>

                    </div>

                </div>

                <button
                    type="submit"
                    class="mt-8 px-8 py-4 rounded-2xl bg-primary text-white font-semibold hover:opacity-90 transition">

                    Upload Questions

                </button>

            </form>
            <div
                id="uploadProgressWrapper"
                class="mt-6">

                <div class="flex justify-between mb-2">

                    <span class="font-medium">
                        Bulk Upload Progress
                    </span>

                    <span id="uploadPercent">
                        0%
                    </span>

                </div>

                <div class="w-full bg-gray-200 rounded-full h-5">

                    <div
                        id="uploadProgressBar"
                        class="h-5 rounded-full bg-blue-600 transition-all duration-500"
                        style="width:0%">
                    </div>

                </div>

                <div
                    id="uploadStatus"
                    class="mt-3 text-sm text-gray-500">

                    Waiting...

                </div>

                <div
                    id="uploadUpdatedAt"
                    class="mt-1 text-xs text-gray-400">

                </div>

            </div>
        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- ACTIONS --}}
    {{-- ===================================================== --}}
    <div class="col-span-12 lg:col-span-4">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8 h-full">

            <h2 class="text-xl font-bold text-on-surface mb-6">
                Actions
            </h2>

            <form
                action="{{ route('question.translate-missing') }}"
                method="POST">

                @csrf

                <button
                    type="submit"
                    class="w-full px-6 py-4 rounded-2xl bg-green-500 text-white font-semibold hover:opacity-90 transition">

                    Translate Missing Languages

                </button>

            </form>

        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- PROGRESS --}}
    {{-- ===================================================== --}}
    <div class="col-span-12">

        <div class="bg-surface-container-low border border-outline-variant rounded-3xl p-8">

            <div class="flex items-center justify-between mb-4">

                <h2 class="text-xl font-bold text-on-surface">
                    Translation Progress
                </h2>

                <span
                    id="progressPercent"
                    class="text-primary font-bold">
                    0%
                </span>

            </div>

            <div class="w-full bg-surface-container-lowest rounded-full h-5 overflow-hidden">

                <div
                    id="translationProgressBar"
                    class="h-full bg-primary rounded-full transition-all duration-500"
                    style="width:0%">
                </div>

            </div>

            <div id="translationStatus">
                Waiting...
            </div>

            <div
                id="translationUpdatedAt"
                class="text-xs mt-2 text-gray-500">
            </div>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

       
        document
            .getElementById('excel-file')
            .addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (!file) return;

                const box = document.getElementById('file-name');

                box.classList.remove('hidden');

                box.innerHTML =
                    `<strong>Selected:</strong> ${file.name}`;

            });


       
        document
            .getElementById('bulkUploadForm')
            .addEventListener('submit', function() {

                document
                    .getElementById('uploadStatus')
                    .innerHTML =
                    '⏳ Upload queued...';

                document
                    .getElementById('uploadProgressBar')
                    .style.width = '0%';

                document
                    .getElementById('uploadPercent')
                    .innerHTML = '0%';

            });


        function loadUploadProgress() {

            fetch(
                    "{{ route('question.bulk-upload-progress') }}"
                )
                .then(response => response.json())
                .then(data => {

                    const percent =
                        parseInt(data.percentage || 0);

                    document
                        .getElementById('uploadProgressBar')
                        .style.width =
                        percent + '%';

                    document
                        .getElementById('uploadPercent')
                        .innerText =
                        percent + '%';

                    let statusText = '';

                    switch (data.status) {

                        case 'queued':
                            statusText =
                                '⏳ Waiting in queue...';
                            break;

                        case 'running':
                            statusText =
                                `${data.current || 0} / ${data.total || 0} questions processed`;
                            break;

                        case 'completed':
                            statusText =
                                '✅ Upload Completed. Translation Starting...';
                            break;

                        case 'failed':
                            statusText =
                                '❌ Upload Failed';
                            break;

                        default:
                            statusText =
                                'Waiting...';
                    }

                    document
                        .getElementById('uploadStatus')
                        .innerHTML =
                        statusText;

                    document
                        .getElementById('uploadUpdatedAt')
                        .innerHTML =
                        'Last update: ' +
                        (data.updated_at ?? '-');

                })
                .catch(error => {

                    console.error(
                        'Upload Progress Error:',
                        error
                    );

                });

        }


        function loadTranslationProgress() {

            fetch(
                    "{{ route('question.translation-progress') }}"
                )
                .then(response => response.json())
                .then(data => {

                    const percent =
                        parseInt(data.percentage || 0);

                    document
                        .getElementById('translationProgressBar')
                        .style.width =
                        percent + '%';

                    document
                        .getElementById('progressPercent')
                        .innerText =
                        percent + '%';

                    let translationStatus = '';

                    switch (data.status) {

                        case 'queued':
                            translationStatus =
                                '⏳ Waiting for upload to finish';
                            break;

                        case 'running':
                            translationStatus =
                                `${data.current || 0} / ${data.total || 0} translated`;
                            break;

                        case 'completed':
                            translationStatus =
                                '✅ Translation Completed';
                            break;

                        case 'failed':
                            translationStatus =
                                '❌ Translation Failed';
                            break;

                        default:
                            translationStatus =
                                'Waiting...';
                    }

                    document
                        .getElementById('translationStatus')
                        .innerHTML =
                        translationStatus;

                    document
                        .getElementById('translationUpdatedAt')
                        .innerHTML =
                        'Last update: ' +
                        (data.updated_at ?? '-');

                })
                .catch(error => {

                    console.error(
                        'Translation Progress Error:',
                        error
                    );

                });

        }


   
        loadUploadProgress();
        loadTranslationProgress();


        setInterval(() => {

            loadUploadProgress();
            loadTranslationProgress();

        }, 3000);

    });
</script>

@endsection