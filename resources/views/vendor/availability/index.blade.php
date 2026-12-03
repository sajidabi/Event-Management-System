
@extends('vendor.layout')

@section('content')

<div style="margin-bottom:25px;">
    <h2>My Availability</h2>
    <p style="color:#777;">Manage your working days and available timings.</p>
</div>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:12px; border-radius:6px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin-bottom:20px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@php
    $days = [
        'Monday', 'Tuesday', 'Wednesday',
        'Thursday', 'Friday', 'Saturday', 'Sunday'
    ];

    $savedAvailability = $availabilities->keyBy('day_of_week');
@endphp

<div style="background:white; padding:25px; border-radius:10px;">

    <form action="{{ route('vendor.availability.store') }}" method="POST">

        @csrf

        @foreach($days as $day)

            @php
                $availability = $savedAvailability->get($day);
                $isChecked = old(
                    "availability.$day.is_available",
                    $availability ? $availability->is_available : false
                );

                $startTime = old(
                    "availability.$day.start_time",
                    $availability?->start_time
                        ? substr($availability->start_time, 0, 5)
                        : ''
                );

                $endTime = old(
                    "availability.$day.end_time",
                    $availability?->end_time
                        ? substr($availability->end_time, 0, 5)
                        : ''
                );
            @endphp

            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:15px; padding:15px 0; border-bottom:1px solid #eee;">

                <div style="width:120px;">
                    <strong>{{ $day }}</strong>
                </div>

                <div style="min-width:130px;">
                    <label>
                        <input type="checkbox"
                               name="availability[{{ $day }}][is_available]"
                               value="1"
                               {{ $isChecked ? 'checked' : '' }}>
                        Available
                    </label>
                </div>

                <div>
                    <label>Start Time</label>
                    <input type="time"
                           name="availability[{{ $day }}][start_time]"
                           value="{{ $startTime }}"
                           style="padding:8px; border:1px solid #ddd; border-radius:5px;">
                </div>

                <div>
                    <label>End Time</label>
                    <input type="time"
                           name="availability[{{ $day }}][end_time]"
                           value="{{ $endTime }}"
                           style="padding:8px; border:1px solid #ddd; border-radius:5px;">
                </div>

            </div>

        @endforeach

        <button type="submit"
                style="background:#7655d9; color:white; border:none; padding:12px 25px; border-radius:6px; margin-top:25px; cursor:pointer;">
            Save Availability
        </button>

    </form>

</div>

@endsection
