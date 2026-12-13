@extends('cpj.layout')

@section('title', 'Document Generator')

@section('content')

<style>

    .search-container {
        position: relative;
        max-width: 700px;
    }

    .suggestions {
        position: absolute;
        width: 100%;
        background: white;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-shadow: 0 8px 20px #00000015;
        z-index: 100;
        max-height: 350px;
        overflow-y: auto;
    }

    .suggestion {
        display: block;
        width: 100%;
        background: white;
        color: #1e293b;
        text-align: left;
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 0;
    }

    .suggestion:hover,
    .suggestion:focus {
        background: #e2e8f0;
    }

    .selected-record {
        background: #f1f5f9;
        padding: 20px;
        margin-top: 24px;
        border-radius: 8px;
    }

    .document-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    [hidden] {
        display: none !important;
    }

    button:disabled {
        background: #94a3b8;
        cursor: not-allowed;
    }

</style>

<nav>

    <a href="{{ route('cpj.dashboard') }}">
        Dashboard
    </a>

    <a href="{{ route('cpj.pdls.index') }}">
        PDL Directory
    </a>
    <a href="{{ route('cpj.documents.history') }}">Document History</a>

</nav>

<div class="card">

    <h2>Official Document Generator</h2>

    <p>
        Select a registered PDL and choose an official
        document to automatically populate and print.
    </p>

    <div class="search-container">

        <label for="pdl-search">
            Search PDL Name or Identification Number
        </label>

        <input
            type="search"
            id="pdl-search"
            placeholder="Type a PDL name..."
            autocomplete="off"
        >

        <div
            id="suggestions"
            class="suggestions"
            aria-live="polite"
            hidden
        ></div>

    </div>

    <div id="selected-record"
         class="selected-record"
         hidden>

        <h3>Selected PDL</h3>

        <p>
            <strong>Name:</strong>
            <span id="selected-name"></span>
        </p>

        <p>
            <strong>PDL Number:</strong>
            <span id="selected-number"></span>
        </p>

        <label for="document-type">
            Select Official Document
        </label>

        <select id="document-type">

            <option value="">
                Choose a document
            </option>

            @foreach($documents as $key => $document)

                <option
                    value="{{ $key }}"
                    @disabled(!$document['enabled'])
                >

                    {{ $document['name'] }}

                    @if(!$document['enabled'])
                        (Not yet available)
                    @endif

                </option>

            @endforeach

        </select>

        <div class="document-actions">

            <button
                type="button"
                id="generate-button"
                disabled
            >
                Preview / Print Document
            </button>

            <button
                type="button"
                onclick="clearSelection()"
            >
                Change PDL
            </button>

        </div>

        <p style="font-size:13px;color:#64748b;">
            Review the populated document before printing.
        </p>

    </div>

</div>

<script>

    const searchInput =
        document.getElementById('pdl-search');

    const suggestions =
        document.getElementById('suggestions');

    const selectedRecord =
        document.getElementById('selected-record');

    const documentType =
        document.getElementById('document-type');

    const generateButton =
        document.getElementById('generate-button');

    const searchUrl =
        @json(route('cpj.documents.search'));

    const generateUrl =
        @json(route('cpj.documents.generate', [
            'pdl' => '__PDL__',
            'type' => '__TYPE__'
        ]));

    let selectedPdl = null;
    let searchTimer;
    let activeRequest;

    function showMessage(message) {

        suggestions.replaceChildren();

        const item = document.createElement('div');

        item.style.padding = '14px';
        item.textContent = message;

        suggestions.appendChild(item);
        suggestions.hidden = false;

    }

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        if (activeRequest) {
            activeRequest.abort();
        }

        selectedPdl = null;
        selectedRecord.hidden = true;
        suggestions.hidden = true;

        documentType.value = '';
        generateButton.disabled = true;

        const query = this.value.trim();

        if (query.length < 2) {
            return;
        }

        searchTimer = setTimeout(async function () {

            const controller = new AbortController();
            activeRequest = controller;

            showMessage('Searching...');

            try {

                const response = await fetch(

                    searchUrl + '?q=' +
                    encodeURIComponent(query),

                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }

                );

                if (!response.ok) {
                    throw new Error('Search failed');
                }

                const records = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                suggestions.replaceChildren();

                if (records.length === 0) {

                    showMessage('No registered PDL found.');
                    return;

                }

                records.forEach(function (pdl) {

                    const item =
                        document.createElement('button');

                    item.type = 'button';
                    item.className = 'suggestion';

                    const name =
                        document.createElement('strong');

                    name.textContent = pdl.name;

                    const number =
                        document.createElement('div');

                    number.textContent = pdl.pdl_number;
                    number.style.fontSize = '12px';

                    item.append(name, number);

                    item.addEventListener('click', function () {

                        selectPdl(pdl);

                    });

                    suggestions.appendChild(item);

                });

                suggestions.hidden = false;

            } catch (error) {

                if (error.name !== 'AbortError') {

                    showMessage(
                        'Unable to search records.'
                    );

                }

            }

        }, 300);

    });

    function selectPdl(pdl) {

        clearTimeout(searchTimer);

        if (activeRequest) {
            activeRequest.abort();
        }

        selectedPdl = pdl;

        searchInput.value = pdl.name;

        document.getElementById('selected-name')
            .textContent = pdl.name;

        document.getElementById('selected-number')
            .textContent = pdl.pdl_number;

        selectedRecord.hidden = false;
        suggestions.hidden = true;

        documentType.value = 'inmate-profile';

        generateButton.disabled = !documentType.value;

    }

    documentType.addEventListener('change', function () {

        generateButton.disabled =
            !selectedPdl || !this.value;

    });

    generateButton.addEventListener('click', function () {

        if (!selectedPdl || !documentType.value) {
            return;
        }

        const url = generateUrl
            .replace('__PDL__', encodeURIComponent(selectedPdl.id))
            .replace('__TYPE__', encodeURIComponent(documentType.value));

        window.open(url, '_blank', 'noopener,noreferrer');

    });

    function clearSelection() {

        clearTimeout(searchTimer);

        if (activeRequest) {
            activeRequest.abort();
        }

        selectedPdl = null;

        searchInput.value = '';
        documentType.value = '';

        selectedRecord.hidden = true;
        suggestions.hidden = true;

        generateButton.disabled = true;

        searchInput.focus();

    }

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.search-container')) {

            suggestions.hidden = true;

        }

    });

    searchInput.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            suggestions.hidden = true;

        }

    });

</script>

@endsection
