@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Edit Visitor</div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-body">
            <form action="{{ route('visitors.update', $visitor->id) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="text" name="full_name" value="{{ old('full_name', $visitor->full_name) }}"
                    class="form-control mb-2">

                <input type="text" name="contact_number" value="{{ old('contact_number', $visitor->contact_number) }}"
                    maxlength="11" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control mb-2"
                    placeholder="Contact Number">

                <input type="email" name="email" value="{{ old('email', $visitor->email) }}" class="form-control mb-2"
                    placeholder="Email (optional)">

                <input type="text" name="address" value="{{ old('address', $visitor->address) }}"
                    class="form-control mb-2">


                <button class="btn btn-primary">Update</button>

                <a href="{{ route('visitors.index') }}" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
@endsection
