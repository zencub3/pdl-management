@extends('cpj.layout')

@section('title', 'New GCTA Computation')

@section('content')

<div class="card">

    <h2>New GCTA Computation</h2>

    <a href="{{ route('cpj.gcta.index') }}">
        Back to Computations
    </a>

    @if($errors->any())

        <div style="color:#b91c1c;margin:20px 0;">

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @if(!$pdl)

        <h3>Select Registered PDL</h3>

        <input
            type="search"
            id="pdl-search"
            placeholder="Enter PDL name or identification number"
            autocomplete="off"
        >

        <div
            id="search-results"
            aria-live="polite"
            style="margin-top:10px;"
        ></div>

        <script>

            const searchInput =
                document.getElementById('pdl-search');

            const results =
                document.getElementById('search-results');

            const searchUrl =
                @json(route('cpj.documents.search'));

            const createUrl =
                @json(route('cpj.gcta.create'));

            let timer;
            let activeRequest;

            searchInput.addEventListener('input', function () {

                clearTimeout(timer);

                if (activeRequest) {
                    activeRequest.abort();
                }

                results.replaceChildren();

                const query = this.value.trim();

                if (query.length < 2) {
                    return;
                }

                timer = setTimeout(async function () {

                    const controller = new AbortController();

                    activeRequest = controller;

                    results.textContent = 'Searching...';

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

                        results.replaceChildren();

                        if (records.length === 0) {

                            results.textContent =
                                'No registered PDL found.';

                            return;

                        }

                        records.forEach(function (pdl) {

                            const button =
                                document.createElement('button');

                            button.type = 'button';

                            button.textContent =
                                pdl.name + ' — ' + pdl.pdl_number;

                            button.style.display = 'block';

                            button.style.width = '100%';

                            button.style.marginBottom = '8px';

                            button.addEventListener('click', function () {

                                window.location.href =
                                    createUrl + '?pdl_id=' +
                                    encodeURIComponent(pdl.id);

                            });

                            results.appendChild(button);

                        });

                    } catch (error) {

                        if (error.name !== 'AbortError') {

                            results.textContent =
                                'Unable to search records.';

                        }

                    }

                }, 300);

            });

        </script>

    @else

        <div style="background:#f1f5f9;padding:20px;margin:20px 0;border-radius:8px;">

            <h3>Selected PDL</h3>

            <p>
                <strong>Name:</strong>
                {{ $pdl->full_name }}
            </p>

            <p>
                <strong>PDL Number:</strong>
                {{ $pdl->pdl_number }}
            </p>

            <p>
                <strong>Admission Date:</strong>
                {{ $pdl->admission_date?->format('F d, Y') ?? 'Not recorded' }}
            </p>

            <p>
                <strong>Commitment Date:</strong>
                {{ $pdl->commitment_date?->format('F d, Y') ?? 'Not recorded' }}
            </p>

            <a href="{{ route('cpj.gcta.create') }}">
                Change PDL
            </a>

        </div>

        <form method="POST" action="{{ route('cpj.gcta.store', ['pdl_id' => $pdl->id]) }}">

            @csrf

            <input type="hidden" name="pdl_id" value="{{ $pdl->id }}">

            @include('cpj.gcta.form')

            <button type="submit">
                Save Computation Draft
            </button>

        </form>

    @endif

</div>

@endsection
