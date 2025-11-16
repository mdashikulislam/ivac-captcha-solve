@extends('layouts.layout')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center  mb-3">
            <h2>Captcha</h2>
            <a href="{{ route('captcha.create') }}" class="btn btn-primary mb-3">Add New</a>
        </div>
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if($letters->count())
            <div class="mb-3 d-flex flex-wrap align-items-center">
                <button class="btn btn-sm btn-danger me-1 mb-1 filter-btn active text-white border-white" data-letter="all">All</button>
                @foreach($letters as $letter)
                    <button class="btn btn-sm btn-outline-primary me-1 mb-1 filter-btn" data-letter="{{ $letter }}">{{ $letter }}</button>
                @endforeach
            </div>
        @endif
        <table id="captchasTable" class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Letter</th>
                <th>Case</th>
            </tr>
            </thead>
            <tbody>
            @foreach($captchas as $captcha)
                <tr>
                    <td>{{ $captcha->id }}</td>
                    <td><img style="width: auto;max-height: 60px" alt="{{$captcha->latter}}" src="{{ asset('storage/' . $captcha->image) }}" width="120"></td>
                    <td>{{ $captcha->latter }}</td>
                    <td>{!! getLatterCaseLabel($captcha->case) !!}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            const table = $('#captchasTable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[0, 'desc']],
                language: { searchPlaceholder: "Search captchas...", search: "" }
            });

            $('.filter-btn').on('click', function() {
                $('.filter-btn').removeClass('btn-primary active').addClass('btn-outline-primary');
                $(this).removeClass('btn-outline-primary').addClass('btn-primary active');

                const letter = $(this).data('letter');
                if (letter === 'all') {
                    table.column(2).search('').draw();
                } else {
                    const regex = '^' + letter;
                    table.column(2).search(regex, true, false).draw();
                }
            });
        });
    </script>
@endpush

