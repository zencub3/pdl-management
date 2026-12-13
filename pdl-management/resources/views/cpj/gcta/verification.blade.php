@php

    $canReview =
        auth()->user()->role === 'records' &&
        auth()->user()->status === 'approved' &&
        (bool) auth()->user()->can_review_gcta;

@endphp

<div style="border:1px solid #cbd5e1;padding:20px;border-radius:8px;margin-top:24px;">

    <h3>Officer Verification</h3>

    <p>
        Independent administrative review of computation
        information and supporting records.
    </p>

    @if($computation->status === 'reviewed')

        <div style="background:#dcfce7;padding:15px;border-radius:6px;">

            <strong>Administrative Review Completed</strong>

            <p>
                Reviewed by:
                {{ $computation->reviewer?->name ?? 'Unknown' }}
            </p>

            <p>
                Reviewed at:
                {{ $computation->reviewed_at?->format('M d, Y h:i A') }}
            </p>

            <p>
                Remarks:
                {{ $computation->review_remarks ?? 'None' }}
            </p>

        </div>

    @elseif(!$canReview)

        <p style="background:#fef3c7;padding:15px;">

            This computation requires review by an
            independently authorized officer.

        </p>

    @else

        <h4>Pending Time Allowances</h4>

        @forelse($computation->allowances->where('status', 'pending') as $allowance)

            <div style="border:1px solid #cbd5e1;padding:15px;margin-bottom:15px;border-radius:6px;">

                <p>
                    <strong>Allowance Type:</strong>
                    {{ $allowance->allowance_type }}
                </p>

                <p>
                    <strong>Period:</strong>
                    {{ $allowance->period_start?->format('M d, Y') }}
                    —
                    {{ $allowance->period_end?->format('M d, Y') }}
                </p>

                <p>
                    <strong>Recorded Days:</strong>
                    {{ $allowance->credited_days }}
                </p>

                <p>
                    <strong>Supporting Reference:</strong>
                    {{ $allowance->reference_number }}
                </p>

                <p>
                    <strong>Description:</strong>
                    {{ $allowance->description ?? 'None' }}
                </p>

                @if((int) $allowance->recorded_by === (int) auth()->id())

                    <p style="color:#b45309;">
                        You cannot review your own entry.
                    </p>

                @else

                    <form method="POST"
                          action="{{ route('cpj.gcta.allowances.review', [$computation, $allowance]) }}">

                        @csrf
                        @method('PATCH')

                        <label for="decision-{{ $allowance->id }}">
                            Verification Decision
                        </label>

                        <select
                            id="decision-{{ $allowance->id }}"
                            name="decision"
                            required
                        >

                            <option value="">
                                Select Decision
                            </option>

                            <option value="verified">
                                Verify Entry
                            </option>

                            <option value="rejected">
                                Reject Entry
                            </option>

                        </select>

                        <label for="remarks-{{ $allowance->id }}">
                            Verification Remarks
                        </label>

                        <textarea
                            id="remarks-{{ $allowance->id }}"
                            name="review_remarks"
                            rows="3"
                            minlength="5"
                            maxlength="2000"
                            required
                        ></textarea>

                        <label>

                            <input
                                type="checkbox"
                                name="confirm_review"
                                value="1"
                                style="width:auto;"
                                required
                            >

                            I have checked the supporting records.

                        </label>

                        <button type="submit">
                            Save Review Decision
                        </button>

                    </form>

                @endif

            </div>

        @empty

            <p>No pending allowance entries.</p>

        @endforelse

        <h4>Finalize Computation Review</h4>

        @if((int) $computation->prepared_by === (int) auth()->id())

            <p style="color:#b45309;">
                Another authorized officer must review
                this computation.
            </p>

        @elseif($analysis['warning_count'] > 0)

            <p style="color:#b45309;">

                Resolve all decision-support warnings
                before completing the review.

            </p>

        @else

            <form method="POST"
                  action="{{ route('cpj.gcta.finalize', $computation) }}"
                  onsubmit="return confirm('Complete this administrative review?');">

                @csrf
                @method('PATCH')

                <label for="final-review-remarks">
                    Final Review Remarks
                </label>

                <textarea
                    id="final-review-remarks"
                    name="review_remarks"
                    rows="4"
                    minlength="5"
                    maxlength="2000"
                    required
                ></textarea>

                <label>

                    <input
                        type="checkbox"
                        name="confirm_review"
                        value="1"
                        style="width:auto;"
                        required
                    >

                    I have independently reviewed the computation
                    and supporting information.

                </label>

                <button type="submit">
                    Complete Administrative Review
                </button>

            </form>

        @endif

    @endif

    <p style="font-size:13px;color:#64748b;">

        Administrative verification does not independently
        grant time allowances or authorize release.

    </p>

</div>
