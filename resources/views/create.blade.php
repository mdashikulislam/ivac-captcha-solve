@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card mt-5">
            <div class="card-body">
                <h2>Add Captcha</h2>
                <form action="{{ route('captcha.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Upload Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Letter</label>
                        <input type="text" name="latter" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Case</label>
                        <select name="case" class="form-control" required>
                            <option value="upper">Upper</option>
                            <option value="lower">Lower</option>
                            <option value="number">Number</option>
                        </select>
                    </div>
                    <button class="btn btn-success">Save</button>
                    <a href="{{route('captcha')}}" class="btn btn-dark">Back</a>
                </form>
            </div>
        </div>
    </div>
@endsection
